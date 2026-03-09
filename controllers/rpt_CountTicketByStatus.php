<?php 
require_once OOZ_SET_FRAMEWORK_PATH . "/lib/ooz_render.class.php";
require_once OOZ_SET_FRAMEWORK_PATH . '/abstract/ooz_' . OOZ_SET_DB_TYPE . '_wrap.class.php';
require_once OOZ_SET_FRAMEWORK_PATH . '/lib/ooz_shared.class.php';
require_once OOZ_SET_FRAMEWORK_PATH . '/lib/ooz_file.class.php';
require_once OOZ_SET_INSTALL_PATH . '/lib/ooz_actions.class.php';
if($_SESSION['TeamLeader']==1)
{

$html = Render::startForm('index.php?controller=' . $_GET['controller'].'&subcontroller='. $_GET['subcontroller'],'POST','repform');
		// Show Query Option 
		
	 $sqlG = "select groups From aims_group_members WHERE user_id = ".$_SESSION['access_user_id'];
	 $resultOfG = DB::query($sqlG, DSN, OOZ_SET_SHOW_SQL);
	 $rowG = DB::fetchArray($resultOfG);
	 $groupArray = explode('}-{',$rowG['groups']);
	 $groupSTR   =implode(",", $groupArray);
	 $groupSTR=substr($groupSTR,0,-1);
	 $groupSTR=substr($groupSTR,1);
			

			
			
		$columnArray = array('group_id', 'group_name');
		$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups where group_id in ('.$groupSTR.')', $columnArray);
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		while ($row = DB::fetchArray($result)) {
		$groupValue[] = $row['group_id'];
		$groupName[] = $row['group_name'];
		}
       
		$tableRows = Render::tableData('', array('10%', '10%','80%'), array('left', 'left','left'), '', 'tdc1', array('<strong>Group :</strong>',Render::menu('GroupId' , $groupValue, $groupName,"0", 'formField',''),'<input type="submit" value="Search" class="formField margin-left">' ), 'row',' Valign="top" ') ;
		$html .= Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
		$html .='</form>';
		$tableRows="";
		if($_SERVER['REQUEST_METHOD']=="POST")
		{
		$tableRows = Render::tableData('', '', array('left', 'left'), 'tdcHeading', '', array('Status','Count'), 'row',' Valign="top" ') ;
		
		$sql="select count(item_id) as Counter ,custom_field_3 as Status  from aims_items where   custom_field_3 !='Closed' and group_security ='".$_POST['GroupId']."' group by custom_field_3";
		$result= DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		$i=0;
		while ($row = DB::fetchArray($result)) {
		$class = Render::setOddEvenClass($i, 'trc1', 'trc2');
		$tableRows .= Render::tableData('', '', array('left', 'left'), $class, '', array($row['Status'],$row['Counter']), 'row',' Valign="top" ') ;
		 $i++;
		}
		
		}
		$html .= Render::table('100%', '0', '5', '0', 'dublecell-list', $tableRows);
		}
		else
		{
			$html ='Only Team Leaders have access to this Page';
		}
		
		
		define ('OOZ_HEADING','Groups\' Tickets View');
		define ('OOZ_BODY', $html);
		Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
		
?>