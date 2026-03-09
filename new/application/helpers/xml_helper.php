<?php
defined('BASEPATH') OR exit('No direct script access allowed');
 
if ( ! function_exists('array_to_xml')) {
    function array_to_xml($array, &$xml) {
        foreach($array as $key => $value) {
            if(is_array($value)) {
                if(is_numeric($key)) {
                    $key = 'item'.$key;
                }
                $subnode = $xml->addChild($key);
                array_to_xml($value, $subnode);
            } else {
                $xml->addChild("$key", htmlspecialchars("$value"));
            }
        }
    }
}


