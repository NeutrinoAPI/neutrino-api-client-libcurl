<?php
require __DIR__ . '/../client/APIErrorCode.php';
require __DIR__ . '/../client/APIResponse.php';
require __DIR__ . '/../client/NeutrinoAPIClient.php';

$neutrinoAPIClient = new NeutrinoAPI\NeutrinoAPIClient("<your-user-id>", "<your-api-key>");

$params = array(

    // The full address, partial address or name of a place to try and locate. Comma separated address
    // components are preferred.
    "address" => "1 Molesworth Street, Thorndon, Wellington 6011",

    // The house/building number to locate (for structured address searches)
    "house-number" => "",

    // The street/road name to locate (for structured address searches)
    "street" => "",

    // The city/town name to locate (for structured address searches)
    "city" => "",

    // The county/region name to locate (for structured address searches)
    "county" => "",

    // The state name to locate (for structured address searches)
    "state" => "",

    // The postal code to locate (for structured address searches)
    "postal-code" => "",

    // Prefer results from this country code (the default is no country bias)
    "country-code" => "",

    // Prefer results from this list of country codes (space or comma separated values). Preference is
    // in the order supplied, you can use the 'country-code' parameter to also set a dynamic or user
    // supplied country code which takes precedence
    "country-codes" => "",

    // The language to display results in, available languages are:
    // • ar, de, en, es, fr, it, ja, nl, pt, ru, zh
    "language-code" => "en",

    // Enable auto-complete for search-as-you-type and search suggestions. This option can find
    // addresses based on partial search terms, combine with 'country-code' for country specific
    // searches. Auto-complete works best with 'fuzzy-search' disabled for the fastest response times
    // but can be combined if required
    "auto-complete" => "false",

    // If no matches are found for the given address, start performing a recursive fuzzy search until a
    // geolocation is found. This option is useful for processing user supplied input that may be
    // incomplete or have typos and where you do not mind some potential loss in precision
    "fuzzy-search" => "false",

    // Limit search results to this many locations (between 1 and a maximum of 32)
    "limit" => "8"
);

$apiResponse = $neutrinoAPIClient->geocodeAddress($params);
if ($apiResponse->isOK()) {
    $data = $apiResponse->getData();
    echo "API Response OK: \n";
    
    // The number of possible matching locations found
    echo "found: ", var_export($data['found'], true), "\n";
    
    // Array of matching location objects
    $locations = $data['locations'];
    echo "locations:\n";
    foreach ($locations as $locationsItem) {

        // The full address string using comma-separated values, use 'postal-address' for the address string
        // formatted using country/region specific rules
        echo "    address: ", var_export($locationsItem['address'], true), "\n";

        // The components which make up the address such as road, city, state, etc. These are country/region
        // specific values, use 'address-structured' for a strict address structure which is the same for
        // all locations globally
        echo "    address-components: ", var_export($locationsItem['address-components'], true), "\n";

        // Structure of address-structured
        echo "    address-structured: ", var_export($locationsItem['address-structured'], true), "\n";

        // The detected building type for the address, possible values are:
        // • none - no building type was detected for this location
        // • house - a residential house/property
        // • apartment - a residential apartment complex
        // • office - a commercial/business office
        // • accommodation - a hotel/motel or other type of accommodation
        // • education - a school or university
        // • food - a restaurant or place where food can be purchased
        // • shop - a shop selling any type of goods
        // • attraction - an attraction such as theme parks or tourist activities
        // • medical - a hospital or other medical facility
        // • transport - a transportation building such as a bus or train depot
        // • commercial - a commercial/industrial building
        // • government - a government or military facility
        // • public - a public building such as a townhall or community centre
        echo "    building-type: ", var_export($locationsItem['building-type'], true), "\n";

        // The city of the location
        echo "    city: ", var_export($locationsItem['city'], true), "\n";

        // ISO 2-letter continent code
        echo "    continent-code: ", var_export($locationsItem['continent-code'], true), "\n";

        // The country of the location
        echo "    country: ", var_export($locationsItem['country'], true), "\n";

        // The ISO 2-letter country code of the location
        echo "    country-code: ", var_export($locationsItem['country-code'], true), "\n";

        // The ISO 3-letter country code of the location
        echo "    country-code3: ", var_export($locationsItem['country-code3'], true), "\n";

        // ISO 4217 currency code associated with the country
        echo "    currency-code: ", var_export($locationsItem['currency-code'], true), "\n";

        // The location geohash
        echo "    geohash: ", var_export($locationsItem['geohash'], true), "\n";

        // The ISO 2-letter language code for the official language spoken in the country
        echo "    language-code: ", var_export($locationsItem['language-code'], true), "\n";

        // The location latitude
        echo "    latitude: ", var_export($locationsItem['latitude'], true), "\n";

        // Map containing any external metadata linked to the location. Currently supports the following
        // values which are only set if known: website-url, phone-number, org-name, wikipedia-title,
        // wikidata-entity
        echo "    location-profile: ", var_export($locationsItem['location-profile'], true), "\n";

        // Array of strings containing any location tags associated with the address. Tags are additional
        // pieces of metadata about a specific location, there are thousands of different tags. Some
        // examples of tags: shop, office, cafe, bank, pub
        echo "    location-tags: ", var_export($locationsItem['location-tags'], true), "\n";

        // The detected location type ordered roughly from most to least precise, possible values are:
        // • address - indicates a precise street address
        // • street - accurate to the street level but may not point to the exact location of the
        //   house/building number
        // • city - accurate to the city level, this includes villages, towns, suburbs, etc
        // • postal-code - indicates a postal code area (no house or street information present)
        // • railway - location is part of a rail network such as a station or railway track
        // • natural - indicates a natural feature, for example a mountain peak or a waterway
        // • island - location is an island or archipelago
        // • administrative - indicates an administrative boundary such as a country, state or province
        echo "    location-type: ", var_export($locationsItem['location-type'], true), "\n";

        // The location longitude
        echo "    longitude: ", var_export($locationsItem['longitude'], true), "\n";

        // The formatted address using local standards suitable for printing on an envelope
        echo "    postal-address: ", var_export($locationsItem['postal-address'], true), "\n";

        // The postal code for the location
        echo "    postal-code: ", var_export($locationsItem['postal-code'], true), "\n";

        // The ISO 3166-2 region code for the location
        echo "    region-code: ", var_export($locationsItem['region-code'], true), "\n";

        // The state of the location
        echo "    state: ", var_export($locationsItem['state'], true), "\n";

        // Structure of timezone
        echo "    timezone: ", var_export($locationsItem['timezone'], true), "\n";
        echo "\n";
    }
} else {
    error_log(sprintf("API Error: %s, Error Code: %d, HTTP Status Code: %d", $apiResponse->getErrorMessage(), $apiResponse->getErrorCode(), $apiResponse->getStatusCode()));
    if (strlen($apiResponse->getErrorCause()) > 0) {
        error_log(sprintf("Error Caused By: %s", $apiResponse->getErrorCause()));
    }
}
