<?php
/** 
 * License Pending: All distribution and use is forbidden until the final license
 * has been applied.
 *
 * Contact info@oneorzero.com for more information
 */
/**
 * Handles XML IO streams and maps XML to various data sources
 *
 * This class provides methods that provide XML data from data sources such as
 * databases and files, and converts XML to data sources such as databases and
 * files.
 *
 * @author Adam Hall
 */
class XML {
    /**
     * Class variables
     */

    /**
     * Use XML data and descriptors to generate array
     *
     * Using the XML descriptors and data generate the an array for
     * use in data operations including database transactions, file operations,
     * communications etc
     * Class uses PHP 5 SimpleXML extension.
     *
     * @author Adam Hall halla@oneorzero.com
     * @param string $xmlData Contains the XML descriptors and data
     * @param string $dsn DSN connection string for database class
     * @var object $db Database connection object
     * @date 2005-05-22
     * @deprecated
     * @see
     */
    public static function oozCreateArrayFromXML($xmlData, $node)
    {
        // Extract table name from XML
        $xml_array = array();
        foreach ($resource->xpath($node) as $option) {
            $xml_array[$i] = trim($option);
            $i++;
        }

        return $xml_array;
    }


    /**
     * XML::rssFeed()
     *
     * @param mixed $dateFormat
     * @param mixed $rssChannelName
     * @param mixed $rssChannelDescription
     * @param mixed $rssURL
     * @return mixed RSS XML
     */
    public static function rssFeed ($dateFormat, $rssChannelName, $rssChannelDescription, $rssURL, $itemTitleArray, $itemLinkArray)
    {
		//Set header for RSS
        header("Content-Type: application/rss+xml; charset=UTF-8");
		$now = date($dateFormat);

        $html = "<?xml version=\"1.0\"?>
            <rss version=\"2.0\">
                <channel>
                    <title>$rssChannelName</title>
                    <link>$rssURL</link>
                    <description>$rssChannelDescription</description>
                    <language>en-us</language>
                    <pubDate>$now</pubDate>
                    <lastBuildDate>$now</lastBuildDate>";
		//Build page from our two arrays
        $i = 0;
		foreach ($itemTitleArray as $title) {
            $html .= "<item><title>" . htmlentities($title) . "</title>
                    		<link>" . htmlentities($itemLinkArray[$i]) . "</link>
                	</item>";
                	$i++;
        }
        $html .= "</channel>
				</rss>";
        echo $html;
    }
	
	
	public static function XMLtoArray($XML)
{
    $xml_parser = xml_parser_create();
    xml_parse_into_struct($xml_parser, $XML, $vals);
    xml_parser_free($xml_parser);

    $_tmp='';
    foreach ($vals as $xml_elem) {
        $x_tag=$xml_elem['tag'];
        $x_level=$xml_elem['level'];
        $x_type=$xml_elem['type'];
        if ($x_level!=1 && $x_type == 'close') {
            if (isset($multi_key[$x_tag][$x_level]))
                $multi_key[$x_tag][$x_level]=1;
            else
                $multi_key[$x_tag][$x_level]=0;
        }
        if ($x_level!=1 && $x_type == 'complete') {
            if ($_tmp==$x_tag)
                $multi_key[$x_tag][$x_level]=1;
            $_tmp=$x_tag;
        }
    }

    foreach ($vals as $xml_elem) {
        $x_tag=$xml_elem['tag'];
        $x_level=$xml_elem['level'];
        $x_type=$xml_elem['type'];
        if ($x_type == 'open')
            $level[$x_level] = $x_tag;
        $start_level = 1;
        $php_stmt = '$xml_array';
        if ($x_type=='close' && $x_level!=1)
            $multi_key[$x_tag][$x_level]++;
        while ($start_level < $x_level) {
            $php_stmt .= '[$level['.$start_level.']]';
            if (isset($multi_key[$level[$start_level]][$start_level]) && $multi_key[$level[$start_level]][$start_level])
                $php_stmt .= '['.($multi_key[$level[$start_level]][$start_level]-1).']';
            $start_level++;
        }
        $add='';
        if (isset($multi_key[$x_tag][$x_level]) && $multi_key[$x_tag][$x_level] && ($x_type=='open' || $x_type=='complete')) {
            if (!isset($multi_key2[$x_tag][$x_level]))
                $multi_key2[$x_tag][$x_level]=0;
            else
                $multi_key2[$x_tag][$x_level]++;
            $add='['.$multi_key2[$x_tag][$x_level].']';
        }
        if (isset($xml_elem['value']) && trim($xml_elem['value'])!='' && !array_key_exists('attributes', $xml_elem)) {
            if ($x_type == 'open')
                $php_stmt_main=$php_stmt.'[$x_type]'.$add.'[\'content\'] = $xml_elem[\'value\'];';
            else
                $php_stmt_main=$php_stmt.'[$x_tag]'.$add.' = $xml_elem[\'value\'];';
            eval($php_stmt_main);
        }
        if (array_key_exists('attributes', $xml_elem)) {
            if (isset($xml_elem['value'])) {
                $php_stmt_main=$php_stmt.'[$x_tag]'.$add.'[\'content\'] = $xml_elem[\'value\'];';
                eval($php_stmt_main);
            }
            foreach ($xml_elem['attributes'] as $key=>$value) {
                $php_stmt_att=$php_stmt.'[$x_tag]'.$add.'[$key] = $value;';
                eval($php_stmt_att);
            }
        }
    }
    return $xml_array;
}
}

?>