<?php 
/**
 *
 * License Pending: All distribution and use is forbidden until the final license
 * has been applied.
 *
 * Contact info@oneorzero.com for more information
 */
/**
 * Required Libraries
 */
require_once OOZ_SET_FRAMEWORK_PATH . '/abstract/ooz_' . OOZ_SET_DB_TYPE . '_wrap.class.php';
require_once OOZ_SET_FRAMEWORK_PATH . '/lib/ooz_render.class.php';
require_once OOZ_SET_FRAMEWORK_PATH . '/lib/ooz_error_handler.class.php';

/**
 * Controller specific constants
 */
define('OOZ_TAS_BASE_URL', 'index.php?controller=' . $_GET['controller'] . '&subcontroller=administration_item_settings');
/**
 * Shows secured item settings options
 */
function showItemSettingsOptions ()
{
    // Security Options
    $securityOption = Render::url(OOZ_TAS_BASE_URL . '&option=new_custom_field', OOZ_TXT_88, 'URL');
    $tableRows = Render::secureReturn(Render::tableData('', '', '', '', 'tdc1', array($securityOption), 'row'), $_SESSION['access_role_id'], 2);
    $securityOption = Render::url(OOZ_TAS_BASE_URL . '&option=new_item_type', OOZ_TXT_85, 'URL');
    $tableRows .= Render::secureReturn(Render::tableData('', '', '', '', 'tdc1', array($securityOption), 'row'), $_SESSION['access_role_id'], 2);
    $securityOption = Render::url(OOZ_TAS_BASE_URL . '&option=manage_fields_types', OOZ_TXT_52, 'URL');
    $tableRows .= Render::secureReturn(Render::tableData('', '', '', '', 'tdc1', array($securityOption), 'row'), $_SESSION['access_role_id'], 2);
    $html = Render::table('100%', '0', '5', '0', 'tcNavigationBorder', $tableRows);
    // Show page
    define('OOZ_HEADING', OOZ_TXT_49);
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
/**
 * Shows add and edit custom field pages.  Controller logic: new_custom_field, edit_custom_field
 *
 * @param string $customFieldID Custom Fields ID
 * @param array $values Field values passes in via $_SESSION array for retaining form field values if error occurred during entry
 */
function showCustomField($customFieldID = '', $values = '')
{
    if ($customFieldID == '') {
        $html = Render::startForm(OOZ_TAS_BASE_URL . '&option=add_custom_field');
        $fieldValues = $values;
    } else {
        // Get group values from database
        $columnArray = array ('custom_field_name', 'sub_menu', 'field_type', 'default_value', 'enabled','data','validation_type','required');
        $condition = "WHERE custom_field_id = '$customFieldID'";
        $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_fields', $columnArray, $condition);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        $fieldValues = DB::fetchArray($result);
        $html = Render::startForm(OOZ_TAS_BASE_URL . '&option=update_custom_field');
    }
    $tableRows = Render::tableData('2', '', array('center'), '', 'section-title', array('<div><span>'.OOZ_TXT_208.'</div></span>'), 'row');
    $customField[OOZ_TXT_86] = Render::textBox('custom_field_name', @$fieldValues['custom_field_name'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    $customField[OOZ_TXT_210] = Render::textBox('default_value', @$fieldValues['default_value'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    $fieldTypes = array('textBox', 'password', 'textArea', 'menu', 'subMenu', 'hidden','subMenuChild','URL','dynamicURL','workerField', 'workerFieldMenu','button','checkbox');
    $fieldNames = array(OOZ_TXT_211, OOZ_TXT_214, OOZ_TXT_212, OOZ_TXT_213, OOZ_TXT_280, OOZ_TXT_216,OOZ_TXT_413,OOZ_TXT_478,OOZ_TXT_479,OOZ_TXT_490,OOZ_TXT_501,OOZ_TXT_615, OOZ_TXT_215);
    $customField[OOZ_TXT_65] = Render::menu('field_type', $fieldTypes, $fieldNames, @$fieldValues['field_type'], 'formField');
    $customField[OOZ_TXT_477] = Render::textBox('data', @$fieldValues['data'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    // Javascript field validation setup
    $customField[OOZ_TXT_505] = Render::multiRadio('required',array('Yes','No'),array(OOZ_TXT_93,OOZ_TXT_94),@$fieldValues['required'], 'No', 'formField');
    $validationTypes = array(NULL,'numeric', 'string', 'alphanumeric', 'date', 'time', 'datetime', 'ip','email');
    $validationNames = array(OOZ_TXT_525,OOZ_TXT_507, OOZ_TXT_508, OOZ_TXT_509, OOZ_TXT_510, OOZ_TXT_511, OOZ_TXT_512, OOZ_TXT_513,OOZ_TXT_514);
    $customField[OOZ_TXT_506] = Render::menu('validation_type', $validationTypes, $validationNames, @$fieldValues['validation_type'], 'formField');
    // Setup list of custom fields that can be sub menus
    $columnArray = array ('custom_field_name', 'custom_field_id');
    $condition = "WHERE enabled = 'Yes' AND (field_type = 'subMenuChild') AND custom_field_id <> '$customFieldID'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_fields', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    // Set default value
    $valueArray[] = '0';
    $nameArray[] = OOZ_TXT_283;
    while ($row = DB::fetchArray($result)) {
        $valueArray[] = $row['custom_field_id'];
        $nameArray[] = $row['custom_field_name'];
    }
    $customField[OOZ_TXT_281] = Render::menu('sub_menu', $valueArray, $nameArray, @$fieldValues['sub_menu'], 'formField') . ' * ' . OOZ_TXT_282;
    $customField[OOZ_TXT_90] = Render::multiRadio('enabled', array('Yes','No'), array(OOZ_TXT_93,OOZ_TXT_94),@$fieldValues['enabled'], 'No', 'formField');
    foreach ($customField as $name => $field) {
        $cellData = array ('<strong>' . $name . '</strong>', $field);
        $tableRows .= Render::tableData('', array('30%', '70%'), '', '' , 'tdc1', $cellData, 'row');
    }
    $html .= Render::hiddenField('custom_field_id', $customFieldID);
    //Javascript field validation
    $jsFieldNameArray = "['custom_field_name']";
    $jsTestTypeArray = "['']";
    $jsErrorMsgArray = "['']";
    $jsRequiredMsgArray = "['". OOZ_TXT_217."']";
    $jsRequiredArray = "[true]";
    $javascript = "onClick=\"javascript:return subMenuCheck('" . OOZ_TXT_541 . "','".OOZ_TXT_468."',".$jsTestTypeArray.",".$jsFieldNameArray.",".$jsErrorMsgArray.",".$jsRequiredMsgArray.",".$jsRequiredArray.");\"";
    $buttonArray[] = Render::formButton('submit','submit_button',OOZ_TXT_74,'formButton',$javascript);
    $buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
    $endForm = Render::endFormButtons($buttonArray);
    $tableRows .= Render::tableData('2', '', '', '' , 'tdc1', array($endForm), 'row');
    $html .= Render::table('100%', '0', '0', '0', 'tableIndent', $tableRows);
    if ($customFieldID != '') {
        define('OOZ_HEADING', OOZ_TXT_285);
    } else {
        define('OOZ_HEADING', OOZ_TXT_62);
    }
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
/**
 * Modify menu and sub menu values
 *
 * @param string $customFieldID Custom Field ID
 */
function modifyMenuValues($customFieldID)
{
    $html = Render::startForm(OOZ_TAS_BASE_URL . '&option=add_update_menu_value', 'POST', 'modifyMenuValues');
    $tableRows = Render::tableData('', array('50%', '50%'), '', 'tdcHeading', '', array(OOZ_TXT_288, OOZ_TXT_72), 'row');
    // Get custom field information
    /*
    // here we will call web service and fill custome field with exchange id
    // Pull in the NuSOAP code
    require_once('nusoap.php');

    // Create the client instance
    $wsdl="http://matrix-int2/webservice/matrixInterface.php?wsdl";
    $client = new soapclient($wsdl);
    //$client= $WSDL->getProxy();
        //	$result[] = $client->getAllExchanges();




    if($customFieldID=='31'){

                $results = $client->getAllExchanges();
                //echo "<bre>";
                //var_dump ($result);
                //die();
                foreach($results as $result){

                      echo $result->cityCode."-".$result->exchangeName."<br />";
                  }
            }
          */
//end
    $columnArray = array ('*');
    $condition = "WHERE custom_field_id = '$customFieldID'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    while ($menuRow = DB::fetchArray($result)) {
        // Build menu and sub menu item array
        $cellData[] = Render::textBox($menuRow['menu_value_id'],$menuRow['menu_value'],OOZ_SET_FORM_FIELD_WIDTH,'formField').Render::hiddenField('menu_value_old_id_'.$menuRow['menu_value_id'],$menuRow['menu_value']);
        $cellData[] = Render::url(OOZ_TAS_BASE_URL . '&option=delete_menu_value&menu_value_id=' . $menuRow['menu_value_id'] . '&custom_field_id=' . $customFieldID  , OOZ_TXT_47, 'URL','','onClick="javascript:return confirm(\''.OOZ_TXT_400.'\')"');
        $tableRows .= Render::tableData('', '', '', '' , 'tdc1', $cellData, 'row');
        unset($cellData);
    }
    $html .= Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
    //$html .= '<br>';
    $tableRows = Render::tableData('2', '', 'left', '', 'section-title', array('<div><span>'.OOZ_TXT_292.'</div></span>'), 'row');
    $cellData = array('<strong>' . OOZ_TXT_293 . '</strong>: '. Render::textBox('menu_value', '', OOZ_SET_FORM_FIELD_WIDTH, 'formField'));
    $tableRows .= Render::tableData('', array('100%'), array('left'), '' , 'tdc1', $cellData, 'row');
    $html .= Render::hiddenField('custom_field_id', $customFieldID);
    $buttonArray[] = Render::formButton('submit','add_new',OOZ_TXT_545,'formButton');
    $buttonArray[] = Render::formButton('submit','update_existing',OOZ_TXT_542,'formButton');
    $buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
    $endForm = Render::endFormButtons($buttonArray,'1');
    $tableRows .= Render::tableData('2', '', '', '' , 'tdc1', array($endForm), 'row');
    $html .= Render::table('100%', '0', '0', '0', 'tableIndent', $tableRows);
    define('OOZ_HEADING', OOZ_TXT_287);
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
/**
 * Sets sub menu value filter
 *
 * @param string $customFieldID Custom Field ID
 */
function modifyMenuValueFilters($customFieldID)
{
    $html = Render::startForm(OOZ_TAS_BASE_URL . '&option=update_menu_value_filter', 'POST', 'modifyMenuValueFilters');
    $tableRows = Render::tableData('', array('30%', '70%'), '', 'tdcHeading', '', array(OOZ_TXT_288, OOZ_TXT_295), 'row');
    // Get menu and sub menu values
    $columnArray = array ('menu_value_id', 'menu_value', 'sub_menu_values');
    $condition = "WHERE custom_field_id = '" . $customFieldID . "'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    // Build table containing menu values, and list of sub menu values for each
    while ($row = DB::fetchArray($result)) {
        $cellData[] = '<strong>' . $row['menu_value'] . '</strong>';
        $cellData[] = render::textArea($row['menu_value_id'], $row['sub_menu_values'], OOZ_SET_FORM_FIELD_HEIGHT, OOZ_SET_FORM_FIELD_WIDTH, 'formField');
        $tableRows .= Render::tableData('', array('30%', '70%'), '', '', 'tdc1', $cellData, 'row');
        unset($cellData);
    }
    $tableRows .= Render::tableData('', array('30%', '70%'), '', '', 'tdc1', array('',OOZ_TXT_410), 'row');
    $endForm = Render::hiddenField('custom_field_id', $customFieldID);
    $buttonArray[] = Render::formButton('submit','submit_button',OOZ_TXT_56,'formButton');
    $buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
    $endForm = Render::endFormButtons($buttonArray);

    $tableRows .= Render::tableData('','', '', '', 'tdc1', array($endForm), 'row');
    $html .= Render::table('100%', '0', '5', '0', 'tableIndent', $tableRows);

    define('OOZ_HEADING', OOZ_TXT_291);
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
function addUpdateMenuValue($customFieldID)
{

    if (isset($_POST['add_new']) AND $_POST['add_new'] != ''){
        // Check for duplicate and error handling
        $columnArray = array('menu_value');
        $condition = "WHERE custom_field_id = '" . $customFieldID . "' AND menu_value ='" . $_POST['menu_value'] . "'";
        $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', $columnArray, $condition);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        unset($columnArray);
        if (DB::numRows($result) > 0) {
            $html = OOZ_TXT_294;
            $html .= '<a href ="' . OOZ_TAS_BASE_URL . '&option=modify_menu_values&custom_field_id=' . $customFieldID . '" class="URL">' . OOZ_TXT_31 . '</a>  ';
            define('OOZ_BODY', $html);
            define('OOZ_HEADING', OOZ_TXT_139);
            Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
        } else {
            // Remove unwanted POST variables
            $columnArray['menu_value_id'] = DB::newID(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', 'menu_value_id');
            echo $columnArray['menu_value_id'];
            $columnArray['custom_field_id'] = $customFieldID;
            $columnArray['menu_value'] = $_POST['menu_value'];
            $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', $columnArray);
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            modifyMenuValues($customFieldID);
        }
    }elseif(isset($_POST['update_existing']) AND $_POST['update_existing'] != ''){
        foreach ($_POST as $key=>$value){
            //Check each custom field for updates
            if (is_int($key)){
                if ($value != $_POST['menu_value_old_id_'.$key]){
                    //Update menu value table
                    $columnArray['menu_value'] = $value;
                    $condition = "WHERE menu_value_id = '" . $key . "'";
                    $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', $columnArray, $condition);
                    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                    unset($columnArray);
                    //Update item table
                    $columnArray['custom_field_'.$customFieldID] = $value;
                    $condition = "WHERE custom_field_3 != 'Closed' AND custom_field_".$customFieldID." = '" . $_POST['menu_value_old_id_'.$key] . "'";
                    $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
                    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                    unset($columnArray);
                }
            }
        }
        modifyMenuValues($customFieldID);
    }
}
function updateMenuValueFilter($customFieldID)
{
    // Check for duplicate and error handling
    foreach ($_POST as $key => $value) {
        // Update each menu value's sub menu values (numeric POST keys are the sub menu ids)
        if (is_numeric($key)) {
            $columnArray['sub_menu_values'] = $value;
            $condition = "WHERE menu_value_id = '" . $key . "'";
            $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', $columnArray, $condition);
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        }
    }
    modifyMenuValueFilters($customFieldID);
}

/**
 * Delete Menu Value
 *
 * @param string $menuValueID Menu Value ID
 * @param string $customFieldID Custom Field ID
 */
function deleteMenuValue($menuValueID, $customFieldID)
{
    // Delete menu value
    $condition = "WHERE menu_value_id = '" . $menuValueID . "'";
    $sql = DB::sqlDelete(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', $condition);
    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    modifyMenuValues($customFieldID);
}
/**
 * showItemType()
 *
 * Shows add and edit item type pages.  Controller logic: new_item_type, edit_item_type
 *
 * @param string $itemTypeID Item type ID
 * @param string $values Field values passes in via $_SESSION array for retaining form field values if error occurred during entry
 * @return
 */
function showItemType($itemTypeID = '', $values = '')
{
    if ($itemTypeID == '') {
        $html = Render::startForm(OOZ_TAS_BASE_URL . '&option=add_item_type');
        // Used passed in values
        $fieldValues = $values;
    } else {
        // Get item type values from database
        $columnArray = array ('item_type_id', 'item_type_name', 'user_security', 'group_security', 'enabled');
        $condition = "WHERE item_type_id = '$itemTypeID'";
        $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'item_types', $columnArray, $condition);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        $fieldValues = DB::fetchArray($result);
        $html = Render::startForm(OOZ_TAS_BASE_URL . '&option=update_item_type');
    }
    $tableRows = Render::tableData('2', '', array('center'), '', 'section-title', array('<div><span>'.OOZ_TXT_209.'</div></span>'), 'row');
    $itemTypeFields[OOZ_TXT_87] = Render::textBox('item_type_name', @$fieldValues['item_type_name'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    // Security is setup by default from the item
    $columnArray = array ('user_id', 'user_name');
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $columnArray);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    // Setup author assignment value
    $userIDArray[] = '';
    $userArray[] = OOZ_TXT_267;
    while ($row = DB::fetchArray($result)) {
        $userIDArray[] = $row['user_id'];
        $userArray[] = $row['user_name'];
    } // while
    $itemTypeFields[OOZ_TXT_269] = Render::menu('user_security' , $userIDArray, $userArray, @$fieldValues['user_security'], 'formField');
    // Build group membership checkboxes
    $columnArray = array('group_id', 'group_name');
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups', $columnArray);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    // Create group membership array then render checkboxes
    $groupMembershipArray = explode('}-{', @$fieldValues['group_security']);
    $groupMembership = '';
    while ($row = DB::fetchArray($result)) {
        // Display groups
        $class = Render::setOddEvenClass($i, 'trc1', 'trc2');
        if (is_numeric(array_search($row['group_id'], $groupMembershipArray))) {
            $groupMembership .= Render::checkBox('group_' . $row['group_id'], $row['group_id'], $row['group_id'], 'formField') . ' ' . $row['group_name'] ;
        } else {
            $groupMembership .= Render::checkBox('group_' . $row['group_id'], $row['group_id'], '', 'formField') . ' ' . $row['group_name'] . '<br>';
        }
    }
    $itemTypeFields[OOZ_TXT_71] = $groupMembership;
    $itemTypeFields[OOZ_TXT_90] = Render::menu('enabled' , array('Yes', 'No'), array(OOZ_TXT_93, OOZ_TXT_94), @$fieldValues['enabled'], 'formField');
    $i = 0;
    foreach ($itemTypeFields as $name => $field) {
        $cellData = array ('<strong>' . $name . '</strong>', $field);
        $tableRows .= Render::tableData('', array('30%', '70%'), '', '' , 'tdc1', $cellData, 'row');
        $i++;
    }
    $html .= Render::table('100%', '0', '0', '0', 'tableIndent', $tableRows);
    //$html .= '<br>';
    $tableRows = Render::tableData('', '', array('left','left'), 'tdcHeading', '', array(OOZ_TXT_222,'Selected',OOZ_TXT_258), 'row');
    if ($itemTypeID == '') {
        // Use the values array in to setup the customFieldArray
        foreach($values as $key => $value) {
            // Only custom fields are numeric
            if (is_numeric($key)) {
                $customFieldArray[$key] = $value;
            }
        }
        if (!isset($customFieldArray)) {
            // Set a dummy array for evaluation
            $customFieldArray['dummy'] = '';
        }
    } else {
        // Setup an array containing all custom fields assigned to the item type
        $columnArray = array('custom_field_id','custom_field_order');
        $condition = "WHERE item_type_id = '" . $itemTypeID . "'";
        $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'item_type_custom_fields', $columnArray, $condition);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        if (DB::numRows($result) == 0){
            $customFieldArray[$row['custom_field_id']] = '';
        }else{
            while ($row = DB::fetchArray($result)) {
                $customFieldArray[$row['custom_field_id']] = $row['custom_field_id'];
                $customFieldSortArray['field_order_'.$row['custom_field_id']] = $row['custom_field_order'];
            }
        }
    }
    // Build custom field cell information
    $columnArray = array('*');
    $condition = "WHERE enabled = 'Yes'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_fields', $columnArray,$condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $fieldCount = DB::numRows($result);
    $menuValues[0] = 0;
    $displayValues[0] = OOZ_TXT_409;
    $i=1;
    while ($i <= $fieldCount){
        $menuValues[$i] = $i;
        $displayValues[$i] = $i;
        $i++;
    }
    while ($row = DB::fetchArray($result)) {
        // Set checkbox to ticked if the custom field is a assigned to the item type
        // Note as array_search return the key we have set the key to the custom_field
        $customFieldID = array_search($row['custom_field_id'], $customFieldArray);
        if ($customFieldID) {
            $cutomFields[$row['custom_field_name']] = array(Render::checkBox('custom_field_id_' . $row['custom_field_id'], $row['custom_field_id'], $customFieldID, 'formField'),Render::menu('custom_field_sort_' . $row['custom_field_id'], $menuValues, $displayValues, $customFieldSortArray['field_order_'.$row['custom_field_id']], 'formField'));
        } else {
            $cutomFields[$row['custom_field_name']] = array(Render::checkBox('custom_field_id_' . $row['custom_field_id'], $row['custom_field_id'], '', 'formField'),Render::menu('custom_field_sort_' . $row['custom_field_id'], $menuValues, $displayValues, @$customFieldSortArray['field_order_'.$row['custom_field_id']], 'formField'));
        }
    }
    $i = 0;
    foreach ($cutomFields as $name => $field) {
        // $class = Render::setOddEvenClass($a, 'trc1', 'trc2');
        // $a in this case represents the defined variables above
        $cellData = array ('<strong>'.$name .'</strong>', $field[0], $field[1]);
        $class = Render::setOddEvenClass($i, 'trc1', 'trc2');
        $tableRows .= Render::tableData('', array('30%', '5%', '65%'), '', $class , '', $cellData, 'row');
        $i++;
    }
    $html .= Render::hiddenField('item_type_id', $itemTypeID);
    //Javascript field validation
    $jsFieldNameArray = "['item_type_name']";
    $jsTestTypeArray = "['']";
    $jsErrorMsgArray = "['']";
    $jsRequiredMsgArray = "['". OOZ_TXT_223."']";
    $jsRequiredArray = "[true]";
    $javascript = "onClick=\"javascript:return fieldCheck('".OOZ_TXT_468."',".$jsTestTypeArray.",".$jsFieldNameArray.",".$jsErrorMsgArray.",".$jsRequiredMsgArray.",".$jsRequiredArray.");\"";
    $buttonArray[] = Render::formButton('submit','submit_button',OOZ_TXT_74,'formButton',$javascript);
    $buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
    $endFormButtons = Render::endFormButtons($buttonArray, '1','1');
    $tableRows .= Render::tableData('2', '', '', '' , 'tdc1', array($endFormButtons), 'row');
    $html .= Render::table('100%', '0', '0', '0', 'tableIndent', $tableRows);
    if ($itemTypeID != '') {
        define('OOZ_HEADING', OOZ_TXT_286);
    } else {
        define('OOZ_HEADING', OOZ_TXT_85);
    }
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
/**
 * addCustomField()
 *
 * Adds custom field.  Controller logic: add_custom_field
 */
function addCustomField()
{
    // Remove unwanted POST variables
    unset ($_POST['submit_button'], $_POST['reset'], $_POST['custom_field_id']);
    // Check for duplicate and error handling
    $columnArray = array('custom_field_name');
    $condition = "WHERE custom_field_name = '" . $_POST['custom_field_name'] . "'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_fields', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    if (DB::numRows($result) == 0) {
        // Set new id
        $id = DB::newID(OOZ_SET_TABLE_PREFIX . 'custom_fields', 'custom_field_id');
        $array['custom_field_id'] = $id;
        // Setup a new field reference
        $array['field_reference'] = DB::newID(OOZ_SET_TABLE_PREFIX . 'custom_fields', 'field_reference');
        // Build insert array
        $columnArray = array_merge ($array , $_POST);
        // Handle data column special characters
        $columnArray['data'] = html_entity_decode($columnArray['data'], ENT_COMPAT, 'UTF-8');
        // Insert form field values into row
        $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'custom_fields', $columnArray);
        DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
//		if ($_POST['field_type'] != 'workerField' AND $_POST['field_type'] != 'workerFieldMenu'){
//			// Create item table column
//			$sql = "ALTER TABLE ".OOZ_SET_TABLE_PREFIX . "items ADD custom_field_".$id." text";
//			DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
//		}
        $html = Render::showResponse('<strong>' . $_POST['custom_field_name'] . '</strong> ' . OOZ_TXT_162, Render::url(OOZ_TAS_BASE_URL, OOZ_TXT_362, 'URL'));
        define('OOZ_BODY', $html);
    } else {
        $html = Render::showResponse($_POST['custom_field_name'] . ' ' . OOZ_TXT_163, Render::url(OOZ_TAS_BASE_URL . '&option=new_custom_field', OOZ_TXT_362, 'URL'));
        define('OOZ_BODY', $html);
    }
    define('OOZ_HEADING', OOZ_TXT_139);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
/**
 * addItemType()
 *
 * Adds item type.  Controller logic: add_item_type
 */
function addItemType()
{
    // Remove unwanted POST variables
    unset ($_POST['submit_button'], $_POST['reset'], $_POST['item_type_id']);
    // Check for duplicate and error handling
    $columnArray = array('item_type_name');
    $condition = "WHERE item_type_name = '" . $_POST['item_type_name'] . "'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'item_types', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    if (DB::numRows($result) == 0) {
        // Set new id
        $array['item_type_id'] = DB::newID(OOZ_SET_TABLE_PREFIX . 'item_types', 'item_type_id');
        // Setup the item type custom fields db update
        $i = 0;
        foreach($_POST as $key => $value) {
            // Custom field check boxes are the only numeric form fields
            if (stristr($key, 'custom_field_id')) {
                // Build insert array
                $customFieldArray['item_type_id'] = $array['item_type_id'];
                $customFieldArray['custom_field_id'] = $value;
                $customFieldArray['custom_field_order'] = $_POST['custom_field_sort_'.$value];
                // Insert form field values into row
                $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'item_type_custom_fields', $customFieldArray);
                DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                // Posted field is not longer required
                unset($_POST[$key]);
            }
            // Build group membership delimited string
            if (stristr($key, 'group_')) {
                if ($i == 0) {
                    $array['group_security'] = '}-{' . $value.'}-{';
                } else {
                    $array['group_security'] .=  $value.'}-{';
                }
                unset ($_POST[$key]);
                $i++;
            }
            if (stristr($key, 'custom_field_sort')) {
                unset ($_POST[$key]);
            }
        }
        // Build insert array
        $columnArray = array_merge ($array , $_POST);
        // Insert form field values into row
        $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'item_types', $columnArray);
        DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        $html = Render::showResponse( $_POST['item_type_name'] . ' ' . OOZ_TXT_162, Render::url(OOZ_TAS_BASE_URL, OOZ_TXT_362, 'URL'));
        define('OOZ_BODY', $html);
    } else {
        $html = Render::showResponse( $_POST['item_type_name'] . ' ' . OOZ_TXT_163, Render::url(OOZ_TAS_BASE_URL. '&option=new_item_type', OOZ_TXT_363, 'URL'));
        define('OOZ_BODY', $html);
    }
    define('OOZ_HEADING', OOZ_TXT_85);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
/**
 * showSearchOptions()
 *
 * Shows search options for custom fields and item types.  Controller logic: manage_users_groups
 */
function showSearchOptions()
{
    // Setup form fields with values from database
    $searchOptions = Render::menu('type', array('custom_field_name', 'item_type_name'), array(OOZ_TXT_86, OOZ_TXT_87), '', 'formField');
    $searchOperator = Render::menu('operator', array('LIKE', '='), array(OOZ_TXT_80, OOZ_TXT_81), '', 'formField');
    $searchCriteria = Render::textBox('criteria', '', OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    // Create two column table within form containing search fields
    $html = Render::startForm(OOZ_TAS_BASE_URL . '&option=field_type_search');
    $tableRows = Render::tableData('', '', array('left'), '' , 'section-title', array('<div><span>'.OOZ_TXT_51.'</div></span>'), 'row');
    $searchHTML = OOZ_TXT_82 . ': ' . $searchOptions . ' ' . $searchOperator . ' ' . $searchCriteria ;
    $tableRows .= Render::tableData('', '', array('left'), '' , 'tdc1', array($searchHTML), 'row');
    $buttonArray[] = Render::formButton('submit','submit_button',OOZ_TXT_74,'formButton');
    $buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
    $endFormButtons = Render::endFormButtons($buttonArray);
    $tableRows .= Render::tableData('', '', array('left'), '' , 'tdc1', array($endFormButtons), 'row');
    $html .= Render::table('100%', '0', '0', '0', 'tableIndent', $tableRows);
    define('OOZ_HEADING', OOZ_TXT_52);
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
/**
 * showFieldTypeResults()
 *
 * Returns search results from a custom field or item type search.  Controller logic: field_type_search
 */
function showFieldTypeResults()
{
    // Build sql based on group or user type
    if ($_POST['type'] == 'custom_field_name') {
        $table = 'custom_fields';
    } elseif ($_POST['type'] == 'item_type_name') {
        $table = 'item_types';
    }
    $tableRows = Render::tableData('', '', '', 'tdcHeading' , '', array(OOZ_TXT_151, OOZ_TXT_426,OOZ_TXT_451,OOZ_TXT_198), 'row');
    $columnArray = array ('*');
    if ($_POST['operator'] == '=') {
        $condition = "WHERE " . $_POST['type'] . " = '" . $_POST['criteria'] . "' ORDER BY enabled DESC, ".$_POST['type']." ASC";
    } elseif ($_POST['operator'] == 'LIKE') {
        $condition = "WHERE " . $_POST['type'] . " LIKE '%" . $_POST['criteria'] . "%' ORDER BY enabled DESC, ".$_POST['type']." ASC";
    }
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . $table, $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    if (DB::numRows($result) == 0) {
        $tableRows .= Render::tableData('', '', '', '' , 'tdc1', array(OOZ_TXT_115), 'row');
    } else {
        $i = 0;
        while ($row = DB::fetchArray($result)) {
            // Render table data differently for user and group search results
            if ($table == 'custom_fields') {
                $cellData[] = $row['custom_field_name'];
                $cellData[] = ($row['field_type']  == 'workerField' OR $row['field_type']  == 'workerFieldMenu') ? 'worker_field_'.$row['custom_field_id'] : 'custom_field_'.$row['custom_field_id'];
                $action = '<a href ="' . OOZ_TAS_BASE_URL . '&option=modify_custom_field&custom_field_id=' . $row['custom_field_id'] . '" class="URL">' . OOZ_TXT_224 . '</a>  ';
                if ($row['field_type'] == 'menu' OR $row['field_type'] == 'subMenu') {
                    $action .= ' - <a href ="' . OOZ_TAS_BASE_URL . '&option=modify_menu_values&custom_field_id=' . $row['custom_field_id'] . '" class="URL">' . OOZ_TXT_287 . '</a>  ';
                }
                if ($row['field_type'] == 'subMenu') {
                    $action .= ' - <a href ="' . OOZ_TAS_BASE_URL . '&option=modify_menu_value_filters&custom_field_id=' . $row['custom_field_id'] . '" class="URL">' . OOZ_TXT_291 . '</a>  ';
                }
                $cellData[] = $row['enabled'];
                $cellData[] = $action;
                $class = Render::setOddEvenClass($i, 'trc1', 'trc2');
                $tableRows .= Render::tableData('', array('20%','20%','20%','40%'), array('left','left','left','left'), $class, '', $cellData, 'row');
                unset($cellData);
            } elseif ($table == 'item_types') {
                $cellData[] = $row['item_type_name'];
                $cellData[] = $row['item_type_id'];
                $cellData[] = $row['enabled'];
                $action = Render::url(OOZ_TAS_BASE_URL . '&option=modify_item_type&item_type_id=' . $row['item_type_id'], OOZ_TXT_286, 'URL');
                $cellData[] = $action;
                $class = Render::setOddEvenClass($i, 'trc1', 'trc2');
                $tableRows .= Render::tableData('',array('20%','20%','20%','40%'), array('left','left','left','left'), $class ,'', $cellData, 'row');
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
 * updateItemType()
 *
 * Updates item type information.  Controller logic: update_item_type
 *
 * @param mixed $itemTypeID Item type id
 */
function updateItemType($itemTypeID)
{
    // Remove unwanted POST variables
    unset ($_POST['submit_button'], $_POST['reset']);
    // Remove all existing custom field table entries and then re add changed selection
    $condition = "WHERE item_type_id = '" . $itemTypeID . "'";
    $sql = DB::sqlDelete(OOZ_SET_TABLE_PREFIX . 'item_type_custom_fields', $condition);
    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $i = 0;
    foreach($_POST as $key => $value) {
        // Custom field check boxes are the only numeric form fields
        if (stristr($key, 'custom_field_id_')) {
            // Build insert array
            $customFieldArray['item_type_id'] = $itemTypeID;
            $customFieldArray['custom_field_id'] = $value;
            $customFieldArray['custom_field_order'] = $_POST['custom_field_sort_'.$value];
            // Insert form field values into row
            $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'item_type_custom_fields', $customFieldArray);
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            // Posted field is not longer required
            unset ($_POST['custom_field_id_'.$value]);
            unset($_POST['custom_field_sort_'.$value]);
        }
        // Build group membership delimited string
        if (stristr($key, 'group_')) {
            if ($i == 0) {
                $securityArray['group_security'] = '}-{' . $value.'}-{';
            } else {
                $securityArray['group_security'] .=  $value.'}-{';
            }
            unset ($_POST[$key]);
            $i++;
        }		//Handle sort fields not related to selected custom fields
        if (stristr($key, 'custom_field_sort_')) {
            unset ($_POST[$key]);
        }
    }
    // Build insert array
    if (isset($securityArray['group_security'])){
        $columnArray = array_merge($_POST, $securityArray);
    }else{
        $columnArray = $_POST;
    }
    // Set condition
    $condition = "WHERE item_type_id = '$itemTypeID'";
    // Update form field values into row
    $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'item_types', $columnArray, $condition);
    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $html = Render::showResponse($_POST['item_type_name'] . ' ' . OOZ_TXT_164, Render::url(OOZ_TAS_BASE_URL, OOZ_TXT_362, 'URL'));
    define('OOZ_BODY', $html);
    define('OOZ_HEADING', OOZ_TXT_139);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
/**
 * updateCustomField()
 *
 * Updates custom field information.  Controller logic: update_custom_field
 *
 * @param mixed $customFieldID Custom field id
 */
function updateCustomField($customFieldID)
{
    // Remove unwanted POST variables
    unset ($_POST['submit_button'], $_POST['reset']);
    // Build insert array
    $columnArray = $_POST;
    // Handle data column special characters
    $columnArray['data'] = html_entity_decode($columnArray['data'], ENT_COMPAT, 'UTF-8');
    // Set condition
    $condition = "WHERE custom_field_id = '$customFieldID'";
    // Update form field values into row
    $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'custom_fields', $columnArray, $condition);
    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $html = Render::showResponse('<strong>' . $_POST['custom_field_name'] . '</strong> ' . OOZ_TXT_164, Render::url(OOZ_TAS_BASE_URL, OOZ_TXT_362, 'URL'));
    define('OOZ_BODY', $html);
    define('OOZ_HEADING', OOZ_TXT_139);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
function showSMSView(){
    // Add Templet
    $securityOption = Render::url(OOZ_TAS_BASE_URL . '&option=new_templet', OOZ_TXT_635, 'URL');
    $tableRows = Render::secureReturn(Render::tableData('', '', '', '', 'tdc1', array($securityOption), 'row'), $_SESSION['access_role_id'], 2);
    //manage templet
    $securityOption = Render::url(OOZ_TAS_BASE_URL . '&option=manage_templet', OOZ_TXT_636, 'URL');
    $tableRows .= Render::secureReturn(Render::tableData('', '', '', '', 'tdc1', array($securityOption), 'row'), $_SESSION['access_role_id'], 2);
    $html = Render::table('100%', '0', '5', '0', 'tcNavigationBorder', $tableRows);
    // Show page
    define('OOZ_HEADING', OOZ_TXT_634);
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
function addTemplet(){
    $html = Render::startForm('index.php?controller=administration_main&subcontroller=administration_item_settings&option=add_sms', 'POST', 'sendSMS');
    define('OOZ_HEADING', OOZ_TXT_635);
    $title = Render::textBox('title', '', OOZ_SET_FORM_FIELD_WIDTH, 'formField')."&nbsp;&nbsp;&nbsp;".showType();
    $tableRows = Render::tableData('', array('20%', '80%'), array('left', 'left'), '', 'tdc1', array('<strong>'.'Title'.':</strong>', $title), 'row');
    $tableRows .= Render::tableData('', array('20%', '80%'), array('left', 'left'), '" style=\'display:none\' "', 'tdc1', array('<strong>'.'Transfered Group '.':</strong>',showGroup() ), 'row','','rowGroup');
    $tableRows .= Render::tableData('', array('20%', '80%'), array('left', 'left'), '" style=\'display:none\' "', 'tdc1', array('<strong>'.'Transfered Status'.':</strong>',showStatus()), 'row','','rowStatus');
    $tableRows .= Render::tableData('', array('20%', '80%'), array('left', 'left'), '" style=\'display:none\' "', 'tdc1', array('<strong>'.'Transfered Problem Type'.':</strong>',showProblemType()), 'row','','rowProblemType');
    $message = Render::textA('message', '', OOZ_SET_FORM_FIELD_HEIGHT, OOZ_SET_FORM_FIELD_WIDTH, 'formField','id ="message"  onkeypress="textCounter(\'message\',\'counter\',160);"');
    $tableRows .= Render::tableData('', array('20%', '80%'), array('left', 'left'), '', 'tdc1', array('<strong>'.'Body'.':</strong>', $message), 'row');
    $text = Render::hiddenField('count', 'Number Of Characters Left...');
    $textRead= Render::textBox("counter","160", "","\" id='counter'  readonly \"" );
    $messagelenght= array ('<strong>' .' Number of characters left...' . '</strong>', $textRead);
    $tableRows .= Render::tableData('', array('1%', '99%'), array('left', 'left'), '', array('tdform', 'tdformIndent'), $messagelenght, 'row');
    $html .= Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
    $js = 'onclick="fieldRequired(\'message\')"';
    $buttonArray[] = Render::formButton('submit','AddSMS',OOZ_TXT_635,'formButton',$js);
    $buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
    $html .= Render::endFormButtons($buttonArray, '1','2');
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
function showType(){

    //we have only to types of templet
    $selectedValues = "------------";
    $listValues['0']="";
    $listDisplayValues['0'] = "-----------";
    $listValues['1'] = 'SMS';
    $listDisplayValues['1'] = 'SMS';
    $listValues['2'] = 'Commnet Maintenance Report';
    $listDisplayValues['2'] = 'Commnet Maintenance Report';
    $listValues['3'] = 'Commnet Maintenance visit';
    $listDisplayValues['3'] = 'Commnet Maintenance visit';
    $listValues['4'] = 'Commnet Returned from FCC';
    $listDisplayValues['4'] = 'Commnet Returned from FCC';
    $listValues['5'] = 'Commnet maintenance TE';
    $listDisplayValues['5'] = 'Commnet maintenance TE';
    $listValues['6'] = 'Commnet Pending FCC';
    $listDisplayValues['6'] = 'Commnet Pending FCC';
    $listValues['7'] = 'Commnet Pending Fixing TE-IU';
    $listDisplayValues['7'] = 'Commnet Pending Fixing TE-IU';
    $listValues['8'] = 'Comment Pro-Active Project';
    $listDisplayValues['8'] = 'Comment Pro-Active Project';
    $listDisplayValues['9'] = 'Comment FO-Fiber FTTH';  
    $listValues['9'] = 'Comment FO-Fiber FTTH';



    return Render::menu('sms_type', $listValues, $listDisplayValues, @$selectedValues, 'formField', 'id = "sms_type" onchange="ShowhideRow()"');
}
function showGroup($selected = ''){

    $columnArray = array ('group_id', 'group_name');
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    if ($selected == '') {
        $selected = "Please Select";
    }
    $listValues['0']="";
    $listDisplayValues['0'] = "Please Select";
    $i=1;
    while ($row = DB::fetchArray($result)) {

        $listValues[$i] = $row['group_id'];
        $listDisplayValues[$i] = $row['group_name'];

        $i++;

    }

    return Render::menu('group_id', $listValues, $listDisplayValues, @$selected, 'formField', 'id = "group_id " ');
}
function showStatus($selected = ''){
    $sql = " select menu_value_id,menu_value from ".OOZ_SET_TABLE_PREFIX."custom_field_menu_values where custom_field_id='3' ";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    if ($selected == '') {
        $selectedValues = "Please Select";
    }
    $listValues['0']="";
    $listDisplayValues['0'] = "Please Select";
    $i=1;
    while ($row = DB::fetchArray($result)) {

        $listValues[$i] = $row['menu_value_id'];
        $listDisplayValues[$i] = $row['menu_value'];
        $i++;

    }
    return Render::menu('status_id', $listValues, $listDisplayValues, @$selected, 'formField', 'id = "status_id" ');
}

function showProblemType($selected = ''){
    $sql = " SELECT sub_menu_values FROM ".OOZ_SET_TABLE_PREFIX."custom_field_menu_values WHERE custom_field_id='19' AND menu_value_id = '25' ";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    if ($selected == '') {
        $selected = "Please Select";
    }
    $row = DB::fetchArray($result);
    $subMenuArray = explode(',', $row['sub_menu_values']);
    $subMenuArrayValue = $subMenuArray;
    $subMenuArrayValue['0'] = '';
    $subMenuArray['0'] = "Please Select";
    return Render::menu('problemType', $subMenuArrayValue, $subMenuArray, @$selected, 'formField', 'id = "problemType" ');
}

function manageTemplet(){

    $columnArray = array ('ast.sms_id, ast.type, ast.title, ast.groupTO, ast.statusTO, ag.group_name, acfmv.menu_value');
    $condition = "LEFT JOIN aims_groups AS ag ON ast.groupTO = ag.group_id LEFT JOIN aims_custom_field_menu_values AS acfmv ON ast.statusTO = acfmv.menu_value_id
	ORDER BY sms_id DESC";
    mysql_query("SET NAMES utf8;");
    mysql_query("SET CHARACTER_SET utf8;");
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'sms_templet AS ast', $columnArray,$condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $tableRows = Render::tableData('', '', '', 'tdcHeading', '', array(OOZ_TXT_395,OOZ_TXT_674,OOZ_TXT_676,OOZ_TXT_677,OOZ_TXT_621), 'row');
    $i = 0;
    while ($row = mysql_fetch_array($result)) {
        $actionArray[]=$row['type'];
        $actionArray[]=$row['title'];
        $actionArray[]=$row['group_name'];
        $actionArray[]=$row['menu_value'];
        $class = Render::setOddEvenClass($i, 'trc1', 'trc2');
        if ($_SESSION['access_role_id'] <=1){
            $actionArray[] = Render::url(OOZ_TAS_BASE_URL . '&option=edit_template&id=' . $row['sms_id'], OOZ_TXT_629 , 'edit').' '. Render::url(OOZ_TAS_BASE_URL . '&option=delete_template&id=' . $row['sms_id'], OOZ_TXT_315, 'delete','','onClick="javascript:return confirm(\''.OOZ_TXT_675.'\')"');
            $class = Render::setOddEvenClass($i, 'trc1', 'trc2');
        }
        $tableRows .= Render::tableData('', '', '', $class, '', $actionArray, 'row');
        unset($actionArray);
        $i++;
    }
    $html = Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
    define('OOZ_HEADING', OOZ_TXT_621);
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
    die;
}

function editTemplate() {
    $columnArray = array ('ast.templet', 'ast.type, ast.title, ast.groupTO, ast.statusTO', 'ag.group_name', 'acfmv.menu_value');
    $condition = "LEFT JOIN aims_groups AS ag ON ast.groupTO = ag.group_id LEFT JOIN aims_custom_field_menu_values AS acfmv ON ast.statusTO = acfmv.menu_value_id
	WHERE sms_id = '".$_GET['id']."' ";
    mysql_query("SET NAMES utf8;");
    mysql_query("SET CHARACTER_SET utf8;");
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'sms_templet AS ast', $columnArray,$condition);
    $result = mysql_fetch_array(DB::query($sql, DSN, OOZ_SET_SHOW_SQL));
    $html = Render::startForm('index.php?controller=administration_main&subcontroller=administration_item_settings&option=modify_templet', 'POST', 'sendSMS','sendSMS','');
    $tableRows = "Title: ".Render::textBox('title', $result['title'], OOZ_SET_FORM_FIELD_WIDTH, 'formField" dir="auto"');
    if ($result['type'] != 'SMS') {
        $tableRows .= Render::tableData('', array('20%', '80%'), array('left', 'left'), '', 'tdc1', array('<strong>'.'Transfered Group '.':</strong>',showGroup($result['groupTO']) ), 'row','','rowGroup');
        $tableRows .= Render::tableData('', array('20%', '80%'), array('left', 'left'), '', 'tdc1', array('<strong>'.'Transfered Status'.':</strong>',showStatus($result['statusTO'])), 'row','','rowStatus');
    }
    $messageBody = Render::textA('message', $result['templet'], OOZ_SET_FORM_FIELD_HEIGHT, OOZ_SET_FORM_FIELD_WIDTH, 'formField','id ="message"  onkeypress="textCounter(\'message\',\'counter\',160);"');
    $messageCell= array ('<strong>' .'Message Body (160 Chars)' . '</strong>', $messageBody);
    $tableRows .= Render::tableData('', array('1%', '99%'), array('left', 'left'), '', array('tdform', 'tdformIndent'), $messageCell, 'row');
    $$text = Render::hiddenField('count', 'Number Of Characters Left...');
    $textRead= Render::textBox("counter","160", "","\" id='counter'  readonly \"" );
    $messagelenght= array ('<strong>' .' Number of characters left...' . '</strong>', $textRead);
    $tableRows .= Render::tableData('', array('1%', '99%'), array('left', 'left'), '', array('tdform', 'tdformIndent'), $messagelenght, 'row');
    $html .= Render::table('100%', '0', '5', '5', '', $tableRows);
    $title = Render::hiddenField('title',' " id="title"' );
    $title = Render::hiddenField('sms_id',$_GET['id']);
    $titR= Render::tableData('', array('1%'), array('left'), '', array('tdform'), array('',$title), 'row');
    $html .= Render::table('100%', '0', '5', '5', '', $titR);
    $js = 'onclick="javascript:return getUrl()"';
    $buttonArray[] = Render::formButton('submit','modify',OOZ_TXT_638,'formButton');
    $html .= Render::endFormButtons($buttonArray, '1','2');
    define('OOZ_HEADING', OOZ_TXT_636);
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function deleteTemplate() {
    $sql = "DELETE FROM " . OOZ_SET_TABLE_PREFIX . "aims_sms_templet WHERE id = '".$_GET['id']."'";
    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    manageTemplet();
}

function showTemplet(){
    $columnArray = array ('*');
    $condition = " ORDER BY templet ASC";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'sms_templet', $columnArray,$condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $i='1';
    $selectedValues = "------------";
    $listValues['0']="";
    $listDisplayValues['0'] = "-----------";
    while ($row = DB::fetchArray($result)) {

        $listValues[$i] = $row['templet'];
        $listDisplayValues[$i] = $row['title'];
        $i++;

    }
    return Render::menu('sms_templet', $listValues, $listDisplayValues, @$selectedValues, 'formField', 'id = "sms_templet" onChange="javascript:return handleOnCh(\'sms_templet\',this.value)"');
}
function addSMS(){
    define('OOZ_HEADING', OOZ_TXT_624);
    // Remove unwanted form variables
    unset ($_POST['AddSMS'], $_POST['reset']);

    //static array for get template id
    $template_name_id = array('SMS' => '8', 'Commnet Maintenance Report' => '1', 'Commnet Maintenance visit' => '2', 'Commnet Returned from FCC' => '4',
        'Commnet maintenance TE' => '5', 'Commnet Pending FCC' => '3', 'Commnet Pending Fixing TE-IU' => '6', 'Comment Pro-Active Project' => '7');

    // Get new log id and sequence
    $SMSID = DB::newID(OOZ_SET_TABLE_PREFIX . 'sms_templet', 'sms_id');
    $title = $_POST['title'];
    $type = $_POST['sms_type'];
    $messages = $_POST['message'];
    $group_id = $_POST['group_id'];
    $status_id =$_POST['status_id'];
    $template_id =$template_name_id[$_POST['sms_type']];

    $columnArray['sms_id'] = $SMSID;
    $columnArray['type'] = $type;
    $columnArray['title'] = $title;
    $columnArray['templet'] = $messages;
    $columnArray['groupTO'] = $group_id;
    $columnArray['statusTO'] = $status_id;
    $columnArray['problemType'] = $_POST['problemType'];
    $columnArray['template_id'] = $template_id;

    $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'sms_templet', $columnArray);
    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    unset ($_POST[$message] ,$_POST[$title]);
    $html = Render::showResponse('<strong>' . 'Templet has been Added' . '</strong> ', Render::url(OOZ_TAS_BASE_URL. '&option=edit_templet', OOZ_TXT_637, 'URL'));
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);

}
function modifySMS(){

    define('OOZ_HEADING', OOZ_TXT_624);
    // Remove unwanted form variables
    unset ($_POST['modify'], $_POST['delete']);
    $sms_id   = $_POST['sms_id'];
    $columnArray['groupTO']  = $_POST['group_id'];
    $columnArray['statusTO'] = $_POST['status_id'];
    $columnArray['title'] 	 = $_POST['title'];
    $columnArray['templet']  = $_POST['message'];
    $condition = "WHERE sms_id = $sms_id";
    mysql_query("SET NAMES utf8;");
    mysql_query("SET CHARACTER_SET utf8;");
    // Updates form field values into row
    $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'sms_templet', $columnArray, $condition);
    //echo $sql;
    //die;
    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    // update aims_items table only for maintanence group, log time in the aims_group_update column
    unset($columnArray,$sql);
    unset ($_POST[$message] ,$_POST[$title]);
    $html = Render::showResponse('<strong>' . 'SMS has been Modified' . '</strong> ', Render::url(OOZ_TAS_BASE_URL. '&option=edit_templet', OOZ_TXT_637, 'URL'));
    define('OOZ_BODY', $html);

    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);

}
function deleteSMS(){
    $sql = "DELETE FROM " .OOZ_SET_TABLE_PREFIX. "sms_templet WHERE sms_id = '".$_GET['id']."'";
    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    manageTemplet();
}

/**
 * Logic to render the appropriate template or call wrapper functions
 */
switch (@$_GET['option']) {
    case 'new_custom_field' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        // Removes leading OOZ_ from any session variables (used for form value persistence)
        showCustomField('', Render::oozVariables($_SESSION, 'remove'));
        // Unset session variables starting with OOZ_
        $_SESSION = Render::oozVariables($_SESSION, 'unset');
        break;
    case 'add_custom_field' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        addCustomField();
        break;
    case 'modify_custom_field' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        showCustomField($_GET['custom_field_id']);
        break;
    case 'modify_menu_values' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        modifyMenuValues($_GET['custom_field_id']);
        break;
    case 'add_update_menu_value' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        addUpdateMenuValue($_POST['custom_field_id']);
        break;
    case 'update_menu_value_filter' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        updateMenuValueFilter(@$_POST['custom_field_id']);
        break;
    case 'delete_menu_value' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        deleteMenuValue($_GET['menu_value_id'], $_GET['custom_field_id']);
        break;
    case 'modify_menu_value_filters' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        modifyMenuValueFilters($_GET['custom_field_id']);
        break;
    case 'update_custom_field' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        updateCustomField($_POST['custom_field_id']);
        break;
    case 'delete_custom_field' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        deleteCustomField();
        break;
    case 'new_item_type' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        // Removes leading OOZ_ from any session variables (used for form value persistence)
        showItemType('', Render::oozVariables($_SESSION, 'remove'));
        // Unset session variables starting with OOZ_
        $_SESSION = Render::oozVariables($_SESSION, 'unset');
        break;
    case 'add_item_type' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        addItemType();
        break;
    case 'modify_item_type' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        showItemType($_GET['item_type_id']);
        break;
    case 'update_item_type' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        updateItemType($_POST['item_type_id']);
        break;
    case 'manage_fields_types' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        showSearchOptions();
        break;
    case 'field_type_search' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        showFieldTypeResults();
        break;
    case 'edit_templet' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        showSMSView();
        break;
    case 'new_templet' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        addTemplet();
        break;
    case 'manage_templet' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        manageTemplet();
        break;
    case 'add_sms' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        addSMS();
        break;
    case 'modify_templet' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        modifySMS();
        break;
    case 'edit_template' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        editTemplate();
        break;
    case 'delete_template' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        deleteSMS();
        break;
    default :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        showItemSettingsOptions();
        break;
}
?>