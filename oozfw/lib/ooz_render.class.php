<?php 

/** 
 * Contains rendering related methods
 *
 * License Pending: All distribution and use is forbidden until the final license
 * has been applied.
 *
 * Contact info@oneorzero.com for more information
 */
class Render {

    /**
     * Build template cache
     *
     * @param string $page HTML template
     * @param string $installPath Application install path
     * @param string $theme Template theme
     */
    public static function pageBuilder($page, $installPath, $theme) {
        // First check to see if the template has already been built
        if (!file_exists(OOZ_SET_WRITEABLE_DIRECTORY . 'themes/' . $theme . '/cache/ac_' . $page . '.php')) {
            // Its not been created - lets create it by opening the private template
            // which contains the source information
            $handle = fopen($installPath . 'themes/' . $theme . '/pages/' . $page . '.html', "rb");
            $pageHTML = fread($handle, filesize($installPath . '/themes/' . $theme . '/pages/' . $page . '.html'));
            fclose($handle);
            // Scan for all controller public static function reference tags and convert to php
            if (substr_count($pageHTML, "{:") == substr_count($pageHTML, ":}")) {
                $pageHTML = str_replace("{:", "<?php echo ", $pageHTML);
                $pageHTML = str_replace(":}", "(); ?> ", $pageHTML);
            } else {
                echo "ERROR: Controller function references have been disabled.  Please check the controller function references in template $page.html as the opening and closing tag count is not equal.<br /><br />";
            }
            // Scan for all dynamic text references and change to the contants value
            if (substr_count($pageHTML, "{-") == substr_count($pageHTML, "-}")) {
                $pageHTML = str_replace("{-", "<?php echo ", $pageHTML);
                $pageHTML = str_replace("-}", "; ?>", $pageHTML);
            } else {
                echo "ERROR: Dynamic text references have been disabled.  Please check your dynamic text references in template $page.html as the opening and closing tag count is not equal.<br /><br />";
            }
            // Remove leading forward slash in site root file paths as we are rendering
            // all pages using the file path references according to the /index.php
            // file (which uses images/image.jpg not /images/image.jpg)
            $pageHTML = str_replace('"/', '"', $pageHTML);
            // Remove leading dots and forward slash in document root file paths as we are rendering
            // all pages using the file path references according to the /index.php
            // file (which uses images/image.jpg not themes/oneorzero/images/image.jpg)
            $pageHTML = str_replace('"../', '"themes/' . $theme . '/', $pageHTML);
            // Remove any css stylesheet link references if used at design time
            // as these will get duplicated at runtime causing errors as the main
            // template is the only template requiring css link
            if (stristr($pageHTML, '<head>') === false) {
                if (preg_match("/<link href.+text\/css\">/i", $pageHTML, $matches) > 0) {
                    $pageHTML = str_replace($matches[0], "<!-- Link To CSS File Removed -->", $pageHTML);
                }
            }
            // Write the template to the public_templates directory
            $cacheFolder = OOZ_SET_WRITEABLE_DIRECTORY . 'themes/' . $theme . '/cache';
            ;
            if (!is_dir($cacheFolder)) {
                if (!mkdir($cacheFolder, 0755, 1)) {
                    echo 'ERROR: Could not create directory: ' . $cacheFolder;
                }
            }
            if (!$file_handle = fopen($cacheFolder . "/ac_" . $page . ".php", "a")) {
                echo "ERROR: Cannot open file in cache $cacheFolder<br /><br />";
            }
            if (!fwrite($file_handle, $pageHTML)) {
                echo "ERROR: Cannot write to file in public static function pageBuilder.  This may be due to permissions problems with the cache folder $cacheFolder, the folder may not exist or the template $page.html does not exist";
            }
            fclose($file_handle);
        }
    }

    /**
     * Renders the templates within applications utilising the OneOrZero Framework
     *
     * @param string $page HTML template associated with controller actions
     * @param string $installPath Installation path of application
     * @param string $language Application Language File
     * @param string $theme Application theme
     * @param string $cached Sets whether templates are permantly cached (On/Off)
     */
    public static function renderPage($page, $installPath, $language, $theme, $cached = false) {
        // Run the template bulding public static function to make sure the template specified
        // is built and in the cache directory
        Render::pageBuilder($page, $installPath, $theme);
        // Execute the cached template
        include (OOZ_SET_WRITEABLE_DIRECTORY . 'themes/' . $theme . '/cache/ac_' . $page . '.php');
        // Caches pages if $cached is set to TRUE
        if ($cached != 'On') {
            unlink(OOZ_SET_WRITEABLE_DIRECTORY . 'themes/' . $theme . '/cache/ac_' . $page . '.php');
        }
    }

    /**
     * Sets the controller pages (controller and subcontroller)
     *
     * @param string $controller Value for controller or subcontroller
     * @param string $defaultpage if controller or subcontroller not
     * set
     */
    public static function setController($controller, $defaultPage, $installPath) {
        // Include the controller
        if (isset($controller) AND $controller != '') {
            // Handle applications
            if (strstr($controller, 'app_')) {
                $fileNameArray = explode('_', $controller);
                // We know the first array key will = app_ so we use the second key as we know that is the directoty name of the application
                $controllerPath = $installPath . 'applications/' . $fileNameArray[1] . '/controllers/';
            } else {
                $controllerPath = $installPath . 'controllers/';
            }
            include ($controllerPath . $controller . '.php');
        } else {
            // Handle applications
            if (strstr($defaultPage, 'app_')) {
                $fileNameArray = explode('_', $defaultPage);
                // We know the first array key will = app_ so we use the second key as we know that is the directoty name of the application
                $controllerPath = $installPath . 'applications/' . $fileNameArray[1] . '/controllers/';
            } else {
                $controllerPath = $installPath . 'controllers/';
            }
            include ($controllerPath . $defaultPage . '.php');
        }
    }

    /**
     * Render::setConstantsFromFile()
     *
     * Sets constants based on an array build after parsing a file formatted
     * like key = value
     *
     * @param mixed $filename Full Path to filename
     * @return
     */
    public static function setConstantsFromFile($filename) {
        // Get AIMS Settings from file
        if (file_exists($filename)) {
            $langArray = parse_ini_file($filename);
            foreach ($langArray as $constant => $value) {
                define(strtoupper($constant), $value);
            }
        }
    }

    /**
     * Creates the start of a table
     *
     * @param string $width Table width
     * @param string $border Border thickness (px)
     * @param string $cellPadding Cell padding (px)
     * @param string $cellSpacing Cell spacing (px)
     * @param string $class CSS class
     * @return string Table HTML
     */
    public static function startTable($width = '100%', $border = '0', $cellPadding = '0', $cellSpacing = '0', $class) {
        $html = '<table width="' . $width . '" border="' . $border . '" cellpadding="' . $cellPadding . '"' . 'cellspacing="' . $cellSpacing . '" class="' . $class . '">';
        return $html;
    }

    /**
     * Creates table utilising passed in table rows
     *
     * @param string $width Table width
     * @param string $border Border thickness (px)
     * @param string $cellPadding Cell padding (px)
     * @param string $cellSpacing Cell spacing (px)
     * @param string $class CSS class
     * @param string $tableRows Table rows
     * @return string Table HTML
     */
    public static function table($width = '100%', $border = '0', $cellPadding = '0', $cellSpacing = '0', $class, $tableRows) {
        $html = Render::startTable($width, $border, $cellPadding, $cellSpacing, $class);
        $html .= $tableRows;
        $html .= Render::endTable();
        return $html;
    }

    /**
     * Render::startForm()
     *
     * @param string $action Form action
     * @param string $method Form method
     * @param string $name Form name
     * @param string $id Form id
     * @param string $encType Encoding Type
     * @return Form HTML
     */
    public static function startForm($action, $method = 'POST', $name = '', $id = '', $encType = '') {
        $html = '<form action="' . $action . '" method="' . $method . '" enctype="' . $encType . '" name="' . $name . '" id="' . $id . '">';
        return $html;
    }

    /**
     * @param $buttonArray Array containing form button HTML
     * @param $alignment Button alignment
     * @param $lineBreaksBefore Line breaks after buttons
     * @param $lineBreaksAfter Line breaks before buttons
     * @return endFormButtons HTML
     */
    public static function endFormButtons($buttonArray, $alignment = 'left', $lineBreaksBefore = 0, $lineBreaksAfter = 0) {
        if (is_array($buttonArray)) {
            $html = '';
            $a = 0;
            while ($a < $lineBreaksBefore) {
                $html .= '<br />';
                $a++;
            } // while
            foreach ($buttonArray as $button) {
                $b = 0;
                if ($b == 0) {
                    $html .= $button . '&nbsp;';
                    $b++;
                } else {
                    $html .= '&nbsp;' . $button;
                    $b++;
                }
            }
            $c = 0;
            while ($c < $lineBreaksAfter) {
                $html .= '<br />';
                $c++;
            } // while
        }
        $html .= '</form>';
        return $html;
    }

    /**
     * Render::tableData()
     *
     * Creates cell data in a table across rows with multiple columns.  Most parameters by default
     * are set to a blank value which will not include that table setting
     *
     * @param string $colspan Colspan setting
     * @param array $width NUMERIC Array containing width for each cell
     * @param array $hAlign Horizontal alignment array or string
     * @param string $tableRuleClass CSS class for table rule
     * @param array $tableDataClass CSS class array for table data
     * @param array $cellData Array containing cell data for one row
     * @param string $rowColumn row = multi cell rows, column = single cell rowed tables
     * @param string $other Allows the inclusion of items such as javascript, backgrounds etc (freehand)
     * @param string $id Table id
     * @return string $html Returns HTML
     */
    public static function tableData($colspan = '', $width = '', $hAlign = '', $tableRuleClass = '', $tableDataClass = '', $cellData, $rowColumn, $other = '', $id = '') {
        // Set variable
        $i = 0;
        $html = '';
        // Create a row
        if ($rowColumn == 'row') {
            $html .= '<tr class="' . $tableRuleClass . '" ' . $other . ' id="' . $id . '">';
        }
        foreach ($cellData as $data) {
            if ($rowColumn == 'column') {
                $html .= '<tr class="' . $tableRuleClass . '" ' . $other . ' id="' . $id . '">';
            }
            // Create cells with values
            $html .= '<td ';
            if ($tableDataClass != '') {
                if (is_array($tableDataClass)) {
                    $html .= ' class="' . $tableDataClass[$i] . '"';
                } else {
                    $html .= ' class="' . $tableDataClass . '"';
                }
            }
            if ($width != '') {
                if (is_array($width)) {
                    $html .= ' width="' . $width[$i] . '"';
                } else {
                    $html .= ' width="' . $width . '"';
                }
            }
            if ($colspan != '') {
                $html .= ' colspan="' . $colspan . '"';
            }
            if ($hAlign != '') {
                if (is_array($hAlign)) {
                    $html .= ' align="' . $hAlign[$i] . '"';
                } else {
                    $html .= ' align="' . $hAlign . '"';
                }
            }
            $html .= '>' . $data . '</td>';
            $i ++;
            if ($rowColumn == 'column') {
                $html .= '</tr>';
            }
        }
        if ($rowColumn == 'row') {
            $html .= '</tr>';
        }
        return $html;
    }

    /**
     * Ends a table
     *
     * @return string $html Returns HTML
     */
    public static function endTable() {
        $html = '</table>';
        return $html;
    }

    /**
     * Returns class based on odd or even numbered row
     *
     * @param integer $number Number for public static function to check
     * @param string $classOdd CSS class for odd lines
     * @param string $classEven CSS class for odd lines
     * @return string CSS Class
     */
    public static function setOddEvenClass($number, $classOdd, $classEven) {
        if (!($number % 2)) {
            $class = $classOdd;
        } else {
            $class = $classEven;
        }
        return $class;
    }

    /**
     * Creates html list box
     *
     * @param string $name Select name
     * @param array $values Values for list box
     * @param array $displayValues Display values for list box
     * @param string $selectedValue Value to be selected by default
     * @param string $other Used for other items such as Javascript
     * @return string Returns ListBox HTML
     */
    public static function menu($name, $values, $displayValues, $selectedValue, $class, $other = '') {
        $html = '<select name="' . $name . '" class="' . $class . '" ' . $other . '>';
        $i = 0;
        if (!is_array($values)) {
            $html = $html . '<option value="" selected>' . OOZ_TXT_366 . '</option>';
        } else {
            foreach ($values as $a) {
                if ($a == $selectedValue) {
                    $html = $html . '<option value=\'' . $a . '\' selected>' . $displayValues[$i] . '</option>';
                } else {
                    $html = $html . '<option value=\'' . $a . '\'>' . $displayValues[$i] . '</option>';
                }
                $i++;
            }
        }
        $html .= '</select>';
        return $html;
    }

    public static function multimenu($name, $values, $displayValues, $selectedValue, $class, $other = '') {
        $html = '<select name="' . $name . '" class="' . $class . '" ' . $other . '>';
        $i = 0;
        if (!is_array($values)) {
            $html = $html . '<option value="" selected>' . OOZ_TXT_366 . '</option>';
        } else {
            foreach ($values as $a) {
                if (is_array($selectedValue)) {
                    if (in_array($a, $selectedValue)) {
                        $html = $html . '<option value=\'' . $a . '\' selected>' . $displayValues[$i] . '</option>';
                    } else {
                        $html = $html . '<option value=\'' . $a . '\'>' . $displayValues[$i] . '</option>';
                    }
                } else {
                    $html = $html . '<option value=\'' . $a . '\'>' . $displayValues[$i] . '</option>';
                }
                $i++;
            }
        }
        $html .= '</select>';
        return $html;
    }

    /**
     * Creates html text box
     *
     * @param string $name Text box name
     * @param string $value Text box value
     * @param string $size Text box size
     * @return string Returns text box HTML
     */
    public static function textBox($name, $value, $size = '50', $class = '') {
        $html = '<input type="text" name="' . $name . '" size="' . $size . '" value="' . $value . '" class="' . $class . '">';
        return $html;
    }

    public static function textA($name, $value, $rows = '3', $columns = '50', $class = '', $other = '') {
        $html = '<textarea name="' . $name . '" rows="' . $rows . '" cols="' . $columns . '" class="' . $class . '" ' . $other . '">' . $value . '</textarea>';
        return $html;
    }

    /**
     * Creates html file upload box
     *
     * @param string $name File box name
     * @param string $maximumSize Maximum file size
     * @param string $size Text box size*
     * @param string $class Form field class
     * @return string Returns File box HTML
     */
    public static function fileUpload($name, $maximumSize, $size = '50', $class = '') {
        $html = '<input name="MAX_FILE_SIZE" value="' . $maximumSize . '" type="hidden">';
        $html .= '<input name="' . $name . '" size="' . $size . '" type="file" class="' . $class . '">';

        return $html;
    }

    /**
     * Render::dateField()
     *
     * @param mixed $nameID Field name id
     * @param mixed $value Field value
     * @param mixed $dateFormat Date format
     * @param string $class Form field class
     * @return Date field html
     */
    public static function dateField($nameID, $value, $dateFormat, $class = '') {
        // Return a date field based on date format
        $day = Render::textBox('day_' . $nameID, $value, '2', $class);
        $month = Render::textBox('month_' . $nameID, $value, '2', $class);
        $day = Render::textBox('year_' . $nameID, $value, '4', $class);

        switch ($dateFormat) {
            case 'dmY':
                $html = $day . '-' . $month . '-' . $year . ' ' . OOZ_TXT_382;
                break;
            case 'mdY':
                $html = $month . '-' . $day . '-' . $year . ' ' . OOZ_TXT_383;
                break;
            default:
                $html = $day . '-' . $month . '-' . $year . ' ' . OOZ_TXT_382;
        }
        return $html;
    }

    /**
     * Creates html password box
     *
     * @param string $name Password box name
     * @param string $value Password box value
     * @param string $size Password box size
     * @return string Returns Password box HTML
     */
    public static function passwordBox($name, $value, $size = '50', $class = '') {
        $html = '<input type="password" name="' . $name . '" size="' . $size . '" value="' . $value . '" class="' . $class . '">';
        return $html;
    }

    /**
     * Creates html text area
     *
     * @param string $name Text box name
     * @param string $value Text box value
     * @param string $row Rows in text area
     * @param string $column Columns in text area
     * @return string Returns text area HTML
     */
    public static function textArea($name, $value, $rows = '3', $columns = '50', $class = '') {
        $html = '<textarea name="' . $name . '" rows="' . $rows . '" cols="' . $columns . '" class="' . $class . '">' . $value . '</textarea>';
        return $html;
    }

    /**
     * Render::fieldType()
     *
     * Returns hidden html form field
     *
     * @param string $name Text box name
     * @param string $value Text box value
     * @return string Returns text area HTML
     */
    public static function hiddenField($name, $value) {
        $html = '<input name="' . $name . '" id="' . $name . '" type="hidden" value="' . $value . '">';
        return $html;
    }

    /**
     * Render::formButton()
     *
     * @param mixed $type Button type
     * @param mixed $value Button value
     * @param string $name Button name
     * @param string $class Button class
     * @return string Returns form button HTML
     */
    public static function formButton($type, $name = '', $value, $class = 'formButton', $javascript = '') {
        $html = '<input name="' . $name . '" type="' . $type . '" value="' . $value . '" class="' . $class . '" ' . $javascript . '>';
        return $html;
    }

    /**
     * Render::checkBox()
     *
     * Returns checkbox html form field
     *
     * @param mixed $name Checkbox name
     * @param mixed $value Checkbox value
     * @param mixed $selectedValue If identical to $value checkbox is checked
     * @return mixed Returns Checkbox HTML
     */
    public static function checkBox($name, $value, $selectedValue, $class, $javascript = '') {
        if ($value == $selectedValue) {
            $html = '<input name="' . $name . '" type="checkbox" value="' . $value . '" ' . $javascript . ' class="' . $class . '" checked>';
        } else {
            $html = '<input name="' . $name . '" type="checkbox" value="' . $value . '" ' . $javascript . ' class="' . $class . '">';
        }
        return $html;
    }

    /**
     * Render::radioButton()
     *
     * @param mixed $name Radio name
     * @param mixed $value Value
     * @param mixed $selectedValue Selected Value
     * @param mixed $class CSS Class
     * @param string $javascript Other options such as javascript
     * @return
     */
    public static function radioButton($name, $value, $selectedValue, $class, $javascript = '') {
        if ($value == $selectedValue) {
            $html = '<input name="' . $name . '" type="radio" value="' . $value . '" ' . $javascript . ' class="' . $class . '" checked>';
        } else {
            $html = '<input name="' . $name . '" type="radio" value="' . $value . '" ' . $javascript . ' class="' . $class . '">';
        }
        return $html;
    }

    /**
     * Render::multiRadio()
     *
     * @param string $name Form field name
     * @param array $valueArray Form field values
     * @param array $displayArray Form field display values
     * @return Radio html
     */
    public static function multiRadio($name, $valueArray, $displayArray, $selectedValue, $defaultValue, $class) {
        if ($selectedValue == '') {
            $selectedValue = $defaultValue;
        }
        $i = 0;
        $html = '';
        foreach ($valueArray as $value) {
            $html .= Render::radioButton($name, $value, $selectedValue, $class) . ' ' . $displayArray[$i] . ' ';
            $i++;
        }
        return $html;
    }

    /**
     * Render::formField()
     *
     * Returns a html form field based on the type of field specified.
     *
     * @param mixed $type Form type: textbox/textarea/password/menu/checkbox/hidden/submit_button/reset_button/button
     * @param mixed $fieldName Form field name
     * @param array $fieldValue Form field value
     * @param array $displayValue Form display value, also sets checkbox to selected
     * @param mixed $defaultValue Default form field value
     * @return mixed Return a form field based on the type specified including
     * the form field name and value(s)
     */
    public static function formField($type, $fieldName, $fieldValue = '', $displayValue = '', $defaultValue = '', $class = 'formField', $width = '30', $height = '3', $javascript = '') {
        // Create a form field type based on the $type variable
        switch ($type) {
            case 'textBox' :
                $field = Render::textBox($fieldName, $fieldValue, $width, $class);
                break;
            case 'password' :
                $field = Render::passwordBox($fieldName, $fieldValue, $width, $class);
                break;
            case 'textArea' :
                $field = Render::textArea($fieldName, $fieldValue, $height, $width, $class);
                break;
            case 'menu' :
                $field = Render::createMenu($fieldName, $fieldValue, $displayValue, $defaultValue, $class);
                break;
            case 'checkBox' :
                $field = Render::checkBox($fieldName, $fieldValue, $displayValue, $class);
                break;
            case 'hidden' :
                $field = Render::hiddenField($fieldName, $fieldValue);
                break;
            case RENDER_SUBMIT :
                $field = Render::formButton('submit', $fieldName, $fieldValue, $class, $javascript);
                break;
            case RENDER_RESET :
                $field = Render::formButton('reset', $fieldName, $fieldValue, $class, $javascript);
                break;
            case RENDER_BUTTON :
                $field = Render::formButton('button', $fieldName, $fieldValue, $class, $javascript);
                break;
            default :
                break;
        }
        return $field;
    }

    /**
     * Render::showInformation()
     *
     * @param string $text Text shown in table
     * @param string $imagePath Path to Image
     * @param string $titleClass Class applied to title cell
     * @param string $contentClass Class applied to content cell
     * @param string $enabled If message is enabled or not
     * @param boolean $lineBreak Adds a line break
     * @return $HTML HTML returned
     */
    public static function showInformation($text, $tableClass, $titleClass, $contentClass, $enabled, $theme, $image = '', $lineBreak = false) {
        if ($enabled == 'On') {
            // Create Table and populate with data (and formatting)
            $html = Render::startTable('100%', '0', '5', '0', $tableClass);
            if ($image != '') {
                $imagesFolder = 'themes/' . $theme . '/images/';
                $imageHTML = '<img src="' . $imagesFolder . $image . '"> ';
            }
            $html .= Render::tableData('2', '', 'left', '', $titleClass, array($imageHTML . '&nbsp;' . OOZ_TXT_354), 'row');
            $html .= Render::tableData('', '', 'left', '', $contentClass, array($text), 'row');
            $html .= Render::endTable();
            if ($lineBreak == true) {
                $html .= '<br />';
            }
            // Return HTML
            return $html;
        }
    }

    /**
     * Render::showResponse()
     *
     * @param mixed $text Response message
     * @param mixed $url URL to display if any
     * @return Response HTML
     */
    public static function showResponse($text, $url = '') {

        $responseHTML = "<strong>$text</strong><br />";
        ($url != '') ? $responseHTML .= '<br />' . $url . '<br />' : $responseHTML .= '';
        $tableRows = Render::tableData('', '', '', '', 'tdc1', array($responseHTML), 'row');
        $html = Render::table('95%', '0', '0', '0', 'tableIndent', $tableRows);

        // Return HTML
        return $html;
    }

    /**
     * Render::oozArray()
     *
     * Special array is setup where each key starts with OOZ_VBL_ with actions
     * to manipulate the array key
     *
     * @param mixed $array Array to be modified
     * @param mixed $action 'add' adds OOZ_ , 'remove' removes OOZ_ from array, 'unset' unsets OOZ_ array members
     * @return $array Returns prepended array
     */
    public static function oozVariables($array, $action) {
        switch ($action) {
            case 'add':
                foreach ($array as $key => $value) {
                    if (stristr($key, 'OOZ_VBL_') == false) {
                        unset($array[$key]);
                        $key = 'OOZ_VBL_' . $key;
                        $array[$key] = $value;
                    }
                }
                break;
            case 'remove':
                foreach ($array as $key => $value) {
                    if (stristr($key, 'OOZ_VBL_') == true) {
                        unset($array[$key]);
                        $key = ereg_replace('OOZ_VBL_', '', $key);
                        $array[$key] = $value;
                    }
                }
                break;
            case 'unset':
                foreach ($array as $key => $value) {
                    if (stristr($key, 'OOZ_VBL_') == true) {
                        // echo $key.'m';
                        $array[$key] = '';
                        unset($array[$key]);
                    } else {
                        // echo $key.'b';
                        $array[$key] = $value;
                    }
                }
                break;
            default:;
        }
        return $array;
    }

    /**
     * Creates a formatted URL
     *
     * @param string $href URL
     * @param string $text Text to display
     * @param string $class URL class
     * @param string $imageSource image source
     * @param string $javascript Other text such as javascript
     */
    public static function url($href, $text, $class, $imageSource = '', $javascript = '', $target = '_parent') {
        if ($imageSource != '') {
            $html = '<a class="' . $class . '" href="' . $href . '" ' . $javascript . ' target="' . $target . '"><img src="' . $imageSource . '" alt="' . $text . '" border="0"></a>';
        } else {
            $html = '<a class="' . $class . '" href="' . $href . '" ' . $javascript . ' target="' . $target . '">' . $text . '</a>';
        }
        return $html;
    }

    /**
     * Render::image()
     *
     * @param mixed $imageSource Full path to image
     * @param string $enabled Image enabled
     * @param string $altText Alernate image text
     * @param string $javascript Optional javascript
     * @return Image HTML
     */
    public static function image($imageSource, $enabled = 'Yes', $altText = '', $javascript = '') {
        if ($enabled == 'Yes') {
            $html = '<img src="' . $imageSource . '" alt="' . $altText . '" ' . $javascript . '>';

            return $html;
        }
    }

    /**
     * Render::selectedClass()
     *
     * @param mixed $haystack URL to search
     * @param mixed $needle Text in URL to search for
     * @param mixed $unselectedClass Class to use when text does not exist
     * @param mixed $selectedClass Class to use when text does exist
     * @return
     */
    public static function selectedClass($haystack, $needle, $unselectedClass, $selectedClass) {
        // Typically checks to see if text exists in url and if it does sets a different class
        $class = (stristr($haystack, $needle)) ? $selectedClass : $unselectedClass;
        return $class;
    }

    /**
     * Returns the string only if the users role allows
     *
     * @param string $string A string of data
     * @param integer $userRole Number representing user rold
     * @param integer $allowedRole Number representing allowed role
     * @return string
     */
    public static function secureReturn($string, $userRole, $allowedRole) {
        // The greater the permissions, the lower the allowed role value
        if ($allowedRole >= $userRole) {
            return $string;
        }
    }

    public static function secureEnd($userRole, $allowedRole) {
        // The greater the permissions, the lower the allowed role value
        if ($allowedRole < $userRole) {
            $html = Render::showResponse(OOZ_TXT_356, '', 'URL');
            define('OOZ_HEADING', OOZ_TXT_502);
            define('OOZ_BODY', $html);
            Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
            die;
        }
    }

    /**
     * Returns a value based on whether a constant is defined
     *
     * @param string $aliasValue
     * @param string $originalValue
     * @return Contant value
     */
    public static function languageAlias($aliasValue, $originalValue) {
        if (defined($aliasValue)) {
            $value = constant($aliasValue);
        } else {
            $value = constant($originalValue);
        }
        return $value;
    }

    public static function create_fcc_ticket($areacode, $adsl_no, $item_id, $ticket_desc, $problem_type, $frame, $pop_id, $dslam_type, $attempt = 0, $platform = null) {
        $fcc_fun = '1';
        /* if(Render::check_create_or_reopen_fcc($item_id) == 'reopen') {
          Render::reopen_fcc_ticket($item_id);
          } else { */
        // Check if area code
        $areacode = trim($areacode);
        if ($areacode == '') {
            // Select Area Code From aims_item
            $areacode = Render::select_area_code($item_id);
        }

        //if (Render::get_last_service_id_fcc($item_id)) {
        if (Render::check_pop_fcc($item_id) || $platform == 'FTTH') {
            $retry_log_text = '';
            if ($attempt != 0) {
                $retry_log_text .= 'By retry script ';
            }
            $RqUID = time();
            require_once('oozfw/lib/ooz_xml.class.php');
            include('WSDLs/FCC/createFCCTicket.php');
            $result = Render::create_WSDL_Request($createFCCTicket, FCC_SOAPAction . "/createFCCTicket");
            $service_id = '3'; // Refer to FCC
            if (substr($result, 0, 5) == "<?xml") { // returned xml data
                $index = XML::XMLtoArray($result);
                // check if ticket created on FCC
                if (is_array($index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['NS1:FAULT'])) {
                    $status_code_res = $index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['NS1:FAULT']['DETAIL']['NS2:FCCTICKETMANAGEMENTFAULT']['STATUSCODE'];
                    // When ticket not created on FCC Insert into services_error_logs table 
                    $services_logs_id = Render::insert_services_error_logs($item_id, $RqUID, $service_id, $fcc_id_res, $status_code_res, $attempt);
                    //fcc created ticket for FTTH
                    if ($platform == 'FTTH') {
                        if ($status_code_res == '-2') {
                            $status_code_res = "Duplicated.";
                        } elseif ($status_code_res == '-5') {
                            $status_code_res = "No defined exchange.";
                        } elseif ($status_code_res == '6') {
                            $status_code_res = "Missing data, routed to data entry.";
                        }
                        // Log text
                        $log_text = $retry_log_text . 'Failed to create ticket in FCC, error code : ' . $status_code_res;
                    } elseif ($status_code_res == '-3') {
                        // Log text
                        $log_text = $retry_log_text . 'Major Fault Problem';
                        $_POST['group_security'] = '49';
                        $_POST['custom_field_3'] = 'In Progress';
                        updateGroup($item_id);
                        checkStatus($item_id);
                    } elseif ($status_code_res == '-2') {
                        // Log text
                        $log_text = $retry_log_text . 'Duplicated';
                        $_POST['group_security'] = '20';
                        $_POST['custom_field_3'] = 'Pending FCC Duplicated';
                        updateGroup($item_id);
                        checkStatus($item_id);
                    } elseif ($status_code_res == '-10') {
                        // Log text
                        $log_text = $retry_log_text . 'Duplicated';
                        $_POST['group_security'] = '20';
                        $_POST['custom_field_3'] = 'Pending FCC';
                        updateGroup($item_id);
                        checkStatus($item_id);
                    } else {
                        $message_query = "SELECT message FROM `services_status_code` WHERE fcc_fun = " . $fcc_fun . " AND status_code =" . $status_code_res;
                        $res_query = mysql_query($message_query);
                        $message = mysql_fetch_row($res_query);
                        // Log text
                        $log_text = $retry_log_text . 'An error has occurred from FCC side, and FCC ticket has not created, error code : ' . $status_code_res . ' ' . $message[0];
                    }


                    // When error trace is enable save XML request and response.
                    if (FCC_TRACE_ERROR == '1') {
                        $log_type = '1'; // Refere to table services_error_logs
                        Render::insert_services_request_response($services_logs_id, $RqUID, $log_type, $createFCCTicket, $result);
                    }
                } else if ($index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['OUT2:CREATEFCCTICKETRESPONSE']['MSGRSHDR']['STATUSCODE'] == '0' OR $index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['OUT2:CREATEFCCTICKETRESPONSE']['MSGRSHDR']['STATUSCODE'] == '6') { // ticket has created successfully
                    $create_type = '';
                    if ($index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['OUT2:CREATEFCCTICKETRESPONSE']['MSGRSHDR']['STATUSCODE'] == '0') {
                        $status_code_res = '0';
                    } else if ($index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['OUT2:CREATEFCCTICKETRESPONSE']['MSGRSHDR']['STATUSCODE'] == '6') {
                        $status_code_res = '6';
                        $create_type = ' with missing commercial data and status code 6';
                    }
                    $fcc_id_res = $index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['OUT2:CREATEFCCTICKETRESPONSE']['FCCTICKETID']['ID'];
                    // Insert into services items table 
                    $services_logs_id = Render::insert_service_items($item_id, $RqUID, $service_id, $fcc_id_res, $status_code_res);
                    // Log text
                    $log_text = $retry_log_text . 'Ticket has created successfully on FCC with ID ' . $fcc_id_res . $create_type;
                    //fcc created ticket for FTTH
                    if ($platform == 'FTTH') {
                        // Change ticket status
                        $ticket_status = 'FTTH-FCC Created';
                    } else {
                        // Change ticket status
                        $ticket_status = 'Pending FCC';
                    }
                    // Update status Items table
                    Render::update_status_item($item_id, $ticket_status);

                    // When success trace is enable save XML request and response.
                    if (FCC_TRACE_SUCCESS == '1') {
                        $type = '0'; // Refere to table service_items
                        Render::insert_services_request_response($services_logs_id, $RqUID, $log_type, $createFCCTicket, $result);
                    }
                } else {
                    // When error trace is enable save XML request and response.
                    if (FCC_TRACE_ERROR == '1') {
                        $log_type = '1'; // Refere to table services_error_logs
                        Render::insert_services_request_response($services_logs_id, $RqUID, $log_type, $createFCCTicket, $result);
                    }
                }
            } else { // service is not reachable
                // Log text
                $log_text = $retry_log_text . 'FCC service could be down';
                // when service not reachable.
                $fcc_id_res = null;
                $status_code_res = 2;
                $services_logs_id = Render::insert_services_error_logs($item_id, $RqUID, $service_id, $fcc_id_res, $status_code_res, $attempt);

                // When error trace is enable save XML request with empty response.
                if (FCC_TRACE_ERROR == '1') {
                    $log_type = '1'; // Refere to table services_error_logs
                    Render::insert_services_request_response($services_logs_id, $RqUID, $log_type, $createFCCTicket);
                }
            }
            // Insert into Core Log table
            Render::insert_core_log($item_id, $log_text);
            //}
            //}
        }
    }

    public static function reopen_fcc_ticket($item_id, $platform = null) {
        if (Render::check_pop_fcc($item_id) || $platform == 'FTTH') {
            $status_code_res = '';
            $fcc_id_res = Render::get_last_ticket_fcc($item_id);
            //$fcc_id_res = $item_id; // This line for test only and we will be removed after test
            if ($fcc_id_res) {
                $RqUID = time();
                require_once('oozfw/lib/ooz_xml.class.php');
                include('WSDLs/FCC/reopenFCCTicket.php');
                $result = Render::create_WSDL_Request($reopenFCCTicket, FCC_SOAPAction . "/reopenFCCTicket");
                $service_id = '6'; // Refer to reopenFCCTicket

                if (substr($result, 0, 5) == "<?xml") { // returned xml data
                    $index = XML::XMLtoArray($result);
                    // check if ticket not reopened on FCC
                    if (is_array($index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['NS1:FAULT'])) {
                        $status_code_res = $index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['NS1:FAULT']['DETAIL']['NS2:FCCTICKETMANAGEMENTFAULT']['STATUSCODE'];
                        // When ticket not created on FCC Insert into services_error_logs table
                        $services_logs_id = Render::insert_services_error_logs($item_id, $RqUID, $service_id, $fcc_id_res, $status_code_res);
                        // Log text
                        $log_text = 'An error has occurred from FCC side, and FCC ticket has not reopened, error code : ' . $status_code_res;

                        // When error trace is enable save XML request and respons.
                        if (FCC_TRACE_ERROR == '1') {
                            $log_type = '1'; // Refere to table services_error_logs
                            Render::insert_services_request_response($services_logs_id, $RqUID, $log_type, $reopenFCCTicket, $result);
                        }
                        if ($status_code_res == '-7') {
                            Render::insert_core_log($item_id, $log_text);
                            $sql_ticket = mysql_query("SELECT * FROM `aims_items` WHERE `item_id`= '$item_id' LIMIT 1");
                            if (mysql_num_rows($sql_ticket) != 0) {
                                $item_result = mysql_fetch_assoc($sql_ticket);
                                // Get pop id
                                $sql_get_pop_id = "SELECT POPId from aims_Pops_Zone WHERE POPName = '" . $item_result['custom_field_31'] . "'";
                                $pop_id_res = DB::query($sql_get_pop_id, DSN, OOZ_SET_SHOW_SQL);
                                $row_pop_id = DB::fetchArray($pop_id_res);
                                $pop_id = $row_pop_id['POPId'];
                                Render::create_fcc_ticket($item_result['areacode'], $item_result['custom_field_25'], $item_id, $item_result['custom_field_42'], $item_result['custom_field_18'], $item_result['custom_field_37'], $pop_id, $item_result['custom_field_50']);
                            }
                        }
                    } else if ($index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['OUT2:REOPENFCCTICKETRESPONSE']['MSGRSHDR']['STATUSCODE'] == '0' OR $index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['OUT2:CREATEFCCTICKETRESPONSE']['MSGRSHDR']['STATUSCODE'] == '6') { // ticket has created successfully
                        if ($index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['OUT2:CREATEFCCTICKETRESPONSE']['MSGRSHDR']['STATUSCODE'] == '0') {
                            $status_code_res = '0';
                        } else if ($index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['OUT2:CREATEFCCTICKETRESPONSE']['MSGRSHDR']['STATUSCODE'] == '6') {
                            $status_code_res = '6';
                            $create_type = ' with missing commercial data and status code 6';
                        }
                        // Insert into services items table 
                        $services_logs_id = Render::insert_service_items($item_id, $RqUID, $service_id, $fcc_id_res, $status_code_res);
                        // Log text
                        $log_text = 'Ticket has reopened successfully on FCC' . $create_type;
                        //fcc created ticket for FTTH
                        if ($platform == 'FTTH') {
                            // Change ticket status
                            $ticket_status = 'FTTH-FCC Created';
                        } else {
                            // Change ticket status
                            $ticket_status = 'Pending FCC';
                        }
                        // Update status Items table
                        Render::update_status_item($item_id, $ticket_status);

                        // When success trace is enable save XML request and response.
                        if (FCC_TRACE_SUCCESS == '1') {
                            $type = '0'; // Refere to table service_items
                            Render::insert_services_request_response($services_logs_id, $RqUID, $log_type, $reopenFCCTicket, $result);
                        }
                    } else {
                        // When error trace is enable save XML request and response.
                        if (FCC_TRACE_ERROR == '1') {
                            $log_type = '1'; // Refere to table services_error_logs
                            Render::insert_services_request_response($services_logs_id, $RqUID, $log_type, $reopenFCCTicket, $result);
                        }
                    }
                } else { // service is not reachable
                    // Log text
                    $log_text = 'FCC service could be down';
                    // when service not reachable.
                    $status_code_res = 2;
                    $services_logs_id = Render::insert_services_error_logs($item_id, $RqUID, $service_id, $fcc_id_res, $status_code_res);

                    // When error trace is enable save XML request with empty response.
                    if (FCC_TRACE_ERROR == '1') {
                        $log_type = '1'; // Refere to table services_error_logs
                        Render::insert_services_request_response($services_logs_id, $RqUID, $log_type, $reopenFCCTicket);
                    }
                }
                if ($status_code_res != '-7') {
                    // Insert into Core Log table
                    Render::insert_core_log($item_id, $log_text);
                }
            }
        }
    }

    public static function close_fcc_ticket($item_id, $interruptFlag = '0', $platform = null, $close_code) {
        $fcc_fun = '2';
        if (Render::check_pop_fcc($item_id) || $platform == 'FTTH') {
            $fcc_id_res = Render::get_last_ticket_fcc($item_id);
            
                    $RqUID = time();
                    require_once('oozfw/lib/ooz_xml.class.php');
                    include('WSDLs/FCC/closeFCCTicket.php');
                    $result = Render::create_WSDL_Request($closeFCCTicket, FCC_SOAPAction . "/closeFCCTicket");
                    if ($interruptFlag == '0') {
                        // check if ticket transfered to any group or closed with status returned from FCC
                        $service_id = '4'; // Refer to closeFCCTicket
                    } else {
                        // check if ticket transfered to any group or closed with status pending FCC
                        $service_id = '5'; // Refer to interruptFCCTicket
                    }

                    if (substr($result, 0, 5) == "<?xml") { // returned xml data
                        $index = XML::XMLtoArray($result);
                        // check if ticket created on FCC
                        if (is_array($index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['NS1:FAULT'])) {
                            $status_code_res = $index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['NS1:FAULT']['DETAIL']['NS2:FCCTICKETMANAGEMENTFAULT']['STATUSCODE'];
                            // When ticket not created on FCC Insert into services_error_logs table
                            $services_logs_id = Render::insert_services_error_logs($item_id, $RqUID, $service_id, $fcc_id_res, $status_code_res);
                            $message_query = "SELECT message FROM `services_status_code` WHERE fcc_fun = " . $fcc_fun . " AND status_code =" . $status_code_res;
                            $res_query = mysql_query($message_query);
                            $message = mysql_fetch_row($res_query);
                            // Log text
                            $log_text = 'An error has occurred from FCC side, and FCC ticket has not closed, error code : ' . $status_code_res . ' ' . $message[0];

                            // When error trace is enable save XML request and response.
                            if (FCC_TRACE_ERROR == '1') {
                                $log_type = '1'; // Refere to table services_error_logs
                                Render::insert_services_request_response($services_logs_id, $RqUID, $log_type, $closeFCCTicket, $service_id, $item_id, $result);
                            }
                        } else if ($index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['OUT2:CLOSEFCCTICKETRESPONSE']['MSGRSHDR']['STATUSCODE'] == '0') { // ticket has created successfully
                            $status_code_res = '0';
                            // Insert into services items table 
                            $services_logs_id = Render::insert_service_items($item_id, $RqUID, $service_id, $fcc_id_res, $status_code_res);
                            // Log text
                            $log_text = 'Ticket has closed successfully on FCC';

                            // When success trace is enable save XML request and response.
                            if (FCC_TRACE_SUCCESS == '1') {
                                $type = '0'; // Refere to table service_items
                                Render::insert_services_request_response($services_logs_id, $RqUID, $log_type, $closeFCCTicket, $service_id, $item_id, $result);
                            }
                        } else {
                            // When error trace is enable save XML request and response.
                            if (FCC_TRACE_ERROR == '1') {
                                $log_type = '1'; // Refere to table services_error_logs 
                                Render::insert_services_request_response($services_logs_id, $RqUID, $log_type, $closeFCCTicket, $service_id, $item_id, $result);
                            }
                        }
                    } else { // service is not reachable
                        // Log text
                        $log_text = 'FCC service could be down';
                        // when service not reachable.
                        $fcc_id_res = null;
                        $status_code_res = 2;
                        $services_logs_id = Render::insert_services_error_logs($item_id, $RqUID, $service_id, $fcc_id_res, $status_code_res);

                        // When error trace is enable save XML request with empty response.
                        if (FCC_TRACE_ERROR == '1') {
                            $log_type = '1'; // Refere to table services_error_logs
                            Render::insert_services_request_response($services_logs_id, $RqUID, $log_type, $closeFCCTicket, $service_id, $item_id );
                        }
                    }
                    // Insert into Core Log table
                    Render::insert_core_log($item_id, $log_text);
               
        } else {
            $sql_items = "SELECT custom_field_31 FROM " . OOZ_SET_TABLE_PREFIX . "items WHERE item_id = '" . $item_id . "' ";
            $result_items = DB::query($sql_items, DSN, OOZ_SET_SHOW_SQL);
            $row_items = DB::fetchArray($result_items);
            $pop_name = $row_items['custom_field_31'];
            $log_text = 'TTS- ' . $pop_name . ' is not FCC';
            Render::insert_core_log($item_id, $log_text);
        }
    }

    public static function get_last_ticket_fcc($item_id) {
        $sql = "SELECT return_id FROM " . OOZ_SET_TABLE_PREFIX . "services_items WHERE item_id = '" . $item_id . "' AND service_id in('3','6') ORDER BY id DESC LIMIT 1";
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        if (DB::numRows($result) > 0) {
            $row = DB::fetchArray($result);
            $fcc_id = $row['return_id'];
            return $fcc_id;
        } else {
            return false;
        }
    }

    // check ticket created and still opened
    public static function get_last_service_id_fcc($item_id) {
        $sql = "SELECT service_id FROM " . OOZ_SET_TABLE_PREFIX . "services_items WHERE item_id = '" . $item_id . "' ORDER BY id DESC LIMIT 1";
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        if (DB::numRows($result) > 0) {
            $row = DB::fetchArray($result);
            $service_id = $row['service_id'];
            if ($service_id == 3) {
                return false;
            } else {
                return true;
            }
        } else {
            return true;
        }
    }

    public static function check_ticket_closed_fcc($fcc_id) {
        $sql = "SELECT return_id FROM " . OOZ_SET_TABLE_PREFIX . "services_items WHERE return_id = '" . $fcc_id . "' AND service_id in('4','5') ORDER BY id DESC LIMIT 1";
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        if (DB::numRows($result) > 0) {
            return 'closed';
        } else {
            return 'opened';
        }
    }

    public static function check_create_or_reopen_fcc($item_id) {
        $sql = "SELECT create_date FROM aims_core_log WHERE item_id = '" . $item_id . "' AND status_text = 'Returned From FCC' ORDER BY create_date DESC LIMIT 1";
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        if (DB::numRows($result) > 0) {
            $row = DB::fetchArray($result);
            $created = $row['create_date'];
            $dif_hours = (time() - $created) / (60 * 60);
            if (($dif_hours - 72) <= 0) {
                return 'reopen';
            } else {
                return 'create';
            }
        } else {
            return 'create';
        }
    }

    public static function ftth_check_create_or_reopen_fcc($item_id) {
        $sql = "SELECT create_date FROM aims_core_log WHERE item_id = '" . $item_id . "' AND status_text = 'FTTH-Returned From FCC' ORDER BY create_date DESC LIMIT 1";
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        if (DB::numRows($result) > 0) {
            $row = DB::fetchArray($result);
            $created = $row['create_date'];
            $dif_hours = (time() - $created) / (60 * 60);
            if (($dif_hours - 72) <= 0) {
                return 'reopen';
            } else {
                return 'create';
            }
        } else {
            return 'create';
        }
    }

    public static function check_ticket_exist_fcc($item_id) {
        $sql = "SELECT id FROM " . OOZ_SET_TABLE_PREFIX . "services_items WHERE item_id = '" . $item_id . "' AND service_id in('3','6') ORDER BY id DESC LIMIT 1";
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        if (DB::numRows($result) > 0) {
            $row = DB::fetchArray($result);
            $id = $row['id'];
            return $id;
        } else {
            return false;
        }
    }

    public static function check_pop_fcc($item_id) {
        $sql_items = "SELECT custom_field_8, custom_field_31 FROM " . OOZ_SET_TABLE_PREFIX . "items WHERE item_id = '" . $item_id . "' ";
        $result_items = DB::query($sql_items, DSN, OOZ_SET_SHOW_SQL);
        if (DB::numRows($result_items) > 0) {
            $row_items = DB::fetchArray($result_items);
            $sql_pops = "SELECT FCC FROM " . OOZ_SET_TABLE_PREFIX . "Pops_Zone WHERE POPId = '" . $row_items['custom_field_8'] . "'";
            $result_pops = DB::query($sql_pops, DSN, OOZ_SET_SHOW_SQL);
            if (DB::numRows($result_pops) > 0) {
                $row_pops = DB::fetchArray($result_pops);
                $FCC = $row_pops['FCC'];
                if ($FCC == '1') {
                    return true;
                }
            }
        }
        return false;
    }

    public static function insert_core_log($item_id, $log_text, $status_text = null) {

        // Core log parameters
        unset($core_log_array);
        $core_log_array['id'] = NULL;
        $core_log_array['item_id'] = $item_id;
        $core_log_array['create_date'] = time();
        $core_log_array['item_identifier'] = 1; //1 Reserved for item status update
        $core_log_array['security_id'] = FCCUserID; //$_SESSION['access_user_id'];
        $core_log_array['role_id'] = '0';
        if ($status_text == null) {
            $core_log_array['log_text'] = $log_text;
        } else {
            $core_log_array['status_text'] = $status_text;
        }
        //$columnArray['log_item_sequence'] = $SequenceID++;
        // Insert into Core Log table
        $core_log_array_sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $core_log_array);
        DB::query($core_log_array_sql, DSN, OOZ_SET_SHOW_SQL);
    }

    public static function update_status_item($item_id, $ticket_status) {
        // Update log with new status
        Render::insert_core_log($item_id, '', $ticket_status);
        // Update status Items table change ticket status
        $itemColumnArray['custom_field_3'] = $ticket_status;
        $condition = "WHERE item_id = '" . $item_id . "'";
        $itemColumnArray['lastLogId'] = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'id', $condition);
        $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $itemColumnArray, $condition);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        $_POST['custom_field_3'] = $ticket_status;
        $_POST['status'] = $ticket_status;
    }

    public static function insert_service_items($item_id, $RqUID_res, $service_id, $fcc_id_res, $status_code_res) {
        // Shared parameters between services_items table and services_error_logs table
        $service_items['service_request_id'] = $RqUID_res;
        $service_items['service_id'] = $service_id;
        $service_items['item_id'] = $item_id;
        $service_items['return_id'] = $fcc_id_res;
        $service_items['services_status_code_id'] = $status_code_res;
        $service_items['created'] = $RqUID_res;
        // Insert into services items table 
        $service_items_sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'services_items', $service_items);
        DB::query($service_items_sql, DSN, OOZ_SET_SHOW_SQL);
        $last_id = mysql_insert_id();
        return $last_id;
    }

    public static function insert_services_error_logs($item_id, $RqUID_res, $service_id, $fcc_id_res, $status_code_res, $attempt = 0) {
        $services_error_logs['service_request_id'] = $RqUID_res;
        $services_error_logs['service_id'] = $service_id;
        $services_error_logs['item_id'] = $item_id;
        $services_error_logs['return_id'] = $fcc_id_res;
        $services_error_logs['services_status_code_id'] = $status_code_res;
        $services_error_logs['attempt'] = $attempt;
        $services_error_logs['created'] = $RqUID_res;

        // When ticket not created on FCC Insert into services_error_logs table
        $services_error_logs_sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'services_error_logs', $services_error_logs);
        DB::query($services_error_logs_sql, DSN, OOZ_SET_SHOW_SQL);
        $last_id = mysql_insert_id();
        return $last_id;
    }

    // When enable FCC tracing insert into services_request_response table 
    public static function insert_services_request_response($services_logs_id, $RqUID, $log_type, $service_request, $service_id, $item_id, $service_response = '') {
        $services_request_response['services_logs_id'] = $services_logs_id;
        $services_request_response['service_request'] = $service_request;
        $services_request_response['service_response'] = $service_response;
        $services_request_response['log_type'] = $log_type;
        $services_request_response['created'] = $RqUID;
		$services_request_response['service_id'] = $service_id;
		$services_request_response['item_id'] = $item_id;
        $services_error_logs_sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'services_request_response', $services_request_response);
        DB::query($services_error_logs_sql, DSN, OOZ_SET_SHOW_SQL);
    }

    public static function insert_services_text_logs($RqUID, $services_logs_id, $message) {
        $services_text_logs['services_logs_id'] = $services_logs_id;
        $services_text_logs['text'] = $message;
        $services_text_logs['created'] = $RqUID;

        // When ticket not created on FCC Insert into services_error_logs table
        $services_text_logs_sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'services_text_logs', $services_text_logs);
        DB::query($services_text_logs_sql, DSN, OOZ_SET_SHOW_SQL);
    }

    public static function select_area_code($item_id) {
        $sql_items = "SELECT areacode FROM " . OOZ_SET_TABLE_PREFIX . "items WHERE item_id = '" . $item_id . "' ";
        $result_items = DB::query($sql_items, DSN, OOZ_SET_SHOW_SQL);
        if (DB::numRows($result_items) > 0) {
            $row_items = DB::fetchArray($result_items);
            return $row_items['areacode'];
        }
    }

    public static function send_FCC_note($item_id, $message, $attempt = 0) {
        require_once('oozfw/lib/ooz_xml.class.php');
        $FCCID = Render::get_last_ticket_fcc($item_id);
        $RqUID = time();
        include('WSDLs/FCC/updateFCCTicketNoteBody.php');
        $result = Render::create_WSDL_Request($updateFCCTicketNoteBody, FCC_SOAPAction . "/updateFCCTicketNote");
        $service_id = '2'; // Refer to updateFCCTicketNote
        $retry_log_text = '';
        if ($attempt != 0) {
            $retry_log_text .= 'By retry script ';
        }
        if (substr($result, 0, 5) == "<?xml") { // returned xml data
            $index = XML::XMLtoArray($result);
            // check if ticket note updated on FCC
            if (is_array($index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['NS1:FAULT'])) {
                $status_code_res = $index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['NS1:FAULT']['DETAIL']['NS2:FCCTICKETMANAGEMENTFAULT']['STATUSCODE'];
                // When ticket note not updated on FCC Insert into services_error_logs table
                $services_logs_id = Render::insert_services_error_logs($item_id, $RqUID, $service_id, $FCCID, $status_code_res);
                // Log text
                $log_text = $retry_log_text . ' An error has occurred from FCC side, and FCC ticket note has not updated, error code : ' . $status_code_res;

                // Insert message into services_text_logs table
                Render::insert_services_text_logs($RqUID, $services_logs_id, $message);

                // When error trace is enable save XML request and response.
                if (FCC_TRACE_ERROR == '1') {
                    $log_type = '1'; // Refere to table services_error_logs
                    Render::insert_services_request_response($services_logs_id, $RqUID, $log_type, $updateFCCTicketNoteBody, $result);
                }
            } else if ($index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['OUT2:UPDATEFCCTICKETNOTERESPONSE']['MSGRSHDR']['STATUSCODE'] == '0') { // ticket note has updated successfully
                $status_code_res = '0';
                // Insert into services items table 
                $services_logs_id = Render::insert_service_items($item_id, $RqUID, $service_id, $FCCID, $status_code_res);
                // Log text
                $log_text = $retry_log_text . ' Ticket note has updated successfully on FCC : ' . $message;

                // When success trace is enable save XML request and response.
                if (FCC_TRACE_SUCCESS == '1') {
                    $type = '0'; // Refere to table service_items
                    Render::insert_services_request_response($services_logs_id, $RqUID, $log_type, $updateFCCTicketNoteBody, $result);
                }
            } else {
                // When error trace is enable save XML request and response.
                if (FCC_TRACE_ERROR == '1') {
                    $log_type = '1'; // Refere to table services_error_logs
                    Render::insert_services_request_response($services_logs_id, $RqUID, $log_type, $updateFCCTicketNoteBody, $result);
                }
            }
        } else { // service is not reachable
            // Log text
            $log_text = 'FCC service could be down';
            // when service not reachable.
            $fcc_id_res = null;
            $status_code_res = 2;
            $services_logs_id = Render::insert_services_error_logs($item_id, $RqUID, $service_id, $FCCID, $status_code_res);

            // Insert message into services_text_logs table
            Render::insert_services_text_logs($RqUID, $services_logs_id, $message);

            // When error trace is enable save XML request with empty response.
            if (FCC_TRACE_ERROR == '1') {
                $log_type = '1'; // Refere to table services_error_logs
                Render::insert_services_request_response($services_logs_id, $RqUID, $log_type, $updateFCCTicketNoteBody);
            }
        }
        // Insert into Core Log table
        Render::insert_core_log($item_id, $log_text);
        return $log_text;
    }

    public static function create_WSDL_Request($soapBody, $action) {
        $settings = parse_ini_file('configuration/server_settings.php');
        include('WSDLs/FCC/envelope.php');
        include('WSDLs/FCC/header.php');
        $url = $settings['FCC_WSDL_URL'];
        //$SOAPEnvelope=$envelope; 
        //$SOAPHeader='';
        $SOAPBody = '<soapenv:Body>' . $soapBody . '</soapenv:Body></soapenv:Envelope>';
        $finalSOAP = $SOAPEnvelope . $SOAPHeader . $SOAPBody;
        $headers = array(
            'Content-Type: text/xml; charset=utf-8',
            'Content-Length: ' . strlen($finalSOAP),
            'SOAPAction: "' . $action . '"'
        );
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, TRUE);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $finalSOAP);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);

        if (($result = curl_exec($ch)) === FALSE) {
            $data = 'cURL error: ' . curl_error($ch) . '<br />\n';
        } else {
            $data = $result;
        }
        return $data;
    }

}

?>
