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

/**
 * Controller Consttants
 */
define('OOZ_SEA_BASE_URL', 'index.php?controller=' . $_GET['controller'] . '&subcontroller=search_management_manage');
/**
 * Controller Template Wrapper Functions
 */
function SubController()
{
    Render::setController(@$_GET['subcontroller'], 'search_management_manage', OOZ_SET_INSTALL_PATH);
}
/**
 * Creates secured navigation menu
 */
function showControllerMenu ()
{
    // Search
    /*$tableRows = Render::tableData('', '', 'center', '', array('tdTopLeft', 'tdLeftNavTopMiddle', 'tdTopRight'), array('', OOZ_TXT_3, ''), 'row');
    $image = Render::image(OOZ_SET_IMAGE_PATH . 'search.png', OOZ_SET_SHOW_IMAGES);
    $URL = Render::url(OOZ_SEA_BASE_URL . '&option=show_quick_search', OOZ_TXT_376, 'URLNav');
    $tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNav', array($image . $URL), 'row'), $_SESSION['access_role_id'], 4);
    $image = Render::image(OOZ_SET_IMAGE_PATH . 'complexSearch.png', OOZ_SET_SHOW_IMAGES);
    $URL = Render::url(OOZ_SEA_BASE_URL . '&option=show_item_search', OOZ_TXT_96, 'URLNav');
    $tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNav', array($image . $URL), 'row'), $_SESSION['access_role_id'], 4);
    $image = Render::image(OOZ_SET_IMAGE_PATH . 'savedSearchSmall.png', OOZ_SET_SHOW_IMAGES);
    $URL = Render::url(OOZ_SEA_BASE_URL . '&option=show_saved_searches', OOZ_TXT_313, 'URLNav');
    $tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', 'tdLeftNavLast', array($image.$URL), 'row'), $_SESSION['access_role_id'], 4);
    // Bottom Cell
    $tableRows .= Render::tableData('3', '', 'left', '', 'tdLeftNavBottom', array('&nbsp;'), 'row');
    $html = Render::table('200', '0', '0', '0', '', $tableRows);*/
   $columnArray = array( 'user_id' ,'groups');
    $condition = "Where user_id = '" . $_SESSION['access_user_id'] . "'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'group_members', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    $ssp_supporter_is_member = in_array("412", explode("}-{", $row['groups']));
    $user_role = $_SESSION['access_role_id'];

    $Group_search_link = "";
if( ($ssp_supporter_is_member == 1  && $user_role == 4) or $user_role == 1){ 
 
    $Group_search_link = '<li class="new-ticket-item">'.Render::secureReturn('<a href="'.OOZ_SEA_BASE_URL . '&option=show_quick_Group_search">Group Search</a>', $_SESSION['access_role_id'], 4).'</li>';
} 
    $html='<div class="side-menu corner-all"> 
                <div class="portal-list">
                    <h2>'.OOZ_TXT_3.'</h2>
                    <ul>
                        <li class="new-ticket-item">'.Render::secureReturn('<a href="'.OOZ_SEA_BASE_URL . '&option=show_quick_search">'.OOZ_TXT_376.'</a>', $_SESSION['access_role_id'], 4).'</li>
                        <li class="new-ticket-item">'.Render::secureReturn('<a href="'.OOZ_SEA_BASE_URL . '&option=show_item_search">'.OOZ_TXT_96.'</a>', $_SESSION['access_role_id'], 4).'</li>';
                $html .=$Group_search_link;
                $html .='<li class="new-ticket-item">'.Render::secureReturn('<a href="'.OOZ_SEA_BASE_URL . '&option=show_saved_searches">'.OOZ_TXT_313.'</a>', $_SESSION['access_role_id'], 4).'</li>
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
