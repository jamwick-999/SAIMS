<?php

$logo = __DIR__ . "/assets/img/tesda-logo.png";

if (file_exists($logo)) {

    header("Content-Type: image/png");
    header("Cache-Control: no-cache, no-store, must-revalidate");
    header("Pragma: no-cache");
    header("Expires: 0");

    readfile($logo);
} else {

    http_response_code(404);
    echo "TESDA logo not found.";
}
