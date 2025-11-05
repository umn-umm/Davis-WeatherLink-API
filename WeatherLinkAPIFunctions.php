<?php
  include __DIR__ . '/conf/credentials.php';
  include __DIR__ . '/conf/endpoints.php';

  /**
   * getCurrentConditions() - Obtains JSON data from WeatherLink API Current Conditions endpoint
   * 
   * @return string JSON payload response
   */
  function getCurrentConditions() {
    global $currentConditionsEndpoint, $stationid, $apikey;
    
    $endpoint = $currentConditionsEndpoint . $stationid . '?api-key=' . $apikey;

    $currentConditionsData = WeatherLinkCurlCall($endpoint);

    return $currentConditionsData;
  }


  /**
   * getHistoricData($startTimestamp, $endTimestamp) - Obtains JSON data from WeatherLink API Historic Data endpoint
   * 
   * @return string JSON payload response
   */
  function getHistoricData($startTimestamp, $endTimestamp) {
    global $historicDataEndpoint, $stationid, $apikey;
    
    $endpoint = $historicDataEndpoint . $stationid . '?api-key=' . $apikey . '&start-timestamp=' . $startTimestamp . '&end-timestamp=' . $endTimestamp;

    $historicData = WeatherLinkCurlCall($endpoint);

    return $historicData;
  }


  /**
   * WeatherLinkCurlCall($endpoint, $argString) - cURL call to $endpoint with $argString GET arguments
   * 
   * Makes a standard-issue REST cURL call to WeatherLink's API $endpoint URL
   * 
   * @return JSON-decoded array of the response
   */
  function WeatherLinkCurlCall($endpointUrl) {
    global $apisecret;
    $curl = curl_init();
    curl_setopt_array($curl, array(
      CURLOPT_URL => $endpointUrl,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => 'GET',
      CURLOPT_HTTPHEADER => array('X-Api-Secret: ' . $apisecret),
    ));
    $response = curl_exec($curl);
    curl_close($curl);

    return json_decode($response, true);
  }
?>