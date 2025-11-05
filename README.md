# Davis-WeatherLink-API
Utilities to access the Davis WeatherLink API for current and historic station data. Realistic use for the API is to obtain either current conditions or _up to 24 hours_ of historic data per request.

## Documentation
* [Token Generation and Information](https://www.weatherlink.com/account)
* [v2 API Documentation](https://weatherlink.github.io/v2-api/)

## Basic Installation & Configuration
Copy `credentials.php.example` as `credentials.php` in the `/conf` directory and edit the following variables accordingly:
* `$apikey`
* `$apisecret`
* `$stationid`

## Example Script
A basic example to obtain current data and a six-hour look-back sample range for historic data is in `example.php` and can be invoked at the command line after uncommenting the desired call.
