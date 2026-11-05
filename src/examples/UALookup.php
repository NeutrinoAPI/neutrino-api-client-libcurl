<?php
require __DIR__ . '/../client/APIErrorCode.php';
require __DIR__ . '/../client/APIResponse.php';
require __DIR__ . '/../client/NeutrinoAPIClient.php';

$neutrinoAPIClient = new NeutrinoAPI\NeutrinoAPIClient("<your-user-id>", "<your-api-key>");

$params = array(

    // The user-agent string to lookup. For client hints this corresponds to the 'sec-ch-ua' header or
    // you can also pass the JSON data directly from the
    // 'navigator.userAgentData.getHighEntropyValues()' JavaScript API
    "ua" => "Mozilla/5.0 (Linux; Android 11; SM-G9980U1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/87.0.4280.101 Mobile Safari/537.36",

    // For client hints this corresponds to the 'sec-ch-ua-full-version' header
    "ua-version" => "",

    // For client hints this corresponds to the 'sec-ch-ua-platform' header
    "ua-platform" => "",

    // For client hints this corresponds to the 'sec-ch-ua-platform-version' header
    "ua-platform-version" => "",

    // For client hints this corresponds to the 'sec-ch-ua-mobile' header
    "ua-mobile" => "",

    // For client hints this corresponds to the 'sec-ch-ua-model' header. You can also use this
    // parameter to lookup a device directly by its model name, model code or hardware code, on android
    // you can get the model name from:
    // https://developer.android.com/reference/android/os/Build.html#MODEL
    "device-model" => "",

    // This parameter is only used in combination with 'device-model' for direct device lookups without
    // any user-agent data. Set this to the brand or manufacturer name, this is required for accurate
    // device detection with ambiguous model names. On android you can get the device brand from:
    // https://developer.android.com/reference/android/os/Build#MANUFACTURER
    "device-brand" => "",

    // For client hints this corresponds to the 'sec-ch-ua-arch' header
    "ua-arch" => "",

    // For client hints this corresponds to the 'sec-ch-ua-bitness' header
    "ua-bitness" => "",

    // For client hints this corresponds to the 'sec-ch-ua-form-factors' header
    "ua-form-factors" => ""
);

$apiResponse = $neutrinoAPIClient->uaLookup($params);
if ($apiResponse->isOK()) {
    $data = $apiResponse->getData();
    echo "API Response OK: \n";
    
    // For web browsers which underlying browser engine does it use
    echo "browser-engine: ", var_export($data['browser-engine'], true), "\n";
    
    // The web browser name. For Apps/WebViews this will be the name of the underlying browser used,
    // otherwise this is identical to the 'name' field
    echo "browser-name: ", var_export($data['browser-name'], true), "\n";
    
    // For web browsers which year was this browser version released
    echo "browser-release: ", var_export($data['browser-release'], true), "\n";
    
    // For web browsers the ISO date this browser version was released
    echo "browser-release-date: ", var_export($data['browser-release-date'], true), "\n";
    
    // The browsers full version. For Apps/WebViews this will be the full version of the underlying app
    // browser, otherwise this is identical to the 'version' field
    echo "browser-version: ", var_export($data['browser-version'], true), "\n";
    
    // The browsers major version. For Apps/WebViews this will be the major version of the underlying
    // app browser, otherwise this is identical to the 'version-major' field
    echo "browser-version-major: ", var_export($data['browser-version-major'], true), "\n";
    
    // The device brand / manufacturer
    echo "device-brand: ", var_export($data['device-brand'], true), "\n";
    
    // The device display height in millimeters
    echo "device-height-mm: ", var_export($data['device-height-mm'], true), "\n";
    
    // The device display height in CSS 'px'
    echo "device-height-px: ", var_export($data['device-height-px'], true), "\n";
    
    // The device model
    echo "device-model: ", var_export($data['device-model'], true), "\n";
    
    // The device model code
    echo "device-model-code: ", var_export($data['device-model-code'], true), "\n";
    
    // The device display pixel ratio (the ratio of the resolution in physical pixels to the resolution
    // in CSS pixels)
    echo "device-pixel-ratio: ", var_export($data['device-pixel-ratio'], true), "\n";
    
    // The device display PPI (pixels per inch)
    echo "device-ppi: ", var_export($data['device-ppi'], true), "\n";
    
    // The average device price on release in USD
    echo "device-price: ", var_export($data['device-price'], true), "\n";
    
    // The year when this device model was released
    echo "device-release: ", var_export($data['device-release'], true), "\n";
    
    // The device display resolution in physical pixels (e.g. 720x1280)
    echo "device-resolution: ", var_export($data['device-resolution'], true), "\n";
    
    // The device display width in millimeters
    echo "device-width-mm: ", var_export($data['device-width-mm'], true), "\n";
    
    // The device display width in CSS 'px'
    echo "device-width-px: ", var_export($data['device-width-px'], true), "\n";
    
    // True if this user agent is from a mobile or desktop app. You can distinguish the app name and
    // version from the 'name' and 'version-*' fields and the underlying browser/WebView from the
    // 'browser-*' fields
    echo "is-app: ", var_export($data['is-app'], true), "\n";
    
    // For web browsers is the version up-to-date with the current stable release (+/- one version)
    echo "is-current: ", var_export($data['is-current'], true), "\n";
    
    // Is this a mobile device (e.g. a phone or tablet)
    echo "is-mobile: ", var_export($data['is-mobile'], true), "\n";
    
    // For chrome/chromium based browsers is this user agent string frozen and requires client hints for
    // more accurate details. For more information see user-agent reduction and to test a browser for
    // client hints go to the client hints analyzer test page
    echo "is-ua-frozen: ", var_export($data['is-ua-frozen'], true), "\n";
    
    // Is this a WebView or embedded web browser. This includes mobile and desktop apps using WebViews
    echo "is-webview: ", var_export($data['is-webview'], true), "\n";
    
    // The client software name / user agent name / web browser name
    echo "name: ", var_export($data['name'], true), "\n";
    
    // The full operating system name
    echo "os: ", var_export($data['os'], true), "\n";
    
    // The operating system family. The major OS families are: Android, Windows, macOS, iOS, Linux
    echo "os-family: ", var_export($data['os-family'], true), "\n";
    
    // The operating system full version
    echo "os-version: ", var_export($data['os-version'], true), "\n";
    
    // The operating system major version
    echo "os-version-major: ", var_export($data['os-version-major'], true), "\n";
    
    // The user agent type, possible values are:
    // • desktop
    // • phone
    // • tablet
    // • wearable
    // • tv
    // • console
    // • email
    // • library
    // • robot
    // • unknown
    echo "type: ", var_export($data['type'], true), "\n";
    
    // The user agent string
    echo "ua: ", var_export($data['ua'], true), "\n";
    
    // The user agent software full version
    echo "version: ", var_export($data['version'], true), "\n";
    
    // The user agent software major version
    echo "version-major: ", var_export($data['version-major'], true), "\n";
} else {
    error_log(sprintf("API Error: %s, Error Code: %d, HTTP Status Code: %d", $apiResponse->getErrorMessage(), $apiResponse->getErrorCode(), $apiResponse->getStatusCode()));
    if (strlen($apiResponse->getErrorCause()) > 0) {
        error_log(sprintf("Error Caused By: %s", $apiResponse->getErrorCause()));
    }
}
