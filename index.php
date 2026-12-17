<?php
// spects.in front door. Before the launch time (Settings → "Website opens") it shows the launch banner
// with a countdown once an opening time is set; from that moment it shows the full site. Add ?preview=1 to see the full site early.
require_once __DIR__ . '/inc/layout.php';

header('Cache-Control: no-cache');
if (launched() || (isset($_GET['preview']) && !SITE_DOWN)) {
    require __DIR__ . '/home.php';
    exit;
}

// The countdown clock only runs once an opening time is set in Settings.
$at = '';
try { $at = trim((string)setting('launch_at')); } catch (Throwable $e) { /* use the inauguration time */ }
if ($at === '') $at = LAUNCH_AT;
$t = $at === '' ? false : strtotime($at . ' Asia/Kolkata');
$iso = $t === false ? '' : date('c', $t);
$page = preg_replace('/data-launch="[^"]*"/', 'data-launch="' . htmlspecialchars($iso, ENT_QUOTES) . '"', (string)file_get_contents(__DIR__ . '/index.html'), 1);
$intro = $t === false ? '' : (string)file_get_contents(__DIR__ . '/inc/intro.html');
echo str_replace('<!--INTRO-->', $intro, $page);
