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
// require_once OOZ_SET_INSTALL_PATH.'/lib/common.class.php';
require_once OOZ_SET_FRAMEWORK_PATH . '/lib/ooz_render.class.php';

/**
 * Controller Contstants
 */
if (!isset($_GET['controller'])) {
    // Handle instances where this is the first page after login
    define('OOZ_MAN_BASE_URL', 'index.php?controller=item_management_main&subcontroller=item_management_manage');
} else {
    define('OOZ_MAN_BASE_URL', 'index.php?controller=' . $_GET['controller'] . '&subcontroller=item_management_manage');
}

/**
 * Controller Template Wrapper Functions
 */
function SubController()
{
    Render::setController(@$_GET['subcontroller'], 'item_management_manage', OOZ_SET_INSTALL_PATH);
}
/**
 * Creates secured navigation menu
 */
function showControllerMenu ()
{
	// Item options
    /*$tableRows = Render::tableData('', '', 'center', '', array('tdTopLeft', 'tdLeftNavTopMiddle', 'tdTopRight'), array('', OOZ_TXT_7, ''), 'row');
    $image = Render::image(OOZ_SET_IMAGE_PATH . 'myItems.png', OOZ_SET_SHOW_IMAGES);
	$URL = Render::url(OOZ_MAN_BASE_URL . '&option=my_items','My Group Items', 'URLNav');
    $tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNav', array($image.$URL), 'row'), $_SESSION['access_role_id'], 4);
    $image = Render::image(OOZ_SET_IMAGE_PATH . 'myItems.png', OOZ_SET_SHOW_IMAGES);
    $URL = Render::url(OOZ_MAN_BASE_URL . '&option=my_assignitems','My assign Items', 'URLNav');
    $tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNav', array($image.$URL), 'row'), $_SESSION['access_role_id'], 4);    
    $image = Render::image(OOZ_SET_IMAGE_PATH . 'newItem.png', OOZ_SET_SHOW_IMAGES);
	$URL = Render::url(OOZ_MAN_BASE_URL . '&option=show_item_types&default_item_type='.OOZ_SET_DEFAULT_ITEM_TYPE, OOZ_TXT_46, 'URLNav');
    $tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNavLast', array($image.$URL), 'row'), $_SESSION['access_role_id'], 4);
    // Bottom Cell
    $tableRows .= Render::tableData('3', '', 'left', '', 'tdLeftNavBottom', array('&nbsp;'), 'row');
    $html = Render::table('200', '0', '0', '0', '', $tableRows);*/
	($_GET['option']=='my_items')?$groupItemClass='class="active"':$groupItemClass='';
	($_GET['option']=='my_assignitems')?$myItemClass='class="active"':$myItemClass='';
	($_GET['option']=='show_item_types')?$newTicketClass='class="active"':$newTicketClass='';
    $html='<div class="side-menu corner-all">
        <div class="portal-list">
            <h2>'.OOZ_TXT_7.'</h2>
            <ul>
			<li class="new-ticket-item">'.Render::secureReturn(Render::url('new/index.php/tickets/tickets_assigned/index/group', 'My Group Items', ''), $_SESSION['access_role_id'], 4).'</li>
			<li class="new-ticket-item">'.Render::secureReturn(Render::url('new/index.php/tickets/tickets_assigned', 'My assign Items', ''), $_SESSION['access_role_id'], 4).'</li>
	        </ul>
        </div>
    </div>';
    return $html;
}
/**
 * Page rendered from controller
 */
Render::renderPage('all_controllers', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);

?>
