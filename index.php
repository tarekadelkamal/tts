<?php
/**
 * License Pending: All distribution and use is forbidden until the final license
 * has been applied.
 *
 * Contact info@oneorzero.com for more information
 */
// Check for minimum PHP version
(phpversion() >= "5.1.4") or exit
('ERROR: You must have PHP Verson 5.1.4 or higher installed!');
// Initialize OneOrZero

//CR#22402 --start
header("X-XSS-Protection: 1");

$base_url = explode('?', $_SERVER[REQUEST_URI]);
$base_url_parts = explode('/',$base_url[0]);
foreach ($base_url_parts as $value)
{
   $value = trim($value);
    if(!empty($value))
    {
        if(!preg_match('/^[a-z 0-9~%.:_\-]+$/i', $value))
        {
            die("<div style='border:1px solid black'><p style='font-weight:bold;font-size:20px;text-align:center'>Not Valide URL...</p></div>");
        }
    }
}
//CR#22402 --end

include 'lib/ooz_initialise_internal.php';
?>
