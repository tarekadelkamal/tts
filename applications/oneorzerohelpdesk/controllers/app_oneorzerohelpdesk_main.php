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
require_once OOZ_SET_FRAMEWORK_PATH . "/lib/ooz_render.class.php";
/**
 * Controller specific constants
 */
define('OOZ_HEL_SUB_URL', 'index.php?controller=app_oneorzerohelpdesk_main');
/**
 * Initiate Application Constants and variables
 */
Render::setConstantsFromFile(OOZ_SET_INSTALL_PATH. 'applications/oneorzerohelpdesk/language/' . OOZ_SET_LANGUAGE . '.lang.php');
if (file_exists(OOZ_SET_WRITEABLE_DIRECTORY. 'applications/oneorzerohelpdesk/configuration/helpdesk_settings.php')){
	Render::setConstantsFromFile( OOZ_SET_WRITEABLE_DIRECTORY. 'applications/oneorzerohelpdesk/configuration/helpdesk_settings.php');
	define('OOZ_HDESK_CONFIGURED',true);
}else{
	define('OOZ_HDESK_CONFIGURED',false);
}
/**
 * Load sub controller based on passed in GET information
 */
function subController()
{
	Render::setController(@$_GET['subcontroller'], 'app_oneorzerohelpdesk_manage', OOZ_SET_INSTALL_PATH);
}
/**
 * Creates secured navigation menu
 */
function showControllerMenu ()
{
	// Item Options
	//$tableRows = Render::tableData('', '', 'center', '', array('tdTopLeft', 'tdLeftNavTopMiddle', 'tdTopRight'), array('', APP_TXT_48, ''), 'row');
    $data='<div class="side-menu corner-all">
        <div class="portal-list">
            <h2>Portal View</h2>
            <ul>';
	//$image = Render::image(OOZ_SET_IMAGE_PATH . 'launch.png', OOZ_SET_SHOW_IMAGES);
	//$URL = Render::url(OOZ_HEL_SUB_URL . '&subcontroller=app_oneorzerohelpdesk_manage&option=show_quick_launch', APP_TXT_56, 'URLNav');
	
	//$tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNav', array($image . $URL), 'row'), $_SESSION['access_role_id'], 5);
	//$URL = Render::url(OOZ_HEL_SUB_URL . '&subcontroller=app_oneorzerohelpdesk_manage&option=show_quick_launch', APP_TXT_56, 'URLNav');
	$data .= Render::secureReturn('<li class="pad-item"><a href="'.OOZ_HEL_SUB_URL.'&subcontroller=app_oneorzerohelpdesk_manage&option=show_quick_launch">'.APP_TXT_56.'</a></li>', $_SESSION['access_role_id'], 5);
	//$image = Render::image(OOZ_SET_IMAGE_PATH . 'portal.png', OOZ_SET_SHOW_IMAGES);
	//$URL = Render::url(OOZ_HEL_SUB_URL . '&subcontroller=app_oneorzerohelpdesk_manage&option=show_portal', APP_TXT_55, 'URLNav');
	//$tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNavLast', array($image . $URL), 'row'), $_SESSION['access_role_id'], 5);
	$data .= Render::secureReturn('<li class="info-item"><a href="'.OOZ_HEL_SUB_URL.'&subcontroller=app_oneorzerohelpdesk_manage&option=show_portal">'.APP_TXT_55.'</a></li>', $_SESSION['access_role_id'], 5);
	
	//$image = Render::image(OOZ_SET_IMAGE_PATH . 'Telecom-Egypt-logo.jpg', OOZ_SET_SHOW_IMAGES,'','\' width="20" hieght="20"\'' );
	//$URL = Render::url(OOZ_HEL_SUB_URL . '&subcontroller=app_oneorzerohelpdesk_manage&option=getLineInfo', APP_TXT_73, 'URLNav');
	//$tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNavLast', array($image . $URL), 'row'), $_SESSION['access_role_id'], 5);
	$data .= Render::secureReturn('<li class="info-item"><a href="'.OOZ_HEL_SUB_URL.'&subcontroller=app_oneorzerohelpdesk_manage&option=getLineInfo">'.APP_TXT_73.'</a></li>', $_SESSION['access_role_id'], 5);
	$service_id[] = '0';
	//get users have access to old fcc web services
	//1=createTicket, 2=search_ticket_te, 3=getComplainStage
	$sql_access_user = "SELECT service_id FROM `old_fcc_web_service_access_users` WHERE `user_id` = '".$_SESSION['access_user_id']."'";
	$result_access_user = DB::query($sql_access_user, DSN, OOZ_SET_SHOW_SQL);
	while ($row_service_id = DB::fetchArray($result_access_user)) {
                $service_id[] = $row_service_id['service_id'];
            }
	// get user group to allow user to see the two below menus or hide
	$sql = "SELECT groups from aims_group_members WHERE user_id = '".$_SESSION['access_user_id']."' AND groups LIKE '%{20}%'";
	$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	$row = DB::fetchArray($result);
	if(in_array('1',$service_id)){
		$data .= Render::secureReturn('<li class="ticket-item"><a href="'.OOZ_HEL_SUB_URL.'&subcontroller=app_oneorzerohelpdesk_manage&option=createTicket">'.APP_TXT_74.'</a></li>', $_SESSION['access_role_id'], 5);
		}
	//$image = Render::image(OOZ_SET_IMAGE_PATH . 'Telecom-Egypt-logo.jpg', OOZ_SET_SHOW_IMAGES,'','\' width="20" hieght="20"\'' );
	//$URL = Render::url(OOZ_HEL_SUB_URL . '&subcontroller=app_oneorzerohelpdesk_manage&option=createTicket', APP_TXT_74, 'URLNav');
	//$tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNavLast', array($image . $URL), 'row'), $_SESSION['access_role_id'], 5);
	if(!empty($row['groups']) OR in_array('2',$service_id)){
	$data .= Render::secureReturn('<li class="ticket-item"><a href="new/index.php/searches/search_ticket_te">'.APP_TXT_97.'</a></li>', $_SESSION['access_role_id'], 5);
	}	
	//$image = Render::image(OOZ_SET_IMAGE_PATH . 'Telecom-Egypt-logo.jpg', OOZ_SET_SHOW_IMAGES,'','\' width="20" hieght="20"\'' );
	//$URL = Render::url(OOZ_HEL_SUB_URL . '&subcontroller=app_oneorzerohelpdesk_manage&option=getComplainStage', APP_TXT_75, 'URLNav');
	//$tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNavLast', array($image . $URL), 'row'), $_SESSION['access_role_id'], 5);
	if(!empty($row['groups'])){
	$data.= Render::secureReturn('<li class="ticket-item"><a href="'.OOZ_HEL_SUB_URL.'&subcontroller=app_oneorzerohelpdesk_manage&option=getComplainStage">'.APP_TXT_75.'</a></li>', $_SESSION['access_role_id'], 5).'</ul>
        </div>';
	}
	//end the two menus
	
	/*$tableRows .= Render::secureReturn(Render::tableData('3', '', 'center', '', 'tdLeftNavShaded', array(APP_TXT_1), 'row'), $_SESSION['access_role_id'], 5);
	$image = Render::image(OOZ_SET_IMAGE_PATH . 'newItem.png', OOZ_SET_SHOW_IMAGES);
	$URL = Render::url(OOZ_HEL_SUB_URL . '&subcontroller=item_management_manage&option=show_item_types&default_item_type=' . HELPDESK_SET_ITEM_TYPE, APP_TXT_2, 'URLNav');
	$tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNav', array($image . $URL), 'row'), $_SESSION['access_role_id'], 4);
	$image = Render::image(OOZ_SET_IMAGE_PATH . 'savedSearchSmall.png', OOZ_SET_SHOW_IMAGES);
	$URL = Render::url(OOZ_HEL_SUB_URL . '&subcontroller=search_management_manage&option=show_saved_searches', APP_TXT_21, 'URLNav');
	$tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNav', array($image . $URL), 'row'), $_SESSION['access_role_id'], 5);
	$image = Render::image(OOZ_SET_IMAGE_PATH . 'search.png', OOZ_SET_SHOW_IMAGES);
	$URL = Render::url(OOZ_HEL_SUB_URL . '&subcontroller=search_management_manage&option=show_quick_search', APP_TXT_62, 'URLNav');
	$tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNav', array($image . $URL), 'row'), $_SESSION['access_role_id'], 5);
	$image = Render::image(OOZ_SET_IMAGE_PATH . 'complexSearch.png', OOZ_SET_SHOW_IMAGES);
	$URL = Render::url(OOZ_HEL_SUB_URL . '&subcontroller=search_management_manage&option=show_item_search&item_types=' . HELPDESK_SET_ITEM_TYPE, APP_TXT_11, 'URLNav');
	$tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNavLast', array($image . $URL), 'row'), $_SESSION['access_role_id'], 5);
	
	// News
	$tableRows .= Render::secureReturn(Render::tableData('3', '', 'center', '', 'tdLeftNavShaded', array(APP_TXT_44), 'row'), $_SESSION['access_role_id'], 5);
	$image = Render::image(OOZ_SET_IMAGE_PATH . 'announcementsSmall.png', OOZ_SET_SHOW_IMAGES);
	$URL = Render::url(OOZ_HEL_SUB_URL . '&subcontroller=app_oneorzerohelpdesk_manage&option=show_announcements', APP_TXT_6, 'URLNav');
	$tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNavLast', array($image . $URL), 'row'), $_SESSION['access_role_id'], 5);
	// Application Administrative Options
	$tableRows .= Render::secureReturn(Render::tableData('3', '', 'center', '', 'tdLeftNavShaded', array(APP_TXT_30), 'row'), $_SESSION['access_role_id'], 0);
	$image = Render::image(OOZ_SET_IMAGE_PATH . 'helpdeskSettings.png', OOZ_SET_SHOW_IMAGES);
	$URL = Render::url(OOZ_HEL_SUB_URL . '&subcontroller=app_oneorzerohelpdesk_manage&option=helpdesk_settings', APP_TXT_31, 'URLNav');
	$tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNavLast', array($image . $URL), 'row'), $_SESSION['access_role_id'], 0);*/
	// Bottom Cell
	//$tableRows .= Render::tableData('3', '', 'left', '', 'tdLeftNavBottom', array('&nbsp;'), 'row');
	//$html = Render::table('200', '0', '0', '0', '', $tableRows);
	$data.='<div class="ticket-list">
            <h2>Ticket</h2>
            <ul>
                <li class="new-ticket-item"><a href="new/index.php/tickets/create_ticket">'.APP_TXT_2.'</a></li>
                <li class="ticket-seacher-item"><a href="'.OOZ_HEL_SUB_URL . '&subcontroller=search_management_manage&option=show_saved_searches">'.APP_TXT_21.'</a></li>
                <li class="search-ticket-item"><a href="new/index.php/static_pages/Search_tickets">'.APP_TXT_62.'</a></li>
                <li class="search-ticket-item"><a href="'.OOZ_HEL_SUB_URL . '&subcontroller=search_management_manage&option=show_item_search&item_types=">'.APP_TXT_11.'</a></li>
            </ul>
        </div>';
	/// CR# 12201
	/*$data.=' 
        <div class="news-list">
            <h2>News</h2>
            <ul>
                <li class="news-item"><a href="'.OOZ_HEL_SUB_URL.'&subcontroller=app_oneorzerohelpdesk_manage&option=show_announcements">Announcements</a></li>
            </ul>

        </div>
    </div>';*/
	//// End of CR# 12201
	return $data;
}

/**
 * Page rendered from controller
 */
Render::renderPage('all_controllers', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);

?>
