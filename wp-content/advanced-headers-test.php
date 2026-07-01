<?php
/**
* This file is created by Really Simple Security to test the CSP header length
* It will not load during regular wordpress execution
*/


if ( !headers_sent() ) {
if ( !function_exists("rsssl_is_ssl" ) ) {
  function rsssl_is_ssl() {
    if (    ( isset($_SERVER["HTTPS"]) && ("on" === $_SERVER["HTTPS"] || "1" === $_SERVER["HTTPS"]) )
    || (isset($_ENV["HTTPS"]) && ("on" === $_ENV["HTTPS"]))
    || (isset($_SERVER["SERVER_PORT"]) && ( "443" === $_SERVER["SERVER_PORT"] ) )
    || (isset($_SERVER["HTTP_X_FORWARDED_SSL"]) && (strpos($_SERVER["HTTP_X_FORWARDED_SSL"], "1") !== false))
    || (isset($_SERVER["HTTP_X_FORWARDED_SSL"]) && (strpos($_SERVER["HTTP_X_FORWARDED_SSL"], "on") !== false))
    || (isset($_SERVER["HTTP_CF_VISITOR"]) && (strpos($_SERVER["HTTP_CF_VISITOR"], "https") !== false))
    || (isset($_SERVER["HTTP_CLOUDFRONT_FORWARDED_PROTO"]) && (strpos($_SERVER["HTTP_CLOUDFRONT_FORWARDED_PROTO"], "https") !== false))
    || (isset($_SERVER["HTTP_X_FORWARDED_PROTO"]) && (strpos($_SERVER["HTTP_X_FORWARDED_PROTO"], "https") !== false))
    || (isset($_SERVER["HTTP_X_PROTO"]) && (strpos($_SERVER["HTTP_X_PROTO"], "SSL") !== false))
    ) {
      return true;
    }
    return false;
  }
}
if ( rsssl_is_ssl() ) header("Strict-Transport-Security: max-age=63072000;preload");
header("X-XSS-Protection: 0");
header("X-Content-Type-Options: nosniff");
header("Referrer-Policy: strict-origin-when-cross-origin");
header("X-Frame-Options: SAMEORIGIN");

if (function_exists('header_remove')) {
    header_remove('X-Powered-By');
} else {
    header('X-Powered-By: ');
}

header("Content-Security-Policy: frame-ancestors 'self' ; upgrade-insecure-requests;");

}
header("X-REALLY-SIMPLE-SSL-TEST: %0B%A0%C9%9F%F4%E6%AAX%25%5C%13_%A0j%7F%7F%40%A6%0Es%BCC%28%90%8E%C0%C9C%A9%21%17%DB%DD%EB6%8F%F2j%CF%9E%AF%A7%91%0E%91xo%DDgpx-i%ACq%F1%B78%B2%B47%3B%14%E7%E8dY%86F%F8%E3%0B%14%FE%EB%F6%E7%F9%B8%F1%0C%9C%D1%0Ah%96%60VH%2A%BB%C8%8E%04%94%C3%07%23r-%BCkF%12%984%D9fR+%BA%282%19h%40%01%8E%FE%A6%D20Ib%ED%03d%DD%98M%16%7E%2AI%26%94%8C%892%FC%3B%EB%14%F8Q%BB%C4%0F%E4l%B8%E5%85%BC%21%CD%19%E8%7B%A0%98%99%8E%7C%D5%8C%AC%B2%BD%C4%1F%3B%85%0FQ%B0%D0%BB%C2%2Fy%BE%7D3%C0%25hT%80%81%BE%88%5BP%98%E0-%BAWrn%0B");

 echo '<html><head><meta charset="UTF-8"><META NAME="ROBOTS" CONTENT="NOINDEX, NOFOLLOW"></head><body>Really Simple Security headers test page</body></html>';