<?php

/**
 * License Pending: All distribution and use is forbidden until the final license
 * has been applied.
 *
 * Contact info@oneorzero.com for more information
 */
/**
 * /*******************************************************************************
 * Required Libraries
 */
require_once OOZ_SET_FRAMEWORK_PATH . "/lib/ooz_render.class.php";
require_once OOZ_SET_FRAMEWORK_PATH . '/abstract/ooz_' . OOZ_SET_DB_TYPE . '_wrap.class.php';
require_once OOZ_SET_FRAMEWORK_PATH . '/lib/ooz_shared.class.php';
require_once OOZ_SET_FRAMEWORK_PATH . '/lib/ooz_file.class.php';
require_once OOZ_SET_INSTALL_PATH . '/lib/ooz_actions.class.php';
require_once('controllers/nusoap.php');


/**
 * Controller specific constants
 */
define('OOZ_REP_SUB_URL', 'index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage');
/**
 * Controller functions called from templates and controller logic via hyperlink vlaues
 */

/**
 * showMyReports()
 *
 * @return My report html
 */
function showMyReports($manage = '') {
    // Get data from database and create statistics table
    // Get favourite searches
    $sql = "SELECT * FROM " . OOZ_SET_TABLE_PREFIX . "ooz_reportmanager_reports";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $headingRow = Render::tableData('', '', 'left', '', array('tdcHeadingBottomBorder'), array(APP_TXT_10), 'row');
    $html = Render::table('98%', '0', '0', '0', '', $headingRow);
    if (DB::numRows($result) == 0) {
        $tableRows = Render::tableData('2', '', 'left', '', 'tdNavigationInsetShaded', array(APP_TXT_11), 'row', '', 'saved_searches');
    } else {
        $i = 0;
        $condition = "WHERE user_id='" . $_SESSION['access_user_id'] . "'";
        $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'group_members', array('groups'), $condition);
        $groupResult = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        $groupRow = DB::fetchArray($groupResult);
        $userGroupArray = explode('}-{', $groupRow['groups']);
        while ($row = DB::fetchArray($result)) {
            if (in_array($row['security_group'], $userGroupArray)) {

                if ($manage == '') {
                    if ($row['report_id'] == 4) {
                        //@$nameURL .= Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=get_csv&id=' . $row['report_id'], APP_TXT_20 . ' - ', 'URL');
                        $nameURL .= Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=' . $row['report_id'], APP_TXT_44, 'URL');
                        //  $nameURL .= Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=show_graph&id=' . $row['report_id'], APP_TXT_21 , 'URL');
                    } else if ($row['report_id'] == 5) {
                        $nameURL .= Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=' . $row['report_id'], APP_TXT_44, 'URL');
                    } else if (($row['report_id'] == 6) or ( $row['report_id'] == 7 ) or ( $row['report_id'] == 8) or ( $row['report_id'] == 19)or ( $row['report_id'] == 20)) {
                        $nameURL .= Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=' . $row['report_id'], APP_TXT_44, 'URL');
                    } else if (($row['report_id'] == 29)) {
                        $nameURL .= Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=' . $row['report_id'], APP_TXT_44, 'URL');
                    } else {
                        $nameURL .= Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=showReportSearch&id=' . $row['report_id'], APP_TXT_44, 'URL');
                    }
                }
                if ($manage == 'Yes') {
                    @$nameURL .= Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=edit_report&id=' . $row['report_id'], APP_TXT_32 . ' - ', 'URL');
                    $nameURL .= Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=delete_report&id=' . $row['report_id'], APP_TXT_25, 'URL', '', 'onClick="javascript:return confirm(\'' . OOZ_TXT_400 . '\')"');
                }
                $urlArray[$i] = $nameURL;
                $nameArray[$i] = '<strong>' . $row['report_name'] . '</strong>';
                unset($nameURL);
                $i++;
            }
        }
        $cellCount = count(@$nameArray);
        if ($cellCount == 1) {
            $tableRows = Render::tableData('', '', array('left', 'left'), '', 'tdNavigationInsetShaded', array($urlArray[0], $nameArray[0]), 'row');
        } else {
            $i = 0;
            $tableRows = '';
            if (is_array(@$nameArray)) {
                foreach ($nameArray as $name) {
                    $class = Render::setOddEvenClass($i, 'tdc2', 'tdc1');
                    $tableRows .= Render::tableData('', '', array('left', 'left'), '', $class, array($urlArray[$i], $name), 'row');
                    $i++;
                }
            } else {
                $tableRows .= Render::tableData('', '', array('left'), '', 'tdc2', array(APP_TXT_36), 'row');
            }
        }
    }

    $html .= Render::table('98%', '0', '0', '0', 'report-list', $tableRows);
    if ($manage == 'Yes') {
        define('OOZ_HEADING', APP_TXT_29);
        define('OOZ_BODY', $html);
        Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
    } else {
        return $html;
    }
}

function showMyMultiReports($manage = '') {
    $sql = "SELECT * FROM " . OOZ_SET_TABLE_PREFIX . "ooz_reportmanager_multi";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $headingRow = Render::tableData('', '', 'left', '', array('tdcHeadingBottomBorder'), array(APP_TXT_41), 'row');
    $html = Render::table('98%', '0', '0', '0', '', $headingRow);
    if (DB::numRows($result) == 0) {
        $tableRows = Render::tableData('2', '', 'left', '', 'tdNavigationInsetShaded', array(APP_TXT_11), 'row');
    } else {
        $i = 0;
        while ($row = DB::fetchArray($result)) {
            $condition = "WHERE user_id='" . $_SESSION['access_user_id'] . "'";
            $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'group_members', array('groups'), $condition);
            $groupResult = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            $groupRow = DB::fetchArray($groupResult);
            if (in_array($row['security_group'], explode('}-{', $groupRow['groups']))) {
                if ($manage == '') {
                    //$nameURL .= Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=get_csv&id=' . $row['report_id'], APP_TXT_20 . ' - ', 'URL');
                    @$nameURL .= Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=show_multi_graph&id=' . $row['report_id'], APP_TXT_40, 'URL');
                }
                if ($manage == 'Yes') {
                    @$nameURL .= Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=edit_multi_report&id=' . $row['report_id'], APP_TXT_32 . ' - ', 'URL');
                    $nameURL .= Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=delete_multi_report&id=' . $row['report_id'], APP_TXT_25, 'URL', '', 'onClick="javascript:return confirm(\'' . OOZ_TXT_400 . '\')"');
                }
                $urlArray[$i] = $nameURL;
                $nameArray[$i] = '<strong>' . $row['report_name'] . '</strong>';
                unset($nameURL);
                $i++;
            }
        }
        $cellCount = count(@$nameArray);
        if ($cellCount == 1) {
            $tableRows = Render::tableData('', array('20%', '80%'), array('left', 'left'), '', 'tdNavigationInsetShaded', array($urlArray[0], $nameArray[0]), 'row');
        } else {
            $i = 0;
            $tableRows = '';
            if (is_array(@$nameArray)) {
                foreach ($nameArray as $name) {
                    $class = Render::setOddEvenClass($i, 'tdc2', 'tdc1');
                    $tableRows .= Render::tableData('', array('20%', '80%'), array('left', 'left'), '', $class, array($urlArray[$i], $name), 'row');
                    $i++;
                }
            } else {
                $tableRows .= Render::tableData('', '', array('left'), '', 'tdc2', array(APP_TXT_36), 'row');
            }
        }
    }
    $html .= Render::table('98%', '0', '0', '0', '', $tableRows);
    if ($manage == 'Yes') {
        define('OOZ_HEADING', APP_TXT_38);
        define('OOZ_BODY', $html);
        Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
    } else {
        define('OOZ_HEADING', APP_TXT_39);
        define('OOZ_BODY', $html);
        Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
    }
}

function deleteReport($id) {
    $sql = DB::sqlDelete(OOZ_SET_TABLE_PREFIX . "ooz_reportmanager_reports", "WHERE report_id = '$id'");
    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    showMyReports('Yes');
}

function deleteMultiReport($id) {
    $sql = DB::sqlDelete(OOZ_SET_TABLE_PREFIX . "ooz_reportmanager_multi", "WHERE report_id = '$id'");
    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    showMyMultiReports();
}

/**
 * showModules()
 *
 * @return Module html
 */
function showModules() {
    $modules[] = showMyReports();
    if (count($modules) == 1) {
        $tableRows = Render::tableData('', array('95%'), array('center', 'center'), '', '', $modules, 'row', 'valign="top"');
        $html = Render::table('100%', '0', '0', '0', '', $tableRows);
    } else {
        $i = 0;
        foreach ($modules as $cell) {
            $cellData[] = $cell;
            $i++;
            if ($i == 2) {
                $tableRows = Render::tableData('', array('45%', '45%'), array('center', 'center'), '', '', $cellData, 'row', 'valign="top"');
                $html .= Render::table('100%', '0', '0', '0', '', $tableRows);
                $i = 0;
                unset($cellData);
            }
        }
    }
    define('OOZ_HEADING', APP_TXT_13);
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions_center', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

/**
 * showReport()
 *
 * @param string $reportID
 * @param string $values
 * @return
 */
function showReport($id = '') {
    if ($id == '') {
        $html = Render::startForm(OOZ_REP_SUB_URL . '&option=add_report');
    } else {
        $columnArray = array('*');
        $condition = "WHERE report_id = '$id'";
        $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'ooz_reportmanager_reports', $columnArray, $condition);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        $fieldValues = DB::fetchArray($result);
        $html = Render::startForm(OOZ_REP_SUB_URL . '&option=update_report&id=' . $id);
    }
    $tableRows = Render::tableData('2', '', array('center'), '', 'tdcHeading', array(APP_TXT_9), 'row');
    $reportFields[APP_TXT_3] = Render::textBox('report_name', @$fieldValues['report_name'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    // Build group menu
    $columnArray = array('group_id', 'group_name');
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups', $columnArray);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    // Create group array then render menu
    while ($row = DB::fetchArray($result)) {
        $groupValue[] = $row['group_id'];
        $groupName[] = $row['group_name'];
    }
    $reportFields[APP_TXT_4] = Render::menu('security_group', $groupValue, $groupName, @$fieldValues['security_group'], 'formField');
    $columnArray = array('search_id', 'search_name');
    $condition = "WHERE application = 'app_oneorzeroreportmanager_main'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'saved_searches', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $searchCount = DB::numRows($result);
    $savedSearches = '';
    if ($searchCount > 0) {
        while ($row = DB::fetchArray($result)) {
            $savedSearches .= Render::checkBox('search_' . $row['search_id'], $row['search_id'], in_array($row['search_id'], explode('}-{', @$fieldValues['saved_searches'])), 'formField') . ' ' . $row['search_name'];
        }
    } else {
        $savedSearches = APP_TXT_6;
    }
    $reportFields[APP_TXT_5] = $savedSearches;
    $i = 0;
    foreach ($reportFields as $name => $field) {
        $cellData = array('<strong>' . $name . '</strong>', $field);
        $tableRows .= Render::tableData('', array('30%', '70%'), '', '', 'tdc1', $cellData, 'row');
        $i++;
    }
    $jsFieldNameArray = "['report_name']";
    $jsTestTypeArray = "['']";
    $jsErrorMsgArray = "['']";
    $jsRequiredMsgArray = "['" . APP_TXT_17 . "']";
    $jsRequiredArray = "[true]";
    $javascript = "onClick=\"javascript:return fieldCheck('" . OOZ_TXT_468 . "'," . $jsTestTypeArray . "," . $jsFieldNameArray . "," . $jsErrorMsgArray . "," . $jsRequiredMsgArray . "," . $jsRequiredArray . ");\"";
    $endTable = Render::hiddenField('report_id', $id);
    $buttonArray[] = Render::formButton('submit', 'submit_button', OOZ_TXT_74, 'formButton', $javascript);
    $buttonArray[] = Render::formButton('reset', 'reset', OOZ_TXT_75, 'formButton');
    $endTable .= Render::endFormButtons($buttonArray);
    $tableRows .= Render::tableData('2', '', '', '', 'tdc1', array($endTable), 'row');
    $html .= Render::table('95%', '0', '5', '0', 'tableIndent', $tableRows);
    if ($id == '') {
        define('OOZ_HEADING', APP_TXT_7);
    } else {
        define('OOZ_HEADING', APP_TXT_8);
    }
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function showMultiReport($id = '') {
    if ($id == '') {
        $html = Render::startForm(OOZ_REP_SUB_URL . '&option=add_multi_report');
    } else {
        $columnArray = array('*');
        $condition = "WHERE report_id = '$id'";
        $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'ooz_reportmanager_multi', $columnArray, $condition);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        $fieldValues = DB::fetchArray($result);
        $html = Render::startForm(OOZ_REP_SUB_URL . '&option=update_multi_report&id=' . $id);
    }
    $tableRows = Render::tableData('2', '', array('center'), '', 'tdcHeading', array(APP_TXT_9), 'row');
    $reportFields[APP_TXT_3] = Render::textBox('report_name', @$fieldValues['report_name'], OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    // Build group menu
    $columnArray = array('group_id', 'group_name');
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups', $columnArray);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    // Create group array then render menu
    while ($row = DB::fetchArray($result)) {
        $groupValue[] = $row['group_id'];
        $groupName[] = $row['group_name'];
    }
    $reportFields[APP_TXT_4] = Render::menu('security_group', $groupValue, $groupName, @$fieldValues['security_group'], 'formField');
    $columnArray = array('report_id', 'report_name');
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'ooz_reportmanager_reports', $columnArray);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $searchCount = DB::numRows($result);
    $reports = '';
    if ($searchCount > 0) {
        $reportArray = explode('}-{', @$fieldValues['bound_reports']);
        while ($row = DB::fetchArray($result)) {
            $value = (in_array($row['report_id'], $reportArray)) ? $row['report_id'] : '';
            @$reports .= Render::checkBox('bind_report_' . $row['report_id'], $row['report_id'], $value, 'formField') . ' ' . $row['report_name'];
        }
    } else {
        $reports = APP_TXT_6;
    }
    $reportFields[APP_TXT_5] = $reports;
    $i = 0;
    foreach ($reportFields as $name => $field) {
        $cellData = array('<strong>' . $name . '</strong>', $field);
        $tableRows .= Render::tableData('', array('30%', '70%'), '', '', 'tdc1', $cellData, 'row');
        $i++;
    }
    $endTable = Render::hiddenField('report_id', $id);
    $jsFieldNameArray = "['report_name']";
    $jsTestTypeArray = "['']";
    $jsErrorMsgArray = "['']";
    $jsRequiredMsgArray = "['" . APP_TXT_17 . "']";
    $jsRequiredArray = "[true]";
    $javascript = "onClick=\"javascript:return fieldCheck('" . OOZ_TXT_468 . "'," . $jsTestTypeArray . "," . $jsFieldNameArray . "," . $jsErrorMsgArray . "," . $jsRequiredMsgArray . "," . $jsRequiredArray . ");\"";
    $buttonArray[] = Render::formButton('submit', 'submit_button', OOZ_TXT_74, 'formButton', $javascript);
    $buttonArray[] = Render::formButton('reset', 'reset', OOZ_TXT_75, 'formButton');
    $endTable .= Render::endFormButtons($buttonArray);
    $tableRows .= Render::tableData('2', '', '', '', 'tdc1', array($endTable), 'row');
    $html .= Render::table('95%', '0', '5', '0', 'tableIndent', $tableRows);
    if ($id == '') {
        define('OOZ_HEADING', APP_TXT_7);
    } else {
        define('OOZ_HEADING', APP_TXT_8);
    }
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

/**
 * addUpdateReport()
 *
 * @return Succss message html
 */
function addUpdateReport($id = '') {
    if ($id == '') {
        // Check for duplicate and respond with a return message if exists
        $sql = "SELECT report_name FROM " . OOZ_SET_TABLE_PREFIX . "ooz_reportmanager_reports WHERE report_name = '" . $_POST['report_name'] . "'";
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        if (DB::numRows($result) > 0) {
            $html = Render::showResponse(APP_TXT_16, Render::url('javascript: history.go(-1)', OOZ_TXT_306, 'URL'));
            define('OOZ_BODY', $html);
            define('OOZ_HEADING', APP_TXT_34);
            Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
            exit;
        }
    }
    // Add or update
    $columnArray['report_id'] = DB::newID(OOZ_SET_TABLE_PREFIX . 'ooz_reportmanager_reports', 'report_id');
    $columnArray['report_name'] = $_POST['report_name'];
    $i = 0;
    foreach ($_POST as $key => $value) {
        if (stristr($key, 'search_')) {
            ($i == 0) ? $savedSearchString = $value : $savedSearchString .= '}-{' . $value;
            $i++;
        }
    }
    $columnArray['saved_searches'] = $savedSearchString;
    $columnArray['security_group'] = $_POST['security_group'];
    if ($id == '') {
        $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'ooz_reportmanager_reports', $columnArray);
        DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        // Success messagae
        $url = Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage', APP_TXT_43, 'URL');
        $html = Render::showResponse(APP_TXT_18, $url);
    } else {
        $condition = "WHERE report_id = '$id'";
        $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'ooz_reportmanager_reports', $columnArray, $condition);
        DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        // Success messagae
        $url = Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage', APP_TXT_43, 'URL');
        $html = Render::showResponse(APP_TXT_33, $url);
    }
    define('OOZ_BODY', $html);
    define('OOZ_HEADING', APP_TXT_34);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function addUpdateMultiReport($id = '') {
    if ($id == '') {
        // Check for duplicate and respond with a return message if exists
        $sql = "SELECT report_name FROM " . OOZ_SET_TABLE_PREFIX . "ooz_reportmanager_multi WHERE report_name = '" . $_POST['report_name'] . "'";
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        if (DB::numRows($result) > 0) {
            $html = Render::showResponse(APP_TXT_16, Render::url('javascript: history.go(-1)', OOZ_TXT_306, 'URL'));
            define('OOZ_BODY', $html);
            define('OOZ_HEADING', APP_TXT_34);
            Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
            exit;
        }
    }
    // Add or update
    $columnArray['report_name'] = $_POST['report_name'];
    $i = 0;
    foreach ($_POST as $key => $value) {
        if (stristr($key, 'bind_report_')) {
            ($i == 0) ? $reportString = $value : $reportString .= '}-{' . $value;
            $i++;
        }
    }
    $columnArray['bound_reports'] = $reportString;
    $columnArray['security_group'] = $_POST['security_group'];
    if ($id == '') {
        $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'ooz_reportmanager_multi', $columnArray);
        DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        // Success messagae
        $url = Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage', APP_TXT_43, 'URL');
        $html = Render::showResponse(APP_TXT_18, $url);
    } else {
        $condition = "WHERE report_id = '$id'";
        $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'ooz_reportmanager_multi', $columnArray, $condition);
        DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        // Success messagae
        $url = Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage', APP_TXT_43, 'URL');
        $html = Render::showResponse(APP_TXT_33, $url);
    }
    define('OOZ_BODY', $html);
    define('OOZ_HEADING', APP_TXT_34);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

/**
 * showSavedSearches()
 *
 * @param mixed $userID Sesssion ID
 * @return Saved Search html
 */
function showReportCriteria($userID) {
    // Start table

    $headingRow = Render::tableData('', '', 'left', '', array('tdcHeadingBottomBorder'), array(APP_TXT_28), 'row');
    $html = Render::table('98%', '0', '0', '0', '', $headingRow);
    $sql = "SELECT * FROM " . OOZ_SET_TABLE_PREFIX . "saved_searches WHERE user = '$userID' OR user = 'all' or user = 'system' AND application='app_oneorzeroreportmanager_main'";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $tableRows = '';
    if (DB::numRows($result) > 0) {
        while ($row = DB::fetchArray($result)) {
            $searchUrl = $row['search_name'];
            $deleteUrl = Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=search_management_manage&option=delete_saved_search&id=' . $row['search_id'], APP_TXT_25, 'URL');
            $savedSearch = $searchUrl . ' (' . $deleteUrl . ')<br>' . $row['search_description'];
            $tableRows .= Render::tableData('', '', '', '', 'tdNavigationInsetShaded', array($savedSearch), 'row');
        }
    } else {
        $tableRows = Render::tableData('', '', '', '', 'tdNavigationInsetShaded', array(APP_TXT_6), 'row');
    }
    $html .= Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
    define('OOZ_BODY', $html);
    define('OOZ_HEADING', APP_TXT_5);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

/**
 * buildReport()
 *
 * @param mixed $reportCriteriaArray Saved criteria ID array
 * @return Multidimensional array containing criteria name and count
 */
function buildReport($reportCriteriaArray) {
    // Get saved reports list and return an array containing each report criteria with count
    foreach ($reportCriteriaArray as $searchID) {
        if ($searchID != '') {
            // Get stored search sql
            $condition = "WHERE search_id='$searchID'";
            $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'saved_searches', array('search_name', 'saved_search_sql'), $condition);
            //echo $sql."</br>";
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            $row = DB::fetchArray($result);
            if ($row['saved_search_sql'] != '') {
                $sql = str_replace('session_user', $_SESSION['access_user_id'], $row['saved_search_sql']);
                //echo "</br>".$sql; die;
                // Execute the stored sql and return count
                $storedSearchResult = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                // Create our report criteria array
                $criteriaCountArray[$row['search_name']] = DB::numRows($storedSearchResult);
            }
        } else {
            $criteriaCountArray[APP_TXT_31] = '';
        }
    }
    return $criteriaCountArray;
}

function horizontalGraph($criteriaCountArray, $reportName) {
    // Sort array and reverse to get highest value
    $hightestCount = max($criteriaCountArray);
    // Create horizontal graph using criteria Attay
    $tableRows = '';
    $totalCount = 0;
    foreach ($criteriaCountArray as $key => $value) {
        $totalCount = $totalCount + $value;
    }
    foreach ($criteriaCountArray as $key => $value) {
        if ($hightestCount == 0) {
            $percent = 0;
        } else {
            $percent = round(($value / $hightestCount) * 100);
            // if less than one percent but there is a value to show then set to one percent so that the link will display
            if ($percent <= 1 && $value >= 1)
                $percent = 1;
        } // if total
        $width = $percent * 0.95; // so graph does not fill entire cell
        $graphRow = Render::tableData('', '', '', '', 'tdHorizontalGraph', array(''), 'row');
        $reportPercentage = round($value / $totalCount * 100);
        $countRow = '<strong>' . $reportPercentage . '% (' . $value . ')</strong>';
        $graphTable = Render::table($width . '%', '0', '0', '0', '', $graphRow);
        $tableRows .= Render::tableData('', array('30%', '10%', '60%'), '', '', 'tdc1', array($key, $countRow, $graphTable), 'row');
    }
    $html = Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);

    return $html;
}

/**
 * getReport()
 *
 * @param mixed $type Report output type (csv or graph)
 * @param mixed $id Report id
 * @return Graph or CSV
 */
function getReport($type, $id) {
    // Get report information ready for generation of criteria count
    $condition = "WHERE report_id='$id'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'ooz_reportmanager_reports', array('report_name', 'saved_searches'), $condition);
    //echo $sql;
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    $reportName = $row['report_name'];
    $reportCriteriaArray = explode('}-{', $row['saved_searches']);
    $criteriaCountArray = buildReport($reportCriteriaArray);
    // Return the appropriate report
    switch ($type) {
        case 'csv':;
            // Generate csv file with the same name as the report, containing each report criteria with counts
            $i = 0;
            foreach ($criteriaCountArray as $key => $value) {
                ($i == 0) ? $headings = $key : $headings .= ',' . $key;
                ($i == 0) ? $counts = $value : $counts .= ',' . $value;
                $i++;
            }
            $csv = $headings . "\n";
            $csv .= $counts;
            $fileName = str_replace(' ', '_', $reportName) . '.csv';
            // Output to browser after emptying the output buffer
            ob_clean();
            header('Cache-control: private');
            header('Content-type: text/csv');
            header('Content-disposition:  attachment; filename="' . $fileName . '"');
            print $csv;
            exit;
            break;
        case 'graph':;
            $html = horizontalGraph($criteriaCountArray, $reportName);
            define('OOZ_HEADING', APP_TXT_22 . ' - ' . $reportName);
            define('OOZ_BODY', $html);
            Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);

            break;
        case 'Data':;
            if ($id == 29) {
                $html = Render::startForm('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=SLA_Report&id=' . $id, 'POST', 'repform');
                // Show Query Option
                $defaultValue = date("d-m-Y : h:m:s", time());
                $endTime = date("d-m-Y : ", time());
                $startDate = Render::textBox('startDate', $defaultValue, '30', 'formField" id="startDate') . "&nbsp;&nbsp;&nbsp;Date Format - dd-mm-yyyy hh:mm:ss";
                $endDate = Render::textBox('endDate', $endTime . " 23:59:59", '30', 'formField" id="endDate');
                $tableRows = Render::tableData('', array('20%', '80%'), array('left', 'left'), '', 'tdc1', array('<strong>' . APP_TXT_65 . ':</strong>', $startDate), 'row');
                $tableRows .= Render::tableData('', array('20%', '80%'), array('left', 'left'), '', 'tdc1', array('<strong>' . APP_TXT_66 . ':</strong>', $endDate), 'row');
                $tableRows .= Render::tableData('', array('20%', '80%'), array('left', 'left'), '', 'tdc1', array('<strong>' . APP_TXT_60 . ':</strong>', showGroupMenu()), 'row');
                $count = Render::checkBox('count', '', '', 'formField "id="count') . "&nbsp;&nbsp;&nbsp;";
                $tableRows .= Render::tableData('', array('20%', '80%'), array('left', 'left'), '', 'tdc1', array('<strong>' . APP_TXT_67 . ':</strong>', $count), 'row');
                $html .= Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
                $buttonArray[] = Render::formButton('submit', 'search', APP_TXT_48, 'formButton');
                $endForm = Render::endFormButtons($buttonArray);
                $formButtons = Render::endFormButtons($buttonArray);
                $tableRows = Render::tableData('2', '', array('left'), '', 'tdc1', array($formButtons), 'row');
                $html .= Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
                define('OOZ_HEADING', APP_TXT_32 . ' - ' . $reportName);
                define('OOZ_BODY', $html);
                Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
                break;
            }
            /* else {
                // Create form
                $html = Render::startForm('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=Maintenanc_Report&id=' . $id, 'POST', 'repform');
                // Show Query Option
                if ($_GET['id'] != '4014') {
                    $tableRows = Render::tableData('', array('20%', '80%'), array('left', 'left'), '', 'tdc1', array('<strong>' . APP_TXT_45 . ':</strong>', showFilterMenu()), 'row');
                }
                $tableRows .= Render::tableData('', array('20%', '80%'), array('left', 'left'), '', 'tdc1', array('<strong>' . APP_TXT_46 . ':</strong>', showExchangeMenu()), 'row');
                // CR# 9263
                if ($_GET['id'] == 4) {
                    $tableRows .= Render::tableData('', array('20%', '80%'), array('left', 'left'), '', 'tdc1', array('<strong>Platform:</strong>', showPlatformMenu()), 'row');
                }
                //$tableRows .=Render::tableData('', array('20%', '80%'), array('left', 'left'), '', 'tdc1', array('<strong>'.APP_TXT_47.':</strong>', getHours() . getMinutes()), 'row');
                $html .= Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
                $buttonArray[] = Render::formButton('submit', 'search', APP_TXT_48, 'formButton');
                $endForm = Render::endFormButtons($buttonArray);
                $reportsLinks = mysql_query(" SELECT report_name FROM aims_reports_schedule WHERE report_id=" . $_GET['id']);
                $links = '';
                while ($rowReportsLinks = mysql_fetch_array($reportsLinks)) {
                    $links .= ' || <a href="getReport.php?fileName=' . $rowReportsLinks['report_name'] . '">' . $rowReportsLinks['report_name'] . '</a>';
                }
                $tableRows = Render::tableData('', array('20%', '80%'), array('left', 'left'), '', 'tdc1', array($endForm, '<a href=index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=getMatrixData&id=' . $id . ' >Update Matrix Data </a>' . $links), 'row');
                $html .= Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
                define('OOZ_HEADING', APP_TXT_32 . ' - ' . $reportName);
                define('OOZ_BODY', $html);
                Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
                break;
            }*/
        default:;
    } // switch
}

function showMultiReportGraph($id, $type = '') {
    // Get report information ready for generation of criteria count
    $condition = "WHERE report_id='$id'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'ooz_reportmanager_multi', array('bound_reports'), $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    $boundReportArray = explode('}-{', $row['bound_reports']);
    $i = 0;
    $condition = '';
    foreach ($boundReportArray as $reportID) {
        $condition .= ($i == 0) ? "WHERE report_id = '$reportID'" : " OR report_id = '$reportID'";
        $i++;
    }
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'ooz_reportmanager_reports', array('report_id', 'report_name', 'saved_searches'), $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $tableRows = '';
    while ($row = DB::fetchArray($result)) {
        $reportCriteriaArray = explode('}-{', $row['saved_searches']);
        $criteriaCountArray = buildReport($reportCriteriaArray);
        $graph = horizontalGraph($criteriaCountArray, '');
        $csvURL = Render::url(OOZ_REP_BASE_URL . '&subcontroller=app_oneorzeroreportmanager_manage&option=get_csv&id=' . $row['report_id'], APP_TXT_20, 'URL');
        $tableRows .= Render::tableData('', '', '', '', 'tdcHeadingBottomBorder', array($row['report_name'] . ' - ' . $csvURL), 'row');
        $tableRows .= Render::tableData('', '', '', '', '', array($graph), 'row');
    }
    $html = Render::table('100%', '0', '0', '0', '', $tableRows);
    define('OOZ_HEADING', APP_TXT_42);
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

/**
 * functin to get filter menu list
 */
function showFilterMenu() {
    $selectedValues = "Please Select";
    if (!empty($_GET['drpFilter'])) {
        $selectedValues = $_GET['drpFilter'];
    }

    $listValues['0'] = "";
    $listDisplayValues['0'] = "Please Select";
    $columnArray = array('Id', 'zone');
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'Zones', $columnArray);
    //echo $sql;
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    while ($row = DB::fetchArray($result)) {
        if ($_GET['id'] == 6214) {
            if ($row['zone'] == 'Alex' || $row['zone'] == 'Cairo') {
                $listValues[] = $row['Id'];
                $listDisplayValues[] = $row['zone'];
            }
        } elseif ($_GET['id'] == 4) { // remove SDM from IU
            if ($row['zone'] != 'SDM-Alex' && $row['zone'] != 'SDM-Cairo') {
                $listValues[] = $row['Id'];
                $listDisplayValues[] = $row['zone'];
            }
        } else {
            $listValues[] = $row['Id'];
            $listDisplayValues[] = $row['zone'];
        }
    }
    //echo $listValues['0']; die();
    return Render::menu('drpFilter', $listValues, $listDisplayValues, @$selectedValues, 'formField', '');
}

/*
 * function to get exchanges from data base
 */

function showExchangeMenu() {
    $selectedValues = "Please Select";
    $listValues['0'] = "";
    $listDisplayValues['0'] = "Please Select";
    if ($_GET['id'] == 6214)
        $condation = ' WHERE SDM="1" ';
    elseif ($_GET['id'] == 4)
        $condation = ' WHERE SDM="0" ';
    else
        $condation = '';
    $sql = "select POPId,POPName,Zone,pop_type from aims_Pops_Zone " . $condation . " ORDER BY POPName";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $tableRows = '';
    while ($row = DB::fetchArray($result)) {
        if ($row['pop_type'] == '2') {
            $type = '-FTTH';
        } else {
            $type = '';
        }
        $listValues[] = $row['POPId'];
        $listDisplayValues[] = $row['POPName'] . $type;
    }
    if ($_POST['drpExch'] == $row['POPId'])
        $selectedValues = $row['POPId'];
    if (($_GET['id'] == 4 OR $_GET['id'] == 4014 OR $_GET['id'] == 6214 OR $_GET['id'] == 14567 OR $_GET['id'] == 145671 OR $_GET['id'] == 5 OR $_GET['id'] == 66 OR $_GET['id'] == 6) AND ( $_GET['option'] == 'get_Data' OR $_GET['option'] == 'Maintenanc_Report')) {
        return Render::menu('drpExch[]', $listValues, $listDisplayValues, @$selectedValues, 'formField', 'multiple="multiple"');
    } else {
        return Render::menu('drpExch', $listValues, $listDisplayValues, @$selectedValues, 'formField', '');
    }
}

function getHours() {
    $selectedValues = '10';
    for ($k = '0'; $i < '3'; $i++) {
        for ($j = '0'; $j < '10'; $j++) {
            $listValues[$i . $j] = $i . $j;
            $listDisplayValues[$i . $j] = $i;
            $listDisplayValues[$i . $j] = $i . $j;
            if ($listValues[$i . $j] == '23') {
                break;
            }
        }
    }
    //echo $listDisplayValues[$i.$j]."<BR/>"; die();
    return Render::menu('hh', $listValues, $listDisplayValues, @$selectedValues, 'formField') . '&nbsp;' . "Hours" . '&nbsp;';
}

function getMinutes() {
    $listValues['0'] = '00';
    $listDisplayValues['0'] = '00';
    $listValues['1'] = '15';
    $listDisplayValues['1'] = '15';
    $listValues['2'] = '30';
    $listDisplayValues['2'] = '30';
    $listValues['3'] = '45';
    $listDisplayValues['3'] = '45';
    $$selectedValues = '00';
    return Render::menu('mm', $listValues, $listDisplayValues, @$selectedValues, 'formField') . '&nbsp;' . "Minutes";
}

function lastID($tableName, $columnName, $condition = '') {
    $sql = "SELECT MAX(" . $columnName . ") FROM " . $tableName . " " . $condition;
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    return $row[0];
}

function showMaintReport() {
    $id = $_GET['id'];
    // CR# 6214, 6480
    $settings = parse_ini_file('configuration/server_settings.php');
    // End of CR# 6214, 6480
    // Create form

    define('OOZ_HEADING', APP_TXT_50);

    $html = Render::startForm('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=Maintenanc_Report&id=' . $id, 'POST', 'reptform');
    // Show Query Option
    $class = Render::setOddEvenClass('', 'trc1', 'trc2');
    if ($_GET['id'] == 4) { // CR# 9263
        $tableRows = Render::tableData('', array('10%', '10%', '10%', '30%', '10%', '30%'), array('left', 'left', 'left', 'left', 'left', 'left'), '', $class, array('<strong>' . APP_TXT_45 . ':</strong>', showFilterMenu(), '<strong>' . APP_TXT_46 . ':</strong>', showExchangeMenu(), '<strong>Platform:</strong>', showPlatformMenu()), 'row');
    } elseif ($_GET['id'] == 4014) { // CR# 12479
        $tableRows = Render::tableData('', array('10%', '80%', '10%'), array('left', 'left', 'left'), '', $class, array('<strong>' . APP_TXT_46 . ':</strong>', showExchangeMenu()), 'row');
    } else {
        $tableRows = Render::tableData('', array('10%', '10%', '10%', '30%'), array('left', 'left', 'left', 'left'), '', $class, array('<strong>' . APP_TXT_45 . ':</strong>', showFilterMenu(), '<strong>' . APP_TXT_46 . ':</strong>', showExchangeMenu()), 'row');
    }
    $buttonArr[] = Render::formButton('submit', 'search', APP_TXT_48, 'formButton');
    $endForm = Render::endFormButtons($buttonArr);
    $tableRows .= Render::tableData('4', '', 'left', '', $class, array($endForm), 'row');
    $html .= Render::table('100%', '0', '5', '4', 'tcBorder', $tableRows);
    (empty($_POST['drpExch'])) ? $_POST['drpExch'] = '' : '';
    if (sizeof(array_filter($_POST['drpExch'])) == '0' and $_POST['drpFilter'] == '') {
        $html = Render::showResponse('No Change has been selected', Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=' . $id, OOZ_TXT_618, 'URL'));
    } else {

        $html .= Render::startForm('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=Update_Maintenanc_Report&id=' . $id, 'POST', 'updateR', 'updateR', '');
        $columns = " ,LastTextLog.log_text ";
        $exchangs = implode(',', $_POST['drpExch']);
        //if($_GET['id']!=4) CR# 11742
        if ($_GET['id'] == 6214) {
            $columns = " ,MAX(GTransfer.transfareDate) as GT,LastTextLog.log_text ";
        }
        //{
        //}
        /* else
          {
          $columns="";
          } */
        if ($_POST['drpFilter'] != '') {
            $reportLastTime = mysql_query(" SELECT last_update FROM aims_reports_schedule WHERE report_id=" . $_GET['id'] . " AND zone_id=" . $_POST['drpFilter']);
        }
        $sql = "SELECT items.item_id,items.custom_field_54 as Secondary_Mobile, custom_field_2 AS priority, custom_field_3 AS
          STATUS , custom_field_22 AS accNumber,custom_field_41 as ActivationDate,aims_IUgroup_update_count,aims_MVgroup_update_count,
          custom_field_25 AS dslphone, custom_field_31 AS dslexchng, custom_field_37 AS frame, custom_field_38 AS dslam, sla_date,
          custom_field_39 AS card,areacode, custom_field_40 AS port, custom_field_18 AS category,
          max( core_log.log_supportgroup_sequence ) , core_log.create_date as IUTdate" . $columns;
        if ($id == 14567) { //CR# 15747
            //$sql.=" , FCC.return_id ";
            $sql .= " , MAX(FCC.return_id) AS FCCID ";
        }
        $sql .= " FROM aims_items AS items";
        //if($_GET['id']!=4) // remove last log from all reports but visits Hassan 22/7/2014
        //{ CR# 11742
        $sql .= "  Left join aims_core_log as LastTextLog on items.lastLogId=LastTextLog.id ";
        //}
        $sql .= "  LEFT JOIN aims_core_log AS core_log ON items.item_id = core_log.item_id ";

        if ($id == 6214) {
            $sql .= " LEFT JOIN aims_item_group_transfare AS GTransfer ON core_log.item_id = GTransfer.item_id ";
        }

        if ($id == 14567) { //CR# 15747
            $sql .= "  LEFT JOIN aims_services_items AS FCC ON FCC.item_id=items.item_id ";
        }
        /* if($id==14567) //CR# 15747
          {
          $sql.="  LEFT JOIN (SELECT MAX(return_id) AS return_id,item_id FROM aims_services_items S WHERE  service_id in('3','6') GROUP BY item_id) AS FCC ON FCC.item_id=items.item_id ";
          } */

        if ($id == 4) {
            $sql .= " and core_log.support_group = 'IU Maintenance' ";
        } else if ($id == 5) {
            $sql .= " and  core_log.support_group = 'Maintenance Visits' ";
        } else if ($id == 66) {
            $sql .= " and  core_log.support_group = 'Maintenance Visits' ";
        } else if ($id == 6) {
            $sql .= " and  core_log.support_group = 'Maintenance Visits' ";
        } else if ($id == 4014) { // CR# 4014
            $sql .= " and  core_log.support_group = 'IU Maintenance' ";
        }

        //$client = new nusoap_client(MATRIXURL.'webservice/matrixInterface.php?wsdl', true);
        $condition = " where true ";
        //$condition= " WHERE ";
        if (sizeof(array_filter($_POST['drpExch'])) != '0') {
            $drpExch = $_POST['drpExch'];
            $selectedValue = 1;

            if ($id == 4) {
                $condition .= " AND custom_field_8 in ($exchangs) and items.group_security ='20' and (custom_field_3='Open' or custom_field_3='In Progress')  ";
            } else if ($id == 5) {
                $condition .= " AND custom_field_8 in ($exchangs) and items.group_security ='40' and (custom_field_3='Open' or custom_field_3='In Progress') ";
            } else if ($id == 66) {
                $condition .= " AND custom_field_8 in ($exchangs) and items.group_security ='40' and (custom_field_3='Re-Open' or custom_field_3='Pending Schedule') ";
            } else if ($id == 6) {
                $condition .= " AND custom_field_8 in ($exchangs) and items.group_security ='40' and (custom_field_3='Pending Maintenance Visit') ";
            }
            // CR# 4014
            elseif ($id == 4014) {
                $condition .= " AND custom_field_8 in ($exchangs) and items.group_security ='20' and (custom_field_3='Pending Fixing TE problem') ";
            }
            // CR# 4014
            elseif ($id == 6214) {
                $condition .= " AND custom_field_8 in ($exchangs) and items.group_security ='20' and (custom_field_3='Open' or custom_field_3='In Progress') ";
            }

            // CR# 14567
            elseif ($id == 14567) {
                $condition .= " AND custom_field_8 in ($exchangs) and items.group_security ='20' AND (custom_field_3='Pending FCC' or custom_field_3='Pending FCC Duplicated') ";
            } elseif ($id == 145671) {
                $condition .= " AND custom_field_8 in ($exchangs) and items.group_security ='20' AND custom_field_3='Returned From FCC' ";
            }
        } else if ($_POST['drpFilter'] != '') {//cairo
            if ($id != 145671) { // CR# 14609
                $condition .= " AND items.core_log_updated>='" . mysql_result($reportLastTime, 0, "last_update") . "' ";  // CR# 12479
            }
            $selectedValue = 1;
            $sql .= "LEFT JOIN aims_Pops_Zone ON POPId=custom_field_8 ";
            if ($id == 4) {
                $condition .= " and Zone='" . $_POST['drpFilter'] . "' AND items.group_security ='20' and (custom_field_3='Open' or custom_field_3='In Progress') AND SDM='0' ";
            }
            if ($id == 6214) {
                $condition .= " and Zone='" . $_POST['drpFilter'] . "' AND items.group_security ='20' and (custom_field_3='Open' or custom_field_3='In Progress') AND SDM='1' ";
            } else if ($id == 5) {
                $condition .= " and Zone='" . $_POST['drpFilter'] . "' AND items.group_security ='40' and (custom_field_3='Open' or custom_field_3='In Progress') ";
            } else if ($id == 66) {
                $condition .= " and Zone='" . $_POST['drpFilter'] . "' AND items.group_security ='40' and (custom_field_3='Re-Open' or custom_field_3='Pending Schedule') ";
            } else if ($id == 6) {
                $condition .= " and Zone='" . $_POST['drpFilter'] . "' AND items.group_security ='40' and (custom_field_3='Pending Maintenance Visit') ";
            } else if ($id == 4014) { // CR# 4014
                $condition .= " and Zone='" . $_POST['drpFilter'] . "' AND items.group_security ='20' and (custom_field_3='Pending Fixing TE problem') ";
                //$limit=' LIMIT 100';
            } else if ($id == 145671) { // CR# 145671
                $condition .= " and Zone='" . $_POST['drpFilter'] . "' AND items.group_security ='20' and (custom_field_3='Returned From FCC') ";
                //$limit=' LIMIT 100';
            } else if ($id == 14567) { // CR# 14567
                $condition .= " and Zone='" . $_POST['drpFilter'] . "' AND items.group_security ='20' and (custom_field_3='Pending FCC' or custom_field_3='Pending FCC Duplicated') ";
                //$limit=' LIMIT 100';
            }
        }

        if ($id == 4 && $_POST['platform'] != '') {
            $condition .= "AND custom_field_19='" . $_POST['platform'] . "'";
        }

        /* if($_POST['sortBy']=='')
          {
          $sortBy='items.item_id';// CR# 9990
          //$sortBy='items.custom_field_31'; // CR# 9472
          }
          else
          {
          if($_POST['sortBy']=='IUTdate')
          {
          $sortBy='core_log.create_date';
          }
          else
          {
          $sortBy='items.'.$_POST['sortBy'];
          }
          }
          if($_POST['sortWay']=='' or $_POST['sortWay']=='ASC' )
          {
          $sortWay='DESC';
          }
          else
          {
          $sortWay='ASC';
          } */

        //$condition .= " GROUP BY items.item_id  order by ".$sortBy.' '.$sortWay;
        $condition .= " GROUP BY items.item_id  ORDER BY items.item_id DESC"; // CR# 9990
        //$condition .= "AND aims_IUgroup_update_time <'".$etime."'  GROUP BY core_log.item_id  order by ".$sortBy.' '.$sortWay;

        $sql = $sql . $condition;
        //echo $sql;
        //die;
        $sqlExport = str_replace(",LastTextLog.log_text", " ", $sql); //CR# 4728, remove log text from excel file
        if ($_GET['id'] == 5) // Maintenance visit
            $sqlExport = str_replace(",aims_IUgroup_update_count", " ", $sqlExport); //CR# 6104, remove IU from excel file
        else
            $sqlExport = str_replace(",aims_MVgroup_update_count", " ", $sqlExport); //CR# 6104, remove MVgroup from excel file

        $sqlExport = str_replace("max( core_log.log_supportgroup_sequence ) ,", " ", $sqlExport); //CR# 6104, remove log_supportgroup_sequence from excel file
        $sqlExport = str_replace(" core_log.create_date", " FROM_UNIXTIME(core_log.create_date) ", $sqlExport); //CR# 6104, fix date fromat from excel file
        $_SESSION['SQL'] = $sqlExport; // CR# 3039
        //echo die($_SESSION['SQL']);
        //echo '<br>*****************************<br>'.$_SESSION['SQL'].'<br>******************<br>';
        // CR# 6104
        $exportTitleArray = array('Ticket Number', 'Secondary Mobile', 'Priority', 'Status', 'Account Number', 'Activation Date', 'IU Count', 'ADSL Phone', 'Exchange', 'Frame', 'DSLAM', 'Card', 'Area Code', 'Port', 'Category', 'Transfer Date');
        if ($id == 14567) // CR# 15747
            array_push($exportTitleArray, 'FCC ID');
        $_SESSION['exportTitle'] = $exportTitleArray;

        //DB::saveQueries($sql);
        $drpFilter = $_POST['drpFilter'];
        if ($selectedValue == 1) {
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            $totalTicktes = DB::numRows($result);
            $updateRows = Render::tableData('', array('1%', '99%'), 'center', '', 'tdcHeadingBottomBorder', array('<strong>' . APP_TXT_53 . ':</strong>'), 'row');
            $html .= Render::table('100%', '0', '5', '0', '', $updateRows);

            $cellda[] = Render::languageAlias('APP_TXT_60', 'APP_TXT_60') . ":&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" . showGroupMenu();
            $cellda[] = Render::languageAlias('APP_TXT_54', 'APP_TXT_54') . "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" . showStatusMenu();
            $class = Render::setOddEvenClass('', 'trc1', 'trc2');
            $tRow1 = Render::tableData('', array('30%', '60%'), 'left', $class, '', $cellda, 'row', '', 'ticketId');
            $html .= Render::table('100%', '0', '5', '5', '', $tRow1);
            unset($cellda);
            $cellda[] = Render::languageAlias('APP_TXT_55', 'APP_TXT_55') . ":&#160;&#160;&#160;" . showSupporterMenu();
            $cellda[] = Render::languageAlias('APP_TXT_56', 'APP_TXT_56') . ":&nbsp;&nbsp;" . Render::textBox('comment', '', OOZ_SET_FORM_FIELD_WIDTH, 'formField"  id = "comment');
            $tRow2 = Render::tableData('', array('30%', '60%'), 'left', $class, '', $cellda, 'row', '', 'ticketId');
            $html .= Render::table('100%', '0', '5', '5', '', $tRow2);
            unset($cellda);

            $cellda[] = Render::languageAlias('APP_TXT_64', 'APP_TXT_64') . ":&#160;&#160;&#160;" . showTechniciansList();
            $tRow3 = Render::tableData('2', array('30%', '60%'), 'left', $class, '', $cellda, 'row', '', 'ticketId');
            $html .= Render::table('100%', '0', '5', '5', '', $tRow3);
            unset($cellda);




            $show = Render::url('#', OOZ_TXT_373, 'URL', '', 'onclick="showRow(\'ticketId\');return false;"');
            $hide = Render::url('#', OOZ_TXT_374, 'URL', '', 'onclick="hideRow(\'ticketId\');return false;"');
            $TitleRows = Render::tableData(count($totalTicktes), '', 'left', '', 'tdcHeadingBottomBorder', array(APP_TXT_51 . ' : ' . $totalTicktes . ' (' . $show . '\\' . $hide . ' ' . Tickets . ')'), 'row');
            $html .= Render::table('100%', '0', '0', '0', '', $TitleRows);



            $tableHeadings = array(
                //Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_22\'; document.repform.submit()" class="URL"><strong>' .Render::languageAlias('OOZ_LA_317', 'OOZ_TXT_317'). '</strong></a>', $_SESSION['access_role_id'], 4),
                Render::secureReturn('<strong>' . Render::languageAlias('OOZ_LA_317', 'OOZ_TXT_317') . '</strong>', $_SESSION['access_role_id'], 4), // CR# 9990
                //Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'IUTdate\'; document.repform.submit()" class="URL"><strong>Transfer date</strong></a>', $_SESSION['access_role_id'], 4),
                Render::secureReturn('<strong>Transfer date</strong>', $_SESSION['access_role_id'], 4), //CR# 9990
                //Render::secureReturn('<strong>Last Transfer</strong>', $_SESSION['access_role_id'], 4),
                //Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_25\'; document.repform.submit()" class="URL"><strong>' .Render::languageAlias('OOZ_LA_318', 'OOZ_TXT_318'). '</strong></a>', $_SESSION['access_role_id'], 4),
                Render::secureReturn('<strong>' . Render::languageAlias('OOZ_LA_318', 'OOZ_TXT_318') . '</strong>', $_SESSION['access_role_id'], 4), //CR# 9990
                'Area Code',
                //Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_31\'; document.repform.submit()" class="URL"><strong>' .Render::languageAlias('OOZ_LA_319', 'OOZ_TXT_319'). '</strong></a>', $_SESSION['access_role_id'], 4),
                Render::secureReturn('<strong>' . Render::languageAlias('OOZ_LA_319', 'OOZ_TXT_319') . '</strong>', $_SESSION['access_role_id'], 4), // CR# 9990
                'Secondary Mobile',
                //Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_37\'; document.repform.submit()" class="URL"><strong>' .Render::languageAlias('OOZ_LA_320', 'OOZ_TXT_320'). '</strong></a>', $_SESSION['access_role_id'], 4),
                Render::secureReturn('<strong>' . Render::languageAlias('OOZ_LA_320', 'OOZ_TXT_320') . '</strong>', $_SESSION['access_role_id'], 4), // CR# 9990
                //Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_38\'; document.repform.submit()" class="URL"><strong>' .Render::languageAlias('OOZ_LA_321', 'OOZ_TXT_321'). '</strong></a>', $_SESSION['access_role_id'], 4),
                Render::secureReturn('<strong>' . Render::languageAlias('OOZ_LA_321', 'OOZ_TXT_321') . '</strong>', $_SESSION['access_role_id'], 4), //CR #9990
                //Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_39\'; document.repform.submit()" class="URL"><strong>' .Render::languageAlias('OOZ_LA_322', 'OOZ_TXT_322'). '</strong></a>', $_SESSION['access_role_id'], 4),
                Render::secureReturn('<strong>' . Render::languageAlias('OOZ_LA_322', 'OOZ_TXT_322') . '</strong>', $_SESSION['access_role_id'], 4), //CR #9990
                //Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_40\'; document.repform.submit()" class="URL"><strong>' .Render::languageAlias('OOZ_LA_323', 'OOZ_TXT_323'). '</strong></a>', $_SESSION['access_role_id'], 4),
                Render::secureReturn('<strong>' . Render::languageAlias('OOZ_LA_323', 'OOZ_TXT_323') . '</strong>', $_SESSION['access_role_id'], 4), // CR# 9990
                //Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_18\'; document.repform.submit()" class="URL"><strong>' .Render::languageAlias('OOZ_LA_324', 'OOZ_TXT_324'). '</strong></a>', $_SESSION['access_role_id'], 4),
                Render::secureReturn('<strong>' . Render::languageAlias('OOZ_LA_324', 'OOZ_TXT_324') . '</strong>', $_SESSION['access_role_id'], 4), // CR# 9990
                //Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'item_id\'; document.repform.submit()" class="URL"><strong>' .Render::languageAlias('OOZ_LA_325', 'OOZ_TXT_325'). '</strong></a>', $_SESSION['access_role_id'], 4),
                Render::secureReturn('<strong>' . Render::languageAlias('OOZ_LA_325', 'OOZ_TXT_325') . '</strong>', $_SESSION['access_role_id'], 4), // CR# 9990
                //Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'Subscription\'; document.repform.submit()" class="URL"><strong>' .Render::languageAlias('OOZ_LA_326', 'OOZ_TXT_326'). '</strong></a>', $_SESSION['access_role_id'], 4),
                Render::secureReturn('<strong>' . Render::languageAlias('OOZ_LA_326', 'OOZ_TXT_326') . '</strong>', $_SESSION['access_role_id'], 4), // CR# 9990
                'Activation Date',
                Render::languageAlias('OOZ_LA_327', 'OOZ_TXT_327'),
                Render::languageAlias('OOZ_LA_328', 'OOZ_TXT_328'),
                Render::languageAlias('OOZ_LA_329', 'OOZ_TXT_329')
            );
            if ($id == 4 || $id == 6214) {
                $tableHeadings['deadline'] = 'deadline';
            }
            if ($id == 14567) { //CR# 15747
                $inserted = array(Render::languageAlias('OOZ_LA_330', 'OOZ_TXT_330'));
                array_splice($tableHeadings, 12, 0, $inserted); // splice in at position 3
            }

            $tableRows = Render::tableData('', '', 'left', 'tdcHeading', '', $tableHeadings, 'row');


            $i = 0;
            if (DB::numRows($result) > 0) {
                while ($row = DB::fetchArray($result)) {
                    $logEntry = (OOZ_SET_LOG_ENTRY == 'yes') ? '&log_entry=yes' : '';
                    $itemID = stripslashes(stripslashes($row['item_id']));
                    if ($row['priority'] == 'Critical') { // important for performance
                        ($_GET['id'] == 4 || $_GET['id'] == 4014 || $_GET['id'] == 6214) ? $toGroupID = 20 : $toGroupID = 40;
                        $cellData[] = checkVIPItems($itemID, $toGroupID) . ' ' . $row['accNumber'];
                    } else {
                        $cellData[] = $row['accNumber'];
                    }
                    if ($_GET['id'] == 6214) {
                        $createdTime = date("d-m-Y H:i:s", $row['GT']);
                    } else {
                        $createdTime = date("d-m-Y H:i:s", $row['IUTdate']);
                    }
                    $cellData[] = $createdTime;
                    ///// CR# 3061
                    /* $sqlLasttransfer="SELECT item_id, FROM_UNIXTIME( create_date) AS lastTransferData, support_group FROM aims_core_log WHERE item_id= ".$row['item_id']." AND support_group='IU Maintenance' ORDER BY lastTransferData DESC LIMIT 1";
                      $resultLasttransfer = DB::query($sqlLasttransfer, DSN, OOZ_SET_SHOW_SQL);
                      $rowLasttransfer = DB::fetchArray($resultLasttransfer);
                      $lastTransfer = $rowLasttransfer['lastTransferData'];
                      $cellData[] = $lastTransfer; */
                    ////////////////////////
                    $cellData[] = $row['dslphone'];
                    $cellData[] = $row['areacode'];
                    $cellData[] = $row['dslexchng'];
                    $cellData[] = $row['Secondary_Mobile'];
                    $cellData[] = $row['frame'];
                    $cellData[] = $row['dslam'];
                    $cellData[] = $row['card'];
                    $cellData[] = $row['port'];
                    $cellData[] = $row['category'];
//                  $cellData[] = Render::url('index.php?controller=item_management_main&subcontroller=item_management_manage&option=show_item&item_id=' . $itemID. $logEntry,$row['item_id'], 'URL');
                    $cellData[] = Render::url('new/index.php/tickets/edit_ticket?ticket_id=' . $itemID, $row['item_id'], 'URL');
                    if ($id == 14567) //CR# 15747
                        $cellData[] = $row['FCCID'];
                    if ($id == 4 || $id == 14567) {
                        $cellData[] = $row['aims_IUgroup_update_count'];
                    } else if ($id == 5 || $id == 66 || $id == 6) {
                        $cellData[] = $row['aims_MVgroup_update_count'];
                    }
                    // CR# 4014, CR# 6214
                    else if ($id == 4014 || $id == 6214) {
                        $cellData[] = $row['aims_IUgroup_update_count'];
                    }
                    $cellData[] = $row['ActivationDate'];
                    $cellData[] = $row['priority'];

                    $cellData[] = $row['log_text'] . ' ' . getLogEntry($row['item_id'], $row['accNumber']);
                    $cellData[] = Render::checkBox('action[]', $row['item_id'], '', 'formField" id="action[]" "');
                    if ($id == 4 || $id == 6214) {
                        if ($row['sla_date'] == '0' OR $row['sla_date'] == NULL) {
                            $cellData[] = '';
                        } else {
                            $cellData[] = date("Y-m-d  h:m:s", $row['sla_date']);
                        }
                    }
                    $class = Render::setOddEvenClass($i, 'trc1', 'trc2');
                    $tableRows .= Render::tableData('', '', 'left', $class, '', $cellData, 'row', 'style="display:visible;"', 'ticketId');

                    //echo $row[0];die();
                    unset($cellData);
                }
                $html .= Render::table('100%', '0', '5', '0', 'sortable', $tableRows);
                // java script to redirect to another controller for updating purpose
                $buttonArray[] = Render::formButton('submit', 'submit_button', APP_TXT_57, 'formButton', 'onClick="javascript:return confirm(\'' . OOZ_TXT_448 . '\')"');
                $buttonArray[] = Render::formButton('button', 'export', APP_TXT_49, 'formButton', 'onclick=window.open(\'exportExcel.php\')');
                $endFormButtons = Render::endFormButtons($buttonArray);
                $buttonRow = Render::tableData('', array('50%'), array('left'), $class, $class, array($endFormButtons), 'row');
                $html .= Render::table('100%', '0', '5', '5', '', $buttonRow);
                $html .= Render::startForm('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=Maintenanc_Report&id=' . $id, 'POST', 'repform', 'repform', '');
                $html .= Render::hiddenField('drpFilter', $_POST['drpFilter']);
                $html .= Render::hiddenField('drpExch', $_POST['drpExch']);
                $html .= Render::hiddenField('sortWay', $sortWay);
                $html .= Render::hiddenField('sortBy', $sortBy);
                $endFormButtons = Render::endFormButtons(array());
                $buttonRow = Render::tableData('', array('50%'), array('left'), $class, $class, array($endFormButtons), 'row');
                $html .= Render::table('100%', '0', '5', '5', '', $buttonRow);
            } else {
                $tableRows = Render::tableData('', '', 'left', '', 'tdcHeadingBottomBorder', array('<strong>' . APP_TXT_52 . '</strong>', ''), 'row');
                $html .= Render::table('100%', '0', '0', '0', '', $tableRows);
            }
        } else {
            $html = Render::showResponse('No Change has been selected', Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=' . $id, OOZ_TXT_618, 'URL'));
        }
    }
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions_center', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function bulkUpdate() {
    $id = $_GET['id'];
	if($id == '6' OR $id == '7' OR $id == '8' OR $id == '9' OR $id == '10' OR $id == '11' OR $id == '19' OR $id == '20' OR $id == '412' OR $id == '680')
	{
    define('OOZ_HEADING', 'Update Bulk');
    $html .= Render::startForm('index.php', 'GET', 'searchForm', 'searchForm', '');
    $updateRows = Render::tableData('', array('1%', '99%'), array('left', 'left'), '', array('section-title', 'tdformIndent'), array('<strong><div><span>Filter By:</span></div></strong>'), 'row');
    $html .= Render::table('100%', '0', '5', '0', '', $updateRows);


    $cellda[] = "Maneger:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" . showManagerMenu($id);
    $cellda[] = Render::languageAlias('APP_TXT_54', 'APP_TXT_54') . "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" . showStatusMenu();
    if ($id == '680') {
        $cellda[] = "Filter By:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" . showFilterMenu();
    }
    $cellda[] = Render::languageAlias('APP_TXT_46', 'APP_TXT_46') . "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" . showExchangeMenu();
    $class = Render::setOddEvenClass('', 'trc1', 'trc2');
    $tRow1 = Render::tableData('', array('30%', '30%', '30%'), 'left', $class, '', $cellda, 'row', '', 'ticketId');
    $html .= Render::table('100%', '0', '5', '5', '', $tRow1);
    unset($cellda);
    //$cellda[] ="time transferred to Group after:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" .showDateMenu($id);
    $cellda[] = "Product:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" . showPlatformMenu();
    $cellda[] = "Category:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" . showCategoryMenu();
    //<strong> :</strong>',Render::menu('platform' ,$platName,$platName,'', 'formField',' id="platform" onchange="loadProblem()"')
    $cellda[] = "On Call:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" . showOnCallMenu();
    if ($id == 6 || $id == 19 || $id == 680 || $id == 9 || $id == 10) {
        $cellda[] = "Area Code:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" . showAreaCodeMenu();
        $cellda[] = "Ticket priority:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" . showTicketpriorityMenu();
    }
    if ($id == 7) {
        $cellda[] = "NOC Category:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" . showNocCategoryMenu();
    }
    $class = Render::setOddEvenClass('', 'trc1', 'trc2');
    $tRow1 = Render::tableData('', array('30%', '30%', '40%'), 'left', $class, '', $cellda, 'row', '', 'ticketId');
    $html .= Render::table('100%', '0', '5', '5', '', $tRow1);
    $html .= Render::hiddenField('controller', $_GET['controller']);
    $html .= Render::hiddenField('subcontroller', $_GET['subcontroller']);
    $html .= Render::hiddenField('option', $_GET['option']);
    $html .= Render::hiddenField('id', $id);

    // populate list of categories by Hasasn
    $columnArray = array('menu_value', 'sub_menu_values');
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values where custom_field_id= 19 ORDER BY menu_value ASC', $columnArray);
    //echo $sql;
    DB::saveQueries($sql);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    //while ($row = DB::fetchArray($result)){
    //$problemValue[$row['menu_value']] = explode(',',$row['sub_menu_values']);
    //}
    $i = 0;
    while ($row = DB::fetchArray($result)) {
        $platName[] = $row['menu_value'];
        $problemValue[$row['menu_value']] = explode(',', $row['sub_menu_values']);
        $i++;
    }
    //print_r($problemValue);
    // end of the list
    // run a js code to re-populate the category list by Hassan
    $html .= "<script>
    function loadCategory()
    {
        selecteValue=document.getElementById('platform').options[document.getElementById('platform').selectedIndex].value;
        for(j=document.getElementById('Category').options.length-1;j>=0;j--)
            {
            document.getElementById('Category').remove(j);
            };
            ";
    $html .= "
                        var optn = document.createElement('OPTION');
                        optn.text = 'Please Select';
                        optn.value = '';
                        document.getElementById('Category').options.add(optn);";

    foreach ($platName as $plat) {
        $html .= " if (selecteValue=='" . $plat . "'){";
        foreach ($problemValue[$plat] as $val) {
            $html .= "
                        var optn = document.createElement('OPTION');
                        optn.text = '" . $val . "';
                        optn.value = '" . $val . "';
                        document.getElementById('Category').options.add(optn);
                        if ('" . $val . "'=='" . $_GET['Category'] . "')
                         optn.selected='selected';
                        ";
        }

        $html .= "}";
    }

    $html .= "
    }
    loadCategory();
    </script>";
    // the end
    unset($cellda);
    $html .= Render::table('100%', '0', '5', '0', '', $tableRows);
    $buttonArray[] = Render::formButton('submit', 'submit_button', "Get Data", 'formButton', '');
    $endFormButtons = Render::endFormButtons($buttonArray);
    $buttonRow = Render::tableData('', array('50%'), array('left'), $class, $class, array($endFormButtons), 'row');
    $html .= Render::table('100%', '0', '5', '5', '', $buttonRow);
    unset($buttonArray);


    $html .= Render::startForm('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=Update_bulkUpdate&id=' . $id, 'POST', 'updateR', 'updateR', '');
    if ($id == 6 || $id == 19) {
        $sql = "SELECT items.item_title,custom_field_19,items.item_id,if(custom_field_35 like '%:%' OR custom_field_35 IS NULL OR custom_field_35 = '', custom_field_35, from_unixtime(custom_field_35,'%Y-%m-%d %r')) as follow_up,aims_users.user_name as creator ,from_unixtime(MAX(core_log.create_date)) as TransferDate, aims_users1.user_name as manager, custom_field_2 AS priority, custom_field_3 AS
          STATUS , custom_field_22 AS subref, custom_field_10 AS OnCall,custom_field_37 AS frame, custom_field_38 AS dslam, custom_field_39 AS card, custom_field_40 AS port, sla_date, custom_field_18 AS category, max( `log_supportgroup_sequence` )
          FROM aims_items AS items
          ";

        $exportTitleArray = array('Title', 'Platform', 'Id', 'Need follow up', 'Creator', 'Transfer Date', 'Manager', 'priority', 'Status', 'subref', 'OnCall', 'Dsl Exchange', 'Frame', 'Dslam', 'Card', 'Port', 'Sla date', 'Category', 'MAX(`log_supportgroup_sequence`)');
    }elseif ($id==7) {
		
        $sql = "SELECT items.item_title,custom_field_19,items.item_id,aims_users.user_name as creator ,from_unixtime(MAX(core_log.create_date)) as TransferDate,aims_users1.user_name as manager, custom_field_2 AS priority, custom_field_3 AS
          STATUS , custom_field_22 AS subref, custom_field_31 AS dslexchng, custom_field_37 AS frame, custom_field_38 AS dslam, custom_field_39 AS card, custom_field_40 AS port, sla_date, custom_field_18 AS category, max( `log_supportgroup_sequence` ),msan_hostname as `MSAN Hostname`,msan_tedata_ip as `MSAN IP`,custom_field_38 as `MSAN Code`
          FROM aims_items AS items
          ";
        $exportTitleArray = array('Title', 'Platform', 'Id', 'Creator', 'Transfer Date', 'Manager', 'priority', 'Status', 'subref', 'Dsl Exchange', 'Frame', 'Dslam', 'Card', 'Port', 'Sla date', 'Category', 'MAX(`log_supportgroup_sequence`)','MSAN Hostname','MSAN IP','MSAN Code');
    }elseif ($id == 680) {

        $sql = "SELECT items.item_title,custom_field_19,items.item_id,aims_users.user_name as creator ,from_unixtime(MAX(core_log.create_date)) as TransferDate,aims_users1.user_name as manager, custom_field_2 AS priority, custom_field_3 AS
          STATUS , custom_field_22 AS subref, items.custom_field_54, items.areacode, custom_field_25 AS dslphone, custom_field_31 AS dslexchng, custom_field_37 AS frame, custom_field_38 AS dslam, custom_field_39 AS card, custom_field_40 AS port, sla_date, custom_field_18 AS category,(SELECT `return_id` FROM `aims_services_items` WHERE `item_id` = items.item_id AND `service_id` = '3' ORDER BY `id` DESC LIMIT 1) as FCC_id, max( `log_supportgroup_sequence` )
          FROM aims_items AS items
          ";
        $exportTitleArray = array('Title', 'Platform', 'Id', 'Creator', 'Transfer Date', 'Manager', 'priority', 'Status', 'subref', 'Dsl Exchange', 'Frame', 'Dslam', 'Card', 'Port', 'Sla date', 'Category', 'FCC Ticket ID', 'MAX(`log_supportgroup_sequence`)');
    } else {
        $sql = "SELECT items.item_title,custom_field_19,items.item_id,aims_users.user_name as creator ,from_unixtime(MAX(core_log.create_date)) as TransferDate,aims_users1.user_name as manager, custom_field_2 AS priority, custom_field_3 AS
          STATUS , custom_field_22 AS subref, custom_field_31 AS dslexchng, custom_field_37 AS frame, custom_field_38 AS dslam, custom_field_39 AS card, custom_field_40 AS port, sla_date, custom_field_18 AS category, max( `log_supportgroup_sequence` )
          FROM aims_items AS items
          ";
        $exportTitleArray = array('Title', 'Platform', 'Id', 'Creator', 'Transfer Date', 'Manager', 'priority', 'Status', 'subref', 'Dsl Exchange', 'Frame', 'Dslam', 'Card', 'Port', 'Sla date', 'Category', 'MAX(`log_supportgroup_sequence`)');
    }

    if ($id == 6) {
        $condition = " LEFT JOIN aims_core_log AS core_log ON items.item_id = core_log.item_id and core_log.support_group='CC Second Level Support'
          LEFT JOIN aims_users ON items.creator_security= aims_users.user_id
          LEFT JOIN aims_users as aims_users1 ON items.user_security= aims_users1.user_id
          WHERE  items.group_security ='31'";
        $condGroupCount = " Where toGroupId=31 ";
    } else if ($id == 9) {
        $condition = " LEFT JOIN aims_core_log AS core_log ON items.item_id = core_log.item_id and core_log.support_group='MCU Field Support'
          LEFT JOIN aims_users ON items.creator_security= aims_users.user_id
          LEFT JOIN aims_users as aims_users1 ON items.user_security= aims_users1.user_id
          WHERE  items.group_security ='3'";
        $condGroupCount = " Where toGroupId=3 ";
    } else if ($id == 10) {
        $condition = " LEFT JOIN aims_core_log AS core_log ON items.item_id = core_log.item_id and core_log.support_group='MCU Call Center'
          LEFT JOIN aims_users ON items.creator_security= aims_users.user_id
          LEFT JOIN aims_users as aims_users1 ON items.user_security= aims_users1.user_id
          WHERE  items.group_security ='2'";
        $condGroupCount = " Where toGroupId=2 ";
    } else if ($id == 680) {
        $condition = " LEFT JOIN aims_core_log AS core_log ON items.item_id = core_log.item_id
          LEFT JOIN aims_users ON items.creator_security= aims_users.user_id
          LEFT JOIN aims_users as aims_users1 ON items.user_security= aims_users1.user_id
          LEFT JOIN aims_Pops_Zone as apz ON apz.POPId = items.custom_field_8
          WHERE  items.group_security ='416'";
        $condGroupCount = " Where toGroupId=416 ";
    } else if ($id == 7) {
        /* $sql = "SELECT items.item_title,custom_field_19,items.item_id,aims_users.user_name as creator ,from_unixtime(MAX(core_log.create_date)) as TransferDate,aims_users1.user_name as manager, custom_field_2 AS priority, custom_field_3 AS
          STATUS , custom_field_22 AS subref, custom_field_25 AS dslphone,custom_field_31 AS dslexchng, custom_field_37 AS frame, custom_field_38 AS dslam, custom_field_39 AS card, custom_field_40 AS port,sla_date, custom_field_18 AS category, max( `log_supportgroup_sequence` ), COUNT(aigt.id) AS transCount
          FROM aims_items AS items
          "; CR#15489 */
        $condition = " LEFT JOIN aims_core_log AS core_log ON items.item_id = core_log.item_id and core_log.support_group='NOC'
          LEFT JOIN aims_users ON items.creator_security= aims_users.user_id
          LEFT JOIN aims_users as aims_users1 ON items.user_security= aims_users1.user_id
          WHERE custom_field_3<>'closed' and custom_field_3<>'Closed Successfully' and items.group_security ='4' ";
        //CR#15489 LEFT JOIN aims_item_group_transfare AS aigt ON aigt.item_id = items.item_id
        $condGroupCount = " Where toGroupId=4 ";
    } else if ($id == 8) {
        $condition = " LEFT JOIN aims_core_log AS core_log ON items.item_id = core_log.item_id and  core_log.support_group='Installation - Operations'
          LEFT JOIN aims_users ON items.creator_security= aims_users.user_id
          LEFT JOIN aims_users as aims_users1 ON items.user_security= aims_users1.user_id
          WHERE  items.group_security ='39' ";
        $condGroupCount = " Where toGroupId=39 ";
    } else if ($id == 19) {
        $condition = " LEFT JOIN aims_core_log AS core_log ON items.item_id = core_log.item_id and  core_log.support_group='CC-Follow up'
          LEFT JOIN aims_users ON items.creator_security= aims_users.user_id
          LEFT JOIN aims_users as aims_users1 ON items.user_security= aims_users1.user_id
          WHERE  items.group_security ='49' ";
        $condGroupCount = " Where toGroupId=49 ";
    } else if ($id == 20) {
        $condition = " LEFT JOIN aims_core_log AS core_log ON items.item_id = core_log.item_id and  core_log.support_group='Business Technical Support'
          LEFT JOIN aims_users ON items.creator_security= aims_users.user_id
          LEFT JOIN aims_users as aims_users1 ON items.user_security= aims_users1.user_id
          WHERE items.group_security ='33' ";
        $condGroupCount = " Where toGroupId=33";
    } else if ($id == 11) {
        $condition = " LEFT JOIN aims_core_log AS core_log ON items.item_id = core_log.item_id and  core_log.support_group='CC-Online Support'
          LEFT JOIN aims_users ON items.creator_security= aims_users.user_id
          LEFT JOIN aims_users as aims_users1 ON items.user_security= aims_users1.user_id
          WHERE  items.group_security ='407'";
        $condGroupCount = " Where toGroupId=407";
    } else if ($id == SSPGroupID) { // SSP
        $condition = " LEFT JOIN aims_core_log AS core_log ON items.item_id = core_log.item_id and  core_log.support_group='SSP- Supporter Group'
          LEFT JOIN aims_users ON items.creator_security= aims_users.user_id
          LEFT JOIN aims_users as aims_users1 ON items.user_security= aims_users1.user_id
          WHERE  items.group_security ='" . SSPGroupID . "'";
        $condGroupCount = " Where toGroupId=" . SSPGroupID;
    }
    //$result = DB::query($sqlCount, DSN, OOZ_SET_SHOW_SQL);
    ////////////////// CR#1331& 1501/////////////////////
    if ($_GET['status'] == '') {
        if ($_GET['id'] != 7) {// All but NOC
            $condition .= " and items.custom_field_3 ='Open'";
        }
    }

    ////////////////// End of CR#1331& 1501/////////////////////
    if ($_GET['managerId'] != '') {
        $condition .= " and items.user_security ='" . $_GET['managerId'] . "'";
    }
    if ($_GET['status'] != '') {
        $condition .= " and items.custom_field_3 ='" . $_GET['status'] . "'";
    }
    if ($_GET['drpExch'] != '') {
        $condition .= " and items.custom_field_8 ='" . $_GET['drpExch'] . "'";
    }
    if ($_GET['Category'] != '') {
        $condition .= " and items.custom_field_18 ='" . $_GET['Category'] . "'";
    }
    if ($_GET['onCall'] != '') {
        $condition .= " and items.custom_field_10 ='" . $_GET['onCall'] . "'";
    }
    if ($_GET['drpFilter'] != '' and $id == '680') {
        $condition .= " and apz.Zone ='" . $_GET['drpFilter'] . "'";
    }
    if ($_GET['areacode'] != '') {
        $condition .= " and items.areacode ='" . $_GET['areacode'] . "'";
    }
    if ($_GET['id'] == 19 OR $_GET['id'] == 6) {
        if ($_GET['Ticketpriority'] != '') {
            $condition .= " and items.custom_field_2 ='" . $_GET['Ticketpriority'] . "'";
        }
        // else
        //$condition .= " and items.custom_field_2 ='Critical'";
    }

    if ($_GET['id'] == 7) {
        if ($_GET['noc_category'] != '') {
            $condition .= " and items.custom_field_66 ='" . $_GET['noc_category'] . "'";
        }
    }
    if ($_GET['platform'] != '') {
        $condition .= " and items.custom_field_19 ='" . $_GET['platform'] . "'";
    }

    if ($_POST['sortWay'] == '' or $_POST['sortWay'] == 'DESC') {
        $sortWay = 'ASC';
    } else {
        $sortWay = 'DESC';
    }

    if ($_POST['sortBy'] == '') {
        /* CR#15489 if($id == 7){
          $sortBy='custom_field_19 DESC , transCount DESC, TransferDate ASC';
          } else { */
        $sortBy = 'custom_field_19 DESC ,TransferDate ASC';
        //}
    } else {
        //CR# 3662
        if ($_POST['sortBy'] == 'TransferDate') {
            $sortBy = 'TransferDate ' . $sortWay;
        } else {
            $sortBy = 'items.' . $_POST['sortBy'] . ' ' . $sortWay;
        }
    }
    /* CR#15489 if($id == 7){
      $condition .= " GROUP BY core_log.item_id, aigt.item_id order by ".$sortBy;
      } else { */
    $condition .= " GROUP BY items.item_id  order by " . $sortBy;
    //}
    $sql = $sql . $condition;
	//echo $sql;
	
    DB::saveQueries($sql);

    $_SESSION['SQL'] = $sql;
    $_SESSION['exportTitle'] = $exportTitleArray;
    //echo $_SESSION['SQL'];
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $totalTicktes = DB::numRows($result);

    $updateRows = Render::tableData('', array('1%', '99%'), array('left', 'left'), '', array('section-title', 'tdformIndent'), array('<div><span>' . APP_TXT_53 . ':</span></div>'), 'row');
    $html .= Render::table('100%', '0', '5', '0', '', $updateRows);
    $cellda[] = Render::languageAlias('APP_TXT_60', 'APP_TXT_60') . ":&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" . showGroupMenu();
    $cellda[] = Render::languageAlias('APP_TXT_54', 'APP_TXT_54') . "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" . showStatusMenu();
    $class = Render::setOddEvenClass('', 'trc1', 'trc2');
    $tRow1 = Render::tableData('', array('30%', '60%'), 'left', $class, '', $cellda, 'row', '', 'ticketId');
    $html .= Render::table('100%', '0', '5', '5', '', $tRow1);
    unset($cellda);

    $cellda[] = Render::languageAlias('APP_TXT_56', 'APP_TXT_56') . ":&nbsp;&nbsp;" . Render::textBox('log_entry', '', OOZ_SET_FORM_FIELD_WIDTH, 'formField"  id = "log_entry');
    $tRow2 = Render::tableData('', array('30%', '60%'), 'left', $class, '', $cellda, 'row', '', 'ticketId');
    $html .= Render::table('100%', '0', '5', '5', '', $tRow2);
    unset($cellda);
    $show = Render::url('#', OOZ_TXT_373, 'URL', '', 'onclick="showRow(\'ticketId\');return false;"');
    $hide = Render::url('#', OOZ_TXT_374, 'URL', '', 'onclick="hideRow(\'ticketId\');return false;"');
    $TitleRows = Render::tableData(count($totalTicktes . ''), '', 'left', '', 'tdcHeadingBottomBorder', array(APP_TXT_51 . ' : ' . $totalTicktes . ' (' . $show . '\\' . $hide . ' ' . Tickets . ')'), 'row');
    $html .= Render::table('100%', '0', '0', '0', '', $TitleRows);


    if ($id == 6 || $id == 19) {
        $tableHeadings = array(
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_22\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_317', 'OOZ_TXT_317') . '</strong></a>', $_SESSION['access_role_id'], 4),
            'Creator', 'Manager', 'Ticket Title', 'on Call',
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'TransferDate\'; document.repform.submit()" class="URL"><strong>TransferDate</strong></a>', $_SESSION['access_role_id'], 4),
            'FollowUp',
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_31\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_319', 'OOZ_TXT_319') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_3\'; document.repform.submit()" class="URL"><strong>Status</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_19\'; document.repform.submit()" class="URL"><strong>Product</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_37\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_320', 'OOZ_TXT_320') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_38\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_321', 'OOZ_TXT_321') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_39\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_322', 'OOZ_TXT_322') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_40\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_323', 'OOZ_TXT_323') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_18\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_324', 'OOZ_TXT_324') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'item_id\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_325', 'OOZ_TXT_325') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::languageAlias('OOZ_LA_327', 'OOZ_TXT_327'),
            'Group Count',
            Render::languageAlias('OOZ_LA_328', 'OOZ_TXT_328'),
            Render::languageAlias('OOZ_LA_329', 'OOZ_TXT_329')
        );
    } elseif ($id == 680) {
        $tableHeadings = array(
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_22\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_317', 'OOZ_TXT_317') . '</strong></a>', $_SESSION['access_role_id'], 4),
            'Creator', 'Manager', 'Ticket Title',
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'TransferDate\'; document.repform.submit()" class="URL"><strong>TransferDate</strong></a>', $_SESSION['access_role_id'], 4),
            'Secondary Mobile', //Secondary Mobile CR#24461
            'Area Code',
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_25\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_318', 'OOZ_TXT_318') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_31\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_319', 'OOZ_TXT_319') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_3\'; document.repform.submit()" class="URL"><strong>Status</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_19\'; document.repform.submit()" class="URL"><strong>Product</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_37\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_320', 'OOZ_TXT_320') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_38\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_321', 'OOZ_TXT_321') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_39\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_322', 'OOZ_TXT_322') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_40\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_323', 'OOZ_TXT_323') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_18\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_324', 'OOZ_TXT_324') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'item_id\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_325', 'OOZ_TXT_325') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::languageAlias('OOZ_LA_327', 'OOZ_TXT_327'),
            'Group Count',
            'FCC Ticket ID',
            Render::languageAlias('OOZ_LA_328', 'OOZ_TXT_328'),
            Render::languageAlias('OOZ_LA_329', 'OOZ_TXT_329')
        );
    } elseif ($id == 7) {
        $tableHeadings = array(
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_22\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_317', 'OOZ_TXT_317') . '</strong></a>', $_SESSION['access_role_id'], 4),
            'Creator', 'Manager', 'Ticket Title',
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'TransferDate\'; document.repform.submit()" class="URL"><strong>TransferDate</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_31\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_319', 'OOZ_TXT_319') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_3\'; document.repform.submit()" class="URL"><strong>Status</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_19\'; document.repform.submit()" class="URL"><strong>Product</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_37\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_320', 'OOZ_TXT_320') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_38\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_321', 'OOZ_TXT_321') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_39\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_322', 'OOZ_TXT_322') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_40\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_323', 'OOZ_TXT_323') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_18\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_324', 'OOZ_TXT_324') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'item_id\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_325', 'OOZ_TXT_325') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::languageAlias('OOZ_LA_327', 'OOZ_TXT_327'),
            'Group Count',
            'MSAN Hostname',
            'MSAN IP',
            'MSAN Code',
            Render::languageAlias('OOZ_LA_328', 'OOZ_TXT_328'),
            Render::languageAlias('OOZ_LA_329', 'OOZ_TXT_329')
        );	
    } else {
        $tableHeadings = array(
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_22\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_317', 'OOZ_TXT_317') . '</strong></a>', $_SESSION['access_role_id'], 4),
            'Creator', 'Manager', 'Ticket Title',
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'TransferDate\'; document.repform.submit()" class="URL"><strong>TransferDate</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_31\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_319', 'OOZ_TXT_319') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_3\'; document.repform.submit()" class="URL"><strong>Status</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_19\'; document.repform.submit()" class="URL"><strong>Product</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_37\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_320', 'OOZ_TXT_320') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_38\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_321', 'OOZ_TXT_321') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_39\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_322', 'OOZ_TXT_322') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_40\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_323', 'OOZ_TXT_323') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'custom_field_18\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_324', 'OOZ_TXT_324') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<a href ="javascript:document.getElementById(\'sortBy\').value=\'item_id\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_325', 'OOZ_TXT_325') . '</strong></a>', $_SESSION['access_role_id'], 4),
            Render::languageAlias('OOZ_LA_327', 'OOZ_TXT_327'),
            'Group Count',
            Render::languageAlias('OOZ_LA_328', 'OOZ_TXT_328'),
            Render::languageAlias('OOZ_LA_329', 'OOZ_TXT_329')
        );
    }



    $tableRows = Render::tableData('', '', 'left', 'tdcHeading', '', $tableHeadings, 'row');



    /////////// Hassan 20-07-2012 CR#844
    $transArray = array();
    $sqlTransfer = " select item_id from aims_item_group_transfare WHERE toGroupId=4 AND fromGroupId=407";
    $rsTransfer = DB::query($sqlTransfer, DSN, OOZ_SET_SHOW_SQL);
    while ($rowTransfer = DB::fetchArray($rsTransfer)) {
        $transArray[] = $rowTransfer["item_id"];
    }
    ///////////////// End of CR#844//////////////

    $i = 0;

    $tempProduct = '';
    if (DB::numRows($result) > 0) {
        while ($row = DB::fetchArray($result)) {
            $logEntry = (OOZ_SET_LOG_ENTRY == 'yes') ? '&log_entry=yes' : '';
            $itemID = stripslashes(stripslashes($row['item_id']));
            if ($row['priority'] == 'Critical') { // important for performance
                $cellData[] = checkVIPItems($row['item_id'], 4) . ' ' . $row['subref'];
            } else {
                $cellData[] = $row['subref'];
            }

            $cellData[] = $row['creator'];
            $cellData[] = $row['manager'];
            $cellData[] = $row['item_title'];
            if ($id == 6 || $id == 19) {
                $cellData[] = $row['OnCall'];
            }
            $cellData[] = $row['TransferDate'];
            if ($id == 6 || $id == 19) {
                $cellData[] = $row['follow_up'];
            }
            if ($id == 680) {
                $cellData[] = $row['custom_field_54']; //Secondary Mobile CR#24461
		$cellData[] = $row['areacode'];
		$cellData[] = $row['dslphone'];
            }
            $cellData[] = $row['dslexchng'];
            $cellData[] = $row['STATUS'];
            $cellData[] = $row['custom_field_19'];
            $cellData[] = $row['frame'];
            $cellData[] = $row['dslam'];
            $cellData[] = $row['card'];
            $cellData[] = $row['port'];
            $cellData[] = $row['category'];
//            $cellData[] = Render::url('index.php?controller=item_management_main&subcontroller=item_management_manage&option=show_item&item_id=' . $itemID. $logEntry,$row['item_id'], 'URL');
            $cellData[] = Render::url('new/index.php/tickets/edit_ticket?ticket_id=' . $itemID, $row['item_id'], 'URL');
            $cellData[] = $row['priority'];
            $sqlCount = " select Count(item_id) as Counter from aims_item_group_transfare" . $condGroupCount . " and item_id=" . $itemID;
            $rscount = DB::fetchArray(DB::query($sqlCount, DSN, OOZ_SET_SHOW_SQL));
            $cellData[] = $rscount['Counter'];
            if ($id == 680) {
                $sql_fcc_tkt_id = "SELECT `return_id` FROM `aims_services_items` WHERE `item_id` = " . $itemID . " AND `service_id` = '3' ORDER BY `id` DESC";
                $rs_fcc_tkt_id = DB::fetchArray(DB::query($sql_fcc_tkt_id, DSN, OOZ_SET_SHOW_SQL));
                $cellData[] = $rs_fcc_tkt_id['return_id'];
            }
			if($id== 7)
			{
				$cellData[] = $row['MSAN Hostname'];
				$cellData[] = $row['MSAN IP'];
				$cellData[] = $row['MSAN Code'];
			}
            $cellData[] = getLogEntry($row['item_id'], $row['subref']);
            if ($row['custom_field_19'] != $tempProduct) {
                if ($i > 0)
                    $tableRows .= Render::tableData('20', '100%', '', '', '', array("<hr/>"), 'row', 'style="display:visible; font-weight:bold;"', '');
                $tableRows .= Render::tableData('20', '100%', '', 'line-sp', '', array($row['custom_field_19']), 'row', 'style="display:visible; font-weight:bold;"', '');
            }
            $tempProduct = $row['custom_field_19'];


            $cellData[] = Render::checkBox('action[]', $row['item_id'], '', 'formField" id="action[]" "');

            $sql_creator_group = "SELECT groups  FROM `aims_group_members` as g 
                        JOIN aims_users AS au on g.user_id = au.user_id WHERE au.user_name = '" . $row['creator'] . "'";
            $creator_group = DB::fetchArray(DB::query($sql_creator_group, DSN, OOZ_SET_SHOW_SQL));
            $creator_group_Array = array_filter(explode('}-{', $creator_group['groups']));

            if ($row['follow_up'] != '' and $row[sla_date] < time()and $row[sla_date] != 0) {
                $class = Render::setOddEvenClass($i, 'trcGREEN', 'trcGREEN');
                if ($id == 6) {
                    addSLALog($row['item_id'], $row['custom_field_19'], '31', $row['STATUS']);
                } else if ($id == 9) {
                    addSLALog($row['item_id'], $row['custom_field_19'], '3', $row['STATUS']);
                } else if ($id == 10) {
                    addSLALog($row['item_id'], $row['custom_field_19'], '2', $row['STATUS']);
                } else if ($id == 680) {
                    addSLALog($row['item_id'], $row['custom_field_19'], '416', $row['STATUS']);
                } else if ($id == 7) {
                    addSLALog($row['item_id'], $row['custom_field_19'], '4', $row['STATUS']);
                } else if ($id == 8) {
                    addSLALog($row['item_id'], $row['custom_field_19'], '39', $row['STATUS']);
                } else if ($id == 19) {
                    addSLALog($row['item_id'], $row['custom_field_19'], '49', $row['STATUS']);
                } else if ($id == 20) {
                    addSLALog($row['item_id'], $row['custom_field_19'], '33', $row['STATUS']);
                } else if ($id == 11) {
                    addSLALog($row['item_id'], $row['custom_field_19'], '407', $row['STATUS']);
                }
            } elseif ($row['follow_up'] != '') {
                $class = Render::setOddEvenClass($i, 'trcBLUE', 'trcBLUE');
            } elseif ($row[sla_date] < time()and $row[sla_date] != 0) {
                $class = Render::setOddEvenClass($i, 'trcRED', 'trcRED');
                if ($id == 6) {
                    addSLALog($row['item_id'], $row['custom_field_19'], '31', $row['STATUS']);
                } else if ($id == 9) {
                    addSLALog($row['item_id'], $row['custom_field_19'], '3', $row['STATUS']);
                } else if ($id == 10) {
                    addSLALog($row['item_id'], $row['custom_field_19'], '2', $row['STATUS']);
                } else if ($id == 680) {
                    addSLALog($row['item_id'], $row['custom_field_19'], '416', $row['STATUS']);
                } else if ($id == 7) {
                    addSLALog($row['item_id'], $row['custom_field_19'], '4', $row['STATUS']);
                } else if ($id == 8) {
                    addSLALog($row['item_id'], $row['custom_field_19'], '39', $row['STATUS']);
                } else if ($id == 19) {
                    addSLALog($row['item_id'], $row['custom_field_19'], '49', $row['STATUS']);
                } else if ($id == 20) {
                    addSLALog($row['item_id'], $row['custom_field_19'], '33', $row['STATUS']);
                } else if ($id == 11) {
                    addSLALog($row['item_id'], $row['custom_field_19'], '407', $row['STATUS']);
                }
            } elseif (in_array('407', $creator_group_Array) || in_array('412', $creator_group_Array)) {
                $class = Render::setOddEvenClass($i, 'trcYellowGreen', 'trcYellowGreen');
            } else {
                /////////// Hassan 20-07-2012 CR#844
                if (in_array($row['item_id'], $transArray)) {
                    $class = Render::setOddEvenClass($i, 'trc3', 'trc3');
                }
                ///////////////// End of CR#844//////////////
                else {
                    switch ($tempProduct) {
                        case ';':
                            $class = Render::setOddEvenClass($i, 'trcO', 'trcO');
                            break;
                        case 'Wi-Fi':
                            $class = Render::setOddEvenClass($i, 'trcY', 'trcY');
                            break;
                        default:
                            $class = Render::setOddEvenClass($i, 'trc1', 'trc2');
                    }
                }
            }

            $tableRows .= Render::tableData('', '', 'left', $class, '', $cellData, 'row', 'style="display:visible;"', 'ticketId');
            //$html .= Render::table('98%', '0', '0', '0', '', $tableRows);
            $i++;
            //echo $row[0];die();
            unset($cellData);
            unset($class);
        }
        $html .= Render::table('100%', '0', '5', '0', '', $tableRows);
        // java script to redirect to another controller for updating purpose
        $buttonArray[] = Render::formButton('submit', 'submit_button', APP_TXT_57, 'formButton', 'onClick="javascript:return confirm(\'' . OOZ_TXT_448 . '\')"');
        if ($id == 6 || $id == 19) {
            $buttonArray[] = Render::formButton('submit', 'sms_button', 'Send Bulk SMS', 'formButton', '');
        }
        $endFormButtons = Render::endFormButtons($buttonArray);
        $buttonRow = Render::tableData('', array('50%'), array('left'), $class, $class, array($endFormButtons), 'row');
        $html .= Render::table('100%', '0', '5', '5', '', $buttonRow);
        $html .= Render::startForm('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=' . $id . '&managerId=' . $_GET['managerId'] . '&status=' . $_GET['status'] . '&drpExch=' . $_GET['drpExch'] . '&Category=' . $_GET['Category'] . '&onCall=' . $_GET['onCall'] . '', 'POST', 'repform', 'repform', '');
        $html .= Render::hiddenField('drpFilter', $_POST['drpFilter']);
        $html .= Render::hiddenField('sortWay', $sortWay);
        $html .= Render::hiddenField('sortBy', $sortBy);
        $endFormButtons = Render::endFormButtons(array());
        $buttonRow = Render::tableData('', array('50%'), array('left'), $class, $class, array($endFormButtons), 'row');
        $html .= Render::table('100%', '0', '5', '5', '', $buttonRow);
    } else {
        $tableRows = Render::tableData('', '', 'left', '', 'tdcHeadingBottomBorder', array('<strong>' . APP_TXT_52 . '</strong>', ''), 'row');
        $html .= Render::table('100%', '0', '0', '0', '', $tableRows);
    }
    $html .= Render::formButton('button', 'exportToExcel', "Export To Excel", 'formButton', 'onclick=window.open(\'exportExcel.php\')');

    define('OOZ_BODY', $html);
    Render::renderPage('all_actions_center', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
    }
}

function showGroupMenu() {
    $columnArray = array('group_id', 'group_name');
    $condition .= " ORDER BY group_name ASC";
    /* get active groups only CR#21937 */
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups', $columnArray, " where active='1' ");
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $i = '1';
    $selectedValues = "";
    $listValues['0'] = "";
    $listDisplayValues['0'] = "Please Select";
    while ($row = DB::fetchArray($result)) {

        $listValues[$i] = $row['group_id'];
        $listDisplayValues[$i] = $row['group_name'];
        $i++;
    }
    return Render::menu('drpGroup', $listValues, $listDisplayValues, @$selectedValues, 'formField', 'id = "drpGroup" onChange="javascript:return handleOnChange(\'drpGroup\',this.value)"');
}

function showDateMenu() {

    return Render::textBox('DateTransfare', date("d/m/Y H:i:s"), OOZ_SET_FORM_FIELD_WIDTH, 'formField');
}

function showStatusMenu() {
    $columnArray = array('menu_value');
    $condition = "WHERE custom_field_id = '3'";
    $condition .= " ORDER BY menu_value ASC";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    if ($_GET['id'] == 7) { // NOC
        $selectedValues = "";
        $listValues['0'] = "";
        $listDisplayValues['0'] = "Please Select";
        $i = '1';
    } else {
        $i = '0';
    }
    //$selectedValues = "Please Select";
    //$listValues['0']="";
    //$listDisplayValues['0'] = "Please Select";
    while ($row = DB::fetchArray($result)) {

        $listValues[$i] = $row['menu_value'];
        $listDisplayValues[$i] = $row['menu_value'];
        //if($row['menu_value']==$_GET['status'])
        //$selectedValues=$row['menu_value'];
        /////////////CR#1331& CR 1051/////////////////
        if ($_GET['status'] == '') {
            if ($_GET['id'] == 7) // NOC
                $selectedValues = 'Please Select';
            else
                $selectedValues = 'Open';
        }
        else {
            $selectedValues = $_GET['status'];
        }
        /////////////End of CR#1331//////////
        $i++;
    }
    return Render::menu('status', $listValues, $listDisplayValues, @$selectedValues, 'formField', 'id = "status"');
}

function showOnCallMenu() {

    $columnArray = array('menu_value');
    $condition = "WHERE custom_field_id = '10'";
    $condition .= " ORDER BY menu_value ASC";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $i = '1';
    $selectedValues = "";
    $listValues['0'] = "";
    $listDisplayValues['0'] = "Please Select";
    while ($row = DB::fetchArray($result)) {

        $listValues[$i] = $row['menu_value'];
        $listDisplayValues[$i] = $row['menu_value'];
        if ($_GET['onCall'] == $row['menu_value'])
            $selectedValues = $row['menu_value'];
        $i++;
    }
    return Render::menu('onCall', $listValues, $listDisplayValues, @$selectedValues, 'formField', 'id = "onCall"');
}

function showTicketpriorityMenu() {

    $columnArray = array('menu_value');
    $condition = "WHERE custom_field_id = '2'";
    $condition .= " ORDER BY menu_value ASC";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $i = '1';
    $selectedValues = "";
    $listValues['0'] = "";
    $listDisplayValues['0'] = "Please Select";
    while ($row = DB::fetchArray($result)) {

        $listValues[$i] = $row['menu_value'];
        $listDisplayValues[$i] = $row['menu_value'];
        if ($_GET['Ticketpriority'] == $row['menu_value'])
            $selectedValues = $row['menu_value'];
        $i++;
    }
    return Render::menu('Ticketpriority', $listValues, $listDisplayValues, @$selectedValues, 'formField', 'id = "Ticketpriority"');
}

function showNocCategoryMenu() {

    $columnArray = array('menu_value');
    $condition = "WHERE custom_field_id = '66' AND menu_value != 'Please Select'";
    $condition .= " ORDER BY menu_value ASC";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $i = '1';
    $selectedValues = "";
    $listValues['0'] = "";
    $listDisplayValues['0'] = "Please Select";
    while ($row = DB::fetchArray($result)) {

        $listValues[$i] = $row['menu_value'];
        $listDisplayValues[$i] = $row['menu_value'];
        if ($_GET['noc_category'] == $row['menu_value'])
            $selectedValues = $row['menu_value'];
        $i++;
    }
    return Render::menu('noc_category', $listValues, $listDisplayValues, @$selectedValues, 'formField', 'id = "noc_category"');
}

function showAreaCodeMenu() {
    $columnArray = array('custom_field_areacode');
    //$condition = "WHERE custom_field_id = '10'";
    $condition = " ORDER BY custom_field_areacode";
    $sql = "SELECT DISTINCT custom_field_areacode FROM  `aims_custom_field_menu_values` WHERE custom_field_areacode IS NOT NULL ORDER BY custom_field_areacode";
    //SELECT DISTINCT custom_field_areacode FROM  `aims_custom_field_menu_values` ORDER BY custom_field_areacode
    $areaCodeArray = array('2' => '02 - Cairo', '3' => '03 - Alexandria', '13' => '013 - Qaliobia', '15' => '015 - El3sher Men Ramadan', '18' => '018 - Badrasheen'
        , '40' => '040 - Gharbia', '45' => '045 - Behira', '46' => '046 - Marsa Matrouh', '47' => '047 - Kafr El-Sheikh', '48' => '048 - Menoufia', '50' => '050 - Daqahlia'
        , '55' => '055 - Sharkia', '57' => '057 - Damietta', '62' => '062 - Suez', '64' => '064 - Ismalia', '65' => '065 - Red Sea', '66' => '066 - Port Said'
        , '68' => '068 - North Sinai', '69' => '069 - South Sinai', '82' => '082 - Beni Souif', '84' => '084 - Fayoum', '86' => '086 - Menia', '88' => '088 - Assiut'
        , '92' => '092 - El Wady El Gedied', '93' => '093 - souhag', '95' => '095 - Luxor', '96' => '096 - Quina', '97' => '097 - Aswan');
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $i = '1';
    $selectedValues = "Please Select";
    $listValues['0'] = "";
    $listDisplayValues['0'] = "Please Select";
    while ($row = DB::fetchArray($result)) {
        $listValues[$i] = $row['custom_field_areacode'];
        $listDisplayValues[$i] = $areaCodeArray[$row['custom_field_areacode']];
        if ($_GET['areacode'] == $row['custom_field_areacode'])
            $selectedValues = $row['custom_field_areacode'];
        $i++;
    }
    return Render::menu('areacode', $listValues, $listDisplayValues, @$selectedValues, 'formField', 'id = "areacode"');
}

function showCategoryMenu() {

    $columnArray = array('sub_menu_values');
    $condition = "WHERE custom_field_id = '19' ";
    $condition .= " ORDER BY menu_value ASC";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', $columnArray, $condition);

    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $i = '1';
    $selectedValues = "Please Select";
    $listValues['0'] = "";
    $listDisplayValues['0'] = "Please Select";
    while ($row = DB::fetchArray($result)) {

        $listed = split(',', $row['sub_menu_values']);

        foreach ($listed as $Val) {

            $listValues[] = $Val;
            $listDisplayValues[] = $Val;
            $i++;
        }

        $i++;
    }


    return Render::menu('Category', $listValues, $listDisplayValues, @$selectedValues, 'formField', 'id = "Category"');
}

function showPlatformMenu() {
    // CR # 9263
    $condation = '';
    if ($_GET['id'] == 4) {
        $condition = " AND (menu_value='ADSL' OR menu_value='FTTH' )";
    }
    //
    $columnArray = array('menu_value', 'sub_menu_values');
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values where custom_field_id= 19 ' . $condition, $columnArray);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);

    //$i=0;
    // CR # 9263
    if ($_GET['id'] != 4) {
        $platName[] = 'Please Select';
        $platValue[] = '';
    }
    while ($row = DB::fetchArray($result)) {
        $platName[] = $row['menu_value'];
        $platValue[] = $row['menu_value'];
        if ($row['menu_value'] == $_GET['platform'])
            $selectedValues = $row['menu_value'];
        $problemValue[$row['menu_value']] = explode(',', $row['sub_menu_values']);
        //$i++;
    }
    //return Render::menu('platform', $listValues, $listDisplayValues, @$selectedValues, 'formField', 'id = "Category"');
    return Render::menu('platform', $platValue, $platName, @$selectedValues, 'formField', ' id="platform" onchange="loadCategory()"');
}

function showManagerMenu($id) {

    if ($id == 6) {
        $group_id = '31';
    } else if ($id == 9) {
        $group_id = '3';
    } else if ($id == 10) {
        $group_id = '2';
    } else if ($id == 680) {
        $group_id = '416';
    } else if ($id == 7) {
        $group_id = '4';
    } else if ($id == 8) {
        $group_id = '39';
    } else if ($id == 19) {
        $group_id = '49';
    } else if ($id == 20) {
        $group_id = '33';
    } else if ($id == 11) {
        $group_id = '407';
    } elseif ($id == SSPGroupID) {
        $group_id = SSPGroupID;
    }

    $sql = "SELECT g.user_id,user_name from " . OOZ_SET_TABLE_PREFIX . "group_members g
                    INNER JOIN " . OOZ_SET_TABLE_PREFIX . "users u ON g.user_id = u.user_id WHERE g.groups like '%{" . $group_id . "}%'ORDER BY user_name ASC";
    //echo $sql;
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $i = '1';
    $selectedValues = "Please Select";
    $listValues['0'] = "";
    $listDisplayValues['0'] = "Please Select";
    while ($row = DB::fetchArray($result)) {

        $listValues[$i] = $row['user_id'];
        $listDisplayValues[$i] = $row['user_name'];
        if ($_GET['managerId'] == $row['user_id'])
            $selectedValues = $row['user_id'];
        $i++;
    }
    return Render::menu('managerId', $listValues, $listDisplayValues, @$selectedValues, 'formField', 'id = "managerId"');
}

function showSupporterMenu() {
    $columnArray = array('user_name');
    $condition = " ORDER BY user_name ASC";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $i = '1';
    $selectedValues = "Please Select";
    $listValues['0'] = "";
    $listDisplayValues['0'] = "Please Select";
    /* while ($row = DB::fetchArray($result)) {

      $listValues[$i] = $row['user_name'];
      $listDisplayValues[$i] = $row['user_name'];
      $i++;

      } */
    return Render::menu('custom_field_47', $listValues, $listDisplayValues, @$selectedValues, 'formField', 'id = "supporter"');
}

function showTechniciansList() {
    //for the technicians list
    //echo '<font color="red">'.MATRIXURL.'</font>';
    $client = new nusoap_client(MATRIXURL . 'webservice/matrixInterface.php?wsdl', true);
    $resoftech = $client->call("listTechnicians");
    /* echo '<pre>';
      print_r($resoftech);
      echo '</pre>'; */
    // $resoftech = array('1','2');
    //var_dump($resoftech);die();
    $i = '0';
    unset($columnArray);

    $columnArray = array('menu_value');
    $condition = "WHERE custom_field_id = '46'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', $columnArray, $condition);
    //$custom_values = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $custom_values = DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL);
    //var_dump($custom_values);die;
    if (is_array($resoftech)) {
        foreach ($resoftech as $result) {
            $value = $result['name'];
            // echo $value."<br />";
            $menuArray[$i] = $value;
            //var_dump($value);var_dump($custom_values);die;
            // Check for duplicate and error handling
            unset($columnArray);
            if (!is_array($custom_values) || !in_array($value, $custom_values)) {
                $columnArray['menu_value_id'] = DB::newID(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', 'menu_value_id');
                //$columnArray['custom_field_id'] = $row['custom_field_id'];  //CR# 6587
                $columnArray['custom_field_id'] = '46'; //CR# 6587
                $columnArray['menu_value'] = $value;
                $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', $columnArray);
                //echo $sql.'<br/>';
                DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            }
            $i++;
        }
    }


    return Render::menu('custom_field_46', @$menuArray, @$menuArray, $defaultValue, 'formField', 'id="tech"');
}

function getIUCount($itemID, $id) {
    if ($id == '4') {
        $columnArray = array('aims_IUgroup_update_count');
    } else if ($id == '5') {
        $columnArray = array('aims_MVgroup_update_count');
    }
    // CR# 4014
    else if ($id == '4014') {
        $columnArray = array('aims_IUgroup_update_count');
    }

    $condition = "WHERE item_id = '" . $itemID . "'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);

    $row = DB::fetchArray($result);
    if ($id == '4') {
        $IUcount = $row['aims_IUgroup_update_count'];
    } else if ($id == '5') {
        $IUcount = $row['aims_MVgroup_update_count'];
    }
    // CR# 4014
    else if ($id == '4014') {
        $IUcount = $row['aims_IUgroup_update_count'];
    }

    if ($IUcount > 0) {
        return $IUcount;
    } else {
        $IUcount = 0;
        return $IUcount;
    }
}

function getLogEntry($itemID, $account = '') {
    //get the last log entry
// Get item log information from database
    /* $columnArray = array ('*');
      $condition = "WHERE item_id = '" . $itemID . "' ORDER BY log_item_sequence DESC";
      $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray, $condition);
      $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
      while ($row = DB::fetchArray($result)) {
      $text = eregi_replace("\n", "<br>", $row['log_text']);
      $text = eregi_replace("  ", "&nbsp;&nbsp;", $text);
      break;
      }
     */
//    $text .= "<A href='' target=myWindow onclick='OpenPopUpWindow(\"index.php?index.php?controller=item_management_main&subcontroller=item_management_manage&option=&option=get_Logs&id=" . $itemID . "\");return false;'";
    $text .= "<A href='' target=myWindow onclick='OpenPopUpWindow(\"new/index.php/logs/core_log/get_all_ticket_logs?ticket_id=".$itemID."\");return false;'";
    $text .= '">|View All Updates</A> |';

    $text .= "<A href='' target=myWindow onclick='OpenPopUpWindow(\"index.php?controller=" . $_GET['controller'] . "&subcontroller=app_oneorzeroreportmanager_manage&option=log_entry&type_id=" . $_GET['id'] . "&id=" . $itemID . "\");return false;' ";
    $text .= '>Comment</A> |';

    $text .= "<A href='' target=myWindow onclick='OpenPopUpWindow(\"index.php?controller=" . $_GET['controller'] . "&subcontroller=app_oneorzeroreportmanager_manage&option=log_Speed&type_id=" . $_GET['id'] . "&id=" . $itemID . "&account=" . $account . "\");return false;' >Log At. Speed</A> |";
    if ($_GET['id'] == 14567) {
        $text .= "<A href='' target=myWindow onclick='OpenPopUpWindow(\"index.php?controller=item_management_main&subcontroller=item_management_manage&option=fcc_form&itemID=" . $itemID . "\");return false;' >Send FCC Note </A> |";
    } else {
        $text .= "<A href='' target=myWindow onclick='OpenPopUpWindow(\"index.php?controller=" . $_GET['controller'] . "&subcontroller=app_oneorzeroreportmanager_manage&option=sendTech&type_id=" . $_GET['id'] . "&id=" . $itemID . "\");return false;' >SMS Technician </A> |";
    }
    return $text;
}

function updateMaintReport($id) {
    if (!is_array($_POST['action']) && $_POST['drpGroup'] == '' && $_POST['status'] == '' && $_POST['custom_field_47'] == '' && $_POST['log_entry'] == '') {
        $html = Render::showResponse('No values has been selected', Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=Maintenanc_Report&id=' . $id, OOZ_TXT_618, 'URL'));
    } else {
        if (is_array($_POST['action'])) {
            $itemID = implode(',', $_POST['action']);
            //$group ='}-{' . $_POST['drpGroup'] . '}-{';
            $group = $_POST['drpGroup'];
            $status = $_POST['status'];
            $supporter = $_POST['custom_field_47'];
            $technicians = $_POST['custom_field_46'];
            $id = $_GET['id'];
            $comment = $_POST['comment'];

            if ($_POST['drpGroup'] != '') {

                $columnArray['group_security'] = $group;

                /* set transfer status CR#21166 */
                $group_columnArray = array('group_security');
                $group_condition = " WHERE item_id='" . $itemID . "' ";
                $group_sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $group_columnArray, $group_condition);
                $group_result = DB::query($group_sql, DSN, OOZ_SET_SHOW_SQL);
                $group_result = DB::fetchArray($group_result);
                $item_group = $group_result['group_security'];
                if (($group == 20 OR $group == 40) && $group != $item_group) {
                    $_POST['status'] = $status = 'Open';
                }

                foreach ($_POST['action'] as $tId) {
                    groupUpdate($tId, $group);
                }
                //update status after FCC if occur.
                $status = $_POST['status'];

                $selectedChange = 1;
            }
            if ($status != '') {
                $columnArray['custom_field_3'] = $status;
                foreach ($_POST['action'] as $tId) {
                    statusUpdate($tId, $status);
                }
                $selectedChange = 1;
            }
            if ($supporter != '') {
                $columnArray['user_security'] = $supporter;
                foreach ($_POST['action'] as $tId) {
                    supporterUpdate($tId, $supporter);
                }
                $selectedChange = 1;
            }
            if ($comment != '') {
                foreach ($_POST['action'] as $tId) {
                    addLogEntry($tId, false);
                }
                $selectedChange = 1;
            }
            if ($technicians != '') {
                $columnArray['custom_field_46'] = $technicians;
                $selectedChange = 1;
            }
            if ($selectedChange == '') {
                $html = Render::showResponse('No Change has been selected', Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=' . $id, OOZ_TXT_618, 'URL'));
            } else {
                $columnArray['core_log_updated'] = time();
                $condition = " WHERE item_id in ($itemID)";
                $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
                DB::query($sql, DSN, OOZ_SET_SHOW_SQL);

                if ($_POST['drpGroup'] != '' OR $status != '') {
                    foreach ($_POST['action'] as $tId) {
                        //set SLA
                        $columnArray = array('*');
                        $condition = " WHERE item_id in ($tId)";
                        $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
                        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                        $row = DB::fetchArray($result);
                        setSLATime($tId, $row['custom_field_25'], $row['custom_field_19'], $row['group_security'], $row['custom_field_3']);
                        //end SLA
                    }
                }

                $html = Render::showResponse('The Tickets has been Updated', Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=' . $id, OOZ_TXT_618, 'URL'));
            }
        } else {
            $html = Render::showResponse('No Ticket has been selected', Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=Maintenanc_Report&id=' . $id, OOZ_TXT_618, 'URL'));
        }
    }



    //$html = Render::showResponse(OOZ_TXT_248, Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=Maintenanc_Report&id='.$id, OOZ_TXT_618, 'URL'));
    define('OOZ_HEADING', Render::languageAlias('OOZ_TXT_618', 'OOZ_TXT_618'));
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function Update_bulkUpdate($id) {


    if ($_POST['submit_button'] == 'Update Bulk') {
        if (!is_array($_POST['action']) && $_POST['drpGroup'] == '' && $_POST['status'] == '' && $_POST['custom_field_47'] == '' && $_POST['log_entry'] == '') {
            $html = Render::showResponse('No values has been selected', Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=' . $id, OOZ_TXT_660, 'URL'));
        } else {
            if (is_array($_POST['action'])) {
                //CR#25363
                $items_not_updated = array();
                $problem_error_messages = '';

                $itemID = implode(',', $_POST['action']);
                $group = $_POST['drpGroup'];
                $status = $_POST['status'];
                $id = $_GET['id'];
                $comment = $_POST['log_entry'];

                if ($_POST['drpGroup'] != '') {
                    $columnArray['group_security'] = $group;

                    /* set transfer status CR#21166 */
                    $group_columnArray = array('group_security');
                    $group_condition = " WHERE item_id='" . $itemID . "' ";
                    $group_sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $group_columnArray, $group_condition);
                    $group_result = DB::query($group_sql, DSN, OOZ_SET_SHOW_SQL);
                    $group_result = DB::fetchArray($group_result);
                    $item_group = $group_result['group_security'];
                    if (($group == 20 OR $group == 40) && $group != $item_group) {
                        $_POST['status'] = $status = 'Open';
                    }

                    foreach ($_POST['action'] as $tId) {

                        //CR#25363
                        if ($group == 20) {
                            $columnArray_problem = array('custom_field_18 problem, group_security');
                            $condition_problem = "WHERE item_id = '" . $tId . "'";
                            $sql_problem = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray_problem, $condition_problem);
                            $res_problem = DB::query($sql_problem, DSN, OOZ_SET_SHOW_SQL);
                            $rowProblem = DB::fetchArray($res_problem);
                            $problem_transfer = $rowProblem['problem'];

                            $IU_transfer_problem = array('Data Down', 'Voice Down', 'Data and Voice Down', 'Wrong Card and Port', 'BLQ', 'Physical Instability', 'Voice Overlapping');
                            $problem_error_msg = 'Failed TKT#' . $tId . ':Problem must be one of the follows:(Data Down, Voice Down, Data and Voice Down, Wrong Card and Port, BLQ, Physical Instability, Voice Overlapping';
                            if ($rowProblem['group_security'] == 40) {
                                $IU_transfer_problem[] = 'Change Frame';
                                $problem_error_msg .= ', Change Frame';
                            }

                            $problem_error_msg .= ').<br>';

                            if (!in_array($problem_transfer, $IU_transfer_problem)) {
                                $problem_error_messages .= $problem_error_msg;
                                $items_not_updated[] = $tId;
                                continue;
                            }
                        }
                        groupUpdate($tId, $group);
                    }

                    //update status after FCC if occur.
                    $status = $_POST['status'];
                    if (count($items_not_updated) < count($_POST['action'])) {
                        $selectedChange = 1;
                    }
                }
                //get the status from database
                $columnArray_status = array('custom_field_3');
                $condition_status = "WHERE item_id = '" . $itemID . "'";
                $sql_status = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray_status, $condition_status);
                $res_status = DB::query($sql_status, DSN, OOZ_SET_SHOW_SQL);
                $rowStatus = DB::fetchArray($res_status);
                if ($status != '' && $rowStatus['custom_field_3'] != 'Closed') {
                    $columnArray['custom_field_3'] = $status;
                    foreach ($_POST['action'] as $tId) {
                        if (!in_array($tId, $items_not_updated)) {
                            statusUpdate($tId, $status);
                        }
                    }
                    if (count($items_not_updated) < count($_POST['action'])) {
                        $selectedChange = 1;
                    }
                }
                if ($comment != '' && $rowStatus['custom_field_3'] != 'Closed') {

                    foreach ($_POST['action'] as $tId) {
                        if (!in_array($tId, $items_not_updated)) {
                            addLogEntry($tId, false);
                        }
                    }
                    if (count($items_not_updated) < count($_POST['action'])) {
                        $selectedChange = 1;
                    }
                }

                if ($selectedChange == '') {
                    //$html = Render::showResponse('No Change has been selected',Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=Maintenanc_Report&id='.$id, 'Return To Report', 'URL'));
                    // By Hassan on Sep,9,2012 the link send the user to the maintenanc report, instead of bulk update report
                    $error_message = 'No Change has been selected';
                    if (!empty($problem_error_messages)) {
                        $error_message .= "<br>" . $problem_error_messages;
                    }
                    $html = Render::showResponse($error_message, Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=' . $id, 'Return To Report', 'URL'));
                } else {
                    $columnArray['core_log_updated'] = time();
                    $updated_items = '';
                    foreach ($_POST['action'] as $tId) {
                        if (!in_array($tId, $items_not_updated)) {
                            $updated_items .= $tId . ',';
                        }
                    }
                    $updated_items = rtrim($updated_items, ',');
                    $condition = " WHERE item_id in ($updated_items)";
                    $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
                    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                    $update_message = 'The Tickets has been Updated';
                    if (!empty($problem_error_messages)) {
                        $update_message .= "<br>" . $problem_error_messages;
                    }

                    $html = Render::showResponse($update_message, Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=' . $id, 'Return To Report', 'URL'));
                }
            } else {
                $html = Render::showResponse('No Ticket has been selected', Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=' . $id, 'Return To Report', 'URL'));
            }
        }



        //$html = Render::showResponse(OOZ_TXT_248, Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=Maintenanc_Report&id='.$id, OOZ_TXT_618, 'URL'));
        define('OOZ_HEADING', Render::languageAlias('OOZ_TXT_663', 'OOZ_TXT_663'));
        define('OOZ_BODY', $html);
        Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
    } elseif ($_POST['sms_button'] == 'Send Bulk SMS') {
        define('OOZ_HEADING', Render::languageAlias('OOZ_TXT_663', 'OOZ_TXT_663'));
        send_bulk_sms_form($id);
    }
}

function send_bulk_sms_form($id) {
    if (!is_array($_POST['action'])) {
        $html = Render::showResponse('No values has been selected', Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=send_bulk_sms_form&id=' . $id, OOZ_TXT_660, 'URL'));
    } else {
        if (is_array($_POST['action'])) {
            $SMSStatus = SMSStatus();
            if ($SMSStatus === true) {
                $html = Render::startForm('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=send_bulksms&itemID=' . $tId, 'POST', 'sendSMS');
                define('OOZ_HEADING', OOZ_TXT_617);

                $listValues[] = "primary_mobile";
                $listDisplayValues[] = "Mobile";
                $listValues[] = "secandary_mobile";
                $listDisplayValues[] = "Secandary Mobile";
                $mobile = Render::menu('mobileNumber', $listValues, $listDisplayValues, @$selectedValues, 'formField', 'id = "mobileNumber"') . "&nbsp;&nbsp;&nbsp;" . showTemplet_bulksms();
                $mobileCell = array('<strong>' . 'Mobile Number' . '</strong>', $mobile);

                foreach ($_POST['action'] as $tId) {
                    $html .= '<input type="hidden" name="result[]" value="' . $tId . '">';
                }
                $tableRows .= Render::tableData('', array('1%', '99%'), array('left', 'left'), '', array('tdform', 'tdformIndent'), $mobileCell, 'row');
                $messageBody = Render::textA('message', '', OOZ_SET_FORM_FIELD_HEIGHT, OOZ_SET_FORM_FIELD_WIDTH, 'formField', 'id ="message"
                     onkeypress="textCounter(\'message\',\'counter\',160); ');
                $messageCell = array('<strong>' . 'Message Body (160 Chars)' . '</strong>', $messageBody);
                $tableRows .= Render::tableData('', array('1%', '99%'), array('left', 'left'), '', array('tdform', 'tdformIndent'), $messageCell, 'row');
                $text = Render::hiddenField('count', 'Number Of Characters Left...');
                $textRead = Render::textBox("counter", "160", "", "\" id='counter'  readonly \"");
                $messagelenght = array('<strong>' . ' Number of characters left...' . '</strong>', $textRead);
                $tableRows .= Render::tableData('', array('1%', '99%'), array('left', 'left'), '', array('tdform', 'tdformIndent'), $messagelenght, 'row');
                $html .= Render::table('100%', '0', '5', '5', '', $tableRows);
                $buttonArray[] = Render::formButton('submit', 'sendSMS', OOZ_TXT_617, 'formButton');
                $buttonArray[] = Render::formButton('reset', 'reset', OOZ_TXT_75, 'formButton');
                $html .= Render::endFormButtons($buttonArray, '1', '2');
            } else {
                define('OOZ_HEADING', OOZ_TXT_617);
                $html = '<br/><br/><br/><center>You do not have permisson to send SMS</center><br/><br/><br/>';
                define('OOZ_BODY', $html);
            }
        }
    }
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function send_bulksms($id) {
    if ($_POST['mobileNumber'] == 'primary_mobile') {
        $mobile_number = 'custom_field_28';
    } elseif ($_POST['mobileNumber'] == 'secandary_mobile') {
        $mobile_number = 'custom_field_54';
    }
    $mobilenumber = array();

    foreach ($_POST['result'] as $tId) {
        $sql = "SELECT `" . $mobile_number . "`FROM `aims_items`WHERE `item_id` ='" . $tId . "'";
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        $row = DB::fetchArray($result);
        $mobiles_number[] = $row[$mobile_number];
    }

    require_once('controllers/nusoap.php');
    $wsdlURL = SMSURL;
    $namespaceURL = "http://sms.tedata.net/";
    foreach ($mobiles_number as $mobileNumber) {
        $sql = "SELECT user_name FROM " . OOZ_SET_TABLE_PREFIX . "users WHERE user_id = " . $_SESSION['access_user_id'];
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        $userRow = DB::fetchArray($result);
        $mobileNumber = addslashes($_POST['mobileNumber']);
        $message = addslashes($_POST['message']);
        $pramters = array('aPhone' => $mobileNumber, 'aSMSBody' => $message, 'username' => SMSUSER, 'password' => NULL, 'optional_user' => $userRow['user_name']);
        $client = new nusoap_client($wsdlURL, false);
        $client->soap_defencoding = 'UTF-8';
        $result = $client->call('sendSMS', $pramters, $namespaceURL);
        //print_r($result);
        //echo SMSUSER.'<br>';
        //echo die($result.'<br/>');
        if (!preg_match("/^error/i", $result)) {
            $itemID = $_GET['itemID'];
            addLogEntry($itemID, false, false);
            $tableRow = Render::tableData('2', array('20%', '60%'), 'left', $class, '', array('<strong>The SMS Sent</strong>'), 'row', '', 'ticketId');
            $html = Render::table('100%', '0', '5', '0', 'tcBorder', $tableRow);
        } else {
            $tableRow = Render::tableData('2', array('20%', '60%'), 'left', $class, '', array('<strong>SMS Failed </strong>'), 'row', '', 'ticketId');
            $html = Render::table('100%', '0', '5', '0', 'tcBorder', $tableRow);
        }
    }
    define(OOZ_BODY, $html);
    define('OOZ_HEADING', OOZ_TXT_617);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
    exit();
}

//CR#24595 & 25530 (sms)
/*
  function send_bulksms($id)
  {
  if($_POST['mobileNumber']=='primary_mobile')
  {
  $mobile_number = 'custom_field_28';
  }
  elseif ($_POST['mobileNumber']=='secandary_mobile')
  {
  $mobile_number = 'custom_field_54';
  }
  $mobilenumber= array();

  foreach($_POST['result'] as $tId)
  {
  $sql = "SELECT `".$mobile_number."`FROM `aims_items`WHERE `item_id` ='".$tId."'";
  $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
  $row = DB::fetchArray($result);
  $mobiles_number =$row[$mobile_number];

  $sql = "SELECT user_name FROM " . OOZ_SET_TABLE_PREFIX . "users WHERE user_id = ".$_SESSION['access_user_id'];
  $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
  $userRow = DB::fetchArray($result);
  $mobileNumber =addslashes(trim($mobiles_number));
  $message = addslashes(trim($_POST['message']));
  if(empty($mobileNumber))
  {
  $tableRow  .= Render::tableData('2', array('20%','60%'), 'left', $class, '', array('<strong>SMS Failed: Mobile number is require for Ticket#'.$tId.'</strong>'), 'row','', 'ticketId');
  }
  elseif(empty($message))
  {
  $tableRow  = Render::tableData('2', array('20%','60%'), 'left', $class, '', array('<strong>SMS Failed: Message is require</strong>'), 'row','', 'ticketId');
  break;
  }
  else
  {

            $input = array(
                'user_name' => sms_queue_username,
                'user_password' => sms_queue_password,
                'template_name' => 'TTS_CUSTOM',
                'communication_language' => 'ENGLISH',
                'message_type' => 'SMS',
                'receiver_reference' => $mobileNumber,
                'template_attributes_name' => 'CONTENT',
                'template_attributes_value' => $message,
                'wsdl_url' => sms_queue_url
            );
            $res = send_sms_by_sms_queue($input);
            if ($res) {
                $itemID = $tId;
                $_POST['comment'] = 'SMS has been Sent';
                addLogEntry($itemID, false, false);
                $tableRow .= Render::tableData('2', array('20%', '60%'), 'left', $class, '', array('<strong>The SMS Sent for ticket#' . $tId . '</strong>'), 'row', '', 'ticketId');
            } else {
                $tableRow .= Render::tableData('2', array('20%', '60%'), 'left', $class, '', array('<strong>SMS Failed for ticket#' . $tId . '</strong>'), 'row', '', 'ticketId');
            }
        }
    }

    $html = Render::table('100%', '0', '5', '0', 'tcBorder', $tableRow);
    define(OOZ_BODY, $html);
    define('OOZ_HEADING', OOZ_TXT_617);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
    exit();

  } */

//send sms
function send_sms_by_sms_queue($input_fun) {

    $SOAPEnvelope = '<soapenv:Envelope xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"
                            xmlns:ext="http://external.services.SMSQueue.tedata.net/">';

    $SOAPHeader = '<soapenv:Header>
                      <ext:user>
                         <username>' . $input_fun['user_name'] . '</username>
                         <password>' . $input_fun['user_password'] . '</password>
                                  <!--Optional:-->
                         <optionalUser>' . $input_fun['optional_user'] . '</optionalUser>
                      </ext:user>
                   </soapenv:Header>';

    $listADSLOrderRequest = '<ext:sendMessage>
                                     <message>
                                        <!--Optional:-->
                                        <id>' . $input_fun['id'] . '</id>
                                        <templateName>' . $input_fun['template_name'] . '</templateName>
                                        <communicationLanguage>' . $input_fun['communication_language'] . '</communicationLanguage>
                                        <messageType>' . $input_fun['message_type'] . '</messageType>
                                        <receiverReference>' . $input_fun['receiver_reference'] . '</receiverReference>
                                        <!--Optional:-->
                                        <status>' . $input_fun['status'] . '</status>
                                        <!--Optional:-->
                                        <sender>
                                           <username>' . $input_fun['sender_user_name'] . '</username>
                                           <password>' . $input_fun['sender_password'] . '</password>
                                           <!--Optional:-->
                                           <optionalUser>' . $input_fun['sender_optional_user'] . '</optionalUser>
                                        </sender>
                                        <!--Zero or more repetitions:-->
                                        <templateAttributes>
                                           <name>' . $input_fun['template_attributes_name'] . '</name>
                                           <value>' . $input_fun['template_attributes_value'] . '</value>
                                        </templateAttributes>
                                        <!--Optional:-->
                                        <finalMessage>' . $input_fun['final_message'] . '</finalMessage>
                                        <!--Optional:-->
                                        <sentDate>' . $input_fun['sent_date'] . '</sentDate>
                                     </message>
                                  </ext:sendMessage>';

    $SOAPBody = '<soapenv:Body>' . $listADSLOrderRequest . '</soapenv:Body></soapenv:Envelope>';
    $finalSOAP = $SOAPEnvelope . $SOAPHeader . $SOAPBody;
    $headers = array(
        'Content-Type: text/xml; charset=utf-8',
        'Content-Length: ' . strlen($finalSOAP),
        'SOAPAction: "sendMessage'
    );

    $url = $input_fun['wsdl_url'];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, TRUE);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $finalSOAP);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    $result = curl_exec($ch);
    require_once('oozfw/lib/ooz_xml.class.php');
    $result = XML::XMLtoArray($result);

    if (isset($result['S:ENVELOPE']['S:BODY']['NS2:SENDMESSAGERESPONSE']['MESSAGEID'])) {
        return TRUE;
    } else {
        return FALSE;
    }
}

function newLogEntry($itemID) {
    $columnArray = array('custom_field_3');
    $condition = "WHERE item_id = '" . $itemID . "'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    
    
    if($row['custom_field_3']=='Closed'){
         header('Location:index.php');
    }
    
    // Create form
    $html = Render::startForm("index.php?controller=" . $_GET['controller'] . "&subcontroller=app_oneorzeroreportmanager_manage&option=add_log_entry", 'POST', 'newLogEntry');
    $showLog = (OOZ_SET_LOG_ENTRY == 'yes') ? '&log_entry=yes' : '';
    $attachments = (OOZ_SET_ATTACHMENTS == 'yes') ? '&attachments=yes' : '';
//    $url = Render::url('index.php?controller=item_management_main&subcontroller=item_management_manage&option=show_item&item_id=' . $itemID . $showLog.$attachments, OOZ_TXT_385, 'URL');
    $url = Render::url('new/index.php/tickets/edit_ticket?ticket_id=' . $itemID, OOZ_TXT_385, 'URL');
    $tableRows = Render::tableData('2', '', array('left'), '', 'section-title', array('<div><span>' . Render::languageAlias('OOZ_LA_244', 'OOZ_TXT_244') . '  ' . $url . '</span></div>'), 'row');
    $templet = '<strong>' . 'Select Templet ' . '</strong>' . "&nbsp;&nbsp;&nbsp;" . showTemplet($_GET['type_id']);
    $tableRows .= Render::tableData('', '', 'left', '', 'tdc1', array($templet), 'row');
    $logField = Render::textA('message', '', OOZ_SET_FORM_FIELD_HEIGHT, OOZ_SET_FORM_FIELD_WIDTH, 'formField', 'id ="message"  onkeypress="textCounter(\'message\',\'counter\',160);"');
    $tableRows .= Render::tableData('', '', 'left', '', 'tdc1', array($logField), 'row');
    $textRead = Render::textBox("counter", "160", "", "\" id='counter'  readonly \"");
    $messagelenght = array('<strong>' . ' Number of characters left...' . '</strong>', $textRead);
    $tableRows .= Render::hiddenField('counter" id = "counter" "', $messagelenght); //('', array('1%', '99%'), array('left', 'left'), '', array('tdform', 'tdformIndent'), $messagelenght, 'row');
    $roleIDs = array(2, 3, 4, 5);
    $roleNames = array(OOZ_TXT_192, OOZ_TXT_193, OOZ_TXT_194, OOZ_TXT_303);
    $logField = Render::menu('role_id', $roleIDs, $roleNames, 5, 'formField') . ' - ' . OOZ_TXT_470;
    $tableRows .= Render::tableData('', '', array('left'), '', 'tdc1', array('<strong>' . OOZ_TXT_469 . '</strong>: ' . $logField), 'row');
    $html .= Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
    $html .= Render::hiddenField('id', $itemID);
    $html .= Render::hiddenField('group', '');
    $html .= Render::hiddenField('status', '');
    $html .= Render::hiddenField('type_id', $_GET['type_id']);
    $html .= Render::hiddenField('problemTypeTemplate', '');
    $buttonArray[] = Render::formButton('submit', 'submit_button', OOZ_TXT_74, 'formButton');
    $buttonArray[] = Render::formButton('reset', 'reset', OOZ_TXT_75, 'formButton');
    $html .= Render::endFormButtons($buttonArray, '1', '2');
    define('OOZ_BODY', $html);
    define('OOZ_HEADING', Render::languageAlias('OOZ_LA_243', 'OOZ_TXT_243'));
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function log_Speed($itemID, $accountNumber) {
    // Create form


    $client = new nusoap_client(MATRIXURL . 'webservice/server.php?wsdl', true);
    $input['account'] = $accountNumber;
    $MaxAttainableSpeed = $client->call("getMaxAttainableSpeed", $input);


    $html = Render::startForm("index.php?controller=" . $_GET['controller'] . "&subcontroller=app_oneorzeroreportmanager_manage&option=add_log_entry", 'POST', 'newLogEntry');
    $showLog = (OOZ_SET_LOG_ENTRY == 'yes') ? '&log_entry=yes' : '';
    $attachments = (OOZ_SET_ATTACHMENTS == 'yes') ? '&attachments=yes' : '';
//    $url = Render::url('index.php?controller=item_management_main&subcontroller=item_management_manage&option=show_item&item_id=' . $itemID . $showLog.$attachments, OOZ_TXT_385, 'URL');
    $url = Render::url('new/index.php/tickets/edit_ticket?ticket_id=' . $itemID, OOZ_TXT_385, 'URL');
    $tableRows = Render::tableData('2', '', array('left'), '', 'section-title', array('<div><span>' . Render::languageAlias('OOZ_LA_244', 'OOZ_TXT_244') . ' - ' . $url . '</span></div>'), 'row');
    $logField = Render::textA('message', 'Max Attainable Speed : ' . $MaxAttainableSpeed, OOZ_SET_FORM_FIELD_HEIGHT, OOZ_SET_FORM_FIELD_WIDTH, 'formField', "readonly=readonly");
    $tableRows .= Render::tableData('', '', 'left', '', 'tdc1', array($logField), 'row');
    $textRead = Render::textBox("counter", "160", "", "\" id='counter'  readonly \"");
    $messagelenght = array('<strong>' . ' Number of characters left...' . '</strong>', $textRead);
    $tableRows .= Render::hiddenField('counter" id = "counter" "', $messagelenght); //('', array('1%', '99%'), array('left', 'left'), '', array('tdform', 'tdformIndent'), $messagelenght, 'row');
    $roleIDs = array(2, 3, 4, 5);
    $roleNames = array(OOZ_TXT_192, OOZ_TXT_193, OOZ_TXT_194, OOZ_TXT_303);
    $logField = Render::menu('role_id', $roleIDs, $roleNames, 5, 'formField') . ' - ' . OOZ_TXT_470;
    $tableRows .= Render::tableData('', '', array('left'), '', 'tdc1', array('<strong>' . OOZ_TXT_469 . '</strong>: ' . $logField), 'row');
    $html .= Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
    $html .= Render::hiddenField('id', $itemID);
    $html .= Render::hiddenField('group', '');
    $html .= Render::hiddenField('status', '');
    $buttonArray[] = Render::formButton('submit', 'submit_button', OOZ_TXT_74, 'formButton');
    $buttonArray[] = Render::formButton('reset', 'reset', OOZ_TXT_75, 'formButton');
    $html .= Render::endFormButtons($buttonArray, '1', '2');
    define('OOZ_BODY', $html);
    define('OOZ_HEADING', Render::languageAlias('OOZ_LA_243', 'OOZ_TXT_243'));
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function showTemplet_bulksms() {
    $columnArray = array('*');
    $condition = " WHERE type = 'SMS 'ORDER BY templet ASC";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'sms_templet', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $i = '1';
    $selectedValues = "------------";
    $listValues['0'] = "";
    $listDisplayValues['0'] = "-----------";
    while ($row = DB::fetchArray($result)) {

        $listValues[$i] = $row['templet'];
        $listDisplayValues[$i] = $row['title'];
        $i++;
    }
    return Render::menu('sms_templet', $listValues, $listDisplayValues, @$selectedValues, 'formField', 'id = "sms_templet" onChange="javascript:return handleOnCh(\'sms_templet\',this.value)"');
}

function showTemplet($id) {
    $columnArray = array('*');
    if ($id == 4 || $id == 6214) { // CR# 6669
        $type = 'Commnet Maintenance Report';
    } else if ($id == 145671) {
        $type = 'Commnet Returned from FCC';
    } else if ($id == 4014) {
        $type = 'Commnet maintenance TE';
    } else if ($id == 14567) {
        $type = 'Commnet Pending FCC';
    } else if ($id == 680) {
        $type = 'Commnet Pending Fixing TE-IU';
    } else {
        $type = 'Commnet Maintenance visit';
    }
    $sql = "SELECT " . OOZ_SET_TABLE_PREFIX . "sms_templet.*, group_name , menu_value
            from " . OOZ_SET_TABLE_PREFIX . "sms_templet left join " . OOZ_SET_TABLE_PREFIX . "groups
            on group_id=groupTO left join " . OOZ_SET_TABLE_PREFIX . "custom_field_menu_values on menu_value_id=statusTO
            where custom_field_id='3' and type = '" . $type . "'";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $i = '1';
    $selectedValues = "------------";
    $listValues['0'] = "";
    $listDisplayValues['0'] = "-----------";
    while ($row = DB::fetchArray($result)) {
        if ($row['problemType'] != '') {
            $problemTypeTemplate = ',,' . $row['problemType'];
        } else {
            $problemTypeTemplate = '';
        }
        $listValues[$i] = $row['templet'] . ',,' . $row['menu_value'] . ',,' . $row['groupTO'] . ',,' . $row['group_name'] . $problemTypeTemplate;
        $listDisplayValues[$i] = $row['title'];
        $i++;
    }
    return Render::menu('sms_templet', $listValues, $listDisplayValues, @$selectedValues, 'formField', 'id ="sms_templet" onChange="javascript:return handleOnChAlert(\'sms_templet\',this.value)"');
}

function addLogEntry($itemID, $showInformation = true, $executeAction = true) {
    // Remove unwanted form variables
    unset($_POST['submit_button'], $_POST['reset']);
    // Get new log id and sequence
    //$LogID = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'id');
    $condition = "WHERE item_id='$itemID'";
    $SequenceID = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_item_sequence', $condition);
    $log_status_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_status_sequence', $condition);
    $log_priority_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_priority_sequence', $condition);
    $log_suppGroup_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_supportgroup_sequence', $condition);
    $log_supporter_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_supporter_sequence', $condition);
    if ($_POST['comment'] != null) {
        $comment = $_POST['comment'];
    } elseif ($_POST['message']) {
        $comment = $_POST['message'];
    } else {
        $comment = $_POST['log_entry'];
    }
    // Add log entry
    //$columnArray['id'] = $LogID;
    $columnArray['id'] = NULL;
    $columnArray['item_id'] = $itemID;
    $columnArray['create_date'] = time();
    $columnArray['item_identifier'] = 0; //0 Reserved for item log update
    $columnArray['log_item_sequence'] = $SequenceID;
    $columnArray['log_text'] = $comment;
    $columnArray['security_id'] = $_SESSION['access_user_id'];
    $columnArray['role_id'] = $_POST['role_id'];
    $columnArray['log_status_sequence'] = $log_status_seq;
    $columnArray['status_text'] = "";
    $columnArray['log_priority_sequence'] = $log_priority_seq;
    $columnArray['priority_text'] = "";
    $columnArray['log_supportgroup_sequence'] = $log_suppGroup_seq;
    $columnArray['support_group'] = "";
    $columnArray['log_supporter_sequence'] = $log_supporter_seq;
    $columnArray['supporter_text'] = "";
    // Insert into log table
    $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    // Update entry in item table
    $condition = "WHERE item_id = '$itemID'";
    $itemColumnArray['core_log_updated'] = $columnArray['create_date'];
    $itemColumnArray['lastLogId'] = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'id', $condition);
    if ($_POST['group']) {

        // Select the previous status to use it when check on function FCC
        $condition_previous_group = "WHERE item_id='$itemID'";
        $col_previous_group = array('group_security, custom_field_18');
        $sql_previous_group = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $col_previous_group, $condition);
        $result_previous_group = DB::query($sql_previous_group, DSN, OOZ_SET_SHOW_SQL);
        $row_previous_group = DB::fetchArray($result_previous_group);
        //CR#25363
        if ($_POST['group'] == 20 && $_POST['group'] != $row_previous_group['group_security']) {
            $problem_transfer = $_POST['problemTypeTemplate'];
            if (!empty($problem_transfer)) {
                $problem_transfer = $row_previous_group['custom_field_18'];
            }

            $IU_transfer_problem = array('Data Down', 'Voice Down', 'Data and Voice Down', 'Wrong Card and Port', 'BLQ', 'Physical Instability', 'Voice Overlapping');
            $problem_error_messages = 'Problem must be one of the follows:(Data Down, Voice Down, Data and Voice Down, Wrong Card and Port, BLQ, Physical Instability, Voice Overlapping';
            if ($row_previous_group['group_security'] == 40) {
                $IU_transfer_problem[] = 'Change Frame';
                $problem_error_messages .= ', Change Frame';
            }

            $problem_error_messages .= ').';

            if (!in_array($problem_transfer, $IU_transfer_problem)) {
                $html = Render::showResponse($problem_error_messages, Render::url('index.php?controller=item_management_main&subcontroller=item_management_manage&option=get_Logs&id=' . $itemID, 'View All Updates', 'URL'));
                define('OOZ_HEADING', Render::languageAlias('OOZ_LA_243', 'OOZ_TXT_243'));
                define('OOZ_BODY', $html);
                Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
                exit();
            }
        }

        $itemColumnArray['group_security'] = $_POST['group'];
        //$LogID = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'id');
        $condition = "WHERE item_id='$itemID'";
        $SequenceID = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_item_sequence', $condition);
        $log_status_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_status_sequence', $condition);
        $log_priority_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_priority_sequence', $condition);
        $log_suppGroup_seq = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_supportgroup_sequence', $condition);
        $log_supporter_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_supporter_sequence', $condition);
        // Add log entry
        //$columnArray['id'] = $LogID;
        $columnArray['id'] = NULL;
        $columnArray['item_id'] = $itemID;
        $columnArray['create_date'] = time();
        $columnArray['item_identifier'] = 0; //0 Reserved for item log update
        $columnArray['log_item_sequence'] = $SequenceID;
        $columnArray['log_text'] = "";
        $columnArray['security_id'] = $_SESSION['access_user_id'];
        $columnArray['role_id'] = $_POST['role_id'];
        $columnArray['log_status_sequence'] = $log_status_seq;
        $columnArray['status_text'] = "";
        $columnArray['log_priority_sequence'] = $log_priority_seq;
        $columnArray['priority_text'] = "";
        $columnArray['log_supportgroup_sequence'] = $log_suppGroup_seq;

        $condition = "WHERE group_id = '" . $_POST['group'] . "'";

        $result = DB::query('select group_name from ' . OOZ_SET_TABLE_PREFIX . 'groups WHERE group_id = \'' . $_POST['group'] . '\'', DSN, OOZ_SET_SHOW_SQL);
        while ($row = DB::fetchArray($result)) {
            $selectedGrName = $row['group_name'];
            //$listDisplayValues['0'] = $row['group_name'];
        }

        $columnArray['support_group'] = $selectedGrName;
        $columnArray['log_supporter_sequence'] = $log_supporter_seq;
        $columnArray['supporter_text'] = "";
        $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);

        if ($_POST['status']) {
            if ($_POST['type_id'] == 4) {
                $owngroup = 20;
            } else {
                $owngroup = 40;
            }

            // CR# 9264, by Hassan on April, 9th, 2014
            if ($_POST['group'] == 40) {
                $aimsItemColumnArray['aims_MVgroup_update_count'] = "aims_MVgroup_update_count+1";
                $aimsItemCondition = "WHERE item_id = '" . $itemID . "'";
                $sqlAimsItem = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $aimsItemColumnArray, $aimsItemCondition);
                $sqlAimsItem = str_replace("'aims_MVgroup_update_count+1'", "aims_MVgroup_update_count+1", $sqlAimsItem);
                //echo 'A='.$sqlAimsItem; die;
                DB::query($sqlAimsItem, DSN, OOZ_SET_SHOW_SQL);
                unset($sqlAimsItem);
            } elseif ($_POST['group'] == 20) {
                $aimsItemColumnArray['aims_IUgroup_update_count'] = "aims_IUgroup_update_count+1";
                $aimsItemCondition = "WHERE item_id = '" . $itemID . "'";
                $sqlAimsItem = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $aimsItemColumnArray, $aimsItemCondition);
                $sqlAimsItem = str_replace("'aims_IUgroup_update_count+1'", "aims_IUgroup_update_count+1", $sqlAimsItem);
                //echo 'B='.$sqlAimsItem; die;
                DB::query($sqlAimsItem, DSN, OOZ_SET_SHOW_SQL);
                unset($sqlAimsItem);
            }
            /////
            DB::query("INSERT INTO aims_item_group_transfare (item_id,user_id,fromGroupId,toGroupId,transfareDate,status)
                  VALUES ('" . $itemID . "','" . $_SESSION['access_user_id'] . "', '" . $owngroup . "', '" . $_POST['group'] . "', '" . time() . "', '" . $_POST['status'] . "')
", DSN, OOZ_SET_SHOW_SQL);
        }
    }
    if ($_POST['status']) {
        // Select the previous status to use it when check on function FCC
        $condition_previous_status = "WHERE item_id='$itemID'";
        $col_previous_status = array('custom_field_3');
        $sql_previous_status = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $col_previous_status, $condition_previous_status);
        $result_previous_status = DB::query($sql_previous_status, DSN, OOZ_SET_SHOW_SQL);
        $row_previous_status = DB::fetchArray($result_previous_status);
        if (isset($_POST['problemTypeTemplate']) && $_POST['problemTypeTemplate'] != '') {
            $itemColumnArray['custom_field_18'] = $_POST['problemTypeTemplate'];
        }
        $itemColumnArray['custom_field_3'] = $_POST['status'];
        //$LogID = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'id');
        $condition = "WHERE item_id='$itemID'";
        $SequenceID = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_item_sequence', $condition);
        $log_status_seq = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_status_sequence', $condition);
        $log_priority_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_priority_sequence', $condition);
        $log_suppGroup_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_supportgroup_sequence', $condition);
        $log_supporter_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_supporter_sequence', $condition);
        // Add log entry
        //$columnArray['id'] = $LogID;
        $columnArray['id'] = NULL;
        $columnArray['item_id'] = $itemID;
        $columnArray['create_date'] = time();
        $columnArray['item_identifier'] = 0; //0 Reserved for item log update
        $columnArray['log_item_sequence'] = $SequenceID;
        $columnArray['log_text'] = $_POST['message'];
        $columnArray['security_id'] = $_SESSION['access_user_id'];
        $columnArray['role_id'] = $_POST['role_id'];
        $columnArray['log_status_sequence'] = $log_status_seq;
        $columnArray['status_text'] = $_POST['status'];
        $columnArray['log_priority_sequence'] = $log_priority_seq;
        $columnArray['priority_text'] = "";
        $columnArray['log_supportgroup_sequence'] = $log_suppGroup_seq;
        $columnArray['support_group'] = "";
        $columnArray['log_supporter_sequence'] = $log_supporter_seq;
        $columnArray['supporter_text'] = "";
        $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    }

    $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $itemColumnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);

    //set SLA
    $columnArray = array('*');
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    setSLATime($itemID, $row['custom_field_25'], $row['custom_field_19'], $row['group_security'], $row['custom_field_3']);
    //end SLA
    // Check if group IU and status Open or Inprogress create ticket on FCC
    if ($_POST['group'] == '20' && ($_POST['status'] == 'Open' OR $_POST['status'] == 'In Progress' OR $_POST['status'] == 'Returned From FCC')) {
        // Check and create ticket on FCC when ticket created on TTS
        $problem_types_fcc_open = array('Data Down', 'Data and Voice Down', 'Voice Down', 'Voice Overlapping', 'Cross Connection', 'Change Frame');
        $problem_types_fcc_inprogress = array('BLQ', 'Physical Instability', 'Wrong Card and Port');
        if (($row['custom_field_19'] == 'ADSL' || $row['custom_field_19'] == 'Wi-Fi' || $row['custom_field_19'] == 'VDSL') && ((in_array($row['custom_field_18'], $problem_types_fcc_open) && $_POST['status'] == 'Open') OR (in_array($row['custom_field_18'], $problem_types_fcc_inprogress) && $_POST['status'] == 'In Progress'))) {
            $sql_get_pop_id = "SELECT POPId from aims_Pops_Zone WHERE POPName = '" . $row['custom_field_31'] . "'";
            $pop_id_res = DB::query($sql_get_pop_id, DSN, OOZ_SET_SHOW_SQL);
            $row_pop_id = DB::fetchArray($pop_id_res);
            $pop_id = $row_pop_id['POPId'];
            if ($row_previous_status['custom_field_3'] == 'Returned From FCC') {
                if (Render::check_create_or_reopen_fcc($itemID) == 'reopen') {
                    Render::reopen_fcc_ticket($itemID);
                } else {
                    Render::create_fcc_ticket($row['areacode'], $row['custom_field_25'], $itemID, $row['custom_field_42'], $row['custom_field_18'], $row['custom_field_37'], $pop_id, $row['custom_field_50']);
                }
            } else {
                Render::create_fcc_ticket($row['areacode'], $row['custom_field_25'], $itemID, $row['custom_field_42'], $row['custom_field_18'], $row['custom_field_37'], $pop_id, $row['custom_field_50']);
            }
        }
    }

    // Check if the previous status returned from FCC or pending FCC and current group not IU then close ticket on FCC
    else if ($row_previous_group['group_security'] == '20' && ($row_previous_status['custom_field_3'] == 'Pending FCC' OR $row_previous_status['custom_field_3'] == 'Returned From FCC')) {
        if ($_POST['status'] != $row_previous_status['custom_field_3'] OR $_POST['group'] != $row_previous_group['group_security']) {
            if ($row_previous_status['custom_field_3'] == 'Pending FCC') {
                // Call interruptFCCTicket
                Render::close_fcc_ticket($itemID, '1');
            } else {
                // Call closeFCCTicket
                Render::close_fcc_ticket($itemID);
            }
        }
    }



    if ($executeAction == true) {
        // Execute actions
        Actions::executeAction($itemID, 'log_entry', false);
    }
    if ($showInformation == true) {
        $html = Render::showResponse(OOZ_TXT_248, Render::url('index.php?controller=item_management_main&subcontroller=item_management_manage&option=get_Logs&id=' . $itemID, 'View All Updates', 'URL'));
        define('OOZ_HEADING', Render::languageAlias('OOZ_LA_243', 'OOZ_TXT_243'));
        define('OOZ_BODY', $html);
        Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
    }
}

function showMaintReportCSV() {
    $drpExc = $_GET['drpExc'];
    $drpFil = $_GET['drpFil'];
    $id = $_GET['id'];
    // Output to browser after emptying the output buffer
    ob_clean();
    header('Cache-control: private');
    header('Content-type: text/csv');
    header('Content-disposition:  attachment; filename="report.csv"');


    if ($id == 4 || $id == 4014) { // CR# 4014
        $group_security_selected = '20'; //for IU Maintenance
    } else {
        $group_security_selected = '40';  //for Maintenance Visit
    }

    /*
      if(isset($_POST['hh']))
      {
      $tnum = $_POST['hh'];
      $dh= date("G", time());
      $dm= date("i",time());
      $dt = time() - ($dh*60*60)- ($dm*60);
      $etime = $dt + ($_POST['hh']* 60 * 60)+($_POST['mm']*60);
      }else{
      $etime  = mktime(0, 0, 0, date("m")  , date("d"), date("Y"));
      }
     */
    $columnArray = array('item_id,custom_field_2 as priority ', 'custom_field_3 as status',
        'custom_field_22 as subref', 'custom_field_25 as dslphone', 'custom_field_31 as dslexchng',
        'custom_field_37  as frame', 'custom_field_38 as dslam', 'custom_field_39 as card ',
        'custom_field_40 as port', 'custom_field_18 as category');
    $condition = " WHERE true ";

    $client = new nusoap_client(MATRIXURL . 'webservice/matrixInterface.php?wsdl', true);

    if ($drpExc <> '') {

        $condition .= " AND custom_field_8 = '" . $drpExc . " 'and group_security ='" . $group_security_selected . "' and (custom_field_3='Open' or custom_field_3='In Progress') ";
    } else if ($drpFil == '2') {
        $City = array(array('cityCode' => '2'));
        $resofpop = $client->call("getExchangesByCities", array("cityCodes" => $City));
        foreach ($resofpop as $resPOP) {
            $cairoExchangesCommaSeparated .= $resPOP['exchangeId'] . ',';
        }
        $cairoExchangesCommaSeparated = substr($cairoExchangesCommaSeparated, 0, -1);
        $condition .= " AND custom_field_8 IN ($cairoExchangesCommaSeparated) AND group_security ='" . $group_security_selected . "' and (custom_field_3='Open' or custom_field_3='In Progress') ";
    } else if ($drpFil == '1') {

        $City = array(array('cityCode' => '3'), array('cityCode' => '45'), array('cityCode' => '46'), array('cityCode' => '47'));
        $resofpop = $client->call("getExchangesByCities", array("cityCodes" => $City));
        foreach ($resofpop as $resPOP) {
            $alexExchangesCommaSeparated .= $resPOP['exchangeId'] . ',';
        }
        $alexExchangesCommaSeparated = substr($alexExchangesCommaSeparated, 0, -1);
        $condition .= " AND custom_field_8 IN ($alexExchangesCommaSeparated) AND group_security ='" . $group_security_selected . "' and (custom_field_3='Open' or custom_field_3='In Progress')";
    } else if ($drpFil == '3') {
        $City = array(array('cityCode' => '50'), array('cityCode' => '57'));
        $resofpop = $client->call("getExchangesByCities", array("cityCodes" => $City));
        foreach ($resofpop as $resPOP) {
            $daqahliaExchangesCommaSeparated .= $resPOP['exchangeId'] . ',';
        }

        $daqahliaExchangesCommaSeparated = substr($daqahliaExchangesCommaSeparated, 0, -1);
        $condition .= " AND custom_field_8 IN ($daqahliaExchangesCommaSeparated) AND group_security ='" . $group_security_selected . "' and (custom_field_3='Open' or custom_field_3='In Progress')  ";
    } else if ($drpFil == '4') {
        $City = array(array('cityCode' => '65'), array('cityCode' => '88'), array('cityCode' => '92'), array('cityCode' => '93'), array('cityCode' => '95'), array('cityCode' => '96'), array('cityCode' => '97'));

        $resofpop = $client->call("getExchangesByCities", array("cityCodes" => $City));
        foreach ($resofpop as $resPOP) {
            $upperExchangesCommaSeparated .= $resPOP['exchangeId'] . ',';
        }


        $upperExchangesCommaSeparated = substr($upperExchangesCommaSeparated, 0, -1);
        $condition .= " AND custom_field_8 IN ($upperExchangesCommaSeparated) AND group_security ='" . $group_security_selected . "' and (custom_field_3='Open' or custom_field_3='In Progress') ";
    } else if ($drpFil == '5') {
        $resofCity = $client->call("list_cities", array());
        $notGovernorates = array(2, 3, 45, 46, 47, 50, 57, 65, 88, 92, 93, 95, 96, 97);
        foreach ($resofCity as $resCity) {
            $cityCodes[] = $resCity['citycode'];
        }
        $governoratesCodes = array_diff($cityCodes, $notGovernorates);
        foreach ($governoratesCodes as $cityCode) {
            $City[] = array('cityCode' => $cityCode);
        }

        $resofpop = $client->call("getExchangesByCities", array("cityCodes" => $City));
        foreach ($resofpop as $resPOP) {
            $otherExchangesCommaSeparated .= $resPOP['exchangeId'] . ',';
        }
        $otherExchangesCommaSeparated = substr($otherExchangesCommaSeparated, 0, -1);
        $condition .= " AND custom_field_8 IN ($otherExchangesCommaSeparated) AND group_security ='" . $group_security_selected . "' and (custom_field_3='Open' or custom_field_3='In Progress') ";
    } else {
        $condition .= " AND group_security ='" . $group_security_selected . "' and (custom_field_3='Open' or custom_field_3='In Progress') ";
    }
    $condition .= "";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
    //echo $sql;
    //die();
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $totalTicktes = DB::numRows($result);






    $tableHeadings .= Render::languageAlias('OOZ_LA_317', 'OOZ_TXT_317') . ',Transfer date,' . Render::languageAlias('OOZ_LA_318', 'OOZ_TXT_318') . ',' .
            Render::languageAlias('OOZ_LA_319', 'OOZ_TXT_319') . ',' . Render::languageAlias('OOZ_LA_320', 'OOZ_TXT_320') . ',' .
            Render::languageAlias('OOZ_LA_321', 'OOZ_TXT_321') . ',' . Render::languageAlias('OOZ_LA_322', 'OOZ_TXT_322') . ',' .
            Render::languageAlias('OOZ_LA_323', 'OOZ_TXT_323') . ',' . Render::languageAlias('OOZ_LA_324', 'OOZ_TXT_324') . ',' .
            Render::languageAlias('OOZ_LA_325', 'OOZ_TXT_325') . ',' . Render::languageAlias('OOZ_LA_326', 'OOZ_TXT_326') . ',' .
            Render::languageAlias('OOZ_LA_327', 'OOZ_TXT_327') . " ,\n ";

    echo $tableHeadings;

    $i = 0;
    if (DB::numRows($result) > 0) {
        while ($row = DB::fetchArray($result)) {
            $cellData = $row['subref'] . ',';
            $SqlData = "SELECT item_id , max( `log_supportgroup_sequence` ) , create_date FROM `aims_core_log`
                      WHERE `support_group` = 'IU Maintenance' AND item_id = " . $row['item_id'] . " GROUP BY `item_id`";
            $resultDate = DB::query($SqlData, DSN, OOZ_SET_SHOW_SQL);
            while ($rowDate = DB::fetchArray($resultDate)) {

                $itemdate[$rowDate['item_id']] = $rowDate['create_date'];
            }
            $cellData .= date('Y-m-d h:m:s a', $itemdate[$row['item_id']]) . ',';
            $cellData .= $row['dslphone'] . ',';
            $cellData .= $row['dslexchng'] . ',';
            $cellData .= $row['frame'] . ',';
            $cellData .= $row['dslam'] . ',';
            $cellData .= $row['card'] . ',';
            $cellData .= $row['port'] . ',';
            $cellData .= $row['category'] . ',';
            $cellData .= $row['item_id'] . ',';
            $cellData .= getIUCount($row['item_id'], $id) . ',';
            $cellData .= $row['priority'] . " ,\n ";

            $i++;
            echo $cellData;
            unset($cellData);
        }
    }
    exit;
}

function statusUpdate($itemID, $status) {
    //get the status from database
    $columnArray = array('custom_field_3, group_security');
    $condition = "WHERE item_id = '" . $itemID . "'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);

    // call functions closeFCCTicket or interruptFCCTicket
    if ($row['group_security'] == '20') {
        if ($_POST['custom_field_3'] == 'Closed' || ($row['group_security'] != $_POST['group_security'])) {
            if ($row['custom_field_3'] == 'Pending FCC') {
                // Call interruptFCCTicket
                Render::close_fcc_ticket($itemID, '1');
            } else { //if($row['custom_field_3'] == 'Returned From FCC') {
                // Call closeFCCTicket
                Render::close_fcc_ticket($itemID);
            }
        }
    }

    if ($row['custom_field_3'] != $status) {
        unset($columnArray, $condition);
        // Get new log id and sequence
        //$LogID = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'id');
        $condition = "WHERE item_id='$itemID'";
        $SequenceID = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_status_sequence', $condition);
        $log_item_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_item_sequence', $condition);
        $log_priority_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_priority_sequence', $condition);
        $log_suppGroup_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_supportgroup_sequence', $condition);
        $log_supporter_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_supporter_sequence', $condition);
        // Add log entry
        //$columnArray['id'] = $LogID;
        $columnArray['id'] = NULL;
        $columnArray['item_id'] = $itemID;
        $columnArray['create_date'] = time();
        $columnArray['item_identifier'] = 1; //1 Reserved for item status update
        $columnArray['log_item_sequence'] = $log_item_seq;
        $columnArray['log_text'] = "";
        $columnArray['security_id'] = $_SESSION['access_user_id'];
        $columnArray['role_id'] = $_POST['role_id'];
        $columnArray['log_status_sequence'] = $SequenceID;
        $columnArray['status_text'] = $status;
        $columnArray['log_priority_sequence'] = $log_priority_seq;
        $columnArray['priority_text'] = "";
        $columnArray['log_supportgroup_sequence'] = $log_suppGroup_seq;
        $columnArray['support_group'] = "";
        $columnArray['log_supporter_sequence'] = $log_supporter_seq;
        $columnArray['supporter_text'] = "";
        // Insert into log table
        $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
        DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    }
}

function groupUpdate($itemID, $group) {
    $columnArray = array('group_security', 'custom_field_3', 'custom_field_19', 'custom_field_18');
    $condition = "WHERE item_id = '" . $itemID . "'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    if ($row['group_security'] != $group) {

        // FCC integrated , Close ticket on FCC
        // call functions closeFCCTicket or interruptFCCTicket
        if ($row['group_security'] == '20') {
            if ($_POST['custom_field_3'] == 'Closed' || ($row['group_security'] != $_POST['group_security'])) {
                if ($row['custom_field_3'] == 'Pending FCC') {
                    // Call interruptFCCTicket
                    Render::close_fcc_ticket($itemID, '1');
                } else { //if($row['custom_field_3'] == 'Returned From FCC') {
                    // Call closeFCCTicket
                    Render::close_fcc_ticket($itemID);
                }
            }
        }

        /*
          // FCC integrated , Close ticket on FCC
          if($row['group_security'] == '20' && $_POST['status'] != 'Closed')
          {
          if ($row['custom_field_3'] == 'Pending FCC') {
          // Call interruptFCCTicket
          Render::close_fcc_ticket($itemID, '1');
          } else if($row['custom_field_3'] == 'Returned From FCC') {
          // Call closeFCCTicket
          Render::close_fcc_ticket($itemID);
          }
          }
         */
        // Check and create ticket on FCC when ticket transfered on TTS
        $problem_types_fcc_open = array('Data Down', 'Data and Voice Down', 'Voice Down', 'Voice Overlapping', 'Cross Connection', 'Change Frame');
        $problem_types_fcc_inprogress = array('BLQ', 'Physical Instability', 'Wrong Card and Port');
        if ($_POST['drpGroup'] == 20 && ($row['custom_field_19'] == 'ADSL' || $row['custom_field_19'] == 'Wi-Fi' || $row['custom_field_19'] == 'VDSL') && ((in_array($row['custom_field_18'], $problem_types_fcc_open) && $_POST['status'] == 'Open') OR (in_array($row['custom_field_18'], $problem_types_fcc_inprogress) && $_POST['status'] == 'In Progress'))) {
            $sql_get_pop_id = "SELECT POPId from aims_Pops_Zone WHERE POPName = '" . $_POST['custom_field_31'] . "'";
            $pop_id_res = DB::query($sql_get_pop_id, DSN, OOZ_SET_SHOW_SQL);
            $row_pop_id = DB::fetchArray($pop_id_res);
            $pop_id = $row_pop_id['POPId'];
            Render::create_fcc_ticket($_POST['areacode'], $_POST['custom_field_25'], $itemID, $_POST['custom_field_42'], $_POST['custom_field_18'], $_POST['custom_field_37'], $pop_id, $_POST['custom_field_50']);
        }

        if ($_POST['status'] == '')
            $status = $row['custom_field_3'];
        else
            $status = $_POST['status'];

        // CR# 9264, by Hassan on April, 9th, 2014
        if ($group != 20) {
            $aimsItemColumnArray['aims_IUgroup_update_count'] = aims_IUgroup_update_count + 1;
            $aimsItemCondition = "WHERE item_id = '" . $itemID . "'";
            $sqlAimsItem = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $aimsItemColumnArray, str_replace("'", "", $aimsItemCondition));
            $sqlAimsItem = str_replace("'aims_IUgroup_update_count+1'", "aims_IUgroup_update_count+1", $sqlAimsItem);
            DB::query($sqlAimsItem, DSN, OOZ_SET_SHOW_SQL);
            //echo 'C='.$sqlAimsItem; die;
            unset($aimsItemColumnArray);
        } elseif ($group != 40) {
            $aimsItemColumnArray['aims_MVgroup_update_count'] = aims_MVgroup_update_count + 1;
            $aimsItemCondition = "WHERE item_id = '" . $itemID . "'";
            $sqlAimsItem = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $aimsItemColumnArray, str_replace("'", "", $aimsItemCondition));
            $sqlAimsItem = str_replace("'aims_IUgroup_update_count+1'", "aims_IUgroup_update_count+1", $sqlAimsItem);
            DB::query($sqlaimsItem, DSN, OOZ_SET_SHOW_SQL);
            //echo 'D='.$sqlAimsItem; die;
            unset($aimsItemColumnArray);
            /////
        }
        DB::query("INSERT INTO `aims_item_group_transfare` (`id` ,`item_id` ,`user_id` ,`fromGroupId` ,`toGroupId` ,`transfareDate` ,`status` ) VALUES (NULL , '" . $itemID . "', '" . $_SESSION['access_user_id'] . "', '" . $row['group_security'] . "', '" . $group . "', '" . time() . "', '" . $status . "')", DSN, OOZ_SET_SHOW_SQL);
        unset($columnArray, $condition);
        // Get new log id and sequence
        //$LogID = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'id');
        $condition = "WHERE item_id='$itemID'";
        $SequenceID = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_supportgroup_sequence', $condition);
        $log_item_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_item_sequence', $condition);
        $log_priority_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_priority_sequence', $condition);
        $log_status_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_status_sequence', $condition);
        $log_supporter_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_supporter_sequence', $condition);
        // get group name
        $groupCol = array('group_name');
        $condition = "WHERE group_id = '" . $group . "'";
        $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups', $groupCol, $condition);
        $resultOfGp = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        $rowGp = DB::fetchArray($resultOfGp);
        unset($sql, $condition);
        // Add log entry
        //$columnArray['id'] = $LogID;
        $columnArray['id'] = NULL;
        $columnArray['item_id'] = $itemID;
        $columnArray['create_date'] = time();
        $columnArray['item_identifier'] = 3; //3 Reserved for group update
        $columnArray['log_item_sequence'] = $log_item_seq;
        $columnArray['log_text'] = "";
        $columnArray['security_id'] = $_SESSION['access_user_id'];
        $columnArray['role_id'] = $_POST['role_id'];
        $columnArray['log_status_sequence'] = $log_status_seq;
        $columnArray['status_text'] = "";
        $columnArray['log_priority_sequence'] = $log_priority_seq;
        $columnArray['priority_text'] = "";
        $columnArray['log_supporter_sequence'] = $log_supporter_seq;
        $columnArray['supporter_text'] = "";
        $columnArray['log_supportgroup_sequence'] = $SequenceID;
        $columnArray['support_group'] = $rowGp['group_name'];
        // Insert into log table
        $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    }
}

function supporterUpdate($itemID, $supporter) {
    $columnArray = array('user_security');
    $condition = "WHERE item_id = '" . $itemID . "'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    if ($row['user_security'] != $supporter) {
        unset($columnArray, $condition);
        // Get new log id and sequence
        //$LogID = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'id');
        $condition = "WHERE item_id='$itemID'";
        $SequenceID = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_supporter_sequence', $condition);
        $log_item_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_item_sequence', $condition);
        $log_priority_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_priority_sequence', $condition);
        $log_status_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_status_sequence', $condition);
        $log_suppGp_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_supportgroup_sequence', $condition);

        // Add log entry
        //$columnArray['id'] = $LogID;
        $columnArray['id'] = NULL;
        $columnArray['item_id'] = $itemID;
        $columnArray['create_date'] = time();
        $columnArray['item_identifier'] = 4; //4 Reserved for supporter update
        $columnArray['log_item_sequence'] = $log_item_seq;
        $columnArray['log_text'] = "";
        $columnArray['security_id'] = $_SESSION['access_user_id'];
        $columnArray['role_id'] = $_POST['role_id'];
        $columnArray['log_status_sequence'] = $log_status_seq;
        $columnArray['status_text'] = "";
        $columnArray['log_priority_sequence'] = $log_priority_seq;
        $columnArray['priority_text'] = "";
        $columnArray['log_supportgroup_sequence'] = $log_suppGp_seq;
        $columnArray['support_group'] = "";
        $columnArray['log_supporter_sequence'] = $SequenceID;
        ////to get user name
        $column = array('user_name');
        $cond = "WHERE user_id ='" . $supporter . "'";
        $sqlu = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $column, $cond);
        $resultu = DB::query($sqlu, DSN, OOZ_SET_SHOW_SQL);
        $row = DB::fetchArray($resultu);
        $columnArray['supporter_text'] = addslashes($row['user_name']);
        // Insert into log table
        $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
        DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    }
}

function showReportSearch($id) {
    $columnArray = array('saved_searches');
    $condition = "WHERE report_id = '" . $id . "'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'ooz_reportmanager_reports', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    savedSearch($row['saved_searches'], $_SESSION['access_user_id'], @$_GET['global']);
}

function savedSearch($searchID, $userID, $global = false, $rss = false) {
    $sql = "SELECT * FROM " . OOZ_SET_TABLE_PREFIX . "saved_searches WHERE search_id = '$searchID'";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    define('SEARCH_NAME', $row['search_name']);
    $sql = str_replace('session_user', $_SESSION['access_user_id'], $row['saved_search_sql']);
    showItems(DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL), '', 'item_id DESC', $_SESSION['access_user_id'], $row["saved_search_sql"]);
}

function showItems($itemIDArray, $itemID = '', $orderSQL = '', $userID, $savedSearch = '') {
    $knowledgeArticlesArray = array();
    if (is_array($itemIDArray)) {
        if ($_SESSION['access_role_id'] > 1) { //Everyone except admins and global admins
            // Get all items by user assignment
            $sql = "SELECT item_id FROM " . OOZ_SET_TABLE_PREFIX . "items WHERE (user_security = '" . $_SESSION['access_user_id'] . "' OR creator_security = '" . $_SESSION['access_user_id'] . "')";
            if (DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL)) {
                $userItemArray = DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL);
            }
            // Get all items by group assignment
            $sql = "SELECT groups FROM " . OOZ_SET_TABLE_PREFIX . "group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "'";
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            $row = DB::fetchArray($result);
            $groupArray = explode('}-{', $row['groups']);
            $i = 0;
            foreach ($groupArray as $group) {
                $sql = "SELECT item_id FROM " . OOZ_SET_TABLE_PREFIX . "items WHERE group_security ='" . $group . "'";
                $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                if (DB::numRows($result) > 0) {
                    $itemArray = DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL);
                    $groupItemArray = ($i == 0) ? $itemArray : array_merge($groupItemArray, $itemArray);
                    $i++;
                }
            }
            if (!is_array(@$userItemArray)) {
                $userItemArray[] = '';
            }
            if (!is_array(@$groupItemArray)) {
                $groupItemArray[] = '';
            }
            $userItemArray = array_unique(array_merge($groupItemArray, $userItemArray));
        } else {
            // Get all items is is administrator (for searching only)
            $sql = "SELECT item_id FROM " . OOZ_SET_TABLE_PREFIX . "items";
            if (DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL)) {
                $userItemArray = DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL);
            }
        }
        // Get data from database
        $columnArray = array();
        $headTitle = array();
        $headFields = array();
        if ($savedSearch != '') {
            $savedSearch2 = substr($savedSearch, 6);
            $orderSQL = (stripos($savedSearch2, "order by")) ? substr($savedSearch2, strripos($savedSearch2, "order by") + 8) : "";
            $savedSearch2 = substr($savedSearch2, 0, strripos($savedSearch2, "from"));
            $tmpArray = explode(',', $savedSearch2);
            //Build saved searches heading
            foreach ($tmpArray as $key => $value) {
                $tmpvars1 = explode(" ", $value);
                $columnArray[] = $tmpvars1[1];
                $headFields[] = "disp_" . $tmpvars1[1];
                switch (trim($value)) {
                    case 'item_id':
                        $headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'item_id\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_102', 'OOZ_TXT_102') . '</strong></a>', $_SESSION['access_role_id'], 4);
                        break;
                    case 'item_title':
                        $headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'item_title\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_84', 'OOZ_TXT_84') . '</strong></a>', $_SESSION['access_role_id'], 4);
                        break;
                    case 'create_date':
                        $headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'create_date\'; document.repform.submit()" class="URL"><strong>' . OOZ_TXT_225 . '</strong></a>', $_SESSION['access_role_id'], 4);
                        break;
                    case 'item_type_id':
                        $headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'item_type_id\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_226', 'OOZ_TXT_226') . '</strong></a>', $_SESSION['access_role_id'], 4);
                        break;

                    case 'creator_security':
                        $headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'creator_security\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_551', 'OOZ_TXT_551') . '</strong></a>', $_SESSION['access_role_id'], 4);
                        break;
                    case 'user_security':
                        $headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'user_security\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_269', 'OOZ_TXT_269') . '</strong></a>', $_SESSION['access_role_id'], 4);
                        break;


                    default:
                        $tmpvars = explode("_", $tmpvars1[1]);
                        $headsql = "SELECT custom_field_name FROM " . OOZ_SET_TABLE_PREFIX . "custom_fields WHERE custom_field_id = " . $tmpvars[count($tmpvars) - 1];
                        $headresult = DB::query($headsql, DSN, OOZ_SET_SHOW_SQL);
                        $headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'custom_field_' . $tmpvars[count($tmpvars) - 1] . ' \'; document.repform.submit()" class="URL"><strong>' . DB::firstResult($headresult) . '</strong></a>', $_SESSION['access_role_id'], 4);
                        unset($tmpvars1);
                        unset($tmpvars);
                }
            }
        } else {
            //build POSTed search hading
            if (is_array($_POST)) {
                foreach ($_POST as $key => $value) {
                    if (substr($key, 0, 4) == "disp") {
                        $columnArray[] = substr($key, 5);
                        $headFields[] = $key;
                        if (substr($key, 5, 6) == "custom") {
                            $tmpvars = explode("_", $key);
                            $headsql = "SELECT custom_field_name FROM " . OOZ_SET_TABLE_PREFIX . "custom_fields WHERE custom_field_id = " . $tmpvars[count($tmpvars) - 1];
                            $headresult = DB::query($headsql, DSN, OOZ_SET_SHOW_SQL);
                            $headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'custom_field_' . $tmpvars[count($tmpvars) - 1] . '\'; document.repform.submit()" class="URL"><strong>' . DB::firstResult($headresult) . '</strong></a>', $_SESSION['access_role_id'], 4);
                            unset($tmpvars);
                        } else {
                            switch ($key) {
                                case 'disp_item_id':
                                    $headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'item_id\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_102', 'OOZ_TXT_102') . '</strong></a>', $_SESSION['access_role_id'], 4);
                                    break;
                                case 'disp_item_title':
                                    $headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'item_title\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_84', 'OOZ_TXT_84') . '</strong></a>', $_SESSION['access_role_id'], 4);
                                    break;
                                case 'disp_create_date':
                                    $headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'create_date\'; document.repform.submit()" class="URL"><strong>' . OOZ_TXT_225 . '</strong></a>', $_SESSION['access_role_id'], 4);
                                    break;
                                case 'disp_item_type_id':
                                    $headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'item_type_id\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_226', 'OOZ_TXT_226') . '</strong></a>', $_SESSION['access_role_id'], 4);
                                    break;
                                case 'disp_creator_security':
                                    $headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'creator_security\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_551', 'OOZ_TXT_551') . '</strong></a>', $_SESSION['access_role_id'], 4);
                                    break;
                                case 'disp_user_security':
                                    $headTitle[] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'currsort\');fieldArray[0].value=\'user_security\'; document.repform.submit()" class="URL"><strong>' . Render::languageAlias('OOZ_LA_269', 'OOZ_TXT_269') . '</strong></a>', $_SESSION['access_role_id'], 4);
                                    break;

                                    break;
                            }
                        }
                    }
                }
            }
        }

        // Override item id list if a specific id has been requested
        if ($itemID != '') {
            if (in_array($itemID, $userItemArray)) {
                $condition = "WHERE item_id = '$itemID'";
            } else {
                $condition = "WHERE item_id = ''"; //don't return any, we aren't allowed to see it
            }
        } else {
            $i = 0;
            // handle empty arrays (i.e. no result returned)
            if (!is_array($itemIDArray)) {
                $condition = "WHERE item_id = ''";
            } else {
                foreach ($itemIDArray as $a) {
                    if ($i == 0) {
                        if (in_array($a, $userItemArray)) {
                            $condition = "WHERE item_id = '$a'";
                            $i++;
                        }
                    } else {
                        if (in_array($a, $userItemArray)) {
                            $condition .= " OR item_id = '$a'";
                            $i++;
                        }
                    }
                }
            }
        }

        //If no condition exists set one to return no items
        if (!isset($condition)) {
            $condition = "WHERE item_id = ''";
        }
        if (!isset($_POST['pageset'])) {
            // First off get number of records before doing sort
            $countsql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', array('count(*)'), $condition);
            $countresult = DB::query($countsql, DSN, OOZ_SET_SHOW_SQL);
            $countrecs = DB::firstResult($countresult);
        } else {
            $countrecs = $_POST['countrecs'];
        }
        $countBoolean = (($countrecs / OOZ_SET_ITEMS_PAGE) > 1);
        if ($orderSQL != '') {
            $condition .= " ORDER BY $orderSQL";
        } else {
            $condition .= " ORDER BY item_id DESC";
            $orderSQL = "item_id DESC";
        }
        if ($countBoolean) {
            $condition .= " LIMIT " . OOZ_SET_ITEMS_PAGE;
        }
        $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        if (isset($_POST['sess'])) {
            $origSQL = html_entity_decode($_POST['sess'], ENT_COMPAT, 'UTF-8');
            $origSQL = str_replace("\'", "'", $origSQL);
            $condition = '';
            if (isset($_POST['pageset']) && $_POST['pageset'] != 1) {
                $condition = (($_POST['pageset'] - 1) * OOZ_SET_ITEMS_PAGE) . ",";
            }
            $condition .= OOZ_SET_ITEMS_PAGE;
            if (strpos($origSQL, "LIMIT") > 0) {
                $origSQL = substr($origSQL, 0, strpos($origSQL, 'LIMIT')) . ' LIMIT ' . $condition;
            }
            if (isset($_POST['pageset'])) {
                $currsort = substr($origSQL, strpos($origSQL, 'ORDER BY') + 9, strpos($origSQL, 'LIMIT') - strpos($origSQL, 'ORDER BY') - 9);
            } else {
                $currsort = substr($origSQL, strpos($origSQL, 'ORDER BY') + 9, strlen($origSQL));
            }
        } else {
            $origSQL = $sql;
        }

        if (isset($_POST['currsort']) && trim($_POST['currsort'] != "")) {
            if ($_POST['currsort'] == substr($currsort, 0, strpos($currsort, " "))) {
                $newsort = (strpos($currsort, "DESC") == 0) ? $currsort . " DESC " : $_POST['currsort'] . " ";
            } else {
                $newsort = (strpos($currsort, "DESC") == 0) ? $_POST['currsort'] . " DESC " : $_POST['currsort'] . " ";
            }
            $origSQL = str_replace("ORDER BY " . $currsort, "ORDER BY " . $newsort, $origSQL);
        }

        // Create Table and populate with data (and formatting)
        // Set required style info
        $headHtml = "";
        if ($countrecs > 1) {
            $tableHeadings = array();
            foreach ($headTitle as $key => $value) {
                $tableHeadings[] = $value;
                $headHtml .= Render::hiddenField($headFields[$key], $headFields[$key]);
            }
            $tableHeadings[] = OOZ_TXT_388;
        } else {
            $tableHeadings = array(Render::languageAlias('OOZ_LA_102', 'OOZ_TXT_102'), Render::languageAlias('OOZ_LA_84', 'OOZ_TXT_84'), OOZ_TXT_225, Render::languageAlias('OOZ_LA_226', 'OOZ_TXT_226'), OOZ_TXT_388);
        }

        $tableRows = Render::tableData('', '', 'left', 'tdcHeading', '', $tableHeadings, 'row');
        $i = 0;
        $countUpdate = (defined('APP_COUNT_ITEM_TYPE')) ? '&event_id=view_item' : '';
        if (DB::numRows($result) > 0) {
            $itemTypeID = '';
            while ($row = DB::fetchArray($result)) {
                foreach ($columnArray as $value) {
                    switch ($value) {
                        case 'item_id':
                            $cellData[] = $row['item_id'];
                            break;
                        case 'item_title':
                            if ($row['item_title'] == '') {
                                $title = OOZ_TXT_357;
                            } else {
                                $title = $row['item_title'];
                            }
                            $logEntry = (OOZ_SET_LOG_ENTRY == 'yes') ? '&log_entry=yes' : '';
                            $attachments = (OOZ_SET_ATTACHMENTS == 'yes') ? '&attachments=yes' : '';
//                            $cellData[] = '<a href ="index.php?controller=' . $_GET['controller'] . '&subcontroller=item_management_manage&option=show_item&item_id=' . $row[0] . $logEntry . $attachments. $countUpdate . '" class="URL">' . $title . '</a>';
                            $cellData[] = '<a href ="new/index.php/tickets/edit_ticket?ticket_id=' . $row[0] . '" class="URL">' . $title . '</a>';
                            break;
                        case 'create_date':
                            $cellData[] = date(OOZ_SET_DATE_FORMAT, $row['create_date']);
                            break;
                        case 'item_type_id':
                            if ($itemTypeID != $row['item_type_id']) {  // We don't need to recheck as the last check was for the same item type id
                                $tmpcolumnArray = array('item_type_name');
                                $condition = "WHERE item_type_id = '" . $row['item_type_id'] . "'";
                                $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'item_types', $tmpcolumnArray, $condition);
                                $itemTypeResult = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                                $itemTypeRow = DB::fetchArray($itemTypeResult);
                                $itemTypeName = $itemTypeRow['item_type_name']; //We set this so we can use it later if the next check is the same item type
                                $cellData[] = $itemTypeName;
                                $itemTypeID = $row['item_type_id'];
                            } else {
                                $cellData[] = $itemTypeName;
                            }
                            break;

                        case 'creator_security':
                            $creatorColumnArray = array('user_name');
                            $condition = "WHERE user_id = '" . $row['creator_security'] . "'";
                            $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $creatorColumnArray, $condition);
                            $creatorResult = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                            $creatorRow = DB::fetchArray($creatorResult);
                            $cellData[] = $creatorRow['user_name'];
                            break;

                        case 'user_security':
                            $userColumnArray = array('user_name');
                            $condition = "WHERE user_id = '" . $row['user_security'] . "'";
                            $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $userColumnArray, $condition);
                            $userResult = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                            $userRow = DB::fetchArray($userResult);
                            $cellData[] = $userRow['user_name'];
                            break;

                        default:
                            $cellData[] = $row[$value];
                    }
                }
                // Record items returned if Knowledgebase or unknown
                if (defined('APP_COUNT_ITEM_TYPE')) {
                    if (isset($row['item_type_id']) && $row['item_type_id'] == APP_COUNT_ITEM_TYPE) {
                        $knowledgeArticlesArray[] = $row['item_id'];
                    }
                    if (!isset($row['item_type_id'])) {
                        $knowledgeArticlesArray[] = $row['item_id'] . '*';
                    }
                }
                $action = Render::secureReturn('<a href ="index.php?controller=' . $_GET['controller'] . '&subcontroller=item_management_manage&option=log_entry&item_id=' . $row[0] . '" class="URL">' . OOZ_TXT_246 . '</a>', $_SESSION['access_role_id'], 4);
                $action .= Render::secureReturn(' - <a href="index.php?controller=' . $_GET['controller'] . '&subcontroller=item_management_manage&option=show_attachments&item_id=' . $row[0] . '" class="URL">' . OOZ_TXT_389 . '</a>', $_SESSION['access_role_id'], 4);
                $action .= Render::secureReturn(' - <a href="index.php?controller=' . $_GET['controller'] . '&subcontroller=item_management_manage&option=change_security&item_id=' . $row[0] . '" class="URL">' . OOZ_TXT_28 . '</a>', $_SESSION['access_role_id'], 3);
                $action .= Render::secureReturn(' - <a href ="index.php?controller=' . $_GET['controller'] . '&subcontroller=item_management_manage&option=delete_item&item_id=' . $row[0] . '" class="URL" onClick="javascript:return confirm(\'' . OOZ_TXT_400 . '\')">' . OOZ_TXT_315 . '</a>', $_SESSION['access_role_id'], 2);
                $cellData[] = $action;
                $class = Render::setOddEvenClass($i, 'trc1', 'trc2');
                $tableRows .= Render::tableData('', '', 'left', $class, '', $cellData, 'row');
                $i++;
                unset($cellData, $action);
            }
        } else {
            $tableRows .= Render::tableData('5', '', 'left', '', 'tdc1', array(OOZ_TXT_115), 'row');
        }
        $html = Render::startForm('index.php?controller=' . $_GET['controller'] . '&subcontroller=search_management_manage&option=show_search_results', 'POST', 'repform');
        $html .= Render::table('100%', '0', '5', '0', '', $tableRows);
        unset($tableRows, $cellData);
        if ($countBoolean) {
            $pageset = (isset($_POST['pageset'])) ? $_POST['pageset'] : 1;
            if ($pageset > 1) {
                $cellData[0] = Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'pageset\');fieldArray[0].value--; document.repform.submit()" class="URL"><strong><< Prev </strong></a>', $_SESSION['access_role_id'], 5);
            } else {
                $cellData[0] = "";
            }
            $istart = max(1, ($pageset - 3));
            $iend = max(6, $pageset + 3);
            $iend = ($iend > (int) (($countrecs / OOZ_SET_ITEMS_PAGE) + 1)) ? (int) ($countrecs / OOZ_SET_ITEMS_PAGE) + 1 : $iend;
            if ($istart > 1 && $iend - $istart < 6) {
                $istart = max($iend - 6, 1);
            }
            for ($i = $istart; $i <= $iend; $i++) {
                if ($i == $pageset) {
                    $cellData[0] .= "<strong> $i </strong>";
                } else {
                    $cellData[0] .= Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'pageset\');fieldArray[0].value=' . $i . '; document.repform.submit()" class="URL"><strong> ' . $i . ' </strong></a>', $_SESSION['access_role_id'], 5);
                }
            }
            if ($pageset == $iend) {
                $cellData[0] .= "";
            } else {
                $cellData[0] .= Render::secureReturn('<a href ="javascript:var fieldArray = document.getElementsByName(\'pageset\');fieldArray[0].value++; document.repform.submit()" class="URL"><strong> Next >></strong></a>', $_SESSION['access_role_id'], 5);
            }
            $tableRows = Render::tableData('', '', 'center', '', '', $cellData, 'row');
            $html .= Render::table('100%', '0', '1', '0', '', $tableRows);
            $html .= Render::hiddenField('pageset', $pageset);
        }
        $html .= Render::hiddenField('currsort', '');
        $html .= Render::hiddenField('sess', htmlentities($origSQL, ENT_COMPAT, 'UTF-8'));
        $html .= Render::hiddenField('search', @$pageset);
        $html .= Render::hiddenField('countrecs', $countrecs);
        $html .= Render::hiddenField('search_type', $_GET['option']);
        $html .= $headHtml;
        $html .= '</form>';
    } else {
        $tableHeadings = array(Render::languageAlias('OOZ_LA_102', 'OOZ_TXT_102'), Render::languageAlias('OOZ_LA_84', 'OOZ_TXT_84'), OOZ_TXT_225, Render::languageAlias('OOZ_LA_226', 'OOZ_TXT_226'), OOZ_TXT_388);
        $tableRows = Render::tableData('', '', 'left', '', 'tdc1', array($tableHeadings), 'row');
        $tableRows = Render::tableData('5', '', 'left', '', 'tdc1', array(OOZ_TXT_115), 'row');
        $html = Render::table('100%', '0', '1', '0', '', $tableRows);
    }
    if (defined('APP_COUNT_ITEM_TYPE') && count($knowledgeArticlesArray) > 0) {
        updateKnoweldgeCount($knowledgeArticlesArray);
    }
    $heading = (defined('SEARCH_NAME')) ? SEARCH_NAME : Render::languageAlias('OOZ_LA_44', 'OOZ_TXT_44');
    define('OOZ_HEADING', $heading);
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function getMatrixData() {

    $client = new nusoap_client(MATRIXURL . 'webservice/server.php?wsdl', true);

    $userColumnArray = array('item_id', 'custom_field_25', 'areacode', 'custom_field_38', 'custom_field_37', 'custom_field_39', 'custom_field_40');
    $condition = "WHERE aims_IUgroup_update_count > 1 and (custom_field_3='Open' or custom_field_3='In Progress') and ( group_security='20' or group_security='40' ) ";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $userColumnArray, $condition);

    $userResult = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    while ($TRow = DB::fetchArray($userResult)) {
        $client = new nusoap_client(MATRIXURL . 'webservice/server.php?wsdl', true);
        $resofpop = $client->call("getCustomerPortByPhone", array("cityCode" => $TRow['areacode'], "phone" => $TRow['custom_field_25']));

        if ($resofpop['dslamNo'] != '' && $resofpop['frame'] != '' && $resofpop['portNo'] != '' && $resofpop['cardNo'] != '' && $resofpop['frame'] != $TRow['custom_field_37']) {
            $sql = "update " . OOZ_SET_TABLE_PREFIX . "items set  custom_field_38=" . $resofpop['dslamNo'] . ", custom_field_37=" . $resofpop['frame'] . ",custom_field_39=" . $resofpop['cardNo'] . ",custom_field_40=" . $resofpop['portNo'] . " where item_id=" . $TRow['item_id'];
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            $updateT++;
        }
    }

    echo '<script>alert("you have Update ' . $updateT . ' Tickets ");location.href="index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=' . $_GET['id'] . '"</script>';
}

function addSLALog($itemID, $platform, $group, $status) {
    $sqlSla = "SELECT id FROM itemSLA WHERE itemId = $itemID AND groupId = $group AND status = '$status'";
    $resultSla = DB::query($sqlSla, DSN, OOZ_SET_SHOW_SQL);
    if (DB::numRows($resultSla) == 0) {
        DB::query('INSERT INTO itemSLA (`id` ,`itemId` ,`groupId` ,`status` ,`slaTime`) VALUES (NULL,\'' . $itemID . '\',\'' . $group . '\',\'' . $status . '\',\'' . time() . '\')', DSN, OOZ_SET_SHOW_SQL);
        $groupresult = DB::query('select group_name from ' . OOZ_SET_TABLE_PREFIX . 'groups where group_id=' . $group, DSN, OOZ_SET_SHOW_SQL);
        $grouprow = DB::fetchArray($groupresult);
        $sla_text = "this ticket has broken SLA rule in group : " . $grouprow['group_name'] . " and status : " . $status;
        $sql = "select * from " . OOZ_SET_TABLE_PREFIX . 'core_log where item_id=' . $itemID . " and sla_text='" . $sla_text . "'";
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        if (DB::numRows($result) == 0) {
            //$LogID = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'id');
            $condition = "WHERE item_id='$itemID'";
            $SequenceID = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_item_sequence', $condition);
            $log_status_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_status_sequence', $condition);
            $log_priority_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_priority_sequence', $condition);
            $log_suppGroup_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_supportgroup_sequence', $condition);
            $log_supporter_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_supporter_sequence', $condition);
            $log_SLA_seq = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'sla_sequence', $condition);
            // Add log entry
            //$columnArray['id'] = $LogID;
            $columnArray['id'] = NULL;
            $columnArray['item_id'] = $itemID;
            $columnArray['create_date'] = time();
            $columnArray['item_identifier'] = 0; //0 Reserved for item log update
            $columnArray['log_item_sequence'] = $SequenceID;
            $columnArray['log_text'] = '';
            $columnArray['security_id'] = $_SESSION['access_user_id'];
            $columnArray['role_id'] = '';
            $columnArray['log_status_sequence'] = $log_status_seq;
            $columnArray['status_text'] = "";
            $columnArray['log_priority_sequence'] = $log_priority_seq;
            $columnArray['priority_text'] = "";
            $columnArray['log_supportgroup_sequence'] = $log_suppGroup_seq;
            $columnArray['support_group'] = "";
            $columnArray['log_supporter_sequence'] = $log_supporter_seq;

            $columnArray['sla_sequence'] = $log_SLA_seq;
            $columnArray['sla_text'] = $sla_text;
            // Insert into log table
            $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            // Update entry in item table
            $condition = "WHERE item_id = '" . addslashes($itemID) . "'";
            $itemColumnArray['core_log_updated'] = $columnArray['create_date'];
            $itemColumnArray['lastLogId'] = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'id', $condition);
            $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $itemColumnArray, $condition);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        }
    }
}

function getSLATicket() {
    define('OOZ_HEADING', APP_TXT_22 . ' - ' . APP_TXT_68);

    $sql = "select group_name , sla.itemId ,sla.status ,sla.slaTime ,item_title from itemSLA as sla
        Left Join aims_items as item ON item.item_id = sla.itemId
        LEFT Join aims_groups as groups ON groups.group_id = sla.groupId WHERE TRUE";

    if ($_POST['drpGroup'] <> '') {
        $condition .= " AND groupId = '" . $_POST['drpGroup'] . " '";
    } else {
        // get group of logged user
        $sql_g = "SELECT groups FROM " . OOZ_SET_TABLE_PREFIX . "group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "' order by groups";
        $userResult = DB::query($sql_g, DSN, OOZ_SET_SHOW_SQL);
        $userRow = DB::fetchArray($userResult);
        $groupArray = explode('}-{', $userRow['groups']);
        $condition .= " AND groupId = '" . $groupArray[1] . " '";
    }
    if ($_POST['startDate'] <> '') {
        $sDate = explode("-", $_POST['startDate']);
        $sTime = explode(":", $sDate[2]);
        $startDate = gmmktime($sTime[1], $sTime[2], $sTime[3], $sDate[1], $sDate[0], $sTime[0]);
        // CR# SLA, by Hassan 25-11-2012
        //$endDate=gmmktime($Time[1],$eTime[2],$eTime[3],$eDate[1],$eDate[0],$eTime[0]);
        //$startDate="unix_timestamp(".$sTime[0]."-".$sDate[1]."-".$sDate[0]."-".$sTime[1]."-".$sTime[2]."-".$sTime[3].")";
        $condition .= " AND slaTime > '" . $startDate . "'";
    } else {
        $defaultTime = time();
        $condition .= " AND slaTime > '" . $defaultTime . "'";
    }
    if ($_POST['endDate'] <> '') {
        $eDate = explode("-", $_POST['endDate']);
        $eTime = explode(":", $eDate[2]);
        $endDate = gmmktime($eTime[1], $eTime[2], $eTime[3], $eDate[1], $eDate[0], $eTime[0]);
        // CR# SLA, by Hassan 25-11-2012
        $condition .= " AND slaTime <'" . $endDate . "'";
    }
    $condition .= " ORDER BY itemId DESC";

    $sql = $sql . $condition;
    //echo die($sql);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $totalTicktes = DB::numRows($result);

    $TitleRows = Render::tableData(count($totalTicktes), '', 'left', '', 'tdcHeadingBottomBorder', array(APP_TXT_51 . ' : ' . $totalTicktes . ' (' . $show . '\\' . $hide . ' ' . Tickets . ')'), 'row');
    $html .= Render::table('100%', '0', '0', '0', '', $TitleRows);



    $tableHeadings = array(
        Render::languageAlias('APP_TXT_69', 'APP_TXT_69'),
        Render::languageAlias('APP_TXT_70', 'APP_TXT_70'),
        Render::languageAlias('APP_TXT_54', 'APP_TXT_54'),
        Render::languageAlias('APP_TXT_60', 'APP_TXT_60'),
        Render::languageAlias('APP_TXT_71', 'APP_TXT_71')
    );



    $tableRows = Render::tableData('', '', 'left', 'tdcHeading', '', $tableHeadings, 'row');


    $i = 0;
    if (DB::numRows($result) > 0) {
        while ($row = DB::fetchArray($result)) {
            $itemID = stripcslashes(stripcslashes($row['itemId']));
            $cellData[] = $itemID;
            $cellData[] = $row['item_title'];
            $cellData[] = $row['status'];
            $cellData[] = $row['group_name'];
            $brokenTime = date("d-m-Y :H:i:s", $row['slaTime']);
            $cellData[] = $brokenTime;

            $class = Render::setOddEvenClass($i, 'trc1', 'trc2');
            $tableRows .= Render::tableData('', '', 'left', $class, '', $cellData, 'row', '', 'ticketId');
            //$html .= Render::table('98%', '0', '0', '0', '', $tableRows);
            $i++;
            //echo $row[0];die();
            unset($cellData);
        }
        $html .= Render::table('100%', '0', '5', '0', '', $tableRows);
        // java script to redirect to another controller for updating purpose
    } else {
        $tableRows = Render::tableData('', '', 'left', '', 'tdcHeadingBottomBorder', array('<strong>' . APP_TXT_52 . '</strong>', ''), 'row');
        $html .= Render::table('100%', '0', '0', '0', '', $tableRows);
    }

    define('OOZ_BODY', $html);
    Render::renderPage('all_actions_center', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function setSLATime($itemID, $clientPhone, $platform, $group, $status) {
    if ($group == '20') {
        $sql = 'SELECT sla FROM  ' . OOZ_SET_TABLE_PREFIX . 'Pops_Zone WHERE POPName = "' . $exchange . '"';
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        if (DB::numRows($result) == 0) {
            $itemColumnArray['sla_date'] = '0';
            $condition = "WHERE item_id = '" . addslashes($itemID) . "'";
            $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $itemColumnArray, $condition);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        } else {
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            $row = DB::fetchArray($result);
            //$first_sla = $row['sla'];
            $sla = $row['sla'];
            //echo $sla;die;
            $columnArray = array('item_id');
            //$sla=$first_sla ;
            //update sla date
            $itemColumnArray['sla_date'] = time() + ($sla * 24 * 60 * 60);
            $condition = "WHERE item_id = '" . $itemID . "'";
            //echo die('<br/><br/><br/>'.$sql);
            $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $itemColumnArray, $condition);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        }
    } else {
        //select SLA rule
        $sql = 'select ' . OOZ_SET_TABLE_PREFIX . 'sla_rules.first_sla,' . OOZ_SET_TABLE_PREFIX . 'sla_rules.sla
                from  ' . OOZ_SET_TABLE_PREFIX . 'sla_rules left join ' . OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values as platformtable on platformtable.menu_value_id =' . OOZ_SET_TABLE_PREFIX . 'sla_rules.platform_id
                left join ' . OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values as Statustable on Statustable.menu_value_id =' . OOZ_SET_TABLE_PREFIX . 'sla_rules.Status_id where platformtable.custom_field_id=19 and platformtable.menu_value=\'' . $platform . '\' and Statustable.custom_field_id=3 and Statustable.menu_value=\'' . $status . '\' and ' . OOZ_SET_TABLE_PREFIX . 'sla_rules.group_id=\'' . $group . '\'';
        //echo '<br/><br/><br/>'.$sql;
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        //echo '<br>NUM='.DB::numRows($result).'ddddddddddddd';
        if (DB::numRows($result) == 0) {
            $tableRows = Render::tableData('3', '', '', 'trc1', 'tdc1', array(OOZ_TXT_627), 'row');
            $itemColumnArray['sla_date'] = '0';
            $condition = "WHERE item_id = '" . addslashes($itemID) . "'";
            $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $itemColumnArray, $condition);
            //echo die('<br/><br/><br/><br/><br/>'.$sql);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        } else {
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            $row = DB::fetchArray($result);
            $first_sla = $row['first_sla'];
            $sla = $row['sla'];

            $columnArray = array('item_id');
            $lastMonth = time() - (30 * 7 * 24 * 60 * 60);
            //$lastMonth= date(strtotime("-1 month"));
            // count user ticket  in last month
            $condition = "WHERE  custom_field_25='" . $clientPhone . "' and custom_field_19='" . $platform . "' and create_date >'" . $lastMonth . "'";
            $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            if (DB::numRows($result) == 1)
                $sla = $first_sla;
            //update sla date
            $itemColumnArray['sla_date'] = time() + ($sla * 60);
            $condition = "WHERE item_id = '" . $itemID . "'";
            //echo die('<br/><br/><br/>'.$sql);
            $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $itemColumnArray, $condition);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        }
    }
}

function sendTech() {


    $columnArray = array('*');
    $condition = "WHERE item_id = '" . $_GET['id'] . "'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $itemFields = DB::fetchArray($result);  // Build item table
    $body = 'DSL Phone:' . $itemFields['custom_field_25'] . ' Exchange:' . $itemFields['custom_field_31'] . ' DSLAM:' . $itemFields['custom_field_38'] . ' Card:' . $itemFields['custom_field_39'] . ' Port:' . $itemFields['custom_field_40'] . ' Frame:' . $itemFields['custom_field_37'] . ' category:' . $itemFields['custom_field_18'];
//start form
    $html = Render::startForm("index.php?controller=" . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=send_SMS&itemID=' . $itemID, 'POST', 'sendSMS');
    define('OOZ_HEADING', OOZ_TXT_617);
    $mobile = Render::textBox('mobileNumber', $mobileNumber, OOZ_SET_FORM_FIELD_WIDTH, 'formField "id = "mobileNumber "onkeypress="return numbersonly(event) "onkeyup="return limitlength(this, 11) "');
    $mobileCell = array('<strong>' . 'Mobile Number' . '</strong>', $mobile);
    $tableRows .= Render::tableData('', array('1%', '99%'), array('left', 'left'), '', array('tdform', 'tdformIndent'), $mobileCell, 'row');
    $messageBody = Render::textA('message', $body, OOZ_SET_FORM_FIELD_HEIGHT, OOZ_SET_FORM_FIELD_WIDTH, 'formField', 'id ="message"
     onkeypress="textCounter(\'message\',\'counter\',160); ');
    $messageCell = array('<strong>' . 'Message Body (160 Chars)' . '</strong>', $messageBody);
    $tableRows .= Render::tableData('', array('1%', '99%'), array('left', 'left'), '', array('tdform', 'tdformIndent'), $messageCell, 'row');
    $text = Render::hiddenField('count', 'Number Of Characters Left...');
    //$textBox = Render::textBox('mobileNumber', $mobileNumber, OOZ_SET_FORM_FIELD_WIDTH, 'sendSMS');
    $textRead = Render::textBox("counter", "160", "", "\" id='counter'  readonly \"");
    $messagelenght = array('<strong>' . ' Number of characters left...' . '</strong>', $textRead);
    $tableRows .= Render::tableData('', array('1%', '99%'), array('left', 'left'), '', array('tdform', 'tdformIndent'), $messagelenght, 'row');
    $html .= Render::table('100%', '0', '5', '5', '', $tableRows);
    $buttonArray[] = Render::formButton('submit', 'sendSMS', OOZ_TXT_617, 'formButton');
    $buttonArray[] = Render::formButton('reset', 'reset', OOZ_TXT_75, 'formButton');
    $html .= Render::endFormButtons($buttonArray, '1', '2');
    $html .= '<script>textCounter(\'message\',\'counter\',160)</script>';

    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function SMSStatus() {
    $sqlGroupsMembers = "SELECT groups FROM " . OOZ_SET_TABLE_PREFIX . "group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "' order by groups";
    $groupsMembersResult = DB::query($sqlGroupsMembers, DSN, OOZ_SET_SHOW_SQL);
    $groupRow = DB::fetchArray($groupsMembersResult);
    $groupMembersArray = explode('}-{', $groupRow['groups']);
    $SMSStatus = false;
    foreach ($groupMembersArray as $a) {
        $sqlGroupSMS = "SELECT sendSMS FROM " . OOZ_SET_TABLE_PREFIX . "groups WHERE group_id = '" . $a . "'";
        $resultGroupSMS = DB::query($sqlGroupSMS, DSN, OOZ_SET_SHOW_SQL);
        $rowGroupSMS = DB::fetchArray($resultGroupSMS);
        if ($rowGroupSMS['sendSMS'] == 'yes') {
            $SMSStatus = true;
        }
    }
    return $SMSStatus;
}

function send_SMS() {


    /* $wsdlURL= "http://212.103.165.46/SMSWS/SMSWS?wsdl";
      $namespaceURL	= "urn:SMSWS/types";
      $login['String_1'] ='ttsaims';
      $login['String_2']= '123456789';

      $msg['String_1'] =$_POST['mobileNumber'];
      $msg['String_2'] =$_POST['message'];
      $client = new nusoap_client($wsdlURL, false);
      $client->soap_defencoding = 'UTF-8';
      $client->call('checkUser',$login,$namespaceURL);
      $client->call('sendSMS',$msg,$namespaceURL);
      $html='SMS Sent To '.$_POST['mobileNumber'];
      define ('OOZ_BODY', $html);
      Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED); */
    require_once('controllers/nusoap.php');
    $wsdlURL = SMSURL;
    $namespaceURL = "http://sms.tedata.net/";

    $sql = "SELECT user_name FROM " . OOZ_SET_TABLE_PREFIX . "users WHERE user_id = " . $_SESSION['access_user_id'];
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $userRow = DB::fetchArray($result);
    //echo $userRow['user_name'];
    $mobileNumber = addslashes($_POST['mobileNumber']);
    $message = addslashes($_POST['message']);
    $pramters = array('aPhone' => $mobileNumber, 'aSMSBody' => $message, 'username' => SMSUSER, 'password' => NULL, 'optional_user' => $userRow['user_name']);
    $client = new nusoap_client($wsdlURL, false);
    $client->soap_defencoding = 'UTF-8';
    $result = $client->call('sendSMS', $pramters, $namespaceURL);
    //print_r($result);
    //echo SMSUSER.'<br>';
    //echo die($result.'<br/>');
    if (!preg_match("/^error/i", $result)) {
        $itemID = $_GET['id'];
        addLogEntry($itemID, false, false);
        $tableRow = Render::tableData('2', array('20%', '60%'), 'left', $class, '', array('<strong>The SMS Sent</strong>'), 'row', '', 'ticketId');
        $html = Render::table('100%', '0', '5', '0', 'tcBorder', $tableRow);
    } else {
        $tableRow = Render::tableData('2', array('20%', '60%'), 'left', $class, '', array('<strong>SMS Failed </strong>'), 'row', '', 'ticketId');
        $html = Render::table('100%', '0', '5', '0', 'tcBorder', $tableRow);
    }
    define(OOZ_BODY, $html);
    define('OOZ_HEADING', OOZ_TXT_617);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
    exit();
}

/**
 * Logic to render the appropriate template or call wrapper functions
 * Option is captured from the value selected via a hyperlink
 */
//////////////////////////////////////// CR# 11128 //////////////////////////////////
// Function to check VIP Items
function checkVIPItems($item_id, $toGroupID) {
    $sql_transfer_item = "SELECT * FROM aims_item_group_transfare WHERE item_id=$item_id ORDER BY id DESC LIMIT 1";
    $result_transfer_item = DB::query($sql_transfer_item, DSN, OOZ_SET_SHOW_SQL);
    if (DB::numRows($result_transfer_item) > 0) {
        $row_transfer_item = DB::fetchArray($result_transfer_item);
        if (($row_transfer_item['fromGroupId'] == 48 || $row_transfer_item['fromGroupId'] == 51) && ($row_transfer_item['toGroupId'] == $toGroupID)) {
            return "<img src='themes/oneorzero/images/vip.jpg'/>";
        }
    }
    return null;
}

//////////////////////////////////////// END CR# 11128 //////////////////////////////////

switch (@$_GET['option']) {
    case 'create_report' :
        Render::secureEnd($_SESSION['access_role_id'], 3);
        showReport();
        break;
    case 'create_multi_report' :
        Render::secureEnd($_SESSION['access_role_id'], 3);
        showMultiReport();
        break;
    case 'edit_report' :
        Render::secureEnd($_SESSION['access_role_id'], 3);
        showReport($_GET['id']);
        break;
    case 'edit_multi_report' :
        Render::secureEnd($_SESSION['access_role_id'], 3);
        showMultiReport($_GET['id']);
        break;
    case 'add_report' :
        Render::secureEnd($_SESSION['access_role_id'], 3);
        addUpdateReport();
        break;
    case 'update_report' :
        Render::secureEnd($_SESSION['access_role_id'], 3);
        addUpdateReport($_GET['id']);
        break;
    case 'add_multi_report' :
        Render::secureEnd($_SESSION['access_role_id'], 3);
        addUpdateMultiReport();
        break;
    case 'update_multi_report' :
        Render::secureEnd($_SESSION['access_role_id'], 3);
        addUpdateMultiReport($_GET['id']);
        break;
    case 'manage_reports' :
        Render::secureEnd($_SESSION['access_role_id'], 3);
        showMyReports('Yes');
        break;
    case 'manage_multi_reports' :
        Render::secureEnd($_SESSION['access_role_id'], 3);
        showMyMultiReports('Yes');
        break;
    case 'show_report_criteria' :
        Render::secureEnd($_SESSION['access_role_id'], 3);
        showReportCriteria($_SESSION['access_user_id']);
        break;
    case 'get_csv' :
        Render::secureEnd($_SESSION['access_role_id'], 5);
        getReport('csv', $_GET['id']);
        break;
    case 'show_graph' :
        Render::secureEnd($_SESSION['access_role_id'], 5);
        getReport('graph', $_GET['id']);
        break;
    case 'get_Data' :
        Render::secureEnd($_SESSION['access_role_id'], 5);
        getReport('Data', $_GET['id']);
        break;
    case 'showReportSearch' :
        Render::secureEnd($_SESSION['access_role_id'], 5);
        showReportSearch($_GET['id']);
        break;
    case 'show_multi_graph' :
        Render::secureEnd($_SESSION['access_role_id'], 5);
        showMultiReportGraph($_GET['id']);
        break;
    case 'delete_report' :
        Render::secureEnd($_SESSION['access_role_id'], 3);
        deleteReport($_GET['id']);
        break;
    case 'delete_multi_report' :
        Render::secureEnd($_SESSION['access_role_id'], 3);
        deleteMultiReport($_GET['id']);
        break;
    case 'view_multi_reports' :
        Render::secureEnd($_SESSION['access_role_id'], 5);
        showMyMultiReports();
        break;
    case 'Maintenanc_Report';
        Render::secureEnd($_SESSION['access_role_id'], 5);
        showMaintReport();
        break;
    case 'bulkUpdate';
        Render::secureEnd($_SESSION['access_role_id'], 5);
        bulkUpdate();
        break;
    case 'Maintenanc_ReportCSV';
        Render::secureEnd($_SESSION['access_role_id'], 5);
        showMaintReportCSV();
        break;
    case 'Update_Maintenanc_Report';
        Render::secureEnd($_SESSION['access_role_id'], 5);
        updateMaintReport($_GET['id']);
        break;
    case 'Update_bulkUpdate';
        Render::secureEnd($_SESSION['access_role_id'], 5);
        Update_bulkUpdate($_GET['id']);
        break;
    case 'send_bulksms';
        Render::secureEnd($_SESSION['access_role_id'], 5);
        send_bulksms($_GET['id']);
        break;
    case 'log_entry' :
      
        Render::secureEnd($_SESSION['access_role_id'], 4);
        newLogEntry($_GET['id']);
        break;
    case 'log_Speed' :
        Render::secureEnd($_SESSION['access_role_id'], 4);
        log_Speed($_GET['id'], $_GET['account']);
        break;

    case 'add_log_entry' :
        Render::secureEnd($_SESSION['access_role_id'], 4);
        addLogEntry($_POST['id']);
        break;
    case 'getMatrixData' :
        Render::secureEnd($_SESSION['access_role_id'], 4);
        getMatrixData();
        break;
    case 'SLA_Report' :
        Render::secureEnd($_SESSION['access_role_id'], 4);
        getSLATicket();
        break;

    case 'sendTech' :
        Render::secureEnd($_SESSION['access_role_id'], 4);
        sendTech();
        break;
    case 'send_SMS' :
        Render::secureEnd($_SESSION['access_role_id'], 4);
        send_SMS();
        break;

    default:
        showModules();
}


?>