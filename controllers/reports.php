<?php


require_once OOZ_SET_FRAMEWORK_PATH . "/lib/ooz_render.class.php";

function showControllerMenu ()
{
    $html='<div class="side-menu corner-all">
        <div class="portal-list">
            <h2>'.OOZ_TXT_24.'</h2>
            <ul>';
    // Profile options
    ($_GET['subcontroller']=='rpt_itemGroupTransfare')?$transferClass='class="active"':$transferClass='';
    ($_GET['subcontroller']=='rpt_CountTicketByStatus')?$groupTicketClass='class="active"':$groupTicketClass='';
    ($_GET['subcontroller']=='rpt_closedItemGroup')?$closedTicketsClass='class="active"':$closedTicketsClass='';
    ($_GET['subcontroller']=='ticketsCount')?$automaticTransferClass='class="active"':$automaticTransferClass='';
    ($_GET['subcontroller']=='rpt_need_follow_up_tickets')?$need_follow_up_tickets_class='class="active"':$need_follow_up_tickets_class='';
    $html.='<li class="new-ticket-item">'.Render::secureReturn('<a href="new/index.php/reports/reports_info/no_of_transferred_tickets" '.$transferClass.'>Number Of Transfered Tickets</a>', $_SESSION['access_role_id'], 5).'</li>
	 		 <li class="new-ticket-item">'.Render::secureReturn('<a href="index.php?controller=reports&subcontroller=rpt_CountTicketByStatus" '.$groupTicketClass.'>Groups\' Tickets View</a>', $_SESSION['access_role_id'], 5).'</li>
			 <li class="new-ticket-item">'.Render::secureReturn('<a href="index.php?controller=reports&subcontroller=rpt_closedItemGroup" '.$closedTicketsClass.'>Closed Items By Closing Reasons</a>', $_SESSION['access_role_id'], 5).'</li>
			 <li class="new-ticket-item">'.Render::secureReturn('<a href="index.php?controller=reports&subcontroller=ticketsCount" '.$automaticTransferClass.'>Automatic Transfer</a>', $_SESSION['access_role_id'], 5).'</li>
			 <li class="new-ticket-item">'.Render::secureReturn('<a href="index.php?controller=reports&subcontroller=rpt_need_follow_up_tickets" '.$need_follow_up_tickets_class.'>Need follow up tickets</a>', $_SESSION['access_role_id'], 5).'</li>';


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
