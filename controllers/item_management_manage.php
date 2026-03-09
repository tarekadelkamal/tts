<?php

/**
 * License Pending: All distribution and use is forbidden until the final license
 * has been applied.
 * has been applied.
 *
 * Contact info@oneorzero.com for more information.
 */
/**
 * Required Libraries
 */
require_once OOZ_SET_FRAMEWORK_PATH . '/lib/ooz_render.class.php';
require_once OOZ_SET_FRAMEWORK_PATH . '/lib/ooz_shared.class.php';
require_once OOZ_SET_FRAMEWORK_PATH . '/abstract/ooz_' . OOZ_SET_DB_TYPE . '_wrap.class.php';
require_once OOZ_SET_FRAMEWORK_PATH . '/lib/ooz_file.class.php';
require_once OOZ_SET_INSTALL_PATH . '/lib/ooz_actions.class.php';
/**
 * Controller Constants
 */
if (!defined('OOZ_MAN_BASE_URL')) {
    define('OOZ_MAN_BASE_URL', 'index.php?controller=' . $_GET['controller'] . '&subcontroller=item_management_manage');
}

/**
 *
 * This routine will double check that the ID's are for knowledgebase items and if they are update
 * the database to say that they have been returned
 *
 * @param $knowledgeIds
 * @return none
 */
function updateKnoweldgeCount($knowledgeIds) {

    foreach ($knowledgeIds as $values) {
        if (substr($values, -1) == '*') {
            $values = substr($values, 0, -1);
            $validId = false;
            if (DB::sqlLookup(OOZ_SET_TABLE_PREFIX . 'items', 'WHERE item_id =' . $values . ' AND item_type_id = ' . APP_COUNT_ITEM_TYPE, DSN, OOZ_SET_SHOW_SQL)) {
                $validId = true;
            }
        } else {
            $validId = True;
        }
        $event_id = (isset($_GET['event_id'])) ? $_GET['event_id'] : '';
        $selectionCriteria = 'WHERE item_id =' . $values . ' AND event_id = "' . $event_id . '"';
        if ($validId == True) {
            if (DB::sqlLookup(OOZ_SET_TABLE_PREFIX . 'system_log', $selectionCriteria, DSN, OOZ_SET_SHOW_SQL)) {
                $sql = 'UPDATE ' . OOZ_SET_TABLE_PREFIX . 'system_log SET event_counter = event_counter + 1 ' . $selectionCriteria;
            } else {
                unset($columnArray);
                $columnArray['item_id'] = $values;
                $columnArray['create_date'] = time();
                $columnArray['event_counter'] = 1;
                $columnArray['event_id'] = $event_id;
                $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'system_log', $columnArray);
                unset($columnArray);
            }
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        }
    }
}

/**
 * Shows a list of items defined by item id, filtered by specific item where applicable
 *
 * @param integer $itemIDArray Item ID array
 * @param integer $itemID Item ID to show specifically - must exist in array
 * @param string $orderSQL Order by clause
 */
function showItems($itemIDArray, $itemID = '', $orderSQL = '') {
    // Get data from database
    $columnArray = array('item_id', 'create_date', 'item_type_id', 'item_title', 'sla_date', 'custom_field_3', 'group_security', 'custom_field_19', 'custom_field_31', 'custom_field_25', 'custom_field_18', 'custom_field_2');
    // Override item id list if a specific id has been requested
    if ($itemID != '') {
        $condition = "WHERE item_id = '$itemID'";
    } else {
        $condition = "WHERE ";
        $i = 0;
        // handle empty arrays (i.e. no result returned)
        if (!is_array($itemIDArray)) {
            $condition .= "item_id = ''";
        } else {
            if ($_POST['pageset']) {
                $i = (($_POST['pageset'] - 1) * OOZ_SET_ITEMS_PAGE);
            }
            $j = $i + OOZ_SET_ITEMS_PAGE;
            for ($count = $i; $count < $j; $count++) {
                if ($count == $i) {
                    $condition .= "item_id = '$itemIDArray[$count]'";
                } else {
                    $condition .= " OR item_id = '$itemIDArray[$count]'";
                }
            }
        }
    }

    $countrecs = count($itemIDArray);
    $countBoolean = (($countrecs / OOZ_SET_ITEMS_PAGE) > 1);

    if ($orderSQL == '') {
        $orderSQL = @$_POST['currsort'];
    }

    if ($orderSQL != '') {
        $condition .= " ORDER BY $orderSQL";
        $currsort = $orderSQL;
    } else {
        $condition .= " ORDER BY item_id DESC";
        $currsort = "item_id DESC";
    }



    $condition .= " LIMIT ";

    /* if (isset($_POST['pageset']) && $_POST['pageset'] !=1) {
      $condition .= (($_POST['pageset'] - 1) * OOZ_SET_ITEMS_PAGE) . ",";
      }
     */


    $condition .= OOZ_SET_ITEMS_PAGE;

    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);

    /*
      if (isset($_POST['sess'])){
      $origSQL = html_entity_decode($_POST['sess'],ENT_COMPAT,'UTF-8');
      $origSQL = str_replace("\'","'",$origSQL);
      $condition = ' ';

      if (isset($_POST['pageset']) && $_POST['pageset'] !=1) {
      $condition = (($_POST['pageset'] - 1) * OOZ_SET_ITEMS_PAGE) . ",";
      }
      $condition .= OOZ_SET_ITEMS_PAGE;
      if (strpos($origSQL,"LIMIT") > 0) {
      $origSQL = substr($origSQL,0,strpos($origSQL,'LIMIT')) . ' LIMIT ' . $condition;
      }
      if (isset($_POST['pageset'])) {
      $currsort = substr($origSQL,strpos($origSQL,'ORDER BY') + 9,strpos($origSQL,'LIMIT') - strpos($origSQL,'ORDER BY') - 9);
      } else {
      $currsort = substr($origSQL,strpos($origSQL,'ORDER BY') + 9,strlen($origSQL));
      }
      } else { */
    $origSQL = $sql;
    //}

    if (isset($_POST['currsort']) && $_POST['currsort'] != '') {
        if ($_POST['currsort'] == substr($currsort, 0, strpos($currsort, " "))) {
            $newsort = (strpos($currsort, "DESC") == 0) ? $currsort . " DESC " : $_POST['currsort'] . " ";
        } else {
            $newsort = (strpos($currsort, "DESC") == 0 && strpos($_POST['currsort'], "DESC") == 0) ? $_POST['currsort'] . " DESC " : $_POST['currsort'] . " ";
        }
        $origSQL = str_replace("ORDER BY " . $currsort, "ORDER BY " . $newsort, $origSQL);
    }

    $newsort = "";

    $result = DB::query($origSQL, DSN, OOZ_SET_SHOW_SQL);

    // Create Table and populate with data (and formatting)
    // Set required style info
    //to get transfered date

    if ($countrecs > 1) {
        $tableHeadings = array(Render::secureReturn('<strong>' . Render::languageAlias('OOZ_LA_102', 'OOZ_TXT_102') . '</strong>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<strong>' . Render::languageAlias('OOZ_LA_84', 'OOZ_TXT_84') . '</strong>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<strong>' . OOZ_TXT_225 . '</strong>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<strong>' . OOZ_TXT_657 . '</strong>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<strong>Product</strong>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<strong>Category</strong>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<strong>status</strong>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<strong>ADSL Phone</strong>', $_SESSION['access_role_id'], 4),
            Render::secureReturn('<strong>Exchange</strong>', $_SESSION['access_role_id'], 4),
            OOZ_TXT_388);
    } else {
        $tableHeadings = array(Render::languageAlias('OOZ_LA_102', 'OOZ_TXT_102'), Render::languageAlias('OOZ_LA_84', 'OOZ_TXT_84'), OOZ_TXT_225, Render::languageAlias('OOZ_LA_226', 'OOZ_TXT_226'), OOZ_TXT_388);
    }

    $tableRows = Render::tableData('', '', 'left', 'tdcHeading', '', $tableHeadings, 'row');
    $i = 0;
    if (DB::numRows($result) > 0) {
        $itemTypeID = '';
        $fromGroupArr = array(48, 51);
        $toGroupArr = array(20, 40, 3, 4);

        while ($row = DB::fetchArray($result)) {
            // Cover CR# 11128
            if ($row['custom_field_2'] == 'Critical') {
                $VIP = checkVIPItems($row[0], $fromGroupArr, $toGroupArr);
                $cellData[] = $VIP . ' ' . $row[0];
            } else {
                $cellData[] = $row[0];
            }
            if ($row[3] == '') {
                $title = OOZ_TXT_357;
            } else {
                $title = $row[3];
            }
            $logEntry = (OOZ_SET_LOG_ENTRY == 'yes') ? '&log_entry=yes' : '';
            $attachments = (OOZ_SET_ATTACHMENTS == 'yes') ? '&attachments=yes' : '';
//            $cellData[] = '<a href ="' . OOZ_MAN_BASE_URL . '&option=show_item&item_id=' . $row[0] . $logEntry . $attachments.'" class="URL" dir="auto">' . $title . '</a>';
            $cellData[] = '<a href ="new/index.php/tickets/edit_ticket?ticket_id=' . $row[0] . '" class="URL" dir="auto">' . $title . '</a>';
            $cellData[] = date(OOZ_SET_DATE_FORMAT, $row[1]);
            // Get item type name from database
            /*  if ($itemTypeID != $row[2]){  // We don't need to recheck as the last check was for the same item type id
              $columnArray = array ('item_type_name');
              $condition = "WHERE item_type_id = '" . $row[2] . "'";
              $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'item_types', $columnArray, $condition);
              $itemTypeResult = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
              $itemTypeRow = DB::fetchArray($itemTypeResult);
              $itemTypeName = $itemTypeRow['item_type_name']; //We set this so we can use it later if the next check is the same item type
              $cellData[] = $itemTypeName;
              $itemTypeID = $row[2];
              }else{
              $cellData[] = $itemTypeName;
              }
             */
            $sqlTransf = "select max( `log_supportgroup_sequence` ), create_date as transfer_date ,support_group from aims_core_log where item_id =" . $row['item_id'];
            $resultTr = DB::query($sqlTransf, DSN, OOZ_SET_SHOW_SQL);
            $rowTr = DB::fetchArray($resultTr);

            $cellData[] = date(OOZ_SET_DATE_FORMAT, $rowTr['transfer_date']);
            $cellData[] = $row['custom_field_19'];
            $cellData[] = $row['custom_field_18'];
            $cellData[] = $row['custom_field_3'];
            $cellData[] = $row['custom_field_25'];
            $cellData[] = $row['custom_field_31'];

            $group = $row['group_security'];

            //          $itemTypeRow = DB::fetchArray($itemTypeResult);
            //          $cellData[] = $itemTypeRow['item_type_name'];
            // Setup actions and secure
            // $action .= Render::secureReturn('<a href ="index.php?controller='.$_GET['controller'].'&subcontroller=action_management_manage&option=trigger_actions&item_id=' . $row[0] . '" class="URL">' . OOZ_TXT_242 . '</a> - ',$_SESSION['access_role_id'], 2);
            $action = Render::secureReturn('<a href="new/index.php/tickets/attach_file/attach?ticket_id='.$row[0].'" class="URL">' . OOZ_TXT_389 . '</a>', $_SESSION['access_role_id'], 4);
            //$action = Render::secureReturn('<a href="' . OOZ_MAN_BASE_URL . '&option=show_attachments&item_id=' . $row[0] . '" class="URL">' . OOZ_TXT_389 . '</a>', $_SESSION['access_role_id'], 4);
            //$action .= Render::secureReturn(' - <a href="' . OOZ_MAN_BASE_URL . '&option=change_security&item_id=' . $row[0] . '" class="URL">' . OOZ_TXT_28 . '</a>', $_SESSION['access_role_id'], 3);
            //$action .= Render::secureReturn(' - <a href ="' . OOZ_MAN_BASE_URL . '&option=log_entry&item_id=' . $row[0] . '" class="URL">' . OOZ_TXT_246 . '</a>', $_SESSION['access_role_id'], 4);
             $action .= Render::secureReturn(' - <a href ="" class="URL"
              onclick="OpenPopUpWindow(\'new/index.php/logs/core_log/get_all_ticket_logs?ticket_id='.$row[0].'\');return false;"
              >' . OOZ_TXT_246 . '</a>', $_SESSION['access_role_id'], 4);
             
           /* $action .= Render::secureReturn(' - <a href ="" class="URL"
            onclick="OpenPopUpWindow(\'index.php?controller=item_management_main&subcontroller=item_management_manage&option=log_entry&item_id=' . $row[0] . '\');return false;"
            >' . OOZ_TXT_246 . '</a>', $_SESSION['access_role_id'], 4);
	    */
//            $action .= Render::secureReturn(' - <a href ="' . OOZ_MAN_BASE_URL . '&option=delete_item&item_id=' . $row[0] . '" class="URL" onClick="javascript:return confirm(\''.OOZ_TXT_400.'\')">' . OOZ_TXT_315 . '</a>', $_SESSION['access_role_id'], 2);
            $cellData[] = $action;
            // check if the item already broken SLA
            $sqlSla = "SELECT id  , groupId  , status FROM itemSLA where itemId =" . $row['item_id']; //echo$sqlSla; die();
            //echo $sqlSla ;
            //echo $row[sla_date];
            //echo 'id='.$rowSla['id'];
            $resultSla = DB::query($sqlSla, DSN, OOZ_SET_SHOW_SQL);
            $rowSla = DB::fetchArray($resultSla);
            //echo 'id='.$rowSla['id'];
            if (($row[sla_date] < time()and $row[sla_date] != 0)) {
                //echo '<script>alert("First")<//script>';
                if (($rowSla['id'] == '0' || $rowSla['id'] == null)) {
                    //echo '<script>alert("Second")<//script>';
                    $class = Render::setOddEvenClass($i, 'trcRED', 'trcRED');
                    addSLALog($row[0], $row['custom_field_19'], $row['group_security'], $row['custom_field_3']);
                } else if (($rowSla['groupId'] != $row['group_security']) || ($row['custom_field_3'] != $rowSla['status'])) {
                    $class = Render::setOddEvenClass($i, 'trcRED', 'trcRED');
                    addSLALog($row[0], $row['custom_field_19'], $row['group_security'], $row['custom_field_3']);
                } else {
                    if ($row['custom_field_19'] == 'Wi-Fi')
                        $class = Render::setOddEvenClass($i, 'trcY', 'trcY');
                    else if ($row['custom_field_19'] == 'FTTH')
                        $class = Render::setOddEvenClass($i, 'trcO', 'trcO');
                    else
                        $class = Render::setOddEvenClass($i, 'trc1', 'trc2');
                }
            }else {
                //echo '<script>alert("Elsessssss")<//script>';
                if ($row['custom_field_19'] == 'Wi-Fi')
                    $class = Render::setOddEvenClass($i, 'trcY', 'trcY');
                else if ($row['custom_field_19'] == 'FTTH')
                    $class = Render::setOddEvenClass($i, 'trcO', 'trcO');
                else
                    $class = Render::setOddEvenClass($i, 'trc1', 'trc2');
            }
            //for Business Technical support group
            if ($group == '33') {
                $tableRows .= Render::tableData('', '', 'left', '', 'trcB', $cellData, 'row', '');
            } else {
                //echo '<script>alert("Else")</script>';
                $tableRows .= Render::tableData('', '', 'left', $class, '', $cellData, 'row');
            }
            $i++;
            unset($cellData, $action);
        }
    } else {
        $tableRows .= Render::tableData('5', '', 'left', '', 'tdc1', array(OOZ_TXT_115), 'row');
    }
    $html = Render::startForm('index.php?controller=' . $_GET['controller'] . '&subcontroller=item_management_manage&option=my_items', 'POST', 'repform');
    $html .= Render::table('100%', '0', '5', '0', 'sortable', $tableRows);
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
        if ($itemID == '') {
            $tableRows = Render::tableData('', '', 'center', '', '', $cellData, 'row');
            $html .= Render::table('100%', '0', '1', '0', '', $tableRows);
            $html .= Render::hiddenField('pageset', $pageset);
        }
    }
    if ($itemID == '') {
        $html .= Render::hiddenField('currsort', $newsort);
        $html .= Render::hiddenField('sess', htmlentities($origSQL, ENT_COMPAT, 'UTF-8'));
        $html .= Render::hiddenField('search', @$pageset);
        $html .= Render::hiddenField('countrecs', $countrecs);
        $html .= Render::hiddenField('search_type', @$_GET['option']);
    }
    $html .= Render::formButton('button', 'exportToExcel', "Export To Excel", 'formButton', 'onclick=window.open(\'exportExcel.php\')');
    define('OOZ_HEADING', Render::languageAlias('OOZ_LA_44', 'OOZ_TXT_44'));
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

/**
 * Shows the available item types.
 *
 * @param string $defaultItemType Item type to show by default
 */
function showItemTypes($defaultItemType = '') {
    $html = Render::startForm(OOZ_MAN_BASE_URL . '&option=new_item');
    $tableRows = Render::tableData('', '', array('left'), '', 'tdcHeading', array(Render::languageAlias('OOZ_LA_66', 'OOZ_TXT_66')), 'row');

    // Get all item types
    $columnArray = array('item_type_id', 'item_type_name', 'group_security');
    $condition = "WHERE enabled = 'Yes' ORDER BY item_type_name ASC";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'item_types', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    if (DB::numRows($result) > 0) {
        if (OOZ_SET_SECURE_TYPE != 'yes') {
            while ($row = DB::fetchArray($result)) {
                $valueArray[] = $row['item_type_id'];
                $displayArray[] = $row['item_type_name'];
            }
        } else {
            $sql = "SELECT groups FROM " . OOZ_SET_TABLE_PREFIX . "group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "' order by groups";
            $userResult = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            $userRow = DB::fetchArray($userResult);
            if (DB::numRows($userResult) == 0) {
                $noItemTypes = true;
            } else {
                $groupArray = explode('}-{', $userRow['groups']);
                while ($row = DB::fetchArray($result)) {
                    $typeFound = false;
                    foreach ($groupArray as $group) {
                        if (stristr($row['group_security'], '}-{' . $group . '}-{') AND $typeFound == false) {
                            $valueArray[] = $row['item_type_id'];
                            $displayArray[] = $row['item_type_name'];
                            if ($defaultItemType != '' AND $row['item_type_id'] == OOZ_SET_DEFAULT_ITEM_TYPE) {
                                $defaultItemType = $row['item_type_id'];
                            }
                            $typeFound = true;
                        }
                    }
                }
            }
            if ((!isset($valueArray))) {
                $noItemTypes = true;
            }
        }
    } else {
        $noItemTypes = true;
    }

    if (isset($valueArray) && count($valueArray) < 2) {
        showItemAdd($valueArray[0], $_POST);
    } else {
        // Allow moving to the next stage only if item types exist
        if (@$noItemTypes == false) {
            $form = Render::menu('item_type_id', $valueArray, $displayArray, $defaultItemType, 'formField') . ' ';
            $buttonArray[] = Render::formButton('submit', 'submit_button', OOZ_TXT_69, 'formButton');
            $form .= Render::endFormButtons($buttonArray, '2');
            $tableRows .= Render::tableData('', '', '', '', 'tdc1', array($form), 'row');
        } else {
            $tableRows .= Render::tableData('', '', '', '', 'tdc1', array(OOZ_TXT_341), 'row');
        }
        $html .= Render::table('95%', '0', '', '', 'tableIndent', $tableRows);
        define('OOZ_HEADING', Render::languageAlias('OOZ_LA_46', 'OOZ_TXT_46'));
        define('OOZ_BODY', $html);
        Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
    }
}

/**
 * Shows the selected items information for adding.
 *
 * @param string $values Field values passes in via $_SESSION array for retaining form field values if error occurred during entry
 * @param string $itemTypeID Item Types ID
 */
function showItemAdd($itemTypeID, $values, $errorMessages = null) {
    // Show values from database only if they have not been set via a form refresh (we use user_security as it is always set)
    if (!isset($values['user_security'])) {
        // Setup item type information for display and later use when the item is first created
        $columnArray = array('*');
        $condition = "WHERE item_type_id = '" . $itemTypeID . "'";
        $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'item_types', $columnArray, $condition);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        $itemTypeFields = DB::fetchArray($result);
    } else {
        // Use passed in values.  Only occurs when user comes back to incomplete form
        // as original item type is pass in from item type selection page is no more
        foreach ($values as $key => $value) {
            $itemTypeFields[$key] = stripslashes($value);
            if ($key == 'areacode') {
                $areacode = $value;
            }
        }
        $columnArray = array('*');
        $condition = "WHERE item_type_id = '" . $itemTypeID . "'";
        $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'item_types', $columnArray, $condition);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        $rowData = DB::fetchArray($result);
        foreach ($rowData as $key => $value) {

            $itemTypeFields[$key] = stripslashes($value);
        }
    }

    $html = "";
    //show error messages if exist
    if (sizeof($errorMessages) > 0) {
        foreach ($errorMessages as $key_error => $val_error) {
            $errorMessageDiv = "<div>";
            $errorMessageDiv .= "<p style='font-size:16px;color:red;'>$val_error.<p>";
            $errorMessageDiv .= "</div>";
            $html .= $errorMessageDiv . "</td></tr><tr><td>";
        }
    }

    // Start form
    $html .= Render::startForm(OOZ_MAN_BASE_URL . '&option=add_item', 'POST', 'addItem', '"  onSubmit= "return shortDcheck();"  "', 'multipart/form-data" class="large-form');
    // Get item type name
    $columnArray = array('item_type_name');
    $condition = "WHERE item_type_id = '" . $itemTypeID . "'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'item_types', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    $itemTypeName = $row['item_type_name'];
    if ($_SESSION['access_role_id'] <= 2) {//Admin, AIMS Admin, Global AIMS Admin have write access
        $itemRole = 2;
    } else {
        $itemRole = 5; //set default role
        //Get role specific to item
        $sql = "SELECT groups FROM " . OOZ_SET_TABLE_PREFIX . "group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "' order by groups";

        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        if (DB::numRows($result) != 0) {
            $row = DB::fetchArray($result);
            $groupArray = explode('}-{', $row['groups']);
            $itemGroupArray = explode('}-{', $itemTypeFields['group_security']);
            foreach ($itemGroupArray as $a) {
                if (stristr($row['groups'], '}-{' . $a . '}-{')) {
                    $sql = "SELECT role FROM " . OOZ_SET_TABLE_PREFIX . "groups WHERE group_id = '" . $a . "'";
                    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                    $row = DB::fetchArray($result);
                    $itemRole = ($row['role'] < $itemRole) ? $row['role'] : $itemRole;
                }
            }
        }
    }
    if ($itemRole < 4) {//Admins and manager can set
        // If the item type does not specify a default user use the logged in user
        if (!isset($values['user_security'])) {
            if (!isset($itemTypeFields['user_security'])) {
                $itemTypeFields['user_security'] = $_SESSION['access_user_id'];
            }
            $itemTypeFields['creator_security'] = $_SESSION['access_user_id'];
        }
        // Security is setup by default from the item
        $columnArray = array('user_id', 'user_name');
        $condition = "Where user_id = '" . $_SESSION['access_user_id'] . "' ORDER BY user_name ASC";
        $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $columnArray, $condition);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        while ($row = DB::fetchArray($result)) {
            $userIDArray[] = $row['user_id'];
            $userArray[] = $row['user_name'];
        } // while
        //check item_title error message
        if (isset($errorMessages['item_title'])) {
            $itemField[OOZ_TXT_84 . "<strong style='color:red'>*</strong>"] = Render::textBox('item_title', @$itemTypeFields['item_title'], OOZ_SET_FORM_FIELD_WIDTH, 'formField" dir="auto"'); // onChange ="setOptions(document.addItem.drpGroup.options[document.addItem.drpGroup.selectedIndex].value
        } else {
            $itemField[OOZ_TXT_84] = Render::textBox('item_title', @$itemTypeFields['item_title'], OOZ_SET_FORM_FIELD_WIDTH, 'formField" dir="auto"'); // onChange ="setOptions(document.addItem.drpGroup.options[document.addItem.drpGroup.selectedIndex].value
        }
        $itemField[Render::languageAlias('OOZ_LA_551', 'OOZ_TXT_551')] = Render::menu('creator_security', $userIDArray, $userArray, $itemTypeFields['creator_security'], 'formField');
        //for list of group
        $condition = " order by group_name ASC";
        $columnArray = array('group_id', 'group_name');
        $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups', $columnArray, $condition);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        $i = 0;
        $groupMembership = '';
        $tableRows = '';
        //echo $sql;
        $sqlG = "select groups From aims_group_members WHERE user_id = " . $_SESSION['access_user_id'];
        $resultOfG = DB::query($sqlG, DSN, OOZ_SET_SHOW_SQL);
        $rowG = DB::fetchArray($resultOfG);
        $groupArray = explode('}-{', $rowG['groups']);
        $selectedValues = $groupArray[1];
        $current_group = $selectedValues;
        //$selectedValues = "Please Select";
        /* $listValues['0']="";
          $groupMembership['0'] = "Please Select"; */
        while ($row = DB::fetchArray($result)) {

            $listValues[$i] = $row['group_id'];
            $groupMembership[$i] = $row['group_name'];
            $i++;
        }

        $itemField[OOZ_TXT_270] = Render::menu('group_security', $listValues, $groupMembership, $selectedValues, 'formField', 'id = "drpGroup" onChange="javascript:return handleOnChange(\'drpGroup\',this.value)"');
        if ($selectedValues != '')
            $defaultGroup = $selectedValues;
        unset($selectedValues, $selectedValues);
        //for manager list
        $columnArray = array('user_id', 'user_name');
        $condition = "WHERE user_id  = '" . $_SESSION['access_user_id'] . "' ORDER BY user_name ASC";
        $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $columnArray, $condition);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        while ($row = DB::fetchArray($result)) {
            $list[] = "";
            $listDisplay[] = "Please Select";
        }

        $itemField[Render::languageAlias('OOZ_LA_269', 'OOZ_TXT_269')] = Render::menu('user_security', $userIDArray, $userArray, $itemTypeFields['creator_security'], 'formField', 'id = "supporter"');
    } else {
        $columnArray = array('user_name');
        $condition = "WHERE user_id ='" . $_SESSION['access_user_id'] . "'";
        $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $columnArray, $condition);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        $row = DB::fetchArray($result);
        $itemField[Render::languageAlias('OOZ_LA_551', 'OOZ_TXT_551')] = Render::hiddenField('creator_security', $_SESSION['access_user_id']) . $row['user_name'];
        $itemField[OOZ_TXT_84] = Render::textBox('item_title', @$itemTypeFields['item_title'], OOZ_SET_FORM_FIELD_WIDTH, 'formField'); // onChange ="setOptions(document.addItem.drpGroup.options[document.addItem.drpGroup.selectedIndex].value
        if ($itemTypeFields['user_security'] == '') {
            $columnArray = array('user_name');
            $condition = "WHERE user_id ='" . $_SESSION['access_user_id'] . "'";
            $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $columnArray, $condition);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            $row = DB::fetchArray($result);
            $itemField[Render::languageAlias('OOZ_LA_269', 'OOZ_TXT_269')] = Render::hiddenField('user_security', $_SESSION['access_user_id']) . $row['user_name'];
        } else {
            $columnArray = array('user_name');
            $condition = "WHERE user_id ='" . $itemTypeFields['user_security'] . "'";
            $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $columnArray, $condition);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            $row = DB::fetchArray($result);
            $itemField[Render::languageAlias('OOZ_LA_269', 'OOZ_TXT_269')] = Render::hiddenField('user_security', $itemTypeFields['user_security']) . $row['user_name'];
        }
    }
    // Create group membership list
    /*
      $groupArray = explode('}-{', $itemTypeFields['group_security']);
      $i = 0;
      foreach($groupArray as $a) {
      if ($i == 0) {
      $condition = "WHERE group_id='" . $a . "'";
      } else {
      $condition .= " OR group_id='" . $a . "'";
      }
      $i++;
      }
     */


// Setup custom field display
    $columnArray = array('custom_field_id');
    $condition = "WHERE item_type_id = '" . $itemTypeID . "' ORDER BY custom_field_order ASC";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'item_type_custom_fields', $columnArray, $condition);
    $customFieldResult = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $JSValidation = array();
    $dtFormat = (OOZ_SET_DATE_FORMAT == "d-m-Y, h:i A") ? ",DMY" : ",MDY";
    $JSValidation[0] = 'onclick="javascript:return fieldCheck(\'' . OOZ_TXT_468 . '\',';
    $JSValidation[6] = '])"';
    $jsValFields = 0;
    while ($customFields = DB::fetchArray($customFieldResult)) {
        $columnArray = array('*');
        $condition = "WHERE custom_field_id = '" . $customFields['custom_field_id'] . "'";
        $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_fields', $columnArray, $condition);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        $row = DB::fetchArray($result);
        if ($row['enabled'] != 'Yes') {
            continue;
        }
        if (($row['field_type'] == 'workerField' OR $row['field_type'] == 'workerFieldMenu') AND $_SESSION['access_role_id'] > 3) {
            continue;
        }
        if (stristr($row['field_type'], 'worker')) {
            $prepend = 'worker_field_';
        } else {
            $prepend = 'custom_field_';
        }
        // Override default value if previous values have already been selected.  user_security is a POST variable and is only set when the page is submitted
        if (!isset($values['user_security'])) {
            $defaultValue = $row['default_value'];
            $subMenuFilter = $row['default_value'];
            $subMenuDefault = $row['default_value'];
        } else {
            $defaultValue = @$itemTypeFields['custom_field_' . $row['custom_field_id']];
            $subMenuFilter = @$itemTypeFields['custom_field_' . $row['custom_field_id']];
            $subMenuDefault = @$itemTypeFields['custom_field_' . $row['custom_field_id']];
        }

        // Add the Javascript validation back into the system
        if (($row['required'] == 'Yes' || ($row['validation_type'] != NULL && strtoupper($row['validation_type']) != 'NULL'))) {
            if ($row['validation_type'] != NULL && strtoupper($row['validation_type']) != 'NULL') {
                if ($row['validation_type'] == "date") {
                    $JSValidation[1] = (@$JSValidation[1] == '') ? "['" . $row['validation_type'] . $dtFormat . "'" : $JSValidation[1] . ",'" . $row['validation_type'] . $dtFormat . "'";
                } else {
                    if ($row['validation_type'] == "time") {
                        $JSValidation[1] = (@$JSValidation[1] == '') ? "['" . $row['validation_type'] . ",HHMMSS'" : $JSValidation[1] . ",'" . $row['validation_type'] . ",HHMMSS'";
                    } else {
                        if ($row['validation_type'] == "datetime") {
                            $JSValidation[1] = (@$JSValidation[1] == '') ? "['" . $row['validation_type'] . $dtFormat . ",HHMMSS'" : $JSValidation[1] . ",'" . $row['validation_type'] . $dtFormat . ",HHMMSS'";
                        } else {
                            $JSValidation[1] = (@$JSValidation[1] == '') ? "['" . $row['validation_type'] . "'" : $JSValidation[1] . ",'" . $row['validation_type'] . "'";
                        }
                    }
                }
            } else {
                $JSValidation[1] = (@$JSValidation[1] == '') ? "[''" : $JSValidation[1] . ",''";
            }
            $JSValidation[2] = (@$JSValidation[2] == '') ? "],['" . $prepend . $row['custom_field_id'] . "'" : $JSValidation[2] . ",'" . $prepend . $row['custom_field_id'] . "'";
            $jsValFields++;
            if ($row['required'] == 'Yes') {
                $JSValidation[4] = (@$JSValidation[4] == '') ? "],['" . OOZ_TXT_517 . " (" . $row['custom_field_name'] . ")'" : $JSValidation[4] . ",'" . OOZ_TXT_517 . " (" . $row['custom_field_name'] . ")'";
                $JSValidation[5] = (@$JSValidation[5] == '') ? "],[true" : $JSValidation[5] . ",true";
            } else {
                $JSValidation[4] = (@$JSValidation[4] == '') ? "],[''" : $JSValidation[4] . ",''";
                $JSValidation[5] = (@$JSValidation[5] == '') ? "],[false" : $JSValidation[5] . ",false";
            }

            switch ($row['validation_type']) {
                case 'numeric':
                    $JSValidation[3] = (@$JSValidation[3] == '') ? "],['" . OOZ_TXT_516 . " (" . $row['custom_field_name'] . ")'" : $JSValidation[3] . ",'" . OOZ_TXT_516 . " (" . $row['custom_field_name'] . ")'";
                    break;
                case 'string':
                    $JSValidation[3] = (@$JSValidation[3] == '') ? "],['" . OOZ_TXT_518 . " (" . $row['custom_field_name'] . ")'" : $JSValidation[3] . ",'" . OOZ_TXT_518 . " (" . $row['custom_field_name'] . ")'";
                    break;
                case 'alphanumeric':
                    $JSValidation[3] = (@$JSValidation[3] == '') ? "],['" . OOZ_TXT_519 . " (" . $row['custom_field_name'] . ")'" : $JSValidation[3] . ",'" . OOZ_TXT_519 . " (" . $row['custom_field_name'] . ")'";
                    break;
                case 'date':
                    $JSValidation[3] = (@$JSValidation[3] == '') ? "],['" . str_replace('#1', substr($dtFormat, 1), OOZ_TXT_520) . " (" . $row['custom_field_name'] . ")'" : $JSValidation[3] . ",'" . str_replace('#1', substr($dtFormat, 1), OOZ_TXT_520) . " (" . $row['custom_field_name'] . ")'";
                    break;
                case 'time':
                    $JSValidation[3] = (@$JSValidation[3] == '') ? "],['" . OOZ_TXT_521 . " (" . $row['custom_field_name'] . ")'" : $JSValidation[3] . ",'" . OOZ_TXT_521 . " (" . $row['custom_field_name'] . ")'";
                    break;
                case 'dateTime':
                    $JSValidation[3] = (@$JSValidation[3] == '') ? "],['" . str_replace('#1', substr($dtFormat, 1), OOZ_TXT_522) . " (" . $row['custom_field_name'] . ")'" : $JSValidation[3] . ",'" . str_replace('#1', substr($dtFormat, 1), OOZ_TXT_522) . " (" . $row['custom_field_name'] . ")'";
                    break;
                case 'ip':
                    $JSValidation[3] = (@$JSValidation[3] == '') ? "],['" . OOZ_TXT_523 . " (" . $row['custom_field_name'] . ")'" : $JSValidation[3] . ",'" . OOZ_TXT_523 . " (" . $row['custom_field_name'] . ")'";
                    break;
                case 'email':
                    $JSValidation[3] = (@$JSValidation[3] == '') ? "],['" . OOZ_TXT_524 . " (" . $row['custom_field_name'] . ")'" : $JSValidation[3] . ",'" . OOZ_TXT_524 . " (" . $row['custom_field_name'] . ")'";
                    break;
                default:
                    $JSValidation[3] = (@$JSValidation[3] == '') ? "],[''" : $JSValidation[3] . ",''";
            }
        }

        switch ($row['field_type']) {
            case 'textBox':
                if ($row['custom_field_id'] == 31) {
                    $itemField[$row['custom_field_name']] = Render::textBox('custom_field_' . $row['custom_field_id'], $defaultValue, '25', 'formField" readonly id ="custom_field_' . $row['custom_field_id'] . '" "') . "&nbsp;&nbsp;&nbsp;";
                } else if ($row['custom_field_id'] == 38) {
                    //DSLAM error message
                    if (isset($errorMessages['custom_field_38'])) {
                        $itemField[$row['custom_field_name'] . "<strong style='color:red'>*</strong>"] = Render::textBox('custom_field_' . $row['custom_field_id'], $defaultValue, '25', 'formField" readonly id ="custom_field_' . $row['custom_field_id'] . '" "') . "&nbsp;&nbsp;&nbsp;";
                    } else {
                        $itemField[$row['custom_field_name']] = Render::textBox('custom_field_' . $row['custom_field_id'], $defaultValue, '25', 'formField" readonly id ="custom_field_' . $row['custom_field_id'] . '" "') . "&nbsp;&nbsp;&nbsp;";
                    }
                } else if ($row['custom_field_id'] == 40) {
                    //port error message
                    if (isset($errorMessages['custom_field_40'])) {
                        $itemField[$row['custom_field_name'] . "<strong style='color:red'>*</strong>"] = Render::textBox('custom_field_' . $row['custom_field_id'], $defaultValue, '25', 'formField" readonly id ="custom_field_' . $row['custom_field_id'] . '" "') . "&nbsp;&nbsp;&nbsp;";
                    } else {
                        $itemField[$row['custom_field_name']] = Render::textBox('custom_field_' . $row['custom_field_id'], $defaultValue, '25', 'formField" readonly id ="custom_field_' . $row['custom_field_id'] . '" "') . "&nbsp;&nbsp;&nbsp;";
                    }
                } else if ($row['custom_field_id'] == 39) {
                    //Card error message
                    if (isset($errorMessages['custom_field_39'])) {
                        $itemField[$row['custom_field_name'] . "<strong style='color:red'>*</strong>"] = Render::textBox('custom_field_' . $row['custom_field_id'], $defaultValue, '25', 'formField" readonly id ="custom_field_' . $row['custom_field_id'] . '" "') . "&nbsp;&nbsp;&nbsp;";
                    } else {
                        $itemField[$row['custom_field_name']] = Render::textBox('custom_field_' . $row['custom_field_id'], $defaultValue, '25', 'formField" readonly id ="custom_field_' . $row['custom_field_id'] . '" "') . "&nbsp;&nbsp;&nbsp;";
                    }
                } else if ($row['custom_field_id'] == 62) {
                    if ($_POST['custom_field_19'] == 'ADSL' or $_POST['custom_field_19'] == 'VDSL' or ! isset($_POST['custom_field_19'])) {
                        $itemField[$row['custom_field_name']] = Render::textBox('custom_field_' . $row['custom_field_id'], $defaultValue, '25', 'formField" id="custom_field_62" disabled="') . "&nbsp;&nbsp;&nbsp;";
                        echo '<input type="hidden" id="pop_sla" name="pop_sla" value=""/>';
                    }
                } else if ($row['custom_field_id'] == 37) {
                    //Frame error message
                    if (isset($errorMessages['custom_field_37'])) {
                        $itemField[$row['custom_field_name'] . "<strong style='color:red'>*</strong>"] = Render::textBox('custom_field_' . $row['custom_field_id'], $defaultValue, '25', 'formField" readonly id ="custom_field_' . $row['custom_field_id'] . '" "') . "&nbsp;&nbsp;&nbsp;";
                    } else {
                        $itemField[$row['custom_field_name']] = Render::textBox('custom_field_' . $row['custom_field_id'], $defaultValue, '25', 'formField" readonly id ="custom_field_' . $row['custom_field_id'] . '" "') . "&nbsp;&nbsp;&nbsp;";
                    }
                } else if ($row['custom_field_id'] == 23) {
                    $itemField[$row['custom_field_name']] = Render::textBox('custom_field_' . $row['custom_field_id'], $defaultValue, '25', 'formField" readonly id ="custom_field_' . $row['custom_field_id'] . '" "') . "&nbsp;&nbsp;&nbsp;";
                } else if ((($row['custom_field_id'] == 16) or ( $row['custom_field_id'] == 17)) && ($_POST['custom_field_19'] != 'Wi-Fi')) {
                    
                } else if ($row['custom_field_id'] == 9 && $_POST['custom_field_19'] != 'Domain and Hosting') {// remove the domain fields from the other platforms
                    
                } else if ((($row['custom_field_id'] == 49)or ( $row['custom_field_id'] == 51) or ( $row['custom_field_id'] == 15)) && ($_POST['custom_field_19'] != 'FTTH')) {
                    
                } elseif ($row['custom_field_id'] == 43 && isset($_POST['custom_field_19']) && $_POST['custom_field_19'] != 'ADSL' && $_POST['custom_field_19'] != 'VDSL') { //$_POST['custom_field_19']!='ADSL'
                } elseif ($row['custom_field_id'] == 43) {
                    $itemField[$row['custom_field_name']] = Render::textBox('custom_field_' . $row['custom_field_id'], $defaultValue, '25', 'formField" readonly="true" id ="custom_field_' . $row['custom_field_id'] . '" "');
                } else if ($row['custom_field_id'] == 56) {
                    if ($_POST['custom_field_19'] == '' OR $_POST['custom_field_19'] == 'ADSL' OR $_POST['custom_field_19'] == 'VDSL') {
                        $itemField[$row['custom_field_name']] = Render::textBox('custom_field_' . $row['custom_field_id'], $defaultValue, '25', 'formField" readonly="true" id ="custom_field_' . $row['custom_field_id'] . '" "');
                    }
                } else if ($row['custom_field_id'] == 63) {
                    $itemField[$row['custom_field_name']] = Render::textBox('custom_field_' . $row['custom_field_id'], $defaultValue, '25', 'formField" readonly="true" id ="custom_field_' . $row['custom_field_id'] . '" "');
                } else if ($row['custom_field_id'] == 64) {
                    if (in_array(40, $groupArray)) {
                        $itemField[$row['custom_field_name']] = Render::textBox('custom_field_' . $row['custom_field_id'], $defaultValue, '25', 'formField datetimepicker" readonly="true" id ="custom_field_' . $row['custom_field_id'] . '" "');
                    } else {
                        $itemField[$row['custom_field_name']] = Render::textBox('custom_field_' . $row['custom_field_id'], $defaultValue, '25', 'formField datetimepicker" disabled id ="custom_field_' . $row['custom_field_id'] . '" "');
                    }
                } else {
                    $itemField[$row['custom_field_name']] = Render::textBox('custom_field_' . $row['custom_field_id'], $defaultValue, '25', 'formField" id ="custom_field_' . $row['custom_field_id'] . '" "') . "&nbsp;&nbsp;&nbsp;";
                }
                //for account number custome_field_22
                //Account number error message
                if (isset($errorMessages['custom_field_22']) && $row['custom_field_id'] == 22) {
                    $itemField[$row['custom_field_name']] = "<strong style='color:red'>*</strong>" . $itemField[$row['custom_field_name']];
                }
                //phone number error message
                if (isset($errorMessages['custom_field_25']) && $row['custom_field_id'] == 25) {
                    $itemField[$row['custom_field_name']] = "<strong style='color:red'>*</strong>" . $itemField[$row['custom_field_name']];
                }

                if ($_POST['custom_field_19'] != 'Wi-Fi') {
                    if ($_POST['custom_field_19'] == 'FTTH') {
                        if ($row['custom_field_id'] == 22) {
                            $js = 'onclick="getFTTHCustomerData()"';
                            $itemField[$row['custom_field_name']] .= Render::formButton('button', 'search_button', OOZ_TXT_616, 'formButton', $js);
                            $js2 = 'onclick="getofflineFTTHCustomerData()"';
                            $itemField[$row['custom_field_name']] .= Render::formButton('button', 'search_button_offline', OOZ_TXT_664, 'formButton', $js2);
                        }


                        //for Dsl phone custome_feld_25
                        if ($row['custom_field_id'] == 25)
                        /////////////////////////////////////
                        ////// IVR By Hassan, on Jan 1st,2013
                        ////// CR# 2612
                        /////////////////////////////////////
                            if ($row['custom_field_id'] == 25) {
                                $itemField[$row['custom_field_name']] = Render::textBox('areacode', $areacode, '2', 'formField" id="areacode" "') . "&nbsp;-&nbsp;" . Render::textBox('custom_field_' . $row['custom_field_id'], $defaultValue, '10', 'formField" id ="custom_field_' . $row['custom_field_id'] . '" "') . "&nbsp;&nbsp;&nbsp;";
                                //Product phone error message
                                if (isset($errorMessages['custom_field_25'])) {
                                    $itemField[$row['custom_field_name']] = "<strong style='color:red'>*</strong>" . $itemField[$row['custom_field_name']];
                                }
                                $js = 'onclick="getFTTHCustomerData()"';
                                $itemField[$row['custom_field_name']] .= Render::formButton('button', 'search_button', OOZ_TXT_616, 'formButton', $js);
                                $js2 = 'onclick="getofflineFTTHCustomerData()"';
                                $itemField[$row['custom_field_name']] .= Render::formButton('button', 'search_button_offline', OOZ_TXT_664, 'formButton', $js2);

                                //$itemField[$row['custom_field_name']].= Render::formButton('button','search_button',OOZ_TXT_616,'formButton',$js);
                            }
                    } elseif ($_POST['custom_field_19'] == 'Domain and Hosting') {
                        if ($row['custom_field_id'] == 9 || $row['custom_field_id'] == 22) { //
                            $js = 'onclick="searchForDomainCustomer()"';
                            $itemField[$row['custom_field_name']] .= Render::formButton('button', 'search_button', OOZ_TXT_616, 'formButton', $js);
                        }
                    } else {
                        if ($row['custom_field_id'] == 22) {
                            $js = 'onclick="getCustomerData()"';
                            $itemField[$row['custom_field_name']] .= Render::formButton('button', 'search_button', OOZ_TXT_616, 'formButton', $js);
                            $js2 = 'onclick="getofflineCustomerData()"';
                            $itemField[$row['custom_field_name']] .= Render::formButton('button', 'search_button_offline', OOZ_TXT_664, 'formButton', $js2);
                        }


                        //for Dsl phone custome_feld_25
                        /////////////////////////////////////
                        ////// IVR By Hassan, on Jan 1st,2013
                        ////// CR# 2612
                        /////////////////////////////////////
                        if ($row['custom_field_id'] == 25) {
                            if ($_GET['ADSLPhone'] != '') {
                                $ADSLValue = $_GET['ADSLPhone'];
                            } else {
                                $ADSLValue = $defaultValue;
                            }

                            if ($_GET['areaCode'] != '') {
                                $areaCodeValue = $_GET['areaCode'];
                            } else {
                                $areaCodeValue = $areacode;
                            }
                            ///////////////// End of CR# 2612////
                            /////////////////////////////////////
                            $itemField[$row['custom_field_name']] = Render::textBox('areacode', $areaCodeValue, '2', 'formField" id="areacode" "') . "&nbsp;-&nbsp;" . Render::textBox('custom_field_' . $row['custom_field_id'], $ADSLValue, '10', 'formField" id ="custom_field_' . $row['custom_field_id'] . '" "') . "&nbsp;&nbsp;&nbsp;";
                            //Product phone error message
                            if (isset($errorMessages['custom_field_25'])) {
                                $itemField[$row['custom_field_name']] = "<strong style='color:red'>*</strong>" . $itemField[$row['custom_field_name']];
                            }
                            $js = 'onclick="getCustomerData()"';
                            $itemField[$row['custom_field_name']] .= Render::formButton('button', 'search_button', OOZ_TXT_616, 'formButton', $js);
                            $js2 = 'onclick="getofflineCustomerData()"';
                            $itemField[$row['custom_field_name']] .= Render::formButton('button', 'search_button_offline', OOZ_TXT_664, 'formButton', $js2);
                        }
                    }
                } else {
                    if ($row['custom_field_id'] == 28) {
                        $js = 'onclick="getWIFICustomerData()"';
                        $itemField[$row['custom_field_name']] .= Render::formButton('button', 'search_button', OOZ_TXT_616, 'formButton', $js);
                    }
                    if ($row['custom_field_id'] == 45) {
                        $js = 'onclick="getWIFICustomerData()"';
                        $itemField[$row['custom_field_name']] .= Render::formButton('button', 'search_button', OOZ_TXT_616, 'formButton', $js);
                    }
                    //CR#23997
                    if ($row['custom_field_id'] == 25) {
                        $itemField[$row['custom_field_name']] = Render::textBox('areacode', $areacode, '2', 'formField" id="areacode" "') . "&nbsp;-&nbsp;" . Render::textBox('custom_field_' . $row['custom_field_id'], $defaultValue, '10', 'formField" id ="custom_field_' . $row['custom_field_id'] . '" "') . "&nbsp;&nbsp;&nbsp;";
                        //Product phone error message
                        if (isset($errorMessages['custom_field_25'])) {
                            $itemField[$row['custom_field_name']] = "<strong style='color:red'>*</strong>" . $itemField[$row['custom_field_name']];
                        }
                    }
                }
                break;
            case 'password' :
                $itemField[$row['custom_field_name']] = Render::passwordBox('custom_field_' . $row['custom_field_id'], $defaultValue, OOZ_SET_FORM_FIELD_WIDTH, 'formField');
                break;
            case 'hidden' :
                $itemField[$row['custom_field_name']] = Render::hiddenField('custom_field_' . $row['custom_field_id'], $defaultValue);
                break;
            case 'checkbox' :
                if ($_POST['custom_field_19'] == '' OR $_POST['custom_field_19'] == 'ADSL' OR $_POST['custom_field_19'] == 'VDSL') {
                    $itemField[$row['custom_field_name']] = Render::checkBox('custom_field_' . $row['custom_field_id'], '1', '', 'formField" id = "custom_field_55', 'disabled');
                }
                break;
            case 'textArea':
                if ($row['custom_field_id'] == 42) {

                    //Short Description error message
                    if (isset($errorMessages['custom_field_42'])) {
                        $itemField[$row['custom_field_name'] . "<strong style='color:red'>*</strong>"] = Render::textArea('custom_field_' . $row['custom_field_id'], $defaultValue, OOZ_SET_FORM_FIELD_HEIGHT, OOZ_SET_FORM_FIELD_WIDTH, 'formField " id="custom_field_42" dir="auto"');
                    } else {
                        $itemField[$row['custom_field_name']] = Render::textArea('custom_field_' . $row['custom_field_id'], $defaultValue, OOZ_SET_FORM_FIELD_HEIGHT, OOZ_SET_FORM_FIELD_WIDTH, 'formField " id="custom_field_42" dir="auto"');
                    }
                } else {
                    $itemField[$row['custom_field_name']] = Render::textArea('custom_field_' . $row['custom_field_id'], $defaultValue, OOZ_SET_FORM_FIELD_HEIGHT, OOZ_SET_FORM_FIELD_WIDTH, 'formField');
                }
                break;
            case 'menu':

                // Get any menus values

                $columnArray = array('menu_value');
                if ($row['custom_field_id'] == '3' && $defaultGroup == 33) { // don't show this status Hassan 10/4/2012
                    $condition = "WHERE custom_field_id = '" . $row['custom_field_id'] . "'
                    AND menu_value!='Global Problem'
                    AND menu_value!='Pending Schedule'
                    AND menu_value!='Pending Maintenance Visit'
                    AND menu_value!='Dual Visit'
                    AND menu_value!='Pending FCC Not Created'
                    AND menu_value!='Pending FCC Created'
                    AND menu_value!='Pause'
                    AND menu_value!='Pending FCC Duplicated'
                    AND menu_value!='Waiting For customer confirmation'
                    AND menu_value!='Not connected'
                    AND menu_value!='Major fault'
                    AND menu_value!='waiting TE replayed on mails'
                    AND menu_value!='Check Frame'
                    AND menu_value!='Particle cable - El 7ala 20'
                    AND menu_value!='unsuccessful visit' ";
                } elseif ($row['custom_field_id'] == '3' && $defaultGroup == 31) {
                    $condition = "WHERE custom_field_id = '" . $row['custom_field_id'] . "'
                 AND menu_value!='waiting for reseller response'
                 AND menu_value!='Pending Schedule'
                 AND menu_value!='Pending Maintenance Visit'
                 AND menu_value!='Dual Visit'
                 AND menu_value!='Pending FCC Not Created'
                 AND menu_value!='Pending FCC Created'
                 AND menu_value!='Pause'
                 AND menu_value!='Pending FCC Duplicated'
                 AND menu_value!='Waiting For customer confirmation'
                 AND menu_value!='Not connected'
                 AND menu_value!='Major fault'
                 AND menu_value!='waiting TE replayed on mails'
                 AND menu_value!='Check Frame'
                 AND menu_value!='Particle cable - El 7ala 20'
                 AND menu_value!='unsuccessful visit' ";
                } elseif ($row['custom_field_id'] == '3' && $defaultGroup == 40) {
                    $condition = "WHERE custom_field_id = '" . $row['custom_field_id'] . "'
                 AND menu_value!='waiting for reseller response'
                 AND menu_value!='Global Problem'
                 AND menu_value!='Dual Visit'
                 AND menu_value!='Pending FCC Not Created'
                 AND menu_value!='Pending FCC Created'
                 AND menu_value!='Pending FCC Duplicated'
                 AND menu_value!='Waiting For customer confirmation'
                 AND menu_value!='Not connected'
                 AND menu_value!='Major fault'
                 AND menu_value!='waiting TE replayed on mails'
                 AND menu_value!='Check Frame'
                 AND menu_value!='Particle cable - El 7ala 20'
                 AND menu_value!='unsuccessful visit' ";
                } else if ($row['custom_field_id'] == '3' && $defaultGroup == 416) {
                    $condition = "WHERE custom_field_id = '" . $row['custom_field_id'] . "'
                 AND menu_value!='waiting for reseller response'
                 AND menu_value!='Global Problem'
                 AND menu_value!='Pending Schedule'
                 AND menu_value!='Pending Maintenance Visit'
                 AND menu_value!='Pause'
                 AND menu_value!='Pending FCC Duplicated'
                 AND menu_value!='Waiting For customer confirmation'
                 AND menu_value!='unsuccessful visit' ";
                } else if ($row['custom_field_id'] == '3' && $defaultGroup == 20) {
                    $condition = "WHERE custom_field_id = '" . $row['custom_field_id'] . "'
                 AND menu_value!='waiting for reseller response'
                 AND menu_value!='Global Problem'
                 AND menu_value!='Pending Schedule'
                 AND menu_value!='Pending Maintenance Visit'
                 AND menu_value!='Dual Visit'
                 AND menu_value!='Pending FCC Not Created'
                 AND menu_value!='Pending FCC Created'
                 AND menu_value!='Waiting For customer confirmation'
                 AND menu_value!='Not connected'
                 AND menu_value!='Major fault'
                 AND menu_value!='waiting TE replayed on mails'
                 AND menu_value!='Check Frame'
                 AND menu_value!='Particle cable - El 7ala 20'
                 AND menu_value!='unsuccessful visit' ";
                } else if ($row['custom_field_id'] == '3' && $defaultGroup == 426) {
                    $condition = "WHERE custom_field_id = '" . $row['custom_field_id'] . "'
                 AND menu_value!='waiting for reseller response'
                 AND menu_value!='Global Problem'
                 And menu_value!='Pending Schedule'
                 AND menu_value!='Pending Maintenance Visit'
                 AND menu_value!='Dual Visit'
                 AND menu_value!='Pending FCC Not Created'
                 AND menu_value!='Pending FCC Created'
                 AND menu_value!='Pause'
                 AND menu_value!='Not connected'
                 AND menu_value!='Major fault'
                 AND menu_value!='waiting TE replayed on mails'
                 AND menu_value!='Check Frame'
                 AND menu_value!='Particle cable - El 7ala 20'
                 AND menu_value!='Pending FCC Duplicated' ";
                } else {
                    $condition = "WHERE custom_field_id = '" . $row['custom_field_id'] . "'
                 AND menu_value!='waiting for reseller response'
                 AND menu_value!='Global Problem'
                 And menu_value!='Pending Schedule'
                 AND menu_value!='Pending Maintenance Visit'
                 AND menu_value!='Dual Visit'
                 AND menu_value!='Pending FCC Not Created'
                 AND menu_value!='Pending FCC Created'
                 AND menu_value!='Pause'
                 AND menu_value!='Pending FCC Duplicated'
                 AND menu_value!='Waiting For customer confirmation'
                 AND menu_value!='Not connected'
                 AND menu_value!='Major fault'
                 AND menu_value!='waiting TE replayed on mails'
                 AND menu_value!='Check Frame'
                 AND menu_value!='Particle cable - El 7ala 20'
                 AND menu_value!='unsuccessful visit' ";
                }

                $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', $columnArray, $condition);
                $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                // Build menu array
                while ($menuRow = DB::fetchArray($result)) {
                    $menuArray[] = $menuRow['menu_value'];
                } // while
                if ($row['custom_field_id'] == '3') {
                    if ($current_group != '31' && $current_group != '49') {
                        foreach ($menuArray AS $status_key => $status_value) {
                            if ($status_value == 'Recall 30' OR $status_value == 'Recall 2 hours' OR $status_value == 'Recall 4 hours' OR $status_value == 'Recall Tomorrow') {
                                unset($menuArray[$status_key]);
                            }
                            if ($status_value == 'Global Problem') {
                                unset($menuArray[$status_key]);
                            }
                        }
                        $menuArray = array_values($menuArray);
                    }
                    $jscp = 'onChange="javascript:return ClosingReasonsByProblem()"';
                    $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuArray, @$menuArray, $menuValue, 'formField" id = "status"', $jscp);
                } else if ($row['custom_field_id'] == '48') {
                    $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuArray, @$menuArray, $menuValue, 'formField ');
                } else if ($row['custom_field_id'] == '11') {
                    if ($itemFields['group_security'] == 31)
                        $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuArray, @$menuArray, $menuValue, 'formField " id="closedR"');
                }
                elseif ($row['custom_field_id'] == 5 && $defaultGroup == 33) { // make field "IS Business?" by default "YES" if group is [Business Technical Support] Hassan 12/6/2012

                    $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuArray, @$menuArray, 'Yes', 'formField" id = "custom_field_5');
                } else if ($row['custom_field_id'] == '12') {
                    if ($itemFields['group_security'] == 31)
                        $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuArray, @$menuArray, $menuValue, 'formField " id="closedR"');
                }
                else if ($row['custom_field_id'] == '44') {
                    if ($_POST['custom_field_19'] == '' OR $_POST['custom_field_19'] == 'ADSL' OR $_POST['custom_field_19'] == 'VDSL' OR $_POST['custom_field_19'] == 'FTTH' OR $_POST['custom_field_19'] == 'Wi-Fi' OR $_POST['custom_field_19'] == 'EVDO') {
                        $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuArray, @$menuArray, $defaultValue, 'formField');
                    }
                } else if ($row['custom_field_id'] == '52') {
                    $menuArrayval[0] = '';
                    $menuArrayval[1] = '1';
                    $menuArrayval[2] = '0';
                    $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuArrayval, @$menuArray, '', 'formField" id = "custom_field_52', 'disabled');
                } else if ($row['custom_field_id'] == '31') {
                    $sqlpop = mysql_query("SELECT POPName FROM `aims_Pops_Zone` ");
                    while ($rowpop = mysql_fetch_array($sqlpop)) {
                        $menuaArray[] = $rowpop['POPName'];
                    }
                    //print_r($menuaArray);
                    // error message
                    if (isset($errorMessages['custom_field_31'])) {
                        $itemField[$row['custom_field_name'] . "<strong style='color:red'>*</strong>"] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuaArray, @$menuaArray, $defaultValue, 'formField" id = "custom_field_31');
                    } else {
                        $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuaArray, @$menuaArray, $defaultValue, 'formField" id = "custom_field_31');
                    }
                    //$itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuaArray, @$menuaArray, '', 'formField" id = "custom_field_31');
                } else if ($row['custom_field_id'] == '47') {
                    $menuArrayval[0] = '1';
                    $menuArrayval[1] = '0';
                    $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], $menuArrayval, @$menuArray, $defaultValue, 'formField" id = "custom_field_47');
                } else if ($row['custom_field_id'] == '20') {
                    if ($groupArray[1] !== '33') {
                        foreach ($menuArray AS $source_key => $source_value) {
                            if ($source_value == 'CCsupporters' OR $source_value == 'Csupport' OR $source_value == 'Reseller Support' OR $source_value == 'Support' OR $source_value == 'Bus-Vip') {
                                unset($menuArray[$source_key]);
                            }
                        }
                        $menuArray = array_values($menuArray);
                    }
                    $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuArray, @$menuArray, $defaultValue, 'formField');
                } else if ($row['custom_field_id'] == '10') {
                    $sql = "SELECT groups FROM " . OOZ_SET_TABLE_PREFIX . "group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "'";
                    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                    $row_g = DB::fetchArray($result);
                    $groupArray = explode('}-{', $row_g['groups']);
                    if ($groupArray['1'] == 31 OR $groupArray['1'] == 49 OR $groupArray['1'] == 2 OR $groupArray['1'] == 421 OR $groupArray['1'] == 404 OR $groupArray['1'] == 403 OR $groupArray['1'] == 405 OR $groupArray['1'] == 401) {
                        $menuArrayval[0] = '0';
                        $menuArrayval[1] = '1';
                        $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuArray, @$menuArray, $menuValue, 'formField " id="custom_field_10"');
                    } else {
                        $menuArrayval[0] = '0';
                        $menuArrayval[1] = '1';
                        $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuArray, @$menuArray, $menuValue, 'formField " id="custom_field_10"', 'disabled');
                    }
                } else if ($row['custom_field_id'] == '13') {

                    //Short Description error message
                    if (isset($errorMessages['custom_field_13'])) {
                        $itemField[$row['custom_field_name'] . "<strong style='color:red'>*</strong>"] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuArray, @$menuArray, $defaultValue, 'formField');
                    } else {
                        $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuArray, @$menuArray, $defaultValue, 'formField');
                    }
                } else {
                    $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuArray, @$menuArray, $defaultValue, 'formField');
                }unset($menuArray);
                break;
            case 'subMenu':
                // Get any menus values
                $columnArray = array('menu_value');
                $condition = "WHERE custom_field_id = '" . $row['custom_field_id'] . "'";
                $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', $columnArray, $condition);
                $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                // Build menu array
                // Set default value
                $menuArray[] = OOZ_TXT_284;
                while ($menuRow = DB::fetchArray($result)) {
                    $menuArray[] = $menuRow['menu_value'];
                } // while
                // Show parent menu

                if (($row['custom_field_id'] == '19') && ($_POST['custom_field_19'] == 'Wi-Fi')) {
                    $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], $menuArray, $menuArray, $defaultValue, 'formField', 'onChange="document.addItem.submit();"') . '&nbsp;&nbsp;' . Render::menu('userType" id="userType', array('Registered', 'Un-Registered'), array('Registered', 'Un-Registered'), 'Registered', 'formField', 'onChange="showhidesearch()"');
                } else {
                    $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], $menuArray, $menuArray, $defaultValue, 'formField', 'onChange="document.addItem.submit();"');
                }
                unset($menuArray);
                // Get sub menu
                $columnArray = array('sub_menu_values');
                // Parent menu value sets the criteria for building the sub menu
                $condition = "WHERE custom_field_id = '" . $row['custom_field_id'] . "' AND menu_value = '" . $subMenuFilter . "'";
                $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', $columnArray, $condition);
                $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                $subMenuRow = DB::fetchArray($result);
                // Set default menu value if parent menu has not been refreshed
                if ($subMenuRow['sub_menu_values'] != '') {
                    $subMenuArray = explode(',', $subMenuRow['sub_menu_values']);
                } else {
                    $subMenuArray = array(OOZ_TXT_296);
                }
                // Show sub menu
                // Get sub menu details
                $columnArray = array('custom_field_id', 'custom_field_name');
                $condition = "WHERE custom_field_id = '" . $row['sub_menu'] . "'";
                $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_fields', $columnArray, $condition);
                $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                $subMenuRow = DB::fetchArray($result);
                if (isset($errorMessages['custom_field_18']) && $row['custom_field_id'] == '19') {
                    $itemField[$subMenuRow['custom_field_name'] . "<strong style='color:red'>*</strong>"] = Render::menu('custom_field_' . $subMenuRow['custom_field_id'], $subMenuArray, $subMenuArray, $subMenuDefault, 'formField');
                } else {
                    $itemField[$subMenuRow['custom_field_name']] = Render::menu('custom_field_' . $subMenuRow['custom_field_id'], $subMenuArray, $subMenuArray, $subMenuDefault, 'formField');
                }
                //$itemField[$subMenuRow['custom_field_name']] = Render::menu('custom_field_' . $subMenuRow['custom_field_id'], $subMenuArray, $subMenuArray, $subMenuDefault, 'formField');
                unset($subMenuArray);
                break;
            case 'checkBox' :
                $itemField[$row['custom_field_name']] = Render::checkBox('custom_field_' . $row['custom_field_id'], $row['custom_field_id'], '', 'formField');
                break;
            case 'URL' :
                $itemField[$row['custom_field_name']] = Render::textBox('custom_field_' . $row['custom_field_id'], $defaultValue, OOZ_SET_FORM_FIELD_WIDTH, 'formField');
                break;
            case 'dynamicURL' :
                $itemField[$row['custom_field_name']] = Render::textBox('custom_field_' . $row['custom_field_id'], $defaultValue, OOZ_SET_FORM_FIELD_WIDTH, 'formField');
                break;
            case 'workerField' :
                $itemField[$row['custom_field_name']] = Render::textBox('worker_field_' . $row['custom_field_id'], $defaultValue, OOZ_SET_FORM_FIELD_WIDTH, 'formField');
                break;
            case 'workerFieldMenu':
                // Get any menus values
                $columnArray = array('menu_value');
                $condition = "WHERE custom_field_id = '" . $row['custom_field_id'] . "'";
                $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', $columnArray, $condition);
                $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                // Build menu array
                while ($menuRow = DB::fetchArray($result)) {
                    $menuArray[] = $menuRow['menu_value'];
                } // while
                $itemField[$row['custom_field_name']] = Render::menu('worker_field_menu_' . $row['custom_field_id'], @$menuArray, @$menuArray, $defaultValue, 'formField');
                unset($menuArray);
                break;
            default :
                break;
        }
    }
    // function to get customer details
    //$js = 'onclick="getCustomerData()"';
    //$buttonArray[] = Render::formButton('button','search_button',OOZ_TXT_616,'formButton',$js);
    $formButtons = Render::endFormButtons($buttonArray);

    $icount = 1;
    foreach ($itemField as $name => $field) {
        // $a in this case represents the defined variables above
        if ($name == 'Closing reason') {
            if ($statusFlag == 'Closed') {
                $cellData[] = '<div id="closingText" style="display:block"><strong>' . $name . '</strong><div>';
                $cellData[] = '<div id="closedReason" style="display:block">' . $field . '<div>';
            } else {
                $cellData[] = '<div id="closingText" style="display:none"><strong>' . $name . '</strong><div>';
                $cellData[] = '<div id="closedReason" style="display:none">' . $field . '<div>';
            }
        } elseif ($name == 'Sub Closing Reason') {
            if ($statusFlag == 'Closed') {
                $cellData[] = '<div id="sub_closing_reason_text" style="display:block"><strong>' . $name . '</strong><div>';
                $cellData[] = '<div id="sub_closing_reason" style="display:block">' . $field . '<div>';
            } else {
                $cellData[] = '<div id="sub_closing_reason_text" style="display:none"><strong>' . $name . '</strong><div>';
                $cellData[] = '<div id="sub_closing_reason" style="display:none">' . $field . '<div>';
            }
        } else {
            $cellData[] = '<strong>' . $name . '</strong>';
            $cellData[] = $field;
        }
        if ($icount % 2 == 0) {
            $tableRows .= Render::tableData('', array('1%', '49%', '1%', '49%'), array('left', 'left', 'left', 'left'), '', array('tdform', 'tdformIndent', 'tdform', 'tdformIndent'), $cellData, 'row');
            if ($name == 'Ticket Manager') {
                $class = Render::setOddEvenClass('', 'trc1', 'trc2');
                $cellda[] = '<div class="section-title"><div><span>' . Render::languageAlias('OOZ_TXT_646', 'OOZ_TXT_646') . '</span></div></div>';
                $tableRows .= Render::tableData('4', '100%', 'left', '', $class, $cellda, 'row');
            }

            if ($name == 'Priority') {
                unset($cellda);
                $class = Render::setOddEvenClass('', 'trc1', 'trc2');
                $cellda[] = '<strong>' . Render::languageAlias('OOZ_TXT_647', 'OOZ_TXT_647') . '</strong>';
                $tableRows .= Render::tableData('4', '100%', 'left', '10%', $class, $cellda, 'row');
            }
            $cellData = '';
        }
        $icount++;
    }
    $html .= Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
    if (OOZ_ADD_ATTACHMENTS == 'yes') {
        $tableRows = Render::tableData('2', array('100%'), array('left'), '', 'tdcHeadingBottomBorder', array(OOZ_TXT_393), 'row');
        $attachmentField = Render::fileUpload('attachment', OOZ_SET_MAX_ATTACHMENT * 1000000, OOZ_SET_FORM_FIELD_WIDTH, 'formField');
        $tableRows .= Render::tableData('', '', array('left'), '', 'tdc1', array($attachmentField), 'row');
        $html .= Render::table('95%', '0', '5', '0', 'tcBorder', $tableRows);
    }
    $html .= Render::hiddenField('item_type_id', $itemTypeFields['item_type_id']);
    //Javascript field validation
    if (@$JSValidation[2] == "") {
        $jsFieldNameArray = ",['item_title']";
    } else {
        $jsFieldNameArray = $JSValidation[2] . ",'item_title'";
    }

    if (@$JSValidation[1] == "") {
        if ($jsValFields == 0) {
            $jsTestTypeArray = "['']";
        } else {
            $jsTestTypeArray = "[" . str_repeat("'',", $jsValFields) . "''";
        }
    } else {
        $jsTestTypeArray = $JSValidation[1] . ",''";
    }
    if (@$JSValidation[3] == "" || @$JSValidation[3] == ",") {
        if ($jsValFields == 0) {
            $jsErrorMsgArray = ",['']";
        } else {
            $jsErrorMsgArray = "],[" . str_repeat("'',", $jsValFields) . "''";
        }
    } else {
        $jsErrorMsgArray = $JSValidation[3] . ",''";
    }

    if (@$JSValidation[4] == "") {
        $jsRequiredMsgArray = ",['" . OOZ_TXT_476 . "']";
    } else {
        $jsRequiredMsgArray = $JSValidation[4] . ",'" . OOZ_TXT_476 . "'";
    }

    if (@$JSValidation[5] == "") {
        $jsRequiredArray = ",[true";
    } else {
        $jsRequiredArray = $JSValidation[5] . ",true";
    }

    /////////////////////////////////////////
    //// CR// 2058, TTS Integration with IVR
    //// By Hassan on December 9th, 2012/////
    /////////////////////////////////////////
    $html .= Render::hiddenField('callerID', addslashes($_GET['callerID']));
    $html .= Render::hiddenField('VDN', addslashes($_GET['VDN']));
    if ($_GET['ADSLPhone'] != '') {
        $html .= '<script>getCustomerData();</script>';
    }
    ////////////////////////////////////////////
    /////////// End of CR# 2058/////////////////
    ////////////////////////////////////////////

    $javascript = (isset($JSValidation[0])) ? $JSValidation[0] . $jsTestTypeArray . $jsFieldNameArray . $jsErrorMsgArray . $jsRequiredMsgArray . $jsRequiredArray . $JSValidation[6] : '';
    $buttonArray[] = Render::formButton('submit', 'submit_button', OOZ_TXT_57, 'formButton"' . ' id = "add_item_but"', $javascript);
    $formButtons = Render::endFormButtons($buttonArray);
    $tableRows = Render::tableData('2', '', array('left'), 'btn-form-bg', 'tdc1', array($formButtons), 'row');
    $html .= Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
    define('OOZ_HEADING', Render::languageAlias('OOZ_LA_67', 'OOZ_TXT_67') . ' - ' . $itemTypeName);
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

/**
 * Shows the item for modification.
 *
 * @param string $itemID Item ID
 */
// CR# 1868 By Hassan on October 31
function getUserGroups() {
    $sql = "SELECT groups FROM " . OOZ_SET_TABLE_PREFIX . "group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "'";
    //echo $sql;
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    while ($row = DB::fetchArray($result)) {
        $groups = explode('}-{', $row['groups']);
        //print_r($groups);
        foreach ($groups as $a) {
            $arr[] = $a;
        }
    }
    $result = array_unique($arr);
    return $result;
}

function agentMessage($sql) {
    $resultS = mysql_query($sql);
    $rowS = mysql_fetch_array($resultS);
    //echo '<pre>';
    //print_r($rowS);
    //echo '</pre>';
    //$sql="SELECT * FROM " . OOZ_SET_TABLE_PREFIX . "agent_messages WHERE groups REGEXP '(^(".$rowS['group_security'].")[^0-9])|([^0-9](".$rowS['group_security'].")[^0-9])|([^0-9](".$rowS['group_security'].")$)|(^(".$rowS['group_security'].")$)' AND managers REGEXP '(^(".$rowS['user_security'].")[^0-9])|([^0-9](".$rowS['user_security'].")[^0-9])|([^0-9](".$rowS['user_security'].")$)|(^(".$rowS['user_security'].")$)' AND platforms REGEXP '(^(".$rowS['custom_field_19'].")[^A-Za-z])|([^A-Za-z](".$rowS['custom_field_19'].")[^A-Za-z])|([^A-Za-z](".$rowS['custom_field_19'].")$)|(^(".$rowS['custom_field_19'].")$)' AND problems REGEXP '(^(".$rowS['custom_field_18'].")[^A-Za-z])|([^A-Za-z](".$rowS['custom_field_18'].")[^A-Za-z])|([^A-Za-z](".$rowS['custom_field_18'].")$)|(^(".$rowS['custom_field_18'].")$)' AND popNames REGEXP '(^(".$rowS['custom_field_31'].")[^A-Za-z])|([^A-Za-z](".$rowS['custom_field_31'].")[^A-Za-z])|([^A-Za-z](".$rowS['custom_field_31'].")$)|(^(".$rowS['custom_field_31'].")$)'";
    //$sql="SELECT * FROM " . OOZ_SET_TABLE_PREFIX . "agent_messages CASE WHEN groups IS NOT NULL or groups != '' THEN  REGEXP '(^(".$rowS['group_security'].")[^0-9])|([^0-9](".$rowS['group_security'].")[^0-9])|([^0-9](".$rowS['group_security'].")$)|(^(".$rowS['group_security'].")$)'  END  AND CASE WHEN managers IS NOT NULL or managers != '' THEN  REGEXP '(^(".$rowS['user_security'].")[^0-9])|([^0-9](".$rowS['user_security'].")[^0-9])|([^0-9](".$rowS['user_security'].")$)|(^(".$rowS['user_security'].")$)'  END  AND CASE WHEN platforms IS NOT NULL or platforms != '' THEN  REGEXP '(^(".$rowS['custom_field_19'].")[^0-9])|([^0-9](".$rowS['custom_field_19'].")[^0-9])|([^0-9](".$rowS['custom_field_19'].")$)|(^(".$rowS['custom_field_19'].")$)'  END  AND CASE WHEN problems IS NOT NULL or problems != '' THEN  REGEXP '(^(".$rowS['custom_field_18'].")[^0-9])|([^0-9](".$rowS['custom_field_18'].")[^0-9])|([^0-9](".$rowS['custom_field_18'].")$)|(^(".$rowS['custom_field_18'].")$)'  END  AND CASE WHEN popNames IS NOT NULL or popNames != '' THEN  REGEXP '(^(".$rowS['custom_field_31'].")[^0-9])|([^0-9](".$rowS['custom_field_31'].")[^0-9])|([^0-9](".$rowS['custom_field_31'].")$)|(^(".$rowS['custom_field_31'].")$)'  END ";


    $sql = "SELECT messageStatus,message,CASE WHEN groups IS  NULL or groups= '' THEN '1' ELSE groups REGEXP '(^(" . $rowS['group_security'] . ")[^0-9])|([^0-9](" . $rowS['group_security'] . ")[^0-9])|([^0-9](" . $rowS['group_security'] . ")$)|(^(" . $rowS['group_security'] . ")$)'  END   AS groupsX, CASE WHEN customerNumbers IS  NULL or customerNumbers= '' THEN '1' ELSE customerNumbers REGEXP '(^(" . $rowS['custom_field_22'] . ")[^0-9])|([^0-9](" . $rowS['custom_field_22'] . ")[^0-9])|([^0-9](" . $rowS['custom_field_22'] . ")$)|(^(" . $rowS['custom_field_22'] . ")$)'  END   AS customerNumbers,  CASE WHEN managers IS NULL or managers= '' THEN '1' ELSE managers REGEXP '(^(" . $rowS['user_security'] . ")[^0-9])|([^0-9](" . $rowS['user_security'] . ")[^0-9])|([^0-9](" . $rowS['user_security'] . ")$)|(^(" . $rowS['user_security'] . ")$)'  END   AS managersX , CASE WHEN platforms IS NULL or platforms= '' THEN '1' ELSE platforms REGEXP '(^(" . $rowS['custom_field_19'] . ")[^A-Za-z])|([^A-Za-z](" . $rowS['custom_field_19'] . ")[^A-Za-z])|([^A-Za-z](" . $rowS['custom_field_19'] . ")$)|(^(" . $rowS['custom_field_19'] . ")$)' END   AS platforms , CASE WHEN problems IS NULL or problems= '' THEN '1' ELSE problems REGEXP '(^(" . $rowS['custom_field_18'] . ")[^A-Za-z])|([^A-Za-z](" . $rowS['custom_field_18'] . ")[^A-Za-z])|([^A-Za-z](" . $rowS['custom_field_18'] . ")$)|(^(" . $rowS['custom_field_18'] . ")$)' END AS problems, CASE WHEN popNames IS NULL or popNames= '' THEN '1' ELSE popNames REGEXP '(^(" . $rowS['custom_field_31'] . ")[^A-Za-z])|([^A-Za-z](" . $rowS['custom_field_31'] . ")[^A-Za-z])|([^A-Za-z](" . $rowS['custom_field_31'] . ")$)|(^(" . $rowS['custom_field_31'] . ")$)'  END   AS popNames,managers,groups  FROM aims_agent_messages";

    //select CASE WHEN description IS NULL or description = '' THEN 'null or empty'  ELSE 'not null' END   AS 'description'
    //SELECT * , messageStatus, message, CASE WHEN groups IS NULL OR groups =  ''THEN  '0' ELSE groups REGEXP  '(^(2)[^0-9])|([^0-9](2)[^0-9])|([^0-9](2)$)|(^(2)$)' END AS groups FROM  `aims_agent_messages`
    $count = 0;
    //echo $sql;
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    if (mysql_num_rows($result)) {
        while ($row = DB::fetchArray($result)) {
            $managersArray = explode(',', $row['managers']);
            //print_r($managersArray);
            //echo $_SESSION['access_user_id'].'<br>';
            //print_r(getUserGroups());
            //echo count($managersArray).'<br>';
            //echo count(getUserGroups()).'<br>';
            if (in_array($_SESSION['access_user_id'], $managersArray) || $row['managers'] == '') {
                if (in_array($row['groups'], getUserGroups()) || $row['groups'] == '') {
                    //echo ' <br>'.$row['message'];
                    if ($row['messageStatus'] == 'yes' && ($row['groupsX'] + $row['customerNumbers'] + $row['managersX'] + $row['platforms'] + $row['problems'] + $row['popNames']) == 6) {
                        //echo 'Count='.$count;
                        if ($count == 0)
                            $div = '<div class="noti"><div class="title">Agent Hints</div><ul class="tcNavigationBorder">';
                        $div .= '<li>' . $row['message'] . '</li>';
                        $count++;
                    }
                }
            }
        }
    }
    else {
        $div = '';
    }
    $div .= '</ul></div>';
    /* while($row = DB::fetchArray($result))
      {
      $groups=explode(',',$rowS['groups']);

      } */
    return $div;
}

// End of CR# 1868 By Hassan on October 31

function showItem($itemID, $values = '', $addLogEntry = 'no', $attachments = 'no', $errorMessages = null) {
    /////////////////////////////////////////
    //// CR// 2058, TTS Integration with IVR
    //// By Hassan on December 9th, 2012/////
    /////////////////////////////////////////
    //unset($columnArray);
    if ($_GET['callerID'] != '') {
        $columnArray['id'] = NULL;
        $columnArray['item_id'] = $itemID;
        $columnArray['create_date'] = time();
        $columnArray['item_identifier'] = 1; //1 Reserved for item status update
        $columnArray['security_id'] = $_SESSION['access_user_id'];
        $columnArray['role_id'] = '0';
        $columnArray['log_item_sequence'] = $log_item_sequence++;
        $columnArray['log_text'] = "Ticket was opened by IVR, Caller ID: " . addslashes($_GET['callerID']);
        $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
        DB::query($sql, DSN, OOZ_SET_SHOW_SQL);

        // Update entry in item table
        $condition = "WHERE item_id = '" . $itemID . "'";
        $itemColumnArray['lastLogId'] = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'id', $condition);
        $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $itemColumnArray, $condition);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);

        unset($columnArray);
        unset($_GET['callerID']);
    }
    if ($_GET['VDN'] != '') {
        $columnArray['id'] = NULL;
        $columnArray['item_id'] = $itemID;
        $columnArray['create_date'] = time();
        $columnArray['item_identifier'] = 1; //1 Reserved for item status update
        $columnArray['security_id'] = $_SESSION['access_user_id'];
        $columnArray['role_id'] = '0';
        $columnArray['log_item_sequence'] = $log_item_sequence++;
        $columnArray['log_text'] = "Ticket was opened by IVR, VDN: " . addslashes($_GET['VDN']);
        $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
        DB::query($sql, DSN, OOZ_SET_SHOW_SQL);

        // Update entry in item table
        $condition = "WHERE item_id = '" . $itemID . "'";
        $itemColumnArray['lastLogId'] = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'id', $condition);
        $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $itemColumnArray, $condition);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);

        unset($columnArray);
        unset($_GET['VDN']);
    }
    ////////////////////////////////////////////
    /////////// End of CR# 2058/////////////////
    ////////////////////////////////////////////
    $i = 1;
    /* if ($_SESSION['access_role_id'] <=2){//Admin, AIMS Admin, Global AIMS Admin have access
      $i++;
      }else{
      // Check to see if we have access to it
      $sql = "SELECT item_id FROM " . OOZ_SET_TABLE_PREFIX . "items WHERE (user_security = '" . $_SESSION['access_user_id'] . "' OR creator_security  = '" . $_SESSION['access_user_id'] . "') and item_id='".$itemID."'";
      $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
      if(DB::numRows($result) > 0){
      $i++;
      //No need to go any further
      }else{
      // Get all items by group assignment
      $sql = "SELECT groups FROM " . OOZ_SET_TABLE_PREFIX . "group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "'";
      $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
      $row = DB::fetchArray($result);
      $groupArray = explode('}-{', $row['groups']);

      $sql = "SELECT group_security  FROM " . OOZ_SET_TABLE_PREFIX . "items WHERE item_id='".$itemID."'";
      $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
      $row = DB::fetchArray($result);

      foreach ($groupArray as $a){
      if($row['group_security']==$a){
      $i++;
      }
      }
      }
      } */
    if ($i > 0) { //The user is allowed to access the task
        $logEntry = (OOZ_SET_LOG_ENTRY == 'yes') ? '&log_entry=yes' : '';
        $attachments = (OOZ_SET_ATTACHMENTS == 'yes') ? '&attachments=yes' : '';

        // Load item values or use posted field values
        if (!isset($values['item_id'])) {
            // Setup item  information for display
            $columnArray = array('*');
            $condition = "WHERE item_id = '" . $itemID . "'";
            $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            $itemFields = DB::fetchArray($result);  // Build item table
            $statusFlag = $itemFields['custom_field_3'];
        } else {
            // Use passed in values.  Only occurs when user comes back to incomplete form
            // as original item type is pass in from item type selection page is no more
            foreach ($values as $key => $value) {
                $itemFields[$key] = stripslashes(stripslashes($value));
            }
        }

        $html = "";
        //show error messages if exist
        if (sizeof($errorMessages) > 0) {
            $errorMessageDiv = "<div><p style='font-size:16px;color:red;'>";
            foreach ($errorMessages as $key => $value) {
                $errorMessageDiv .= $value . "<br>";
            }
            $errorMessageDiv .= "<p></div>";
            $html .= $errorMessageDiv;
        }

        $agentMessage = agentMessage($sql); // CR# 1868
        if ($statusFlag == 'Closed') {
            $html .= "";
        } else {
            $html .= Render::startForm(OOZ_MAN_BASE_URL . '&option=update_item&item_id=' . $itemID . $logEntry . $attachments, 'POST', 'updateItem', '"  onSubmit= "return logcheck(' . $itemFields['group_security'] . ')&&validateIU();"  "');
        }
        $createdTime = date("F d , Y , H:i:s", $itemFields['create_date']);
        $lastUpdatedTime = date("F d , Y , H:i:s", $itemFields['core_log_updated']);

        // Get item type name
        $columnArray = array('item_type_name');
        $condition = "WHERE item_type_id = '" . stripslashes($itemFields['item_type_id']) . "'";
        $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'item_types', $columnArray, $condition);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        $row = DB::fetchArray($result);
        $itemTypeName = $row['item_type_name'];

        if ($_SESSION['access_role_id'] < 4) { //Managers, admins and oneorzero admins and global admins
            // Build table array
            // Security is setup by default from the item
            $columnArray = array('user_id', 'user_name');
            $condition = "Where user_id = '" . $itemFields['creator_security'] . "' ORDER BY user_name ASC";
            $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $columnArray, $condition);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            while ($row = DB::fetchArray($result)) {
                $userIDArray[] = $row['user_id'];
                $userArray[] = $row['user_name'];
            } // while
            $itemField[Render::languageAlias('OOZ_LA_551', 'OOZ_TXT_551')] = Render::menu('creator_security', $userIDArray, $userArray, stripslashes($itemFields['creator_security']), 'formField');
            $columnArray = array('group_id', 'group_name');
            $condition = "WHERE group_id = '" . stripslashes($itemFields['group_security']) . "' order by group_name ASC";
            $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups', $columnArray, $condition);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            $i = 0;
            $groupMembership = '';
            while ($row = DB::fetchArray($result)) {
                $selectedGroup = $row['group_id'];
                $selectedGrName = $row['group_name'];
                //$listDisplayValues['0'] = $row['group_name'];
            }
            if ($selectedGroup == '' || $selectedGroup == null) {
                $selectedGroup = 2;
                $selectedGrName = "MCU Call Center";
            }
            $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups', $columnArray, '');
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            while ($row = DB::fetchArray($result)) {
                if ($statusFlag == 'Closed') {
                    $listValues[$i] = $selectedGroup;
                    $listDisplayValues[$i] = $selectedGrName;
                    break;
                } else {
                    $listValues[$i] = $row['group_id'];
                    $listDisplayValues[$i] = $row['group_name'];
                    $i++;
                }
            }
            $itemField[OOZ_TXT_270] = Render::menu('group_security', $listValues, $listDisplayValues, @$selectedGroup, 'formField', 'id = "drpGroup" onChange="javascript:return handleOnChange(\'drpGroup\',this.value);return logcheck(' . $selectedGroup . ',this.value)"');
            unset($columnArray, $listValues, $listDisplayValues);
            //for manager list
            $columnArray = array('*');
            //to get current user
            $sql = "select user_security , user_name , group_security from " . OOZ_SET_TABLE_PREFIX . "items
                        INNER JOIN " . OOZ_SET_TABLE_PREFIX . "users  ON user_security = user_id WHERE item_id ='" . $itemID . "'";
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            $row = DB::fetchArray($result);
            $currentUser = $row['user_security'];
            $username = $row['user_name'];
            $userGr = $row['group_security'];
            if ($currentUser == '' || $currentUser == null || $currentUser == '0') {
                $currentUser = '3';
                $username = "support_pool";
                $userGr = '2';
            }
            unset($condition, $sql);
            $sql = "SELECT g.user_id,user_name from " . OOZ_SET_TABLE_PREFIX . "group_members g
                        INNER JOIN " . OOZ_SET_TABLE_PREFIX . "users u ON g.user_id = u.user_id WHERE g.groups like '%{" . $userGr . "}%' ORDER BY user_name ASC";
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            $i = '0';
            while ($rowUser = DB::fetchArray($result)) {
                if ($statusFlag == 'Closed') {
                    $listValues[$i] = $currentUser;
                    $listDisplayValues[$i] = $username;
                    break;
                } else {
                    $listValues[$i] = $rowUser['user_id'];
                    $listDisplayValues[$i] = $rowUser['user_name'];
                    $i++;
                }
            }


            $itemField[Render::languageAlias('OOZ_LA_269', 'OOZ_TXT_269')] = Render::menu('user_security', $listValues, $listDisplayValues, $currentUser, 'formField', 'id = "supporter"');


            /* $columnArray = array ('user_id', 'user_name');
              $condition = "WHERE role <= ".OOZ_SET_OWNER_MENU." ORDER BY user_name ASC";
              $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $columnArray,$condition);
              $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
              while ($row = DB::fetchArray($result)) {
              $filterdUserIDArray[] = $row['user_id'];
              $filteredUserArray[] = $row['user_name'];
              } // while
              $itemField[Render::languageAlias('OOZ_LA_269', 'OOZ_TXT_269')] = Render::menu('user_security' , $filterdUserIDArray, $filteredUserArray, stripslashes($itemFields['user_security']), 'formField',); */
        } else {
            $columnArray = array('user_name');
            $condition = "WHERE user_id = '" . stripslashes($itemFields['creator_security']) . "'";
            $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $columnArray, $condition);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            $row = DB::fetchArray($result);
            $itemField[OOZ_TXT_551] = Render::hiddenField('creator_security', stripslashes($itemFields['creator_security'])) . $row['user_name'];
            $columnArray = array('user_name');
            $condition = "WHERE user_id = '" . stripslashes($itemFields['user_security']) . "'";
            $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $columnArray, $condition);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            $row = DB::fetchArray($result);
            $itemField[OOZ_TXT_269] = Render::hiddenField('user_security', stripslashes($itemFields['user_security'])) . $row['user_name'];
        }

        // Create group membership list
        unset($listValues, $listDisplayValues);
        $groupArray = explode('}-{', stripslashes($itemFields['group_security']));
        $i = 0;
        foreach ($groupArray as $a) {
            if ($i == 0) {
                $condition = "WHERE group_id='" . $a . "'";
            } else {
                $condition .= "OR group_id='" . $a . "'";
            }
            $i++;
        }

        $itemRole = 5; //set default role
        //Get role specific to item
        $sql = "SELECT groups FROM " . OOZ_SET_TABLE_PREFIX . "group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "'";
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        if (DB::numRows($result) != 0) {

            $row = DB::fetchArray($result);
            $groupArray = explode('}-{', $row['groups']);
            $itemGroupArray = explode('}-{', stripslashes($itemFields['group_security']));
            if (is_array($itemGroupArray)) {
                foreach ($itemGroupArray as $a) {
                    if ($row['groups'] == $a) {
                        $sql = "SELECT role FROM " . OOZ_SET_TABLE_PREFIX . "groups WHERE group_id = '" . $a . "'";
                        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                        $row = DB::fetchArray($result);
                        $itemRole = ($row['role'] < $itemRole) ? $row['role'] : $itemRole;
                    }
                }
            }
        }
        //Override at a user level if we have to
        if ($_SESSION['access_role_id'] <= 2) {//Admin, AIMS Admin, Global AIMS Admin and owners have write access
            $itemRole = $_SESSION['access_role_id']; //they are the administrator so give them administrator rights
        }
        //Set at a manager level if the user is the owner but not an administrator
        if ($_SESSION['access_user_id'] == stripslashes($itemFields['user_security']) AND $itemRole > 3) {
            $itemRole = 3; //they are owner so give them manager rights
        }

        /* if ($itemRole >= 4){//Users and viewers can read only
          $itemField[Render::languageAlias('OOZ_LA_84', 'OOZ_TXT_84')] = Render::hiddenField('item_title',stripslashes($itemFields['item_title'])).stripslashes($itemFields['item_title']).$secureURL;
          }else{
         */
        $status_title = ($statusFlag == "Closed") ? disabled : "";
        $itemField[Render::languageAlias('OOZ_LA_84', 'OOZ_TXT_84')] = Render::textBox('item_title', stripslashes($itemFields['item_title']), '30', 'formField" dir="auto" ' . $status_title . ' "');
        //}
        // Setup custom field display
        $columnArray = array('custom_field_id');
        $condition = "WHERE item_type_id = '" . $itemFields['item_type_id'] . "' ORDER BY custom_field_order ASC";
        $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'item_type_custom_fields', $columnArray, $condition);
        $customFieldResult = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        $JSValidation = array();
        $dtFormat = (OOZ_SET_DATE_FORMAT == "d-m-Y, h:i A") ? ",DMY" : ",MDY";
        $JSValidation[0] = 'onclick="javascript:return fieldCheck(\'' . OOZ_TXT_468 . '\',';
        $JSValidation[6] = '])"';
        $jsValFields = 0;
        while ($customFields = DB::fetchArray($customFieldResult)) {
            $columnArray = array('*');
            $condition = "WHERE custom_field_id = '" . $customFields['custom_field_id'] . "'";
            $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_fields', $columnArray, $condition);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            $row = DB::fetchArray($result);
            if ($row['enabled'] != 'Yes') {
                continue;
            }
            if (($row['field_type'] == 'workerField' OR $row['field_type'] == 'workerFieldMenu') AND $_SESSION['access_role_id'] > 3) {
                continue;
            }
            if (stristr($row['field_type'], 'worker')) {
                $prepend = 'worker_field_';
            } else {
                $prepend = 'custom_field_';
            }
            // Override database value if values have already been selected
            if (!isset($values['item_id'])) {
                $value = @$itemFields['custom_field_' . $row['custom_field_id']];
                $menuValue = @$itemFields['custom_field_' . $row['custom_field_id']];
            } else {
                $value = @stripslashes(stripslashes($values['custom_field_' . $row['custom_field_id']]));
                $menuValue = @$values['custom_field_' . $row['custom_field_id']];
            }

            // Add the Javascript validation back into the system
            if (($row['required'] == 'Yes' || $row['validation_type'] != NULL)) {

                if ($row['validation_type'] != NULL) {
                    if ($row['validation_type'] == "date") {
                        $JSValidation[1] = (@$JSValidation[1] == '') ? "['" . $row['validation_type'] . $dtFormat . "'" : $JSValidation[1] . ",'" . $row['validation_type'] . $dtFormat . "'";
                    } else {
                        if ($row['validation_type'] == "time") {
                            $JSValidation[1] = (@$JSValidation[1] == '') ? "['" . $row['validation_type'] . ",HHMMSS'" : $JSValidation[1] . ",'" . $row['validation_type'] . ",HHMMSS'";
                        } else {
                            if ($row['validation_type'] == "datetime") {
                                $JSValidation[1] = (@$JSValidation[1] == '') ? "['" . $row['validation_type'] . $dtFormat . ",HHMMSS'" : $JSValidation[1] . ",'" . $row['validation_type'] . ",HHMMSS'";
                            } else {
                                $JSValidation[1] = (@$JSValidation[1] == '') ? "['" . $row['validation_type'] . "'" : $JSValidation[1] . ",'" . $row['validation_type'] . "'";
                            }
                        }
                    }
                } else {
                    $JSValidation[1] = (@$JSValidation[1] == '') ? "[''" : $JSValidation[1] . ",''";
                }

                $JSValidation[2] = (@$JSValidation[2] == '') ? "],['" . $prepend . $row['custom_field_id'] . "'" : $JSValidation[2] . ",'" . $prepend . $row['custom_field_id'] . "'";
                $jsValFields++;

                if ($row['required'] == 'Yes') {
                    $JSValidation[4] = (@$JSValidation[4] == '') ? "],['" . OOZ_TXT_517 . " (" . $row['custom_field_name'] . ")'" : $JSValidation[4] . ",'" . OOZ_TXT_517 . " (" . $row['custom_field_name'] . ")'";
                    $JSValidation[5] = (@$JSValidation[5] == '') ? "],[true" : $JSValidation[5] . ",true";
                } else {
                    $JSValidation[4] = (@$JSValidation[4] == '') ? "],[''," : $JSValidation[4] . ",''";
                    $JSValidation[5] = (@$JSValidation[5] == '') ? "],[false" : $JSValidation[5] . ",false";
                }

                switch ($row['validation_type']) {
                    case 'numeric':
                        $JSValidation[3] = (@$JSValidation[3] == '') ? "],['" . OOZ_TXT_516 . " (" . $row['custom_field_name'] . ")'" : $JSValidation[3] . ",'" . OOZ_TXT_516 . " (" . $row['custom_field_name'] . ")'";
                        break;
                    case 'string':
                        $JSValidation[3] = (@$JSValidation[3] == '') ? "],['" . OOZ_TXT_518 . " (" . $row['custom_field_name'] . ")'" : $JSValidation[3] . ",'" . OOZ_TXT_518 . " (" . $row['custom_field_name'] . ")'";
                        break;
                    case 'alphanumeric':
                        $JSValidation[3] = (@$JSValidation[3] == '') ? "],['" . OOZ_TXT_519 . " (" . $row['custom_field_name'] . ")'" : $JSValidation[3] . ",'" . OOZ_TXT_519 . " (" . $row['custom_field_name'] . ")'";
                        break;
                    case 'date':
                        $JSValidation[3] = (@$JSValidation[3] == '') ? "],['" . str_replace('#1', substr($dtFormat, 1), OOZ_TXT_520) . " (" . $row['custom_field_name'] . ")'" : $JSValidation[3] . ",'" . str_replace('#1', substr($dtFormat, 1), OOZ_TXT_520) . " (" . $row['custom_field_name'] . ")'";
                        break;
                    case 'time':
                        $JSValidation[3] = (@$JSValidation[3] == '') ? "],['" . OOZ_TXT_521 . " (" . $row['custom_field_name'] . ")'" : $JSValidation[3] . ",'" . OOZ_TXT_521 . " (" . $row['custom_field_name'] . ")'";
                        break;
                    case 'dateTime':
                        $JSValidation[3] = (@$JSValidation[3] == '') ? "],['" . str_replace('#1', substr($dtFormat, 1), OOZ_TXT_522) . " (" . $row['custom_field_name'] . ")'" : $JSValidation[3] . ",'" . str_replace('#1', substr($dtFormat, 1), OOZ_TXT_522) . " (" . $row['custom_field_name'] . ")'";
                        break;
                    case 'ip':
                        $JSValidation[3] = (@$JSValidation[3] == '') ? "],['" . OOZ_TXT_523 . " (" . $row['custom_field_name'] . ")'" : $JSValidation[3] . ",'" . OOZ_TXT_523 . " (" . $row['custom_field_name'] . ")'";
                        break;
                    case 'email':
                        $JSValidation[3] = (@$JSValidation[3] == '') ? "],['" . OOZ_TXT_524 . " (" . $row['custom_field_name'] . ")'" : $JSValidation[3] . ",'" . OOZ_TXT_524 . " (" . $row['custom_field_name'] . ")'";
                        break;
                    default:
                        $JSValidation[3] = (@$JSValidation[3] == '') ? "],[''" : $JSValidation[3] . ",''";
                }
            }

            if ($itemRole >= 4) {//Users and viewers can read only so we override the field type
                if ($row['field_type'] != 'textArea') {
                    $hiddenValue = $value;
                    $fieldType = 'text';
                } else {
                    $hiddenValue = $value;
                    $value = str_replace("\n", "<br />", $value);
                    $value = '<br />' . $value . '<br /><br />';
                    $fieldType = 'text';
                }
            } else if ($statusFlag == 'Closed') {
                if ($row['field_type'] != 'textArea') {
                    $hiddenValue = $value;
                    $fieldType = 'text';
                } else {
                    $hiddenValue = $value;
                    $value = str_replace("\n", "<br />", $value);
                    $value = '<br />' . $value . '<br /><br />';
                    $fieldType = 'text';
                }
            } else {
                $fieldType = $row['field_type'];
            }
            $sql = "SELECT groups FROM " . OOZ_SET_TABLE_PREFIX . "group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "'";
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            $row_g = DB::fetchArray($result);
            $groupArray = explode('}-{', $row_g['groups']);
            if ($row['custom_field_id'] == '2' && (in_array("34", $groupArray) OR in_array("48", $groupArray) OR in_array("51", $groupArray))) {
                $fieldType = 'menu';
            }
            switch ($fieldType) {
                case 'text':
                    if ($itemFields['custom_field_19'] != 'Wi-Fi' and ( $row['custom_field_id'] == 17 or $row['custom_field_id'] == 16 )) {
                        
                    } else if ($itemFields['custom_field_19'] != 'FTTH' and ( $row['custom_field_id'] == 15 or $row['custom_field_id'] == 51 or $row['custom_field_id'] == 49 )) {
                        
                    } elseif ($itemFields['custom_field_19'] != 'Domain and Hosting' and $row['custom_field_id'] == 9) {
                        
                    } else {
                        // Show Yes or No on SDM and DSAT
                        if ($row['custom_field_id'] == '47' || $row['custom_field_id'] == '52') {
                            if ($value == '1') {
                                $value = 'Yes';
                            } else if ($value == '0') {
                                $value = 'No';
                            }
                        }
                        $itemField[$row['custom_field_name']] = $value . Render::hiddenField('custom_field_' . $row['custom_field_id'], $hiddenValue);
                    }
                    break;
                case 'textBox':
                    if ($itemFields['custom_field_19'] == 'Domain and Hosting' and $row['custom_field_id'] == 25) {
                        $itemField[$row['custom_field_name']] = Render::textBox('custom_field_' . $row['custom_field_id'], stripslashes($value), '10', 'formField" id ="custom_field_' . $row['custom_field_id'] . '"readonly "') . "&nbsp;&nbsp;&nbsp;";
                    } elseif ($itemFields['custom_field_19'] != 'Domain and Hosting' and $row['custom_field_id'] == 25) {
                        $itemField[$row['custom_field_name']] = Render::textBox('areacode', $itemFields['areacode'], '2', 'formField" id="areacode" readonly "') . "&nbsp;-&nbsp;" . Render::textBox('custom_field_' . $row['custom_field_id'], stripslashes($value), '10', 'formField" id ="custom_field_' . $row['custom_field_id'] . '"readonly "') . "&nbsp;&nbsp;&nbsp;";

                        break;
                    }
                    if ($row['custom_field_id'] == '56') {
                        if ($itemFields['custom_field_19'] == '' OR $itemFields['custom_field_19'] == 'ADSL' OR $itemFields['custom_field_19'] == 'VDSL') {
                            $itemField[$row['custom_field_name']] = Render::textBox('custom_field_' . $row['custom_field_id'], stripslashes($value), '25', 'formField" readonly="true" id ="custom_field_' . $row['custom_field_id'] . '" "');
                        }
                        break;
                    }
                    if ($row['custom_field_id'] == 62) {
                        if ($itemFields['custom_field_19'] == 'ADSL' OR $itemFields['custom_field_19'] == 'VDSL') {
                            if ($value == '0') {
                                $value = '';
                            }
                            $itemField[$row['custom_field_name']] = Render::textBox('custom_field_' . $row['custom_field_id'], stripslashes($value), '25', 'formField" id="custom_field_62" disabled="') . "&nbsp;&nbsp;&nbsp;";
                            if ($itemFields['group_security'] == '20') {

                                echo '<input type="hidden" id="pop_sla" name="pop_sla" value="' . $itemFields['custom_field_62'] . '"/>';
                            } else {
                                $pop_sla_sql = mysql_query("SELECT sla FROM `aims_Pops_Zone` WHERE POPName = '" . $itemFields['custom_field_31'] . "'");
                                $pop_sla = mysql_fetch_row($pop_sla_sql);
                                echo '<input type="hidden" id="pop_sla" name="pop_sla" value="' . $pop_sla[0], '"/>';
                            }
                        }
                        break;
                    }
                    if ($row['custom_field_id'] == '54') {

                        $itemField[$row['custom_field_name']] = Render::textBox('custom_field_' . $row['custom_field_id'], stripslashes($value), '30', 'formField') . "&nbsp;&nbsp;&nbsp;";
                        break;
                    }
                    $SMSStatus = SMSStatus();
                    //echo '$SMSStatus='.$SMSStatus.'<br/>';
                    if ($row['custom_field_id'] == '28' && $SMSStatus === true) {
                        if ($value != '') {
                            //$js = 'onclick="javascript:return checkuser('.$itemID.')"';//popUpWindow()
                            $js = 'onclick="javascript:return smsForm(' . $itemFields['custom_field_28'] . ',' . $itemID . ')"'; //popUpWindow()
                            $btn = Render::formButton('button', 'Send SMS', OOZ_TXT_617, 'formButton', $js);
                        }


                        $itemField[$row['custom_field_name']] = Render::textBox('custom_field_' . $row['custom_field_id'], stripslashes($value), '30', 'formField" readonly "') . "&nbsp;&nbsp;&nbsp;" . $btn;
                        break;
                    }
                    if ($row['custom_field_id'] == '35') {
                        if ($value != '') {
                            $defaultValue = $value;
                        } else {
                            $defaultValue = date("Y-m-d : h:m:s", time());
                        }
                        if ($itemFields['group_security'] == '31' OR $itemFields['group_security'] == '49') {
                            $itemField[$row['custom_field_name']] = Render::checkBox('need_follow_up', $defaultValue, $value, 'formField" id="need_follow_up" "') . "&nbsp;&nbsp;&nbsp;";
                            if ($value != '') {
                                //CR#25908
                                $itemField[$row['custom_field_name']] .= Render::textBox('custom_field_35', $defaultValue, '', 'formField datetimepicker" id="custom_field_35" "');
                            } else {
                                //CR#25908
                                $itemField[$row['custom_field_name']] .= Render::textBox('custom_field_35', $defaultValue, '', 'formField datetimepicker" style="display:none" id="custom_field_35" "');
                            }
                        }
                        break;
                    }
                    if ($row['custom_field_id'] == '63') {
                        $itemField[$row['custom_field_name']] = Render::textBox('custom_field_' . $row['custom_field_id'], stripslashes($value), OOZ_SET_FORM_FIELD_WIDTH, 'formField" readonly id ="custom_field_' . $row['custom_field_id'] . '" "');
                        break;
                    }
                    if ($row['custom_field_id'] == '64') {
                        if (!empty($value) && $value != 0) {
                            $value = date('Y/m/d H:i', $value);
                        } else {
                            $value = "";
                        }

                        if (in_array(40, $groupArray)) {
                            $itemField[$row['custom_field_name']] = Render::textBox('custom_field_' . $row['custom_field_id'], stripslashes($value), OOZ_SET_FORM_FIELD_WIDTH, 'formField datetimepicker" readonly="true" id ="custom_field_' . $row['custom_field_id'] . '" "');
                        } else {
                            $itemField[$row['custom_field_name']] = Render::textBox('custom_field_' . $row['custom_field_id'], stripslashes($value), OOZ_SET_FORM_FIELD_WIDTH, 'formField datetimepicker" disabled id ="custom_field_' . $row['custom_field_id'] . '" "');
                        }

                        break;
                    }
                    if ($itemFields['custom_field_19'] != 'Wi-Fi' and ( $row['custom_field_id'] == 17 or $row['custom_field_id'] == 16 )) {
                        
                    } else if ($itemFields['custom_field_19'] != 'FTTH' and ( $row['custom_field_id'] == 15 or $row['custom_field_id'] == 51 or $row['custom_field_id'] == 49 )) {
                        
                    } else {
                        $itemField[$row['custom_field_name']] = Render::textBox('custom_field_' . $row['custom_field_id'], stripslashes($value), OOZ_SET_FORM_FIELD_WIDTH, 'formField" readonly "');
                    }
                    break;
                case 'password' :
                    $itemField[$row['custom_field_name']] = Render::passwordBox('custom_field_' . $row['custom_field_id'], $value, OOZ_SET_FORM_FIELD_WIDTH, 'formField');
                    break;
                case 'hidden' :
                    $itemField[$row['custom_field_name']] = Render::hiddenField('custom_field_' . $row['custom_field_id'], $value);
                    break;
                case 'textArea' :
                    if ($row['custom_field_id'] == '42') {
                        $itemField[$row['custom_field_name']] = Render::textArea('custom_field_' . $row['custom_field_id'], stripslashes($value), OOZ_SET_FORM_FIELD_HEIGHT, OOZ_SET_FORM_FIELD_WIDTH, 'formField" readonly  dir="auto"');
                    } else {
                        $itemField[$row['custom_field_name']] = Render::textArea('custom_field_' . $row['custom_field_id'], stripslashes($value), OOZ_SET_FORM_FIELD_HEIGHT, OOZ_SET_FORM_FIELD_WIDTH, 'formField');
                    }
                    break;
                case 'menu':
                    $columnArray = array('menu_value');
                    $sql = "SELECT groups FROM " . OOZ_SET_TABLE_PREFIX . "group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "'";
                    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                    $row_g = DB::fetchArray($result);
                    $groupArray = explode('}-{', $row_g['groups']);
                    if ($row['custom_field_id'] == '3' && $selectedGrName == 'Business Technical Support') { // don't show this status Hassan 10/4/2012
                        $condition = "WHERE custom_field_id = '" . $row['custom_field_id'] . "'
                     AND menu_value!='Pending Schedule'
                     AND menu_value!='Pending Maintenance Visit'
                     AND menu_value!='Dual Visit'
                     AND menu_value!='Pending FCC Not Created'
                     AND menu_value!='Pending FCC Created'
                     AND menu_value!='Pause'
                     AND menu_value!='Pending FCC Duplicated'
                     AND menu_value!='Waiting For customer confirmation'
                     AND menu_value!='Not connected'
                     AND menu_value!='Major fault'
                     AND menu_value!='waiting TE replayed on mails'
                     AND menu_value!='Check Frame'
                     AND menu_value!='Particle cable - El 7ala 20'
                     AND menu_value!='unsuccessful visit' ";
                    } elseif ($row['custom_field_id'] == '3' && $selectedGrName == 'Maintenance Visits') {
                        $condition = "WHERE custom_field_id = '" . $row['custom_field_id'] . "'
                      AND menu_value!='waiting for reseller response'
                      AND menu_value!='Dual Visit'
                      AND menu_value!='Pending FCC Not Created'
                      AND menu_value!='Pending FCC Created'
                      AND menu_value!='Pending FCC Duplicated'
                      AND menu_value!='Waiting For customer confirmation'
                      AND menu_value!='Not connected'
                      AND menu_value!='Major fault'
                      AND menu_value!='waiting TE replayed on mails'
                      AND menu_value!='Check Frame'
                      AND menu_value!='Particle cable - El 7ala 20'
                      AND menu_value!='unsuccessful visit' ";
                    } elseif ($row['custom_field_id'] == '3' && $selectedGrName == 'Pending Fixing TE - IU') {
                        $condition = "WHERE custom_field_id = '" . $row['custom_field_id'] . "'
                     AND menu_value!='waiting for reseller response'
                     AND menu_value!='Pending Schedule'
                     AND menu_value!='Pending Maintenance Visit'
                     AND menu_value!='Pause'
                     AND menu_value!='Pending FCC Duplicated'
                     AND menu_value!='Waiting For customer confirmation'
                     AND menu_value!='unsuccessful visit' ";
                    } elseif ($row['custom_field_id'] == '3' && $selectedGrName == 'IU Maintenance') {
                        $condition = "WHERE custom_field_id = '" . $row['custom_field_id'] . "'
                     AND menu_value!='waiting for reseller response'
                     AND menu_value!='Pending Schedule'
                     AND menu_value!='Pending Maintenance Visit'
                     AND menu_value!='Dual Visit'
                     AND menu_value!='Pending FCC Not Created'
                     AND menu_value!='Pending FCC Created'
                     AND menu_value!='Waiting For customer confirmation'
                     AND menu_value!='Not connected'
                     AND menu_value!='Major fault'
                     AND menu_value!='waiting TE replayed on mails'
                     AND menu_value!='Check Frame'
                     AND menu_value!='Particle cable - El 7ala 20'
                     AND menu_value!='unsuccessful visit' ";
                    } elseif ($row['custom_field_id'] == '3' && $selectedGrName == 'Pro-Active Project') {
                        $condition = "WHERE custom_field_id = '" . $row['custom_field_id'] . "'
                        AND menu_value!='waiting for reseller response'
                        AND menu_value!='Pending Schedule'
                        AND menu_value!='Pending Maintenance Visit'
                        AND menu_value!='Dual Visit'
                        AND menu_value!='Pending FCC Not Created'
                        AND menu_value!='Pending FCC Created'
                        AND menu_value!='Pause'
                        AND menu_value!='Not connected'
                        AND menu_value!='Major fault'
                        AND menu_value!='waiting TE replayed on mails'
                        AND menu_value!='Check Frame'
                        AND menu_value!='Particle cable - El 7ala 20'
                        AND menu_value!='Pending FCC Duplicated' ";
                    } else {
                        $condition = "WHERE custom_field_id = '" . $row['custom_field_id'] . "'
                        AND menu_value!='waiting for reseller response'
                        AND menu_value!='Pending Schedule'
                        AND menu_value!='Pending Maintenance Visit'
                        AND menu_value!='Dual Visit'
                        AND menu_value!='Pending FCC Not Created'
                        AND menu_value!='Pending FCC Created'
                        AND menu_value!='Pause'
                        AND menu_value!='Pending FCC Duplicated'
                        AND menu_value!='Waiting For customer confirmation'
                        AND menu_value!='Not connected'
                        AND menu_value!='Major fault'
                        AND menu_value!='waiting TE replayed on mails'
                        AND menu_value!='Check Frame'
                        AND menu_value!='Particle cable - El 7ala 20'
                        AND menu_value!='unsuccessful visit' ";
                    }
                    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', $columnArray, $condition);
                    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                    // Build menu array
                    while ($menuRow = DB::fetchArray($result)) {
                        $menuArray[] = $menuRow['menu_value'];
                    } // while
                    if ($row['custom_field_id'] == '3') {
                        if ($itemFields['group_security'] !== '31' && $itemFields['group_security'] !== '49') {
                            foreach ($menuArray AS $status_key => $status_value) {
                                if ($status_value == 'Recall 30' OR $status_value == 'Recall 2 hours' OR $status_value == 'Recall 4 hours' OR $status_value == 'Recall Tomorrow') {
                                    if ($menuValue !== $status_value) {
                                        unset($menuArray[$status_key]);
                                    }
                                }
                                if ($status_value == 'Global Problem') {
                                    if ($menuValue !== $status_value) {
                                        unset($menuArray[$status_key]);
                                    }
                                }
                            }
                            $menuArray = array_values($menuArray);
                        }
                        $jscp = 'onChange="javascript:return ClosingReasonsByProblem()"';
                        $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuArray, @$menuArray, $menuValue, 'formField" id = "custom_field_3', $jscp);
                    } elseif ($row['custom_field_id'] == '13') { // CR# 13126
                        $jsCPE = 'onChange="javascript:return clearCPEVersion()"';
                        $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuArray, @$menuArray, $menuValue, 'formField" id = "custom_field_13"', $jsCPE);
                    } else if ($row['custom_field_id'] == '48') {
                        $columnArray = array('closingReason');
                        if (in_array(SSPGroupID, $groupArray)) {
                            $sql = DB::sqlSelect('aims_closing_reason ', $columnArray, " where platform ='" . $itemFields['custom_field_19'] . "' and problem ='" . $itemFields['custom_field_18'] . "' AND status='" . $itemFields['custom_field_3'] . "'"); //SSP
                        } else {
                            $sql = DB::sqlSelect('aims_closing_reason ', $columnArray, " where platform ='" . $itemFields['custom_field_19'] . "' and problem ='" . $itemFields['custom_field_18'] . "'");
                        }
                        //echo $sql;
                        //die();
                        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                        $menuArray = array();
                        while ($menuRow = DB::fetchArray($result)) {
                            $menuArray[] = $menuRow['closingReason'];
                        }

                        $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuArray, @$menuArray, $menuValue, 'formField " id="closedR"');
                    } else if ($row['custom_field_id'] == '11') {
                        if ($itemFields['group_security'] == 31 OR $itemFields['group_security'] == '49')
                            $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuArray, @$menuArray, $menuValue, 'formField " id="closedR"');
                    }
                    else if ($row['custom_field_id'] == '12') {
                        if ($itemFields['group_security'] == 31 OR $itemFields['group_security'] == '49')
                            $menuArraySMS[0] = '0';
                        $menuArraySMS[1] = '1';
                        $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuArraySMS, @$menuArray, $menuValue, 'formField " id="closedR"');
                    }
                    /* else if ($row['custom_field_id']=='14')
                      {
                      if($itemFields['group_security']=='31')
                      //($menuValue == '0') ? $menuValue = 'No' : (($menuValue == '1') ? $menuValue = 'Yes': $menuValue = 'No answer');
                      $menuArrayCalled[0] = '0';
                      $menuArrayCalled[1] = '1';
                      $menuArrayCalled[2] = '2';
                      $itemField[$row['custom_field_name']] =Render::menu('custom_field_' . $row['custom_field_id'],@$menuArrayCalled , @$menuArray, $menuValue,  'formField " id="closedR"');
                      } */
                    else if ($row['custom_field_id'] == '52') {
                        $menuArrayval[0] = '';
                        $menuArrayval[1] = '1';
                        $menuArrayval[2] = '0';
                        $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuArrayval, @$menuArray, $menuValue, 'formField" id = "custom_field_52', 'disabled');
                    } else if ($row['custom_field_id'] == '47') {
                        $menuArrayval[0] = '1';
                        $menuArrayval[1] = '0';
                        $disabled = '';
                        if ($itemFields['group_security'] != '34' && $itemFields['group_security'] != '33') {
                            $disabled = 'disabled';
                        }
                        $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuArrayval, @$menuArray, $menuValue, 'formField" id = "custom_field_47', $disabled);
                        //menu($name, $values, $displayValues, $selectedValue, $class, $other = '')
                    } else if ($row['custom_field_id'] == '20') {
                        if ($itemFields['group_security'] !== '33') {
                            foreach ($menuArray AS $source_key => $source_value) {
                                if ($source_value == 'CCsupporters' OR $source_value == 'Csupport' OR $source_value == 'Reseller Support' OR $source_value == 'Support' OR $source_value == 'Bus-Vip') {
                                    if ($menuValue !== $source_value) {
                                        unset($menuArray[$source_key]);
                                    }
                                }
                            }
                            $menuArray = array_values($menuArray);
                        }
                        if ($menuValue == 'CCsupporters' OR $menuValue == 'Csupport' OR $menuValue == 'Reseller Support' OR $menuValue == 'Support' OR $menuValue == 'Bus-Vip') {
                            $menuArray = array($menuValue);
                        }
                        $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuArray, @$menuArray, $menuValue, 'formField');
                    } else if ($row['custom_field_id'] == '10') {
                        $sql = "SELECT groups FROM " . OOZ_SET_TABLE_PREFIX . "group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "'";
                        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                        $row_g = DB::fetchArray($result);
                        $groupArray = explode('}-{', $row_g['groups']);
                        if ($groupArray['1'] == 31 OR $groupArray['1'] == 49 OR $groupArray['1'] == 2 OR $groupArray['1'] == 421 OR $groupArray['1'] == 404 OR $groupArray['1'] == 403 OR $groupArray['1'] == 405 OR $groupArray['1'] == 401) {
                            $menuArrayval[0] = '0';
                            $menuArrayval[1] = '1';
                            $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuArray, @$menuArray, $menuValue, 'formField " id="custom_field_10"');
                        } else {
                            $menuArrayval[0] = '0';
                            $menuArrayval[1] = '1';
                            $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuArray, @$menuArray, $menuValue, 'formField " id="custom_field_10"', 'disabled');
                        }
                    } else if ($row['custom_field_id'] == '14') {
                        if ($itemFields['group_security'] == '31' OR $itemFields['group_security'] == '49')
                            $menuArraycalled[0] = '0';
                        $menuArraycalled[1] = '1';
                        $menuArraycalled[2] = '2';
                        //($menuValue == '0') ? $menuValue = 'No' : (($menuValue == '1') ? $menuValue = 'Yes': $menuValue = 'No answer');
                        $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuArraycalled, @$menuArray, $menuValue, 'formField " id="closedR"');
                    }
                    else if ($row['custom_field_id'] == '2' && (in_array("34", $groupArray) OR in_array("48", $groupArray) OR in_array("51", $groupArray))) {
                        $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuArray, @$menuArray, $menuValue, 'formField " id="custom_field_10"');
                    } else {
                        $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], @$menuArray, @$menuArray, $menuValue, 'formField');
                    }


                    unset($menuArray);
                    break;
                case 'subMenu':
                    // Get any menus values


                    $columnArray = array('menu_value');
                    $condition = "WHERE custom_field_id = '" . $row['custom_field_id'] . "'";
                    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', $columnArray, $condition);
                    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                    // Build menu array
                    // Set default value
                    $menuArray[] = OOZ_TXT_284;
                    while ($menuRow = DB::fetchArray($result)) {
                        $menuArray[] = $menuRow['menu_value'];
                    } // while
                    // Show parent menu
                    if ($row['custom_field_id'] == '19') {
                        $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], array($menuValue), array($menuValue), $menuValue, 'formField', ' id=problem ');
                    } else {
                        $itemField[$row['custom_field_name']] = Render::menu('custom_field_' . $row['custom_field_id'], $menuArray, $menuArray, $menuValue, 'formField', 'onChange="document.updateItem.submit();"');
                    }
                    unset($menuArray);
                    // Get sub menu
                    $columnArray = array('sub_menu_values');
                    // Parent menu value sets the criteria for building the sub menu
                    $condition = "WHERE custom_field_id = '" . $row['custom_field_id'] . "' AND menu_value = '" . $menuValue . "'";
                    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', $columnArray, $condition);
                    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                    $subMenuRow = DB::fetchArray($result);
                    // Set default menu value if parent menu has not been refreshed
                    if ($subMenuRow['sub_menu_values'] != '') {
                        $subMenuArray = explode(',', $subMenuRow['sub_menu_values']);
                        if ($row['custom_field_id'] == '19') {
                            unset($subMenuArray[0]);
                            $subMenuArray = array_values($subMenuArray);
                        }
                    } else {
                        $subMenuArray = array(OOZ_TXT_296);
                    }
                    // Show sub menu
                    // Get sub menu details
                    $columnArray = array('custom_field_id', 'custom_field_name');
                    $condition = "WHERE custom_field_id = '" . $row['sub_menu'] . "'";
                    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_fields', $columnArray, $condition);
                    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                    $subMenuRow = DB::fetchArray($result);
                    if (!isset($values['item_id'])) {
                        $subMenuValue = $itemFields['custom_field_' . $row['sub_menu']];
                    } else {
                        $subMenuValue = $values['custom_field_' . $row['sub_menu']];
                    }
                    $itemField[$subMenuRow['custom_field_name']] = Render::menu('custom_field_' . $subMenuRow['custom_field_id'], $subMenuArray, $subMenuArray, $subMenuValue, 'formField');
                    unset($subMenuArray);
                    break;
                case 'checkBox' :
                    $itemField[$row['custom_field_name']] = Render::checkBox('custom_field_' . $row['custom_field_id'], $value, $row['custom_field_id'], 'formField');
                    break;
                case 'URL' :
                    if ($value != '') {
                        $url = ' ' . Render::url($value, OOZ_TXT_480, 'URL', OOZ_SET_IMAGE_PATH . 'hyperlink.png', '', '_blank');
                    }
                    $itemField[$row['custom_field_name']] = Render::textBox('custom_field_' . $row['custom_field_id'], $value, OOZ_SET_FORM_FIELD_WIDTH, 'formField') . @$url;
                    break;
                case 'dynamicURL' :
                    if ($value != '') {
                        $url = ' ' . Render::url(str_replace('{-INSERT-}', $value, $row['data']), OOZ_TXT_480, 'URL', OOZ_SET_IMAGE_PATH . 'hyperlink.png', '', '_blank');
                    }
                    $itemField[$row['custom_field_name']] = Render::textBox('custom_field_' . $row['custom_field_id'], $value, OOZ_SET_FORM_FIELD_WIDTH, 'formField') . @$url;
                    break;
                case 'workerField':
                    $itemField[$row['custom_field_name']] = Render::textBox('worker_field_' . $row['custom_field_id'], $value, OOZ_SET_FORM_FIELD_WIDTH, 'formField');
                    break;
                case 'workerFieldMenu':
                    // Get any menus values
                    $columnArray = array('menu_value');
                    $condition = "WHERE custom_field_id = '" . $row['custom_field_id'] . "'";
                    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', $columnArray, $condition);
                    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                    // Build menu array
                    while ($menuRow = DB::fetchArray($result)) {
                        $menuArray[] = $menuRow['menu_value'];
                    } // while
                    $itemField[$row['custom_field_name']] = Render::menu('worker_field_menu_' . $row['custom_field_id'], @$menuArray, @$menuArray, $menuValue, 'formField');
                    unset($menuArray);
                    break;
                default :
                    break;
            }
        }

        $tableRows = '';
        $icount = 1;
        $class = Render::setOddEvenClass('', 'trc1', 'trc2');

        $celldCr[] = $agentMessage . '<strong>' . Render::languageAlias('OOZ_TXT_649', 'OOZ_TXT_649') . '</strong>' . "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" . $createdTime;
        $headingRow = Render::tableData('4', array('1%', '49%'), array('left', 'left'), '', array('tdform'), $celldCr, 'row');

        $celldUp[] = '<strong>' . Render::languageAlias('OOZ_TXT_650', 'OOZ_TXT_650') . '</strong>' . "&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;" . $lastUpdatedTime;
        $headingRow .= Render::tableData('4', array('1%', '49%'), array('left', 'left'), '', array('tdform'), $celldUp, 'row');

        $cellda[] = '<div></span>' . Render::languageAlias('OOZ_TXT_648', 'OOZ_TXT_648') . '</span></div>';
        $headingRow .= Render::tableData('4', '100%', 'left', '', 'section-title', $cellda, 'row');

        $html .= Render::table('100%', '0', '0', '0', '', $headingRow);
        foreach ($itemField as $name => $field) {
            // $a in this case represents the defined variables above
            if ($name == 'Closing reason') {
                //if ($statusFlag=='Closed' || $statusFlag=='Waiting for customer'){
                if ($statusFlag == 'Closed') {
                    $cellData[] = '<div id="closingText" style="display:block"><strong>' . $name . '</strong><div>';
                    $cellData[] = '<div id="closedReason" style="display:block">' . $field . '<div>';
                } else {
                    $cellData[] = '<div id="closingText" style="display:none"><strong>' . $name . '</strong><div>';
                    $cellData[] = '<div id="closedReason" style="display:none">' . $field . '<div>';
                }
            } elseif ($name == 'Sub Closing Reason') {
                if ($statusFlag == 'Closed') {
                    $cellData[] = '<div id="sub_closing_reason_text" style="display:block"><strong>' . $name . '</strong><div>';
                    $cellData[] = '<div id="sub_closing_reason" style="display:block">' . $field . '<div>';
                } else {
                    $cellData[] = '<div id="sub_closing_reason_text" style="display:none"><strong>' . $name . '</strong><div>';
                    $cellData[] = '<div id="sub_closing_reason" style="display:none">' . $field . '<div>';
                }
            } else {
                $cellData[] = '<strong>' . $name . '</strong>';
                $cellData[] = $field;
            }
            if ($icount % 2 == 0) {

                $tableRows .= Render::tableData('', array('1%', '49%', '1%', '49%'), array('left', 'left', 'left', 'left'), $class, array('tdform', 'tdformIndent', 'tdform', 'tdformIndent'), $cellData, 'row');

                if ($name == 'Ticket Title') {
                    unset($cellda);
                    $i = '0';
                    // to download attachment
                    $sql = "SELECT * FROM " . OOZ_SET_TABLE_PREFIX . "item_attachments WHERE item_id = '$itemID'";
                    //echo $sql;
                    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                    while ($row = DB::fetchArray($result)) {
                        if ($i == 0) {
                            if ($row['type'] == 'SSP') {
                                $attachment = Render::url(OOZ_MAN_BASE_URL . '&option=download_attachment&id=' . $row['id'], $row['file_name'], 'URL');
                            } else {
                                $attachment = Render::url(OOZ_MAN_BASE_URL . '&option=download_attachment&id=' . $row['id'], str_replace('_', ' ', substr($row['file_name'], 11)), 'URL');
                            }
                        } else {
                            if ($row['type'] == 'SSP') {
                                $attachment .= ', ' . Render::url(OOZ_MAN_BASE_URL . '&option=download_attachment&id=' . $row['id'], $row['file_name'], 'URL');
                            } else {
                                $attachment .= ',<br> ' . Render::url(OOZ_MAN_BASE_URL . '&option=download_attachment&id=' . $row['id'], str_replace('_', ' ', substr($row['file_name'], 11)), 'URL');
                            }
                        }
                        $i++;
                    }
                    if ($statusFlag == 'Closed') {
                        $attachmentUR = "";
                    } else {
                        $attachmentUR = (OOZ_SET_ATTACHMENTS == 'yes') ? '' . Render::url(OOZ_MAN_BASE_URL . '&option=show_attachments&item_id=' . $itemID, OOZ_TXT_526, 'link') : '';
                    }
                    $secureUR = Render::secureReturn($attachmentUR, $_SESSION['access_role_id'], 5);
                    $cell[] = '<div><span>' . Render::languageAlias('OOZ_TXT_653', 'OOZ_TXT_653') . '</span></div>' . $secureUR;
                    $tableRows .= Render::tableData('4', '100%', 'left', '', 'section-title', $cell, 'row');
                    unset($cell);
                    if ($attachment == '') {
                        $cell[] = '<strong>' . Render::languageAlias('OOZ_TXT_654', 'OOZ_TXT_654') . ' : NO Attachment Found </strong>';
                        $tableRows .= Render::tableData('4', '100%', 'center', '', array('tdform', 'tdformIndent', 'tdform', 'tdformIndent'), $cell, 'row');
                    } else {
                        $cell[] = '<strong>' . Render::languageAlias('OOZ_TXT_654', 'OOZ_TXT_654') . ' : ' . $attachment . '</strong>';
                        $tableRows .= Render::tableData('4', '100%', 'left', '', array('tdform padding-bottom', 'tdformIndent', 'tdform', 'tdformIndent'), $cell, 'row');
                    }
                    $cellda[] = '<div><span>' . Render::languageAlias('OOZ_TXT_647', 'OOZ_TXT_647') . '</span></div>';
                    $tableRows .= Render::tableData('4', '100%', 'left', '', 'section-title', $cellda, 'row');
                }
                if ($name == 'Port') {
                    unset($cellda);
                    $class = Render::setOddEvenClass('', 'trc1', 'trc2');
                    $cellda[] = '<strong>' . Render::languageAlias('OOZ_TXT_647', 'OOZ_TXT_647') . '</strong>';
                    $tableRows .= Render::tableData('4', '100%', 'left', '10%', $class, $cellda, 'row');
                }
                $cellData = '';
            }
            $icount++;
        }
        $fieldTable = Render::table('100%', '0', '0', '0', '', $tableRows);
        if ($addLogEntry == 'yes') {
            if ($statusFlag != 'Closed') {

                if ($_SESSION['access_role_id'] < 5) {//Viewer not allowed to see the add section
                    // FCC changes
                    if ($itemFields['custom_field_3'] == 'Pending FCC' && $itemFields['group_security'] == '20') {
                        $jsFCC = 'onclick="javascript:return fccForm(' . $itemFields['item_id'] . ',' . $itemID . ')"';
                        $btnFCC = Render::formButton('button', 'OOZ_TXT_674', OOZ_TXT_674, 'formButton', $jsFCC);
                    }
                    $tableRows = Render::tableData('2', '', array('left'), '', 'section-title', array(Render::languageAlias('OOZ_LA_243', 'OOZ_TXT_243') . '  -  ' . $btnFCC), 'row');
                    $logField = Render::textArea('log_entry', '', '10', '80', 'formField" id="log_entry"');
                    // SSP changes.
                    if (in_array(SSPGroupID, $groupArray)) {
                        $commentField = Render::textArea('comment_entry', OOZ_TXT_669, '10', '80', 'formField" id="comment_entry" onfocus="if(this.value==\'' . OOZ_TXT_669 . '\'){this.value=\'\'}" dir="auto" onblur="if(this.value==\'\'){this.value=\'' . OOZ_TXT_669 . '\'}"') . ''; // SSP
                    } else {
                        $commentField = '';
                    }
                    $tableRows .= Render::tableData('', '', array('left'), '', 'tdc1', array($logField, $commentField), 'row');
                    if ($itemRole > 3) {//Restric the menu for users and viewers
                        $roleIDs = array(3, 4, 5);
                        $roleNames = array(OOZ_TXT_193, OOZ_TXT_194, OOZ_TXT_303);
                    } else {
                        $roleIDs = array(2, 3, 4, 5);
                        $roleNames = array(OOZ_TXT_192, OOZ_TXT_193, OOZ_TXT_194, OOZ_TXT_303);
                    }
                    $logField = Render::menu('role_id', $roleIDs, $roleNames, '5', 'formField') . ' - ' . OOZ_TXT_470;
                    $tableRows .= Render::tableData('', '', array('left'), '', 'tdc1', array('<strong>' . OOZ_TXT_469 . '</strong>: ' . $logField), 'row');
                    $logTable = Render::table('100%', '0', '5', '0', 'tableIndent', $tableRows);
                }
            }
        }
        $tableRows = Render::tableData('', '', '', '', array('tdTopAlign', 'tdTopAlign', 'tdTopAlign'), array($fieldTable, $logTable), 'column');
        $html .= Render::table('95%', '0', '0', '0', '', $tableRows);
        $html .= Render::hiddenField('item_type_id', $itemFields['item_type_id']);
        $html .= Render::hiddenField('item_id', $itemFields['item_id']);
        $html .= Render::hiddenField('oldonCall', $itemFields['custom_field_10']);
        $html .= Render::hiddenField('oldProblem', $itemFields['custom_field_18']);
        $html .= Render::hiddenField('oldIsbusiness', $itemFields['custom_field_5']);
        $html .= Render::hiddenField('oldOwner', $itemFields['user_security']);
        $html .= Render::hiddenField('oldGroup', $itemFields['group_security']);
        $html .= Render::hiddenField('olditem_title', $itemFields['item_title']);
        $html .= Render::hiddenField('oldCPE', $itemFields['custom_field_13']); // CR# 13126
        $html .= Render::hiddenField('oldTicketSource', $itemFields['custom_field_20']);
        $html .= Render::hiddenField('oldDSAT', $itemFields['custom_field_47']);
        $html .= Render::hiddenField('old_secondary_mobile', $itemFields['custom_field_54']);
        $html .= Render::hiddenField('oldCalledCustomer', $itemFields['custom_field_14']);
        $html .= Render::hiddenField('oldNeedFollowUp', $itemFields['custom_field_35']);
        $html .= Render::hiddenField('oldSmsSent', $itemFields['custom_field_12']);
        $html .= Render::hiddenField('old_iu_sla', $itemFields['custom_field_62']);
        //CR#25543
        if ($itemFields['custom_field_64'] != 0 && $itemFields['custom_field_64'] != null) {
            $html .= Render::hiddenField('old_scheduled_date', date('Y/m/d H:i', $itemFields['custom_field_64']));
        } else {
            $html .= Render::hiddenField('old_scheduled_date', '');
        }

        //Javascript field validation
        if (@$JSValidation[2] == "") {
            $jsFieldNameArray = "['item_title']";
        } else {
            $jsFieldNameArray = $JSValidation[2] . ",'item_title'";
        }

        if (@$JSValidation[1] == "") {
            if ($jsValFields == 0) {
                $jsTestTypeArray = "['']";
            } else {
                $jsTestTypeArray = "[" . str_repeat("'',", $JSValFields) . "''";
            }
        } else {
            $jsTestTypeArray = $JSValidation[1] . ",''";
        }

        if (@$JSValidation[3] == "" || $JSValidation[3] == ",") {
            if ($jsValFields == 0) {
                $jsErrorMsgArray = ",['']";
            } else {
                $jsErrorMsgArray = "],[" . str_repeat("'',", $jsValFields) . "''";
            }
        } else {
            $jsErrorMsgArray = $JSValidation[3] . ",''";
        }

        if (@$JSValidation[4] == "") {
            $jsRequiredMsgArray = "['" . OOZ_TXT_476 . "']";
        } else {
            $jsRequiredMsgArray = $JSValidation[4] . ",'" . OOZ_TXT_476 . "'";
        }

        if (@$JSValidation[5] == "") {
            $jsRequiredArray = "[true]";
        } else {
            $jsRequiredArray = $JSValidation[5] . ",true";
        }
        $javascript = (isset($JSValidation[0])) ? $JSValidation[0] . $jsTestTypeArray . ',' . $jsFieldNameArray . ',' . $jsErrorMsgArray . ',' . $jsRequiredMsgArray . ',' . $jsRequiredArray . $JSValidation[6] : '';
        if ($statusFlag != 'Closed') {
            $buttonArray[] = Render::formButton('submit', 'submit_button', OOZ_TXT_56, 'formButton', $javascript);
            $buttonArray[] = Render::formButton('reset', 'reset', OOZ_TXT_75, 'formButton');
            $endFormButtons = Render::endFormButtons($buttonArray);
            unset($buttonArray);
        }
        // Secure so role 2 (Manager) and above can see
        $formButtons = Render::secureReturn($endFormButtons, $_SESSION['access_role_id'], 4);
        $tableRows = Render::tableData('2', '', array('left'), '', 'tdc1', array($formButtons), 'row');
        //$image = Render::image(OOZ_SET_IMAGE_PATH . 'newItem.png', OOZ_SET_SHOW_IMAGES);
        $JS = "onclick='OpenPopUpWindow(\"index.php?controller=item_management_main&subcontroller=item_management_manage&option=get_Logs&id=" . $itemID . "\");return false;'";
        $URL = Render::url('', OOZ_TXT_143, 'link', '', $JS);
        // SSP changes.
        if (in_array(SSPGroupID, $groupArray)) {
            $commentsJS = "onclick='OpenPopUpWindow(\"index.php?controller=item_management_main&subcontroller=item_management_manage&option=get_comments&id=" . $itemID . "\");return false;'";
            $commentsURL = Render::url('', OOZ_TXT_667, 'link', '', $commentsJS);
        } else {
            $commentsJS = '';
            $commentsURL = '';
        }
        $tableRows .= Render::secureReturn(Render::tableData('3', '', 'left', '', '', array($URL, $commentsURL), 'row'), $_SESSION['access_role_id'], 4);
        /* if ($addLogEntry == 'yes') {
          $tableRows .= Render::tableData('2', '', array('left'), '', 'tdc1', array(showItemLog($itemID)), 'row');
          }
         */
        if ($_SESSION['access_role_id'] <= 2) {//Administrator, OneOrZero Administrator or Global Administrator
            // Administrative functions
            $columnArray = array('item_type_id', 'item_type_name');
            $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'item_types', $columnArray);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            if (DB::numRows($result) > 0) {
                while ($row = DB::fetchArray($result)) {
                    $valueArray[] = $row['item_type_id'];
                    $displayArray[] = $row['item_type_name'];
                }
            } else {
                $valueArray[] = '';
                $displayArray[] = OOZ_TXT_341;
            }
            $tableRows .= Render::tableData('2', array('100%'), array('left'), '', 'section-title', array('<div><span>' . OOZ_TXT_445 . '</span></div>'), 'row');
            $tranformItemForm = Render::startForm(OOZ_MAN_BASE_URL . '&option=transform_item', 'POST', 'transformItem', '');
            $itemTypeMenu = Render::menu('item_type_id', $valueArray, $displayArray, '', 'formField');
            $transformationTypeMenu = Render::menu('transform_type', array('copy', 'transform'), array(OOZ_TXT_443, OOZ_TXT_444), '', 'formField');
            $hiddenItemID = Render::hiddenField('item_id', $itemID);


            $buttonArray[] = Render::formButton('submit', 'submit_button', OOZ_TXT_446, 'formButton', 'onClick="javascript:return confirm(\'' . OOZ_TXT_448 . '\')"');
            $endFormButtons = Render::endFormButtons($buttonArray);
            $tableRows .= Render::tableData('2', array('100%'), array('left'), '', 'tdc1', array($tranformItemForm . $transformationTypeMenu . ' ' . OOZ_TXT_447 . ': ' . $itemTypeMenu . $hiddenItemID), 'row');
            $tableRows .= Render::tableData('2', array('100%'), array('left'), '', 'tdc1', array($endFormButtons), 'row');
        }

        if ($itemID != '' && defined('APP_COUNT_ITEM_TYPE') && $itemFields['item_type_id'] == APP_COUNT_ITEM_TYPE) {
            updateKnoweldgeCount(array($itemID));
        }

        $html .= Render::table('95%', '0', '5', '0', 'tableIndent', $tableRows);
        define('OOZ_HEADING', Render::languageAlias('OOZ_LA_102', 'OOZ_TXT_102') . ': ' . $itemFields['item_id'] . ' - ' . $itemTypeName);
        define('OOZ_BODY', $html);
        Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
    } else {
        // Not allowed
        $html = Render::showResponse(OOZ_TXT_452);
        define('OOZ_BODY', $html);
        define('OOZ_HEADING', OOZ_TXT_356);
        Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
    }
}

/**
 * Takes information posted from the new item page and adds the item to the database then renders a succcess page
 * @return Rendered HTML response
 */
function addItem() {
    if ($_POST['bulkCreate'] == 'yes') {
        unset($_POST['bulkCreate']);
        $bulkCreate = 'yes';
    } else {
        $bulkCreate = '';
    }
    if (isset($_POST['submit_button'])) {
        $errorMessages = array();
        /* validate secondary mobile when ticket transfer to IU */
        if ($_POST['group_security'] == 20 OR $_POST['group_security'] == 40) {
            $ticket_secondary_mobile = trim($_POST['custom_field_54']);
            if (!preg_match('/^\d{11}+$/', $ticket_secondary_mobile)) {
                $errorMessages['custom_field_54'] = 'Secondary Mobile Number Is Required With (11) digits length';
            }
        }
        if (!isset($_POST['custom_field_22']) || trim($_POST['custom_field_22']) == "" || !is_numeric(trim($_POST['custom_field_22']))) {
            $errorMessages['custom_field_22'] = "Account No is required with numeric value";
        }

        if (!isset($_POST['custom_field_25']) || trim($_POST['custom_field_25']) == "") {
            $errorMessages['custom_field_25'] = "Product phone is required";
        }

        if (!isset($_POST['custom_field_38']) || trim($_POST['custom_field_38']) == "") {
            $errorMessages['custom_field_38'] = "DSLAM is required";
        }
        if (!isset($_POST['custom_field_37']) || trim($_POST['custom_field_37']) == "") {
            $errorMessages['custom_field_37'] = "Frame is required";
        }
        if (!isset($_POST['custom_field_39']) || trim($_POST['custom_field_39']) == "") {
            $errorMessages['custom_field_39'] = "Card is required";
        }
        if (!isset($_POST['custom_field_40']) || trim($_POST['custom_field_40']) == "") {
            $errorMessages['custom_field_40'] = "Port is required";
        }
        if (!isset($_POST['custom_field_42']) || trim($_POST['custom_field_42']) == "") {
            $errorMessages['custom_field_42'] = "Short description is required";
        }
        if (!isset($_POST['item_title']) || trim($_POST['item_title']) == "") {
            $errorMessages['item_title'] = "Ticket title is required";
        }
        if (!isset($_POST['custom_field_13']) || trim($_POST['custom_field_13']) == "Please Select" || trim($_POST['custom_field_13']) == "") {
            $errorMessages['custom_field_13'] = "CPE is required";
        }
        if (!isset($_POST['custom_field_18']) || trim($_POST['custom_field_18']) == "Please Select" || trim($_POST['custom_field_18']) == "") {
            $errorMessages['custom_field_18'] = "Problem is required";
        }
        if ($_POST['custom_field_19'] != 'Domain and Hosting' && (!isset($_POST['custom_field_31']) || trim($_POST['custom_field_31']) == "Please Select" || trim($_POST['custom_field_31']) == "")) {
            $errorMessages['custom_field_31'] = "Exchange is required";
        }

        if (sizeof($errorMessages) > 0) {
            showItemAdd(1, $_POST, $errorMessages);
            exit();
        }
    }

    //decode special chars like (&) to insert as is in database
    $_POST['custom_field_31'] = htmlspecialchars_decode($_POST['custom_field_31']);

    // we need to check that this number has no ticket before
    $dslPhone = addslashes($_POST['custom_field_25']);
    $product = addslashes($_POST['custom_field_19']);
    $status = addslashes($_POST['custom_field_3']);
    $areacode = addslashes($_POST['areacode']);
    //$account=$_POST['custom_field_22'];
    if ($status != "Closed") {
        $columnArray = array('item_id');
        if ($product == 'ADSL' OR $product == 'VDSL') {
            $condition = "WHERE custom_field_25 = '" . $dslPhone . "' and custom_field_25 !='0' AND areacode='" . $areacode . "' and  custom_field_19 = '" . $product . "' AND custom_field_3 <> 'Closed' and custom_field_3 <> 'Pending Closing'";
        } else {
            $condition = "WHERE 1=2";
        }
        $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
        //echo $sql.'<br><br><br>';
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        $row = DB::fetchArray($result);
        $items = stripcslashes(stripcslashes($row['item_id']));
        $logEntry = (OOZ_SET_LOG_ENTRY == 'yes') ? '&log_entry=yes' : '';
        if ($items > 0) {
            if ($bulkCreate == 'yes') {
                echo " This Ticket already exist with the same product</br>";
                return;
            } else {
                $html = Render::showResponse(OOZ_TXT_631, Render::url(OOZ_MAN_BASE_URL . '&option=show_item&item_id=' . $items . $logEntry, OOZ_TXT_262, 'URL'));
                define('OOZ_HEADING', OOZ_TXT_218);
                define('OOZ_BODY', $html);
                Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
                exit();
            }
        }
    }
    // Return to the form if dynamic actions are still occurring, such as sub menu selection etc
    if (!isset($_POST['item_type_id'])) {
        // halt adding the item as we may have shortcutted here
        $html = Render::showResponse(OOZ_TXT_535, '');
        define('OOZ_HEADING', OOZ_TXT_218);
        define('OOZ_BODY', $html);
        Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
    } elseif (!isset($_POST['submit_button'])) {
        // Reload form setting values based on posted form values, triggered from javascript submits
        showItemAdd($_POST['item_type_id'], $_POST);
    } else {
        //$array['item_id'] = DB::newID(OOZ_SET_TABLE_PREFIX . 'items', 'item_id');
        //$array['item_id'] ='NULL';
        if (OOZ_ADD_ATTACHMENTS == 'yes' AND $_FILES['attachment']['name'] != '') {
            addAttachment($array['item_id'], false);
        }
        // Set create date and core log updated as array
        $array['create_date'] = time();
        $array['core_log_updated'] = time();
        //it shall remove when we create ticket in one group only
        $array['aims_IUgroup_update_time'] = time();
        /* if($_POST['group_security'] !='20'){
          $array ['aims_IUgroup_update_count'] = '1';
          } */
        //update aims_MVgroup_update_count if it was maintenance visit group
        /* if($_POST['group_security'] !='40'){
          $array['aims_MVgroup_update_count']= '1';
          } */
        // Remove unwanted form variables
        unset($_POST['submit_button'], $_POST['reset'], $_POST['MAX_FILE_SIZE'], $_POST['attachment']);
        // Set item id as array
        // Merge arrays for item insert query
        foreach ($_POST as $key => $value) {
            if ($key == 'userType') {
                continue;
            }
            //Don't insert work field values - they aren't persistent
            if (!stristr($key, 'worker_field') AND ! stristr($key, 'worker_field_menu')) {
                $dbArray[$key] = addslashes($value);
                /* if($key=='group_security'){
                  if($value == "Please Select" ||$value == ""){
                  $array['user_security']= $_POST['creator_security'];
                  // to get creator goup

                  }

                  } */
            }
        }
        $insertArray = array_merge($array, $dbArray);
        //// CR// 2058, TTS Integration with IVR
        //// By Hassan on December 9th, 2012/////
        /////////////////////////////////////////
        unset($insertArray['callerID']);
        unset($insertArray['VDN']);
        ////////////////////////////////////////////
        /////////// End of CR# 2058/////////////////
        ////////////////////////////////////////////
        /* echo '<pre>';
          print_r($insertArray);
          echo die('</pre>'); */
        //unset($insertArray['custom_field_54']);
        // Insert form field values into row
        $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'items', $insertArray);
        DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        //$sql="select item_id from aims_items where create_date='".$array['create_date']."'";
        //$resultOfItemID = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        //$IDarray = DB::fetchArray($resultOfItemID);
        $itemID = mysql_insert_id(); //$IDarray['item_id'];
        // to insert into aims_core_log to notify that ticket has been created.
        //echo $sql;
        //die();
        unset($columnArray, $condition);
        // Get new log id and sequence
        //$LogID = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'id');
        $condition = "WHERE item_id='$itemID'";
        $SequenceID = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_status_sequence', $condition);
        $SequenceIDOfGr = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_supportgroup_sequence', $condition);
        $log_supporter_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_supporter_sequence', $condition);
        // get group name
        $groupCol = array('group_name');
        if ($_POST['group_security'] == 0 || $_POST['group_security'] == "") {
            $condition = "WHERE group_id = 2";
        } else {
            $condition = "WHERE group_id = '" . $_POST['group_security'] . "'";
        }

        //////////// CR# 6702 /////////
        $transferArray['item_id'] = $itemID;
        $transferArray['user_id'] = $_SESSION['access_user_id'];
        $transferArray['fromGroupId'] = $_POST['group_security'];
        $transferArray['toGroupId'] = $_POST['group_security'];
        $transferArray['transfareDate'] = time();
        $transferArray['status'] = $_POST['custom_field_3'];
        $transferSql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'item_group_transfare', $transferArray); //echo $sql; die();
        DB::query($transferSql, DSN, OOZ_SET_SHOW_SQL);
        unset($transferArray);
        //////////// End of CR# 6702 /////////


        $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups', $groupCol, $condition);
        $resultOfGp = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        $rowGp = DB::fetchArray($resultOfGp);
        unset($sql, $condition);
        // Add log entry
        //$columnArray['id'] = $LogID;
        $columnArray['id'] = NULL;
        $columnArray['item_id'] = $itemID;
        $columnArray['create_date'] = time();
        $columnArray['item_identifier'] = 1; //1 Reserved for item status update
        $columnArray['security_id'] = $_SESSION['access_user_id'];
        $columnArray['role_id'] = '0';
        $columnArray['log_status_sequence'] = $SequenceID;
        $columnArray['status_text'] = $_POST['custom_field_3'];
        $columnArray['log_supportgroup_sequence'] = $SequenceIDOfGr;
        $columnArray['support_group'] = $rowGp['group_name'];

        // Insert into log table
        $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);

        DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        // Execute actions
        unset($columnArray);

        if ($_POST['item_title'] != '') {
            //$columnArray['id'] = $LogID++;
            $columnArray['id'] = NULL;
            $columnArray['item_id'] = $itemID;
            $columnArray['create_date'] = time();
            $columnArray['item_identifier'] = 1; //1 Reserved for item status update
            $columnArray['security_id'] = $_SESSION['access_user_id'];
            $columnArray['role_id'] = '0';
            $columnArray['log_item_sequence'] = $SequenceID++;
            $columnArray['log_text'] = "Ticket Title is " . $_POST['item_title'];
            $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        }
        if ($_POST['custom_field_62'] != '') {
            //$columnArray['id'] = $LogID++;
            $columnArray['id'] = NULL;
            $columnArray['item_id'] = $itemID;
            $columnArray['create_date'] = time();
            $columnArray['item_identifier'] = 1; //1 Reserved for item status update
            $columnArray['security_id'] = $_SESSION['access_user_id'];
            $columnArray['role_id'] = '0';
            $columnArray['log_item_sequence'] = $SequenceID++;
            $columnArray['log_text'] = "IU SLA = " . $_POST['custom_field_62'] . " Days";
            $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        }

        // CR# 13126
        if ($_POST['custom_field_13'] != 'Please Select') {
            $columnArray['id'] = NULL;
            $columnArray['item_id'] = $itemID;
            $columnArray['create_date'] = time();
            $columnArray['item_identifier'] = 1; //1 Reserved for item status update
            $columnArray['security_id'] = $_SESSION['access_user_id'];
            $columnArray['role_id'] = '0';
            $columnArray['log_item_sequence'] = $SequenceID++;
            $columnArray['log_text'] = "New CPE: " . $_POST['custom_field_13'] . ", Version: " . $_POST['custom_field_30'];
            $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        }

        if ($_POST['custom_field_3'] == 'Closed') {
            //$columnArray['id'] = $LogID++;
            $columnArray['id'] = NULL;
            $columnArray['item_id'] = $itemID;
            $columnArray['create_date'] = time();
            $columnArray['item_identifier'] = 1; //1 Reserved for item status update
            $columnArray['security_id'] = $_SESSION['access_user_id'];
            $columnArray['role_id'] = '0';
            $columnArray['log_item_sequence'] = 1;
            $columnArray['log_text'] = $_POST['custom_field_48'];

            $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        }
        $log_item_sequence = 1;

        if ($_POST['custom_field_5'] == 'Yes') {
            //$columnArray['id'] = $LogID++;
            $columnArray['id'] = NULL;
            $columnArray['item_id'] = $itemID;
            $columnArray['create_date'] = time();
            $columnArray['item_identifier'] = 1; //1 Reserved for item status update
            $columnArray['security_id'] = $_SESSION['access_user_id'];
            $columnArray['role_id'] = '0';
            $columnArray['log_item_sequence'] = $log_item_sequence++;
            ;
            $columnArray['log_text'] = "Ticket is business? " . $_POST['custom_field_5'];

            $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        }
        if ($_POST['custom_field_10'] == 'Yes') {
            //$LogID++;
            //$columnArray['id'] =$LogID ;
            $columnArray['id'] = NULL;
            $columnArray['item_id'] = $itemID;
            $columnArray['create_date'] = time();
            $columnArray['item_identifier'] = 1; //1 Reserved for item status update
            $columnArray['security_id'] = $_SESSION['access_user_id'];
            $columnArray['role_id'] = '0';
            $columnArray['log_item_sequence'] = $log_item_sequence++;
            $columnArray['log_text'] = "Ticket On Call? " . $_POST['custom_field_10'];

            $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        }
        //CR#25543
        if (isset($_POST['custom_field_64']) && $scheduled_date = strtotime($_POST['custom_field_64'])) {
            $group_select_sql = "select groups From aims_group_members WHERE user_id = " . $_SESSION['access_user_id'];
            $result_of_group_selection = DB::query($group_select_sql, DSN, OOZ_SET_SHOW_SQL);
            $user_groups = DB::fetchArray($result_of_group_selection);
            $user_group_array = explode('}-{', $user_groups['groups']);

            //just Maintenance Visits can add and edit scheduled date
            if (in_array(40, $user_group_array)) {

                $columnArray['id'] = NULL;
                $columnArray['item_id'] = $itemID;
                $columnArray['create_date'] = time();
                $columnArray['item_identifier'] = 1; //1 Reserved for item status update
                $columnArray['security_id'] = $_SESSION['access_user_id'];
                $columnArray['role_id'] = '0';
                $columnArray['log_item_sequence'] = $log_item_sequence++;
                $columnArray['log_text'] = "Scheduled Date: " . $_POST['custom_field_64'];

                $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
                DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                $_POST['custom_field_64'] = strtotime($_POST['custom_field_64']);
            } else {
                unset($_POST['custom_field_64']);
            }
        }

        /////////////////////////////////////////
        //// CR// 2058, TTS Integration with IVR
        //// By Hassan on December 9th, 2012/////
        /////////////////////////////////////////
        //unset($columnArray);
        if ($_POST['callerID'] != '') {
            $columnArray['id'] = NULL;
            $columnArray['item_id'] = $itemID;
            $columnArray['create_date'] = time();
            $columnArray['item_identifier'] = 1; //1 Reserved for item status update
            $columnArray['security_id'] = $_SESSION['access_user_id'];
            $columnArray['role_id'] = '0';
            $columnArray['log_item_sequence'] = $log_item_sequence++;
            $columnArray['log_text'] = "Caller ID: " . $_POST['callerID'];
            $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL);

            // Update entry in item table
            $condition = "WHERE item_id = '" . $itemID . "'";
            $itemColumnArray['lastLogId'] = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'id', $condition);
            $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $itemColumnArray, $condition);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);

            unset($columnArray);
            unset($_POST['callerID']);
        }
        if ($_POST['VDN'] != '') {
            $columnArray['id'] = NULL;
            $columnArray['item_id'] = $itemID;
            $columnArray['create_date'] = time();
            $columnArray['item_identifier'] = 1; //1 Reserved for item status update
            $columnArray['security_id'] = $_SESSION['access_user_id'];
            $columnArray['role_id'] = '0';
            $columnArray['log_item_sequence'] = $log_item_sequence++;
            $columnArray['log_text'] = "VDN: " . $_POST['VDN'];
            $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL);

            // Update entry in item table
            $condition = "WHERE item_id = '" . $itemID . "'";
            $itemColumnArray['lastLogId'] = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'id', $condition);
            $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $itemColumnArray, $condition);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);

            unset($columnArray);
            unset($_POST['VDN']);
        }
        ////////////////////////////////////////////
        /////////// End of CR# 2058/////////////////
        ////////////////////////////////////////////
        // Check and create ticket on FCC when ticket created on TTS
        $problem_types_fcc_open = array('Data Down', 'Data and Voice Down', 'Voice Down', 'Voice Overlapping', 'Cross Connection', 'Change Frame');
        $problem_types_fcc_inprogress = array('BLQ', 'Physical Instability', 'Wrong Card and Port');
        $ftth_problem_types_fcc = array('Data and Voice Down', 'High Attenuation', 'Customer Cable Cut', 'Wrong Card and Port');
        if ($_POST['group_security'] == 433 && $_POST['custom_field_19'] == 'FTTH' && in_array($_POST['custom_field_18'], $ftth_problem_types_fcc) && $_POST['custom_field_3'] == 'Open') {
            $sql_get_pop_id = "SELECT POPId from aims_Pops_Zone WHERE POPName = '" . $_POST['custom_field_31'] . "'";
            $pop_id_res = DB::query($sql_get_pop_id, DSN, OOZ_SET_SHOW_SQL);
            $row_pop_id = DB::fetchArray($pop_id_res);
            $pop_id = $row_pop_id['POPId'];
            Render::create_fcc_ticket($_POST['areacode'], $_POST['custom_field_25'], $itemID, $_POST['custom_field_42'], $_POST['custom_field_18'], $_POST['custom_field_37'], $pop_id, $_POST['custom_field_50'], 0, $_POST['custom_field_19']);
        } elseif ($_POST['group_security'] == 20 && ($_POST['custom_field_19'] == 'ADSL' OR $_POST['custom_field_19'] == 'VDSL' OR $_POST['custom_field_19'] == 'Wi-Fi') && ((in_array($_POST['custom_field_18'], $problem_types_fcc_open) && $_POST['custom_field_3'] == 'Open') OR (in_array($_POST['custom_field_18'], $problem_types_fcc_inprogress) && $_POST['custom_field_3'] == 'In Progress'))) {
            $sql_get_pop_id = "SELECT POPId from aims_Pops_Zone WHERE POPName = '" . $_POST['custom_field_31'] . "'";
            $pop_id_res = DB::query($sql_get_pop_id, DSN, OOZ_SET_SHOW_SQL);
            $row_pop_id = DB::fetchArray($pop_id_res);
            $pop_id = $row_pop_id['POPId'];
            Render::create_fcc_ticket($_POST['areacode'], $_POST['custom_field_25'], $itemID, $_POST['custom_field_42'], $_POST['custom_field_18'], $_POST['custom_field_37'], $pop_id, $_POST['custom_field_50'], 0, $_POST['custom_field_19']);
        }
        setSLATime($array['item_id'], addslashes($_POST['custom_field_25']), addslashes($_POST['custom_field_19']), $_POST['group_security'], addslashes($_POST['custom_field_3']), addslashes($_POST['custom_field_31']));
        Actions::executeAction($array['item_id'], 'create_item', false);
        // Deal with empty item title but add the item first
        if ($bulkCreate == 'yes') {
            echo " created successfully";
        } else {
            header("Location: index.php?controller=item_management_main&subcontroller=item_management_manage&option=show_item&item_id=$itemID&log_entry=yes&attachments=yes");
            exit();
        }
    }
}

/**
 * Select target item type to copies or move an item to
 * s
 * @param $itemID Item ID
 * @param $transformMethod Copy or Move
 * @return unknown_type
 */
function transformItem($itemID, $transformType, $targetItemTypeID) {
    switch ($transformType) {
        case 'transform':
            //Alter existing item to new item type (retains old field data if required)
            $columnArray['item_type_id'] = addslashes($targetItemTypeID);
            $condition = "WHERE item_id = '" . addslashes($itemID) . "'";
            $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            $logEntry = (OOZ_SET_LOG_ENTRY == 'yes') ? '&log_entry=yes' : '';
            $html = Render::showResponse(OOZ_TXT_450, Render::url(OOZ_MAN_BASE_URL . '&option=my_items&item_id=' . $itemID . $logEntry, OOZ_TXT_262, 'URL'));
            define('OOZ_HEADING', OOZ_TXT_449);
            define('OOZ_BODY', $html);
            Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
            break;

        case 'copy':
            //Copies existing data to new item
            //Get existing data
            $columnArray = array('*');
            $condition = "WHERE item_id = '" . addslashes($itemID) . "'";
            $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            ;
            $row = DB::fetchArray($result);
            //Create new item based on existing data
            foreach ($row as $key => $value) {
                if (!is_integer($key)) {//ignore integer keys in array
                    $newItemColumnArray[$key] = addslashes($value);
                }
            }
            //$newItemColumnArray['item_id'] = DB::newID(OOZ_SET_TABLE_PREFIX . 'items','item_id');//get new item id value
            $newItemColumnArray['item_id'] = 'NULL';
            $newItemColumnArray['item_type_id'] = addslashes($targetItemTypeID); //override item type id
            $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'items', $newItemColumnArray);
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            ;
            //Copy log entries
            $logColumnArray = array('*');
            $condition = "WHERE item_id = '" . addslashes($itemID) . "'";
            $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'core_log', $logColumnArray, $condition);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            ;
            while ($row = DB::fetchArray($result)) {
;
                //Create new log entries based on existing data
                foreach ($row as $key => $value) {
                    if (!is_integer($key)) {//ignore integer keys in array
                        $newLogColumnArray[$key] = addslashes($value);
                    }
                }
                $newLogColumnArray['id'] = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'id'); //get new id value;
                $newLogColumnArray['item_id'] = $newItemColumnArray['item_id']; //override id
                $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $newLogColumnArray);
                DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                ;
            }
            //Copy attachment entries
            $attachmentColumnArray = array('*');
            $condition = "WHERE item_id = '" . $itemID . "'";
            $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'item_attachments', $attachmentColumnArray, $condition);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            while ($row = DB::fetchArray($result)) {
;
                //Create new attachment entries based on existing data
                foreach ($row as $key => $value) {
                    if (!is_integer($key)) {//ignore integer keys in array
                        $newAttachmentColumnArray[$key] = $value;
                    }
                }
                $newAttachmentColumnArray['id'] = DB::newID(OOZ_SET_TABLE_PREFIX . 'item_attachments', 'id'); //get new id value;
                $newAttachmentColumnArray['item_id'] = $newItemColumnArray['item_id']; //override id
                $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'item_attachments', $newAttachmentColumnArray);
                DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
                ;
            }
            $logEntry = (OOZ_SET_LOG_ENTRY == 'yes') ? '&log_entry=yes' : '';
            $html = Render::showResponse(OOZ_TXT_392, Render::url(OOZ_MAN_BASE_URL . '&option=my_items&item_id=' . $newItemColumnArray['item_id'] . $logEntry, OOZ_TXT_262, 'URL'));
            define('OOZ_HEADING', OOZ_TXT_449);
            define('OOZ_BODY', $html);
            Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);





            break;
    }


    //Copy to another item
    //Tranform to another item type
}

function updateItem($itemID) {
    $ticket_secondary_mobile = trim($_POST['custom_field_54']);
    $ticket_old_secondary_mobile = trim($_POST['old_secondary_mobile']);
    //check if ticket is closed
    if ($_GET['update_ticket_ws'] != TRUE and isset($itemID)) {
        // Setup item  information for display
        $select_all_fields = array('*');
        $selection_condition = "WHERE item_id = '" . $itemID . "'";
        $sql_query = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $select_all_fields, $selection_condition);
        $selection_result = DB::query($sql_query, DSN, OOZ_SET_SHOW_SQL);
        $item_fields = DB::fetchArray($selection_result);  // Build item table
        if ($item_fields['custom_field_3'] == 'Closed') {
            $html = Render::showResponse('Ticket is closed.', Render::url(OOZ_MAN_BASE_URL . '&option=show_item&item_id=' . $itemID, OOZ_TXT_262, 'URL'));
            define('OOZ_HEADING', OOZ_TXT_218);
            define('OOZ_BODY', $html);
            Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
            exit();
        }
    }

    /* validate secondary mobile when ticket transfer to IU */
    if (($_POST['oldGroup'] != $_POST['group_security']) and ( $_POST['group_security'] == 20 OR $_POST['group_security'] == 40) and $_GET['update_ticket_ws'] != TRUE) {
        $errorMessages = array();
        if (!preg_match('/^\d{11}+$/', $ticket_secondary_mobile)) {
            $errorMessages['custom_field_54'] = 'Secondary Mobile Number Is Required With (11) digits length';
            $item_id = $_POST['item_id'];
            unset($_POST['item_id']);
            showItem($item_id, $_POST, $_GET['log_entry'], $_GET['attachments'], $errorMessages);
            exit();
        }
    }

    /* restrict problem when ticket transfer to IU */
    if (($_POST['oldGroup'] != $_POST['group_security']) and ( $_POST['group_security'] == 20) and ( $_POST['custom_field_19'] == 'ADSL' OR $_POST['custom_field_19'] == 'VDSL') and $_GET['update_ticket_ws'] != TRUE) {
        $IU_transfer_problem = array('Data Down', 'Voice Down', 'Data and Voice Down', 'Wrong Card and Port', 'BLQ', 'Physical Instability', 'Voice Overlapping');
        $errorMessages['custom_field_18'] = 'Problem must be one of the follows:(Data Down, Voice Down, Data and Voice Down, Wrong Card and Port, BLQ, Physical Instability, Voice Overlapping';
        if ($_POST['oldGroup'] == 40) {
            $IU_transfer_problem[] = 'Change Frame';
            $errorMessages['custom_field_18'] .= ', Change Frame';
        }
        $errorMessages['custom_field_18'] .= ').';

        if (!in_array($_POST['custom_field_18'], $IU_transfer_problem)) {
            $item_id = $_POST['item_id'];
            unset($_POST['item_id']);
            showItem($item_id, $_POST, $_GET['log_entry'], $_GET['attachments'], $errorMessages);
            exit();
        }
    }
    /* echo '<pre>';
      print_r($_POST);
      echo die('</pre>'); */
    // CR# 2060, Automatic assign ticket to agent, by Hassan
    //if($_POST['user_security']!=$_POST['oldOwner'])
    //echo "UPDATE aims_users SET assignCounter=assignCounter+1 WHERE user_id=".$_POST['user_security'];
    if ($_POST['custom_field_3'] == 'Closed')
        mysql_query("UPDATE aims_users SET assignCounter=assignCounter-1 WHERE user_id=" . $_POST['user_security']);
    // End of CR
    // Return to the form if dynamic actions are still occurring, such as sub menu selection etc
    if (!isset($_POST['item_type_id'])) {
        // halt adding the item as we may have shortcutted here
        $html = Render::showResponse(OOZ_TXT_535, '');
        define('OOZ_HEADING', OOZ_TXT_218);
        define('OOZ_BODY', $html);
        Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
    } elseif (!isset($_POST['submit_button'])) {
        // Reload form setting values based on posted form values, triggered from javascript submits
        if ($_GET['update_ticket_ws'] != TRUE) {
            showItem($_POST['item_id'], $_POST, $_GET['log_entry'], $_GET['attachments']);
        }
    } else {
        // Remove unwanted posted information
        unset($_POST['submit_button'], $_POST['reset'], $_POST['item_id']);
        // Execute actions
        Actions::executeAction($itemID, 'update_item', false);
        // Remove worker fields
        foreach ($_POST as $key => $value) {
            //Don't insert work field values - they aren't persistent
            if (stristr($key, 'worker_field') OR stristr($key, 'worker_field_menu')) {
                unset($_POST[$key]);
            }
        }
        // Handle the log update
        if (isset($_POST['log_entry']) AND $_POST['log_entry'] != '') {
            addLogEntry($itemID, false, true);
            unset($_POST['log_entry']);
        } else {
            unset($_POST['log_entry']);
        }
        // Handle the attachment
        if (isset($_POST['attachment']) AND $_POST['attachment'] != '') {
            addLogEntry($itemID, false, true);
            unset($_POST['attachment']);
        } else {
            unset($_POST['attachment']);
        }
        // Handle status
        if (isset($_POST['custom_field_3']) AND $_POST['custom_field_3'] != '') {
            checkStatus($itemID);
            //unset($_POST['custom_field_3']);
        } else {
            //unset($_POST['custom_field_3']);
        }

        // Handle priority update
        if (isset($_POST['custom_field_2']) AND $_POST['custom_field_2'] != '') {
            checkPriority($itemID);
            //unset($_POST['custom_field_2']);
        } else {
            //unset($_POST['custom_field_2']);
        }
        // Handle group update
        if (isset($_POST['group_security']) AND $_POST['group_security'] != '') {
            updateGroup($itemID);

            //unset($_POST['group_security']);
        } else {
            //unset($_POST['group_security']);
        }
        // Handle supporter update
        if (isset($_POST['user_security']) AND $_POST['user_security'] != '') {
            updateManager($itemID);
            //unset($_POST['custom_field_47']);
        } else {
            //unset($_POST['custom_field_47']);
        }
        unset($_POST['role_id']);
        // Update system fields, they are the only remaining POST variables
        /* $condition = "WHERE item_id='$itemID'";
          $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $_POST, $condition);
          DB::query($sql, DSN, OOZ_SET_SHOW_SQL); */
        $LogID = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'id');
        $condition = "WHERE item_id='$itemID'";
        $SequenceID = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_item_sequence', $condition);
        // SSP changes
        if ($_POST['comment_entry'] != OOZ_TXT_669 && $_POST['comment_entry'] != '') {
            $columnArray['comment_id'] = NULL;
            $columnArray['item_id'] = $itemID;
            $columnArray['user_id'] = $_SESSION['access_user_id'];
            $columnArray['time'] = time();
            $columnArray['comment'] = wordwrap($_POST['comment_entry'], 8, "\n");
            $commentSql = DB::sqlInsert('aims_item_comments', $columnArray);
            DB::query($commentSql, DSN, OOZ_SET_SHOW_SQL);
        }
        unset($_POST['comment_entry']);
        if ($_POST['custom_field_18'] != $_POST['oldProblem']) {
            if(isset( $_POST['user_name']) && !empty($_POST['user_name']) ){
                $user_name = $_POST['user_name'];
                unset($_POST['user_name']);
                 $columnArray['id'] = NULL;
                $columnArray['item_id'] = $itemID;
                $columnArray['create_date'] = time();
                $columnArray['item_identifier'] = 1; //1 Reserved for item status update
                //$columnArray['security_id'] = $_SESSION['access_user_id'];
                //$columnArray['role_id'] = '0';
                $columnArray['log_item_sequence'] = $SequenceID++;
                $columnArray['log_text'] = "Ticket Updated: " . $user_name ;
                $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
                DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            }
            //$columnArray['id'] = $LogID++;
            $columnArray['id'] = NULL;
            $columnArray['item_id'] = $itemID;
            $columnArray['create_date'] = time();
            $columnArray['item_identifier'] = 1; //1 Reserved for item status update
            $columnArray['security_id'] = $_SESSION['access_user_id'];
            $columnArray['role_id'] = '0';
            $columnArray['log_item_sequence'] = $SequenceID++;
            $columnArray['log_text'] = "Problem has changed from " . $_POST['oldProblem'] . " to " . $_POST['custom_field_18'];

            $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        }
        if ($_POST['olditem_title'] != $_POST['item_title']) {
            //$columnArray['id'] = $LogID++;
            $columnArray['id'] = NULL;
            $columnArray['item_id'] = $itemID;
            $columnArray['create_date'] = time();
            $columnArray['item_identifier'] = 1; //1 Reserved for item status update
            $columnArray['security_id'] = $_SESSION['access_user_id'];
            $columnArray['role_id'] = '0';
            $columnArray['log_item_sequence'] = $SequenceID++;
            $columnArray['log_text'] = "Title has changed from " . $_POST['olditem_title'] . " to " . $_POST['item_title'];
            $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        }

        if ($_POST['custom_field_5'] != $_POST['oldIsbusiness']) {    // Edited by Hassan& Zaki as fix on 22-11-2012
            //$columnArray['id'] = $LogID++;
            $columnArray['id'] = NULL;
            $columnArray['item_id'] = $itemID;
            $columnArray['create_date'] = time();
            $columnArray['item_identifier'] = 1; //1 Reserved for item status update
            $columnArray['security_id'] = $_SESSION['access_user_id'];
            $columnArray['role_id'] = '0';
            $columnArray['log_item_sequence'] = $SequenceID++;
            $columnArray['log_text'] = "Ticket is business? " . $_POST['custom_field_5'];

            $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        }
        if ($_POST['custom_field_10'] != $_POST['oldonCall']) {    // Edited by Hassan& Zaki as fix on 22-11-2012
            //$columnArray['id'] = $LogID++;
            $columnArray['id'] = NULL;
            $columnArray['item_id'] = $itemID;
            $columnArray['create_date'] = time();
            $columnArray['item_identifier'] = 1; //1 Reserved for item status update
            $columnArray['security_id'] = $_SESSION['access_user_id'];
            $columnArray['role_id'] = '0';
            $columnArray['log_item_sequence'] = $SequenceID++;
            $columnArray['log_text'] = "Ticket On Call? " . $_POST['custom_field_10'];

            $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        }

        if ($_POST['custom_field_14'] != $_POST['oldCalledCustomer']) {    // Edited by Hassan& Zaki as fix on 22-11-2012
            ($_POST['custom_field_14'] == '0') ? $custom_field_14_log = 'No' : (($_POST['custom_field_14'] == '1') ? $custom_field_14_log = 'Yes' : $custom_field_14_log = 'No answer' );
            //$columnArray['id'] = $LogID++;
            $columnArray['id'] = NULL;
            $columnArray['item_id'] = $itemID;
            $columnArray['create_date'] = time();
            $columnArray['item_identifier'] = 1; //1 Reserved for item status update
            $columnArray['security_id'] = $_SESSION['access_user_id'];
            $columnArray['role_id'] = '0';
            $columnArray['log_item_sequence'] = $SequenceID++;
            $columnArray['log_text'] = "Ticket Called Customer? " . $custom_field_14_log;

            $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        }
        if ($_POST['custom_field_12'] != $_POST['oldSmsSent']) {    // Edited by Hassan& Zaki as fix on 22-11-2012
            ($_POST['custom_field_12'] == '0') ? $custom_field_12_log = 'No' : $custom_field_14_log = 'Yes';
            //$columnArray['id'] = $LogID++;
            $columnArray['id'] = NULL;
            $columnArray['item_id'] = $itemID;
            $columnArray['create_date'] = time();
            $columnArray['item_identifier'] = 1; //1 Reserved for item status update
            $columnArray['security_id'] = $_SESSION['access_user_id'];
            $columnArray['role_id'] = '0';
            $columnArray['log_item_sequence'] = $SequenceID++;
            $columnArray['log_text'] = "Ticket Called Customer? " . $custom_field_12_log;

            $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        }

        if (isset($_POST['need_follow_up']) && $_POST['custom_field_35'] != $_POST['oldNeedFollowUp']) {    // Edited by Hassan& Zaki as fix on 22-11-2012
            //$columnArray['id'] = $LogID++;
            $columnArray['id'] = NULL;
            $columnArray['item_id'] = $itemID;
            $columnArray['create_date'] = time();
            $columnArray['item_identifier'] = 1; //1 Reserved for item status update
            $columnArray['security_id'] = $_SESSION['access_user_id'];
            $columnArray['role_id'] = '0';
            $columnArray['log_item_sequence'] = $SequenceID++;
            $columnArray['log_text'] = "Ticket Need follow up ? " . $_POST['custom_field_35'];

            $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        }

        if ($_POST['custom_field_13'] != $_POST['oldCPE']) {    // CR# 13126
            
            if(isset( $_POST['user_name']) && !empty($_POST['user_name']) ){
                $user_name = $_POST['user_name'];
                unset($_POST['user_name']);
                 $columnArray['id'] = NULL;
                $columnArray['item_id'] = $itemID;
                $columnArray['create_date'] = time();
                $columnArray['item_identifier'] = 1; //1 Reserved for item status update
                //$columnArray['security_id'] = $_SESSION['access_user_id'];
                //$columnArray['role_id'] = '0';
                $columnArray['log_item_sequence'] = $SequenceID++;
                $columnArray['log_text'] = "Ticket Updated: " . $user_name ;
                $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
                DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            }
            $columnArray['id'] = NULL;
            $columnArray['item_id'] = $itemID;
            $columnArray['create_date'] = time();
            $columnArray['item_identifier'] = 1; //1 Reserved for item status update
            $columnArray['security_id'] = $_SESSION['access_user_id'];
            $columnArray['role_id'] = '0';
            $columnArray['log_item_sequence'] = $SequenceID++;
            $columnArray['log_text'] = "New CPE: " . $_POST['custom_field_13'] . ", Version: " . $_POST['custom_field_30'];
            $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        }

        if ($_POST['custom_field_20'] != $_POST['oldTicketSource']) {    // CR# 13126
            if(isset( $_POST['user_name']) && !empty($_POST['user_name']) ){
                $user_name = $_POST['user_name'];
                unset($_POST['user_name']);
                 $columnArray['id'] = NULL;
                $columnArray['item_id'] = $itemID;
                $columnArray['create_date'] = time();
                $columnArray['item_identifier'] = 1; //1 Reserved for item status update
                //$columnArray['security_id'] = $_SESSION['access_user_id'];
                //$columnArray['role_id'] = '0';
                $columnArray['log_item_sequence'] = $SequenceID++;
                $columnArray['log_text'] = "Ticket Updated: " . $user_name ;
                $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
                DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            }
            $columnArray['id'] = NULL;
            $columnArray['item_id'] = $itemID;
            $columnArray['create_date'] = time();
            $columnArray['item_identifier'] = 1; //1 Reserved for item status update
            $columnArray['security_id'] = $_SESSION['access_user_id'];
            $columnArray['role_id'] = '0';
            $columnArray['log_item_sequence'] = $SequenceID++;
            $columnArray['log_text'] = "New Ticket Source: " . $_POST['custom_field_20'];
            $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        }
        if ($_POST['custom_field_47'] != $_POST['oldDSAT']) {    // Edited by Hassan& Zaki as fix on 22-11-2012
            $columnArray['id'] = NULL;
            $columnArray['item_id'] = $itemID;
            $columnArray['create_date'] = time();
            $columnArray['item_identifier'] = 1; //1 Reserved for item status update
            $columnArray['security_id'] = $_SESSION['access_user_id'];
            $columnArray['role_id'] = '0';
            $columnArray['log_item_sequence'] = $SequenceID++;
            $columnArray['log_text'] = "Ticket DSAT? " . $_POST['custom_field_47'];
            if ($_POST['custom_field_47'] == '0') {
                $columnArray['log_text'] = "Ticket DSAT? " . 'No';
            } else {
                $columnArray['log_text'] = "Ticket DSAT? " . 'Yes';
            }

            $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL); //die($sql);
        }
        if ($ticket_secondary_mobile != $ticket_old_secondary_mobile) {    // Edited by Hassan& Zaki as fix on 22-11-2012
            $columnArray['id'] = NULL;
            $columnArray['item_id'] = $itemID;
            $columnArray['create_date'] = time();
            $columnArray['item_identifier'] = 1; //1 Reserved for item status update
            $columnArray['security_id'] = $_SESSION['access_user_id'];
            $columnArray['role_id'] = '0';
            $columnArray['log_item_sequence'] = $SequenceID++;
            $columnArray['log_text'] = "New Secondary Mobile: " . $ticket_secondary_mobile;
            $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL); //die($sql);
        }
        if ($_POST['custom_field_62'] != '') {
            if ($_POST['custom_field_62'] != $_POST['old_iu_sla']) {    // Edited by Hassan& Zaki as fix on 22-11-2012
                $columnArray['id'] = NULL;
                $columnArray['item_id'] = $itemID;
                $columnArray['create_date'] = time();
                $columnArray['item_identifier'] = 1; //1 Reserved for item status update
                $columnArray['security_id'] = $_SESSION['access_user_id'];
                $columnArray['role_id'] = '0';
                $columnArray['log_item_sequence'] = $SequenceID++;
                $columnArray['log_text'] = "IU SLA is " . $_POST['custom_field_62'] . " Days";
                $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
                DB::query($sql, DSN, OOZ_SET_SHOW_SQL); //die($sql);
            }
        }
        //CR#25543
        if ($_POST['custom_field_64'] != '' && $_POST['custom_field_64'] != $_POST['old_scheduled_date'] && $_GET['update_ticket_ws'] != TRUE) {
            $group_select_sql = "select groups From aims_group_members WHERE user_id = " . $_SESSION['access_user_id'];
            $result_of_group_selection = DB::query($group_select_sql, DSN, OOZ_SET_SHOW_SQL);
            $user_groups = DB::fetchArray($result_of_group_selection);
            $user_group_array = explode('}-{', $user_groups['groups']);

            //scheduled date is editable for Maintenance Visits pool only
            if (in_array(40, $user_group_array)) {
                $columnArray['id'] = NULL;
                $columnArray['item_id'] = $itemID;
                $columnArray['create_date'] = time();
                $columnArray['item_identifier'] = 1; //1 Reserved for item status update
                $columnArray['security_id'] = $_SESSION['access_user_id'];
                $columnArray['role_id'] = '0';
                $columnArray['log_item_sequence'] = $SequenceID++;
                $columnArray['log_text'] = "Scheduled Date: " . $_POST['custom_field_64'];
                $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
                DB::query($sql, DSN, OOZ_SET_SHOW_SQL); //die($sql);
                $_POST['custom_field_64'] = strtotime($_POST['custom_field_64']);
            } else {
                unset($_POST['custom_field_64']);
            }
        }

        unset($_POST['oldIsbusiness']);
        unset($_POST['oldonCall']);
        unset($_POST['oldProblem']);
        unset($_POST['oldOwner']);
        unset($_POST['oldGroup']);
        unset($_POST['olditem_title']);
        unset($_POST['oldCPE']);
        unset($_POST['oldDSAT']);
        unset($_POST['old_secondary_mobile']);
        unset($_POST['old_iu_sla']);
        unset($_POST['oldCalledCustomer']);
        unset($_POST['oldSmsSent']);
        $oldNeedFollowUp = $_POST['oldNeedFollowUp'];
        unset($_POST['oldNeedFollowUp']);
        //($_POST['custom_field_14'] == 'No') ? $_POST['custom_field_14'] = '0' : (($_POST['custom_field_14'] == 'Yes') ? $_POST['custom_field_14'] = '1': $_POST['custom_field_14'] = '2' );
        //CR#25543
        unset($_POST['old_scheduled_date']);

        unset($_POST['oldTicketSource']);
        if ($_POST['custom_field_52'] === '') {
            unset($_POST['custom_field_52']);
        }if ($_POST['custom_field_47'] === '') {
            unset($_POST['custom_field_47']);
        }

        if (isset($_POST['need_follow_up'])) {
            $need_follow_up = $_POST['need_follow_up'];
            unset($_POST['need_follow_up']);
        } else {
            unset($_POST['custom_field_35']);
        }

        // Start UPDATE aims_tickets_followup
        $followup_date = strtotime($_POST['custom_field_35']);
        $oldNeedFollowUp = strtotime($oldNeedFollowUp);
        if (!empty($need_follow_up)) {
            if (empty($oldNeedFollowUp) OR $oldNeedFollowUp != $followup_date) {
                $col_array = array(
                    'ticket_id' => $itemID,
                    'group_id' => $_POST['group_security'],
                    'planned_date' => $followup_date,
                    'created_by' => $_SESSION['access_user_id'],
                    'created_at' => time()
                );
                $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'tickets_followup', $col_array);
                DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            }
        } elseif (!empty($oldNeedFollowUp) && empty($need_follow_up)) {
            $age_date = $oldNeedFollowUp - time();
            $col_array = array(
                'actual_date' => time(),
                'age_date' => $age_date,
                'active' => '0',
                'updated_by' => $_SESSION['access_user_id'],
                'updated_at' => time()
            );
            if ($age_date > 0) {
                $col_array['exceed_sla'] = '0';
                $log_exceed = '';
            } else {
                $col_array['exceed_sla'] = '1';
                $log_exceed = ' And Ticket Exceeded Follow up Time ';
            }
            $condition_followup = "WHERE ticket_id = '$itemID' && active = '1'";
            $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'tickets_followup', $col_array, $condition_followup);
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            $_POST['custom_field_35'] = '';

            // Insert into Log table
            $columnArray['id'] = NULL;
            $columnArray['item_id'] = $itemID;
            $columnArray['create_date'] = time();
            $columnArray['item_identifier'] = 1; //1 Reserved for item status update
            $columnArray['security_id'] = $_SESSION['access_user_id'];
            $columnArray['role_id'] = '0';
            $columnArray['log_item_sequence'] = $SequenceID++;
            $columnArray['log_text'] = "Ticket Follow up Actual Date : " . date('Y-m-d H:i:s', time()) . $log_exceed;
            $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        }
        // End UPDATE aims_tickets_followup
        //echo "<pre>";print_r($_POST);echo "</pre>";die;
        //unset($_POST['custom_field_54']);
        unset($_POST['status']);
        if ($_POST['custom_field_54'] == '0') {
            unset($_POST['custom_field_54']);
        } else {
            $_POST['custom_field_54'] = $ticket_secondary_mobile;
        }
        $condition = "WHERE item_id='$itemID'";
        $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $_POST, $condition);

        //echo die('group_security='.$_POST['group_security'].' Platform='.$_POST['custom_field_19'].' '.$_POST['custom_field_18'].'  '.$_POST['custom_field_3']);
        DB::query($sql, DSN, OOZ_SET_SHOW_SQL);


        //set SLA
        $columnArray = array('*');
        $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        $row = DB::fetchArray($result);
        setSLATime($itemID, $row['custom_field_25'], $row['custom_field_19'], $row['group_security'], $row['custom_field_3'], $row['custom_field_31']);
        //end SLA
        // Check and create ticket on FCC when ticket transfered on TTS
        /*
          $problem_types_fcc = array('Data Down', 'Data and Voice Down', 'Voice Down', 'BLQ','Physical Instability', 'Wrong Card and Port', 'Voice Overlapping', 'Cross Connection', 'Change Frame');
          if($_POST['group_security'] == 20 && $_POST['custom_field_19'] == 'ADSL' && in_array($_POST['custom_field_18'], $problem_types_fcc) && ($_POST['custom_field_3'] == 'Open' OR $_POST['custom_field_3'] == 'In Progress'))
          {
          $sql_get_pop_id = "SELECT POPId from aims_Pops_Zone WHERE POPName = '".$_POST['custom_field_31']."'";
          $pop_id_res = DB::query($sql_get_pop_id, DSN, OOZ_SET_SHOW_SQL);
          $row_pop_id = DB::fetchArray($pop_id_res);
          $pop_id = $row_pop_id['POPId'];
          Render::create_fcc_ticket($_POST['areacode'], $_POST['custom_field_25'], $itemID, $_POST['custom_field_42'], $_POST['custom_field_18'], $_POST['custom_field_37'], $pop_id, $_POST['custom_field_50']);
          } */
        /* else
          {
          if($_POST['custom_field_19'] == 'ADSL')
          {
          //echo die('group_security='.$_POST['group_security'].' Platform='.$_POST['custom_field_19'].' '.$_POST['custom_field_18'].'  '.$_POST['custom_field_3']);
          $FCCLastTransferTime=72;  // last time ticket has returned from FCC in hours
          if($FCCLastTransferTime<73) // fake value to check on it
          {
          Render::close_fcc_ticket($itemID,0);
          }
          else
          {
          Render::interrupt_fcc_ticket($itemID,0);
          }
          }
          } */

        $logEntry = (OOZ_SET_LOG_ENTRY == 'yes') ? '&log_entry=yes' : '';
        if ($_POST['item_title'] != '') {
            $html = Render::showResponse(OOZ_TXT_263, Render::url(OOZ_MAN_BASE_URL . '&option=my_items&item_id=' . $itemID . $logEntry, OOZ_TXT_262, 'URL'));
        } else {
            $html = Render::showResponse(OOZ_TXT_272, Render::url(OOZ_MAN_BASE_URL . '&option=show_item&item_id=' . $itemID . $logEntry, OOZ_TXT_262, 'URL'));
        }

        if ($_GET['update_ticket_ws'] != TRUE) {
            define('OOZ_HEADING', Render::languageAlias('OOZ_LA_48', 'OOZ_TXT_48'));
            define('OOZ_BODY', $html);
            header("Location: index.php?controller=item_management_main&subcontroller=item_management_manage&option=show_item&item_id=$itemID&log_entry=yes&attachments=yes");
            Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
            exit();
        }
    }
}

/**
 * Creates form for adding new log entry and displays existing log.
 *
 * @param integer $itemID Item ID
 */
function newLogEntry($itemID) {
    // Create form
    $html = Render::startForm(OOZ_MAN_BASE_URL . '&option=add_log_entry', 'POST', 'newLogEntry');
    $showLog = (OOZ_SET_LOG_ENTRY == 'yes') ? '&log_entry=yes' : '';
    $attachments = (OOZ_SET_ATTACHMENTS == 'yes') ? '&attachments=yes' : '';
//    $url = Render::url(OOZ_MAN_BASE_URL . '&option=show_item&item_id=' . $itemID . $showLog.$attachments, OOZ_TXT_385, 'URL');
    $url = Render::url('new/index.php/tickets/edit_ticket?ticket_id=' . $itemID, OOZ_TXT_385, 'URL');
    $tableRows = Render::tableData('2', '', array('left'), '', 'tdcHeading', array(Render::languageAlias('OOZ_LA_244', 'OOZ_TXT_244') . ' - ' . $url), 'row');
    $logField = Render::textArea('log_entry', '', '10', '100', 'formField');
    $tableRows .= Render::tableData('', '', 'left', '', 'tdc1', array($logField), 'row');
    $roleIDs = array(2, 3, 4, 5);
    $roleNames = array(OOZ_TXT_192, OOZ_TXT_193, OOZ_TXT_194, OOZ_TXT_303);
    $logField = Render::menu('role_id', $roleIDs, $roleNames, 5, 'formField') . ' - ' . OOZ_TXT_470;
    $tableRows .= Render::tableData('', '', array('left'), '', 'tdc1', array('<strong>' . OOZ_TXT_469 . '</strong>: ' . $logField), 'row');
    $html .= Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
    $html .= Render::hiddenField('item_id', $itemID);
    $buttonArray[] = Render::formButton('submit', 'submit_button', OOZ_TXT_74, 'formButton');
    $buttonArray[] = Render::formButton('reset', 'reset', OOZ_TXT_75, 'formButton');
    $html .= Render::endFormButtons($buttonArray, '1', '2');
    $html .= showItemLog($itemID);
    define('OOZ_BODY', $html);
    define('OOZ_HEADING', Render::languageAlias('OOZ_LA_243', 'OOZ_TXT_243'));
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

/**
 * Adds the log entry to the database.
 *
 * @param integer $itemID Item ID
 */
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
    // Add log entry
    //$columnArray['id'] = $LogID;
    $columnArray['id'] = NULL;
    $columnArray['item_id'] = $itemID;
    $columnArray['create_date'] = time();
    $columnArray['item_identifier'] = 0; //0 Reserved for item log update
    $columnArray['log_item_sequence'] = $SequenceID;
    if ($_POST['log_entry'] == null) {
        $columnArray['log_text'] = "SMS has been Sent";
    } else {
        $columnArray['log_text'] = addslashes($_POST['log_entry']) . "--$itemID--";
    }
    $columnArray['security_id'] = $_SESSION['access_user_id'];
    $columnArray['role_id'] = addslashes($_POST['role_id']);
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
    $condition = "WHERE item_id = '" . addslashes($itemID) . "'";
    $itemColumnArray['core_log_updated'] = $columnArray['create_date'];
    $itemColumnArray['lastLogId'] = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'id', $condition);
    $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $itemColumnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);



    if ($executeAction == true) {
        // Execute actions
        Actions::executeAction($itemID, 'log_entry', false);
    }
    if ($showInformation == true) {
        $html = Render::showResponse(OOZ_TXT_248, Render::url(OOZ_MAN_BASE_URL . '&option=my_items&item_id=' . $itemID, OOZ_TXT_262, 'URL'));
        define('OOZ_HEADING', Render::languageAlias('OOZ_LA_243', 'OOZ_TXT_243'));
        define('OOZ_BODY', $html);
        Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGGE, OOZ_SET_THEME, OOZ_SET_CACHED);
    }
}

/**
 * Shows the selected items log
 *
 * @param integer $itemID Item ID
 * @return Return the log in html format
 */
function showItemLog($itemID) {
    define('OOZ_HEADING', OOZ_TXT_640);
    $tableRows = '';
    // to get the creator
    $sql_ = "SELECT u.user_name , t.create_date from aims_users u INNER JOIN aims_items as t ON u.user_id = t.creator_security
            WHERE t.item_id = '" . $itemID . "'";
    $resultUser = DB::query($sql_, DSN, OOZ_SET_SHOW_SQL);
    $rowUser = DB::fetchArray($resultUser);
    //first row to view creation date
    //get user groups
    $sqlGr = "SELECT groups FROM aims_group_members gm LEFT JOIN aims_items as t ON t.creator_security = gm.user_id WHERE t.item_id = '" . $itemID . "'";
    $resultGr = DB::query($sqlGr, DSN, OOZ_SET_SHOW_SQL);
    $rows = DB::fetchArray($resultGr);
    $groupArray = str_replace('}-{', ',', $rows['groups']);
    $groupItemArray[0] = '-';
    if ($groupArray != '') {
        $sql = "SELECT group_name FROM " . OOZ_SET_TABLE_PREFIX . "groups WHERE group_id in (" . substr(substr($groupArray, 1), 0, -1) . ")";
        if (DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL)) {
            $groupItemArray = DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL);
        }
    }

    $heading = date(OOZ_SET_DATE_FORMAT, $rowUser['create_date']) . ' ' . OOZ_TXT_260 . ' ' . $rowUser['user_name'] . ' group of (' . implode(',', $groupItemArray) . ') :';
    $tableRows .= Render::tableData('', '', 'left', 'trc1', '', array($heading), 'row', $styleAdvanceUser, 'log_items');
    $text = OOZ_TXT_641 . ' :' . $rowUser['user_name'];
    $tableRows .= Render::tableData('', '', 'left', 'trc2', '', array($text), 'row', $styleAdvanceUser, 'log_items');
    // to get all logs
    $sql = "select l.create_date as log_date,l.log_text,l.security_id,l.status_text,l.support_group,l.supporter_text ,l.priority_text,l.sla_text , u.user_name
           from aims_core_log as l left JOIN aims_users as u ON l.security_id = u.user_id
           WHERE l.item_id = '" . $itemID . "' ORDER BY l.create_date ASC";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);

    //while to get all logs
    while ($row = DB::fetchArray($result)) {
        $groupItemArray[0] = '-';
        $sqlGr = "SELECT groups FROM aims_group_members where user_id='" . $row['security_id'] . "' ";
        $resultGr = DB::query($sqlGr, DSN, OOZ_SET_SHOW_SQL);
        $rows = DB::fetchArray($resultGr);
        $groupArray = str_replace('}-{', ',', $rows['groups']);
        if ($groupArray != '') {
            $sql = "SELECT group_name FROM " . OOZ_SET_TABLE_PREFIX . "groups WHERE group_id in (" . substr(substr($groupArray, 1), 0, -1) . ")";
            if (DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL)) {
                $groupItemArray = DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL);
            }
        }

        if ($row['log_text'] != '') {
            $heading = date(OOZ_SET_DATE_FORMAT, $row['log_date']) . ' ' . OOZ_TXT_260 . ' ' . $row['user_name'] . ' group of (' . implode(',', $groupItemArray) . '): ';
            $tableRows .= Render::tableData('', '', 'left', 'trc1', '', array($heading), 'row', $styleAdvanceUser, 'log_items');
            $text = OOZ_TXT_642 . ' :' . $row['log_text'];
            $tableRows .= Render::tableData('', '', 'left', 'trc2', '', array($text), 'row', $styleAdvanceUser, 'log_items');
        }
        if ($row['status_text'] != '') {
            $heading = date(OOZ_SET_DATE_FORMAT, $row['log_date']) . ' ' . OOZ_TXT_260 . ' ' . $row['user_name'] . ' group of (' . implode(',', $groupItemArray) . '): ';
            $tableRows .= Render::tableData('', '', 'left', 'trc1', '', array($heading), 'row', $styleAdvanceUser, 'log_items');
            $text = OOZ_TXT_644 . ' :' . $row['status_text'];
            $tableRows .= Render::tableData('', '', 'left', 'trc2', '', array($text), 'row', $styleAdvanceUser, 'log_items');
        }
        if ($row['support_group'] != '') {
            $heading = date(OOZ_SET_DATE_FORMAT, $row['log_date']) . ' ' . OOZ_TXT_260 . ' ' . $row['user_name'] . ' group of (' . implode(',', $groupItemArray) . '): ';
            $tableRows .= Render::tableData('', '', 'left', 'trc1', '', array($heading), 'row', $styleAdvanceUser, 'log_items');
            $text = OOZ_TXT_643 . ' :' . $row['support_group'];
            $tableRows .= Render::tableData('', '', 'left', 'trc2', '', array($text), 'row', $styleAdvanceUser, 'log_items');
        }
        if ($row['supporter_text'] != '') {
            $heading = date(OOZ_SET_DATE_FORMAT, $row['log_date']) . ' ' . OOZ_TXT_260 . ' ' . $row['user_name'] . ' group of (' . implode(',', $groupItemArray) . '): ';
            $tableRows .= Render::tableData('', '', 'left', 'trc1', '', array($heading), 'row', $styleAdvanceUser, 'log_items');
            $text = OOZ_TXT_643 . ' :' . $row['supporter_text'];
            $tableRows .= Render::tableData('', '', 'left', 'trc2', '', array($text), 'row', $styleAdvanceUser, 'log_items');
        }
        if ($row['priority_text'] != '') {
            $heading = date(OOZ_SET_DATE_FORMAT, $row['log_date']) . ' ' . OOZ_TXT_260 . ' ' . $row['user_name'] . ' group of (' . implode(',', $groupItemArray) . '): ';
            $tableRows .= Render::tableData('', '', 'left', 'trc1', '', array($heading), 'row', $styleAdvanceUser, 'log_items');
            $text = OOZ_TXT_645 . ' :' . $row['priority_text'];
            $tableRows .= Render::tableData('', '', 'left', 'trc2', '', array($text), 'row', $styleAdvanceUser, 'log_items');
        }
        if ($row['sla_text'] != '') {
            $heading = date(OOZ_SET_DATE_FORMAT, $row['log_date']) . ': ';
            $tableRows .= Render::tableData('', '', 'left', 'trc1', '', array($heading), 'row', $styleAdvanceUser, 'log_items');
            $text = $row['sla_text'];
            $tableRows .= Render::tableData('', '', 'left', 'trc2', '', array($text), 'row', $styleAdvanceUser, 'log_items');
        }
    }

    $html = Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
    return $html;
}

function showCustomFields() {
    // Get custom fields from database
    $columnArray = array('custom_field_id', 'custom_field_name');
    $condition = ' ORDER BY custom_field_name ASC';
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_fields', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    // Build list based on the defined amount of custom field lists to display
    for ($a = 0; $a < OOZ_SET_CUSTOM_FIELDS_IN_SEARCH; $a++) {
        // Set the selected option to 'All item definitions'
        $listValues[0] = '';
        $listDisplayValues[0] = OOZ_TXT_108;
        $i = 1;
        while ($row = DB::fetchArray($result)) {
            $listValues[$i] = $row[0];
            $listDisplayValues[$i] = $row[1];
            $i++;
        }
        // Create the list box
        $customFieldList = Render::menu('custom_field_' . $a, $listValues, $listDisplayValues, OOZ_TXT_108, 'formField');
        $customFieldTextBox = Render::textBox('custom_field_value_' . $a, '', '30', 'formField');
        $andOrDisplayValues = array(OOZ_TXT_109, OOZ_TXT_110);
        $andOr = array('AND', 'OR');
        $operatorValues = array('=', 'LIKE', '<>', '>', '<');
        $operatorDisplayValues = array(OOZ_TXT_111, OOZ_TXT_112, OOZ_TXT_318, OOZ_TXT_364, OOZ_TXT_365);
        $customFieldAndOr = Render::menu('custom_field_andor_' . $a, $andOr, $andOrDisplayValues, 'AND', 'formField');
        $customFieldOperator = Render::menu('custom_field_operator_' . $a, $operatorValues, $operatorDisplayValues, '=', 'formField');
        $html .= Render::tableData('', array('30%', '40%', '30%'), array('right', 'left', 'left'), '', 'tdc1', array($customFieldList, $customFieldOperator . '&nbsp;' . $customFieldTextBox, $customFieldAndOr), 'row');
    } // for
    $html .= Render::hiddenField('custom_field_count', $a);
    return $html;
}

function showUsers() {
    // Grab data from database
    $sql = "select user_id, user_name FROM " . OOZ_SET_TABLE_PREFIX . "users ORDER BY user_name";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    // Set the selected option to 'All item definitions'
    $listValues[0] = '';
    $listDisplayValues[0] = OOZ_TXT_105;
    $i = 1;
    while ($row = DB::fetchArray($result)) {
        $listValues[$i] = $row[0];
        $listDisplayValues[$i] = $row[1];
        $i++;
    }
    // Create the list box
    return Render::menu('user_security', $listValues, $listDisplayValues, '', 'formField');
}

function showSecurityGroups() {
    // Get security groups from database
    $columnArray = array('group_id', 'group_name');
    $condition = 'ORDER BY group_name';
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    // Set the selected option to 'All item definitions'
    $listValues[0] = '';
    $listDisplayValues[0] = OOZ_TXT_104;
    $i = 1;
    while ($row = DB::fetchArray($result)) {
        $listValues[$i] = $row[0];
        $listDisplayValues[$i] = $row[1];
        $i++;
    }
    // Create the list box
    return Render::menu('security_groups', $listValues, $listDisplayValues, '', 'formField');
}

function showItemTypeMenu($filterArray = '', $showAll = false) {
    // Get all item item definitions from database
    $columnArray = array('item_type_id', 'item_type_name');
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'item_types', $columnArray);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    // Set the selected option to 'All item definitions'
    $i = 0;
    if ($showAll == true) {
        $listValues[0] = '';
        $listDisplayValues[0] = OOZ_TXT_100;
        $i = 1;
    }
    $a = 0;
    // Display all item types or only a subset based on the filter array
    while ($row = DB::fetchArray($result)) {
        if ($filterArray != '') {
            if (trim($filterArray[$a]) == $row[1]) {
                $listValues[$i] = $row[0];
                $listDisplayValues[$i] = $row[1];
            }
        } else {
            $listValues[$i] = $row[0];
            $listDisplayValues[$i] = $row[1];
        }
        $a++;
        $i++;
    }
    // Create the list box
    return Render::menu('item_type_id', $listValues, $listDisplayValues, '', 'formField');
}

/**
 * deleteLog()
 *
 * Deletes the selected log item.
 */
function deleteLog($itemID, $logItemSequence) {
    // Setup log sql and execute query
    $condition = "WHERE item_id='" . $itemID . "' AND log_item_sequence='" . $logItemSequence . "'";
    $sql = DB::sqlDelete(OOZ_SET_TABLE_PREFIX . 'core_log', $condition);
    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    newLogEntry($itemID);
}

function showSecurityAssignment($itemID) {
    $html = Render::startForm(OOZ_MAN_BASE_URL . '&option=update_security&item_id=' . $itemID, 'POST', 'updateSecurity');
    $tableRows = Render::tableData('', '', '', '', 'tdcHeading', array(OOZ_TXT_150, OOZ_TXT_153, OOZ_TXT_240), 'row');
    // Build membership array
    $sql = "SELECT group_security FROM " . OOZ_SET_TABLE_PREFIX . "items WHERE item_id = '$itemID'";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    $groupArray = explode('}-{', $row['group_security']);
    // Build group information
    $sql = "SELECT group_id, group_name, description FROM " . OOZ_SET_TABLE_PREFIX . "groups";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    while ($row = DB::fetchArray($result)) {
        $groupFields[] = '<strong>' . $row['group_name'] . '</strong>';
        $groupFields[] = $row['description'];
        // Set checkbox to ticked if the custom field is a assigned to the item type
        // Note as array_search return the key we have set the key to the custom_field_id
        if (in_array($row['group_id'], $groupArray)) {
            $groupFields[] = Render::checkBox($row['group_id'], $row['group_id'], $row['group_id'], 'formField');
        } else {
            $groupFields[] = Render::checkBox($row['group_id'], $row['group_id'], '', 'formField');
        }
        $tableRows .= Render::tableData('', '', '', '', 'tdc1', $groupFields, 'row');
        unset($groupFields);
    }
    $buttonArray[] = Render::formButton('submit', 'submit_button', OOZ_TXT_74, 'formButton');
    $buttonArray[] = Render::formButton('reset', 'reset', OOZ_TXT_75, 'formButton');
    $endForm = Render::endFormButtons($buttonArray);
    $tableRows .= Render::tableData('', '', '', '', 'tdc1', array($endForm), 'row');
    $html .= Render::table('95%', '0', '0', '0', 'tableIndent', $tableRows);

    define('OOZ_HEADING', OOZ_TXT_322);
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function updateSecurityAssignment($itemID) {

    // Remove unwanted POST variables
    unset($_POST['submit_button'], $_POST['reset']);
    // Create a delimited string from selected groups
    $i = 0;
    $maint_gp = '';
    foreach ($_POST as $fieldValue) {
        if ($fieldValue == '40') {
            $maint_gp = $fieldValue;
        }
        if ($i == 0) {
            $groups = '}-{' . $fieldValue . '}-{';
        } else {
            $groups .= $fieldValue . '}-{';
        }
        $i++;
    }
    $columnArray['group_security'] = $groups;
    // Set condition
    $condition = "WHERE item_id = '$itemID'";
    // Updates form field values into row
    $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    //end
    $html = Render::showResponse(OOZ_TXT_320, Render::url(OOZ_MAN_BASE_URL . '&option=my_items&item_id=' . $itemID, OOZ_TXT_353, 'URL'));
    define('OOZ_BODY', $html);
    define('OOZ_HEADING', OOZ_TXT_360);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
    header("Location: ./index.php?controller=item_management_main&subcontroller=item_management_manage&option");
    exit();
}

function showMyGroupItems($userID, $itemID = '') {
    // Get all items by user assignment
    $sql = "SELECT item_id FROM " . OOZ_SET_TABLE_PREFIX . "items WHERE user_security = '" . $_SESSION['access_user_id'] . "' and custom_field_3 <> 'Closed' order by item_id desc ";
    $exportCondition = " user_security = '" . $_SESSION['access_user_id'] . "'";
    if (DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL)) {
        $userItemArray = DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL);
    }
    // Get all items by group assignment
    $sql = "SELECT groups FROM " . OOZ_SET_TABLE_PREFIX . "group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "'";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    $groupArray = explode('}-{', $row['groups']);
    foreach ($groupArray as $group) {
        if ($group != "") {
            $limit = ' LIMIT 50';
            $sql = "SELECT item_id FROM " . OOZ_SET_TABLE_PREFIX . "items WHERE group_security ='" . $group . "' and custom_field_3 <>'Closed' order by item_id desc " . $limit;
            $exportCondition .= " or group_security ='" . $group . "'";
            if (DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL)) {
                $groupItemArray = DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL);
            }
        }
    }
    if (!is_array(@$userItemArray)) {
        $userItemArray[] = '';
    }
    if (!is_array(@$groupItemArray)) {
        $groupItemArray[] = '';
    }
    $userItemArray = array_unique(array_merge($groupItemArray, $userItemArray));


    $columnArray = array('item_id', 'FROM_UNIXTIME(create_date) ', 'item_title', 'custom_field_3', 'custom_field_19', 'custom_field_31', 'custom_field_25', 'custom_field_18');
    $exportTitleArray = array('ID', 'Date Created', 'Ticket Title', 'status', 'Product', 'Exchange', 'ADSL Phone', 'Category');
    $exportCondition = " where (" . $exportCondition . ") and  custom_field_3 <>'Closed' order by item_id desc " . $limit;
    $exportsql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $exportCondition);
    $_SESSION['SQL'] = $exportsql;
    $_SESSION['exportTitle'] = $exportTitleArray;

    showItems($userItemArray, $itemID, 'item_id DESC');
}

function showMyItems($userID, $itemID = '') {
    // Get all items by user assignment
    $sql = "SELECT item_id FROM " . OOZ_SET_TABLE_PREFIX . "items WHERE user_security = '" . $_SESSION['access_user_id'] . "' and custom_field_3 <> 'Closed' order by item_id desc ";
    $exportCondition = " user_security = '" . $_SESSION['access_user_id'] . "'";
    if (DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL)) {
        $userItemArray = DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL);
    }
    $columnArray = array('item_id', 'FROM_UNIXTIME(create_date) ', 'item_title', 'custom_field_3', 'custom_field_19', 'custom_field_31', 'custom_field_25', 'custom_field_18');
    $exportTitleArray = array('ID', 'Date Created', 'Ticket Title', 'status', 'Product', 'Exchange', 'ADSL Phone', 'Category');
    $exportCondition = " where (" . $exportCondition . ") and  custom_field_3 <>'Closed' order by item_id desc";
    $exportsql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $exportCondition);
    $_SESSION['SQL'] = $exportsql;
    $_SESSION['exportTitle'] = $exportTitleArray;

    showItems($userItemArray, $itemID, 'item_id DESC');
}

function addAttachment($itemID, $showAttachments = true) {
    /// CR# 12201
    $columnArrayClosed = array('custom_field_3');
    $conditionClosed = " WHERE item_id='" . $_GET['item_id'] . "'";
    $sqlClosed = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArrayClosed, $conditionClosed);
    $resultClosed = DB::query($sqlClosed, DSN, OOZ_SET_SHOW_SQL);
    $rowClosed = DB::fetchArray($resultClosed);
    if ($rowClosed['custom_field_3'] == 'Closed')
        header('Location: index.php');
    //// End of CR# 12201
    // Upload the attachment
    $fileArray = File::uploadItemAttachment(OOZ_SET_MAX_ATTACHMENT, 'attachment', time(), OOZ_SET_ATTACHMENTS_PATH);
    // Add attachment
    $columnArray['id'] = DB::newID(OOZ_SET_TABLE_PREFIX . 'item_attachments', 'id'); //get new id value;
    $columnArray['item_id'] = $itemID;
    $columnArray['create_date'] = time();
    $columnArray['file_name'] = $fileArray['time_name'];
    $columnArray['file_type'] = $fileArray['type'];
    $columnArray['file_size'] = $fileArray['size'];
    $columnArray['added_by'] = $_SESSION['access_user_id'];
    // Insert into attachment table
    $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'item_attachments', $columnArray);
    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    updateAttachment($itemID, $fileArray['name']);
    if ($showAttachments) {
        showAttachments($itemID);
    }
}

function showAttachments($itemID) {
    //Show attachments in table
    /// CR# 12201
    $columnArrayClosed = array('custom_field_3');
    $conditionClosed = " WHERE item_id='" . $_GET['item_id'] . "'";
    $sqlClosed = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArrayClosed, $conditionClosed);
    $resultClosed = DB::query($sqlClosed, DSN, OOZ_SET_SHOW_SQL);
    $rowClosed = DB::fetchArray($resultClosed);
    //// End of CR# 12201
    if ($_SESSION['access_role_id'] <= 2) {
        $headingArray = Array(OOZ_TXT_394, OOZ_TXT_395, OOZ_TXT_396, OOZ_TXT_397, OOZ_TXT_670, OOZ_TXT_198);
    } else {
        $headingArray = Array(OOZ_TXT_394, OOZ_TXT_395, OOZ_TXT_396, OOZ_TXT_397, OOZ_TXT_670);
    }
    $tableRows = Render::tableData('', '', '', 'tdcHeading', '', $headingArray, 'row');
    $sql = "SELECT * FROM " . OOZ_SET_TABLE_PREFIX . "item_attachments WHERE item_id = '$itemID'";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    if (DB::numRows($result) == 0) {
        if ($_SESSION['access_role_id'] <= 2) {
            $tableRows .= Render::tableData('5', '', 'left', 'trc1', '', array(OOZ_TXT_399), 'row');
        } else {
            $tableRows .= Render::tableData('4', '', 'left', 'trc1', '', array(OOZ_TXT_399), 'row');
        }
    } else {
        $i = 0;
        while ($row = DB::fetchArray($result)) {
            if ($row['type'] != 'SSP') { // SSP changes
                $fileNameURL = Render::url(OOZ_MAN_BASE_URL . '&option=download_attachment&id=' . $row['id'], str_replace('_', ' ', substr($row['file_name'], 11)), 'URL');
            } else {
                $fileNameURL = Render::url(OOZ_MAN_BASE_URL . '&option=download_attachment&id=' . $row['id'], $row['file_name'], 'URL');
                //echo 'filexx='.$fileNameURL.'<br/>';
            }
            // CR# 12201
            if ($rowClosed['custom_field_3'] != "Closed")
                $deleteURL = Render::url(OOZ_MAN_BASE_URL . '&option=delete_attachment&item_id=' . $itemID . '&id=' . $row['id'], OOZ_TXT_47, 'URL');
            else
                $deleteURL = '';
            if ($_SESSION['access_role_id'] <= 2) {
                $attachmentArray = array($fileNameURL, $row['file_type'], $row['file_size'] / 1000, date(OOZ_SET_DATE_FORMAT, $row['create_date']), $row['type'], $deleteURL);
            } else {
                $attachmentArray = array($fileNameURL, $row['file_type'], $row['file_size'] / 1000, date(OOZ_SET_DATE_FORMAT, $row['create_date']), $row['type']);
            }
            $class = Render::setOddEvenClass($i, 'trc1', 'trc2');
            $tableRows .= Render::tableData('', '', 'left', $class, '', $attachmentArray, 'row');
            $i++;
        }
    }
    /// CR# 12201
    $html = Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
    if ($rowClosed['custom_field_3'] != "Closed") {
        $html .= Render::startForm(OOZ_MAN_BASE_URL . '&option=add_attachment&item_id=' . $itemID, 'POST', 'addAttachment', '', 'multipart/form-data');
        $tableRows = Render::tableData('2', '', array('left'), '', 'section-title', array('<div><span>' . OOZ_TXT_393 . '</span></div>'), 'row');
        $attachmentField = Render::fileUpload('attachment', OOZ_SET_MAX_ATTACHMENT * 1000000, OOZ_SET_FORM_FIELD_WIDTH, 'formField');
        $tableRows .= Render::tableData('', '', array('left'), '', 'tdc1', array($attachmentField), 'row');
        //$html .= '<br>';
        $html .= Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
        $buttonArray[] = Render::formButton('submit', 'submit_button', OOZ_TXT_74, 'formButton');
        $buttonArray[] = Render::formButton('reset', 'reset', OOZ_TXT_75, 'formButton');
        $html .= Render::endFormButtons($buttonArray, '1', '2');
    }
    /// End of CR# 12201
    $itemURL = Render::url(OOZ_MAN_BASE_URL . '&option=my_items&item_id=' . $itemID, OOZ_TXT_389 . ' - ' . Render::languageAlias('OOZ_LA_398', 'OOZ_TXT_398')
                    . ' ' . $itemID, 'URL');
//    define('OOZ_HEADING', OOZ_TXT_389.' - '.OOZ_TXT_398.' <a href="'.OOZ_MAN_BASE_URL .'&option=show_item&item_id='.$itemID.'&log_entry=yes&attachments=yes">'.$itemID.'</a>');
    define('OOZ_HEADING', OOZ_TXT_389 . ' - ' . OOZ_TXT_398 . ' <a href="new/index.php/tickets/edit_ticket?ticket_id=' . $itemID . '">' . $itemID . '</a>');
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function downloadAttachment($id) {
    // Get attachment information
    $condition = "WHERE id='$id'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'item_attachments', array('*'), $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    if ($row['type'] == 'SSP')
        $fileName = SSP_ATTACHMENTS_PATH . $row['file_name'];
    else
        $fileName = OOZ_SET_ATTACHMENTS_PATH . $row['file_name'];
    // Output to browser after emptying the output buffer
    ob_clean();
    header("Cache-control: private");
    header("Content-Type: $row[file_type]");
    header("Content-Length: $row[file_size]");
    if ($row['type'] == 'SSP')
        header("Content-Disposition: attachment; filename=\"" . $row['file_name'] . "\"");
    else
        header("Content-Disposition: attachment; filename=\"" . substr($row['file_name'], 11) . "\"");
    readfile($fileName);
    exit;
}

function deleteAttachment($id, $itemID) {
    // Delete attachment file
    $condition = "WHERE id='$id'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'item_attachments', array('file_name', 'type'), $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    // Check for dependant items and only delete file if 1 item is associated
    $condition = "WHERE file_name='" . $row['file_name'] . "'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'item_attachments', array('file_name', 'type'), $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    if (DB::numRows($result) == 1) {
        if ($row['type'] == 'SSP')
            unlink(SSP_ATTACHMENTS_PATH . $row['file_name']);
        else
            unlink(OOZ_SET_ATTACHMENTS_PATH . $row['file_name']);
    }
    // Delete entry from attachment table
    $condition = "WHERE id='$id'";
    $sql = DB::sqlDelete(OOZ_SET_TABLE_PREFIX . 'item_attachments', $condition);
    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    showAttachments($itemID);
}

function deleteItem($itemID) {
    // Delete item
    $sql = "DELETE FROM " . OOZ_SET_TABLE_PREFIX . "items WHERE item_id = '$itemID'";
    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    // Delete logs
    $sql = "DELETE FROM " . OOZ_SET_TABLE_PREFIX . "core_log WHERE item_id = '$itemID'";
    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    showMyItems($_SESSION['access_user_id']);
}

function checkStatus($itemID) {
    //get the status from database
    $columnArray = array('custom_field_3', 'custom_field_27', 'custom_field_25', 'custom_field_22', 'custom_field_31', 'group_security', 'custom_field_18');
    $condition = "WHERE item_id = '" . addslashes($itemID) . "'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);

    //any ticket transfer to IU Maintenance or Maintenance Visit with 'Open' Status CR# 21166
    if (($_POST['group_security'] == '20' OR $_POST['group_security'] == '40') && $_POST['custom_field_3'] != 'Open' && $row['group_security'] != $_POST['group_security']) {
        $_POST['custom_field_3'] = 'Open';
    }

    // Check and create ticket on FCC when ticket transfered on TTS
    $problem_types_fcc_open = array('Data Down', 'Data and Voice Down', 'Voice Down', 'Voice Overlapping', 'Cross Connection', 'Change Frame');
    $problem_types_fcc_inprogress = array('BLQ', 'Physical Instability', 'Wrong Card and Port');
    $ftth_problem_types_fcc = array('Data and Voice Down', 'High Attenuation', 'Customer Cable Cut', 'Wrong Card and Port');
    if ($_POST['group_security'] == 433 && $_POST['custom_field_19'] == 'FTTH' && in_array($_POST['custom_field_18'], $ftth_problem_types_fcc) && $_POST['custom_field_3'] == 'Open') {
        if (Render::ftth_check_create_or_reopen_fcc($itemID) == 'reopen') {
            Render::reopen_fcc_ticket($itemID, $_POST['custom_field_19']);
        } else {
            $sql_get_pop_id = "SELECT POPId from aims_Pops_Zone WHERE POPName = '" . $_POST['custom_field_31'] . "'";
            $pop_id_res = DB::query($sql_get_pop_id, DSN, OOZ_SET_SHOW_SQL);
            $row_pop_id = DB::fetchArray($pop_id_res);
            $pop_id = $row_pop_id['POPId'];
            Render::create_fcc_ticket($_POST['areacode'], $_POST['custom_field_25'], $itemID, $_POST['custom_field_42'], $_POST['custom_field_18'], $_POST['custom_field_37'], $pop_id, $_POST['custom_field_50'], 0, $_POST['custom_field_19']);
        }
    } elseif ($_POST['group_security'] == 20 && ($_POST['custom_field_19'] == 'ADSL' OR $_POST['custom_field_19'] == 'VDSL' OR $_POST['custom_field_19'] == 'Wi-Fi') && ((in_array($_POST['custom_field_18'], $problem_types_fcc_open) && $_POST['custom_field_3'] == 'Open') OR (in_array($_POST['custom_field_18'], $problem_types_fcc_inprogress) && $_POST['custom_field_3'] == 'In Progress'))) {
        if ($row['group_security'] == '20' && $row['custom_field_3'] == 'Returned From FCC' && Render::check_create_or_reopen_fcc($itemID) == 'reopen') {
            Render::reopen_fcc_ticket($itemID);
        } else {
            $sql_get_pop_id = "SELECT POPId from aims_Pops_Zone WHERE POPName = '" . $_POST['custom_field_31'] . "'";
            $pop_id_res = DB::query($sql_get_pop_id, DSN, OOZ_SET_SHOW_SQL);
            $row_pop_id = DB::fetchArray($pop_id_res);
            $pop_id = $row_pop_id['POPId'];
            Render::create_fcc_ticket($_POST['areacode'], $_POST['custom_field_25'], $itemID, $_POST['custom_field_42'], $_POST['custom_field_18'], $_POST['custom_field_37'], $pop_id, $_POST['custom_field_50'], 0, $_POST['custom_field_19']);
        }
    }

    // call functions closeFCCTicket or interruptFCCTicket
    if ($row['group_security'] == '20') {
        if ($_POST['custom_field_3'] == 'Closed' || ($row['group_security'] != $_POST['group_security']) || ($_POST['custom_field_18'] != $row['custom_field_18'])) {
            if ($row['custom_field_3'] == 'Pending FCC') {
                // Call interruptFCCTicket
                Render::close_fcc_ticket($itemID, '1');
            } else { //if($row['custom_field_3'] == 'Returned From FCC') {
                // Call closeFCCTicket
                Render::close_fcc_ticket($itemID);
            }
        }
    }

    if ($row['custom_field_3'] != $_POST['custom_field_3'] && $_POST['custom_field_3'] != 'Pending FCC') {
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
        $columnArray['role_id'] = addslashes($_POST['role_id']);
        $columnArray['log_status_sequence'] = $SequenceID;
        $columnArray['status_text'] = $_POST['custom_field_3'];
        $columnArray['log_priority_sequence'] = $log_priority_seq;
        $columnArray['priority_text'] = "";
        $columnArray['log_supportgroup_sequence'] = $log_suppGroup_seq;
        $columnArray['support_group'] = "";
        $columnArray['log_supporter_sequence'] = $log_supporter_seq;
        $columnArray['supporter_text'] = "";
        // Insert into log table
        $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        unset($columnArray);
        if ($_POST['custom_field_3'] == 'Closed') {
            $SequenceoflosedReas = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_item_sequence', $condition);
            //$columnArray['id'] = $LogID+1;
            $columnArray['id'] = NULL;
            $columnArray['item_id'] = $itemID;
            $columnArray['create_date'] = time();
            $columnArray['item_identifier'] = 1; //1 Reserved for item status update
            $columnArray['security_id'] = $_SESSION['access_user_id'];
            $columnArray['role_id'] = '0';
            $columnArray['log_item_sequence'] = $SequenceoflosedReas;
            $columnArray['log_text'] = $_POST['custom_field_48'];

            $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
            DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            /* make log for sub closing reason if set */
            if (isset($_POST['custom_field_63'])) {
                $SequenceoflosedReas = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_item_sequence', $condition);
                //$columnArray['id'] = $LogID+1;
                $columnArray['id'] = NULL;
                $columnArray['item_id'] = $itemID;
                $columnArray['create_date'] = time();
                $columnArray['item_identifier'] = 1; //1 Reserved for item status update
                $columnArray['security_id'] = $_SESSION['access_user_id'];
                $columnArray['role_id'] = '0';
                $columnArray['log_item_sequence'] = $SequenceoflosedReas;
                $columnArray['log_text'] = $_POST['custom_field_63'];

                $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
                DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
            }

            // sending Mail to customer
            $emailSQL = "select emailaddress from smb_contacts con join smb_customers c on con.contactid = c.contactid and c.customerid ='" . $row['custom_field_22'] . "';";
            //echo $emailSQL;
            //$pgdb = pg_Connect( "host=212.103.165.40 port=5432 dbname=Intranet2 user=webuser password=ImagineIt" );
            //$pgdb = pg_Connect( "host=10.11.252.252 port=5432 dbname=TestIntranet user=postgres password=" );
            $pgdb = pg_Connect("host=" . SMBHOST . " port=" . SMBPORT . " dbname=" . SMBDB . " user=" . SMBUSER . " password=" . SMBPASSWORD . "");
            $result = pg_Exec($pgdb, $emailSQL);
            $toarray = pg_fetch_row($result);
            $to = $toarray[0];
            //$to='mohamed.zaki@tedata.net';to disable drop 2 mails

            if ($to) {


                $phoneNumber = $row['custom_field_25'];
                $popName = $row['custom_field_31'];


                if (trim($_POST['custom_field_18']) == 'Browsing' and trim($_POST['custom_field_48']) == 'Suspended Account')
                    $template = "T1.php";
                if (trim($_POST['custom_field_18']) == 'Browsing' and trim($_POST['custom_field_48']) == 'NAS-Port ID')
                    $template = "T1.php";
                if (trim($_POST['custom_field_18']) == 'Browsing' and trim($_POST['custom_field_48']) == 'Solved by NOC')
                    $template = "T1.php";
                if ($_POST['custom_field_18'] == 'Browsing' and trim($_POST['custom_field_48']) == 'Solved By DCU')
                    $template = "T1.php";
                if (trim($_POST['custom_field_18']) == 'CCVIP Data down' and trim($_POST['custom_field_48']) == 'Solved By IU')
                    $template = "T1.php";
                if ($_POST['custom_field_18'] == 'CCVIP Data down' and trim($_POST['custom_field_48']) == 'Solved by maintenance visit')
                    $template = "T1.php";
                if (trim($_POST['custom_field_18']) == 'Cross Connection' and trim($_POST['custom_field_48']) == 'Solved By IU')
                    $template = "T1.php";
                if ($_POST['custom_field_18'] == 'Data and Voice Down' and trim($_POST['custom_field_48']) == 'Solved by maintenance visit')
                    $template = "T1.php";
                if (trim($_POST['custom_field_18']) == 'Data and Voice Down' and trim($_POST['custom_field_48']) == 'Solved By IU')
                    $template = "T1.php";
                /* By Hassan on 15Jul,2012 CR#997
                  if($_POST['custom_field_18']=='Data Unstable' and trim($_POST['custom_field_48'])=='Solved by maintenance visit')
                  $template="T1.php";
                  if(trim($_POST['custom_field_18'])=='Data Unstable' and trim($_POST['custom_field_48'])=='Solved by IU / NOC')
                  $template="T1.php"; */
                if ($_POST['custom_field_18'] == 'Physical Instability' and trim($_POST['custom_field_48']) == 'Solved by maintenance visit')
                    $template = "T1.php";
                if ($_POST['custom_field_18'] == 'Logical Instability' and trim($_POST['custom_field_48']) == 'Solved by maintenance visit')
                    $template = "T1.php";
                if (trim($_POST['custom_field_18']) == 'Physical Instability' and trim($_POST['custom_field_48']) == 'Solved by IU / NOC')
                    $template = "T1.php";
                if (trim($_POST['custom_field_18']) == 'Logical Instability' and trim($_POST['custom_field_48']) == 'Solved by IU / NOC')
                    $template = "T1.php";
                //End of CR#997
                /////////////////////////////////////////////////
                if ($_POST['custom_field_18'] == 'Speed' and trim($_POST['custom_field_48']) == 'Broadhop Profile')
                    $template = "T1.php";
                if (trim($_POST['custom_field_18']) == 'Unable to Obtain IP' and trim($_POST['custom_field_48']) == 'Solved by NOC')
                    $template = "T1.php";
                if ($_POST['custom_field_18'] == 'Unable to Obtain IP' and trim($_POST['custom_field_48']) == 'Solved By IU')
                    $template = "T1.php";
                if (trim($_POST['custom_field_18']) == 'Voice Overlapping' and trim($_POST['custom_field_48']) == 'Solved By IU')
                    $template = "T1.php";
                if ($_POST['custom_field_18'] == 'Wrong Card and Port' and trim($_POST['custom_field_48']) == 'NAS-Port ID')
                    $template = "T1.php";
                if (trim($_POST['custom_field_18']) == 'Wrong Card and Port' and trim($_POST['custom_field_48']) == 'Solved by Installation Operation')
                    $template = "T1.php";
                if ($_POST['custom_field_18'] == 'Wrong Card and Port' and trim($_POST['custom_field_48']) == 'Solved By IU')
                    $template = "T1.php";
                if (trim($_POST['custom_field_18']) == 'CCVIP Data Unstable' and trim($_POST['custom_field_48']) == 'Solved By IU')
                    $template = "T1.php";
                if ($_POST['custom_field_18'] == 'Data Down' and trim($_POST['custom_field_48']) == 'Solved By IU')
                    $template = "T1.php";
                if (trim($_POST['custom_field_18']) == 'Data Down' and trim($_POST['custom_field_48']) == 'Solved by maintenance visit')
                    $template = "T1.php";



                if ($_POST['custom_field_18'] == 'Browsing' and trim($_POST['custom_field_48']) == 'Customer side problem')
                    $template = "T2.php";
                if (trim($_POST['custom_field_18']) == 'Browsing' and trim($_POST['custom_field_48']) == 'Solved')
                    $template = "T2.php";
                if ($_POST['custom_field_18'] == 'CCVIP Data down' and trim($_POST['custom_field_48']) == 'Solved')
                    $template = "T2.php";
                if (trim($_POST['custom_field_18']) == 'CCVIP Data down' and trim($_POST['custom_field_48']) == 'No problem found (after calling the customer)')
                    $template = "T2.php";
                if ($_POST['custom_field_18'] == 'CCVIP Data down' and trim($_POST['custom_field_48']) == 'Customer side problem')
                    $template = "T2.php";
                if (trim($_POST['custom_field_18']) == 'CCVIP Data down' and trim($_POST['custom_field_48']) == 'No problem found (after calling the customer)')
                    $template = "T2.php";
                if ($_POST['custom_field_18'] == 'Cross Connection' and trim($_POST['custom_field_48']) == 'Customer side problem')
                    $template = "T2.php";
                if (trim($_POST['custom_field_18']) == 'Cross Connection' and trim($_POST['custom_field_48']) == 'Solved')
                    $template = "T2.php";
                if ($_POST['custom_field_18'] == 'Cross Connection' and trim($_POST['custom_field_48']) == 'No problem found (after calling the customer)')
                    $template = "T2.php";
                if (trim($_POST['custom_field_18']) == 'Data and Voice Down' and trim($_POST['custom_field_48']) == 'Customer side problem')
                    $template = "T2.php";
                if ($_POST['custom_field_18'] == 'Data and Voice Down' and trim($_POST['custom_field_48']) == 'Solved')
                    $template = "T2.php";
                /* By Hassan on 15Jul,2012 CR#997
                  if(trim($_POST['custom_field_18'])=='Data Unstable' and trim($_POST['custom_field_48'])=='Customer side problem')
                  $template="T2.php";
                  if($_POST['custom_field_18']=='Data Unstable' and trim($_POST['custom_field_48'])=='No problem found')
                  $template="T2.php"; */
                if (trim($_POST['custom_field_18']) == 'Physical Instability' and trim($_POST['custom_field_48']) == 'Customer side problem')
                    $template = "T2.php";
                if (trim($_POST['custom_field_18']) == 'Logical Instability' and trim($_POST['custom_field_48']) == 'Customer side problem')
                    $template = "T2.php";
                if ($_POST['custom_field_18'] == 'Physical Instability' and trim($_POST['custom_field_48']) == 'No problem found')
                    $template = "T2.php";
                if ($_POST['custom_field_18'] == 'Logical Instability' and trim($_POST['custom_field_48']) == 'No problem found')
                    $template = "T2.php";
                //End of CR#997
                /////////////////////////////////////////////////
                if (trim($_POST['custom_field_18']) == 'Family Internet' and trim($_POST['custom_field_48']) == 'Customer side problem')
                    $template = "T2.php";
                if ($_POST['custom_field_18'] == 'Family Internet' and trim($_POST['custom_field_48']) == 'Solved')
                    $template = "T2.php";
                if (trim($_POST['custom_field_18']) == 'Option Pack' and trim($_POST['custom_field_48']) == 'Customer side problem')
                    $template = "T2.php";
                if ($_POST['custom_field_18'] == 'Option Pack' and trim($_POST['custom_field_48']) == 'Solved')
                    $template = "T2.php";
                if (trim($_POST['custom_field_18']) == 'Speed' and trim($_POST['custom_field_48']) == 'Solved')
                    $template = "T2.php";
                if ($_POST['custom_field_18'] == 'Speed' and trim($_POST['custom_field_48']) == 'Customer side problem')
                    $template = "T2.php";
                if (trim($_POST['custom_field_18']) == 'Technical Visit' and trim($_POST['custom_field_48']) == 'Solved')
                    $template = "T2.php";
                if ($_POST['custom_field_18'] == 'Technical Visit' and trim($_POST['custom_field_48']) == 'Customer side problem')
                    $template = "T2.php";
                if (trim($_POST['custom_field_18']) == 'Technical Visit' and trim($_POST['custom_field_48']) == 'No problem found (after calling the customer)')
                    $template = "T2.php";
                if ($_POST['custom_field_18'] == 'Unable to Obtain IP' and trim($_POST['custom_field_48']) == 'CPE problem')
                    $template = "T2.php";
                if (trim($_POST['custom_field_18']) == 'Unable to Obtain IP' and trim($_POST['custom_field_48']) == 'Solved')
                    $template = "T2.php";
                if ($_POST['custom_field_18'] == 'Unable to Obtain IP' and trim($_POST['custom_field_48']) == 'No problem found')
                    $template = "T2.php";
                if (trim($_POST['custom_field_18']) == 'Voice Down' and trim($_POST['custom_field_48']) == 'Solved')
                    $template = "T2.php";
                if ($_POST['custom_field_18'] == 'Voice Down' and trim($_POST['custom_field_48']) == 'Customer side problem')
                    $template = "T2.php";
                if (trim($_POST['custom_field_18']) == 'Voice Overlapping' and trim($_POST['custom_field_48']) == 'No problem found (after calling the customer)')
                    $template = "T2.php";
                if ($_POST['custom_field_18'] == 'Voice Overlapping' and trim($_POST['custom_field_48']) == 'Customer side problem')
                    $template = "T2.php";
                if (trim($_POST['custom_field_18']) == 'Voice Overlapping' and trim($_POST['custom_field_48']) == 'Solved')
                    $template = "T2.php";
                if ($_POST['custom_field_18'] == 'Wireless Problem' and trim($_POST['custom_field_48']) == 'CPE problem')
                    $template = "T2.php";
                if (trim($_POST['custom_field_18']) == 'Wireless Problem' and trim($_POST['custom_field_48']) == 'Solved')
                    $template = "T2.php";
                if ($_POST['custom_field_18'] == 'Wireless Problem' and trim($_POST['custom_field_48']) == 'Customer side problem')
                    $template = "T2.php";
                if (trim($_POST['custom_field_18']) == 'Wrong Card and Port' and trim($_POST['custom_field_48']) == 'No problem found (after calling the customer)')
                    $template = "T2.php";
                if ($_POST['custom_field_18'] == 'Wrong Card and Port' and trim($_POST['custom_field_48']) == 'Solved')
                    $template = "T2.php";
                if (trim($_POST['custom_field_18']) == 'CCVIP Data Unstable' and trim($_POST['custom_field_48']) == 'Solved')
                    $template = "T2.php";
                if ($_POST['custom_field_18'] == 'CPE Configuration' and trim($_POST['custom_field_48']) == 'CPE problem')
                    $template = "T2.php";
                if (trim($_POST['custom_field_18']) == 'CPE Configuration' and trim($_POST['custom_field_48']) == 'Customer side problem')
                    $template = "T2.php";
                if ($_POST['custom_field_18'] == 'CPE Configuration' and trim($_POST['custom_field_48']) == 'Solved')
                    $template = "T2.php";
                if (trim($_POST['custom_field_18']) == 'Data Down' and trim($_POST['custom_field_48']) == 'Solved')
                    $template = "T2.php";
                if ($_POST['custom_field_18'] == 'Data Down' and trim($_POST['custom_field_48']) == 'No problem found (after calling the customer)')
                    $template = "T2.php";
                if (trim($_POST['custom_field_18']) == 'Data Down' and trim($_POST['custom_field_48']) == 'Customer side problem')
                    $template = "T2.php";
                if ($_POST['custom_field_18'] == 'Data Down' and trim($_POST['custom_field_48']) == 'No problem found (after calling the customer)')
                    $template = "T2.php";
                if (trim($_POST['custom_field_18']) == 'Technical Call' and trim($_POST['custom_field_48']) == 'Solved')
                    $template = "T2.php";
                if ($_POST['custom_field_18'] == 'Technical Call' and trim($_POST['custom_field_48']) == 'No problem found (after calling the customer)')
                    $template = "T2.php";


                if (trim($_POST['custom_field_18']) == 'Browsing' and trim($_POST['custom_field_48']) == 'Utilization')
                    $template = "T4.php";
                /* By Hassan on 15Jul,2012 CR#997
                  if($_POST['custom_field_18']=='Data Unstable' and trim($_POST['custom_field_48'])=='Utilization')
                  $template="T4.php"; */
                if ($_POST['custom_field_18'] == 'Physical Instability' and trim($_POST['custom_field_48']) == 'Utilization')
                    $template = "T4.php";
                if ($_POST['custom_field_18'] == 'Logical Instability' and trim($_POST['custom_field_48']) == 'Utilization')
                    $template = "T4.php";
                //End of CR#997
                /////////////////////////////////////////////////
                if (trim($_POST['custom_field_18']) == 'Speed' and trim($_POST['custom_field_48']) == 'Utilization')
                    $template = "T4.php";


                if ($_POST['custom_field_18'] == 'CCVIP Data down' and trim($_POST['custom_field_48']) == 'Replacement')
                    $template = "T6.php";
                if (trim($_POST['custom_field_18']) == 'Data and Voice Down' and trim($_POST['custom_field_48']) == 'Replacement')
                    $template = "T6.php";
                if ($_POST['custom_field_18'] == 'Voice Down' and trim($_POST['custom_field_48']) == 'Replacement')
                    $template = "T6.php";
                if (trim($_POST['custom_field_18']) == 'Voice Overlapping' and trim($_POST['custom_field_48']) == 'Replacement')
                    $template = "T6.php";
                if ($_POST['custom_field_18'] == 'Wrong Card and Port' and trim($_POST['custom_field_48']) == 'Replacement')
                    $template = "T6.php";
                if (trim($_POST['custom_field_18']) == 'Data Down' and trim($_POST['custom_field_48']) == 'Replacement')
                    $template = "T6.php";
                if ($template) {
                    $sqlinsert = "INSERT INTO `mailtemplates` (`id` ,`phone` ,`popName` ,`mailTo` ,`template` )VALUES ( NULL , '" . $phoneNumber . "', '" . $popName . "', '" . $to . "', '" . $template . "');";

                    DB::query($sqlinsert, DSN, OOZ_SET_SHOW_SQL);
                }
            }



            //end disable drop 2
        }


        // Update entry in item table
        $condition = "WHERE item_id = '$itemID'";
        $itemColumnArray['core_log_updated'] = time();
        $itemColumnArray['custom_field_3'] = addslashes($_POST['custom_field_3']);
        $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $itemColumnArray, $condition);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    }
}

function checkPriority($itemID) {

    //get the status from database
    $columnArray = array('custom_field_2');
    $condition = "WHERE item_id = '" . addslashes($itemID) . "'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    if ($row['custom_field_2'] != $_POST['custom_field_2']) {
        unset($columnArray);
        // Get new log id and sequence
        //$LogID = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'id');
        $SequenceID = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_priority_sequence', $condition);
        $log_item_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_item_sequence', $condition);
        $log_status_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_status_sequence', $condition);
        $log_suppGroup_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_supportgroup_sequence', $condition);
        $log_supporter_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_supporter_sequence', $condition);
        // Add log entry
        //$columnArray['id'] = $LogID;
        $columnArray['id'] = NULL;
        $columnArray['item_id'] = $itemID;
        $columnArray['create_date'] = time();
        $columnArray['item_identifier'] = 2; //2 Reserved for item priority update
        $columnArray['log_item_sequence'] = $log_item_seq;
        $columnArray['log_text'] = "";
        $columnArray['security_id'] = $_SESSION['access_user_id'];
        $columnArray['role_id'] = addslashes($_POST['role_id']);
        $columnArray['log_status_sequence'] = $log_status_seq;
        $columnArray['status_text'] = "";
        $columnArray['log_supportgroup_sequence'] = $log_suppGroup_seq;
        $columnArray['support_group'] = "";
        $columnArray['log_supporter_sequence'] = $log_supporter_seq;
        $columnArray['supporter_text'] = "";
        $columnArray['log_priority_sequence'] = $SequenceID;
        $columnArray['priority_text'] = addslashes($_POST['custom_field_2']);

        // Insert into log table
        $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        // Update entry in item table
        $itemColumnArray['core_log_updated'] = $columnArray['create_date'];
        $itemColumnArray['custom_field_2'] = $_POST['custom_field_2'];
        $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $itemColumnArray, $condition);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    }
}

function updateGroup($itemID) {
//get the status from database
    $columnArray = array('group_security', 'custom_field_3', 'custom_field_18', 'custom_field_19', 'custom_field_22', 'custom_field_25', 'custom_field_31', 'custom_field_1', 'custom_field_42', 'item_title');
    $condition = "WHERE item_id = '" . addslashes($itemID) . "'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    if ($row['group_security'] != $_POST['group_security']) {
        unset($columnArray, $condition);
        DB::query("INSERT INTO aims_item_group_transfare (item_id,user_id,fromGroupId,toGroupId,transfareDate,status)
                  VALUES ('" . $itemID . "','" . $_SESSION['access_user_id'] . "', '" . $row['group_security'] . "', '" . $_POST['group_security'] . "', '" . time() . "', '" . $_POST['custom_field_3'] . "')
", DSN, OOZ_SET_SHOW_SQL);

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
        } elseif ($row['group_security'] == '433') {
            if ($_POST['custom_field_19'] == 'FTTH' || ($row['group_security'] != $_POST['group_security'])) {
                Render::close_fcc_ticket($itemID, 0, $_POST['custom_field_19']);
            }
        }

        //CCE integration

        if ($_POST['group_security'] == '49') { //followup
            $headers = 'MIME-Version: 1.0' . "\r\n";
            $headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";
            $headers .= 'From: TTS <TTS@TEDATA.NET>' . "\r\n";
            $message = 'Dear Sir,<br>This is a notification for the ticket "' . $row['item_title'] . '".<br/>Ticket Number :"' . $itemID . '"<br/>Account Number: "' . $row['custom_field_22'] . '"<br/>ADSL Number: "' . $row['custom_field_25'] . '".<br/>Problem: "' . $row['custom_field_18'] . '".<br/>Short Description: "' . $row['custom_field_42'] . '".';

            //'.$row['custom_field_3'].'<br>'.$row['custom_field_19'].'<br>'.$row['custom_field_18'].'<br>'.$row['custom_field_22'].'<br>'.$row['custom_field_25'].'<br>';
            switch ($_POST['custom_field_3']) {
                case 'Open':
                    $email = CCFOpen;
                    break;

                case 'In Progress':
                    $email = CCFProgress;
                    break;

                case 'Waiting for customer':
                    $email = CCFWaitingCustomer;
                    break;
            }
            mail($email, 'TTS Escalation Mail', $message, $headers);
        } elseif ($_POST['group_security'] == '31') {//CC Second Level Support
            $headers = 'MIME-Version: 1.0' . "\r\n";
            $headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";
            $headers .= 'From: TTS <TTS@TEDATA.NET>' . "\r\n";
            $message = 'Dear Sir,<br/>This is a notification for the ticket "' . $row['item_title'] . '".<br/>Ticket Number :"' . $itemID . '"<br/>Account Number: "' . $row['custom_field_22'] . '"<br/>ADSL Number: "' . $row['custom_field_25'] . '".<br/>Problem: "' . $row['custom_field_18'] . '".<br/>Short Description: "' . $row['custom_field_42'] . '".';
            switch ($_POST['custom_field_3']) {
                case 'Open':
                    $email = CCSOpen;
                    break;

                case 'Waiting for response':
                    $email = CCSWaitingResponse;
                    break;

                case 'In Progress':
                    $email = CCSProgress;
                    break;

                case 'call back':
                    $email = CCSCallBack;
                    break;

                case 'Waiting for customer':
                    $email = CCSWaitingCustomer;
                    break;
            }
            mail($email, 'TT Escalation Mail', $message, $headers);
        }
        /* end of DCU integration CR 1774 by MZaki
          elseif($_POST['group_security']=='23') // Data Center Unit- By Hassan on November,1st,2011
          {
          $headers  = 'MIME-Version: 1.0' . "\r\n";
          $headers .= 'Content-type: text/html; charset=utf-8' . "\r\n";
          $headers .= 'From: TTS <TTS@TEDATA.NET>' . "\r\n";
          $subject='TTS #<'.$itemID.'>';
          $message='Ticket Number: '.$itemID.'<br>Status: '.$row['custom_field_3'].'<br>Platform: '.$row['custom_field_19'].'<br>Problem: '.$row['custom_field_18'].'<br>Account Number: '.$row['custom_field_22'].'<br>Product Phone: '.$row['custom_field_25'].'<br>Exchange: '.$row["custom_field_31"].'<br>Description: '.$row['custom_field_42'].'<br>----------------<br>Log:<br>';
          $sql = "SELECT create_date,log_text FROM ".OOZ_SET_TABLE_PREFIX."core_log WHERE item_id = '".$itemID."' ORDER BY create_date ASC";
          $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
          while($row = DB::fetchArray($result)){
          $message .=date('d-m-Y h:i:s A', $row['create_date']).'&nbsp;&nbsp;'.$row['log_text'].'<br>';
          }
          mail(DCUMAIL,$subject, $message,$headers);
          }
         */


        //add in table item transfare //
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
        $condition = "WHERE group_id = '" . $_POST['group_security'] . "'";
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
        // Update entry in item table
        // update as well IUGroup_update_time and IUgroup_update_count log time in the aims_group_update column
        $condition = "WHERE item_id = '" . $itemID . "'";
        if ($_POST['group_security'] != '20' && $row['group_security'] == '20') {
            $columnArray = array('aims_IUgroup_update_count');
            $sql_ = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
            $result = DB::query($sql_, DSN, OOZ_SET_SHOW_SQL);
            $row = DB::fetchArray($result);
            $new_IUlog = $row['aims_IUgroup_update_count'] + 1;
            $itemColumnArray['aims_IUgroup_update_time'] = time();
            $itemColumnArray['aims_IUgroup_update_count'] = $new_IUlog;
        }
        //update aims_MVgroup_update_count if it was maintenance visit group
        if ($_POST['group_security'] != '40' && $row['group_security'] == '40') {
            $columnArray = array('aims_MVgroup_update_count');
            $sql_ = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
            $result = DB::query($sql_, DSN, OOZ_SET_SHOW_SQL);
            $row = DB::fetchArray($result);
            $new_MVlog = $row['aims_MVgroup_update_count'] + 1;
            $itemColumnArray['aims_MVgroup_update_count'] = $new_MVlog;
        }
        $itemColumnArray['core_log_updated'] = time();
        $itemColumnArray['group_security'] = $_POST['group_security'];
        $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $itemColumnArray, $condition);
        DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    }
}

function updateManager($itemID) {
//get the supporter name from database
    $columnArray = array('user_security');
    $condition = "WHERE item_id = '" . addslashes($itemID) . "'";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'items', $columnArray, $condition);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);

    if ($row['user_security'] != $_POST['user_security']) {
        // CR# 2349, Automatic assign ticket to agent, by Hassan
        if ($row['user_security'] != 3) {
            mysql_query("UPDATE aims_users SET assignCounter=assignCounter-1 WHERE user_id=" . $row['user_security']);
            //echo "UPDATE aims_users SET assignCounter=assignCounter-1 WHERE user_id=".$row['user_security'].'<br>';
        }

        if ($_POST['user_security'] != 3) {
            mysql_query("UPDATE aims_users SET assignCounter=assignCounter+1 WHERE user_id=" . $_POST['user_security']);
            //echo "UPDATE aims_users SET assignCounter=assignCounter+1 WHERE user_id=".$_POST['user_security'].'<br>';
        }
        // End of CR# 2349, Automatic assign ticket to agent, by Hassan
        unset($columnArray);
        // Get new log id and sequence
        //$LogID = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'id');
        $SequenceID = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_supporter_sequence', $condition);
        $log_item_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_item_sequence', $condition);
        $log_priority_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_priority_sequence', $condition);
        $log_status_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_status_sequence', $condition);
        $log_suppGp_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_supportgroup_sequence', $condition);
        //to get user name
        $column = array('user_name');
        $cond = "WHERE user_id ='" . $_POST['user_security'] . "'";
        $sqlu = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'users', $column, $cond);
        $resultu = DB::query($sqlu, DSN, OOZ_SET_SHOW_SQL);
        $row = DB::fetchArray($resultu);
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
        $columnArray['supporter_text'] = addslashes($row['user_name']);
        // Insert into log table
        $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'core_log', $columnArray);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        // Update entry in item table
        $itemColumnArray['core_log_updated'] = $columnArray['create_date'];
        $itemColumnArray['user_security'] = addslashes($_POST['user_security']);
        $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $itemColumnArray, $condition);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    }
}

/**
 * Select the last value
 */
function lastID($tableName, $columnName, $condition = '') {
    $sql = "SELECT MAX(" . $columnName . ") FROM " . $tableName . " " . $condition;
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $row = DB::fetchArray($result);
    return $row[0];
}

/**
 * Logic to render the appropriate template or call wrapper functions
 * Option is captured from the value selected via a hyperlink
 */
function supporterLists($id, $data, $val) {
    //set IE read from page only not read from cache
    header("Expires: Mon, 26 Jul 1997 05:00:00 GMT");
    header("Last-Modified: " . gmdate("D, d M Y H:i:s") . " GMT");
    header("Cache-Control: no-cache, must-revalidate");
    header("Pragma: no-cache");

    header("content-type: application/x-javascript; charset=tis-620");

    $data = $_GET['data'];
    $val = $_GET['val'];
    $id = $_GET['id'];

    if ($id == 'drpGroup') {  // first dropdown
        //die('hhhhhh');
        $columnArray = array('group_id', 'group_name');
        $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups', $columnArray, $condition);
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        $i = 1;
        $groupMembership = '';
        $tableRows = '';

        $selectedValues = "Please Select";
        $listValues['0'] = "";
        $listDisplayValues['0'] = "Please Select";
        while ($row = DB::fetchArray($result)) {

            $listValues[$i] = $row['group_id'];
            $listDisplayValues[$i] = $row['group_name'];
            $i++;
        }
        // return Render::menu('drpGroup', $listValues, $listDisplayValues, @$selectedValues, 'formField', 'onChange="javascript:handleOnChange(custom_field_47,this.value)"');
        //echo "<select name='states' onChange=\"dochange('cities', this.value)\">\n";
        //echo "<option value='0'>==== choose state ====</option>\n";
    } else if ($id == 'supporter') { // second dropdown
        $sql = "SELECT user_name from aims_group_members g
                    INNER JOIN aims_users u ON g.user_id = u.user_id WHERE g.groups like '" . $data . "'";
        $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        $i = '1';
        $selectedValues = "Please Select";
        $listValues['0'] = "";
        $listDisplayValues['0'] = "Please Select";
        while ($row_ = DB::fetchArray($result)) {
            $listValues[$i] = $row_['user_name'];
            $listDisplayValues[$i] = $row_['user_name'];
            $i++;
        }
        return Render::menu('user_secuirty', @$menuArray, @$menuArray, $defaultValue, 'formField');
    }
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

function smsForm($mobileNumber, $itemID) {
    //start form
    // here write your Group security code
    $SMSStatus = SMSStatus();
    if ($SMSStatus === true) {
        $html = Render::startForm(OOZ_MAN_BASE_URL . '&option=send_SMS&itemID=' . $_GET['itemID'], 'POST', 'sendSMS');
        define('OOZ_HEADING', OOZ_TXT_617);
        //if  ($_SESSION['access_role_id'] <=2){//Admin, AIMS Admin, Global AIMS Admin have write access
        $mobile = Render::textBox('mobileNumber', $mobileNumber, OOZ_SET_FORM_FIELD_WIDTH, 'formField "id = "mobileNumber "onkeypress="return numbersonly(event)     "onkeyup="return limitlength(this, 11) "') . "&nbsp;&nbsp;&nbsp;" . showTemplet();
        $mobileCell = array('<strong>' . 'Mobile Number' . '</strong>', $mobile);
        $tableRows .= Render::tableData('', array('1%', '99%'), array('left', 'left'), '', array('tdform', 'tdformIndent'), $mobileCell, 'row');
        $messageBody = Render::textA('message', '', OOZ_SET_FORM_FIELD_HEIGHT, OOZ_SET_FORM_FIELD_WIDTH, 'formField', 'id ="message"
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
        //echo $_SESSION['access_role_id'];die();
        //$tableRows .=Render::textArea('msgBody', '', OOZ_SET_FORM_FIELD_HEIGHT, OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    } else {
        define('OOZ_HEADING', OOZ_TXT_617);
        $html = '<br/><br/><br/><center>You do not have permisson to send SMS</center><br/><br/><br/>';
        define('OOZ_BODY', $html);
    }

    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function fccForm($itemID) {
    //start form
    $html = Render::startForm(OOZ_MAN_BASE_URL . '&option=send_fccNote&itemID=' . $_GET['itemID'], 'POST', 'sendFCCNote');
    define('OOZ_HEADING', OOZ_TXT_676);
    //if  ($_SESSION['access_role_id'] <=2){//Admin, AIMS Admin, Global AIMS Admin have write access
    $tableRows = Render::tableData('', array('1%', '99%'), array('left', 'left'), '', array('tdform', 'tdformIndent'), $mobileCell, 'row');
    $messageBody = Render::textA('message', '', OOZ_SET_FORM_FIELD_HEIGHT, OOZ_SET_FORM_FIELD_WIDTH, 'formField', 'id ="message"
     onkeypress="textCounter(\'message\',\'counter\',160); ');
    $messageCell = array('<strong>' . 'Message Body (160 Chars)' . '</strong>', $messageBody);
    $tableRows .= Render::tableData('', array('1%', '99%'), array('left', 'left'), '', array('tdform', 'tdformIndent'), $messageCell, 'row');
    $text = Render::hiddenField('count', 'Number Of Characters Left...');
    //$textBox = Render::textBox('mobileNumber', $mobileNumber, OOZ_SET_FORM_FIELD_WIDTH, 'sendSMS');
    $textRead = Render::textBox("counter", "160", "", "\" id='counter'  readonly \"");
    $messagelenght = array('<strong>' . ' Number of characters left...' . '</strong>', $textRead);
    $tableRows .= Render::tableData('', array('1%', '99%'), array('left', 'left'), '', array('tdform', 'tdformIndent'), $messagelenght, 'row');
    $html .= Render::table('100%', '0', '5', '5', '', $tableRows);
    $buttonArray[] = Render::formButton('submit', 'sendSMS', OOZ_TXT_676, 'formButton');
    $buttonArray[] = Render::formButton('reset', 'reset', OOZ_TXT_75, 'formButton');
    $html .= Render::hiddenField('itemID', $_GET['itemID']);
    $html .= Render::endFormButtons($buttonArray, '1', '2');
    //echo $_SESSION['access_role_id'];die();
    //$tableRows .=Render::textArea('msgBody', '', OOZ_SET_FORM_FIELD_HEIGHT, OOZ_SET_FORM_FIELD_WIDTH, 'formField');
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function showTemplet() {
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

function sendSMS() {
    $mobileNumber = addslashes(trim($_POST['mobileNumber']));
    $message = addslashes(trim($_POST['message']));
    if (empty($mobileNumber)) {
        $tableRow = Render::tableData('2', array('20%', '60%'), 'left', $class, '', array('<strong>SMS Failed: Mobile number is require</strong>'), 'row', '', 'ticketId');
        $html = Render::table('100%', '0', '5', '0', 'tcBorder', $tableRow);
    } elseif (empty($message)) {
        $tableRow = Render::tableData('2', array('20%', '60%'), 'left', $class, '', array('<strong>SMS Failed: Message is require</strong>'), 'row', '', 'ticketId');
        $html = Render::table('100%', '0', '5', '0', 'tcBorder', $tableRow);
    } else {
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

function sendFCCNote() {
    if ($_POST['message'] != '') {
        $result = Render::send_FCC_note($_POST['itemID'], $_POST['message']);
        $tableRow = Render::tableData('2', array('20%', '60%'), 'left', $class, '', array('<strong>' . $result . '</strong>'), 'row', '', 'ticketId');
        $html = Render::table('100%', '0', '5', '0', 'tcBorder', $tableRow);
        define(OOZ_BODY, $html);
        define('OOZ_HEADING', OOZ_TXT_676);
        Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
        exit();
    } else {
        exit();
    }
}

/* function ldapForm($mobileNumber) {
  $mobile= $_GET['mobileNumber'];
  $itemID = $_GET['itemID'];
  //start form
  $html = Render::startForm(OOZ_MAN_BASE_URL . '&option=auth_SMS&$mobileNumber='.$mobileNumber.'&itemID='.$itemID, 'POST', 'ldapwindow');
  define ('OOZ_HEADING', OOZ_TXT_617);
  $username = Render::textBox('username', $_COOKIE['username'],'20', 'formField "id = "username "');
  $userCell = array ('<strong>' .'User Name' . '</strong>', $username);
  $tableRows .= Render::tableData('', array('20%', '20%'), array('left', 'left'), '', array('tdform', 'tdformIndent'), $userCell, 'row');
  $password = Render::passwordBox('password', $_COOKIE['password'], '20', 'formField "id = "password "');
  $pwdCell = array ('<strong>' .'Password' . '</strong>', $password);
  $tableRows .= Render::tableData('', array('50%', '50%'), array('left', 'left'), '', array('tdform', 'tdformIndent'), $pwdCell, 'row');
  $mobileNumber = Render::hiddenField("mobileNumber",$mobileNumber);
  $itemID = Render::hiddenField("itemID",$itemID);
  if (OOZ_REMEMBERME_ACTIVE == "Yes"){
  $tableRows .= Render::tableData('', array('50%', '50%'), array('left', 'left'), '', array('tdform', 'tdformIndent'), array(OOZ_TXT_544.':',Render::checkBox('rememberme', 'true', 'true', 'formField " id = rememberme "')), 'row');
  }

  $html .= Render::table('50%', '0', '5', '5', '', $tableRows);
  $buttonArray[] = Render::formButton('submit','Login',OOZ_TXT_656,'');

  $html .= Render::endFormButtons($buttonArray,'center', '1','2');
  //echo $_SESSION['access_role_id'];die();

  //$tableRows .=Render::textArea('msgBody', '', OOZ_SET_FORM_FIELD_HEIGHT, OOZ_SET_FORM_FIELD_WIDTH, 'formField');


  define ('OOZ_BODY', $html);
  Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
  } */

/* function authSMS($mobileNumber){
  define('OOZ_HEADING', 'SMS');
  $html = Render::startForm(OOZ_MAN_BASE_URL . '&option=sms_Form', 'POST', 'sendSMS');
  $mobileNumber = $_GET['$mobileNumber'];
  $itemID = $_GET['itemID'];
  require_once('controllers/nusoap.php');
  $wsdlURL    = "http://212.103.165.46/SMSWS/SMSWS?wsdl";
  $namespaceURL   = "urn:SMSWS/types";

  $username =  $_POST['username'];
  $password =  $_POST['password'];

  if($_POST['rememberme']){echo "hhh";
  setcookie('username',$username,1754752391);
  setcookie('password',$password,1754752391);
  }
  $pramters = array('String_1' => $username, 'String_2' => $password);
  //$paramsSMS = array('String_1' => $txtMobileNumber, 'String_2' => $txtSMSBody);


  //$client = new soapclient($wsdlURL);
  $client = new nusoap_client($wsdlURL, false);
  $client->soap_defencoding = 'UTF-8';

  $result = $client->call('checkUser',$pramters,$namespaceURL);

  // Check for the SMS
  if($result=="true") {
  smsForm($mobileNumber,$itemID);

  } else {
  $tableRow  = Render::tableData('2', array('20%','60%'), 'left', $class, '', array('<strong>You don\'t have permission To send </strong>'), 'row','', 'ticketId');
  $html .= Render::table('100%', '0', '5', '0', 'tcBorder', $tableRow);
  define('OOZ_BODY', $html);
  Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
  exit();

  }
  } */

function setSLATime($itemID, $clientPhone, $platform, $group, $status, $exchange = '') {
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

function getAllComments($itemID) {
    define('OOZ_HEADING', OOZ_TXT_640);
    $tableRows = '';

    //$html .= Render::startForm(OOZ_MAN_BASE_URL . '&option=get_comments&id='.$_GET['id'], 'POST', 'selectGroup');
    //$columnArray = array ('group_id','group_name');
    //$condition .= " ORDER BY group_name ASC";
    //$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups', $columnArray,'');
    //$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    //$i='1';
    //$selectedValues = "Please Select";
    //$listValues['0']="";
    //$listDisplayValues['0'] = "Please Select";
    //while ($row = DB::fetchArray($result)) {
    //      $listValues[$i] = $row['group_id'];
    //      $listDisplayValues[$i] = $row['group_name'];
    //      $i++;
    //  }
    //$Data = "<span class='blue'>Filter Comments by</span> :&nbsp;&nbsp; ".Render::menu('drpGroup', $listValues, $listDisplayValues,$_POST['drpGroup'], 'formField','') ."&nbsp;<input type='submit' value='Filter' class='formField margin-lt'>";
    //$html .= Render::table('100%', '0', '5', '5','',$Data);
    // to get the creator
    $sql_ = "SELECT u.user_name , t.time,t.comment from aims_users u INNER JOIN  aims_item_comments as t ON u.user_id = t.user_id
            WHERE t.item_id = '" . $itemID . "'";
    //echo $sql_;
    $resultUser = DB::query($sql_, DSN, OOZ_SET_SHOW_SQL);
    while ($rowUser = DB::fetchArray($resultUser)) {
        //first row to view creation date
        //get user groups
        $sqlGr = "SELECT groups FROM aims_group_members gm LEFT JOIN  aims_item_comments as t ON t.user_id = gm.user_id WHERE t.item_id = '" . $itemID . "'";
        $resultGr = DB::query($sqlGr, DSN, OOZ_SET_SHOW_SQL);
        $rows = DB::fetchArray($resultGr);
        $groupArray = str_replace('}-{', ',', $rows['groups']);
        $groupItemArray[0] = '-';
        if ($groupArray != '') {
            $sql = "SELECT group_name FROM " . OOZ_SET_TABLE_PREFIX . "groups WHERE group_id in (" . substr(substr($groupArray, 1), 0, -1) . ")";
            if (DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL)) {
                $groupItemArray = DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL);
            }
        }
        $heading = date(OOZ_SET_DATE_FORMAT, $rowUser['time']) . ' ' . OOZ_TXT_260 . ' ' . $rowUser['user_name'] . ' group of (' . implode(',', $groupItemArray) . ') :';
        $tableRows .= Render::tableData('', '', 'left', 'trc2', '', array($heading), 'row', $styleAdvanceUser, 'log_items');
        $text = OOZ_TXT_668 . ' :' . $rowUser['user_name'] . '<br/><span dir="auto">' . $rowUser['comment'] . '</span>';
        $tableRows .= Render::tableData('', '', 'left', 'trc1', '', array($text), 'row', $styleAdvanceUser, 'log_items');
    }
    // to get all logs
    //$sql = "select l.time as log_date,l.comment,l.user_id, u.user_name
    //     from  aims_item_comments as l left JOIN aims_users as u ON l.user_id = u.user_id
    //     WHERE l.item_id = '".$itemID."'";
    //if($_POST['drpGroup'])
    //{
    //$userinGroupsql="SELECT user_id FROM `aims_group_members` WHERE `groups` LIKE '%{".$_POST['drpGroup']."}%'";
    //$result = DB::query($userinGroupsql, DSN, OOZ_SET_SHOW_SQL);
    //while($row = DB::fetchArray($result)){
    //$usersstring .=$row['user_id'].',';
    //}
    //$usersstring=substr($usersstring,0,-1);
    //$sql.= ' and l.security_id in ('.$usersstring.') ';
    //}
    //$sql .="ORDER BY l.time ASC";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);

    //while to get all logs
    /* while($row = DB::fetchArray($result)){
      $groupItemArray[0]='-';
      $sqlGr = "SELECT groups FROM aims_group_members where user_id='".$row['security_id']."' " ;
      $resultGr = DB::query($sqlGr, DSN, OOZ_SET_SHOW_SQL);
      $rows = DB::fetchArray($resultGr);
      $groupArray = str_replace('}-{',',', $rows['groups']);
      if($groupArray!='')
      {
      $sql = "SELECT group_name FROM " . OOZ_SET_TABLE_PREFIX . "groups WHERE group_id in (" . substr(substr($groupArray,1),0,-1) . ")";
      if (DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL)) {
      $groupItemArray = DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL);
      }
      }


      /*if($row['status_text']!= ''){
      $heading = date(OOZ_SET_DATE_FORMAT, $row['log_date']) . ' ' . OOZ_TXT_260 . ' ' . $row['user_name'] .' group of ('.implode(',',$groupItemArray).'): ';
      $tableRows .= Render::tableData('', '', 'left', 'trc2', '', array ($heading), 'row', $styleAdvanceUser, 'log_items');
      $text = OOZ_TXT_644 . ' :' . $row['status_text'];
      $tableRows .= Render::tableData('', '', 'left', 'trc1', '', array ($text), 'row', $styleAdvanceUser, 'log_items');
      }
      if($row['support_group']!= ''){
      $heading = date(OOZ_SET_DATE_FORMAT, $row['log_date']) . ' ' . OOZ_TXT_260 . ' ' . $row['user_name'] .' group of ('.implode(',',$groupItemArray).'): ';
      $tableRows .= Render::tableData('', '', 'left', 'trc2', '', array ($heading), 'row', $styleAdvanceUser, 'log_items');
      $text = OOZ_TXT_643 . ' :' . $row['support_group'];
      $tableRows .= Render::tableData('', '', 'left', 'trc1', '', array ($text), 'row', $styleAdvanceUser, 'log_items');
      }
      if($row['supporter_text']!= ''){
      $heading = date(OOZ_SET_DATE_FORMAT, $row['log_date']) . ' ' . OOZ_TXT_260 . ' ' . $row['user_name'] .' group of ('.implode(',',$groupItemArray).'): ';
      $tableRows .= Render::tableData('', '', 'left', 'trc2', '', array ($heading), 'row', $styleAdvanceUser, 'log_items');
      $text = OOZ_TXT_643 . ' :' . $row['supporter_text'];
      $tableRows .= Render::tableData('', '', 'left', 'trc1', '', array ($text), 'row', $styleAdvanceUser, 'log_items');
      }
      if($row['priority_text']!= ''){
      $heading = date(OOZ_SET_DATE_FORMAT, $row['log_date']) . ' ' . OOZ_TXT_260 . ' ' . $row['user_name'] .' group of ('.implode(',',$groupItemArray).'): ';
      $tableRows .= Render::tableData('', '', 'left', 'trc2', '', array ($heading), 'row', $styleAdvanceUser, 'log_items');
      $text = OOZ_TXT_645 . ' :' . $row['priority_text'];
      $tableRows .= Render::tableData('', '', 'left', 'trc1', '', array ($text), 'row', $styleAdvanceUser, 'log_items');
      }
      if($row['sla_text']!= ''){
      $heading = date(OOZ_SET_DATE_FORMAT, $row['log_date'])  .': ';
      $tableRows .= Render::tableData('', '', 'left', 'trc2', '', array ($heading), 'row', $styleAdvanceUser, 'log_items');
      $text = $row['sla_text'];
      $tableRows .= Render::tableData('', '', 'left', 'trc1', '', array ($text), 'row', $styleAdvanceUser, 'log_items');
      } */
    //}

    $html .= '<div class="padding-all">' . Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows) . '</div>';
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions_center', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function getAllLogs($itemID) {
    $comment_array = array();
    define('OOZ_HEADING', OOZ_TXT_640);
    $show_comments == 0;
    $tableRows = '';

    $html .= Render::startForm(OOZ_MAN_BASE_URL . '&option=get_Logs&id=' . $_GET['id'], 'POST', 'selectGroup');
    $columnArray = array('group_id', 'group_name');
    $condition .= " ORDER BY group_name ASC";
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups', $columnArray, '');
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $i = '1';
    $selectedValues = "Please Select";
    $listValues['0'] = "";
    $listDisplayValues['0'] = "Please Select";
    while ($row = DB::fetchArray($result)) {
        $listValues[$i] = $row['group_id'];
        $listDisplayValues[$i] = $row['group_name'];
        $i++;
    }
    $Data = "<span class='blue'>Filter Comments by</span> :&nbsp;&nbsp; " . Render::menu('drpGroup', $listValues, $listDisplayValues, $_POST['drpGroup'], 'formField', '') . "&nbsp;<input type='submit' value='Filter' class='formField margin-lt'>";
    $html .= Render::table('100%', '0', '5', '5', '', $Data);

    // to get the creator
    $sql_ = "SELECT u.user_name , t.create_date from aims_users u INNER JOIN aims_items as t ON u.user_id = t.creator_security
            WHERE t.item_id = '" . $itemID . "'";
    $resultUser = DB::query($sql_, DSN, OOZ_SET_SHOW_SQL);
    $rowUser = DB::fetchArray($resultUser);
    //first row to view creation date
    //get user groups
    $sqlGr = "SELECT groups FROM aims_group_members gm LEFT JOIN aims_items as t ON t.creator_security = gm.user_id WHERE t.item_id = '" . $itemID . "'";
    $resultGr = DB::query($sqlGr, DSN, OOZ_SET_SHOW_SQL);
    $rows = DB::fetchArray($resultGr);
    $groupArray = str_replace('}-{', ',', $rows['groups']);
    $groupItemArray[0] = '-';
    if ($groupArray != '') {
        $sql = "SELECT group_name FROM " . OOZ_SET_TABLE_PREFIX . "groups WHERE group_id in (" . substr(substr($groupArray, 1), 0, -1) . ")";
        if (DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL)) {
            $groupItemArray = DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL);
        }
    }
    $heading = date(OOZ_SET_DATE_FORMAT, $rowUser['create_date']) . ' ' . OOZ_TXT_260 . ' ' . $rowUser['user_name'] . ' group of (' . implode(',', $groupItemArray) . ') :';
    $tableRows .= Render::tableData('', '', 'left', 'trc2', '', array($heading), 'row', $styleAdvanceUser, 'log_items');
    $text = OOZ_TXT_641 . ' :' . $rowUser['user_name'];
    $tableRows .= Render::tableData('', '', 'left', 'trc1', '', array($text), 'row', $styleAdvanceUser, 'log_items');
    // to get all logs
    $sql = "select l.create_date as log_date,l.log_text,l.security_id,l.status_text,l.support_group,l.supporter_text ,l.priority_text,l.sla_text , u.user_name
           from aims_core_log as l left JOIN aims_users as u ON l.security_id = u.user_id
           WHERE l.item_id = '" . $itemID . "'";

    $sqlGroups = "SELECT groups FROM " . OOZ_SET_TABLE_PREFIX . "group_members WHERE user_id = '" . $_SESSION['access_user_id'] . "' order by groups";
    $userResult = DB::query($sqlGroups, DSN, OOZ_SET_SHOW_SQL);
    $userRow = DB::fetchArray($userResult);
    if (DB::numRows($userResult) != 0) {
        $groupArray = explode('}-{', $userRow['groups']);
        $groupArray = array_filter($groupArray);
        if (in_array(SSPGroupID, $groupArray)) {
            $show_comments = 1;
            // Get all comments
            $sql_comment = "SELECT au.user_name, aic.user_id, aic.time, aic.`comment` FROM aims_item_comments AS aic
                                    LEFT JOIN aims_users AS au ON au.user_id = aic.user_id WHERE item_id = '" . $itemID . "'";
            $sql_comment = DB::query($sql_comment, DSN, OOZ_SET_SHOW_SQL);
            while ($comment_result = mysql_fetch_assoc($sql_comment)) {
                $comment_array[] = $comment_result;
            }
        }
    }

    if ($_POST['drpGroup']) {
        $userinGroupsql = "SELECT user_id FROM `aims_group_members` WHERE `groups` LIKE '%{" . $_POST['drpGroup'] . "}%'";
        $result = DB::query($userinGroupsql, DSN, OOZ_SET_SHOW_SQL);
        while ($row = DB::fetchArray($result)) {
            $usersstring .= $row['user_id'] . ',';
        }

        $usersstring = substr($usersstring, 0, -1);
        $sql .= ' and l.security_id in (' . $usersstring . ') ';
    }
    $sql .= "ORDER BY l.create_date ASC";
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);

    //while to get all logs
    while ($row = DB::fetchArray($result)) {
        //$row['log_date'] = strtotime($row['log_date']);
        // Put all comments with date > log date
        if ($show_comments == 1) {
            $com_array = array();
            foreach ($comment_array as $com_key => $com_val) {
                foreach ($com_val as $ass_com_key => $ass_com_val) {
                    if ($ass_com_key == 'time') {
                        if ($ass_com_val < $row['log_date']) {
                            //get user groups
                            $sql_group = "SELECT groups FROM aims_group_members WHERE user_id = '" . $com_val['user_id'] . "'";
                            $result_group = DB::query($sql_group, DSN, OOZ_SET_SHOW_SQL);
                            $rows_group = DB::fetchArray($result_group);
                            $group_array = str_replace('}-{', ',', $rows_group['groups']);
                            $group_item_array[0] = '-';
                            if ($group_array != '') {
                                $sql_group_name = "SELECT group_name FROM " . OOZ_SET_TABLE_PREFIX . "groups WHERE group_id in (" . substr(substr($group_array, 1), 0, -1) . ")";
                                if (DB::buildArray($sql_group_name, DSN, OOZ_SET_SHOW_SQL)) {
                                    $group_item_array = DB::buildArray($sql_group_name, DSN, OOZ_SET_SHOW_SQL);
                                }
                            }
                            $com_array = array_merge_recursive($com_array, array("'$ass_com_val'" => array('group_item_array' => $group_item_array, 'user_name' => $com_val['user_name'], 'user_id' => $com_val['user_id'], 'time' => $com_val['time'], 'comment' => $com_val['comment'])));
                            unset($comment_array[$com_key]);
                        }
                    }
                }
            }
            if (!empty($com_array)) {
                ksort($com_array);
                foreach ($com_array as $key => $value) {
                    $heading = date(OOZ_SET_DATE_FORMAT, $value['time']) . ' ' . OOZ_TXT_260 . ' ' . $value['user_name'] . ' group of (' . implode(',', $value['group_item_array']) . '): ';
                    $tableRows .= Render::tableData('', '', 'left', 'trc2', '', array($heading), 'row', $styleAdvanceUser, 'log_items');
                    $text = OOZ_TXT_642 . ' :' . $value['comment'];
                    $tableRows .= Render::tableData('', '', 'left', 'trc1', '', array($text), 'row', $styleAdvanceUser, 'log_items');
                }
            }
        }

        $groupItemArray[0] = '-';
        $sqlGr = "SELECT groups FROM aims_group_members where user_id='" . $row['security_id'] . "' ";
        $resultGr = DB::query($sqlGr, DSN, OOZ_SET_SHOW_SQL);
        $rows = DB::fetchArray($resultGr);
        $groupArray = str_replace('}-{', ',', $rows['groups']);
        if ($groupArray != '') {
            $sql = "SELECT group_name FROM " . OOZ_SET_TABLE_PREFIX . "groups WHERE group_id in (" . substr(substr($groupArray, 1), 0, -1) . ")";
            if (DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL)) {
                $groupItemArray = DB::buildArray($sql, DSN, OOZ_SET_SHOW_SQL);
            }
        }

        if ($row['log_text'] != '') {
            $heading = date(OOZ_SET_DATE_FORMAT, $row['log_date']) . ' ' . OOZ_TXT_260 . ' ' . $row['user_name'] . ' group of (' . implode(',', $groupItemArray) . '): ';
            $tableRows .= Render::tableData('', '', 'left', 'trc2', '', array($heading), 'row', $styleAdvanceUser, 'log_items');
            $text = OOZ_TXT_642 . ' :' . $row['log_text'];
            $tableRows .= Render::tableData('', '', 'left', 'trc1', '', array($text), 'row', $styleAdvanceUser, 'log_items');
        }
        if ($row['status_text'] != '') {
            $heading = date(OOZ_SET_DATE_FORMAT, $row['log_date']) . ' ' . OOZ_TXT_260 . ' ' . $row['user_name'] . ' group of (' . implode(',', $groupItemArray) . '): ';
            $tableRows .= Render::tableData('', '', 'left', 'trc2', '', array($heading), 'row', $styleAdvanceUser, 'log_items');
            $text = OOZ_TXT_644 . ' :' . $row['status_text'];
            $tableRows .= Render::tableData('', '', 'left', 'trc1', '', array($text), 'row', $styleAdvanceUser, 'log_items');
        }
        if ($row['support_group'] != '') {
            $heading = date(OOZ_SET_DATE_FORMAT, $row['log_date']) . ' ' . OOZ_TXT_260 . ' ' . $row['user_name'] . ' group of (' . implode(',', $groupItemArray) . '): ';
            $tableRows .= Render::tableData('', '', 'left', 'trc2', '', array($heading), 'row', $styleAdvanceUser, 'log_items');
            $text = OOZ_TXT_643 . ' :' . $row['support_group'];
            $tableRows .= Render::tableData('', '', 'left', 'trc1', '', array($text), 'row', $styleAdvanceUser, 'log_items');
        }
        if ($row['supporter_text'] != '') {
            $heading = date(OOZ_SET_DATE_FORMAT, $row['log_date']) . ' ' . OOZ_TXT_260 . ' ' . $row['user_name'] . ' group of (' . implode(',', $groupItemArray) . '): ';
            $tableRows .= Render::tableData('', '', 'left', 'trc2', '', array($heading), 'row', $styleAdvanceUser, 'log_items');
            $text = OOZ_TXT_643 . ' :' . $row['supporter_text'];
            $tableRows .= Render::tableData('', '', 'left', 'trc1', '', array($text), 'row', $styleAdvanceUser, 'log_items');
        }
        if ($row['priority_text'] != '') {
            $heading = date(OOZ_SET_DATE_FORMAT, $row['log_date']) . ' ' . OOZ_TXT_260 . ' ' . $row['user_name'] . ' group of (' . implode(',', $groupItemArray) . '): ';
            $tableRows .= Render::tableData('', '', 'left', 'trc2', '', array($heading), 'row', $styleAdvanceUser, 'log_items');
            $text = OOZ_TXT_645 . ' :' . $row['priority_text'];
            $tableRows .= Render::tableData('', '', 'left', 'trc1', '', array($text), 'row', $styleAdvanceUser, 'log_items');
        }
        if ($row['sla_text'] != '') {
            $heading = date(OOZ_SET_DATE_FORMAT, $row['log_date']) . ': ';
            $tableRows .= Render::tableData('', '', 'left', 'trc2', '', array($heading), 'row', $styleAdvanceUser, 'log_items');
            $text = $row['sla_text'];
            $tableRows .= Render::tableData('', '', 'left', 'trc1', '', array($text), 'row', $styleAdvanceUser, 'log_items');
        }
    }
    if ($show_comments == 1) {
        if (!empty($comment_array)) {
            $com_array = array();
            foreach ($comment_array as $com_key => $com_val) {
                foreach ($com_val as $ass_com_key => $ass_com_val) {
                    if ($ass_com_key == 'time') {
                        //get user groups
                        $sql_group = "SELECT groups FROM aims_group_members WHERE user_id = '" . $com_val['user_id'] . "'";
                        $result_group = DB::query($sql_group, DSN, OOZ_SET_SHOW_SQL);
                        $rows_group = DB::fetchArray($result_group);
                        $group_array = str_replace('}-{', ',', $rows_group['groups']);
                        $group_item_array[0] = '-';
                        if ($group_array != '') {
                            $sql_group_name = "SELECT group_name FROM " . OOZ_SET_TABLE_PREFIX . "groups WHERE group_id in (" . substr(substr($group_array, 1), 0, -1) . ")";
                            if (DB::buildArray($sql_group_name, DSN, OOZ_SET_SHOW_SQL)) {
                                $group_item_array = DB::buildArray($sql_group_name, DSN, OOZ_SET_SHOW_SQL);
                            }
                        }
                        $com_array = array_merge_recursive($com_array, array("'$ass_com_val'" => array('group_item_array' => $group_item_array, 'user_name' => $com_val['user_name'], 'user_id' => $com_val['user_id'], 'time' => $com_val['time'], 'comment' => $com_val['comment'])));
                        unset($comment_array[$com_key]);
                    }
                }
            }

            if (!empty($com_array)) {
                ksort($com_array);
                foreach ($com_array as $key => $value) {
                    $heading = date(OOZ_SET_DATE_FORMAT, $value['time']) . ' ' . OOZ_TXT_260 . ' ' . $value['user_name'] . ' group of (' . implode(',', $value['group_item_array']) . '): ';
                    $tableRows .= Render::tableData('', '', 'left', 'trc2', '', array($heading), 'row', $styleAdvanceUser, 'log_items');
                    $text = OOZ_TXT_642 . ' : <span dir="auto">' . $value['comment'] . '</span>';
                    $tableRows .= Render::tableData('', '', 'left', 'trc1', '', array($text), 'row', $styleAdvanceUser, 'log_items');
                }
            }
        }
    }
    $html .= '<div class="padding-all">' . Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows) . '</div>';
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions_center', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
}

function addSLALog($itemID, $platform, $group, $status) {
    $sqlSla = "SELECT id FROM itemSLA WHERE itemId = $itemID AND groupId = $group AND status = '$status'";
    $resultSla = DB::query($sqlSla, DSN, OOZ_SET_SHOW_SQL);
    if (DB::numRows($resultSla) == 0) {
        DB::query('INSERT INTO itemSLA (`id` ,`itemId` ,`groupId` ,`status` ,`slaTime`) VALUES (NULL,\'' . $itemID . '\',\'' . $group . '\',\'' . $status . '\',\'' . time() . '\')', DSN, OOZ_SET_SHOW_SQL);
        //mail ('mohamed.zaki@tedata.net','TTS', 'INSERT INTO itemSLA (`id` ,`itemId` ,`groupId` ,`status` ,`slaTime`) VALUES (NULL,'.$itemID.','.$group.','.$status.','.time().')' );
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
            $sql = DB::sqlUpdate(OOZ_SET_TABLE_PREFIX . 'items', $itemColumnArray, $condition);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        }
    }
}

// to log attachment
function updateAttachment($itemID, $fileName) {
//get the supporter name from database
    //$LogID = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'id');
    $condition = "WHERE item_id='$itemID'";
    $SequenceID = DB::newID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_item_sequence', $condition);
    $log_status_seq = lastID(OOZ_SET_TABLE_PREFIX . 'core_log', 'log_status_sequence', $condition);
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
    $columnArray['log_text'] = "Uploaded Attachments : " . $fileName;
    $columnArray['security_id'] = $_SESSION['access_user_id'];
    $columnArray['role_id'] = addslashes($_POST['role_id']);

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
}

// Check item transferred from CC-VIP & VIP-Followup to IU Maintenance, Maintenance Visits, MCU Filed Support & NOC and priority is Critical put icon before ID . Cover CR# 11128
function checkVIPItems($item_id, $fromGroupArr, $toGroupArr) {
    $sql_transfer_item = "SELECT * FROM aims_item_group_transfare WHERE item_id=$item_id ORDER BY id DESC LIMIT 1";
    $result_transfer_item = DB::query($sql_transfer_item, DSN, OOZ_SET_SHOW_SQL);
    if (DB::numRows($result_transfer_item) > 0) {
        $row_transfer_item = DB::fetchArray($result_transfer_item);
        if (in_array($row_transfer_item['fromGroupId'], $fromGroupArr) && in_array($row_transfer_item['toGroupId'], $toGroupArr)) {
            return "<img src='themes/oneorzero/images/vip.jpg'/>";
        }
    }
    return null;
}

function upload_bulk_create($file_name) {
    $target_dir = OOZ_SET_ATTACHMENTS_PATH . "/"; //."uploads/";
    $temp = explode(".", $_FILES["fileToUpload"]["name"]);
    $newfilename = $file_name . '.' . end($temp);
    $target_file = $target_dir . basename($newfilename);
    //echo $target_file; die;
    $uploadOk = 1;
    $imageFileType = pathinfo($target_file, PATHINFO_EXTENSION);
    // Check if image file is a actual image or fake image
    if (isset($_POST["submit"])) {
        //$check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
        //echo $check; //die;
        //if($check !== false) {
        //echo "File is an Excel - " . $check["mime"] . ".";
        $uploadOk = 1;
    } else {
        echo "File is not an Excel.</br> ";
        $uploadOk = 0;
    }
    // Check if file already exists
    /* if (file_exists($target_file)) {
      echo "Sorry, file already exists.";
      $uploadOk = 0;
      } */
    // Check file size
    if ($_FILES["fileToUpload"]["size"] > 500000) {
        echo "Sorry, your file is too large.</br>";
        $uploadOk = 0;
    }
    // Allow certain file formats
    if ($imageFileType != "xls" && $imageFileType != "xlsx" && $imageFileType != "csv") {
        echo "Sorry, only XLS & XLSX files are allowed.</br>";
        $uploadOk = 0;
    }
    // Check if $uploadOk is set to 0 by an error
    if ($uploadOk == 0) {
        echo "Sorry, your file was not uploaded.</br>";
        // if everything is ok, try to upload file
    } else {
        if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
            echo "The file " . basename($_FILES["fileToUpload"]["name"]) . " has been uploaded successfully.</br>";
        } else {
            echo "Sorry, there was an error uploading your file.</br>";
        }
    }
}

// Bulk create tickets
function bulkCreateTickets() {

    if ($_FILES['fileToUpload']['name'] != '') {
        upload_bulk_create('bulk_create');

        /** Include path * */
        set_include_path(get_include_path() . PATH_SEPARATOR . 'PHPExcelClasses/');

        /** PHPExcel_IOFactory */
        include 'PHPExcel/IOFactory.php';
        $inputFileName = './writeable/itemAttachments/newattach/bulk_create.xls';
        // using IOFactory to identify the format;
        $objPHPExcel = PHPExcel_IOFactory::load($inputFileName);
        $sheetData = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
        if (count($sheetData) <= 501 && is_numeric($sheetData[2]['A']) && is_numeric($sheetData[2]['B'])) {
            include('ajax.php');
            for ($i = 2; $i <= count($sheetData); $i++) {
                $_POST['ADSLAreaCode'] = $sheetData[$i]['A'];
                $_POST['ADSLPhoneNumber'] = $sheetData[$i]['B'];
                echo "</br> ADSL No : " . $sheetData[$i]['A'] . ' - ' . $sheetData[$i]['B'];
                $_POST['bulkCreate'] = 'yes';
                if (is_numeric($_POST['ADSLAreaCode']) && is_numeric($_POST['ADSLPhoneNumber'])) {
                    $resultSearch = searchForCustomer();
                }
                //Start static data
                $_POST['item_title'] = 'Voice Down';
                $_POST['creator_security'] = 5595;
                $_POST['group_security'] = 20;
                $_POST['user_security'] = 3;
                $_POST['custom_field_19'] = 'ADSL';
                $_POST['custom_field_18'] = 'Voice Down';
                $_POST['custom_field_2'] = 'Normal';
                $_POST['custom_field_3'] = 'Open';
                $_POST['custom_field_42'] = 'Voice Down';
                $_POST['custom_field_13'] = 'Other';

                $_POST['custom_field_20'] = 'Telephone';
                $_POST['custom_field_34'] = 'Consumer';
                $_POST['custom_field_5'] = 'NO';
                $_POST['custom_field_10'] = 'NO';
                $_POST['custom_field_30'] = '';
                $_POST['custom_field_4'] = 'Please Select'; // Hidden field
                $_POST['MAX_FILE_SIZE'] = '5000000'; // Hidden field
                $_POST['item_type_id'] = '1'; // Hidden field

                $_POST['custom_field_23'] = 'NO';
                $_POST['custom_field_21'] = '';
                $_POST['custom_field_44'] = '';
                $_POST['submit_button'] = 'Add';
                // End static data

                $_POST['username'] = '';
                $_POST['AccountNumber'] = '';
                //$_POST['bulkCreate'] = 'yes';
                foreach ($resultSearch as $key => $value) {
                    $_POST[$key] = $value;
                }
                // Remove unwanted form variables
                unset($_POST['submit'], $_POST['ADSLAreaCode'], $_POST['ADSLPhoneNumber'], $_POST['username'], $_POST['AccountNumber'], $_POST['9'], $_POST['10'], $_POST['custom_field_4']);
                if (empty($_POST['custom_field_22']) OR empty($_POST['custom_field_38']) OR empty($_POST['custom_field_37']) OR empty($_POST['custom_field_39']) OR empty($_POST['custom_field_40'])) {
                    echo " has not created.";
                } else {
                    addItem();
                }
                unset($_POST);
            }
        }
    } else if (OOZ_ADD_ATTACHMENTS == 'yes') {
        $html = Render::startForm('index.php?controller=item_management_main&subcontroller=item_management_manage&option=bulk_create_tickets&func=searchForCustomer ', 'POST', 'addAttachment', '', 'multipart/form-data');
        $tableRows = Render::tableData('2', array('100%'), array('left'), '', 'tdcHeadingBottomBorder', array('Upload Excel file with bulk create tickets'), 'row');
        $attachmentField = Render::fileUpload('fileToUpload', OOZ_SET_MAX_ATTACHMENT * 1000000, OOZ_SET_FORM_FIELD_WIDTH, 'fileToUpload');
        $tableRows .= Render::tableData('', '', array('left'), '', 'tdc1', array($attachmentField), 'row');
        $buttonArray[] = Render::formButton('submit', 'submit', 'Uplod file', 'formButton');
        $form .= Render::endFormButtons($buttonArray, '2');
        $tableRows .= Render::tableData('', '', '', '', 'tdc1', array($form), 'row'); //
        $html .= Render::table('95%', '0', '5', '0', 'tcBorder', $tableRows);
        //echo OOZ_SET_ATTACHMENTS_PATH;
        define('OOZ_HEADING', 'Upload bulk create');
        define('OOZ_BODY', $html);
        Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
    }



    /* $_POST['ADSLAreaCode'] = '47';
      $_POST['ADSLPhoneNumber'] = '3238877';

      $result = searchForCustomer();
      foreach ($result as $key => $value) {
      $_POST[$key] = $value;
      }
      addItem(); */
    //}



    /*
      echo "<pre>";
      print_r($_POST);
      echo "</pre>";
      [callerID] =>
      [VDN] =>
      [submit_button] => Add

      //$_POST[''] = ;
     */
}

// Bulk create tickets
function ntrabulkCreateTickets() {

    if ($_FILES['fileToUpload']['name'] != '') {
        upload_bulk_create(ntra_bulk_create);
        /** Include path * */
        set_include_path(get_include_path() . PATH_SEPARATOR . 'PHPExcelClasses/');

        /** PHPExcel_IOFactory */
        include 'PHPExcel/IOFactory.php';
        $inputFileName = './writeable/itemAttachments/newattach/ntra_bulk_create.csv';
        // using IOFactory to identify the format;
        $objPHPExcel = PHPExcel_IOFactory::load($inputFileName);
        $sheetData = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
        echo '</BR> Number of uploaded numbers: ' . (count($sheetData) - 1 );
        if (count($sheetData) > 501 OR ! is_numeric($sheetData[2]['A']) OR ! is_numeric($sheetData[2]['B'])) {
            unlink($inputFileName);
            if (count($sheetData) > 501) {
                echo '</BR> The uploaded sheet is exceeded 500 record ';
            } else {
                echo '</BR> The uploaded sheet is not matched the defined template';
            }
        } else {
            // Insert user_id and file name into table 'Files'
            $fileArray['user_id'] = $_SESSION['access_user_id'];
            $fileArray['filename'] = $inputFileName;
            $fileArray['created'] = date('Y-m-d H:i:s');
            $sql = DB::sqlInsert(OOZ_SET_TABLE_PREFIX . 'files', $fileArray);
            $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
        }
    } else if (OOZ_ADD_ATTACHMENTS == 'yes') {
        $html = Render::startForm('index.php?controller=item_management_main&subcontroller=item_management_manage&option=ntra_bulk_create_tickets', 'POST', 'addAttachment', '', 'multipart/form-data');
        $tableRows = Render::tableData('2', array('100%'), array('left'), '', 'tdcHeadingBottomBorder', array('Upload Excel file with NTRA bulk create tickets'), 'row');
        if (isset($_FILES['fileToUpload']) && $_FILES['fileToUpload']['name'] == '') {
            $tableRows .= Render::tableData('2', array('100%'), array('left'), '', 'tdcHeadingBottomBorder', array('There is not sheet attached to upload'), 'row');
        }
        $attachmentField = Render::fileUpload('fileToUpload', OOZ_SET_MAX_ATTACHMENT * 1000000, OOZ_SET_FORM_FIELD_WIDTH, 'fileToUpload');
        $tableRows .= Render::tableData('', '', array('left'), '', 'tdc1', array($attachmentField), 'row');
        $buttonArray[] = Render::formButton('submit', 'submit', 'Uplod file', 'formButton');
        $form .= Render::endFormButtons($buttonArray, '2');
        $tableRows .= Render::tableData('', '', '', '', 'tdc1', array($form), 'row'); //
        $html .= Render::table('95%', '0', '5', '0', 'tcBorder', $tableRows);
        //echo OOZ_SET_ATTACHMENTS_PATH;
        define('OOZ_HEADING', 'Upload NTRA bulk create');
        define('OOZ_BODY', $html);
        Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
    }
}

switch (@$_GET['option']) {
    case 'my_items' :
        Render::secureEnd($_SESSION['access_role_id'], 5);

        //showMyGroupItems($_SESSION['access_user_id'], @$_GET['item_id']);
        break;
    case 'show_item_types' :
        Render::secureEnd($_SESSION['access_role_id'], 4);
        //showItemTypes(@$_GET['default_item_type']);
        break;
    case 'new_item' :
        Render::secureEnd($_SESSION['access_role_id'], 4);
       // showItemAdd($_POST['item_type_id'], $_POST);
        break;
    case 'add_item' :
        Render::secureEnd($_SESSION['access_role_id'], 4);
       // addItem();
        break;
    case 'show_item' :
        Render::secureEnd($_SESSION['access_role_id'], 5);
        //showItem($_GET['item_id'], $_POST, $_GET['log_entry'], $_GET['attachments']);
        break;
    case 'log_entry' :
        Render::secureEnd($_SESSION['access_role_id'], 4);
       // newLogEntry($_GET['item_id']);
        break;
    case 'add_log_entry' :
        Render::secureEnd($_SESSION['access_role_id'], 4);
       // addLogEntry($_POST['item_id']);
        break;
    case 'delete_log' :
        Render::secureEnd($_SESSION['access_role_id'], 2);
       // deleteLog($_GET['item_id'], $_GET['log_item_sequence']);
        break;
    case 'update_item' :
        Render::secureEnd($_SESSION['access_role_id'], 4);
       // updateItem($_POST['item_id']);
        break;
    /* case 'ldap_Form' :
      Render::secureEnd($_SESSION['access_role_id'], 4);
      ldapForm($_GET['mobileNumber']);
      break; */
    case 'sms_Form' :
        Render::secureEnd($_SESSION['access_role_id'], 4);
        smsForm($_GET['mobileNumber'], $_GET['item_id']);
        break;
    case 'send_SMS' :
        Render::secureEnd($_SESSION['access_role_id'], 4);
        sendSMS();
        break;
    case 'auth_SMS' :
        Render::secureEnd($_SESSION['access_role_id'], 4);
        authSMS($_GET['mobileNumber']);
        break;
    case 'change_security' :
        Render::secureEnd($_SESSION['access_role_id'], 3);
        showSecurityAssignment($_GET['item_id']);
        break;
    case 'update_security' :
        Render::secureEnd($_SESSION['access_role_id'], 3);
        updateSecurityAssignment($_GET['item_id']);
        break;
    case 'supporter_list' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        supporterLists($_GET['id'], $_GET['data'], $_GET['val']);
        break;
    case 'show_attachments' :
        Render::secureEnd($_SESSION['access_role_id'], 5);
      //  showAttachments($_GET['item_id']);
        break;

    case 'add_attachment' :
        Render::secureEnd($_SESSION['access_role_id'], 4);
      //  addAttachment($_GET['item_id']);
        break;
    case 'download_attachment' :
        Render::secureEnd($_SESSION['access_role_id'], 5);
     //   downloadAttachment($_GET['id']);
        break;
    case 'delete_attachment' :
        Render::secureEnd($_SESSION['access_role_id'], 2);
    //    deleteAttachment($_GET['id'], $_GET['item_id']);
        break;
    case 'delete_item' :
        Render::secureEnd($_SESSION['access_role_id'], 2);
    //    deleteItem($_GET['item_id']);
        break;
    case 'transform_item' :
        Render::secureEnd($_SESSION['access_role_id'], 2);
        transformItem($_POST['item_id'], $_POST['transform_type'], $_POST['item_type_id']);
        break;
    case 'get_templet' :
        Render::secureEnd($_SESSION['access_role_id'], 4);
        getTemplet();
        break;
    case 'get_Logs':
        Render::secureEnd($_SESSION['access_role_id'], 5);
        getAllLogs($_GET['id']);
        break;

    case 'get_comments':
        Render::secureEnd($_SESSION['access_role_id'], 5);
        getAllComments($_GET['id']);
        break;

    case 'my_assignitems':
        Render::secureEnd($_SESSION['access_role_id'], 4);
     //   showMyItems($_SESSION['access_user_id']);
        break;
    case 'fcc_form' :
        Render::secureEnd($_SESSION['access_role_id'], 4);
        fccForm($_GET['mobileNumber'], $_GET['item_id']);
        break;
    case 'send_fccNote':
        Render::secureEnd($_SESSION['access_role_id'], 4);
        sendFCCNote();
        break;
    case 'bulk_create_tickets':
        Render::secureEnd($_SESSION['access_role_id'], 4);
        bulkCreateTickets();
        break;
    case 'ntra_bulk_create_tickets':
        Render::secureEnd($_SESSION['access_role_id'], 4);
        ntrabulkCreateTickets();
        break;
    default :
       // showMyItems($_SESSION['access_user_id']);
}
?>