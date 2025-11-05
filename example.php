<?php
  require_once __DIR__ . '/WeatherLinkAPIFunctions.php';

  // Get Current Conditions
  print_r(getCurrentConditions());
  // Get Historic Data (six hours previous timestamps for example)
  $tz = new DateTimeZone('America/Chicago');
  $currentTime = new DateTime('now', $tz);
  $endTs = $currentTime->modify('-1 minute')->getTimestamp();
  $startTs = $currentTime->modify('-6 hours')->getTimestamp();
  print_r(getHistoricData($startTs,$endTs));
?>