<?php
declare(strict_types=1);
/*
 * VentureXRCM form handler (contact, audit request, newsletter).
 * Requires PHP 7.4+ and a working mail() on the host (standard on cPanel).
 * Edit the two addresses below. FROM_EMAIL must be a mailbox on your own domain.
 */
const TO_EMAIL   = 'info@venturexrcm.com';
const FROM_EMAIL = 'no-reply@venturexrcm.com';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');
header('Cache-Control: no-store');

function out(int $code, array $data): void { http_response_code($code); echo json_encode($data); exit; }

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') out(405, ['ok' => false]);
$raw = file_get_contents('php://input', false, null, 0, 20000);
$d = json_decode($raw ?: '', true);
if (!is_array($d)) out(400, ['ok' => false]);

// Spam protection: honeypot, minimum fill time, per-IP rate limit (5 per hour)
if (!empty($d['hp'])) out(200, ['ok' => true]);
if ((int)($d['t'] ?? 0) < 3000) out(400, ['ok' => false]);
$ip = $_SERVER['REMOTE_ADDR'] ?? '0';
$file = sys_get_temp_dir() . '/vx_' . md5($ip);
$hits = is_file($file) ? array_values(array_filter(array_map('intval', explode(',', (string)file_get_contents($file))), fn($x) => $x > time() - 3600)) : [];
if (count($hits) >= 5) out(429, ['ok' => false]);

// Validate and clean input (server-side)
$subject = substr(trim(preg_replace('/[\r\n]+/', ' ', strip_tags((string)($d['subject'] ?? 'Website enquiry')))), 0, 120);
$fields = is_array($d['fields'] ?? null) ? $d['fields'] : [];
$lines = []; $email = '';
foreach (array_slice($fields, 0, 15, true) as $k => $v) {
    $k = substr(strip_tags((string)$k), 0, 60);
    $v = substr(trim(strip_tags((string)$v)), 0, 3000);
    if ($v === '') continue;
    if (stripos($k, 'email') !== false && filter_var($v, FILTER_VALIDATE_EMAIL)) $email = $v;
    $lines[] = "$k: $v";
}
if ($email === '' || count($lines) < 1) out(422, ['ok' => false]);

$body = implode("\n", $lines) . "\n\nSent from the VentureXRCM website.";
$headers = [
    'From' => 'VentureXRCM Website <' . FROM_EMAIL . '>',
    'Reply-To' => $email,
    'Content-Type' => 'text/plain; charset=UTF-8',
];
$ok = mail(TO_EMAIL, '=?UTF-8?B?' . base64_encode('[Website] ' . $subject) . '?=', $body, $headers);
if ($ok) { $hits[] = time(); @file_put_contents($file, implode(',', $hits), LOCK_EX); }
out($ok ? 200 : 500, ['ok' => $ok]);
