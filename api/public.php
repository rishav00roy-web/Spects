<?php
// Read-only data for the public pages. GET public.php?r=site|upl|gallery|faq|pay
require __DIR__ . '/_lib.php';

$r = $_GET['r'] ?? 'site';
try {
    switch ($r) {
        case 'site':    json_out(site(), 200, 30);
        case 'live':    json_out(['live' => live_fixtures()], 200, 15);
        case 'upl':     json_out(upl(), 200, 20);
        case 'gallery': json_out(gallery(), 200, 60);
        case 'faq':     json_out(faq(), 200, 60);
        case 'pay':     json_out(pay_info(), 200, 60);
        default:        fail('Unknown request', 404);
    }
} catch (Throwable $e) {
    error_log('spects public: ' . $e->getMessage());
    fail('Server busy, please try again', 500);
}

function public_settings(): array
{
    $s = settings();
    $keys = ['launch_at', 'entries_close', 'first_ball', 'finale', 'registrations_open', 'entry_fee', 'whatsapp', 'phone',
        'whatsapp_channel', 'instagram', 'youtube', 'facebook', 'venue_name', 'venue_address', 'venue_notes', 'voting_open', 'banner_text'];
    $out = [];
    foreach ($keys as $k) $out[$k] = (string)($s[$k] ?? '');
    return $out;
}

function site(): array
{
    return [
        'settings' => public_settings(),
        'news' => news_list(6),
        'sponsors' => sponsors_list(),
        'live' => live_fixtures(),
        'next' => next_fixture(),
    ];
}

function news_list(int $limit): array
{
    $rows = q("SELECT id, title, body, title_hi, body_hi, source, link, media_id, published_on FROM news
               WHERE source = '' AND published_on <= CURDATE() ORDER BY published_on DESC, id DESC LIMIT " . (int)$limit)->fetchAll();
    foreach ($rows as &$n) { $n['image'] = media_url($n['media_id'] ? (int)$n['media_id'] : null, 'm'); unset($n['media_id']); }
    return $rows;
}

function sponsors_list(): array
{
    $rows = q("SELECT name, tier, url, logo_id FROM sponsors ORDER BY sort, id")->fetchAll();
    foreach ($rows as &$s) { $s['logo'] = media_url($s['logo_id'] ? (int)$s['logo_id'] : null, 'm'); unset($s['logo_id']); }
    return $rows;
}

function teams_by_id(): array
{
    $out = [];
    foreach (q("SELECT * FROM teams ORDER BY sort, name")->fetchAll() as $t) {
        $out[(int)$t['id']] = [
            'id' => (int)$t['id'], 'name' => $t['name'], 'short' => $t['short'] ?: initials($t['name']), 'city' => $t['city'],
            'type' => $t['uni_type'], 'captain' => $t['captain'], 'group' => $t['group_name'],
            'squad' => array_values(array_filter(array_map('trim', preg_split('/[\n,]+/', (string)$t['squad'])))),
            'logo' => media_url($t['logo_id'] ? (int)$t['logo_id'] : null, 't'),
        ];
    }
    return $out;
}

function initials(string $name): string
{
    $w = preg_split('/\s+/', preg_replace('/[^\p{L}\s]/u', '', $name) ?? '');
    $s = '';
    foreach ($w as $x) if ($x !== '' && !in_array(strtolower($x), ['of', 'the', 'and'], true)) $s .= mb_substr($x, 0, 1);
    return mb_strtoupper(mb_substr($s, 0, 4));
}

function overs(?int $balls): string
{
    if ($balls === null) return '';
    return intdiv($balls, 6) . ($balls % 6 ? '.' . ($balls % 6) : '');
}

function fixture_out(array $f, array $teams): array
{
    $side = function (string $p) use ($f, $teams) {
        $tid = $f[$p . '_id'] ?? null;
        $n = $p === 'team1' ? 't1' : 't2';
        $runs = $f[$n . '_runs'];
        return [
            'team' => $tid && isset($teams[(int)$tid]) ? $teams[(int)$tid] : null,
            'score' => $runs === null ? '' : $runs . '/' . (int)$f[$n . '_wkts'] . ($f[$n . '_balls'] !== null ? ' (' . overs((int)$f[$n . '_balls']) . ')' : ''),
        ];
    };
    return [
        'id' => (int)$f['id'], 'no' => (int)$f['match_no'], 'stage' => $f['stage'], 'group' => $f['group_name'],
        'starts_at' => str_replace(' ', 'T', $f['starts_at']) . '+05:30', 'ground' => $f['ground'], 'status' => $f['status'],
        'a' => $side('team1'), 'b' => $side('team2'), 'result' => $f['result'], 'summary' => $f['summary'],
        'note' => $f['live_note'], 'potm' => $f['potm'], 'potm_note' => $f['potm_note'],
        'potm_photo' => media_url($f['potm_media_id'] ? (int)$f['potm_media_id'] : null, 'm'),
        'scorecard' => $f['scorecard_url'], 'updated' => $f['updated_at'],
    ];
}

function live_fixtures(): array
{
    $teams = teams_by_id();
    $rows = q("SELECT * FROM fixtures WHERE status='live' OR (status='done' AND updated_at > NOW() - INTERVAL 6 HOUR) ORDER BY status='live' DESC, starts_at")->fetchAll();
    return array_map(function ($f) use ($teams) { return fixture_out($f, $teams); }, $rows);
}

function next_fixture(): ?array
{
    $f = q("SELECT * FROM fixtures WHERE status='upcoming' AND starts_at > NOW() - INTERVAL 3 HOUR ORDER BY starts_at LIMIT 1")->fetch();
    return $f ? fixture_out($f, teams_by_id()) : null;
}

function upl(): array
{
    $teams = teams_by_id();
    $fx = array_map(function ($f) use ($teams) { return fixture_out($f, $teams); },
        q("SELECT * FROM fixtures ORDER BY starts_at, match_no")->fetchAll());

    $cands = q("SELECT c.id, c.name, c.team, c.media_id, COUNT(v.id) AS votes FROM candidates c LEFT JOIN votes v ON v.candidate_id=c.id
                WHERE c.active=1 GROUP BY c.id ORDER BY c.name")->fetchAll();
    foreach ($cands as &$c) { $c['photo'] = media_url($c['media_id'] ? (int)$c['media_id'] : null, 't'); $c['votes'] = (int)$c['votes']; $c['id'] = (int)$c['id']; unset($c['media_id']); }

    return [
        'settings' => public_settings(),
        'teams' => array_values($teams),
        'fixtures' => $fx,
        'points' => points_table($teams),
        'candidates' => $cands,
    ];
}

/** League table: 2 points a win, 1 for a tie or no result. Net run rate uses the full quota of overs when a side is all out. */
function points_table(array $teams): array
{
    $quota = max(1, (int)setting('overs')) * 6;
    $tab = [];
    foreach ($teams as $id => $t) {
        $tab[$id] = ['team' => $t['name'], 'short' => $t['short'], 'logo' => $t['logo'], 'group' => $t['group'],
            'p' => 0, 'w' => 0, 'l' => 0, 't' => 0, 'nr' => 0, 'pts' => 0, 'rf' => 0, 'bf' => 0, 'ra' => 0, 'bb' => 0];
    }
    $rows = q("SELECT * FROM fixtures WHERE status='done' AND result<>'' AND stage='League'")->fetchAll();
    foreach ($rows as $f) {
        $a = (int)$f['team1_id']; $b = (int)$f['team2_id'];
        if (!isset($tab[$a], $tab[$b])) continue;
        $tab[$a]['p']++; $tab[$b]['p']++;
        switch ($f['result']) {
            case 't1': $tab[$a]['w']++; $tab[$b]['l']++; $tab[$a]['pts'] += 2; break;
            case 't2': $tab[$b]['w']++; $tab[$a]['l']++; $tab[$b]['pts'] += 2; break;
            case 'tie': $tab[$a]['t']++; $tab[$b]['t']++; $tab[$a]['pts']++; $tab[$b]['pts']++; break;
            default: $tab[$a]['nr']++; $tab[$b]['nr']++; $tab[$a]['pts']++; $tab[$b]['pts']++; continue 2;
        }
        $b1 = (int)$f['t1_wkts'] >= 10 ? $quota : (int)$f['t1_balls'];
        $b2 = (int)$f['t2_wkts'] >= 10 ? $quota : (int)$f['t2_balls'];
        $tab[$a]['rf'] += (int)$f['t1_runs']; $tab[$a]['bf'] += $b1; $tab[$a]['ra'] += (int)$f['t2_runs']; $tab[$a]['bb'] += $b2;
        $tab[$b]['rf'] += (int)$f['t2_runs']; $tab[$b]['bf'] += $b2; $tab[$b]['ra'] += (int)$f['t1_runs']; $tab[$b]['bb'] += $b1;
    }
    foreach ($tab as &$r) {
        $r['nrr'] = ($r['bf'] && $r['bb']) ? round($r['rf'] / ($r['bf'] / 6) - $r['ra'] / ($r['bb'] / 6), 3) : 0.0;
        unset($r['rf'], $r['bf'], $r['ra'], $r['bb']);
    }
    $tab = array_values($tab);
    usort($tab, function ($x, $y) {
        return [$x['group'], -$x['pts'], -$x['nrr'], $x['team']] <=> [$y['group'], -$y['pts'], -$y['nrr'], $y['team']];
    });
    return $tab;
}

function gallery(): array
{
    $photos = q("SELECT id, w, h, caption FROM media WHERE kind='gallery' ORDER BY sort DESC, id DESC")->fetchAll();
    foreach ($photos as &$p) { $p['thumb'] = media_url((int)$p['id'], 't'); $p['full'] = media_url((int)$p['id'], 'l'); unset($p['id']); }
    $videos = q("SELECT url, caption FROM media WHERE kind='video' ORDER BY sort DESC, id DESC")->fetchAll();
    foreach ($videos as &$v) $v['youtube'] = youtube_id($v['url']);
    $press = q("SELECT title, source, link, published_on, media_id FROM news WHERE source<>'' ORDER BY published_on DESC, id DESC")->fetchAll();
    foreach ($press as &$n) { $n['image'] = media_url($n['media_id'] ? (int)$n['media_id'] : null, 'l'); unset($n['media_id']); }
    return ['photos' => $photos, 'videos' => array_values(array_filter($videos, function ($v) { return $v['youtube']; })), 'press' => $press];
}

function youtube_id(string $url): string
{
    return preg_match('~(?:youtu\.be/|v=|/embed/|/shorts/|/live/)([A-Za-z0-9_-]{11})~', $url, $m) ? $m[1] : '';
}

function faq(): array
{
    $downloads = q("SELECT id, caption, mime FROM media WHERE kind='download' ORDER BY sort, id")->fetchAll();
    foreach ($downloads as &$d) { $d['url'] = media_url((int)$d['id']); unset($d['id']); }
    return ['faq' => q("SELECT q, a, q_hi, a_hi FROM faq ORDER BY sort, id")->fetchAll(), 'downloads' => $downloads, 'settings' => public_settings()];
}

function pay_info(): array
{
    return ['fee' => (int)setting('entry_fee'), 'upi_id' => setting('upi_id'), 'upi_name' => setting('upi_name')];
}
