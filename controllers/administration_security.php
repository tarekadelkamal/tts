<?php

/**
 * License Pending: All distribution and use is forbidden until the final license
 * has been applied.
 *
 * Contact info@oneorzero.com for more information
 */ 
/**
 * Required Libraries
 */
require_once OOZ_SET_FRAMEWORK_PATH . '/lib/ooz_render.class.php';
require_once OOZ_SET_FRAMEWORK_PATH . '/abstract/ooz_' . OOZ_SET_DB_TYPE . '_wrap.class.php';
require_once OOZ_SET_FRAMEWORK_PATH . '/lib/ooz_shared.class.php';
require_once OOZ_SET_FRAMEWORK_PATH . '/lib/ooz_error_handler.class.php';
/**
 * Controller specific constants
 */
define('OOZ_SEC_BASE_URL', 'index.php?controller=' . $_GET['controller'] . '&subcontroller=administration_security');


/**
 * Shows secured security options
 */
function showSecurityOptions() {
    
    // Security Options
    $securityOption = Render::url(OOZ_SEC_BASE_URL . '&option=manage_users_groups', OOZ_TXT_73, 'URL');
    $tableRows = Render::secureReturn(Render::tableData('', '', '', '', 'tdc1', array($securityOption), 'row'), $_SESSION['access_role_id'], 2);
   // $securityOption = Render::url(OOZ_SEC_BASE_URL . '&option=new_user', OOZ_TXT_33, 'URL');
    //$securityOption = Render::url('asd', OOZ_TXT_33,'URL');
  $securityOption = Render::url('new/index.php/users/create_new_user', OOZ_TXT_33, 'URL');
    $tableRows .= Render::secureReturn(Render::tableData('', '', '', '', 'tdc1', array($securityOption), 'row'), $_SESSION['access_role_id'], 2);
    $securityOption = Render::url(OOZ_SEC_BASE_URL . '&option=new_group', OOZ_TXT_34, 'URL');
    $tableRows .= Render::secureReturn(Render::tableData('', '', '', '', 'tdc1', array($securityOption), 'row'), $_SESSION['access_role_id'], 2);
    //  $securityOption = Render::url(OOZ_SEC_BASE_URL . '&option=new_user', OOZ_TXT_37, 'URL') . '<br>';
    //  $tableRows .= Render::secureReturn(Render::tableData('', '', '', '', 'tdc1', array($securityOption), 'row'), $_SESSION['access_role_id'], 2);
    $html = Render::table('100%', '0', '5', '0', 'tcNavigationBorder', $tableRows);
    // Show page
    define('OOZ_HEADING', OOZ_TXT_28);
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

/**
 * Shows add and edit user pages.  Controller logic: new_user, modify_user, admin_modify_user
 *
 * @param string $userID Users ID
 * @param string $values Field values passes in via $_SESSION array for retaining form field values if error occurred during entry
 * @param mixed $adminEdit If TRUE the user is being edited by an administrator, if FALSE the user is updating their profile
 */
function showUser($userID = '', $values, $adminEdit = true) {
    //die;
    if ($userID == '') {
        // Used passed in values
        $fieldValues = $values;
    } else {
        // Get custom fields from database
        $columnArray = array('*');
        $condition = "WHERE user_id = '$userID'";
        $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $columnArray, $condition);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        $fieldValues = DB::fetchArray($result);
    }
    // Start form
    if ($userID == '') {
        $option = 'add_user';
    } else {
        $option = 'update_user';
    }

    $html = Render::startForm(OOZ_SEC_BASE_URL . '&option=' . $option);
   
    $tableRows = Render::tableData('2', '', '', '', 'section-title', array('<div><span>' . OOZ_TXT_155 . '</span></div>'), 'row');
    if ($adminEdit == true OR ($adminEdit == true AND $userID != '')) {
        $requiredInformation[OOZ_TXT_149] = Render::textBox('user_name', @$fieldValues['user_name'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    } else {
        $requiredInformation[OOZ_TXT_149] = Render::hiddenField('user_name', @$fieldValues['user_name'], OOZ_SET_FORM_FIELD_WIDTH, 'formField') . $fieldValues['user_name'];
    }
    $message = ($userID != '') ? OOZ_TXT_159 : '';
    $requiredInformation[OOZ_TXT_165] = Render::passwordBox('password_ftype', '', OOZ_SET_FORM_FIELD_WIDTH, 'formField') . ' ' . $message;
    //if ($userID != '') {  CR# 12201, remove the condition
    $requiredInformation[OOZ_TXT_166] = Render::passwordBox('password_confirm', '', OOZ_SET_FORM_FIELD_WIDTH, 'formField') . ' ' . $message;
    //}   CR# 12201, remove the condition
    $requiredInformation[OOZ_TXT_167] = Render::textBox('first_name', @$fieldValues['first_name'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    $requiredInformation[OOZ_TXT_168] = Render::textBox('last_name', @$fieldValues['last_name'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    $requiredInformation[OOZ_TXT_169] = Render::textBox('email', @$fieldValues['email'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    if ($_SESSION['access_role_id'] > 0) {  //Only global admin can create another global admin
        $roleIDs = array(1, 2, 3, 4, 5);
        $roleNames = array(OOZ_TXT_191, OOZ_TXT_192, OOZ_TXT_193, OOZ_TXT_194, OOZ_TXT_303);
        //print_r($roleNames);die;
    } else {
        $roleIDs = array(0, 1, 2, 3, 4, 5);
        $roleNames = array(OOZ_TXT_190, OOZ_TXT_191, OOZ_TXT_192, OOZ_TXT_193, OOZ_TXT_194, OOZ_TXT_303);
    }

    // Secure to OneOrZero Administrator level - 1
    //////// Waleed Raslan - 23/05/2012 ////////
    // Set the default selected user role to User
    (@$fieldValues['role']) ? $role = $fieldValues['role'] : $role = 4;
    $requiredInformation[OOZ_TXT_187] = Render::secureReturn(Render::menu('role', $roleIDs, $roleNames, $role, 'formField'), $_SESSION['access_role_id'], 1);
    //////// End of Waleed Raslan ////////
    // Remove from array if secured
    if ($requiredInformation[OOZ_TXT_187] == '') {
        unset($requiredInformation[OOZ_TXT_187]);
    }
    foreach ($requiredInformation as $name => $field) {
        $cellData = array('<strong>' . $name . '</strong>', $field);
        $tableRows .= Render::tableData('', array('30%', '70%'), '', '', 'tdc1', $cellData, 'row');
    }
    $html .= Render::table('100%', '0', '0', '0', 'tableIndent', $tableRows);
    unset($tableRows);
    $tableRows = Render::tableData('2', '', '', '', 'section-title', array('<div><span>' . OOZ_TXT_156 . '</span></div>'), 'row');
    // $fields['Title'] = Render::formField('textBox', 'title', array()$row['title']);
    //  $userInformation[OOZ_TXT_170] = Render::textBox('pager_email', @@$fieldValues['pager_email'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    $userInformation[OOZ_TXT_171] = Render::textBox('phone', @$fieldValues['phone'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    $userInformation[OOZ_TXT_172] = Render::textArea('address', @$fieldValues['address'], OOZ_SET_FORM_FIELD_HEIGHT, OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    $userInformation[OOZ_TXT_173] = Render::textBox('city', @$fieldValues['city'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    $userInformation[OOZ_TXT_174] = Render::textBox('state_province', @$fieldValues['state_province'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    $userInformation[OOZ_TXT_175] = Render::textBox('zip_postal', @$fieldValues['zip_postal'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    $userInformation[OOZ_TXT_176] = Render::textBox('country', @$fieldValues['country'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    $userInformation[OOZ_TXT_177] = Render::textBox('website', @$fieldValues['website'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    $userInformation[OOZ_TXT_178] = Render::textArea('other', @$fieldValues['other'], OOZ_SET_FORM_FIELD_HEIGHT, OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    $userInformation[OOZ_TXT_179] = Render::textBox('secret_question', @$fieldValues['secret_question'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    $userInformation[OOZ_TXT_180] = Render::textBox('secret_answer', @$fieldValues['secret_answer'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    foreach ($userInformation as $name => $field) {
        $cellData = array('<strong>' . $name . '</strong>', $field);
        $tableRows .= Render::tableData('', array('30%', '70%'), '', '', 'tdc1', $cellData, 'row');
    }
    $html .= Render::table('100%', '0', '0', '0', 'tableIndent', $tableRows);
    unset($tableRows);
    $show = Render::url('#', OOZ_TXT_373, 'URL', '', 'onclick="showRow(\'advance_user\');return false;"');
    $hide = Render::url('#', OOZ_TXT_374, 'URL', '', 'onclick="hideRow(\'advance_user\');return false;"');
    $styleAdvanceUser = (DB::sqlLookup(OOZ_SET_TABLE_PREFIX . 'users', 'WHERE user_id = ' . $_SESSION['access_user_id'] . ' AND settings LIKE "%{SHOW-HIDE=TRUE}%"', DSN, OOZ_SET_SHOW_SQL)) ? "" : 'style="display:none;"';
    if (strpos(@$fieldValues['settings'], "SHOW-HIDE=TRUE")) {
        $fieldValues['show_hide'] = 'Yes';
    } elseif (strpos(@$fieldValues['settings'], "SHOW-HIDE=FALSE")) {
        $fieldValues['show_hide'] = 'No';
    } else {
        $fieldValues['show_hide'] = (strtoupper(OOZ_SET_DEFAULT_LOG) == "YES") ? "Yes" : "No";
    }

    $tableRows = Render::tableData('2', '', '', '', 'section-title', array('<div>' . $show . $hide . '<span>' . OOZ_TXT_157 . '</span></div>'), 'row');
    // Administrators control the visual look of the users interface
    if ($adminEdit == true) {
        // Create a theme directory array
        if ($directory = opendir(OOZ_SET_INSTALL_PATH . '/themes/')) {
            $i = 0;
            while (($themeName = readdir($directory)) !== false) {
                if ($themeName != '.' && $themeName != '..' && is_dir(OOZ_SET_INSTALL_PATH . '/themes/' . $themeName)) {
                    $themeArray[$i++] = $themeName;
                }
            }
            closedir($directory);
        }
        $theme = (@$fieldValues['theme'] == '') ? OOZ_SET_DEFAULT_THEME : $fieldValues['theme'];
        $userPreferences[OOZ_TXT_182] = Render::menu('theme', $themeArray, $themeArray, $theme, 'formField');
    }
    $directory = opendir(OOZ_SET_INSTALL_PATH . '/language/');
    $i = 0;
    while ($languageFile = readdir($directory)) {
        if (is_file(OOZ_SET_INSTALL_PATH . '/language/' . $languageFile) && ereg('\.lang\.php$', OOZ_SET_INSTALL_PATH . 'language/' . $languageFile)) {
            $languageFileArray[$i++] = str_replace('.lang.php', '', $languageFile);
        }
    }
    $language = (@$fieldValues['language'] == '') ? OOZ_SET_DEFAULT_LANGUAGE : $fieldValues['language'];
    $userPreferences[OOZ_TXT_181] = Render::menu('language', $languageFileArray, $languageFileArray, $language, 'formField');
    // $userPreferences[OOZ_TXT_158] = Render::textBox('time_offset', @$fieldValues['time_offset'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    // Get all application xml files and create a application array
    $directories = opendir(OOZ_SET_INSTALL_PATH . '/applications/');
    $i = 0;
    while ($a = readdir($directories)) {
       
        $appXMLFile = $a . '.xml';
         
        if (is_file(OOZ_SET_INSTALL_PATH . '/applications/' . $a . '/' . $appXMLFile)) {
            $applicationFileArray[$i++] = OOZ_SET_INSTALL_PATH . '/applications/' . $a . '/' . $appXMLFile;
        }
    }
    // If any applications are found read them and create the applications array to set a home page
    if (is_array($applicationFileArray)) {
        foreach ($applicationFileArray as $filename) {
            $fp = fopen($filename, "r") or die("Cannot open " . $filename);
            $xmlparser = xml_parser_create('UTF-8') or die("Cannot create parser");
            $xml = fread($fp, 4096);
            xml_parser_set_option($xmlparser, XML_OPTION_SKIP_WHITE, 1);
            xml_parse_into_struct($xmlparser, $xml, $values);
            xml_parser_free($xmlparser);
            // Get the required xml values for each of the tags and build an array for the menu
            foreach ($values as $key => $value) {
                switch ($value['tag']) {
                    // Name of appplication
                    case 'NAME':
                        $nameArray[] = $value['value'];
                        // Use this when the base url is returned (next foreach)
                        $name = $value['value'];
                        break;
                    // Base url of the application (controller file GET value)
                    case 'BASE_URL':
                        $baseURLArray[] = $value['value'] . '}-{' . $name;
                        break;
                    default:;
                } // switch
            }
        }
    }

    $application = (@$fieldValues['home_controller'] == '') ? OOZ_SET_DEFAULT_APPLICATION : $fieldValues['home_controller'] . '}-{' . @$fieldValues['home_controller_name'];
    $userPreferences[OOZ_TXT_297] = Render::menu('home_controller', $baseURLArray, $nameArray, $application, 'formField');
    $userPreferences[OOZ_TXT_63] = Render::multiRadio('show_header', array('Yes', 'No'), array(OOZ_TXT_93, OOZ_TXT_94), @$fieldValues['show_header'], 'Yes', 'formField');
    $userPreferences[OOZ_TXT_64] = Render::multiRadio('show_graphics', array('Yes', 'No'), array(OOZ_TXT_93, OOZ_TXT_94), @$fieldValues['show_graphics'], 'Yes', 'formField');
    $userPreferences[OOZ_TXT_546] = Render::multiRadio('show_hide', array('Yes', 'No'), array(OOZ_TXT_563, OOZ_TXT_564), @$fieldValues['show_hide'], 'Yes', 'formField');

    if ($_GET['option'] == 'modify_user' && $_SESSION['TeamLeader'] == 1)
        $userPreferences['Team Leader'] = Render::multiRadio('TeamLeader', array('1', '0'), array(OOZ_TXT_93, OOZ_TXT_94), @$fieldValues['TeamLeader'], '0', 'formField');

    if ($_GET['option'] == '' && $_SESSION['TeamLeader'] == 1)
        $userPreferences['Team Leader'] = Render::multiRadio('TeamLeader', array('1', '0'), array(OOZ_TXT_93, OOZ_TXT_94), @$fieldValues['TeamLeader'], '0', 'formField');

    if ($_GET['option'] == 'admin_modify_user' && $_SESSION['access_role_id'] == 1)
        $userPreferences['Team Leader'] = Render::multiRadio('TeamLeader', array('1', '0'), array(OOZ_TXT_93, OOZ_TXT_94), @$fieldValues['TeamLeader'], '0', 'formField');

    if ($_GET['option'] == 'new_user')
        $userPreferences['Team Leader'] = Render::multiRadio('TeamLeader', array('1', '0'), array(OOZ_TXT_93, OOZ_TXT_94), '0', '0', 'formField');

    foreach ($userPreferences as $name => $field) {
        $cellData = array('<strong>' . $name . '</strong>', $field);
        $tableRows .= Render::tableData('', array('30%', '70%'), '', '', 'tdc1', $cellData, 'row', $styleAdvanceUser, 'advance_user');
    }
    $html .= Render::table('100%', '0', '0', '0', 'tableIndent', $tableRows);
    unset($tableRows);
    $endFormButtons = Render::hiddenField('user_id', @$fieldValues['user_id']);
    //Javascript field validation
    if ($userID == '') {
        $jsFieldNameArray = "['user_name','password_ftype','password_confirm','email','first_name','last_name']";
        $jsRequiredMsgArray = "['" . OOZ_TXT_471 . "','" . OOZ_TXT_472 . "','" . OOZ_TXT_473 . "','" . OOZ_TXT_474 . "','" . OOZ_TXT_549 . "','" . OOZ_TXT_550 . "']";
        $jsRequiredArray = "[true,true,true,true,true,true]";
    } else {
        $jsFieldNameArray = "['user_name','','','email','first_name','last_name']";
        $jsRequiredMsgArray = "['" . OOZ_TXT_470 . "','','','" . OOZ_TXT_474 . "','" . OOZ_TXT_549 . "','" . OOZ_TXT_550 . "']";
        $jsRequiredArray = "[true,false,false,true,true,true]";
    }
    $jsTestTypeArray = "['','','','email','','']";
    $jsErrorMsgArray = "['','','','" . OOZ_TXT_475 . "','','']";
    $javascript = "onClick=\"javascript:return fieldCheck('" . OOZ_TXT_468 . "'," . $jsTestTypeArray . "," . $jsFieldNameArray . "," . $jsErrorMsgArray . "," . $jsRequiredMsgArray . "," . $jsRequiredArray . ");\"";
    $submitText = ($userID != '') ? OOZ_TXT_74 : OOZ_TXT_69;
    $buttonArray[] = Render::formButton('submit', 'submit_button', $submitText, 'formButton', $javascript);
    $buttonArray[] = Render::formButton('reset', 'reset', OOZ_TXT_75, 'formButton');
    $endFormButtons .= Render::endFormButtons($buttonArray);
    $tableRows = Render::tableData('2', '', '', '', 'tdc1', array($endFormButtons), 'row');
    $html .= Render::table('95%', '0', '0', '0', 'tableIndent', $tableRows);

    if ($userID != '') {
        if ($adminEdit == true) {
            $heading = OOZ_TXT_154;
        } else {
            $heading = OOZ_TXT_148;
        }
    } else {
        $heading = OOZ_TXT_33;
    }
    define('OOZ_HEADING', $heading);
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

/**
 * Shows add and edit group pages.  Controller logic: new_group, modify_group
 *
 * @param string $groupID Groups ID
 * @param string $values Field values passes in via $_SESSION array for retaining form field values if error occurred during entry
 */
function showGroup($groupID = '', $values) {
    if ($groupID == '') {
        $html = Render::startForm(OOZ_SEC_BASE_URL . '&option=add_group');
        // Used passed in values
        $fieldValues = $values;
    } else {
        // Get group values from database
        $columnArray = array('group_id', 'group_name', 'description', 'role', 'sendSMS', 'automaticAssign');
        $condition = "WHERE group_id = '$groupID'";
        $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups', $columnArray, $condition);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        $fieldValues = DB::fetchArray($result);
        $html = Render::startForm(OOZ_SEC_BASE_URL . '&option=update_group');
    }
    $tableRows = Render::tableData('2', '', array('center'), '', 'section-title', array('<div><span>' . OOZ_TXT_188 . '</div></span>'), 'row');
    $requiredInformation[OOZ_TXT_150] = Render::textbox('group_name', @$fieldValues['group_name'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    $requiredInformation[OOZ_TXT_186] = Render::textArea('description', @$fieldValues['description'], OOZ_SET_FORM_FIELD_HEIGHT, OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    $requiredInformation['Automatic Assign'] = Render::multiRadio('automaticAssign', array('1', '0'), array(OOZ_TXT_93, OOZ_TXT_94), @$fieldValues['automaticAssign'], '0', 'formField');
    $roleIDs = array(1, 2, 3, 4, 5);
    $roleNames = array(OOZ_TXT_191, OOZ_TXT_192, OOZ_TXT_193, OOZ_TXT_194, OOZ_TXT_303);
    $requiredInformation[OOZ_TXT_187] = Render::menu('role', $roleIDs, $roleNames, @$fieldValues['role'], 'formField');
    ($fieldValues['sendSMS'] == 'yes') ? $selectedValue = $fieldValues['sendSMS'] : $selectedValue = '';
    //$requiredInformation[OOZ_TXT_658] =Render::radioButton('sendSMS', $fieldValues['sendSMS'], $selectedValue,'formField');
    $requiredInformation[OOZ_TXT_658] = Render::checkBox('sendSMS', $fieldValues['sendSMS'], $selectedValue, 'formField');
    $i = 0;
    foreach ($requiredInformation as $name => $field) {
        // $class = Render::setOddEvenClass($a, 'trc1', 'trc2');
        // $a in this case represents the defined variables above
        $cellData = array('<strong>' . $name . '</strong>', $field);
        $tableRows .= Render::tableData('', array('30%', '70%'), '', '', 'tdc1', $cellData, 'row');
        $i++;
    }
    $html .= Render::hiddenField('group_id', @$fieldValues['group_id']);
    $jsFieldNameArray = "['group_name']";
    $jsRequiredMsgArray = "['" . OOZ_TXT_197 . "']";
    $jsRequiredArray = "[true]";
    $jsTestTypeArray = "['']";
    $jsErrorMsgArray = "['']";
    $javascript = "onClick=\"javascript:return fieldCheck('" . OOZ_TXT_468 . "'," . $jsTestTypeArray . "," . $jsFieldNameArray . "," . $jsErrorMsgArray . "," . $jsRequiredMsgArray . "," . $jsRequiredArray . ");\"";
    $buttonArray[] = Render::formButton('submit', 'submit_button', OOZ_TXT_74, 'formButton', $javascript);
    $buttonArray[] = Render::formButton('reset', 'reset', OOZ_TXT_75, 'formButton');
    $endForm = Render::endFormButtons($buttonArray);
    $tableRows .= Render::tableData('', '', '', '', 'tdc1', array($endForm), 'row');
    $html .= Render::table('100%', '0', '0', '0', 'tableIndent', $tableRows);
    define('OOZ_HEADING', ($groupID != '') ? OOZ_TXT_185 : OOZ_TXT_184);
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

/**
 * Shows search options for users and groups.  Controller logic: manage_users_groups
 */
function showSearchOptions() {
    // Setup form fields with values from database
    $searchOptions = Render::menu('type', array('user_name', 'first_name', 'last_name', 'group_name'), array(OOZ_TXT_76, OOZ_TXT_77, OOZ_TXT_78, OOZ_TXT_79), OOZ_SET_DEFAULT_ITEM_TYPE, 'formField');
    $searchOperator = Render::menu('operator', array('LIKE', '='), array(OOZ_TXT_80, OOZ_TXT_81), '', 'formField');
    $searchCriteria = Render::textBox('criteria', '', OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    // Create two column table within form
    $html = Render::startForm(OOZ_SEC_BASE_URL . '&option=user_group_search');
    $tableRows = Render::tableData('', '', array('left'), '', 'section-title', array('<div><span>' . OOZ_TXT_147 . '</span></div>'), 'row');
    $searchHTML = OOZ_TXT_82 . ': ' . $searchOptions . ' ' . $searchOperator . ' ' . $searchCriteria;
    $tableRows .= Render::tableData('', '', array('left'), '', 'tdc1', array($searchHTML), 'row');
    $buttonArray[] = Render::formButton('submit', 'submit_button', OOZ_TXT_74, 'formButton');
    $buttonArray[] = Render::formButton('reset', 'reset', OOZ_TXT_75, 'formButton');
    $endFormButtons = Render::endFormButtons($buttonArray, '0', '2');
    $tableRows .= Render::tableData('', '', array('left'), '', 'tdc1', array($endFormButtons), 'row');
    $html .= Render::table('100%', '0', '5', '0', 'indentTable', $tableRows);
    define('OOZ_HEADING', OOZ_TXT_73);
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

/**
 * Adds user to database
 */
function addUser() {

    //CR#22402
    // Run CSRF check, on POST data, in exception mode, for 10 minutes, in one-time mode.
//    $csrf_result = NoCSRF::check('csrf_token', $_POST, false, 60 * 10, false);
//    if ($csrf_result != true) {
//        $html = Render::showResponse('The action you have requested is not allowed.', Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=administration_security&option=new_user', 'Return to form', 'URL'));
//        define('OOZ_BODY', $html);
//        Render::renderPage('all_actions_center', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
//        die;
//    }

    unset($_POST['csrf_token']);
    //////// Waleed Raslan - 23/05/2012 ////////
    // Remove whitespaces from username
    $_POST['user_name'] = trim($_POST['user_name']);
    //////// End of Waleed Raslan ////////
    // Check for duplicate and error handling
    $columnArray = array('user_name');
    $condition = "WHERE user_name = '" . $_POST['user_name'] . "'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
       
    if (DB::numRows($result) == 0) {
        // Set new id
          $array['user_id'] = DB::newID(OOZ_SET_TABLE_PREFIX . 'users', 'user_id');
        // MD5 the password
        $array['password'] = md5($_POST['password_ftype']);

        $array['created'] = time();
        $array['created_by'] = $_SESSION['access_user_id'];

        // Home controller
        $controllerArray = explode('}-{', $_POST['home_controller']);
        $controllerFileArray['home_controller'] = $controllerArray[0];
        $controllerNameArray['home_controller_name'] = $controllerArray[1];
        // Remove unwanted POST variables
        unset($_POST['password_confirm'], $_POST['password_ftype'], $_POST['submit_button'], $_POST['reset'], $_POST['user_id'], $_POST['home_controller']);
        // Set the settings
        $controllerFileArray['settings'] = ($_POST['show_hide'] == "Yes") ? "{SHOW-HIDE=TRUE}" : "{SHOW-HIDE=FALSE}";
        unset($_POST['show_hide']);

        // Build insert array
        $columnArray = array_merge($array, $_POST, $controllerFileArray, $controllerNameArray);
        // Insert form field values into row
        $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'users', $columnArray);
        //echo $sql ; die;
        DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
       
        showGroupMembership($array['user_id']);
        //$html = Render::showResponse('<strong>' . $_POST['user_name'] . '</strong> ' . OOZ_TXT_162,Render::url(OOZ_SEC_BASE_URL, OOZ_TXT_160, 'URL'));
        //define('OOZ_BODY', $html);
    } else {
        $html = Render::showResponse('<strong>' . $_POST['user_name'] . '</strong> ' . OOZ_TXT_163, Render::url(OOZ_SEC_BASE_URL . '&option=new_user', OOZ_TXT_161, 'URL'));
        define('OOZ_BODY', $html);
        define('OOZ_HEADING', OOZ_TXT_139);
        Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
    }
}

/**
 * Updates user information.  Controller logic: update_user
 */
function updateUser($userID) {

	$userID = $_SESSION['access_user_id'];
    // CR# 12201
    if ($_POST['password_ftype'] != $_POST['password_confirm']) {
        $html = Render::showResponse('Both password and confirm password fields should be matched', Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=administration_security&option=admin_modify_user&user_id=' . $userID, 'Return to form', 'URL'));
        define('OOZ_BODY', $html);
        Render::renderPage('all_actions_center', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
        die;
    }
    // End of CR# 12201
    //////// Waleed Raslan - 23/05/2012 ////////
    // Remove whitespaces from username
    $_POST['user_name'] = trim($_POST['user_name']);
    //////// End of Waleed Raslan ////////
    // Build insert array
    $controllerArray = explode('}-{', $_POST['home_controller']);
    $controllerFileArray['home_controller'] = $controllerArray[0];
    $controllerNameArray['home_controller_name'] = $controllerArray[1];
    // Set condition
    $condition = "WHERE user_id = '$userID'";
    
    //CR#22402
   if ($_SESSION['access_role_id'] > 2){
        unset($_POST['role']);//Anti hack
    }
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', array("settings"), $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = array_pop(DB::fetchArray($result));

    if (strpos($row, "{SHOW-HIDE=TRUE}")) {
        if ($_POST['show_hide'] != "Yes") {
            $controllerFileArray['settings'] = str_replace("{SHOW-HIDE=TRUE}", "{SHOW-HIDE=FALSE}", $row);
        }
    } elseif (strpos($row, "{SHOW-HIDE=FALSE}")) {
        if ($_POST['show_hide'] == "Yes") {
            $controllerFileArray['settings'] = str_replace("{SHOW-HIDE=FALSE}", "{SHOW-HIDE=TRUE}", $row);
        }
    } else {
        $controllerFileArray['settings'] = ($_POST['show_hide'] == "Yes") ? "{SHOW-HIDE=TRUE}" : "{SHOW-HIDE=FALSE}";
    }
    unset($_POST['show_hide']);

    $controllerFileArray['modified'] = time();
    $controllerFileArray['modified_by'] = $_SESSION['access_user_id'];

    if ($_POST['password_ftype'] != '') {
        $password['password'] = md5($_POST['password_ftype']);
        unset($_POST['password_ftype'], $_POST['submit_button'], $_POST['reset'], $_POST['user_id'], $_POST['home_controller'], $_POST['password_confirm']); // CR# 12201
        $columnArray = array_merge($password, $_POST, $controllerFileArray, $controllerNameArray);
    } else {
        unset($_POST['submit_button'], $_POST['reset'], $_POST['user_id'], $_POST['home_controller'], $_POST['password_ftype'], $_POST['password_confirm']);
        $columnArray = array_merge($_POST, $controllerFileArray, $controllerNameArray);
    }
    // Insert form field values into row
    $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'users', $columnArray, $condition);
    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $html = Render::showResponse($_POST['user_name'] . ' ' . OOZ_TXT_164, Render::url(OOZ_SEC_BASE_URL, OOZ_TXT_160, 'URL'));
    define('OOZ_BODY', $html);
    define('OOZ_HEADING', OOZ_TXT_361);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

/**
 * Add group to database
 */
/*function addGroup() {
    // Check for duplicate and error handling
    $columnArray = array('group_name');
    $condition = "WHERE group_name = '" . $_POST['group_name'] . "'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    if (DB::numRows($result) == 0) {
        // Remove unwanted POST variables
        unset($_POST['submit_button'], $_POST['reset'], $_POST['group_id']);
        // Set unique id
        $array['group_id'] = DB::newID(OOZ_SET_TABLE_PREFIX . 'groups', 'group_id');
        // Build insert array
        $columnArray = array_merge($array, $_POST);
        $columnArray['maxTickets'] = MAXTICKETS;
        // Insert form field values into row
        $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'groups', $columnArray);
        //echo die($sql);
        DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        
         $columnArray_permissions['group_id'] = $array['group_id'];
         $columnArray_permissions['module_rule_id'] =  '129';
         $column_permissions = DB::sqlInsert('permissions', $columnArray_permissions);
         DB::query($column_permissions, DSN, OOZ_SET_SHOW_SQL);
         
        $html = Render::showResponse('<strong>' . $_POST['group_name'] . '</strong> ' . OOZ_TXT_162, Render::url(OOZ_SEC_BASE_URL, OOZ_TXT_160, 'URL'));
        define('OOZ_BODY', $html);
    } else {
        $html = Render::showResponse('<strong>' . $_POST['group_name'] . '</strong> ' . OOZ_TXT_198, Render::url(OOZ_SEC_BASE_URL . '&option=new_group', OOZ_TXT_161, 'URL'));
        define('OOZ_BODY', $html);
    }
    define('OOZ_HEADING', OOZ_TXT_139);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}*/

<?php
function addGroup() {
    // Check for duplicate and error handling
    $columnArray = array('group_name');
    $condition = "WHERE group_name = '" . $_POST['group_name'] . "'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    if (DB::numRows($result) == 0) {
        // Remove unwanted POST variables
        unset($_POST['submit_button'], $_POST['reset'], $_POST['group_id']);
        // Set unique id
        $array['group_id'] = DB::newID(OOZ_SET_TABLE_PREFIX . 'groups', 'group_id');
        // Build insert array
        $columnArray = array_merge($array, $_POST);
        $columnArray['maxTickets'] = MAXTICKETS;
        // Insert form field values into row
        $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'groups', $columnArray);
        DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        
        // Insert permissions
        $columnArray_permissions['group_id'] = $array['group_id'];
        $columnArray_permissions['module_rule_id'] = '129';
        $column_permissions = DB::sqlInsert('permissions', $columnArray_permissions);
        DB::query($column_permissions, DSN, OOZ_SET_SHOW_SQL);
        
        // Insert custom fields for all platforms
        insertCustomFieldsForGroup($array['group_id']);
        
        $html = Render::showResponse('<strong>' . $_POST['group_name'] . '</strong> ' . OOZ_TXT_162, Render::url(OOZ_SEC_BASE_URL, OOZ_TXT_160, 'URL'));
        define('OOZ_BODY', $html);
    } else {
        $html = Render::showResponse('<strong>' . $_POST['group_name'] . '</strong> ' . OOZ_TXT_198, Render::url(OOZ_SEC_BASE_URL . '&option=new_group', OOZ_TXT_161, 'URL'));
        define('OOZ_BODY', $html);
    }
    define('OOZ_HEADING', OOZ_TXT_139);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function insertCustomFieldsForGroup($groupId) {
    // Static data for custom fields platforms
    $customFieldsData = [
        // Platform 1
        ['custom_field_id' => 19, 'platform_id' => 1, 'order' => 10, 'required' => 'required', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 18, 'platform_id' => 1, 'order' => 11, 'required' => 'required', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 22, 'platform_id' => 1, 'order' => 20, 'required' => 'required', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 25, 'platform_id' => 1, 'order' => 30, 'required' => 'required', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 66, 'platform_id' => 1, 'order' => 34, 'required' => '', 'readonly' => 'disabled', 'display' => null, 'active' => 1],
        ['custom_field_id' => 23, 'platform_id' => 1, 'order' => 40, 'required' => '', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 28, 'platform_id' => 1, 'order' => 50, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 20, 'platform_id' => 1, 'order' => 60, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 68, 'platform_id' => 1, 'order' => 65, 'required' => '', 'readonly' => 'disabled', 'display' => null, 'active' => 1],
        ['custom_field_id' => 21, 'platform_id' => 1, 'order' => 70, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 43, 'platform_id' => 1, 'order' => 80, 'required' => '', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 54, 'platform_id' => 1, 'order' => 90, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 26, 'platform_id' => 1, 'order' => 100, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 52, 'platform_id' => 1, 'order' => 120, 'required' => '', 'readonly' => 'disabled', 'display' => '', 'active' => 1],
        ['custom_field_id' => 45, 'platform_id' => 1, 'order' => 130, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 27, 'platform_id' => 1, 'order' => 140, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 44, 'platform_id' => 1, 'order' => 150, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 29, 'platform_id' => 1, 'order' => 160, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 32, 'platform_id' => 1, 'order' => 170, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 31, 'platform_id' => 1, 'order' => 180, 'required' => 'required', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 33, 'platform_id' => 1, 'order' => 190, 'required' => '', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 34, 'platform_id' => 1, 'order' => 200, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 84, 'platform_id' => 1, 'order' => 205, 'required' => '', 'readonly' => 'disabled', 'display' => '', 'active' => 1],
        ['custom_field_id' => 36, 'platform_id' => 1, 'order' => 210, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 38, 'platform_id' => 1, 'order' => 220, 'required' => 'required', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 37, 'platform_id' => 1, 'order' => 230, 'required' => 'required', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 47, 'platform_id' => 1, 'order' => 240, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 62, 'platform_id' => 1, 'order' => 250, 'required' => '', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 50, 'platform_id' => 1, 'order' => 260, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 39, 'platform_id' => 1, 'order' => 270, 'required' => 'required', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 40, 'platform_id' => 1, 'order' => 280, 'required' => 'required', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 2, 'platform_id' => 1, 'order' => 290, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 56, 'platform_id' => 1, 'order' => 300, 'required' => '', 'readonly' => 'readonly', 'display' => 'none', 'active' => 1],
        ['custom_field_id' => 80, 'platform_id' => 1, 'order' => 310, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 3, 'platform_id' => 1, 'order' => 310, 'required' => 'required', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 42, 'platform_id' => 1, 'order' => 320, 'required' => 'required', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 41, 'platform_id' => 1, 'order' => 330, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 10, 'platform_id' => 1, 'order' => 340, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 85, 'platform_id' => 1, 'order' => 350, 'required' => null, 'readonly' => null, 'display' => null, 'active' => 1],
        ['custom_field_id' => 13, 'platform_id' => 1, 'order' => 350, 'required' => 'required', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 81, 'platform_id' => 1, 'order' => 353, 'required' => null, 'readonly' => null, 'display' => null, 'active' => 1],
        ['custom_field_id' => 82, 'platform_id' => 1, 'order' => 356, 'required' => null, 'readonly' => null, 'display' => null, 'active' => 1],
        ['custom_field_id' => 83, 'platform_id' => 1, 'order' => 358, 'required' => null, 'readonly' => null, 'display' => null, 'active' => 1],
        ['custom_field_id' => 30, 'platform_id' => 1, 'order' => 360, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 48, 'platform_id' => 1, 'order' => 370, 'required' => '', 'readonly' => '', 'display' => 'none', 'active' => 1],
        ['custom_field_id' => 63, 'platform_id' => 1, 'order' => 380, 'required' => '', 'readonly' => 'readonly', 'display' => 'none', 'active' => 1],
        ['custom_field_id' => 8, 'platform_id' => 1, 'order' => 390, 'required' => '', 'readonly' => '', 'display' => 'none', 'active' => 1],
        ['custom_field_id' => 5, 'platform_id' => 1, 'order' => 400, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 14, 'platform_id' => 1, 'order' => 410, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 4, 'platform_id' => 1, 'order' => 420, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 35, 'platform_id' => 1, 'order' => 430, 'required' => '', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 64, 'platform_id' => 1, 'order' => 440, 'required' => '', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 67, 'platform_id' => 1, 'order' => 450, 'required' => '', 'readonly' => 'readonly', 'display' => null, 'active' => 1],
        ['custom_field_id' => 69, 'platform_id' => 1, 'order' => 500, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 70, 'platform_id' => 1, 'order' => 510, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 71, 'platform_id' => 1, 'order' => 520, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 72, 'platform_id' => 1, 'order' => 530, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 73, 'platform_id' => 1, 'order' => 540, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 74, 'platform_id' => 1, 'order' => 550, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 75, 'platform_id' => 1, 'order' => 560, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 76, 'platform_id' => 1, 'order' => 570, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 78, 'platform_id' => 1, 'order' => 575, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 79, 'platform_id' => 1, 'order' => 578, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 77, 'platform_id' => 1, 'order' => 580, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        
        // Platform 2
        ['custom_field_id' => 19, 'platform_id' => 2, 'order' => 10, 'required' => 'required', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 18, 'platform_id' => 2, 'order' => 11, 'required' => 'required', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 22, 'platform_id' => 2, 'order' => 20, 'required' => 'required', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 9, 'platform_id' => 2, 'order' => 30, 'required' => 'required', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 66, 'platform_id' => 2, 'order' => 34, 'required' => '', 'readonly' => 'disabled', 'display' => null, 'active' => 1],
        ['custom_field_id' => 25, 'platform_id' => 2, 'order' => 40, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 23, 'platform_id' => 2, 'order' => 50, 'required' => '', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 28, 'platform_id' => 2, 'order' => 60, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 68, 'platform_id' => 2, 'order' => 65, 'required' => '', 'readonly' => 'disabled', 'display' => null, 'active' => 1],
        ['custom_field_id' => 20, 'platform_id' => 2, 'order' => 70, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 21, 'platform_id' => 2, 'order' => 80, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 54, 'platform_id' => 2, 'order' => 90, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 26, 'platform_id' => 2, 'order' => 100, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 52, 'platform_id' => 2, 'order' => 110, 'required' => '', 'readonly' => 'disabled', 'display' => '', 'active' => 1],
        ['custom_field_id' => 45, 'platform_id' => 2, 'order' => 120, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 27, 'platform_id' => 2, 'order' => 130, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 29, 'platform_id' => 2, 'order' => 140, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 32, 'platform_id' => 2, 'order' => 150, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 31, 'platform_id' => 2, 'order' => 160, 'required' => '', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 33, 'platform_id' => 2, 'order' => 170, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 34, 'platform_id' => 2, 'order' => 180, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 84, 'platform_id' => 2, 'order' => 185, 'required' => '', 'readonly' => 'disabled', 'display' => '', 'active' => 1],
        ['custom_field_id' => 36, 'platform_id' => 2, 'order' => 190, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 38, 'platform_id' => 2, 'order' => 200, 'required' => 'required', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 37, 'platform_id' => 2, 'order' => 210, 'required' => 'required', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 47, 'platform_id' => 2, 'order' => 220, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 50, 'platform_id' => 2, 'order' => 230, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 39, 'platform_id' => 2, 'order' => 240, 'required' => 'required', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 40, 'platform_id' => 2, 'order' => 250, 'required' => 'required', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 2, 'platform_id' => 2, 'order' => 260, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 80, 'platform_id' => 2, 'order' => 270, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 3, 'platform_id' => 2, 'order' => 270, 'required' => 'required', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 42, 'platform_id' => 2, 'order' => 280, 'required' => 'required', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 41, 'platform_id' => 2, 'order' => 290, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 10, 'platform_id' => 2, 'order' => 300, 'required' => '', 'readonly' => 'disable', 'display' => '', 'active' => 1],
        ['custom_field_id' => 85, 'platform_id' => 2, 'order' => 310, 'required' => null, 'readonly' => null, 'display' => null, 'active' => 1],
        ['custom_field_id' => 13, 'platform_id' => 2, 'order' => 310, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 30, 'platform_id' => 2, 'order' => 320, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 48, 'platform_id' => 2, 'order' => 330, 'required' => '', 'readonly' => '', 'display' => 'none', 'active' => 1],
        ['custom_field_id' => 63, 'platform_id' => 2, 'order' => 340, 'required' => '', 'readonly' => 'readonly', 'display' => 'none', 'active' => 1],
        ['custom_field_id' => 8, 'platform_id' => 2, 'order' => 350, 'required' => '', 'readonly' => '', 'display' => 'none', 'active' => 1],
        ['custom_field_id' => 5, 'platform_id' => 2, 'order' => 360, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 14, 'platform_id' => 2, 'order' => 370, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 4, 'platform_id' => 2, 'order' => 380, 'required' => '', 'readonly' => '', 'display' => 'none', 'active' => 1],
        ['custom_field_id' => 35, 'platform_id' => 2, 'order' => 390, 'required' => '', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 64, 'platform_id' => 2, 'order' => 440, 'required' => '', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 67, 'platform_id' => 2, 'order' => 450, 'required' => '', 'readonly' => 'readonly', 'display' => null, 'active' => 1],
        ['custom_field_id' => 69, 'platform_id' => 2, 'order' => 500, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 70, 'platform_id' => 2, 'order' => 510, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 71, 'platform_id' => 2, 'order' => 520, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 72, 'platform_id' => 2, 'order' => 530, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 73, 'platform_id' => 2, 'order' => 540, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 74, 'platform_id' => 2, 'order' => 550, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 75, 'platform_id' => 2, 'order' => 560, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 76, 'platform_id' => 2, 'order' => 570, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 78, 'platform_id' => 2, 'order' => 575, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 79, 'platform_id' => 2, 'order' => 578, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 77, 'platform_id' => 2, 'order' => 580, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        
        // Platform 3
        ['custom_field_id' => 19, 'platform_id' => 3, 'order' => 10, 'required' => 'required', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 18, 'platform_id' => 3, 'order' => 11, 'required' => 'required', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 22, 'platform_id' => 3, 'order' => 20, 'required' => 'required', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 25, 'platform_id' => 3, 'order' => 30, 'required' => 'required', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 66, 'platform_id' => 3, 'order' => 34, 'required' => '', 'readonly' => 'disabled', 'display' => null, 'active' => 1],
        ['custom_field_id' => 23, 'platform_id' => 3, 'order' => 40, 'required' => '', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 28, 'platform_id' => 3, 'order' => 50, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 20, 'platform_id' => 3, 'order' => 60, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 68, 'platform_id' => 3, 'order' => 65, 'required' => '', 'readonly' => 'disabled', 'display' => null, 'active' => 1],
        ['custom_field_id' => 21, 'platform_id' => 3, 'order' => 70, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 54, 'platform_id' => 3, 'order' => 80, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 26, 'platform_id' => 3, 'order' => 90, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 52, 'platform_id' => 3, 'order' => 100, 'required' => '', 'readonly' => 'disabled', 'display' => '', 'active' => 1],
        ['custom_field_id' => 45, 'platform_id' => 3, 'order' => 110, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 27, 'platform_id' => 3, 'order' => 120, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 29, 'platform_id' => 3, 'order' => 130, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 32, 'platform_id' => 3, 'order' => 140, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 31, 'platform_id' => 3, 'order' => 150, 'required' => 'required', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 33, 'platform_id' => 3, 'order' => 160, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 34, 'platform_id' => 3, 'order' => 170, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 84, 'platform_id' => 3, 'order' => 175, 'required' => '', 'readonly' => 'disabled', 'display' => '', 'active' => 1],
        ['custom_field_id' => 36, 'platform_id' => 3, 'order' => 180, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 38, 'platform_id' => 3, 'order' => 190, 'required' => 'required', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 37, 'platform_id' => 3, 'order' => 200, 'required' => 'required', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 47, 'platform_id' => 3, 'order' => 210, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 50, 'platform_id' => 3, 'order' => 220, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 39, 'platform_id' => 3, 'order' => 230, 'required' => 'required', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 40, 'platform_id' => 3, 'order' => 240, 'required' => 'required', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 2, 'platform_id' => 3, 'order' => 250, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 80, 'platform_id' => 3, 'order' => 260, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 3, 'platform_id' => 3, 'order' => 260, 'required' => 'required', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 42, 'platform_id' => 3, 'order' => 270, 'required' => 'required', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 41, 'platform_id' => 3, 'order' => 280, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 10, 'platform_id' => 3, 'order' => 290, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 85, 'platform_id' => 3, 'order' => 300, 'required' => null, 'readonly' => null, 'display' => null, 'active' => 1],
        ['custom_field_id' => 13, 'platform_id' => 3, 'order' => 300, 'required' => 'required', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 30, 'platform_id' => 3, 'order' => 310, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 8, 'platform_id' => 3, 'order' => 320, 'required' => '', 'readonly' => '', 'display' => 'none', 'active' => 1],
        ['custom_field_id' => 5, 'platform_id' => 3, 'order' => 330, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 14, 'platform_id' => 3, 'order' => 340, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 4, 'platform_id' => 3, 'order' => 350, 'required' => '', 'readonly' => '', 'display' => 'none', 'active' => 1],
        ['custom_field_id' => 35, 'platform_id' => 3, 'order' => 390, 'required' => '', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 64, 'platform_id' => 3, 'order' => 440, 'required' => '', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 67, 'platform_id' => 3, 'order' => 450, 'required' => '', 'readonly' => 'readonly', 'display' => null, 'active' => 1],
        ['custom_field_id' => 69, 'platform_id' => 3, 'order' => 500, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 70, 'platform_id' => 3, 'order' => 510, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 71, 'platform_id' => 3, 'order' => 520, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 72, 'platform_id' => 3, 'order' => 530, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 73, 'platform_id' => 3, 'order' => 540, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 74, 'platform_id' => 3, 'order' => 550, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 75, 'platform_id' => 3, 'order' => 560, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 76, 'platform_id' => 3, 'order' => 570, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 78, 'platform_id' => 3, 'order' => 575, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 79, 'platform_id' => 3, 'order' => 578, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 77, 'platform_id' => 3, 'order' => 580, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        
        // Platform 4
        ['custom_field_id' => 19, 'platform_id' => 4, 'order' => 10, 'required' => 'required', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 18, 'platform_id' => 4, 'order' => 11, 'required' => 'required', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 22, 'platform_id' => 4, 'order' => 20, 'required' => 'required', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 25, 'platform_id' => 4, 'order' => 30, 'required' => 'required', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 66, 'platform_id' => 4, 'order' => 34, 'required' => '', 'readonly' => 'disabled', 'display' => null, 'active' => 1],
        ['custom_field_id' => 23, 'platform_id' => 4, 'order' => 40, 'required' => '', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 28, 'platform_id' => 4, 'order' => 50, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 20, 'platform_id' => 4, 'order' => 60, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 68, 'platform_id' => 4, 'order' => 65, 'required' => '', 'readonly' => 'disabled', 'display' => null, 'active' => 1],
        ['custom_field_id' => 21, 'platform_id' => 4, 'order' => 70, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 54, 'platform_id' => 4, 'order' => 80, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 26, 'platform_id' => 4, 'order' => 90, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 52, 'platform_id' => 4, 'order' => 100, 'required' => '', 'readonly' => 'disabled', 'display' => '', 'active' => 1],
        ['custom_field_id' => 45, 'platform_id' => 4, 'order' => 110, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 27, 'platform_id' => 4, 'order' => 120, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 29, 'platform_id' => 4, 'order' => 130, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 32, 'platform_id' => 4, 'order' => 140, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 31, 'platform_id' => 4, 'order' => 150, 'required' => 'required', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 33, 'platform_id' => 4, 'order' => 160, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 34, 'platform_id' => 4, 'order' => 170, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 84, 'platform_id' => 4, 'order' => 175, 'required' => '', 'readonly' => 'disabled', 'display' => '', 'active' => 1],
        ['custom_field_id' => 36, 'platform_id' => 4, 'order' => 180, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 38, 'platform_id' => 4, 'order' => 190, 'required' => 'required', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 37, 'platform_id' => 4, 'order' => 200, 'required' => 'required', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 47, 'platform_id' => 4, 'order' => 210, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 50, 'platform_id' => 4, 'order' => 220, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 39, 'platform_id' => 4, 'order' => 230, 'required' => 'required', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 40, 'platform_id' => 4, 'order' => 240, 'required' => 'required', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 2, 'platform_id' => 4, 'order' => 250, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 80, 'platform_id' => 4, 'order' => 260, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 3, 'platform_id' => 4, 'order' => 260, 'required' => 'required', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 42, 'platform_id' => 4, 'order' => 270, 'required' => 'required', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 41, 'platform_id' => 4, 'order' => 280, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 10, 'platform_id' => 4, 'order' => 290, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 85, 'platform_id' => 4, 'order' => 300, 'required' => null, 'readonly' => null, 'display' => null, 'active' => 1],
        ['custom_field_id' => 13, 'platform_id' => 4, 'order' => 300, 'required' => 'required', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 48, 'platform_id' => 4, 'order' => 311, 'required' => '', 'readonly' => '', 'display' => 'none', 'active' => 1],
        ['custom_field_id' => 63, 'platform_id' => 4, 'order' => 312, 'required' => '', 'readonly' => 'readonly', 'display' => 'none', 'active' => 1],
        ['custom_field_id' => 30, 'platform_id' => 4, 'order' => 310, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 8, 'platform_id' => 4, 'order' => 320, 'required' => '', 'readonly' => '', 'display' => 'none', 'active' => 1],
        ['custom_field_id' => 5, 'platform_id' => 4, 'order' => 330, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 14, 'platform_id' => 4, 'order' => 340, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 4, 'platform_id' => 4, 'order' => 350, 'required' => '', 'readonly' => '', 'display' => 'none', 'active' => 1],
        ['custom_field_id' => 35, 'platform_id' => 4, 'order' => 390, 'required' => '', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 64, 'platform_id' => 4, 'order' => 440, 'required' => '', 'readonly' => 'readonly', 'display' => '', 'active' => 1],
        ['custom_field_id' => 67, 'platform_id' => 4, 'order' => 450, 'required' => '', 'readonly' => 'readonly', 'display' => null, 'active' => 1],
        ['custom_field_id' => 69, 'platform_id' => 4, 'order' => 500, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 70, 'platform_id' => 4, 'order' => 510, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 71, 'platform_id' => 4, 'order' => 520, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 72, 'platform_id' => 4, 'order' => 530, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 73, 'platform_id' => 4, 'order' => 540, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 74, 'platform_id' => 4, 'order' => 550, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 75, 'platform_id' => 4, 'order' => 560, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 76, 'platform_id' => 4, 'order' => 570, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 78, 'platform_id' => 4, 'order' => 575, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 79, 'platform_id' => 4, 'order' => 578, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
        ['custom_field_id' => 77, 'platform_id' => 4, 'order' => 580, 'required' => '', 'readonly' => '', 'display' => '', 'active' => 1],
       
    ];
    
    // Insert each custom field record with the group_id
    foreach ($customFieldsData as $row) {
        $row['group_id'] = $groupId;  // Add the group_id to each row
        $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'custom_fields_platforms', $row);
        DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    }
} => 1],
        ['custom_field_id' => 22, 'platform_id' => 3, 'order' => 20, 'required' => 'required', 'readonly' => '', 'display' => '', 'active']

/**
 * Updates group information.
 *
 * @param mixed $groupID Groups ID
 */
function updateGroup($groupID) {
    // Remove unwanted POST variables
    unset($_POST['submit_button'], $_POST['reset']);
    // Build insert array
    $columnArray = $_POST;
    (isset($_POST['sendSMS'])) ? $columnArray['sendSMS'] = 'yes' : $columnArray['sendSMS'] = 'no';
    // Set condition
    $condition = "WHERE group_id = '$groupID'";
    // Updates form field values into row
    $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'groups', $columnArray, $condition);
    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $html = Render::showResponse('<strong>' . $_POST['group_name'] . '</strong> ' . OOZ_TXT_164, Render::url(OOZ_SEC_BASE_URL, OOZ_TXT_160, 'URL'));
    define('OOZ_BODY', $html);
    define('OOZ_HEADING', OOZ_TXT_139);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

/**
 * Updates group membership for user.
 *
 * @param mixed $userID User ID
 */
function updateGroupMembership($userID) {

   
    // Remove unwanted POST variables
    unset($_POST['submit_button'], $_POST['reset']);
    // Create a delimited string from selected groups
    $groups = '}-{';
    foreach ($_POST as $fieldValue) {
        $groups .= $fieldValue . '}-{';
    }
    $columnArray['groups'] = $groups;
    $columnArray['user_id'] = $userID;
    // Set condition
    $condition = "WHERE user_id = '$userID'";
    $sql = DB::sqlDelete(OOZ_SET_TABLE_PREFIX . 'group_members', $condition);
    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    // Updates form field values into row
    $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'group_members', $columnArray);
    
    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $html = Render::showResponse(OOZ_TXT_241, Render::url(OOZ_SEC_BASE_URL, OOZ_TXT_160, 'URL'));
    define('OOZ_BODY', $html);
    define('OOZ_HEADING', OOZ_TXT_139);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

/**
 * showUserGroupResults()
 *
 * Returns search results from a user or group search.  Controller logic: user_group_search
 */
function showUserGroupResults() {
    // Build sql based on group or user type
    if ($_POST['type'] == 'group_name') {
        $table = 'groups';
        $tableRows = Render::tableData('', '', '', 'tdcHeading', '', array(OOZ_TXT_150, OOZ_TXT_153, OOZ_TXT_198), 'row');
    } else {
        $table = 'users';
        $tableRows = Render::tableData('', '', '', 'tdcHeading', '', array(OOZ_TXT_149, OOZ_TXT_151, OOZ_TXT_198), 'row');
    }
    $columnArray = array('*');
    if ($_POST['operator'] == '=') {
        $condition = "WHERE " . $_POST['type'] . " = '" . $_POST['criteria'] . "'";
    } else {
        $condition = "WHERE " . $_POST['type'] . " LIKE '%" . $_POST['criteria'] . "%'";
    }
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . $table, $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    if (DB::numRows($result) == 0) {
        $tableRows .= Render::tableData('3', '', '', '', 'tdc1', array(OOZ_TXT_115), 'row');
    } else {
        $i = 0;
        while ($row = DB::fetchArray($result)) {
            $class = Render::setOddEvenClass($i, 'trc1', 'trc2');
            // Render table data differently for user and group search results
            if ($table == 'users') {
                $cellData[] = '<a href ="new/index.php/users/edit_user/' . $row['user_id'] . '" class="URL">' . $row['user_name'] . '</a>';
                $cellData[] = $row['first_name'] . ' ' . $row['last_name'];
                $actions = Render::url(OOZ_SEC_BASE_URL . '&option=modify_group_membership&user_id=' . $row['user_id'], OOZ_TXT_238, 'URL');
               // $actions .= Render::url(OOZ_SEC_BASE_URL . '&option=delete_user&user_id=' . $row['user_id'], OOZ_TXT_47, 'URL', '', 'onClick="javascript:return confirm(\'' . OOZ_TXT_400 . '\')"');
                $cellData[] = $actions;
                $tableRows .= Render::tableData('', '', '', $class, 'tdc1', $cellData, 'row');
                unset($cellData);
            } else {
                $cellData[] = '<a href ="' . OOZ_SEC_BASE_URL . '&option=modify_group&group_id=' . $row['group_id'] . '" class="URL">' . $row['group_name'] . '</a>';
                $cellData[] = $row['description'];
                $cellData[] = '<a href ="' . OOZ_SEC_BASE_URL . '&option=delete_group&group_id=' . $row['group_id'] . '" class="URL" onClick="javascript:return confirm(\'' . OOZ_TXT_400 . '\')">' . OOZ_TXT_47 . '</a>';
                $tableRows .= Render::tableData('', '', '', '', 'tdc1', $cellData, 'row');
                unset($cellData);
            }
            $i++;
        }
    }
    $html = Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
    define('OOZ_HEADING', OOZ_TXT_113);
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

/**
 * deleteGroup()
 *
 * Deletes the selected group.  Controller logic: delete_group, delete_group_checked
 *
 * @param mixed $groupID Groups ID
 * @param boolean $checked If true the user is deleted
 */
function deleteGroup($groupID = '') {
    $sql = "DELETE FROM " . OOZ_SET_TABLE_PREFIX . "groups WHERE group_id='" . $groupID . "'";
    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    showSearchOptions();
}

/**
 * deleteUser()
 *
 * Deletes the selected user. Controller logic: delete_user, delete_user_checked
 *
 * @param mixed $userID Users ID
 * @param boolean $checked If true the user is deleted
 */
function deleteUser($userID = '') {

    $sql = "DELETE FROM " . OOZ_SET_TABLE_PREFIX . "users WHERE user_id='" . $userID . "'";
    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $sql = "DELETE FROM " . OOZ_SET_TABLE_PREFIX . "group_members WHERE user_id='" . $userID . "'";
    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    showSearchOptions();
}

/**
 * Gets a the full list of security groups and sets the membship options for the user
 *
 * @param integer $userID Users ID
 */
function showGroupMembership($userID = '') {
    
    $html = Render::startForm('' . OOZ_SEC_BASE_URL . '&option=update_group_membership&user_id=' . $userID);
  
    $tableRows = Render::tableData('', '', '', 'tdcHeading', '', array(OOZ_TXT_150, OOZ_TXT_153, OOZ_TXT_240), 'row');

    $columnArray = array('user_name');
    $condition = "WHERE user_id = '" . $userID . "'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    $userName = $row['user_name'];
    // Build membership array
    $columnArray = array('groups');
    $condition = "WHERE user_id = '" . $userID . "'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'group_members', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    $groupArray = explode('}-{', $row['groups']);
    
    // Build group information
    $columnArray = array('group_id', 'group_name', 'description');
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups', $columnArray," where active='1' ");
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    if (DB::numRows($result) > 0) {
        $buttonArray[] = Render::formButton('submit', 'submit_button', OOZ_TXT_74, 'formButton');
        $buttonArray[] = Render::formButton('reset', 'reset', OOZ_TXT_75, 'formButton');
        $i = 0;
        while ($row = DB::fetchArray($result)) {
            $class = Render::setOddEvenClass($i, 'trc1', 'trc2');
            $groupFields[] = $row['group_name'];
            $groupFields[] = $row['description'];
            // Set checkbox to ticked if the custom field is a assigned to the item type
            // Note as array_search return the key we have set the key to the custom_field_id
            if (in_array($row['group_id'], $groupArray)) {
                $groupFields[] = Render::checkBox($row['group_id'], $row['group_id'], $row['group_id'], 'formField');
            } else {
                $groupFields[] = Render::checkBox($row['group_id'], $row['group_id'], '', 'formField');
            }
            $tableRows .= Render::tableData('', '', '', $class, '', $groupFields, 'row');
            unset($groupFields);
            $i++;
        }
    } else {
        // Just return a message if no group memberships exist
        $tableRows = OOZ_TXT_342;
    }
    $endForm = Render::endFormButtons($buttonArray);
    $tableRows .= Render::tableData('', '', '', '', 'tdc1', array($endForm), 'row');
    $html .= Render::table('95%', '0', '5', '0', 'tableIndent', $tableRows);
    define('OOZ_HEADING', OOZ_TXT_239 . ': ' . $userName);
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

/**
 * Logic to render the appropriate template or call wrapper functions
 * Option is captured from the value selected via a hyperlink
 */
switch (@$_GET['option']) {
    case 'manage_users_groups' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        showSearchOptions();
        break;
    case 'user_group_search' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        showUserGroupResults();
        break;
    case 'new_user' :
       header('Location: ' . $_SERVER['HTTP_REFERER']);
     //   Render::secureEnd($_SESSION['access_role_id'], 1);
        // Removes leading OOZ_VBL_ from any session variables (used for form value persistence)

      //  showUser('', Render::oozVariables($_SESSION, 'remove'));
        // Unset session variables starting with OOZ_VBL_
      //  $_SESSION = Render::oozVariables($_SESSION, 'unset');
        break;
    case 'admin_modify_user' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        showUser($_GET['user_id'], '', true);
        break;
    case 'modify_user' :
        Render::secureEnd($_SESSION['access_role_id'], 5);
        showUser($_SESSION['access_user_id'], '', false);
        break;
    case 'new_group' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        // Removes leading OOZ_VBL_ from any session variables (used for form value persistence)
        showGroup('', Render::oozVariables($_SESSION, 'remove'));
        // Unset session variables starting with OOZ_VBL_
        $_SESSION = Render::oozVariables($_SESSION, 'unset');
        break;
    case 'add_user' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        addUser();
        break;
    case 'update_user' :
        Render::secureEnd($_SESSION['access_role_id'], 5);
        updateUser($_POST['user_id']);
        break;
    case 'delete_user' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        deleteUser($_GET['user_id']);
        break;
    case 'add_group' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        addGroup();
        break;
    case 'modify_group' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        // Removes leading OOZ_VBL_ from any session variables (used for form value persistence)
        showGroup($_GET['group_id'], Render::oozVariables($_SESSION, 'remove'));
        // Unset session variables starting with OOZ_VBL_
        $_SESSION = Render::oozVariables($_SESSION, 'unset');
        break;
    case 'modify_group_membership' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        showGroupMembership($_GET['user_id']);
        break;
    case 'update_group_membership' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        updateGroupMembership($_GET['user_id']);
        break;
    case 'update_group' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        updateGroup($_POST['group_id']);
        break;
    case 'delete_group' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        deleteGroup($_GET['group_id']);
        break;
    default :
        if ($_SESSION['access_role_id'] <= 1) {
            showSecurityOptions();
        } else {
            showUser($_SESSION['access_user_id'], '', false);
        }
        break;
}
?>