<?php
/**
 * Stable join link for the AI Interviewers webinar (Feb 18, 2027).
 * Calendars and MailerLite emails point here, so the Zoom URL lives in one place.
 * Until the Zoom link is set, this sends people to the registration page.
 */
$zoom = '';   // paste the Zoom webinar join URL here
$fallback = 'https://kyleandco.com/resources/events/ai-interviewers-webinar/';
header('Cache-Control: no-store');
header('Location: ' . ($zoom !== '' ? $zoom : $fallback), true, 302);
exit;
