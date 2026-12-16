<?php
// SPECTS admin: one password, made for a phone. https://spects.in/admin/
declare(strict_types=1);
require dirname(__DIR__) . '/api/_lib.php';
require __DIR__ . '/_media.php';

session_name('spects_admin');
session_set_cookie_params(['lifetime' => 0, 'path' => '/admin', 'secure' => !empty($_SERVER['HTTPS']) || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https', 'httponly' => true, 'samesite' => 'Strict']);
session_start();
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: same-origin');
header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');

function h($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function csrf(): string { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16)); return $_SESSION['csrf']; }
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf() . '">'; }
function go(string $to, string $flash = ''): void { if ($flash) $_SESSION['flash'] = $flash; header('Location: ' . $to); exit; }
function admin_hash(): string { $h = setting('admin_hash'); return $h !== '' ? $h : (string)cfg('admin_hash'); }

$page = preg_replace('/[^a-z_]/', '', $_GET['p'] ?? 'dash') ?: 'dash';

// ---- login / logout ----
if ($page === 'logout') { $_SESSION = []; session_destroy(); go('./'); }
if (empty($_SESSION['ok'])) {
    $err = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!throttle('login', 6, 15)) $err = 'Too many tries. Wait 15 minutes.';
        elseif (password_verify((string)($_POST['password'] ?? ''), admin_hash())) {
            session_regenerate_id(true);
            $_SESSION['ok'] = 1;
            go('./');
        } else $err = 'Wrong password.';
    }
    layout('Sign in', function () use ($err) { ?>
        <form method="post" class="card login">
          <img src="/assets/spects-crest.webp" alt="" width="72">
          <h1>SPECTS admin</h1>
          <?php if ($err) echo '<p class="err">' . h($err) . '</p>'; ?>
          <label>Password <input type="password" name="password" autocomplete="current-password" required autofocus></label>
          <button class="btn">Sign in</button>
        </form>
    <?php }, false);
    exit;
}

// ---- every POST needs the session token ----
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals(csrf(), (string)($_POST['csrf'] ?? ''))) go('./', 'Your session expired. Please try again.');

// ---- simple editable lists (teams, fixtures, news, ...) ----
function team_options(): array
{
    $o = ['' => '(to be decided)'];
    foreach (q("SELECT id, name FROM teams ORDER BY sort, name")->fetchAll() as $t) $o[$t['id']] = $t['name'];
    return $o;
}

function entities(): array
{
    return [
        'teams' => ['title' => 'Teams', 'one' => 'team', 'order' => 'group_name, sort, name', 'list' => ['name', 'group_name', 'city'],
            'fields' => [
                ['name', 'University / team name', 'text', true], ['short', 'Short name, e.g. PU', 'text'],
                ['group_name', 'Group, e.g. A', 'text'], ['city', 'City', 'text'],
                ['uni_type', 'Type', 'select', ['' => '-', 'Government' => 'Government', 'Private' => 'Private']],
                ['captain', 'Captain', 'text'], ['squad', 'Squad: one name per line', 'textarea'],
                ['logo_id', 'Logo', 'image:logo'], ['sort', 'Order in lists', 'number'],
            ]],
        'fixtures' => ['title' => 'Fixtures', 'one' => 'match', 'order' => 'starts_at, match_no', 'list' => ['match_no', 'starts_at', 'team1_id', 'team2_id', 'status'],
            'fields' => [
                ['match_no', 'Match number', 'number'], ['stage', 'Stage', 'select', ['League' => 'League', 'Quarter-final' => 'Quarter-final', 'Semi-final' => 'Semi-final', 'Final' => 'Final']],
                ['group_name', 'Group', 'text'], ['starts_at', 'Date and time', 'datetime', true], ['ground', 'Ground', 'text'],
                ['team1_id', 'Team 1 (bats first if known)', 'team'], ['team2_id', 'Team 2', 'team'],
                ['status', 'Status', 'select', ['upcoming' => 'Upcoming', 'live' => 'Live now', 'done' => 'Finished', 'abandoned' => 'Abandoned']],
                ['t1_runs', 'Team 1 runs', 'number'], ['t1_wkts', 'Team 1 wickets', 'number'], ['t1_balls', 'Team 1 balls faced (overs x 6)', 'number'],
                ['t2_runs', 'Team 2 runs', 'number'], ['t2_wkts', 'Team 2 wickets', 'number'], ['t2_balls', 'Team 2 balls faced', 'number'],
                ['result', 'Result', 'select', ['' => '(not yet)', 't1' => 'Team 1 won', 't2' => 'Team 2 won', 'tie' => 'Tie', 'nr' => 'No result']],
                ['summary', 'Result line, e.g. "PU won by 24 runs"', 'text'], ['live_note', 'Live note, e.g. "Need 32 from 18 balls"', 'text'],
                ['potm', 'Player of the match', 'text'], ['potm_note', 'Their performance, e.g. "54 off 31 balls"', 'text'],
                ['potm_media_id', 'Player of the match photo', 'image:potm'], ['scorecard_url', 'Ball-by-ball link (optional)', 'url'],
            ]],
        'news' => ['title' => 'News & press', 'one' => 'news item', 'order' => 'published_on DESC, id DESC', 'list' => ['published_on', 'title', 'source'],
            'fields' => [
                ['published_on', 'Date', 'date', true], ['title', 'Headline (English)', 'text', true], ['body', 'Text (English)', 'textarea'],
                ['title_hi', 'Headline (Hindi)', 'text'], ['body_hi', 'Text (Hindi)', 'textarea'], ['media_id', 'Photo', 'image:news'],
                ['source', 'Press coverage only: newspaper or channel name', 'text'], ['link', 'Press coverage only: link to the story', 'url'],
            ]],
        'sponsors' => ['title' => 'Sponsors', 'one' => 'sponsor', 'order' => 'sort, id', 'list' => ['name', 'tier'],
            'fields' => [
                ['name', 'Name', 'text', true], ['tier', 'Tier', 'select', ['Title sponsor' => 'Title sponsor', 'Powered by' => 'Powered by', 'Associate partner' => 'Associate partner', 'Media partner' => 'Media partner', 'Supported by' => 'Supported by']],
                ['url', 'Website (optional)', 'url'], ['logo_id', 'Logo', 'image:logo'], ['sort', 'Order', 'number'],
            ]],
        'faq' => ['title' => 'Rules & FAQ', 'one' => 'question', 'order' => 'sort, id', 'list' => ['q'],
            'fields' => [
                ['q', 'Question (English)', 'text', true], ['a', 'Answer (English)', 'textarea', true],
                ['q_hi', 'Question (Hindi)', 'text'], ['a_hi', 'Answer (Hindi)', 'textarea'], ['sort', 'Order', 'number'],
            ]],
        'candidates' => ['title' => 'Fan vote players', 'one' => 'player', 'order' => 'name', 'list' => ['name', 'team', 'active'],
            'fields' => [
                ['name', 'Player name', 'text', true], ['team', 'Team', 'text'], ['media_id', 'Photo', 'image:potm'],
                ['active', 'Show in the vote', 'select', ['1' => 'Yes', '0' => 'No']],
            ]],
    ];
}

$E = entities();
$flash = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']);

try {
    if (isset($E[$page])) crud($page, $E[$page]);
    $fn = 'page_' . $page;
    if (!function_exists($fn)) $fn = 'page_dash';
    $fn();
} catch (Throwable $e) {
    error_log('spects admin: ' . $e->getMessage());
    layout('Error', function () use ($e) { echo '<p class="err">' . h($e->getMessage()) . '</p><p><a href="javascript:history.back()">Go back</a></p>'; });
}

function crud(string $key, array $ent): void
{
    $id = (int)($_GET['id'] ?? 0);
    $act = $_GET['a'] ?? '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (($_POST['delete'] ?? '') === '1' && $id) {
            foreach ($ent['fields'] as $f) if (str_starts_with($f[2], 'image:')) delete_media((int)q("SELECT {$f[0]} FROM $key WHERE id=?", [$id])->fetchColumn() ?: null);
            q("DELETE FROM $key WHERE id=?", [$id]);
            go("?p=$key", ucfirst($ent['one']) . ' deleted.');
        }
        $cols = []; $vals = [];
        foreach ($ent['fields'] as $f) {
            [$name, $label, $type] = $f;
            if (str_starts_with($type, 'image:')) {
                $new = save_upload($_FILES[$name] ?? ['error' => UPLOAD_ERR_NO_FILE], substr($type, 6));
                $old = $id ? (int)q("SELECT $name FROM $key WHERE id=?", [$id])->fetchColumn() : 0;
                if ($new) { delete_media($old ?: null); $cols[] = $name; $vals[] = $new; }
                elseif (!empty($_POST[$name . '_remove'])) { delete_media($old ?: null); $cols[] = $name; $vals[] = null; }
                continue;
            }
            $v = trim((string)($_POST[$name] ?? ''));
            if (($f[3] ?? null) === true && $v === '') go($_SERVER['REQUEST_URI'], "Please fill in: $label");
            if ($type === 'number' || $type === 'team') $v = $v === '' ? null : (int)$v;
            if ($type === 'datetime') $v = $v === '' ? null : str_replace('T', ' ', $v) . (strlen($v) === 16 ? ':00' : '');
            if ($type === 'url' && $v !== '' && !preg_match('~^https?://~', $v)) $v = 'https://' . $v;
            if ($key === 'fixtures' && in_array($name, ['match_no'], true) && $v === null) $v = 0;
            if ($key === 'teams' && $name === 'sort' && $v === null) $v = 0;
            if (in_array($key, ['sponsors', 'faq'], true) && $name === 'sort' && $v === null) $v = 0;
            $cols[] = $name; $vals[] = $v;
        }
        if ($key === 'fixtures') { $cols[] = 'updated_at'; $vals[] = date('Y-m-d H:i:s'); }
        if ($key === 'news' && !$id) { $cols[] = 'created_at'; $vals[] = date('Y-m-d H:i:s'); }
        if ($id) {
            q("UPDATE $key SET " . implode(', ', array_map(function ($c) { return "$c=?"; }, $cols)) . " WHERE id=?", array_merge($vals, [$id]));
        } else {
            q("INSERT INTO $key (" . implode(', ', $cols) . ") VALUES (" . implode(',', array_fill(0, count($cols), '?')) . ")", $vals);
        }
        go("?p=$key", ucfirst($ent['one']) . ' saved.');
    }

    if ($act === 'edit') {
        $row = $id ? q("SELECT * FROM $key WHERE id=?", [$id])->fetch() : [];
        if ($id && !$row) go("?p=$key");
        if (!$id && $key === 'news') $row = ['published_on' => date('Y-m-d')];
        if (!$id && $key === 'fixtures') $row = ['stage' => 'League', 'status' => 'upcoming', 'ground' => setting('venue_name')];
        layout(($id ? 'Edit ' : 'Add ') . $ent['one'], function () use ($ent, $row, $id, $key) {
            echo '<form method="post" enctype="multipart/form-data" class="card form">' . csrf_field();
            foreach ($ent['fields'] as $f) field($f, $row[$f[0]] ?? '');
            echo '<button class="btn">Save</button></form>';
            if ($id) echo '<form method="post" class="del" onsubmit="return confirm(\'Delete this ' . h($ent['one']) . '?\')">' . csrf_field() . '<input type="hidden" name="delete" value="1"><button class="btn btn--danger">Delete ' . h($ent['one']) . '</button></form>';
            echo '<p><a href="?p=' . $key . '">Back to ' . h(strtolower($ent['title'])) . '</a></p>';
        });
        exit;
    }

    $rows = q("SELECT * FROM $key ORDER BY {$ent['order']}")->fetchAll();
    $teams = $key === 'fixtures' ? team_options() : [];
    layout($ent['title'], function () use ($ent, $rows, $key, $teams) {
        echo '<p><a class="btn" href="?p=' . $key . '&a=edit">Add ' . h($ent['one']) . '</a></p>';
        if ($key === 'fixtures') echo '<p class="hint">For match-day scores use <a href="?p=score">Live score</a>. It has only the score boxes.</p>';
        if ($key === 'candidates') echo '<p class="hint">Voting is ' . (setting('voting_open') === '1' ? '<b>open</b>' : '<b>closed</b>') . '. Change it in <a href="?p=settings">Settings</a>. Results are under <a href="?p=votes">Vote count</a>.</p>';
        if ($key === 'news') echo '<p class="hint">Add a newspaper or channel name to a news item and it moves to "In the news" on the gallery page.</p>';
        if (!$rows) { echo '<p class="empty">Nothing here yet.</p>'; return; }
        echo '<ul class="rows">';
        foreach ($rows as $r) {
            $bits = [];
            foreach ($ent['list'] as $c) {
                $v = $r[$c];
                if (in_array($c, ['team1_id', 'team2_id'], true)) $v = $teams[$v] ?? 'TBD';
                if ($c === 'starts_at') $v = date('j M, g:i A', strtotime((string)$v));
                if ($c === 'match_no') $v = $v ? "Match $v" : '';
                if ($c === 'active') $v = $v ? '' : '(hidden)';
                if ($c === 'published_on') $v = date('j M Y', strtotime((string)$v));
                if ((string)$v !== '') $bits[] = h($v);
            }
            echo '<li><a href="?p=' . $key . '&a=edit&id=' . (int)$r['id'] . '"><b>' . array_shift($bits) . '</b> ' . implode(' · ', $bits) . '</a></li>';
        }
        echo '</ul>';
    });
    exit;
}

function field(array $f, $val): void
{
    [$name, $label, $type] = $f;
    $req = ($f[3] ?? null) === true ? ' required' : '';
    echo '<label>' . h($label);
    if ($type === 'textarea') echo '<textarea name="' . $name . '" rows="4"' . $req . '>' . h($val) . '</textarea>';
    elseif ($type === 'select' || $type === 'team') {
        $opts = $type === 'team' ? team_options() : (is_array($f[3] ?? null) ? $f[3] : ($f[4] ?? []));
        echo '<select name="' . $name . '">';
        foreach ($opts as $k => $l) echo '<option value="' . h($k) . '"' . ((string)$k === (string)$val ? ' selected' : '') . '>' . h($l) . '</option>';
        echo '</select>';
    } elseif (str_starts_with($type, 'image:')) {
        if ($val) echo '<img class="thumb" src="' . h(media_url((int)$val, 't')) . '" alt=""><span class="check"><input type="checkbox" name="' . $name . '_remove" value="1"> Remove this photo</span>';
        echo '<input type="file" name="' . $name . '" accept="image/jpeg,image/png,image/webp">';
    } else {
        $t = ['number' => 'number', 'date' => 'date', 'datetime' => 'datetime-local'][$type] ?? 'text';
        if ($type === 'datetime' && $val) $val = substr(str_replace(' ', 'T', (string)$val), 0, 16);
        echo '<input type="' . $t . '" name="' . $name . '" value="' . h($val) . '"' . $req . ($t === 'number' ? ' inputmode="numeric"' : ($type === 'url' ? ' inputmode="url" autocapitalize="off"' : '')) . '>';
    }
    echo '</label>';
}

// ---- pages ----

function page_dash(): void
{
    $c = function (string $sql, array $a = []) { return (int)q($sql, $a)->fetchColumn(); };
    $stats = [
        ['Team entries', $c("SELECT COUNT(*) FROM registrations"), $c("SELECT COUNT(*) FROM registrations WHERE status='new'") . ' new', '?p=entries'],
        ['Fees to check', $c("SELECT COUNT(*) FROM payments WHERE status='to check'"), '', '?p=payments'],
        ['Sponsor enquiries', $c("SELECT COUNT(*) FROM enquiries WHERE kind='sponsor'"), $c("SELECT COUNT(*) FROM enquiries WHERE kind='sponsor' AND status='new'") . ' new', '?p=enquiries&k=sponsor'],
        ['Talent applications', $c("SELECT COUNT(*) FROM enquiries WHERE kind='talent'"), $c("SELECT COUNT(*) FROM enquiries WHERE kind='talent' AND status='new'") . ' new', '?p=enquiries&k=talent'],
        ['Volunteers', $c("SELECT COUNT(*) FROM enquiries WHERE kind='volunteer'"), $c("SELECT COUNT(*) FROM enquiries WHERE kind='volunteer' AND status='new'") . ' new', '?p=enquiries&k=volunteer'],
    ];
    $v = function (int $days) use ($c) { return [$c("SELECT COUNT(DISTINCT visitor) FROM hits WHERE day > CURDATE() - INTERVAL ? DAY", [$days]), $c("SELECT COUNT(*) FROM hits WHERE day > CURDATE() - INTERVAL ? DAY", [$days])]; };
    $vis = ['Today' => $v(1), 'Last 7 days' => $v(7), 'Last 30 days' => $v(30)];
    $daily = q("SELECT day, COUNT(DISTINCT visitor) n FROM hits WHERE day > CURDATE() - INTERVAL 30 DAY GROUP BY day ORDER BY day")->fetchAll();
    $src = q("SELECT CASE WHEN src<>'' THEN CONCAT('tag: ', src) WHEN ref_host<>'' THEN ref_host ELSE 'Typed or shared in an app' END s, COUNT(DISTINCT visitor, day) n
              FROM hits WHERE day > CURDATE() - INTERVAL 30 DAY GROUP BY s ORDER BY n DESC LIMIT 10")->fetchAll();
    $pages = q("SELECT path s, COUNT(*) n FROM hits WHERE day > CURDATE() - INTERVAL 30 DAY GROUP BY path ORDER BY n DESC LIMIT 8")->fetchAll();
    $dev = q("SELECT device s, COUNT(DISTINCT visitor, day) n FROM hits WHERE day > CURDATE() - INTERVAL 30 DAY GROUP BY device ORDER BY n DESC")->fetchAll();
    $lang = q("SELECT IF(lang='hi','Hindi','English') s, COUNT(DISTINCT visitor, day) n FROM hits WHERE day > CURDATE() - INTERVAL 30 DAY GROUP BY s ORDER BY n DESC")->fetchAll();

    layout('Dashboard', function () use ($stats, $vis, $daily, $src, $pages, $dev, $lang) {
        echo '<div class="stats">';
        foreach ($stats as $s) echo '<a class="stat" href="' . $s[3] . '"><b>' . $s[1] . '</b><span>' . h($s[0]) . '</span><small>' . h($s[2]) . '</small></a>';
        echo '</div><h2>Visitors</h2><div class="stats">';
        foreach ($vis as $k => $x) echo '<div class="stat"><b>' . $x[0] . '</b><span>' . h($k) . '</span><small>' . $x[1] . ' page views</small></div>';
        echo '</div>';
        if ($daily) {
            $max = max(array_column($daily, 'n')) ?: 1;
            echo '<div class="card"><p class="label">Visitors a day, last 30 days</p><div class="bars">';
            foreach ($daily as $d) echo '<span style="--h:' . round($d['n'] / $max * 100) . '%" title="' . h(date('j M', strtotime($d['day']))) . ': ' . (int)$d['n'] . '"><i>' . (int)$d['n'] . '</i></span>';
            echo '</div></div>';
        }
        foreach (['Where visitors come from (30 days)' => $src, 'Most viewed pages' => $pages, 'Phone or computer' => $dev, 'Language' => $lang] as $t => $rows) {
            if (!$rows) continue;
            echo '<div class="card"><p class="label">' . h($t) . '</p><table>';
            foreach ($rows as $r) echo '<tr><td>' . h($r['s']) . '</td><td class="n">' . (int)$r['n'] . '</td></tr>';
            echo '</table></div>';
        }
        echo '<p class="hint">Visitors are counted without cookies. Add <code>?src=name</code> to a link you share (for example <code>spects.in/?src=insta</code>) to see it here as "tag: insta". The QR codes page does this for you.</p>';
    });
}

const STATUSES = ['new' => 'New', 'called' => 'Called', 'confirmed' => 'Confirmed', 'not going ahead' => 'Not going ahead'];

function page_entries(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        q("UPDATE registrations SET status=?, notes=? WHERE id=?", [array_key_exists($_POST['status'] ?? '', STATUSES) ? $_POST['status'] : 'new', mb_substr((string)($_POST['notes'] ?? ''), 0, 2000), (int)$_POST['id']]);
        go('?p=entries#e' . (int)$_POST['id'], 'Saved.');
    }
    if (($_GET['csv'] ?? '') === '1') csv('spects-upl-entries', q("SELECT r.ref, r.created_at, r.university, r.uni_type, r.city, r.manager, r.phone, r.email, r.captain, r.status, r.notes,
        (SELECT GROUP_CONCAT(CONCAT(p.amount,' ',p.status,' UTR ',p.utr) SEPARATOR '; ') FROM payments p WHERE p.ref=r.ref) AS fee FROM registrations r ORDER BY r.id")->fetchAll());
    $f = $_GET['s'] ?? '';
    $rows = q("SELECT r.*, d.ref AS dup_ref FROM registrations r LEFT JOIN registrations d ON d.id=r.dup_of " . ($f !== '' ? "WHERE r.status=? " : '') . "ORDER BY r.id DESC", $f !== '' ? [$f] : [])->fetchAll();
    layout('Team entries', function () use ($rows, $f) {
        echo '<p class="tabs"><a href="?p=entries"' . ($f === '' ? ' class="on"' : '') . '>All</a>';
        foreach (STATUSES as $k => $l) echo '<a href="?p=entries&s=' . urlencode($k) . '"' . ($f === $k ? ' class="on"' : '') . '>' . h($l) . '</a>';
        echo '</p><p><a class="btn btn--ghost" href="?p=entries&csv=1">Download all as a spreadsheet (CSV)</a></p>';
        if (!$rows) { echo '<p class="empty">No entries yet.</p>'; return; }
        $wa = setting('whatsapp');
        foreach ($rows as $r) {
            $msg = rawurlencode("Namaste {$r['manager']}, this is SPECTS about your UPL Season 01 entry {$r['ref']} for {$r['university']}.");
            echo '<details class="card entry" id="e' . (int)$r['id'] . '"><summary><b>' . h($r['ref']) . '</b> ' . h($r['university']) . ' <span class="pill pill--' . h(str_replace(' ', '-', $r['status'])) . '">' . h(STATUSES[$r['status']] ?? $r['status']) . '</span></summary>';
            echo '<dl><dt>Entered</dt><dd>' . h(date('j M Y, g:i A', strtotime($r['created_at']))) . '</dd><dt>Type</dt><dd>' . h($r['uni_type'] ?: '-') . '</dd><dt>City</dt><dd>' . h($r['city']) . '</dd>'
                . '<dt>Team manager</dt><dd>' . h($r['manager']) . '</dd><dt>Mobile</dt><dd>' . h($r['phone']) . '</dd><dt>Email</dt><dd>' . h($r['email'] ?: '-') . '</dd><dt>Captain</dt><dd>' . h($r['captain'] ?: '-') . '</dd></dl>';
            if ($r['dup_ref']) echo '<p class="warn">Same mobile number as ' . h($r['dup_ref']) . '. May be a repeat entry.</p>';
            echo '<p class="actions"><a class="btn btn--ghost" href="tel:+91' . h($r['phone']) . '">Call</a><a class="btn btn--ghost" href="https://wa.me/91' . h($r['phone']) . '?text=' . $msg . '" target="_blank" rel="noopener">WhatsApp</a></p>';
            echo '<form method="post" class="form">' . csrf_field() . '<input type="hidden" name="id" value="' . (int)$r['id'] . '"><label>Status <select name="status">';
            foreach (STATUSES as $k => $l) echo '<option value="' . h($k) . '"' . ($r['status'] === $k ? ' selected' : '') . '>' . h($l) . '</option>';
            echo '</select></label><label>Notes <textarea name="notes" rows="2">' . h($r['notes']) . '</textarea></label><button class="btn">Save</button></form>';
            if ($r['status'] === 'confirmed') echo '<form method="post" action="?p=make_team">' . csrf_field() . '<input type="hidden" name="id" value="' . (int)$r['id'] . '"><button class="btn btn--ghost">Add to Teams</button></form>';
            echo '</details>';
        }
    });
}

function page_make_team(): void
{
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') go('?p=entries');
    $r = q("SELECT * FROM registrations WHERE id=?", [(int)$_POST['id']])->fetch();
    if (!$r) go('?p=entries');
    if (q("SELECT 1 FROM teams WHERE name=?", [$r['university']])->fetchColumn()) go('?p=teams', 'That team is already in Teams.');
    q("INSERT INTO teams (name, city, uni_type, captain, squad, sort) VALUES (?,?,?,?,'',0)", [$r['university'], $r['city'], $r['uni_type'], $r['captain']]);
    go('?p=teams', $r['university'] . ' added to Teams. Add its group, logo and squad.');
}

function page_enquiries(): void
{
    $kinds = ['sponsor' => 'Sponsor enquiries', 'talent' => 'Talent applications', 'volunteer' => 'Volunteers'];
    $k = array_key_exists($_GET['k'] ?? '', $kinds) ? $_GET['k'] : 'sponsor';
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        q("UPDATE enquiries SET status=? WHERE id=? AND kind=?", [in_array($_POST['status'] ?? '', ['new', 'contacted', 'shortlisted', 'done'], true) ? $_POST['status'] : 'new', (int)$_POST['id'], $k]);
        go("?p=enquiries&k=$k#q" . (int)$_POST['id'], 'Saved.');
    }
    if (($_GET['csv'] ?? '') === '1') csv("spects-$k", q("SELECT created_at, name, phone, email, org, city, category, age, link, message, status FROM enquiries WHERE kind=? ORDER BY id", [$k])->fetchAll());
    $rows = q("SELECT * FROM enquiries WHERE kind=? ORDER BY id DESC", [$k])->fetchAll();
    layout($kinds[$k], function () use ($rows, $k, $kinds) {
        echo '<p class="tabs">';
        foreach ($kinds as $kk => $l) echo '<a href="?p=enquiries&k=' . $kk . '"' . ($kk === $k ? ' class="on"' : '') . '>' . h($l) . '</a>';
        echo '</p><p><a class="btn btn--ghost" href="?p=enquiries&k=' . $k . '&csv=1">Download as a spreadsheet (CSV)</a></p>';
        if (!$rows) { echo '<p class="empty">Nothing yet.</p>'; return; }
        foreach ($rows as $r) {
            echo '<details class="card entry" id="q' . (int)$r['id'] . '"><summary><b>' . h($r['name']) . '</b> ' . h($r['org'] ?: $r['category']) . ' <span class="pill pill--' . h($r['status']) . '">' . h(ucfirst($r['status'])) . '</span></summary><dl>';
            foreach (['created_at' => 'Sent', 'phone' => 'Mobile', 'email' => 'Email', 'org' => 'Company / college', 'city' => 'City', 'category' => 'Category', 'age' => 'Age', 'link' => 'Video / link', 'message' => 'Message'] as $c => $l) {
                if ((string)$r[$c] === '') continue;
                $v = $c === 'link' ? '<a href="' . h($r[$c]) . '" target="_blank" rel="noopener noreferrer">' . h($r[$c]) . '</a>' : nl2br(h($c === 'created_at' ? date('j M Y, g:i A', strtotime($r[$c])) : $r[$c]));
                echo "<dt>$l</dt><dd>$v</dd>";
            }
            echo '</dl><p class="actions"><a class="btn btn--ghost" href="tel:+91' . h($r['phone']) . '">Call</a><a class="btn btn--ghost" href="https://wa.me/91' . h($r['phone']) . '" target="_blank" rel="noopener">WhatsApp</a></p>';
            echo '<form method="post" class="inline">' . csrf_field() . '<input type="hidden" name="id" value="' . (int)$r['id'] . '"><select name="status">';
            foreach (['new', 'contacted', 'shortlisted', 'done'] as $s) echo '<option' . ($r['status'] === $s ? ' selected' : '') . '>' . $s . '</option>';
            echo '</select><button class="btn">Save</button></form></details>';
        }
    });
}

function page_payments(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        q("UPDATE payments SET status=? WHERE id=?", [in_array($_POST['status'] ?? '', ['to check', 'received', 'not found'], true) ? $_POST['status'] : 'to check', (int)$_POST['id']]);
        go('?p=payments', 'Saved.');
    }
    $rows = q("SELECT p.*, r.university FROM payments p LEFT JOIN registrations r ON r.ref=p.ref ORDER BY p.id DESC")->fetchAll();
    layout('Entry fees', function () use ($rows) {
        $fee = (int)setting('entry_fee');
        echo '<p class="hint">' . ($fee ? 'Entry fee is ₹' . $fee . ', paid by UPI to ' . h(setting('upi_id') ?: '(no UPI ID set)') . '.' : 'There is no entry fee set, so the payment step is hidden.') . ' Change it in <a href="?p=settings">Settings</a>. Match each UTR number with your bank app, then mark it received.</p>';
        if (!$rows) { echo '<p class="empty">No payments yet.</p>'; return; }
        foreach ($rows as $r) {
            echo '<div class="card"><p><b>' . h($r['ref']) . '</b> ' . h($r['university']) . '<br>₹' . (int)$r['amount'] . ' from ' . h($r['payer']) . ' (' . h($r['phone']) . ')<br>UTR <b>' . h($r['utr']) . '</b> · ' . h(date('j M, g:i A', strtotime($r['created_at']))) . '</p>';
            echo '<form method="post" class="inline">' . csrf_field() . '<input type="hidden" name="id" value="' . (int)$r['id'] . '"><select name="status">';
            foreach (['to check', 'received', 'not found'] as $s) echo '<option' . ($r['status'] === $s ? ' selected' : '') . '>' . $s . '</option>';
            echo '</select><button class="btn">Save</button></form></div>';
        }
    });
}

function page_score(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = (int)$_POST['id'];
        $n = function ($k) { $v = trim((string)($_POST[$k] ?? '')); return $v === '' ? null : (int)$v; };
        $balls = function ($k) { $v = trim((string)($_POST[$k] ?? '')); if ($v === '') return null; $p = explode('.', $v); return (int)$p[0] * 6 + min(5, (int)($p[1] ?? 0)); };
        q("UPDATE fixtures SET status=?, t1_runs=?, t1_wkts=?, t1_balls=?, t2_runs=?, t2_wkts=?, t2_balls=?, result=?, summary=?, live_note=?, updated_at=NOW() WHERE id=?", [
            in_array($_POST['status'] ?? '', ['upcoming', 'live', 'done', 'abandoned'], true) ? $_POST['status'] : 'live',
            $n('t1_runs'), $n('t1_wkts'), $balls('t1_overs'), $n('t2_runs'), $n('t2_wkts'), $balls('t2_overs'),
            in_array($_POST['result'] ?? '', ['', 't1', 't2', 'tie', 'nr'], true) ? $_POST['result'] : '',
            clean((string)($_POST['summary'] ?? ''), 300), clean((string)($_POST['live_note'] ?? ''), 300), $id]);
        go('?p=score&id=' . $id, 'Score updated. The website shows it within 30 seconds.');
    }
    $teams = team_options();
    $id = (int)($_GET['id'] ?? 0);
    $list = q("SELECT * FROM fixtures WHERE status IN ('live','upcoming') OR starts_at > NOW() - INTERVAL 2 DAY ORDER BY status='live' DESC, starts_at LIMIT 12")->fetchAll();
    if (!$id && $list) $id = (int)$list[0]['id'];
    $f = $id ? q("SELECT * FROM fixtures WHERE id=?", [$id])->fetch() : null;
    layout('Live score', function () use ($list, $f, $teams) {
        if (!$list && !$f) { echo '<p class="empty">No matches yet. Add them under <a href="?p=fixtures">Fixtures</a>.</p>'; return; }
        echo '<form class="inline" method="get"><input type="hidden" name="p" value="score"><select name="id" onchange="this.form.submit()">';
        foreach ($list as $x) echo '<option value="' . (int)$x['id'] . '"' . ($f && $x['id'] == $f['id'] ? ' selected' : '') . '>' . h(date('j M g:i A', strtotime($x['starts_at'])) . ' · ' . ($teams[$x['team1_id']] ?? 'TBD') . ' v ' . ($teams[$x['team2_id']] ?? 'TBD')) . ($x['status'] === 'live' ? ' (LIVE)' : '') . '</option>';
        echo '</select></form>';
        if (!$f) return;
        $ov = function ($b) { return $b === null ? '' : intdiv((int)$b, 6) . ((int)$b % 6 ? '.' . ((int)$b % 6) : ''); };
        echo '<form method="post" class="card form score">' . csrf_field() . '<input type="hidden" name="id" value="' . (int)$f['id'] . '">';
        echo '<div class="seg">';
        foreach (['upcoming' => 'Not started', 'live' => 'Live', 'done' => 'Finished', 'abandoned' => 'Abandoned'] as $k => $l) echo '<label><input type="radio" name="status" value="' . $k . '"' . ($f['status'] === $k ? ' checked' : '') . '><span>' . $l . '</span></label>';
        echo '</div>';
        foreach (['t1' => $teams[$f['team1_id']] ?? 'Team 1', 't2' => $teams[$f['team2_id']] ?? 'Team 2'] as $p => $name) {
            echo '<fieldset><legend>' . h($name) . '</legend><div class="trio">'
                . '<label>Runs<input type="number" inputmode="numeric" name="' . $p . '_runs" value="' . h($f[$p . '_runs']) . '"></label>'
                . '<label>Wickets<input type="number" inputmode="numeric" min="0" max="10" name="' . $p . '_wkts" value="' . h($f[$p . '_wkts']) . '"></label>'
                . '<label>Overs<input inputmode="decimal" name="' . $p . '_overs" placeholder="14.2" value="' . h($ov($f[$p . '_balls'])) . '"></label></div></fieldset>';
        }
        echo '<label>Live note<input name="live_note" value="' . h($f['live_note']) . '" placeholder="Need 32 from 18 balls"></label>';
        echo '<label>Result<select name="result">';
        foreach (['' => '(match not finished)', 't1' => ($teams[$f['team1_id']] ?? 'Team 1') . ' won', 't2' => ($teams[$f['team2_id']] ?? 'Team 2') . ' won', 'tie' => 'Tie', 'nr' => 'No result'] as $k => $l) echo '<option value="' . $k . '"' . ($f['result'] === $k ? ' selected' : '') . '>' . h($l) . '</option>';
        echo '</select></label><label>Result line<input name="summary" value="' . h($f['summary']) . '" placeholder="Patna University won by 24 runs"></label>';
        echo '<button class="btn">Update score</button></form>';
        echo '<p><a href="?p=fixtures&a=edit&id=' . (int)$f['id'] . '">Add player of the match, photo or other details</a></p>';
    });
}

function page_votes(): void
{
    $rows = q("SELECT c.name, c.team, COUNT(v.id) n FROM candidates c LEFT JOIN votes v ON v.candidate_id=c.id GROUP BY c.id ORDER BY n DESC")->fetchAll();
    layout('Vote count', function () use ($rows) {
        if (!$rows) { echo '<p class="empty">Add players under <a href="?p=candidates">Fan vote players</a>.</p>'; return; }
        echo '<div class="card"><table>';
        foreach ($rows as $r) echo '<tr><td>' . h($r['name']) . ' <small>' . h($r['team']) . '</small></td><td class="n">' . (int)$r['n'] . '</td></tr>';
        echo '</table></div>';
    });
}

function page_gallery(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!empty($_POST['del'])) { delete_media((int)$_POST['del']); go('?p=gallery', 'Removed.'); }
        if (!empty($_POST['video'])) {
            $url = clean((string)$_POST['video'], 500);
            if (!preg_match('~(youtu\.be/|youtube\.com/)~', $url)) go('?p=gallery', 'Please paste a YouTube link.');
            q("INSERT INTO media (kind, url, caption, created_at) VALUES ('video',?,?,NOW())", [$url, clean((string)($_POST['caption'] ?? ''), 300)]);
            go('?p=gallery', 'Video added.');
        }
        $n = 0; $files = $_FILES['photos'] ?? null;
        if ($files && is_array($files['name'])) {
            foreach ($files['name'] as $i => $_) {
                $one = ['name' => $files['name'][$i], 'type' => $files['type'][$i], 'tmp_name' => $files['tmp_name'][$i], 'error' => $files['error'][$i], 'size' => $files['size'][$i]];
                if (save_upload($one, 'gallery', clean((string)($_POST['caption'] ?? ''), 300))) $n++;
            }
        }
        go('?p=gallery', $n ? "$n photo(s) added." : 'Choose at least one photo.');
    }
    $photos = q("SELECT id, caption FROM media WHERE kind='gallery' ORDER BY id DESC")->fetchAll();
    $videos = q("SELECT id, url, caption FROM media WHERE kind='video' ORDER BY id DESC")->fetchAll();
    layout('Gallery', function () use ($photos, $videos) {
        echo '<form method="post" enctype="multipart/form-data" class="card form">' . csrf_field() . '<label>Add photos (you can pick several)<input type="file" name="photos[]" accept="image/jpeg,image/png,image/webp" multiple required></label><label>Caption for these photos<input name="caption" placeholder="Press conference, 7 Dec 2026"></label><button class="btn">Upload</button></form>';
        echo '<form method="post" class="card form">' . csrf_field() . '<label>Add a YouTube video link<input name="video" type="url" required placeholder="https://youtu.be/..."></label><label>Caption<input name="caption"></label><button class="btn">Add video</button></form>';
        echo '<div class="grid">';
        foreach ($photos as $p) echo '<figure><img src="' . h(media_url((int)$p['id'], 't')) . '" alt="" loading="lazy"><figcaption>' . h($p['caption']) . '</figcaption><form method="post" onsubmit="return confirm(\'Remove this photo?\')">' . csrf_field() . '<button name="del" value="' . (int)$p['id'] . '" class="x">Remove</button></form></figure>';
        foreach ($videos as $v) echo '<figure><p class="vid">Video</p><figcaption>' . h($v['caption'] ?: $v['url']) . '</figcaption><form method="post" onsubmit="return confirm(\'Remove this video?\')">' . csrf_field() . '<button name="del" value="' . (int)$v['id'] . '" class="x">Remove</button></form></figure>';
        echo '</div>';
    });
}

function page_downloads(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!empty($_POST['del'])) { delete_media((int)$_POST['del']); go('?p=downloads', 'Removed.'); }
        $cap = clean((string)($_POST['caption'] ?? ''), 300);
        if ($cap === '') go('?p=downloads', 'Please give the file a name.');
        save_upload($_FILES['file'] ?? ['error' => UPLOAD_ERR_NO_FILE], 'download', $cap);
        go('?p=downloads', 'File added to the Rules page.');
    }
    $rows = q("SELECT id, caption, mime FROM media WHERE kind='download' ORDER BY sort, id")->fetchAll();
    layout('Downloads', function () use ($rows) {
        echo '<p class="hint">Files here appear on the Rules page: rules PDF, entry form, poster.</p>';
        echo '<form method="post" enctype="multipart/form-data" class="card form">' . csrf_field() . '<label>Name shown on the site<input name="caption" required placeholder="UPL Season 01 rules (PDF)"></label><label>File (PDF or photo)<input type="file" name="file" accept="application/pdf,image/jpeg,image/png,image/webp" required></label><button class="btn">Upload</button></form>';
        echo '<ul class="rows">';
        foreach ($rows as $r) echo '<li><a href="' . h(media_url((int)$r['id'])) . '" target="_blank">' . h($r['caption']) . '</a><form method="post" class="inline" onsubmit="return confirm(\'Remove?\')">' . csrf_field() . '<button name="del" value="' . (int)$r['id'] . '" class="x">Remove</button></form></li>';
        echo '</ul>';
    });
}

function page_qr(): void
{
    layout('QR codes', function () { ?>
        <p class="hint">Make a QR code for a poster, banner or visiting card. Each one gets its own tag, so the dashboard shows how many people came from it.</p>
        <div class="card form">
          <label>Where will it be printed? (one word, e.g. poster-pu, flex-boring-road)<input id="qtag" value="poster"></label>
          <label>Opens<select id="qpage"><option value="/#register">Team registration</option><option value="/">Home page</option><option value="/upl.html">Fixtures and scores</option><option value="/talent.html">Talent search</option><option value="/sponsors.html">Sponsors</option></select></label>
          <p id="qurl" class="mono"></p>
          <canvas id="qc" width="1200" height="1200" style="width:100%;max-width:320px;background:#fff;border-radius:8px"></canvas>
          <a id="qdl" class="btn" download="spects-qr.png">Download PNG (print size)</a>
        </div>
        <script src="/js/qrcode.js"></script>
        <script>
        const tag=document.getElementById('qtag'),pg=document.getElementById('qpage'),c=document.getElementById('qc'),dl=document.getElementById('qdl'),out=document.getElementById('qurl');
        function draw(){const t=tag.value.toLowerCase().replace(/[^a-z0-9_-]/g,'-')||'qr';const p=pg.value;const u='https://spects.in'+(p.includes('#')?p.replace('#','?src='+t+'#'):p+'?src='+t);out.textContent=u;
          const q=qrcode(0,'M');q.addData(u);q.make();const n=q.getModuleCount(),m=4,s=Math.floor(1200/(n+2*m)),x=c.getContext('2d');x.fillStyle='#fff';x.fillRect(0,0,1200,1200);x.fillStyle='#08122b';const o=Math.floor((1200-s*n)/2);
          for(let r=0;r<n;r++)for(let k=0;k<n;k++)if(q.isDark(r,k))x.fillRect(o+k*s,o+r*s,s,s);dl.href=c.toDataURL('image/png');dl.download='spects-qr-'+t+'.png';}
        tag.oninput=draw;pg.onchange=draw;draw();
        </script>
    <?php });
}

function page_settings(): void
{
    $fields = [
        'Dates' => [['launch_at', 'Website opens (full site replaces the banner)', 'datetime'], ['entries_close', 'Team entries close', 'datetime'], ['first_ball', 'First match', 'datetime'], ['finale', 'Grand finale date', 'date'],
            ['registrations_open', 'Accept team entries', 'select', ['1' => 'Yes', '0' => 'No']]],
        'Entry fee (leave 0 for no fee)' => [['entry_fee', 'Fee in rupees', 'number'], ['upi_id', 'UPI ID that receives the fee, e.g. spects@sbi', 'text'], ['upi_name', 'Name shown in the UPI app', 'text']],
        'Contact and social' => [['phone', 'Phone number shown on the site', 'text'], ['whatsapp', 'WhatsApp number with 91, digits only', 'text'], ['whatsapp_channel', 'WhatsApp Channel link', 'url'], ['instagram', 'Instagram link', 'url'], ['youtube', 'YouTube link', 'url'], ['facebook', 'Facebook link', 'url'], ['alert_email', 'Email for new-entry alerts', 'text']],
        'Venue' => [['venue_name', 'Ground name', 'text'], ['venue_address', 'Address (also used for the map)', 'text'], ['venue_notes', 'Entry, parking and other notes', 'textarea']],
        'Matches' => [['overs', 'Overs per innings (for net run rate)', 'number'], ['voting_open', 'Fan vote open', 'select', ['0' => 'No', '1' => 'Yes']]],
        'Announcement strip' => [['banner_text', 'Short line shown at the top of the site (leave empty to hide)', 'text']],
    ];
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        if (!empty($_POST['new_password'])) {
            if (!password_verify((string)($_POST['old_password'] ?? ''), admin_hash())) go('?p=settings', 'Current password is wrong.');
            if (strlen((string)$_POST['new_password']) < 10) go('?p=settings', 'Use at least 10 characters.');
            save_setting('admin_hash', password_hash((string)$_POST['new_password'], PASSWORD_DEFAULT));
            go('?p=settings', 'Password changed.');
        }
        foreach ($fields as $group) foreach ($group as $f) {
            $v = trim((string)($_POST[$f[0]] ?? ''));
            if ($f[2] === 'datetime') $v = str_replace('T', ' ', $v);
            if ($f[2] === 'number') $v = (string)max(0, (int)$v);
            if ($f[2] === 'url' && $v !== '' && !preg_match('~^https?://~', $v)) $v = 'https://' . $v;
            if ($f[0] === 'whatsapp') $v = preg_replace('/\D/', '', $v) ?: '917488511660';
            save_setting($f[0], $v);
        }
        go('?p=settings', 'Settings saved.');
    }
    layout('Settings', function () use ($fields) {
        echo '<form method="post" class="card form">' . csrf_field();
        foreach ($fields as $g => $group) {
            echo '<h2>' . h($g) . '</h2>';
            foreach ($group as $f) field($f, setting($f[0]));
        }
        echo '<button class="btn">Save settings</button></form>';
        echo '<form method="post" class="card form">' . csrf_field() . '<h2>Change admin password</h2><label>Current password<input type="password" name="old_password" autocomplete="current-password" required></label><label>New password (10+ characters)<input type="password" name="new_password" autocomplete="new-password" minlength="10" required></label><button class="btn">Change password</button></form>';
    });
}

function csv(string $name, array $rows): void
{
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $name . '-' . date('Y-m-d') . '.csv"');
    $o = fopen('php://output', 'w');
    fwrite($o, "\xEF\xBB\xBF");
    if ($rows) fputcsv($o, array_keys($rows[0]));
    foreach ($rows as $r) fputcsv($o, array_map(function ($v) { $v = (string)$v; return preg_match('/^[=+\-@]/', $v) ? "'" . $v : $v; }, $r));
    exit;
}

function layout(string $title, callable $body, bool $nav = true): void
{
    global $flash, $page;
    $menu = ['dash' => 'Dashboard', 'entries' => 'Team entries', 'payments' => 'Entry fees', 'enquiries' => 'Sponsors, talent, volunteers', 'score' => 'Live score', 'fixtures' => 'Fixtures', 'teams' => 'Teams',
        'news' => 'News & press', 'gallery' => 'Gallery', 'sponsors' => 'Sponsor logos', 'faq' => 'Rules & FAQ', 'downloads' => 'Downloads', 'candidates' => 'Fan vote players', 'votes' => 'Vote count', 'qr' => 'QR codes', 'settings' => 'Settings'];
    ?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex">
<title><?= h($title) ?> · SPECTS admin</title><meta name="theme-color" content="#08122b"><link rel="icon" href="/assets/favicon.png"><link rel="stylesheet" href="admin.css"></head>
<body>
<?php if ($nav): ?>
<header class="top"><a href="./" class="brand"><img src="/assets/spects-crest.webp" alt="" width="28">SPECTS admin</a>
<details class="menu"><summary>Menu</summary><nav><?php foreach ($menu as $k => $l) echo '<a href="?p=' . $k . '"' . ($page === $k ? ' aria-current="page"' : '') . '>' . h($l) . '</a>'; ?><a href="/" target="_blank">Open the website</a><a href="?p=logout">Sign out</a></nav></details></header>
<?php endif; ?>
<main><?php if ($nav) echo '<h1>' . h($title) . '</h1>'; if ($flash) echo '<p class="flash" role="status">' . h($flash) . '</p>'; $body(); ?></main>
</body></html><?php
}
