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
 * Controller specific constants
 */
define('OOZ_EVE_BASE_URL', 'index.php?controller=' . $_GET['controller'] . '&subcontroller=administration_ClosingReason');
/**
 * Shows secured action options
 */
function showSettingsOptions ()
{

    $columnArray = array ('*');
    $sql = DB::sqlSelect('aims_closing_reason', $columnArray," order by platform,problem");
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $tableRows .= Render::tableData('', '', '', '' , '',array('<a href="index.php?controller=administration_main&subcontroller=administration_ClosingReason&option=NewClosingReason" class="add-agent">Add Closing Reason</a>'), 'row');
    $tableRows .= Render::tableData('', '', '', 'tdcHeading' , '',array('Platform','Problem','Status','Closing Reason', 'Sub Closing Reason','Manegement'), 'row');
    $i=0;
    while ($menuRow = DB::fetchArray($result)) {
        $class = Render::setOddEvenClass($i, 'trc1', 'trc2');
        // Build menu and sub menu item array
        $manage='<a href="'.OOZ_EVE_BASE_URL .'&option=viewClosingReason&id='.$menuRow['id'].'" class="edit"><img src="'.OOZ_SET_IMAGE_PATH.'/icons/Write.png" border=0 width=16 hieght=16 alt="Edit" title="Edit" /></a><a href="'.OOZ_EVE_BASE_URL .'&option=deleteClosingReason&id='.$menuRow['id'].'" class="delete"><img src="'.OOZ_SET_IMAGE_PATH.'/icons/Delete.png" border=0 alt="Delete" width=16 hieght=16 title="Delete" /></a>';
        $cellData[] =$menuRow['platform'];
        $cellData[] =$menuRow['problem'];
        $cellData[] =$menuRow['status'];
        $cellData[] =$menuRow['closingReason'];
        $cellData[] =$menuRow['sub_closing_reason'];
        $cellData[] =$manage;
        $tableRows .= Render::tableData('', '', '', $class , '', $cellData, 'row');
        unset($cellData);
        $i++;
    }


    $html = '<div class="padding-all">'.Render::table('100%', '0', '2', '2', 'tcBorder', $tableRows).'</div>';


    // Show page
    define('OOZ_HEADING',"Closing Reasons");
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);

}


/**
 * Logic to render the appropriate template or call wrapper functions
 * Option is captured from the value selected via a hyperlink
 */

function NewClosingReason()
{

    $html = Render::startForm(OOZ_EVE_BASE_URL . '&option=addClosingReason', 'POST', 'NewClosingReason','','multipart/form-data');
    //$tableRows = Render::tableData('', array('50%', '50%'), '', '', 'tdcHeading',array('Closing Reason Managment'), 'row');

    $html .= Render::table('', '0', '5', '0', 'tcBorder', $tableRows);
    //$html .= '<br>';
    //$tableRows = Render::tableData('2','50%', 'left', '', 'tdcHeading', array('Closing Reason'), 'row');


    $columnArray = array('menu_value','sub_menu_values');
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values where custom_field_id= 19 ', $columnArray);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $i=0;
    while ($row = DB::fetchArray($result)) {
        $platName[] 	  = $row['menu_value'];
        $problemValue[$row['menu_value']] = explode(',',$row['sub_menu_values']);
        $i++;
    }

    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values where custom_field_id= 3 ', $columnArray);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $i=0;
    while ($row = DB::fetchArray($result)) {
        $status[] 	  = $row['menu_value'];
        $i++;
    }


    $cellData = array('<strong>Platform</strong>: ', Render::menu('platform' ,$platName,$platName,'', 'formField',' id="platform" onchange="loadProblem()"'));
    $tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
    unset($cellData);

    $cellData = array('<strong>Problem</strong>: ', Render::menu('problem' , @array(), @array(),'', 'formField','id="problem"'));
    $tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
    unset($cellData);

    $cellData = array('<strong>Status</strong>: ', Render::menu('status' ,$status,$status,'', 'formField',' id="status"'));
    $tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
    unset($cellData);

    $cellData = array('<strong>Responsibilities</strong>: ',Render::textBox('closingReason', '', OOZ_SET_FORM_FIELD_WIDTH, 'formField'));
    $tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
    unset($cellData);

    $cellData = array('<strong>Sub Closing Reason</strong>: ',Render::textBox('sub_closing_reason', '', OOZ_SET_FORM_FIELD_WIDTH, 'formField'));
    $tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
    unset($cellData);



    $buttonArray[] = Render::formButton('submit','add_new','Add','formButton');
    $buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
    $endForm = Render::endFormButtons($buttonArray,'1');
    $tableRows .= Render::tableData('2', '', '', '' , 'tdc1', array($endForm), 'row');
    $html .= Render::table('', '0', '0', '0', 'tableIndent', $tableRows);
    $html.="<script>
	function loadProblem()
	{
		selecteValue=document.getElementById('platform').options[document.getElementById('platform').selectedIndex].value;
		for(j=document.getElementById('problem').options.length-1;j>=0;j--)
			{
			document.getElementById('problem').remove(j);
			};
			";
    foreach($platName as $plat)
    {
        $html .=" if (selecteValue=='".$plat."'){";
        foreach($problemValue[$plat] as $val){
            $html .="
						var optn = document.createElement('OPTION');
			   			optn.text = '".$val."';
						optn.value = '".$val."';
						document.getElementById('problem').options.add(optn);";
        }


        $html .="}";
    }


    $html.="}
	loadProblem();
	</script>";
    define('OOZ_HEADING',"Closing Reason");
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);


}

function addClosingReason()
{
    $columnArray['platform']= $_POST['platform'];
    $columnArray['problem']= $_POST['problem'];
    $columnArray['closingReason']= $_POST['closingReason'];
    $columnArray['sub_closing_reason']= $_POST['sub_closing_reason'];
    $columnArray['status']= $_POST['status'];
    $sql = DB::sqlInsert('aims_closing_reason', $columnArray,'');
    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    ?>
    <script>
        location.href='index.php?controller=administration_main&subcontroller=administration_ClosingReason';
    </script>
<?php
}

function viewClosingReason()
{
    $columnArray = array ('*');
    $sql = DB::sqlSelect('aims_closing_reason', $columnArray,'where id='.$_GET['id']);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $menuRow = DB::fetchArray($result);

    $html = Render::startForm(OOZ_EVE_BASE_URL . '&option=updateClosingReason', 'POST', 'UpdateClosingReason','','multipart/form-data');
    //$tableRows = Render::tableData('', array('50%', '50%'), '', '', 'section-title',array('<div><span>Closing Reason Managment</span></div>'), 'row');

    $html .= Render::table('', '0', '5', '0', 'tcBorder', $tableRows);
    //$html .= '<br>';
    //$tableRows = Render::tableData('2','50%', 'left', '', 'section-title', array('<div><span>Closing Reason</span></div>'), 'row');


    $columnArray = array('menu_value','sub_menu_values');
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values where custom_field_id= 19 ', $columnArray);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $i=0;
    while ($row = DB::fetchArray($result)) {
        $platName[] 	  = $row['menu_value'];
        $problemValue[$row['menu_value']] = explode(',',$row['sub_menu_values']);
        $i++;
    }

    $columnArray = array('menu_value','sub_menu_values');
    $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values where custom_field_id= 3 ', $columnArray);
    $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    $i=0;
    while ($row = DB::fetchArray($result)) {
        $statuses[] 	  = $row['menu_value'];
        $i++;
    }


    $cellData = array('<strong>Platform</strong>: ', Render::menu('platform' ,$platName,$platName,$menuRow['platform'], 'formField',' id="platform" onchange="loadProblem()"'));
    $tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
    unset($cellData);

    $cellData = array('<strong>Problem</strong>: ', Render::menu('problem' , @array(), @array(),'', 'formField','id="problem"'));
    $tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
    unset($cellData);

    $cellData = array('<strong>Status</strong>: ', Render::menu('status' ,$statuses,$statuses,$menuRow['status'], 'formField',' id="status"'));
    $tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
    unset($cellData);

    $cellData = array('<strong>Responsibilities</strong>: ',Render::hiddenField('id',$_GET['id']).Render::textBox('closingReason',$menuRow['closingReason'], OOZ_SET_FORM_FIELD_WIDTH, 'formField'));
    $tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
    unset($cellData);

    $cellData = array('<strong>Sub Closing Reason</strong>: ',Render::hiddenField('id',$_GET['id']).Render::textBox('sub_closing_reason',$menuRow['sub_closing_reason'], OOZ_SET_FORM_FIELD_WIDTH, 'formField'));
    $tableRows .= Render::tableData('', array('20%','80%'), array('left','left'), '' , 'tdc1', $cellData, 'row');
    unset($cellData);



    $buttonArray[] = Render::formButton('submit','add_new','Add','formButton');
    $buttonArray[] = Render::formButton('reset','reset',OOZ_TXT_75,'formButton');
    $endForm = Render::endFormButtons($buttonArray,'1');
    $tableRows .= Render::tableData('2', '', '', '' , 'tdc1', array($endForm), 'row');
    $html .= Render::table('', '0', '0', '0', 'tableIndent', $tableRows);
    $html.="<script>
	function loadProblem()
	{
		selecteValue=document.getElementById('platform').options[document.getElementById('platform').selectedIndex].value;
		for(j=document.getElementById('problem').options.length-1;j>=0;j--)
			{
			document.getElementById('problem').remove(j);
			};
			";
    foreach($platName as $plat)
    {
        $html .=" if (selecteValue=='".$plat."'){";
        foreach($problemValue[$plat] as $val){
            $html .="
						var optn = document.createElement('OPTION');
			   			optn.text = '".$val."';
						optn.value = '".$val."';
						if(optn.value=='".$menuRow['problem']."')
						{
						optn.selected='".$menuRow['problem']."';
						}
						document.getElementById('problem').options.add(optn);";
        }


        $html .="}";
    }


    $html.="}
	loadProblem();
	</script>";
    define('OOZ_HEADING',"Edit Closing Reason");
    define('OOZ_BODY', $html);
    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);

}

function updateClosingReason()
{
    $columnArray['platform']= $_POST['platform'];
    $columnArray['problem']= $_POST['problem'];
    $columnArray['closingReason']= $_POST['closingReason'];
    $columnArray['sub_closing_reason']= $_POST['sub_closing_reason'];
    $columnArray['status']= $_POST['status'];
    $sql = DB::sqlUpdate('aims_closing_reason', $columnArray,'where id='.$_POST['id']);
    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    ?>
    <script>
        location.href='index.php?controller=administration_main&subcontroller=administration_ClosingReason';
    </script>
<?php
}

function deleteClosingReason()
{
    $sql = 'delete from aims_closing_reason where id='.$_GET['id'];

    DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
    ?>
    <script>
        location.href='index.php?controller=administration_main&subcontroller=administration_ClosingReason';
    </script>
<?php

}




switch (@$_GET['option']) {

    case 'NewClosingReason' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        NewClosingReason();
        break;
    case 'addClosingReason' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        addClosingReason();
        break;
    case 'viewClosingReason' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        viewClosingReason();
        break;

    case 'updateClosingReason' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        updateClosingReason();
        break;
    case 'deleteClosingReason' :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        deleteClosingReason();
        break;
    default :
        Render::secureEnd($_SESSION['access_role_id'], 1);
        showSettingsOptions();
        break;
}
?>