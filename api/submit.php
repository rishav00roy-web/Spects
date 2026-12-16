<?php
// Form submissions from the public pages. POST JSON {form: register|sponsor|volunteer|talent|payment|vote, ...}
require __DIR__ . '/_lib.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') fail('Use POST', 405);
$in = json_decode((string)file_get_contents('php://input'), true);
if (!is_array($in)) fail('Bad request');

// Bots: a hidden field people never see, and a form sent faster than a person can type.
if (!empty($in['website'])) json_out(['ok' => true, 'ref' => 'UPL-000']);
$started = (int)($in['t'] ?? 0);
if ($started && (microtime(true) * 1000 - $started) < 2500) fail('Please check your details and send again.');

$form = (string)($in['form'] ?? '');
try {
    switch ($form) {
        case 'register': register($in);
        case 'sponsor':
        case 'volunteer':
        case 'talent':   enquiry($form, $in);
        case 'payment':  payment($in);
        case 'vote':     vote($in);
        default:         fail('Unknown form', 404);
    }
} catch (Throwable $e) {
    error_log('spects submit: ' . $e->getMessage());
    fail('Something went wrong on our side. Please try again, or call ' . setting('phone') . '.', 500);
}

function need(array $in, string $k, int $max = 200): string
{
    $v = clean((string)($in[$k] ?? ''), $max);
    if ($v === '') fail('Please fill in every required detail.');
    return $v;
}

function need_phone(array $in): string
{
    $p = phone10((string)($in['phone'] ?? ''));
    if ($p === '') fail('Please enter a valid 10-digit mobile number.');
    return $p;
}

function opt_email(array $in): string
{
    $e = clean((string)($in['email'] ?? ''), 160);
    if ($e !== '' && !filter_var($e, FILTER_VALIDATE_EMAIL)) fail('Please check the email address.');
    return $e;
}

function register(array $in): void
{
    if (setting('registrations_open') !== '1' || strtotime(setting('entries_close')) < time()) fail('Team entries for Season 01 are closed.');
    if (!throttle('register', 8, 60)) fail('Too many entries from this connection. Please call us instead.', 429);

    $uni = need($in, 'university');
    $city = need($in, 'city', 100);
    $manager = need($in, 'name', 120);
    $phone = need_phone($in);
    $email = opt_email($in);
    $type = in_array($in['uni_type'] ?? '', ['Government', 'Private'], true) ? $in['uni_type'] : '';
    $captain = clean((string)($in['captain'] ?? ''), 120);

    $dup = q("SELECT id, ref FROM registrations WHERE phone=? ORDER BY id LIMIT 1", [$phone])->fetch();
    $pdo = db();
    $pdo->beginTransaction();
    q("INSERT INTO registrations (ref, university, uni_type, city, manager, phone, email, captain, dup_of, ip_hash, created_at)
       VALUES (?,?,?,?,?,?,?,?,?,?,NOW())", ['tmp-' . bin2hex(random_bytes(5)), $uni, $type, $city, $manager, $phone, $email, $captain, $dup ? $dup['id'] : null, ip_hash()]);
    $id = (int)$pdo->lastInsertId();
    $ref = sprintf('UPL-%03d', $id);
    q("UPDATE registrations SET ref=? WHERE id=?", [$ref, $id]);
    $pdo->commit();

    notify("New UPL entry $ref: $uni", "Entry $ref\nUniversity: $uni ($type)\nCity: $city\nTeam manager: $manager\nMobile: $phone\nEmail: $email\nCaptain: $captain"
        . ($dup ? "\n\nNote: this mobile number already registered as {$dup['ref']}." : '') . "\n\nSee all entries: https://spects.in/admin/");

    json_out(['ok' => true, 'ref' => $ref, 'fee' => (int)setting('entry_fee'), 'duplicate' => $dup ? $dup['ref'] : null]);
}

function enquiry(string $kind, array $in): void
{
    if (!throttle($kind, 6, 60)) fail('Too many messages from this connection. Please call us instead.', 429);
    $name = need($in, 'name', 120);
    $phone = need_phone($in);
    $email = opt_email($in);
    $org = clean((string)($in['org'] ?? ''), 200);
    $city = clean((string)($in['city'] ?? ''), 100);
    $cat = clean((string)($in['category'] ?? ''), 80);
    $age = clean((string)($in['age'] ?? ''), 10);
    $link = clean((string)($in['link'] ?? ''), 500);
    $msg = mb_substr(trim((string)($in['message'] ?? '')), 0, 2000);

    if ($kind === 'sponsor' && $org === '') fail('Please tell us the company or brand name.');
    if ($kind === 'talent') {
        if ($cat === '' || $city === '') fail('Please fill in every required detail.');
        if ($link !== '' && !preg_match('~^https?://~i', $link)) $link = 'https://' . $link;
        if ($link !== '' && !filter_var($link, FILTER_VALIDATE_URL)) fail('Please check the video link.');
    }
    if ($kind === 'volunteer' && $cat === '') fail('Please choose how you would like to help.');

    q("INSERT INTO enquiries (kind, name, phone, email, org, city, category, age, link, message, ip_hash, created_at) VALUES (?,?,?,?,?,?,?,?,?,?,?,NOW())",
        [$kind, $name, $phone, $email, $org, $city, $cat, $age, $link, $msg, ip_hash()]);
    $labels = ['sponsor' => 'sponsor enquiry', 'volunteer' => 'volunteer', 'talent' => 'talent search application'];
    notify('New ' . $labels[$kind] . ": $name", "Name: $name\nMobile: $phone\nEmail: $email\nOrganisation: $org\nCity: $city\nCategory: $cat\nAge: $age\nLink: $link\n\n$msg\n\nhttps://spects.in/admin/");
    json_out(['ok' => true]);
}

function payment(array $in): void
{
    if (!throttle('payment', 6, 60)) fail('Too many tries. Please call us instead.', 429);
    $ref = strtoupper(clean((string)($in['ref'] ?? ''), 16));
    if (!q("SELECT 1 FROM registrations WHERE ref=?", [$ref])->fetchColumn()) fail('We could not find that entry number. It looks like UPL-014.');
    $payer = need($in, 'name', 120);
    $phone = need_phone($in);
    $utr = preg_replace('/[^A-Za-z0-9]/', '', (string)($in['utr'] ?? '')) ?? '';
    if (strlen($utr) < 8) fail('Please enter the UPI transaction ID (UTR). It is in your payment app, usually 12 digits.');
    $amount = (int)setting('entry_fee');
    q("INSERT INTO payments (ref, payer, phone, amount, utr, ip_hash, created_at) VALUES (?,?,?,?,?,?,NOW())", [$ref, $payer, $phone, $amount, $utr, ip_hash()]);
    notify("Entry fee paid for $ref", "Entry: $ref\nPaid by: $payer ($phone)\nAmount: Rs $amount\nUTR: $utr\n\nCheck it in your bank app, then mark it in https://spects.in/admin/");
    json_out(['ok' => true]);
}

function vote(array $in): void
{
    if (setting('voting_open') !== '1') fail('Voting is closed.');
    if (!throttle('vote', 5, 60)) fail('Too many votes from this connection.', 429);
    $phone = need_phone($in);
    $cid = (int)($in['candidate'] ?? 0);
    if (!q("SELECT 1 FROM candidates WHERE id=? AND active=1", [$cid])->fetchColumn()) fail('Please choose a player.');
    try {
        q("INSERT INTO votes (candidate_id, phone, ip_hash, created_at) VALUES (?,?,?,NOW())", [$cid, $phone, ip_hash()]);
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') fail('This mobile number has already voted. One vote per number.');
        throw $e;
    }
    json_out(['ok' => true]);
}
