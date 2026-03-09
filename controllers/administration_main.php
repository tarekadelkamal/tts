<?php
/**
 * Controller page for OneOrZero administration
 *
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
 * Controller Template Wrapper Functions
 */
/**
 * Creates secured navigation menu
 */
function showControllerMenu ()
{
   
    $html='<div class="side-menu corner-all">
        <div class="portal-list">
            <h2>'.OOZ_TXT_24.'</h2>
            <ul>';
    // Profile options
    /*$tableRows = Render::tableData('', '', 'center', '', array('tdTopLeft', 'tdLeftNavTopMiddle', 'tdTopRight'), array('', OOZ_TXT_24, ''), 'row');
    $image = Render::image(OOZ_SET_IMAGE_PATH . 'profile.png', OOZ_SET_SHOW_IMAGES);*/
    /*$URL = Render::url('index.php?controller=administration_main&subcontroller=administration_security&option=modify_user', OOZ_TXT_24, 'URLNav');
    $tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNavLast', array($image.$URL), 'row'), $_SESSION['access_role_id'], 5);
    $image = Render::image(OOZ_SET_IMAGE_PATH . 'profile.png', OOZ_SET_SHOW_IMAGES);

    $URL = Render::url('index.php?controller=administration_main&subcontroller=administration_GroupOnlineAgents','Group Online Agents', 'URLNav');
    $tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNavLast', array($image.$URL), 'row'), $_SESSION['access_role_id'], 5);*/
    ($_GET['option']=='modify_user' && $_GET['subcontroller']=='administration_security')?$modifyUserClass='class="active"':$modifyUserClass='';
    ($_GET['subcontroller']=='administration_GroupOnlineAgents')?$GroupOnlineAgentsClass='class="active"':$GroupOnlineAgentsClass='';
    ($_GET['subcontroller']=='administration_security' && ($_GET['option']=='' || $_GET['option']=='manage_users_groups' || $_GET['option']=='new_user' || $_GET['option']=='new_group' || $_GET['option']=='user_group_search'))?$securityClass='class="active"':$securityClass='';
    ($_GET['subcontroller']=='administration_item_settings' && ($_GET['option']=='modify_item_type' || $_GET['option']=='modify_menu_values' || $_GET['option']=='modify_menu_value_filters' || $_GET['option']=='' || $_GET['option']=='new_custom_field' || $_GET['option']=='new_item_type' || $_GET['option']=='manage_fields_types' || $_GET['option']=='field_type_search'))?$itemSettingsClass='class="active"':$itemSettingsClass='';
    ($_GET['subcontroller']=='administration_item_settings' && ($_GET['option']=='edit_templet' || $_GET['option']=='new_templet' || $_GET['option']=='manage_templet'))?$templetClass='class="active"':$templetClass='';
    ($_GET['subcontroller']=='administration_actions')?$actionsClass='class="active"':$actionsClass='';
    ($_GET['subcontroller']=='administration_SLA')?$SLAClass='class="active"':$SLAClass='';
    ($_GET['subcontroller']=='administration_ClosingReason')?$closingReasonClass='class="active"':$closingReasonClass='';
	($_GET['subcontroller']=='administration_GetLastComment')?$getLastComment='class="active"':$getLastComment='';
    ($_GET['subcontroller']=='administration_Pops')?$PopsClass='class="active"':$PopsClass='';
    ($_GET['subcontroller']=='administration_AgentMessages')?$agentMessagesClass='class="active"':$agentMessagesClass='';
    ($_GET['subcontroller']=='administration_settings')?$settingsClass='class="active"':$settingsClass='';
    ($_GET['subcontroller']=='administration_fcc_tickets_failures')?$FCC_tickets_failures='class="active"':$FCC_tickets_failures='';
    ($_GET['subcontroller']=='administration_bulk_update_pops')?$bulk_update_pops_Class='class="active"':$bulk_update_pops_Class='';
    ($_GET['subcontroller']=='add_bulk_of_users_on_groups')?$add_bulk_of_users_on_groups='class="active"':$add_bulk_of_users_on_groups='';
    ($_GET['subcontroller']=='active_deactivate_bulk_of_users')?$active_deactivate_bulk_of_users='class="active"':$active_deactivate_bulk_of_users='';
    ($_GET['subcontroller']=='bulk_add_groups_to_users')?$bulk_add_groups_to_users='class="active"':$bulk_add_groups_to_users='';
    ($_GET['subcontroller']=='bulk_add_groups_to_users')?$create_bulk_tickets='class="active"':$create_bulk_tickets='';
    ($_GET['subcontroller']=='bulk_remove_user_from_groups')?$bulk_remove_user_from_groups='class="active"':$bulk_remove_user_from_groups='';
    ($_GET['subcontroller']=='administration_close_fcc_ticket')?$close_fcc_ticket_Class='class="active"':$close_fcc_ticket_Class='';
    ($_GET['subcontroller']=='administration_close_bulk_ticket')?$close_bulk_ticket_Class='class="active"':$close_bulk_ticket_Class='';
    ($_GET['subcontroller']=='show_user_status')?$show_user_status_Class='class="active"':$show_user_status_Class='';
    ($_GET['subcontroller']=='manual_fcc_create')?$manual_fcc_create_Class='class="active"':$manual_fcc_create_Class='';
	($_GET['subcontroller']=='show_status_bulk_tickets')?$show_status_bulk_tickets='class="active"':$show_status_bulk_tickets='';
	($_GET['subcontroller']=='administration_workflows')?$workflows='class="active"':$workflows='';
	($_GET['subcontroller']=='administration_custom_fields_group')?$custom_fields_group='class="active"':$custom_fields_group='';

    $html.='<li class="new-ticket-item">'.Render::secureReturn('<a href ="new/index.php/users/edit_user/' . $_SESSION['access_user_id'] . '" class="URL">'.OOZ_TXT_24.'</a>', $_SESSION['access_role_id'], 5).'</li>';
    if($_SESSION['TeamLeader']==1)
    {
        $html.='<li class="new-ticket-item">'.Render::secureReturn('<a href="index.php?controller=administration_main&subcontroller=administration_GroupOnlineAgents" '.$GroupOnlineAgentsClass.'>Group Online Agents</a>', $_SESSION['access_role_id'], 4).'</li>
		   <li class="new-ticket-item">'.Render::secureReturn('<a href="index.php?controller=administration_main&subcontroller=administration_AgentMessages" '.$agentMessagesClass.'>'.OOZ_TXT_660.'</a>', $_SESSION['access_role_id'], 4).'</li>
		   ';
    }
    $html.='</ul></div>';


    // IMS options
    $html.='<div class="ticket-list">
            <h2>'.OOZ_TXT_380.'</h2>
            <ul>';

    $html.='<li class="new-ticket-item">'.Render::secureReturn('<a href="index.php?controller=administration_main&subcontroller=administration_security" '.$securityClass.'>'.OOZ_TXT_28.'</a>', $_SESSION['access_role_id'], 1).'</li>
	        <li class="new-ticket-item">'.Render::secureReturn('<a href="index.php?controller=administration_main&subcontroller=administration_item_settings" '.$itemSettingsClass.'>'.OOZ_TXT_49.'</a>', $_SESSION['access_role_id'], 1).'</li>
			<li class="new-ticket-item">'.Render::secureReturn('<a href="index.php?controller=administration_main&subcontroller=administration_item_settings&option=edit_templet" '.$templetClass.'>'.OOZ_TXT_634.'</a>', $_SESSION['access_role_id'], 1).'</li>
			<li class="new-ticket-item">'.Render::secureReturn('<a href="index.php?controller=administration_main&subcontroller=administration_actions" '.$actionsClass.'>'.OOZ_TXT_128.'</a>', $_SESSION['access_role_id'], 1).'</li>
			<li class="new-ticket-item">'.Render::secureReturn('<a href="index.php?controller=administration_main&subcontroller=administration_SLA" '.$SLAClass.'>'.OOZ_TXT_619.'</a>', $_SESSION['access_role_id'], 1).'</li>
			<li class="new-ticket-item">'.Render::secureReturn('<a href="index.php?controller=administration_main&subcontroller=administration_ClosingReason" '.$closingReasonClass.'>Closing Reasons</a>', $_SESSION['access_role_id'], 1).'</li>
			<li class="new-ticket-item">'.Render::secureReturn('<a href="new/index.php/tickets/admin/get_bulk_last_comment/get_last_comment" '.$getLastComment.'>Get Last Comment</a>', $_SESSION['access_role_id'], 1).'</li>
			';
    if ($_SESSION['access_user_id'] == '5595' OR $_SESSION['access_user_id'] == '3029' OR $_SESSION['access_user_id'] == '281' OR $_SESSION['access_user_id'] == '114' OR $_SESSION['access_user_id'] == '293' OR $_SESSION['access_user_id'] == '3500' OR $_SESSION['access_user_id'] == '1923'
        OR $_SESSION['access_user_id'] == '280' OR $_SESSION['access_user_id'] == '957' OR $_SESSION['access_user_id'] == '1122' OR $_SESSION['access_user_id'] == '1303' OR $_SESSION['access_user_id'] == '2175'
        OR $_SESSION['access_user_id'] == '3334' OR $_SESSION['access_user_id'] == '484' OR $_SESSION['access_user_id'] == '2054' OR $_SESSION['access_user_id'] == '2547' OR $_SESSION['access_user_id'] == '4853'
        OR $_SESSION['access_user_id'] == '15123' OR $_SESSION['access_user_id'] == '2020' OR $_SESSION['access_user_id'] == '4134' OR $_SESSION['access_user_id'] == '1798' OR $_SESSION['access_user_id'] == '747' OR $_SESSION['access_user_id'] == '12319' OR $_SESSION['access_user_id'] == '13846' OR $_SESSION['access_user_id'] == '23300' OR $_SESSION['access_user_id'] == '23225') {
        $html.= '<li class="new-ticket-item">'.Render::secureReturn('<a href="index.php?controller=administration_main&subcontroller=administration_Pops" '.$PopsClass.'>Pops</a>', $_SESSION['access_role_id'], 4).'</li>';
    }
    if ($_SESSION['access_user_id'] == '5595' OR $_SESSION['access_user_id'] == '3029' OR $_SESSION['access_user_id'] == '281' OR $_SESSION['access_user_id'] == '114' OR $_SESSION['access_user_id'] == '293' OR $_SESSION['access_user_id'] == '3500' OR $_SESSION['access_user_id'] == '1923'
        OR $_SESSION['access_user_id'] == '280' OR $_SESSION['access_user_id'] == '957' OR $_SESSION['access_user_id'] == '1122' OR $_SESSION['access_user_id'] == '1303' OR $_SESSION['access_user_id'] == '2175'
        OR $_SESSION['access_user_id'] == '3334' OR $_SESSION['access_user_id'] == '484' OR $_SESSION['access_user_id'] == '2054' OR $_SESSION['access_user_id'] == '2547' OR $_SESSION['access_user_id'] == '4853'
        OR $_SESSION['access_user_id'] == '15123' OR $_SESSION['access_user_id'] == '2020' OR $_SESSION['access_user_id'] == '4134' OR $_SESSION['access_user_id'] == '1798' OR $_SESSION['access_user_id'] == '747') {
        $html.= '<li class="new-ticket-item">'.Render::secureReturn('<a href="new/index.php/pops/pops_sla_bulk_update" '.$bulk_update_pops_Class.'>Bulk Update Pops</a>', $_SESSION['access_role_id'], 4).'</li>';
    }
    if ($_SESSION['access_user_id'] == '15123' OR $_SESSION['access_user_id'] == '4853' OR $_SESSION['access_user_id'] == '5595'
        OR $_SESSION['access_user_id'] == '2020' OR $_SESSION['access_user_id'] == '4134' OR $_SESSION['access_user_id'] == '1705'
        OR $_SESSION['access_user_id'] == '393' OR $_SESSION['access_user_id'] == '710' OR $_SESSION['access_user_id'] == '1422' 
        OR $_SESSION['access_user_id'] == '1846' OR $_SESSION['access_user_id'] == '3855' OR $_SESSION['access_user_id'] == '3875') {
        $html.= '<li class="new-ticket-item">'.Render::secureReturn('<a href="new/index.php/users/add_bulk_users_to_group" '.$add_bulk_of_users_on_groups.'>Add Bulk Users</a>', $_SESSION['access_role_id'], 1).'</li>';
        $html.= '<li class="new-ticket-item">'.Render::secureReturn('<a href="new/index.php/users/active_deactivate_bulk_of_users" '.$active_deactivate_bulk_of_users.'>Active Bulk Users</a>', $_SESSION['access_role_id'], 1).'</li>';
        $html.= '<li class="new-ticket-item">'.Render::secureReturn('<a href="new/index.php/users/bulk_add_groups_to_users" '.$bulk_add_groups_to_users.'>Bulk Groups To Users</a>', $_SESSION['access_role_id'], 1).'</li>';
        $html.= '<li class="new-ticket-item">'.Render::secureReturn('<a href="new/index.php/users/bulk_remove_user_from_groups" '.$bulk_remove_user_from_groups.'>Remove User From Groups</a>', $_SESSION['access_role_id'], 1).'</li>';
    }

    /*show user status*/
    if ($_SESSION['access_role_id'] == 1 OR $_SESSION['access_user_id'] == '4134' OR $_SESSION['access_user_id'] == '2020' OR $_SESSION['access_user_id'] == '1705' OR $_SESSION['access_user_id'] == '5054' OR $_SESSION['access_user_id'] == '393') {
        $html .= '<li class="new-ticket-item">' . Render::secureReturn('<a href="new/index.php/users/show_user_status" ' . $show_user_status_Class . '>Show User Status</a>', $_SESSION['access_role_id'], 4) . '</li>';
    }
    if ($_SESSION['access_role_id'] == 1 OR $_SESSION['access_user_id'] == '4134' OR $_SESSION['access_user_id'] == '2020' OR $_SESSION['access_user_id'] == '1705' OR $_SESSION['access_user_id'] == '5054' OR $_SESSION['access_user_id'] == '393') {
           $html.= '<li class="new-ticket-item">'.Render::secureReturn('<a href="new/index.php/users/show_users_for_groups" >Show Users For Groups</a>', $_SESSION['access_role_id'], 1).'</li>';
    }
  
    /*show user status*/
    if ($_SESSION['access_role_id'] == 1 OR $_SESSION['access_user_id'] == '14' OR $_SESSION['access_user_id'] == '296' OR $_SESSION['access_user_id'] == '694') {
        $html .= '<li class="new-ticket-item">' . Render::secureReturn('<a href="new/index.php/tickets/bulk_update/show_status_bulk_tickets" ' . $show_user_status_Class . '>Show Bulk Tickets Status</a>', $_SESSION['access_role_id'], 4) . '</li>';
    }
    
    /*manual retry fcc create*/
    if ($_SESSION['access_role_id'] == 1 OR $_SESSION['access_user_id'] == '1798' OR $_SESSION['access_user_id'] == '3334' OR $_SESSION['access_user_id'] == '281') {
        $html .= '<li class="new-ticket-item">' . Render::secureReturn('<a href="new/index.php/tickets/manual_fcc_retry_report" ' . $manual_fcc_create_Class . '>Manual Retry FCC Create</a>', $_SESSION['access_role_id'], 4) . '</li>';
    }
 if ($_SESSION['access_role_id'] == 1 OR $_SESSION['access_user_id'] == '1798' OR $_SESSION['access_user_id'] == '3334' OR $_SESSION['access_user_id'] == '281') {
        $html .= '<li class="new-ticket-item">' . Render::secureReturn('<a href="new/index.php/tickets/manual_fcc_retry_close" ' . $manual_fcc_create_Class . '>Manual Retry FCC Close</a>', $_SESSION['access_role_id'], 4) . '</li>';
    }

    if ($_SESSION['access_user_id'] == '5595' OR $_SESSION['access_user_id'] == '4853' OR $_SESSION['access_user_id'] == '15123' OR $_SESSION['access_user_id'] == '3500' OR $_SESSION['access_user_id'] == '7507' OR $_SESSION['access_user_id'] == '2437'
        OR $_SESSION['access_user_id'] == '280' OR $_SESSION['access_user_id'] == '957' OR $_SESSION['access_user_id'] == '4265' OR $_SESSION['access_user_id'] == '484' OR $_SESSION['access_user_id'] == '2547'
        OR $_SESSION['access_user_id'] == '1122' OR $_SESSION['access_user_id'] == '2175' OR $_SESSION['access_user_id'] == '2454' OR $_SESSION['access_user_id'] == '1923' OR $_SESSION['access_user_id'] == '1060'
        OR $_SESSION['access_user_id'] == '3334' OR $_SESSION['access_user_id'] == '281' OR $_SESSION['access_user_id'] == '3501' OR $_SESSION['access_user_id'] == '1798') {
        $html.= '<li class="new-ticket-item">'.Render::secureReturn('<a href="new/index.php/tickets/close_fcc_ticket" '.$close_fcc_ticket_Class.'>Close FCC Ticket</a>', $_SESSION['access_role_id'], 4).'</li>';
    }
    /*create bulk ticket*/
    if ($_SESSION['access_role_id'] == 1 OR $_SESSION['access_user_id'] == '729' OR $_SESSION['access_user_id'] == '281' OR $_SESSION['access_user_id'] == '1798' OR $_SESSION['access_user_id'] == '14245' OR $_SESSION['access_user_id'] == '2054' OR $_SESSION['access_user_id'] == '5356') {
        $html .= '<li class="new-ticket-item">' . Render::secureReturn('<a href="new/index.php/tickets/Bulk_create/add_bulk_tickets" ' . $create_bulk_tickets . '>Create Bulk Tickets</a>', $_SESSION['access_role_id'], 4) . '</li>';
    }
    /*close bulk ticket*/
    if ($_SESSION['access_role_id'] == 1 OR $_SESSION['access_user_id'] == '7066' OR $_SESSION['access_user_id'] == '393' OR $_SESSION['access_user_id'] == '5054' OR $_SESSION['access_user_id'] == '1705' OR $_SESSION['access_user_id'] == '2020') {
        $html .= '<li class="new-ticket-item">' . Render::secureReturn('<a href="new/index.php/tickets/Bulk_update/close_bulk_tickets" ' . $close_bulk_ticket_Class . '>Close Bulk Tickets</a>', $_SESSION['access_role_id'], 4) . '</li>';
    }
    $html.= '<li class="new-ticket-item">'.Render::secureReturn('<a href="index.php?controller=administration_main&subcontroller=administration_fcc_tickets_failures" '.$FCC_tickets_failures.'>FCC Tickets Failures </a>', $_SESSION['access_role_id'], 1).'</li>';
	if ($_SESSION['access_user_id'] == '4853' OR $_SESSION['access_user_id'] == '5595') {
        $html .= '<li class="new-ticket-item">' . Render::secureReturn('<a href="new/index.php/workflows/index" ' . $workflows . '>Workflows</a>', $_SESSION['access_role_id'], 4) . '</li>';
		$html .= '<li class="new-ticket-item">' . Render::secureReturn('<a href="new/index.php/custom_fields/groups" ' . $custom_fields_group . '>Custom Field Group</a>', $_SESSION['access_role_id'], 4) . '</li>';
    }
    
    
    /*reports creation    creatred by  tarek */ 
    if ($_SESSION['access_role_id'] == 1 OR $_SESSION['access_user_id'] == '729' OR $_SESSION['access_user_id'] == '281' OR $_SESSION['access_user_id'] == '1798' OR $_SESSION['access_user_id'] == '14245' OR $_SESSION['access_user_id'] == '2054' OR $_SESSION['access_user_id'] == '5356') {
        $html .= '<li class="new-ticket-item">' . Render::secureReturn('<a href="new/index.php/searches/admin/report_parameter/index" ' . $close_bulk_ticket_Class . '>Report Parameters</a>', $_SESSION['access_role_id'], 4) . '</li>';
    }
    if ($_SESSION['access_role_id'] == 1 OR $_SESSION['access_user_id'] == '729' OR $_SESSION['access_user_id'] == '281' OR $_SESSION['access_user_id'] == '1798' OR $_SESSION['access_user_id'] == '14245' OR $_SESSION['access_user_id'] == '2054' OR $_SESSION['access_user_id'] == '5356') {
        $html .= '<li class="new-ticket-item">' . Render::secureReturn('<a href="new/index.php/searches/admin/Custom_field_groups/custom" ' . $close_bulk_ticket_Class . '>Custom Fields</a>', $_SESSION['access_role_id'], 4) . '</li>';
    }
    if ($_SESSION['access_role_id'] == 1 OR $_SESSION['access_user_id'] == '729' OR $_SESSION['access_user_id'] == '281' OR $_SESSION['access_user_id'] == '1798' OR $_SESSION['access_user_id'] == '14245' OR $_SESSION['access_user_id'] == '2054' OR $_SESSION['access_user_id'] == '5356') {
        $html .= '<li class="new-ticket-item">' . Render::secureReturn('<a href="new/index.php/searches/admin/Custom_field_groups_result" ' . $close_bulk_ticket_Class . '>Custom Field Groups Result</a>', $_SESSION['access_role_id'], 4) . '</li>';
    }
    
    
    $settings = parse_ini_file('configuration/server_settings.php');
    $FCCRequestsUsersArray=explode(',',$settings['FCCRequestsAccess']);
    $columnArray = array ('user_name');
    $condition = "WHERE user_id = '".$_SESSION['access_user_id']."'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    if (in_array($row['user_name'],$FCCRequestsUsersArray)) {
        $html.= '<li class="new-ticket-item">'.Render::secureReturn('<a href="index.php?controller=administration_main&subcontroller=administration_FCC" '.$PopsClass.'>FCC Requests/Responses</a>', $_SESSION['access_role_id'], 1).'</li>';
    }
    $html.='</ul>
    </div>';

    /*$tableRows .= Render::secureReturn(Render::tableData('3', '', 'center', '', 'tdLeftNavShaded', array(OOZ_TXT_380), 'row'), $_SESSION['access_role_id'], 1);
	$image = Render::image(OOZ_SET_IMAGE_PATH . 'key.png', OOZ_SET_SHOW_IMAGES);
	$URL = Render::url('index.php?controller=administration_main&subcontroller=administration_security', OOZ_TXT_28, 'URLNav');*/

    /*$tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNav', array($image.$URL), 'row'), $_SESSION['access_role_id'], 1);
	$image = Render::image(OOZ_SET_IMAGE_PATH . 'itemSettings.png', OOZ_SET_SHOW_IMAGES);
    $URL = Render::url('index.php?controller=administration_main&subcontroller=administration_item_settings', OOZ_TXT_49, 'URLNav');*/

    /*$tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNav', array($image.$URL), 'row'), $_SESSION['access_role_id'], 1);
    //sms templet
    $image = Render::image(OOZ_SET_IMAGE_PATH . 'newItem.png', OOZ_SET_SHOW_IMAGES);
    $URL = Render::url('index.php?controller=administration_main&subcontroller=administration_item_settings&option=edit_templet', OOZ_TXT_634, 'URLNav');*/

    /*$tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNavLast', array($image.$URL), 'row'), $_SESSION['access_role_id'], 1);
	$image = Render::image(OOZ_SET_IMAGE_PATH . 'actions.png', OOZ_SET_SHOW_IMAGES);
    $URL = Render::url('index.php?controller=administration_main&subcontroller=administration_actions', OOZ_TXT_128, 'URLNav');
    $tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNavLast', array($image.$URL), 'row'), $_SESSION['access_role_id'], 1);*/

    //edit by Mzaki To add SLA rules
    /*$image = Render::image(OOZ_SET_IMAGE_PATH . 'SLA.jpg', OOZ_SET_SHOW_IMAGES,'" width="20" "');
    $URL = Render::url('index.php?controller=administration_main&subcontroller=administration_SLA', OOZ_TXT_619, 'URLNav');
    $tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNav', array($image.$URL), 'row'), $_SESSION['access_role_id'], 1);*/
    //end MZAKi
    //edit by Mzaki To add Closing Reasons rules
    /*$image = Render::image(OOZ_SET_IMAGE_PATH . 'actions.png', OOZ_SET_SHOW_IMAGES,'" width="20" "');
    $URL = Render::url('index.php?controller=administration_main&subcontroller=administration_ClosingReason','Closing Reasons', 'URLNav');
    $tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNav', array($image.$URL), 'row'), $_SESSION['access_role_id'], 1);*/
    //end MZAKi


    /*$image = Render::image(OOZ_SET_IMAGE_PATH . 'actions.png', OOZ_SET_SHOW_IMAGES,'" width="20" "');
    $URL = Render::url('index.php?controller=administration_main&subcontroller=administration_AgentMessages',OOZ_TXT_660, 'URLNav');
    $tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNav', array($image.$URL), 'row'), $_SESSION['access_role_id'], 5);*/



    /*$image = Render::image(OOZ_SET_IMAGE_PATH . 'actions.png', OOZ_SET_SHOW_IMAGES,'" width="20" "');
    $URL = Render::url('index.php?controller=administration_main&subcontroller=administration_AgentMessages',OOZ_TXT_660, 'URLNav');
    $tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNav', array($image.$URL), 'row'), $_SESSION['access_role_id'], 3);*/


    // System options
    $html.='<div class="ticket-list">
            <h2>'.OOZ_TXT_381.'</h2>
            <ul>';

    $html.='<li class="new-ticket-item">'.Render::secureReturn('<a href="index.php?controller=administration_main&subcontroller=administration_settings" '.$settingsClass.'>'.OOZ_TXT_55.'</a>', $_SESSION['access_role_id'], 1).'</li>
	        <li class="new-ticket-item">'.Render::secureReturn('<a href="index.php?controller=administration_main&subcontroller=administration_procedures">'.OOZ_TXT_230.'</a>', $_SESSION['access_role_id'], 0).'</li>';

    /*$tableRows .= Render::secureReturn(Render::tableData('3', '', 'center', '', 'tdLeftNavShaded', array(OOZ_TXT_381), 'row'), $_SESSION['access_role_id'], 1);
    $image = Render::image(OOZ_SET_IMAGE_PATH . 'settings.png', OOZ_SET_SHOW_IMAGES);
	$URL = Render::url('index.php?controller=administration_main&subcontroller=administration_settings', OOZ_TXT_55, 'URLNav');*/

    /*$tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNav', array($image.$URL), 'row'), $_SESSION['access_role_id'], 1);
	$image = Render::image(OOZ_SET_IMAGE_PATH . 'procedures.png', OOZ_SET_SHOW_IMAGES);
    $URL = Render::url('index.php?controller=administration_main&subcontroller=administration_procedures', OOZ_TXT_230, 'URLNav');
    $tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNavLast', array($image.$URL), 'row'), $_SESSION['access_role_id'], 0);
    // Bottom Cell
    $tableRows .= Render::tableData('3', '', 'left', '', 'tdLeftNavBottom', array('&nbsp;'), 'row');*/
    //$html = Render::table('200', '0', '0', '0', '', $tableRows);

    $html.='</ul>
        </div>
    </div>';
    return $html;
}
/**
 * SubController()
 *
 * @return
 */
function SubController()
{ 
     
    if ($_SESSION['access_role_id'] <= 1){
        Render::setController(@$_GET['subcontroller'], 'administration_portal', OOZ_SET_INSTALL_PATH);
    }else{
        Render::setController(@$_GET['subcontroller'], 'administration_security', OOZ_SET_INSTALL_PATH);
    }


}
/**
 * Page rendered from controller
 */
Render::renderPage('all_controllers', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);

?>
