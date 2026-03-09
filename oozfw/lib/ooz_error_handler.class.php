<?php

/**
 * License Pending: All distribution and use is forbidden until the final license
 * has been applied.
 *
 * Contact info@oneorzero.com for more information
 */
/**
 * Contains methods required by other framework class methods
 *
 * This class contains methods that are used by many framework class methods
 * as is a required class for applications using the framework to operate.
 *
 * @author Adam Hall
 */
class Error {
    /**
     * Error::errorMessage()
     *
     * @param mixed $title Title for error messages
     * @param array $message Error messages in an array
     * @param mixed $lineBreaks Line breaks
     * @param mixed $returnMessage Return message for return URL.
     * @return mixed Error essage Dialogue
     */
    public static function errorMessage ($title, $message, $returnMessage = '', $lineBreaks = 1)
    {
        // Check to see if there are any messages (array count)
        if (count($message) > 0) {
            // Setup the line breaks for the message
            $i = 0;
            $lineBreak = '';
            while ($i < $lineBreaks) {
                $lineBreak .= '<br><br>';
                $i++;
            }
            // Set the title
            $html = $title. $lineBreak;
            // Set all error messages
            $i = 0;
            foreach($message as $a) {
                if ($i == 0) {
                    $html .= $a;
                } else {
                    $html .= $lineBreak . $a;
                }
                $i++;
            }
            if ($returnMessage != '') {
                if ($i == 0) {
                    $html .= '<a href="javascript:history.go(-1);" class="bodyNavigation">' . $returnMessage . '</a>';
                } else {
                    $html .= $lineBreak.'<a href="javascript:history.go(-1);" class="bodyNavigation">' . $returnMessage . '</a>';
                }
            }
        }
        return $html;
    }
}
?>
