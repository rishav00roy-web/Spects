<?php
// spects.in front door. Before the launch time (Settings → "Website opens") it shows the launch banner
// with a countdown; from that moment it shows the full site. Add ?preview=1 to see the full site early.
require_once __DIR__ . '/inc/layout.php';

header('Cache-Control: no-cache');
if (launched() || isset($_GET['preview'])) {
    require __DIR__ . '/home.php';
    exit;
}

$at = '2026-12-17 18:00';
try { $at = setting('launch_at') ?: $at; } catch (Throwable $e) { /* keep default */ }
$iso = date('c', strtotime($at . ' Asia/Kolkata'));
echo preg_replace('/data-launch="[^"]*"/', 'data-launch="' . htmlspecialchars($iso, ENT_QUOTES) . '"', (string)file_get_contents(__DIR__ . '/index.html'), 1);
