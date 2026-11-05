<?php
require __DIR__ . '/../client/APIErrorCode.php';
require __DIR__ . '/../client/APIResponse.php';
require __DIR__ . '/../client/NeutrinoAPIClient.php';

$neutrinoAPIClient = new NeutrinoAPI\NeutrinoAPIClient("<your-user-id>", "<your-api-key>");

$params = array(

    // A domain name, hostname, FQDN, URL, HTML link or email address to lookup. For internationalized
    // domain names (IDNs) this field will accept either punycode or the raw unicode domain name, the
    // API will always automatically return IDNs encoded into punycode
    "host" => "neutrinoapi.com",

    // For domains that we have never seen before then perform various live checks and realtime
    // reconnaissance. NOTE: this option may add additional non-deterministic delay to the request, if
    // you require consistently fast API response times or just want to check our domain blocklists then
    // you can disable this option
    "live" => "true"
);

$apiResponse = $neutrinoAPIClient->domainLookup($params);
if ($apiResponse->isOK()) {
    $data = $apiResponse->getData();
    echo "API Response OK: \n";
    
    // The number of days since the domain was registered. A domain age of under 90 days is generally
    // considered to be potentially risky. A value of 0 indicates no registration date was found for
    // this domain
    echo "age: ", var_export($data['age'], true), "\n";
    
    // An array of strings indicating which blocklist categories this domain is listed on. Current
    // possible values are:
    // • phishing - Domain has recently been hosting phishing links or involved in the sending of
    //   phishing messages
    // • malware - Domain has recently been hosting malware or involved in the distribution of malware
    // • spam - Domain has recently been sending spam either directly or indirectly
    // • anonymizer - Domain is involved in anonymizer activity such as disposable email, hosting
    //   proxies or tor services
    // • nefarious - Domain is involved in nefarious or malicious activity such as hacking, fraud or
    //   other abusive behavior
    echo "blocklists: ", var_export($data['blocklists'], true), "\n";
    
    // The primary domain of the DNS provider for this domain
    echo "dns-provider: ", var_export($data['dns-provider'], true), "\n";
    
    // The primary domain name excluding any subdomains. This is also commonly referred to as the
    // second-level domain (SLD), the registrable domain, the root domain or the eTLD+1
    echo "domain: ", var_export($data['domain'], true), "\n";
    
    // The effective top-level domain (eTLD). Usually the same as the TLD but will differ when a domain
    // is on the public suffix list (PSL) and acts as a TLD for registrable domains (for example
    // github.io is an eTLD)
    echo "etld: ", var_export($data['etld'], true), "\n";
    
    // The ISO date this domain is due to expire. An empty value indicates we could not reliably
    // determine the date
    echo "expiry-date: ", var_export($data['expiry-date'], true), "\n";
    
    // The fully qualified domain name (FQDN)
    echo "fqdn: ", var_export($data['fqdn'], true), "\n";
    
    // This domain is hosting adult content such as porn, webcams, escorts, etc
    echo "is-adult: ", var_export($data['is-adult'], true), "\n";
    
    // Is this domain under a government or military TLD
    echo "is-gov: ", var_export($data['is-gov'], true), "\n";
    
    // Consider this domain malicious as it is currently listed on at least 1 blocklist
    echo "is-malicious: ", var_export($data['is-malicious'], true), "\n";
    
    // Is this domain under an OpenNIC TLD
    echo "is-opennic: ", var_export($data['is-opennic'], true), "\n";
    
    // True if this domain is unseen and is currently being processed in the background. This field only
    // matters when the 'live' lookup setting has been explicitly disabled and indicates that not all
    // domain data my be present yet
    echo "is-pending: ", var_export($data['is-pending'], true), "\n";
    
    // Is the FQDN a subdomain of the primary domain
    echo "is-subdomain: ", var_export($data['is-subdomain'], true), "\n";
    
    // The primary domain of the email provider for this domain. An empty value indicates the domain has
    // no valid MX records
    echo "mail-provider: ", var_export($data['mail-provider'], true), "\n";
    
    // The status of the domains mail configuration, possible values are:
    // • ok - the domain is in working order and can receive email
    // • invalid - the domain is not a conformant hostname. May contain invalid syntax or characters
    // • no-service - the domain owner has indicated there is no mail service on the domain (also
    //   known as the 'Null MX')
    // • no-mail - the domain has no valid MX records so cannot receive email
    // • mx-invalid - MX records contain invalid or non-conformant hostname values
    // • mx-bogon - MX records point to bogon IP addresses
    // • resolv-error - MX records do not resolve to any valid IP addresses
    // • unknown - mail status is currently unknown (the domain may still be pending processing)
    echo "mail-status: ", var_export($data['mail-status'], true), "\n";
    
    // The domains estimated global traffic rank with the highest rank being 1. A value of 0 indicates
    // the domain is currently ranked outside of the top 1M of domains
    echo "rank: ", var_export($data['rank'], true), "\n";
    
    // The ISO date this domain was registered or first seen on the internet. An empty value indicates
    // we could not reliably determine the date
    echo "registered-date: ", var_export($data['registered-date'], true), "\n";
    
    // True if the registrar is an officially IANA accredited registrar
    echo "registrar-accredited: ", var_export($data['registrar-accredited'], true), "\n";
    
    // The ISO 2-letter country code where the registrar is located
    echo "registrar-country-code: ", var_export($data['registrar-country-code'], true), "\n";
    
    // The IANA registrar ID (0 if no official IANA registrar ID exists)
    echo "registrar-id: ", var_export($data['registrar-id'], true), "\n";
    
    // The name of the domain registrar owning this domain
    echo "registrar-name: ", var_export($data['registrar-name'], true), "\n";
    
    // The main website URL for the registrar
    echo "registrar-website: ", var_export($data['registrar-website'], true), "\n";
    
    // An array of objects containing details on which specific blocklist sensors have detected this
    // domain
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
    
    // The top-level domain (TLD)
    echo "tld: ", var_export($data['tld'], true), "\n";
    
    // For a country code top-level domain (ccTLD) this will contain the associated ISO 2-letter country
    // code. For non-ccTLD domains this field will always be empty
    echo "tld-cc: ", var_export($data['tld-cc'], true), "\n";
    
    // True if a valid domain was found. For a domain to be considered valid it must be registered and
    // have valid DNS NS records
    echo "valid: ", var_export($data['valid'], true), "\n";
    
    // The primary domain of the website hosting provider for this domain. An empty value indicates the
    // domain has no active website provider
    echo "website-provider: ", var_export($data['website-provider'], true), "\n";
    
    // The status of the domains website configuration, possible values are:
    // • ok - the domain has a valid and working website
    // • no-http - the domain has website records but the HTTP servers are unresponsive or dead
    // • no-ip - the domain has no valid A or AAAA website records
    // • bogon-ip - the domains website records point to bogon or invalid IP addresses
    // • parked - the domain has a working website but indicates it is currently parked or for sale
    // • unknown - website status is currently unknown (the domain may still be pending processing)
    echo "website-status: ", var_export($data['website-status'], true), "\n";
} else {
    error_log(sprintf("API Error: %s, Error Code: %d, HTTP Status Code: %d", $apiResponse->getErrorMessage(), $apiResponse->getErrorCode(), $apiResponse->getStatusCode()));
    if (strlen($apiResponse->getErrorCause()) > 0) {
        error_log(sprintf("Error Caused By: %s", $apiResponse->getErrorCause()));
    }
}
