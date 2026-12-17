<?php
namespace Stanford\IVRStandAlone;
/** @var \Stanford\IVRStandAlone\IVRStandAlone $module */

// Serves the temporary audio copies that getEdocAssetUrl() places in APP_PATH_TEMP for Twilio <Play>.
// This page is listed in no-auth-pages, so every request is untrusted: only a file name this module
// signed (HMAC), with an audio extension, inside APP_PATH_TEMP is served. Paths and MIME types are
// never taken from the request.

$name = isset($_GET['f']) ? (string) $_GET['f'] : '';
$sig  = isset($_GET['sig']) ? (string) $_GET['sig'] : '';

$path = $module->resolveSignedTempAsset($name, $sig);
if ($path === null) {
    header('HTTP/1.1 404 Not Found');
    exit();
}

$day_cache = 86400;
header('HTTP/1.1 200 OK', true, 200);
header('Cache-Control: max-age=' . $day_cache . ', private');
header('Content-Type: ' . $module->getAudioMimeType($path));
header('Content-Length: ' . sprintf("%u", filesize($path)));
header('X-Content-Type-Options: nosniff');
header_remove("Pragma");
header_remove("Expires");
readfile($path);
exit();
