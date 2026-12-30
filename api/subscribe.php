<?php
/**
 * Site-wide signup checker. Every kyleandco.com signup form posts here
 * instead of straight to MailerLite.
 *
 *   <form action="/api/subscribe.php?f=inquiry" method="post" target="...">
 *
 * Why: MailerLite's public form endpoints accept an email with no other
 * fields, even when fields are marked Required, so bots post email-only
 * signups directly. This script enforces the required fields server-side,
 * drops honeypot hits, then adds the person to the same MailerLite group(s)
 * the old form did, via the MailerLite API.
 *
 * Token (this repo is public, never commit it), first one found wins:
 *   1) env var MAILERLITE_TOKEN
 *   2) untracked api/gate-secret.php      ->  <?php return 'TOKEN';
 *   3) untracked candidatefraud/api/gate-secret.php (same format)
 *
 * If MailerLite fails, the submission is emailed to ALERT_TO so no lead is lost.
 */

const ALERT_TO = 'info@kyleandco.com';

// Forms. Keys are what the site passes as ?f=. Groups and fields are fixed
// here so a caller can't add people to arbitrary groups or write other fields.
//   groups   = MailerLite group IDs (same groups the old MailerLite form used)
//   required = must be non-empty
//   allowed  = extra fields that are kept if sent (everything else is dropped)
$FORMS = [
  // General inquiry (homepage, research, vendors, webinar page, AI Council). Old form 185371122148050837.
  'inquiry' => [
    'groups'   => ['166912512954992016'], // Services interest
    'required' => ['name', 'last_name', 'company'],
    'allowed'  => ['job_title', 'what_would_you_like_help_with', 'anything_else_we_should_know'],
  ],
  // Newsletter (blog + research). Old form 155676694376613273 "Launch Page".
  'newsletter' => [
    'groups'   => [], // role group only (see $ROLES)
    'required' => ['name'],
    'allowed'  => ['last_name', 'company'],
  ],
  // TRL replay request. Old form 200051788948178271.
  'trl' => [
    'groups'   => ['200051765266089508'], // TRL Live — Replays and Updates
    'required' => ['name'],
    'allowed'  => ['last_name', 'job_title', 'company'],
  ],
  // AI Interviewers webinar, Feb 18 2027. Old form 207224885322187952.
  'webinar-ai-interviewers' => [
    'groups'   => ['207224880445260897'],
    'required' => ['name', 'last_name', 'company', 'job_title'],
    'allowed'  => ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content'],
  ],
  // HCAIC case study interest (WordPress post). Old form 197529964477679450.
  'case-study' => [
    'groups'   => ['197529956838803150'],
    'required' => ['name', 'company', 'job_title'],
    'allowed'  => ['last_name'],
  ],
  // Candidate Fraud webinar. Old form 191183634321900648.
  'cf-webinar' => [
    'groups'   => ['191183628187731037'],
    'required' => ['name'],
    'allowed'  => ['last_name', 'company'],
  ],
  // AI Council: Year Two Town Hall. Old form 194886965915551586.
  'townhall' => [
    'groups'   => ['194886957105415211'],
    'required' => ['name', 'last_name', 'company', 'persona'],
    'allowed'  => [],
  ],
  // AI Council: follow the Council. Old form 194449693277685436.
  'follow' => [
    'groups'   => ['194449684427703836'], // AI Council Website – Followers
    'required' => ['name'],
    'allowed'  => [],
  ],
  // AI Council: toolkit download gate. Old form 185316851276842065.
  'toolkit' => [
    'groups'   => ['182772537700124666'], // HCAIC Artifact Downloads
    'required' => ['name', 'last_name', 'job_title', 'company', 'persona'],
    'allowed'  => ['variant'],
  ],
  // AI Council: underwriting interest. Old form 159836007953335925.
  'underwriter' => [
    'groups'   => ['159835956659095212'],
    'required' => ['name', 'last_name', 'job_title', 'company',
                   'which_initiatives_are_you_interested_in_supporting',
                   'whats_your_main_objective_for_underwriting'],
    'allowed'  => ['anything_else_we_should_know'],
  ],
  // AI Council: apply to join. Old form 159825956656120991.
  'apply' => [
    'groups'   => ['159822197712487461'], // Council Membership
    'required' => ['name', 'job_title', 'company', 'linkedin_profile', 'council_name',
                   'what_would_you_hope_to_contribute_or_explore_in_this_council'],
    'allowed'  => ['anything_else_we_should_know'],
  ],
  // 2027 research agenda: join the Fraud Compass RFI. The group feeds the team RFI sheet.
  'agenda-rfi' => [
    'groups'   => ['207585325251299107'],
    'required' => ['name', 'company', 'persona', 'rfi_product_name', 'rfi_hiring_stage', 'rfi_paying_customers'],
    'allowed'  => ['last_name', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_content'],
  ],
  // 2027 research agenda: underwrite a study.
  'agenda-underwrite' => [
    'groups'   => ['207585325911902107'],
    'required' => ['name', 'company', 'persona', 'underwriting_studies', 'underwriting_message_for_buyers'],
    'allowed'  => ['last_name', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_content'],
  ],
  // 2027 research agenda: vendors who want to be kept in the loop. Same group and email as agenda-report.
  'agenda-loop' => [
    'groups'   => ['207585326861911399'],
    'required' => ['name', 'company', 'persona', 'reports_requested'],
    'allowed'  => ['last_name', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_content'],
  ],
  // 2027 research agenda: practitioners who want to be kept in the loop, and the 2026 fraud report.
  'agenda-report' => [
    'groups'   => ['207585326861911399'],
    'required' => ['name', 'job_title', 'persona', 'reports_requested'],
    'allowed'  => ['last_name', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_content'],
  ],
  // 2027 research agenda: tell me when a Compass opens.
  'agenda-opens' => [
    'groups'   => ['207585327507834575'],
    'required' => ['name', 'company', 'persona', 'compass_alerts_requested'],
    'allowed'  => ['last_name', 'utm_source', 'utm_medium', 'utm_campaign', 'utm_content'],
  ],
];

// Every form requires a role ("persona" field). It decides the main list group,
// added on top of the form's own groups. Press and Other get no main group.
const PRACTITIONER = '157018385748592505'; // 1. Practitioner
const VENDOR       = '157018878691509691'; // 2. Vendor
const CONSULTANT   = '157305477360780309'; // Consultant
$ROLES = [
  'HR leader / exec'     => PRACTITIONER,
  'HR business partner'  => PRACTITIONER,
  'Talent Acquisition'   => PRACTITIONER,
  'HR ops / HRIT'        => PRACTITIONER,
  'Practitioner'         => PRACTITIONER, // blog index radio
  'HR tech vendor'       => VENDOR,
  'Analyst / consultant' => CONSULTANT,
  'Press'                => null,
  'Other'                => null,
];

header('Cache-Control: no-store');
header('X-Robots-Tag: noindex');

function done($code, $msg) {
  http_response_code($code);
  header('Content-Type: text/html; charset=utf-8');
  echo '<!doctype html><meta charset="utf-8"><title>' . htmlspecialchars($msg) . '</title><p>' . htmlspecialchars($msg) . '</p>';
  exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { done(405, 'POST only'); }

$key = isset($_GET['f']) ? (string) $_GET['f'] : '';
if (!isset($FORMS[$key])) { done(400, 'Unknown form'); }
$form = $FORMS[$key];

// Honeypot (assets/js/antibot.js and the council page use name="website").
// Answer like a success so bots learn nothing; add nobody.
$hp = isset($_POST['website']) ? $_POST['website'] : '';
if (is_string($hp) && trim($hp) !== '') { done(200, 'Thanks'); }

$in = (isset($_POST['fields']) && is_array($_POST['fields'])) ? $_POST['fields'] : [];

/** One clean string per field. Checkbox groups (arrays) are joined the way MailerLite stores them. */
function clean($v) {
  if (is_array($v)) {
    $v = implode(', ', array_filter(array_map(function ($x) { return is_string($x) ? trim($x) : ''; }, $v), 'strlen'));
  }
  if (!is_string($v)) { return ''; }
  $v = trim(preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $v) ?? '');
  return mb_substr($v, 0, 1000);
}

$email = clean(isset($in['email']) ? $in['email'] : '');
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { done(400, 'A valid email is required'); }

$fields = [];
foreach ($form['required'] as $f) {
  $v = clean(isset($in[$f]) ? $in[$f] : '');
  if ($v === '') { done(400, 'Missing required field: ' . $f); }
  $fields[$f] = $v;
}
$role = clean(isset($in['persona']) ? $in['persona'] : '');
if (!array_key_exists($role, $ROLES)) { done(400, 'Please choose your role'); }
$fields['persona'] = $role;
$groups = $form['groups'];
if ($ROLES[$role]) { $groups[] = $ROLES[$role]; }
$groups = array_values(array_unique($groups));

foreach ($form['allowed'] as $f) {
  $v = clean(isset($in[$f]) ? $in[$f] : '');
  if ($v !== '') { $fields[$f] = $v; } // never send blanks, so existing data isn't wiped
}

// Token
$TOKEN = getenv('MAILERLITE_TOKEN');
$SRC = $TOKEN ? 'env' : '';
foreach (['api' => __DIR__ . '/gate-secret.php', 'cf' => dirname(__DIR__) . '/candidatefraud/api/gate-secret.php'] as $name => $p) {
  if (!$TOKEN && is_readable($p)) { $TOKEN = trim((string) include $p); $SRC = $name; }
}

$payload = [
  'email'      => $email,
  'fields'     => $fields,
  'groups'     => $groups,
  'ip_address' => isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : null,
];

$code = 0; $res = ''; $err = 'no token configured';
if ($TOKEN) {
  $ch = curl_init('https://connect.mailerlite.com/api/subscribers');
  curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_HTTPHEADER     => ["Authorization: Bearer {$TOKEN}", 'Accept: application/json', 'Content-Type: application/json'],
    CURLOPT_POSTFIELDS     => json_encode($payload),
    CURLOPT_TIMEOUT        => 10,
    CURLOPT_IPRESOLVE      => CURL_IPRESOLVE_V4, // the MailerLite token is IP-restricted; the server's allowed address is IPv4
  ]);
  $res  = (string) curl_exec($ch);
  $code = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
  $err  = curl_errno($ch) ? curl_error($ch) : '';
  curl_close($ch);
}

// Non-secret status for debugging (HTTP code and MailerLite's short error message only).
$mlMsg = '';
$j = json_decode($res, true);
if (is_array($j) && isset($j['message']) && is_string($j['message'])) { $mlMsg = substr(preg_replace('/[^\x20-\x7E]/', '', $j['message']), 0, 150); }
header('X-Signup-Result: ' . ($TOKEN ? "ml-{$code} key:{$SRC} {$mlMsg}" : 'no-token'));

if ($code >= 200 && $code < 300) { done(200, 'Thanks'); }

// MailerLite failed: email the signup so it can be added by hand.
$lines = ["A website signup could not be added to MailerLite.", '', "Form: {$key}", "Email: {$email}"];
foreach ($fields as $k => $v) { $lines[] = "{$k}: {$v}"; }
$lines[] = '';
$lines[] = 'Groups: ' . implode(', ', $groups);
$lines[] = "MailerLite HTTP {$code} {$err}";
$lines[] = substr($res, 0, 500);
@mail(ALERT_TO, "Website signup failed ({$key})", implode("\n", $lines), "From: website@kyleandco.com\r\nContent-Type: text/plain; charset=utf-8");
done(502, 'Sorry, something went wrong');
