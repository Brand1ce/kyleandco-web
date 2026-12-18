<?php
/**
 * "Add to calendar" redirector for the AI Interviewers webinar.
 * Short links on our domain survive email click tracking; we 302 to the full calendar URL.
 * Event: Thursday, February 18, 2027, 10am PT / 1pm ET (18:00 to 19:00 UTC).
 * If the time changes, update here and in webinar.ics.
 */
$title  = 'Kyle & Co webinar: Efficiency got the budget. It didn’t prove the value.';
$join   = 'https://kyleandco.com/resources/events/ai-interviewers-webinar/join/';
$desc   = 'What the first wave of AI interviewer adopters learned, and the seven questions to answer before your next vendor call. Live with Kyle Lagunas. Join here: ' . $join;
$gdate  = '20270218T180000Z/20270218T190000Z';
$ostart = '2027-02-18T18:00:00Z';
$oend   = '2027-02-18T19:00:00Z';

$targets = [
  'google'  => 'https://calendar.google.com/calendar/render?action=TEMPLATE'
             . '&text=' . rawurlencode($title)
             . '&dates=' . $gdate
             . '&details=' . rawurlencode($desc)
             . '&location=' . rawurlencode($join),
  'outlook' => 'https://outlook.office.com/calendar/0/deeplink/compose?path=/calendar/action/compose&rru=addevent'
             . '&subject=' . rawurlencode($title)
             . '&startdt=' . rawurlencode($ostart)
             . '&enddt=' . rawurlencode($oend)
             . '&body=' . rawurlencode($desc)
             . '&location=' . rawurlencode($join),
  'ics'     => 'https://kyleandco.com/resources/events/ai-interviewers-webinar/webinar.ics',
];
$p = isset($_GET['p']) ? $_GET['p'] : 'ics';
header('Location: ' . (isset($targets[$p]) ? $targets[$p] : $targets['ics']), true, 302);
exit;
