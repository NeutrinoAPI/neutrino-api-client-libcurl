<?php
require __DIR__ . '/../client/APIErrorCode.php';
require __DIR__ . '/../client/APIResponse.php';
require __DIR__ . '/../client/NeutrinoAPIClient.php';

$neutrinoAPIClient = new NeutrinoAPI\NeutrinoAPIClient("<your-user-id>", "<your-api-key>");

$params = array(

    // An IPv4 or IPv6 address. Accepts standard IP notation (with or without port number), CIDR
    // notation and IPv6 compressed notation. If multiple IPs are passed using comma-separated values
    // the first non-bogon address on the list will be checked
    "ip" => "104.244.72.115",

    // Include public VPN provider IP addresses. NOTE: For more advanced VPN detection including the
    // ability to identify private and stealth VPNs use the IP Probe API
    "vpn-lookup" => "false"
);

$apiResponse = $neutrinoAPIClient->ipBlocklist($params);
if ($apiResponse->isOK()) {
    $data = $apiResponse->getData();
    echo "API Response OK: \n";
    
    // An array of strings indicating which blocklist categories this IP is listed on. Current possible
    // values are:
    // • tor - IP is a Tor node or running a Tor related service
    // • proxy - IP has been detected as an anonymous web proxy or HTTP proxy
    // • vpn - IP belongs to a public VPN provider
    // • bot - IP is hosting a malicious bot or is part of a botnet. This is a broad category which
    //   includes brute-force crackers
    // • spam-bot - IP address is hosting a spam bot, comment spamming or any other spamming type
    //   software
    // • exploit-bot - IP is hosting an exploit finding bot or is running exploit scanning software
    // • hijacked - IP is part of a hijacked netblock or a netblock controlled by a criminal
    //   organization
    // • malware - IP is currently involved in distributing or is running malware
    // • spyware - IP is currently involved in distributing or is running spyware
    // • spider - IP is running a hostile web spider (deprecated but kept for backwards compatibility
    //   instead use UA/IP lookups for spider detection)
    // • dshield - IP has been flagged as a significant attack source by DShield (dshield.org)
    echo "blocklists: ", var_export($data['blocklists'], true), "\n";
    
    // The CIDR address for this listing (only set if the IP is listed)
    echo "cidr: ", var_export($data['cidr'], true), "\n";
    
    // The unix time when this IP was first seen on any blocklist
    echo "first-seen: ", var_export($data['first-seen'], true), "\n";
    
    // The ISO date when this IP was first seen on any blocklist
    echo "first-seen-date: ", var_export($data['first-seen-date'], true), "\n";
    
    // The IP address
    echo "ip: ", var_export($data['ip'], true), "\n";
    
    // IP is hosting a malicious bot or is part of a botnet. This is a broad category which includes
    // brute-force crackers
    echo "is-bot: ", var_export($data['is-bot'], true), "\n";
    
    // IP has been flagged as a significant attack source by DShield (dshield.org)
    echo "is-dshield: ", var_export($data['is-dshield'], true), "\n";
    
    // IP is hosting an exploit finding bot or is running exploit scanning software
    echo "is-exploit-bot: ", var_export($data['is-exploit-bot'], true), "\n";
    
    // IP is part of a hijacked netblock or a netblock controlled by a criminal organization
    echo "is-hijacked: ", var_export($data['is-hijacked'], true), "\n";
    
    // Is this IP on a blocklist
    echo "is-listed: ", var_export($data['is-listed'], true), "\n";
    
    // IP is involved in distributing or is running malware
    echo "is-malware: ", var_export($data['is-malware'], true), "\n";
    
    // IP has been detected as an anonymous web proxy or anonymous HTTP proxy
    echo "is-proxy: ", var_export($data['is-proxy'], true), "\n";
    
    // IP address is hosting a spam bot, comment spamming or any other spamming type software
    echo "is-spam-bot: ", var_export($data['is-spam-bot'], true), "\n";
    
    // IP is running a hostile web spider (deprecated but kept for backwards compatibility instead use
    // UA/IP lookups for spider detection)
    echo "is-spider: ", var_export($data['is-spider'], true), "\n";
    
    // IP is involved in distributing or is running spyware
    echo "is-spyware: ", var_export($data['is-spyware'], true), "\n";
    
    // IP is a Tor node or running a Tor related service
    echo "is-tor: ", var_export($data['is-tor'], true), "\n";
    
    // IP belongs to a public VPN provider (only set if the 'vpn-lookup' option is enabled)
    echo "is-vpn: ", var_export($data['is-vpn'], true), "\n";
    
    // The unix time when this IP was last seen on any blocklist. IPs are automatically removed after 7
    // days therefor this value will never be older than 7 days
    echo "last-seen: ", var_export($data['last-seen'], true), "\n";
    
    // The ISO date when this IP was last seen on any blocklist
    echo "last-seen-date: ", var_export($data['last-seen-date'], true), "\n";
    
    // The number of blocklists the IP is listed on
    echo "list-count: ", var_export($data['list-count'], true), "\n";
    
    // An array of objects containing details on which specific sensors detected the IP
    $sensors = $data['sensors'];
    echo "sensors:\n";
    foreach ($sensors as $sensorsItem) {

        // The primary blocklist category this sensor belongs to
        echo "    blocklist: ", var_export($sensorsItem['blocklist'], true), "\n";

        // Contains details about the sensor source and what type of malicious activity was detected
        echo "    description: ", var_export($sensorsItem['description'], true), "\n";

        // The sensor ID. This is a permanent and unique ID for each sensor
        echo "    id: ", var_export($sensorsItem['id'], true), "\n";
        echo "\n";
    }
    
    // The total number of times this IP has been detected by any sensor, higher numbers indicate higher
    // levels of malicious activity
    echo "total-hits: ", var_export($data['total-hits'], true), "\n";
} else {
    error_log(sprintf("API Error: %s, Error Code: %d, HTTP Status Code: %d", $apiResponse->getErrorMessage(), $apiResponse->getErrorCode(), $apiResponse->getStatusCode()));
    if (strlen($apiResponse->getErrorCause()) > 0) {
        error_log(sprintf("Error Caused By: %s", $apiResponse->getErrorCause()));
    }
}
