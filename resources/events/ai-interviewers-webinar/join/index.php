<?php
/**
 * Stable join link for the AI Interviewers webinar (Feb 18, 2027).
 * Calendars and MailerLite emails point here, so the Zoom URL lives in one place.
 * Until the Zoom link is set, this sends people to the registration page.
 */
$zoom = 'https://us06web.zoom.us/j/83406815823?pwd=z402udgVvPIaJSpJzOV7uLNLSa1RBa.1';
$fallback = 'https://kyleandco.com/resources/events/ai-interviewers-webinar/';
header('Cache-Control: no-store');
header('Location: ' . ($zoom !== '' ? $zoom : $fallback), true, 302);
exit;
