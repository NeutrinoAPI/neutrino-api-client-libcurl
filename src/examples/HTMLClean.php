<?php
require __DIR__ . '/../client/APIErrorCode.php';
require __DIR__ . '/../client/APIResponse.php';
require __DIR__ . '/../client/NeutrinoAPIClient.php';

$tmpFile = tempnam(sys_get_temp_dir(), "html-clean-") . ".txt";

$neutrinoAPIClient = new NeutrinoAPI\NeutrinoAPIClient("<your-user-id>", "<your-api-key>");

$params = array(

    // The level of sanitization, possible values are: plain-text: reduce the content to plain text only
    // (no HTML tags at all) plain-text-markdown: reduce the content to plain text only but also convert
    // HTML links and lists into makrdown style text simple-text: allow only very basic text formatting
    // tags like b, em, i, strong, u basic-html: allow advanced text formatting and hyper links
    // basic-html-with-images: same as basic html but also allows image tags advanced-html: same as
    // basic html with images but also allows many more common HTML tags like table, ul, dl, pre
    "output-type" => "plain-text",

    // The HTML content. This can be either a URL to load from, a file upload (multipart/form-data) or
    // an HTML content string
    "content" => "<div>Some HTML to clean...</div><script>alert()</script>"
);

$apiResponse = $neutrinoAPIClient->htmlClean($params, $tmpFile);
if ($apiResponse->isOK()) {
    $outputFile = $apiResponse->getFile();
    printf("API Response OK, output saved to: %s\n", $outputFile);
} else {
    error_log(sprintf("API Error: %s, Error Code: %d, HTTP Status Code: %d", $apiResponse->getErrorMessage(), $apiResponse->getErrorCode(), $apiResponse->getStatusCode()));
    if (strlen($apiResponse->getErrorCause()) > 0) {
        error_log(sprintf("Error Caused By: %s", $apiResponse->getErrorCause()));
    }
}
