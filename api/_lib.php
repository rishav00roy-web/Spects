<?php
// SPECTS shared server code: settings file, database, schema, helpers.
// The settings file (database password, salt) lives OUTSIDE public_html and is never in git.

declare(strict_types=1);
date_default_timezone_set('Asia/Kolkata');

function cfg(?string $key = null)
{
    static $c = null;
    if ($c === null) {
        $path = getenv('SPECTS_CONFIG') ?: dirname(__DIR__, 2) . '/spects-config.php';
        if (!is_file($path)) {
            http_response_code(503);
            exit('Settings file missing');
        }
        $c = require $path;
        $c += ['data_dir' => dirname(__DIR__, 2) . '/spects-data'];
    }
    return $key === null ? $c : ($c[$key] ?? null);
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . cfg('db_host') . ';dbname=' . cfg('db_name') . ';charset=utf8mb4',
            cfg('db_user'),
            cfg('db_pass'),
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]
        );
        $pdo->exec("SET time_zone = '+05:30'");
        migrate($pdo);
    }
    return $pdo;
}

function q(string $sql, array $args = []): PDOStatement
{
    $st = db()->prepare($sql);
    $st->execute($args);
    return $st;
}

// Tables are created on first use. Bump SCHEMA_VERSION and add to the list to change them.
const SCHEMA_VERSION = 2;

function migrate(PDO $pdo): void
{
    $pdo->exec("CREATE TABLE IF NOT EXISTS settings (k VARCHAR(64) PRIMARY KEY, v MEDIUMTEXT NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $v = (int)($pdo->query("SELECT v FROM settings WHERE k='schema_version'")->fetchColumn() ?: 0);
    if ($v >= SCHEMA_VERSION) return;

    $t = "ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
    $pdo->exec("CREATE TABLE IF NOT EXISTS registrations (
        id INT AUTO_INCREMENT PRIMARY KEY, ref VARCHAR(16) NOT NULL UNIQUE,
        university VARCHAR(200) NOT NULL, uni_type VARCHAR(20) NOT NULL DEFAULT '', city VARCHAR(100) NOT NULL,
        manager VARCHAR(120) NOT NULL, phone VARCHAR(20) NOT NULL, email VARCHAR(160) NOT NULL DEFAULT '',
        captain VARCHAR(120) NOT NULL DEFAULT '', status VARCHAR(20) NOT NULL DEFAULT 'new', notes TEXT,
        dup_of INT NULL, ip_hash CHAR(16) NOT NULL DEFAULT '', created_at DATETIME NOT NULL, INDEX(phone)) $t");
    $pdo->exec("CREATE TABLE IF NOT EXISTS enquiries (
        id INT AUTO_INCREMENT PRIMARY KEY, kind VARCHAR(20) NOT NULL, name VARCHAR(120) NOT NULL, phone VARCHAR(20) NOT NULL,
        email VARCHAR(160) NOT NULL DEFAULT '', org VARCHAR(200) NOT NULL DEFAULT '', city VARCHAR(100) NOT NULL DEFAULT '',
        category VARCHAR(80) NOT NULL DEFAULT '', age VARCHAR(10) NOT NULL DEFAULT '', link VARCHAR(500) NOT NULL DEFAULT '',
        message TEXT, status VARCHAR(20) NOT NULL DEFAULT 'new', ip_hash CHAR(16) NOT NULL DEFAULT '',
        created_at DATETIME NOT NULL, INDEX(kind)) $t");
    $pdo->exec("CREATE TABLE IF NOT EXISTS payments (
        id INT AUTO_INCREMENT PRIMARY KEY, ref VARCHAR(16) NOT NULL, payer VARCHAR(120) NOT NULL, phone VARCHAR(20) NOT NULL,
        amount INT NOT NULL, utr VARCHAR(40) NOT NULL, status VARCHAR(20) NOT NULL DEFAULT 'to check',
        ip_hash CHAR(16) NOT NULL DEFAULT '', created_at DATETIME NOT NULL, INDEX(ref)) $t");
    $pdo->exec("CREATE TABLE IF NOT EXISTS media (
        id INT AUTO_INCREMENT PRIMARY KEY, kind VARCHAR(20) NOT NULL, file VARCHAR(100) NOT NULL DEFAULT '',
        mime VARCHAR(60) NOT NULL DEFAULT '', w INT NOT NULL DEFAULT 0, h INT NOT NULL DEFAULT 0,
        url VARCHAR(500) NOT NULL DEFAULT '', caption VARCHAR(300) NOT NULL DEFAULT '', sort INT NOT NULL DEFAULT 0,
        created_at DATETIME NOT NULL, INDEX(kind)) $t");
    $pdo->exec("CREATE TABLE IF NOT EXISTS news (
        id INT AUTO_INCREMENT PRIMARY KEY, title VARCHAR(200) NOT NULL, body TEXT, title_hi VARCHAR(200) NOT NULL DEFAULT '',
        body_hi TEXT, source VARCHAR(120) NOT NULL DEFAULT '', link VARCHAR(500) NOT NULL DEFAULT '',
        media_id INT NULL, published_on DATE NOT NULL, created_at DATETIME NOT NULL) $t");
    $pdo->exec("CREATE TABLE IF NOT EXISTS teams (
        id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(200) NOT NULL, short VARCHAR(12) NOT NULL DEFAULT '',
        city VARCHAR(100) NOT NULL DEFAULT '', uni_type VARCHAR(20) NOT NULL DEFAULT '', captain VARCHAR(120) NOT NULL DEFAULT '',
        squad TEXT, group_name VARCHAR(20) NOT NULL DEFAULT '', logo_id INT NULL, sort INT NOT NULL DEFAULT 0) $t");
    $pdo->exec("CREATE TABLE IF NOT EXISTS fixtures (
        id INT AUTO_INCREMENT PRIMARY KEY, match_no INT NOT NULL DEFAULT 0, stage VARCHAR(30) NOT NULL DEFAULT 'League',
        group_name VARCHAR(20) NOT NULL DEFAULT '', starts_at DATETIME NOT NULL, ground VARCHAR(160) NOT NULL DEFAULT '',
        team1_id INT NULL, team2_id INT NULL, status VARCHAR(12) NOT NULL DEFAULT 'upcoming',
        t1_runs INT NULL, t1_wkts INT NULL, t1_balls INT NULL, t2_runs INT NULL, t2_wkts INT NULL, t2_balls INT NULL,
        result VARCHAR(4) NOT NULL DEFAULT '', summary VARCHAR(300) NOT NULL DEFAULT '', live_note VARCHAR(300) NOT NULL DEFAULT '',
        potm VARCHAR(120) NOT NULL DEFAULT '', potm_note VARCHAR(200) NOT NULL DEFAULT '', potm_media_id INT NULL,
        scorecard_url VARCHAR(500) NOT NULL DEFAULT '', updated_at DATETIME NOT NULL) $t");
    $pdo->exec("CREATE TABLE IF NOT EXISTS sponsors (
        id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(160) NOT NULL, tier VARCHAR(40) NOT NULL DEFAULT 'Associate partner',
        url VARCHAR(500) NOT NULL DEFAULT '', logo_id INT NULL, sort INT NOT NULL DEFAULT 0) $t");
    $pdo->exec("CREATE TABLE IF NOT EXISTS faq (
        id INT AUTO_INCREMENT PRIMARY KEY, q VARCHAR(300) NOT NULL, a TEXT, q_hi VARCHAR(300) NOT NULL DEFAULT '',
        a_hi TEXT, sort INT NOT NULL DEFAULT 0) $t");
    $pdo->exec("CREATE TABLE IF NOT EXISTS candidates (
        id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(120) NOT NULL, team VARCHAR(200) NOT NULL DEFAULT '',
        media_id INT NULL, active TINYINT NOT NULL DEFAULT 1) $t");
    $pdo->exec("CREATE TABLE IF NOT EXISTS votes (
        id INT AUTO_INCREMENT PRIMARY KEY, candidate_id INT NOT NULL, phone VARCHAR(20) NOT NULL UNIQUE,
        ip_hash CHAR(16) NOT NULL DEFAULT '', created_at DATETIME NOT NULL) $t");
    $pdo->exec("CREATE TABLE IF NOT EXISTS hits (
        id BIGINT AUTO_INCREMENT PRIMARY KEY, day DATE NOT NULL, path VARCHAR(120) NOT NULL, src VARCHAR(80) NOT NULL DEFAULT '',
        ref_host VARCHAR(120) NOT NULL DEFAULT '', device VARCHAR(10) NOT NULL DEFAULT '', lang VARCHAR(4) NOT NULL DEFAULT '',
        visitor CHAR(16) NOT NULL, created_at DATETIME NOT NULL, INDEX(day), INDEX(visitor)) $t");
    $pdo->exec("CREATE TABLE IF NOT EXISTS throttle (
        id BIGINT AUTO_INCREMENT PRIMARY KEY, bucket VARCHAR(40) NOT NULL, ip_hash CHAR(16) NOT NULL,
        at DATETIME NOT NULL, INDEX(bucket, ip_hash, at)) $t");

    if ($v === 0) seed($pdo);
    if ($v < 2) { // 17 Dec 2026: the only contact number is now 62043 62330.
        foreach ([['74885 11660', '62043 62330'], ['7488511660', '6204362330']] as [$a, $b]) {
            $pdo->prepare("UPDATE settings SET v = REPLACE(v, ?, ?)")->execute([$a, $b]);
            $pdo->prepare("UPDATE faq SET a = REPLACE(a, ?, ?), a_hi = REPLACE(a_hi, ?, ?)")->execute([$a, $b, $a, $b]);
        }
        // Social accounts (Rishav, 17 Dec 2026): fill any that admin left empty.
        foreach (['instagram' => 'https://www.instagram.com/spects.official/', 'youtube' => 'https://www.youtube.com/@spectsofficial',
                  'facebook' => 'https://www.facebook.com/profile.php?id=61597941620243'] as $k => $url) {
            $pdo->prepare("UPDATE settings SET v = ? WHERE k = ? AND v = ''")->execute([$url, $k]);
        }
    }
    $pdo->prepare("REPLACE INTO settings (k, v) VALUES ('schema_version', ?)")->execute([(string)SCHEMA_VERSION]);
}

function seed(PDO $pdo): void
{
    $faq = [
        ['Who can enter a team?', 'Cricket teams from government and private universities. One team per university.',
         'कौन टीम भेज सकता है?', 'सरकारी और निजी विश्वविद्यालयों की क्रिकेट टीमें। हर विश्वविद्यालय से एक टीम।'],
        ['What is the last date to enter?', '27 January 2027. Register on this website before then; SPECTS will call you with the full entry form and rules.',
         'टीम भेजने की अंतिम तिथि क्या है?', '27 जनवरी 2027। उससे पहले इस वेबसाइट पर पंजीकरण करें, SPECTS आपको पूरा प्रवेश फ़ॉर्म और नियम भेजेगा।'],
        ['When and where are the matches?', 'From 7 to 17 March 2027 in Patna, Bihar. The grand finale is on 17 March. The ground and the fixture list will be posted here.',
         'मैच कब और कहाँ होंगे?', '7 से 17 मार्च 2027, पटना, बिहार में। फ़ाइनल 17 मार्च को। मैदान और मैचों की सूची यहीं दी जाएगी।'],
        ['Which universities can enter?', 'Government and private universities from anywhere in India. More than 16 teams will play in Season 01.',
         'कौन से विश्वविद्यालय भाग ले सकते हैं?', 'भारत के किसी भी राज्य के सरकारी और निजी विश्वविद्यालय। सीज़न 01 में 16 से ज़्यादा टीमें खेलेंगी।'],
        ['Who do I call with questions?', 'Krishna Patel, Director, on +91 62043 62330. You can also message on WhatsApp.',
         'सवालों के लिए किससे बात करें?', 'कृष्णा पटेल, निदेशक, +91 62043 62330 पर। आप WhatsApp पर भी संदेश भेज सकते हैं।'],
    ];
    $st = $pdo->prepare("INSERT INTO faq (q, a, q_hi, a_hi, sort) VALUES (?,?,?,?,?)");
    foreach ($faq as $i => $f) $st->execute([$f[0], $f[1], $f[2], $f[3], $i]);

    $now = date('Y-m-d H:i:s');
    $st = $pdo->prepare("INSERT INTO news (title, body, title_hi, body_hi, published_on, created_at) VALUES (?,?,?,?,?,?)");
    $st->execute(['UPL Season 01 announced to the press',
        'SPECTS presented the University Premier League (UPL) to print, electronic and digital media at Hotel Matrya International, Boring Road, Patna: university teams from across India, matches from 7 to 17 March 2027.',
        'UPL सीज़न 01 की प्रेस में घोषणा',
        'SPECTS ने होटल Matrya International, बोरिंग रोड, पटना में प्रिंट, इलेक्ट्रॉनिक और डिजिटल मीडिया के सामने यूनिवर्सिटी प्रीमियर लीग (UPL) प्रस्तुत की: पूरे भारत की विश्वविद्यालय टीमें, 7 से 17 मार्च 2027 तक मैच।',
        '2026-12-07', $now]);
    $st->execute(['spects.in is live',
        'Our official website opens with UPL Season 01 registrations. News, fixtures and results will be posted here first.',
        'spects.in अब लाइव है',
        'हमारी आधिकारिक वेबसाइट UPL सीज़न 01 पंजीकरण के साथ खुल गई है। समाचार, मैच और नतीजे सबसे पहले यहीं मिलेंगे।',
        '2026-12-17', $now]);
}

// ---- settings -------------------------------------------------------------

const SETTING_DEFAULTS = [
    'launch_at' => '',      // empty = full site; a future time (IST) shows the banner with a countdown until then
    'entries_close' => '2027-01-27 23:59',
    'first_ball' => '2027-03-07 09:00',
    'finale' => '2027-03-17',
    'registrations_open' => '1',
    'entry_fee' => '0',                     // rupees; 0 hides the payment step
    'upi_id' => '',
    'upi_name' => 'SPECTS',
    'whatsapp' => '916204362330',
    'phone' => '+91 62043 62330',
    'whatsapp_channel' => '',
    'instagram' => 'https://www.instagram.com/spects.official/',
    'youtube' => 'https://www.youtube.com/@spectsofficial',
    'facebook' => 'https://www.facebook.com/profile.php?id=61597941620243',
    'alert_email' => 'support@spects.in',
    'venue_name' => '',
    'venue_address' => 'Patna, Bihar',
    'venue_notes' => '',
    'overs' => '20',
    'voting_open' => '0',
];

function settings(): array
{
    static $s = null;
    if ($s === null) {
        $s = SETTING_DEFAULTS;
        foreach (q("SELECT k, v FROM settings")->fetchAll() as $r) $s[$r['k']] = $r['v'];
    }
    return $s;
}

function setting(string $k): string
{
    return (string)(settings()[$k] ?? '');
}

function save_setting(string $k, string $v): void
{
    q("REPLACE INTO settings (k, v) VALUES (?, ?)", [$k, $v]);
}

// ---- request helpers ------------------------------------------------------

/** Secret used to scramble IP addresses. From the settings file, else made once and kept in the database. */
function salt(): string
{
    $s = (string)cfg('salt');
    if ($s !== '') return $s;
    $s = setting('salt');
    if ($s === '') { $s = bin2hex(random_bytes(32)); save_setting('salt', $s); }
    return $s;
}

function ip_hash(): string
{
    $ip = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '';
    $ip = trim(explode(',', $ip)[0]);
    return substr(hash('sha256', salt() . '|' . $ip), 0, 16);
}

function json_out($data, int $code = 200, int $cache = 0): void
{
    http_response_code($code);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: ' . ($cache ? "public, max-age=$cache" : 'no-store'));
    header('X-Content-Type-Options: nosniff');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function fail(string $msg, int $code = 400): void
{
    json_out(['ok' => false, 'error' => $msg], $code);
}

/** Allow $max actions per $minutes for this visitor in $bucket; records the action. */
function throttle(string $bucket, int $max, int $minutes): bool
{
    $ip = ip_hash();
    $n = (int)q("SELECT COUNT(*) FROM throttle WHERE bucket=? AND ip_hash=? AND at > NOW() - INTERVAL ? MINUTE", [$bucket, $ip, $minutes])->fetchColumn();
    if ($n >= $max) return false;
    q("INSERT INTO throttle (bucket, ip_hash, at) VALUES (?,?,NOW())", [$bucket, $ip]);
    if (random_int(1, 50) === 1) q("DELETE FROM throttle WHERE at < NOW() - INTERVAL 2 DAY");
    return true;
}

function clean(string $s, int $max = 200): string
{
    $s = trim(preg_replace('/\s+/u', ' ', $s) ?? '');
    return mb_substr($s, 0, $max);
}

function phone10(string $s): string
{
    $d = preg_replace('/\D/', '', $s) ?? '';
    if (strlen($d) === 12 && str_starts_with($d, '91')) $d = substr($d, 2);
    if (strlen($d) === 11 && $d[0] === '0') $d = substr($d, 1);
    return preg_match('/^[6-9]\d{9}$/', $d) ? $d : '';
}

function media_url(?int $id, string $size = ''): ?string
{
    return $id ? '/api/media.php?id=' . $id . ($size ? '&s=' . $size : '') : null;
}

function notify(string $subject, string $body): void
{
    $to = setting('alert_email');
    if ($to === '') return;
    $headers = "From: SPECTS website <noreply@spects.in>\r\nContent-Type: text/plain; charset=utf-8";
    @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers);
}

function data_dir(string $sub = ''): string
{
    $d = rtrim((string)cfg('data_dir'), '/') . ($sub ? '/' . $sub : '');
    if (!is_dir($d)) @mkdir($d, 0750, true);
    return $d;
}
