<?php 
/** 
 * License Pending: All distribution and use is forbidden until the final license
 *
 
 *
 *
 *
 
 * has been applied.
 *
 * Contact info@oneorzero.com for more information
 */
/**
 * Required Libraries
 */
require_once OOZ_SET_FRAMEWORK_PATH . '/abstract/ooz_' . OOZ_SET_DB_TYPE . '_wrap.class.php';
require_once OOZ_SET_FRAMEWORK_PATH . "/lib/ooz_render.class.php";



/**
 * showSecurity()
 * @return Security html
 */


function showSecurity() {
    $html = array();
    $sql = "SELECT first_name, last_name, user_name FROM " . OOZ_SET_TABLE_PREFIX . "users WHERE user_id = '" . $_SESSION['access_user_id'] . "'";
    //echo die($sql);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    if (empty($row['first_name']) AND empty($row['last_name'])) {
        $data = $row['user_name'];
    } else {
        $data .= $row['first_name'] . ' ' . $row['last_name'];
    }
    $html[0] = $data;
    ($_GET['controller'] == 'app_oneorzerohelpdesk_main') ? $helpclass = 'active' : $helpclass = 'last-item';
    ($_GET['controller'] == 'launch') ? $launchclass = 'active' : $launchclass = '';
    ($_GET['controller'] == 'item_management_main') ? $itemclass = 'active' : $itemclass = '';
    ($_GET['controller'] == 'search_management_main') ? $searchclass = 'active' : $searchclass = '';
    ($_GET['controller'] == 'administration_main') ? $adminclass = 'active' : $adminclass = '';
    ($_GET['controller'] == 'reports') ? $reportsclass = 'active' : $reportsclass = '';

    $html[1] = Render::url($_SERVER['PHP_SELF'] . '?action=logoff', OOZ_TXT_314, 'logout');
    $html[2] = Render::url('mailto:AIMSSupport@tedata.net', 'Contact Us', '');
    $html[3] = Render::url($_SERVER['PHP_SELF'] . '?controller=app_oneorzerohelpdesk_main', OOZ_TXT_661, $helpclass);
    $html[4] = Render::url('new/index.php/quick_launch', OOZ_TXT_552, $launchclass);
    $html[5] = Render::url('new/index.php/tickets/show_items', OOZ_TXT_2, $itemclass);
    $html[6] = Render::url('new/index.php/static_pages/Search_tickets', OOZ_TXT_3, $searchclass);
    $html[7] = Render::url('new/index.php/static_pages/adminstration', OOZ_TXT_5, $adminclass);
    $html[8] = Render::url($_SERVER['PHP_SELF'] . '?controller=reports', OOZ_TXT_662, $reportsclass);
    return $html;
}

function showTime() {
    if (defined('OOZ_SET_REMAINING_TIME')) {
        echo ' TRIAL SOFTWARE - ' . OOZ_SET_REMAINING_TIME . ' DAYS REMAINING';
    }
}

/**
 * showMenu()
 *
 * Shows application menu
 */
function showMenu() {


    $baseURLArray[] = 'index.php';
    $nameArray[] = OOZ_TXT_442;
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
                        $baseURLArray[] = 'index.php?controller=' . $value['value'];
                        break;
                    default:;
                } // switch
            }
        }
    }
    if ($_GET['controller'] == '') {
        $selected = 'index.php?controller=' . $_SESSION['access_home_controller'];
    } elseif (stristr($_GET['controller'], 'app_')) {
        $selected = 'index.php?controller=' . $_GET['controller'];
    } else {
        $selected = 'index.php';
    }
    $html = Render::startForm('', 'POST', 'appform', 'appform');
    $html .= Render::menu('application', $baseURLArray, $nameArray, $selected, 'view-list', 'OnChange="location.href=appform.application.options[selectedIndex].value">');
    $html .= '</form>';

    return $html;
}

/**
 * showHeader()
 *
 * Show the main header graphic if enabled in the user profile
 */
function showHeader() {
    if ($_SESSION['access_show_header'] == 'Yes') {
        Render::renderPage('main_header', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
    }
}

/**
 * Creates secured navigation menu
 */
function showHeaderMenu() {
    // Launch Table
    $class = Render::selectedClass($_GET['controller'], 'launch', 'parentNavigation', 'parentNavigationSelected');
    $url = Render::url('index.php?controller=launch', OOZ_TXT_552, $class);
    $tableRows = Render::tableData('', '', 'center', '', array($class), array($url), 'row');
    $tableArray[] = Render::secureReturn(Render::table('auto', '0', '0', '0', '', $tableRows), $_SESSION['access_role_id'], 5);
    // Spacing table
    $tableRows = Render::tableData('', '', 'center', '', 'parentSpacer', array('&nbsp;'), 'row');
    $tableArray[] = Render::table('auto', '0', '0', '0', '', $tableRows);
    // Handle using applications (show a tab)
    $homeController = strtolower(str_replace(' ', '', $_SESSION['access_home_controller_name']));
    if (stristr($_GET['controller'], 'app_')) {
        $appClass = Render::selectedClass($_GET['controller'], $_GET['controller'], 'parentNavigation', 'parentNavigationSelected');
        $text = Render::url('index.php?controller=' . $_GET['controller'], OOZ_TXT_1, $appClass);
        $tableRows = Render::tableData('', '', 'center', '', array($appClass), array($text), 'row');
        $tableArray[] = Render::secureReturn(Render::table('auto', '0', '0', '0', '', $tableRows), $_SESSION['access_role_id'], 5);
    } else {
        $text = Render::url('index.php?controller=' . $_SESSION['access_home_controller'], OOZ_TXT_1, 'parentNavigation');
        $tableRows = Render::tableData('', '', 'center', '', array('parentNavigation'), array($text), 'row');
        $tableArray[] = Render::secureReturn(Render::table('auto', '0', '0', '0', '', $tableRows), $_SESSION['access_role_id'], 5);
    }
    // IMS Links
    $class = Render::selectedClass($_GET['controller'], 'item_management_main', 'parentNavigation', 'parentNavigationSelected');
    $url = Render::url('index.php?controller=item_management_main', OOZ_TXT_2, $class);
    $tableRows = Render::tableData('', '', 'center', '', array($class), array($url), 'row');
    $tableArray[] = Render::secureReturn(Render::table('auto', '0', '0', '0', '', $tableRows), $_SESSION['access_role_id'], 5);
    $class = Render::selectedClass($_GET['controller'], 'search_management_main', 'parentNavigation', 'parentNavigationSelected');
    $url = Render::url('index.php?controller=search_management_main', OOZ_TXT_3, $class);
    $tableRows = Render::tableData('', '', 'center', '', array($class), array($url), 'row');
    $tableArray[] = Render::secureReturn(Render::table('auto', '0', '0', '0', '', $tableRows), $_SESSION['access_role_id'], 2);
    $class = Render::selectedClass($_GET['controller'], 'administration_main', 'parentNavigation', 'parentNavigationSelected');
    $url = Render::url('index.php?controller=administration_main', OOZ_TXT_5, $class);
    $tableRows = Render::tableData('', '', 'center', '', array($class), array($url), 'row');
    $tableArray[] = Render::secureReturn(Render::table('auto', '0', '0', '0', '', $tableRows), $_SESSION['access_role_id'], 5);
    $tableRows = Render::tableData('', '', 'center', '', '', $tableArray, 'row');
    $html = Render::table('auto', '0', '0', '0', '', $tableRows);

    $class = Render::selectedClass($_GET['controller'], 'reports', 'parentNavigation', 'parentNavigationSelected');
    $url = Render::url('index.php?controller=reports', 'Reports', $class);
    $tableRows = Render::tableData('', '', 'center', '', array($class), array($url), 'row');
    $tableArray[] = Render::secureReturn(Render::table('auto', '0', '0', '0', '', $tableRows), $_SESSION['access_role_id'], 5);
    $tableRows = Render::tableData('', '', 'center', '', '', $tableArray, 'row');
    $html = Render::table('auto', '0', '0', '0', '', $tableRows);

    return $html;
}

function Controller() {
    Render::setController(@$_GET['controller'], OOZ_SET_DEFAULT_PAGE, OOZ_SET_INSTALL_PATH);
}

function showQuickLaunch() {
    $html = '<div class="quick-content">';
    /* $html.='<a href="#">
      <img src="Images/01.png"/>
      <span>Help Desk</span>
      </a>'; */
    //$imageURL = Render::url('index.php?controller=app_oneorzerohelpdesk_main', '', '',OOZ_SET_IMAGE_PATH . '01.png');
    $URL = Render::url('index.php?controller=app_oneorzerohelpdesk_main', '<img src="' . OOZ_SET_IMAGE_PATH . '01.png" alt="' . OOZ_TXT_553 . '" border="0"><span>' . OOZ_TXT_553 . '</span>', '');
    $html .= Render::secureReturn($URL, $_SESSION['access_role_id'], 5);

    //$imageURL = Render::url('index.php?controller=app_oneorzeroknowledgebase_main', '', '',OOZ_SET_IMAGE_PATH . '02.png');
    // CR# 12201
    //$URL = Render::url('index.php?controller=app_oneorzeroknowledgebase_main','<img src="'.OOZ_SET_IMAGE_PATH.'02.png" alt="'.OOZ_TXT_554.'" border="0"><span>'.OOZ_TXT_554.'</span>', '');
    //$html.= Render::secureReturn($URL, $_SESSION['access_role_id'], 5);
    //$imageURL = Render::url('index.php?controller=app_oneorzerotimemanager_main', '', '',OOZ_SET_IMAGE_PATH . '03.png');
    //$URL = Render::url('index.php?controller=app_oneorzerotimemanager_main','<img src="'.OOZ_SET_IMAGE_PATH.'03.png" alt="'.OOZ_TXT_555.'" border="0"><span>'.OOZ_TXT_555.'</span>', '');
    //$html.= Render::secureReturn($imageURL.$URL, $_SESSION['access_role_id'], 5);
    // End of CR# 12201
    //$imageURL = Render::url('index.php?controller=app_oneorzeroreportmanager_main', '', '',OOZ_SET_IMAGE_PATH . '04.png');
    //CR# 4014
    //$URL = Render::url('index.php?controller=app_oneorzeroreportmanager_main','<img src="'.OOZ_SET_IMAGE_PATH.'04.png" alt="'.OOZ_TXT_556.'" border="0"><span>'.OOZ_TXT_556.'</span>', '');
    //$html.= Render::secureReturn($URL, $_SESSION['access_role_id'], 5);
    // End of CR# 4014
    //$imageURL = Render::url('http://oneorzero.com/documentation/user_and_administrator_manual/start_here.htm', '', '',OOZ_SET_IMAGE_PATH . '05.png','','_blank');
    $URL = Render::url('http://oneorzero.com/documentation/user_and_administrator_manual/start_here.htm', '<img src="' . OOZ_SET_IMAGE_PATH . '05.png" alt="' . OOZ_TXT_557 . '" border="0"><span>' . OOZ_TXT_557 . '</span>', '', '', '', '_blank');
    $html .= Render::secureReturn($URL, $_SESSION['access_role_id'], 5);

    // for Maintenance Report , the user must be in the group of maintenance group
    $sql = "SELECT groups from aims_group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "' AND groups LIKE '%{20}%'";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    if ($row['groups']) {
        //$imageURL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=4', '', '',OOZ_SET_IMAGE_PATH . '06.png');
        $URL = Render::url('new/index.php/reports/get_report_search_form/1', '<img src="' . OOZ_SET_IMAGE_PATH . '06.png" alt="' . OOZ_TXT_651 . '" border="0"><span>' . OOZ_TXT_651 . '</span>', '');

        //CR# 4014
        $URL .= Render::url('new/index.php/reports/get_report_search_form/2', '<img src="' . OOZ_SET_IMAGE_PATH . '06.png" alt="' . OOZ_TXT_651 . '" border="0"><span>' . OOZ_TXT_666 . '</span>', '');

        //CR# 6214
        $URL .= Render::url('new/index.php/reports/get_report_search_form/3', '<img src="' . OOZ_SET_IMAGE_PATH . '06.png" alt="' . OOZ_TXT_671 . '" border="0"><span>' . OOZ_TXT_671 . '</span>', '');

        //CR# 14567
        $URL .= Render::url('new/index.php/reports/get_report_search_form/4', '<img src="' . OOZ_SET_IMAGE_PATH . '06.png" alt="Pending FCC" border="0"><span>Pending FCC Report</span>', '');
        $URL .= Render::url('new/index.php/reports/get_report_search_form/5', '<img src="' . OOZ_SET_IMAGE_PATH . '06.png" alt="Returned From FCC" border="0"><span>Returned From FCC Report</span>', '');

        //Render::url('index.php?controller=' . $_GET['controller'] . '&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=' . $row['report_id'], OOZ_TXT_651 , 'URL');
        $html .= Render::secureReturn($URL, $_SESSION['access_role_id'], 5);
    }
    
    // for Maintenance Visit , the user must be in the group of maintenance Visit
    $sql = "SELECT groups from aims_group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "' AND groups LIKE '%{40}%'";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    if ($row['groups']) {
        //$imageURL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=5', '', '',OOZ_SET_IMAGE_PATH . '07.png');
        $URL = Render::url('new/index.php/reports/get_report_search_form/6', '<img src="' . OOZ_SET_IMAGE_PATH . '07.png" alt="' . OOZ_TXT_652 . '" border="0"><span>' . OOZ_TXT_652 . '</span>', '');
        $html .= Render::secureReturn($imageURL . $URL, $_SESSION['access_role_id'], 5);

        $URL = Render::url('new/index.php/reports/get_report_search_form/7', '<img src="' . OOZ_SET_IMAGE_PATH . '07.png" alt="' . OOZ_TXT_677 . '" border="0"><span>' . OOZ_TXT_677 . '</span>', '');
        $html .= Render::secureReturn($imageURL . $URL, $_SESSION['access_role_id'], 66);

        $URL = Render::url('new/index.php/reports/get_report_search_form/8', '<img src="' . OOZ_SET_IMAGE_PATH . '07.png" alt="' . OOZ_TXT_681 . '" border="0"><span>' . OOZ_TXT_681 . '</span>', '');
        $html .= Render::secureReturn($imageURL . $URL, $_SESSION['access_role_id'], 5);
    }

    // for 	Pro-Active Project , the user must be in the group of 	Pro-Active Project
    $sql = "SELECT groups from aims_group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "' AND groups LIKE '%{426}%'";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    if ($row['groups']) {
        $URL = Render::url('new/index.php/reports/get_report_search_form/9', '<img src="' . OOZ_SET_IMAGE_PATH . '07.png" alt="Pro-Active Project" border="0"><span>Pro-Active Project</span>', '');
        $html .= Render::secureReturn($imageURL . $URL, $_SESSION['access_role_id'], 5);
    }

    //$imageURL = Render::url('index.php?controller=search_management_main&subcontroller=search_management_manage&option=show_item_search', '', '',OOZ_SET_IMAGE_PATH . '08.png');
    $URL = Render::url('index.php?controller=search_management_main&subcontroller=search_management_manage&option=show_item_search', '<img src="' . OOZ_SET_IMAGE_PATH . '08.png" alt="' . OOZ_TXT_558 . '" border="0"><span>' . OOZ_TXT_558 . '</span>', '');
    $html .= Render::secureReturn($URL, $_SESSION['access_role_id'], 3);

    //$imageURL = Render::url('index.php?controller=item_management_main', '', '',OOZ_SET_IMAGE_PATH . '09.png');
    $URL = Render::url('index.php?controller=item_management_main', '<img src="' . OOZ_SET_IMAGE_PATH . '09.png" alt="' . OOZ_TXT_559 . '" border="0"><span>' . OOZ_TXT_559 . '</span>', '');
    $html .= Render::secureReturn($URL, $_SESSION['access_role_id'], 1);

    //$imageURL = Render::url('index.php?controller=administration_main&subcontroller=administration_security', '', '',OOZ_SET_IMAGE_PATH . '10.png');
    $URL = Render::url('index.php?controller=administration_main&subcontroller=administration_security', '<img src="' . OOZ_SET_IMAGE_PATH . '10.png" alt="' . OOZ_TXT_559 . '" border="0"><span>' . OOZ_TXT_560 . '</span>', '');
    $html .= Render::secureReturn($URL, $_SESSION['access_role_id'], 1);

    //$imageURL = Render::url('index.php?controller=administration_main&subcontroller=administration_item_settings', '', '',OOZ_SET_IMAGE_PATH . '11.png');
    $URL = Render::url('index.php?controller=administration_main&subcontroller=administration_item_settings', '<img src="' . OOZ_SET_IMAGE_PATH . '11.png" alt="' . OOZ_TXT_50 . '" border="0"><span>' . OOZ_TXT_50 . '</span>', '');
    $html .= Render::secureReturn($URL, $_SESSION['access_role_id'], 1);

    $imageURL = Render::url('index.php?controller=administration_main&subcontroller=administration_actions', '', '', OOZ_SET_IMAGE_PATH . 'manageActions.png');
    $URL = Render::url('index.php?controller=administration_main&subcontroller=administration_actions', OOZ_TXT_411, '');


// for BulkUpdate SLS
    $sql = "SELECT groups from aims_group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "' AND groups LIKE '%{31}%'";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    if (!empty($row['groups'])) {
        //$imageURL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=6', '', '',OOZ_SET_IMAGE_PATH . 'reportManager.png');
       //$URL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=6', '<img src="' . OOZ_SET_IMAGE_PATH . '12.png" alt="SLS BulkUpdate" border="0"><span>SLS BulkUpdate</span>', '');
        $URL = Render::url('new/index.php/searches/index/19', '<img src="' . OOZ_SET_IMAGE_PATH . '12.png" alt="SLS BulkUpdate" border="0"><span>SLS BulkUpdate</span>', '');
        $html .= Render::secureReturn($URL, $_SESSION['access_role_id'], 5);
    }

// for BulkUpdate Second Level Advanced
    $sql = "SELECT groups from aims_group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "' AND groups LIKE '%{428}%'";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    if (!empty($row['groups'])) {
        $URL = Render::url('new/index.php/searches/index/14', '<img src="' . OOZ_SET_IMAGE_PATH . '12.png" alt="Second Level Advanced BulkUpdate" border="0"><span>Second Level Advanced BulkUpdate</span>', '');
        $html .= Render::secureReturn($URL, $_SESSION['access_role_id'], 5);
    }
// for BulkUpdate Pilot-Follow Up
    $sql = "SELECT groups from aims_group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "' AND groups LIKE '%{431}%'";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    if (!empty($row['groups'])) {
        $URL = Render::url('new/index.php/searches/index/15', '<img src="' . OOZ_SET_IMAGE_PATH . '12.png" alt="Pilot-Follow Up BulkUpdate" border="0"><span>Pilot-Follow Up BulkUpdate</span>', '');
        $html .= Render::secureReturn($URL, $_SESSION['access_role_id'], 5);
    }
    // for BulkUpdate Pilot-SLS
    $sql = "SELECT groups from aims_group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "' AND groups LIKE '%{430}%'";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    if (!empty($row['groups'])) {
        $URL = Render::url('new/index.php/searches/index/16', '<img src="' . OOZ_SET_IMAGE_PATH . '12.png" alt="Pilot-SLS BulkUpdate" border="0"><span>Pilot-SLS BulkUpdate</span>', '');
        $html .= Render::secureReturn($URL, $_SESSION['access_role_id'], 5);
    }
// for BulkUpdate Pending Fixing TE-IU
    $sql = "SELECT groups from aims_group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "' AND groups LIKE '%{416}%'";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    if (!empty($row['groups'])) {
        //$imageURL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=6', '', '',OOZ_SET_IMAGE_PATH . 'reportManager.png');
        $URL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=680', '<img src="' . OOZ_SET_IMAGE_PATH . '12.png" alt="' . OOZ_TXT_680 . '" border="0"><span>' . OOZ_TXT_680 . '</span>', '');
        $html .= Render::secureReturn($URL, $_SESSION['access_role_id'], 5);
    }

// for BulkUpdate Field Support Supers
    $sql = "SELECT groups from aims_group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "' AND groups LIKE '%{420}%'";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    if (!empty($row['groups'])) {
        $URL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=9', '<img src="' . OOZ_SET_IMAGE_PATH . '12.png" alt="' . OOZ_TXT_678 . '" border="0"><span>' . OOZ_TXT_678 . '</span>', '');
        $html .= Render::secureReturn($URL, $_SESSION['access_role_id'], 5);

        $URL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=10', '<img src="' . OOZ_SET_IMAGE_PATH . '12.png" alt="' . OOZ_TXT_679 . '" border="0"><span>' . OOZ_TXT_679 . '</span>', '');
        $html .= Render::secureReturn($URL, $_SESSION['access_role_id'], 5);
    }

// for BulkUpdate NOC new
    $sql = "SELECT groups from aims_group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "' AND groups LIKE '%{4}%'";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    if (!empty($row['groups'])) {
        $URL = Render::url('new/index.php/searches/index/17', '<img src="' . OOZ_SET_IMAGE_PATH . '13.png" alt="NOC BulkUpdate" border="0"><span>NOC BulkUpdate</span>', '');
        $html .= Render::secureReturn($URL, $_SESSION['access_role_id'], 5);
    }
// for BulkUpdate CC Follow UP
    $sql = "SELECT groups from aims_group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "' AND groups LIKE '%{49}%'";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    if (!empty($row['groups'])) {
        //$imageURL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=19', '', '',OOZ_SET_IMAGE_PATH . 'reportManager.png');
       // $URL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=19', '<img src="' . OOZ_SET_IMAGE_PATH . '13.png" alt="BulkUpdate CC Follow UP" border="0"><span>BulkUpdate CC Follow UP</span>', '');
		$URL = Render::url('new/index.php/searches/index/18', '<img src="' . OOZ_SET_IMAGE_PATH . '13.png" alt="BulkUpdate CC Follow UP" border="0"><span>BulkUpdate CC Follow UP</span>', '');
        $html .= Render::secureReturn($URL, $_SESSION['access_role_id'], 5);
    }
// for BulkUpdate CC Business Technical Support
    $sql = "SELECT groups from aims_group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "' AND groups LIKE '%{33}%'";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    if (!empty($row['groups'])) {
        //$imageURL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=20', '', '',OOZ_SET_IMAGE_PATH . 'reportManager.png');
        $URL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=20', '<img src="' . OOZ_SET_IMAGE_PATH . '13.png" alt="BulkUpdate CC Business Technical Support" border="0"><span>BulkUpdate CC Business Technical Support</sapn>', '');
        $html .= Render::secureReturn($URL, $_SESSION['access_role_id'], 5);
        $URL = Render::url('new/index.php/reports/get_report_search_form/10', '<img src="' . OOZ_SET_IMAGE_PATH . '07.png" alt="CC Business Technical Support FTTH" border="0"><span>CC Business Technical Support FTTH</span>', '');
        $html .= Render::secureReturn( $URL, $_SESSION['access_role_id'], 5);
    }
    // for BulkUpdate CC online support Support
    $sql = "SELECT groups from aims_group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "' AND groups LIKE '%{407}%'";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    if (!empty($row['groups'])) {
        //$imageURL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=20', '', '',OOZ_SET_IMAGE_PATH . 'reportManager.png');
        $URL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=11', '<img src="' . OOZ_SET_IMAGE_PATH . '13.png" alt="BulkUpdate CC online Support" border="0"><span>BulkUpdate CC online Support</sapn>', '');
        $html .= Render::secureReturn($URL, $_SESSION['access_role_id'], 5);
        $URL = Render::url('new/index.php/reports/get_report_search_form/11', '<img src="' . OOZ_SET_IMAGE_PATH . '07.png" alt="CC online Support FTTH" border="0"><span>CC online Support FTTH</span>', '');
        $html .= Render::secureReturn($URL, $_SESSION['access_role_id'], 5);
    }

    // for BulkUpdate FTTH Field Support
    $sql = "SELECT groups from aims_group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "' AND groups LIKE '%{434}%'";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    if (!empty($row['groups'])) {
        $URL = Render::url('new/index.php/reports/get_report_search_form/12', '<img src="' . OOZ_SET_IMAGE_PATH . '07.png" alt="FTTH Field Support" border="0"><span>FTTH Field Support</span>', '');
        $html .= Render::secureReturn( $URL, $_SESSION['access_role_id'], 5);
    }
    
    // for BulkUpdate FO-Fiber FTTH
    $sql = "SELECT groups from aims_group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "' AND groups LIKE '%{433}%'";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    if (!empty($row['groups'])) {
        $URL = Render::url('new/index.php/reports/get_report_search_form/13', '<img src="' . OOZ_SET_IMAGE_PATH . '07.png" alt="FO-Fiber FTTH" border="0"><span>FO-Fiber FTTH</span>', '');
        $html .= Render::secureReturn( $URL, $_SESSION['access_role_id'], 5);
    }


    // for BulkUpdate Installation - Operations
    $sql = "SELECT groups from aims_group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "' AND groups LIKE '%{39}%'";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    if (!empty($row['groups'])) {
        //$imageURL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=20', '', '',OOZ_SET_IMAGE_PATH . 'reportManager.png');
        $URL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=8', '<img src="' . OOZ_SET_IMAGE_PATH . '13.png" alt="BulkUpdate maintenance Operation" border="0"><span>BulkUpdate maintenance Operation</sapn>', '');
        $html .= Render::secureReturn($URL, $_SESSION['access_role_id'], 5);
    }

    // SSP group
    $sql = "SELECT groups from aims_group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "' AND groups LIKE '%{" . SSPGroupID . "}%'";
    //$sql = "SELECT group_id FROM " . OOZ_SET_TABLE_PREFIX . "groups WHERE group_id='".SSPGroupID."'";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    if (!empty($row['groups'])) {
        $URL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=bulkUpdate&id=' . SSPGroupID, '<img src="' . OOZ_SET_IMAGE_PATH . '12.png" alt="' . OOZ_TXT_672 . '" border="0"><span>' . OOZ_TXT_672 . '</span>', '');
        $html .= Render::secureReturn($imageURL . $URL, $_SESSION['access_role_id'], 5);
    }

    //for SLA report
    //$imageURL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=29', '','',OOZ_SET_IMAGE_PATH . '13.png');
    $URL = Render::url('index.php?controller=app_oneorzeroreportmanager_main&subcontroller=app_oneorzeroreportmanager_manage&option=get_Data&id=29', '<img src="' . OOZ_SET_IMAGE_PATH . '13.png" alt="SLA Report" border="0"><span>SLA Report</span>', '');
    $html .= Render::secureReturn($URL, $_SESSION['access_role_id'], 5);

    $bulkCreateAccess = explode(",", bulkCreateAccess);
    // Bulk create tickets by upload excel sheet
    if (in_array($_SESSION['access_user_id'], $bulkCreateAccess)) {
        $URL = Render::url('index.php?controller=item_management_main&subcontroller=item_management_manage&option=bulk_create_tickets&func=searchForCustomer', '<img src="' . OOZ_SET_IMAGE_PATH . '13.png" alt="SLA Report" border="0"><span>Bulk Tickets Create</span>', '');
        $html .= Render::secureReturn($URL, $_SESSION['access_role_id'], 5);
    }

    // Bulk create tickets by upload excel sheet
    $NTRAbulkCreateAccess = explode(",", NTRAbulkCreateAccess);
    if (in_array($_SESSION['access_user_id'], $NTRAbulkCreateAccess)) {
        $URL = Render::url('index.php?controller=item_management_main&subcontroller=item_management_manage&option=ntra_bulk_create_tickets&func=searchForCustomer', '<img src="' . OOZ_SET_IMAGE_PATH . '13.png" alt="SLA Report" border="0"><span>NTRA Bulk Tickets Create</span>', '');
        $html .= Render::secureReturn($URL, $_SESSION['access_role_id'], 5);
    }

    //$tableRows = Render::tableData('', '', 'center', '', '', $cellData, 'row');
    //$html = Render::table('auto', '0', '10', '0', '', $tableRows);

    $html .= '</div>';
    return $html;
}

/**
 * Logic to load the appropriate template
 */
if ($_GET['controller'] == 'launch') {
    Render::renderPage('launch', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
} else {
    Render::renderPage('main', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}
?>
