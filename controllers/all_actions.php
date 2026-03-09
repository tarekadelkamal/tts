<?php
/**
 * License Pending: All distribution and use is forbidden until the final license
 * has been applied.
 *
 * Contact info@oneorzero.com for more information
 */

/*******************************************************************************
 * Required Libraries
 ******************************************************************************/
require_once OOZ_SET_FRAMEWORK_PATH."/lib/ooz_render.class.php";

/*******************************************************************************
 * Controller Variables
 * *****************************************************************************/


/*******************************************************************************
 * Controller Template Wrapper Functions
 * *****************************************************************************/

/*******************************************************************************
 * Page rendered from controller
 ******************************************************************************/
Render::renderPage('all_actions',  OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
?>
