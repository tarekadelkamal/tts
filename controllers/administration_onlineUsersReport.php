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
	while ($row = DB::fetchArray($result))
	{
	 $groupValue[] = $row['group_id'];
	 $groupName[] = $row['group_name'];
	 $groupData[$row['group_id']]=$row['group_name'];
	}
    
	$condition=" WHERE custom_field_id=3";
	$columnArray = array('menu_value', 'menu_value');
	$sqlStatus = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', $columnArray,$condition);
	$resultStatus = DB::query($sqlStatus, DSN, OOZ_SET_SHOW_SQL);
	//$statusValue[] = "";
	//$status[] = "";
	$statusValue[] = "0";
	$status[] = "All";
	while ($rowStatus = DB::fetchArray($resultStatus))
	{
	 $status[] = $rowStatus['menu_value'];
	}
		 
	if($_POST['startDate'])
	{
	 $startDateStr=date('d-m-Y',strtotime($_POST['startDate']))." 00:00:00";
	}
	else
	{
	 $startDateStr=date('d-m-Y')." 00:00:00";
	}
		
	if($_POST['endDate'])
	{
	 $endDateStr=date('d-m-Y',strtotime($_POST['endDate']))." 23:59:59";
	}
	else
	{
	 $endDateStr=date('d-m-Y')." 23:59:59";
	}
	
	($_POST['searchType']=='')?$radioValue='typeA':$radioValue=$_POST['searchType'];
	$tableRows = Render::tableData('5', array('100%'), array('left'), '', 'section-title', array('<div><span>Search Criteria</span></div>','',''), 'row',' ') ;
	$tableRows.= Render::tableData('', array('10%', '20%','30%','10%','30%'), array('left','left','left','left','left'), '', 'tdc1', array('<strong>Search for? :</strong>',Render::radioButton('searchType', 'typeA',$radioValue,'reportRadio','').'Online duration per agent  '.Render::radioButton('searchType', 'typeB',$_POST['searchType'],'reportRadio','').'Total assigned tickets per agent&nbsp;&nbsp;&nbsp;',Render::radioButton('searchType', 'typeC',$_POST['searchType'],'reportRadio','').'Total transfered tickets per agent&nbsp;&nbsp;&nbsp;',Render::radioButton('searchType', 'typeD',$_POST['searchType'],'reportRadio','').'Total closed tickets per agent ','',''), 'row',' Valign="top" '); 
	$tableRows.= Render::tableData('', array('10%', '20%','30%','10%','30%'), array('left','left','left','left','left'), '', 'tdc1', array('<strong>Group :</strong>',Render::menu('GroupId' , $groupValue, $groupName,$_POST['GroupId'], 'formField',''),'<strong>Start Date :&nbsp;&nbsp;&nbsp;</strong>'.Render::textBox('startDate',$startDateStr, '20', 'formField'),'<strong>End Date :&nbsp;&nbsp;&nbsp;</strong>'.Render::textBox('endDate',$endDateStr, '20', 'formField')), 'row',' Valign="top"');
	//$tableRows.= Render::tableData('', array('10%','10%','10%','10%','10%'),array('left','left','left', 'left','left'), '', 'tdc1', array('<strong>Start Date :</strong>',Render::textBox('startDate',$startDateStr, '20', 'formField'),'xxxxxDDDxxxxxx','<strong>End Date :</strong>',Render::textBox('endDate',$endDateStr, '20', 'formField') ), 'row',' Valign="top" ') ;
	$tableRows.= Render::tableData('', array('10%', '20%','30%','10%','30%'), array('left','left','left','left','left'), '', 'tdc1', array('<strong>Status :</strong>',Render::menu('statuses' ,$status,$status,$_POST['statuses'], 'formField',''),'' ), 'row',' Valign="top"', 'StatusesRow" style=\'display:none;"\'');
	
	$tableRows.= Render::tableData('3', array('100%'), array('left'), '', 'tdc1', array('<input type="submit" value="Search" class="formField margin-left">'), 'row',' Valign="top"');
	$html .= Render::table('100%', '0', '5', '0', 'tcBorder', $tableRows);
	$html .='</form>';
	$tableRows="";
	if($_SERVER['REQUEST_METHOD']=="POST")
	{
	 if(strtotime($_POST['endDate'])-strtotime($_POST['startDate'])<2678400) // 60*60*24*31= 1 month
	 {
	  $tableRows = Render::tableData('3', array('100%'), array('left'), '', 'section-title', array('<div><span>Search Results</span></div>'), 'row',' ');
	  //$tableRows.= Render::tableData('', array('20%','20%','60%'), array('left', 'left','left'), 'tdcHeading', '', array('User Name','Name','Total Online Time(HH:MM)'), 'row',' Valign="top" ');
	  $outHead='<td><strong>User Name</strong></td>
	            <td><strong>Name</strong></td>';
	  switch($_POST['searchType'])
	  {
	   case 'typeA':
	    //$sql="select user_name,CONCAT(first_name,' ',last_name) as Name, sum(offline-users_online_intervals.online) as totalTime from users_online_intervals LEFT JOIN aims_users ON users_online_intervals.userID= aims_users.user_id  where groupID =".$_POST['GroupId']." AND offline!='' AND users_online_intervals.online>='".strtotime($_POST['startDate'])."' AND offline<='".strtotime($_POST['endDate'])."' group by userID";
		$sql='SELECT user_name,CONCAT(first_name," ",last_name) as Name, sum(offline-users_online_intervals.online) as totalTime ';
		$tableName=' users_online_intervals ';
		$joinTable=' LEFT JOIN aims_users ON users_online_intervals.userID= aims_users.user_id ';
		$whereCondition=' WHERE groupID ='.$_POST["GroupId"].' AND offline!="" AND users_online_intervals.online>="'.strtotime($_POST["startDate"]).'" AND offline<="'.strtotime($_POST["endDate"]).'" ';
		$groupByCondition=' GROUP BY userID';
		$outHead.='<td><strong>Total Online Time(HH:MM)</strong></td>';
	   break;
	   
	   case 'typeB':
	    $sql='SELECT user_name, CONCAT(first_name," ",last_name) as Name, Count(item_id) as Counter, status_text ';
		$tableName=' aims_core_log';
		$joinTable=' LEFT JOIN aims_users ON security_id=user_id ';
		$whereCondition=' WHERE support_group ="'.$groupData[$_POST["GroupId"]].'" AND create_date>="'.strtotime($_POST['startDate']).'" AND create_date<="'.strtotime($_POST['endDate']).'"';
		$groupByCondition=' GROUP BY security_id'; 
		if($_POST['statuses'] && $_POST['statuses']!='All')
		 $whereCondition.= ' AND status_text="'.$_POST['statuses'].'"';
		if($_POST['statuses'])
		 $groupByCondition.=' , status_text';
		 $outHead.='<td><strong>Count</strong></td>
		 <td><strong>Status</strong></td>';
	   break;
	   
	   case 'typeC':
	    $sql='SELECT user_name, CONCAT(first_name," ",last_name) as Name, Count(item_id) as Counter ';
	    $tableName=" aims_item_group_transfare ";
		$joinTable=' LEFT JOIN aims_users ON aims_users.user_id=aims_item_group_transfare.	user_id ';
		$whereCondition=' WHERE fromGroupId ="'.$_POST["GroupId"].'" AND transfareDate>="'.strtotime($_POST['startDate']).'" AND transfareDate<="'.strtotime($_POST['endDate']).'"';
		$groupByCondition=' GROUP BY aims_item_group_transfare.user_id';
		$outHead.='<td><strong>Count</strong></td>';
	   break;
	   
	   case 'typeD':
	    $sql='SELECT user_name, CONCAT(first_name," ",last_name) as Name,Count(item_id) as Counter ';
	    $tableName=" aims_items ";
		$joinTable=' LEFT JOIN aims_users ON user_security=user_id ';
		$whereCondition=' WHERE custom_field_3 ="closed" AND group_security='.$_POST['GroupId'].' AND create_date>="'.strtotime($_POST['startDate']).'" AND create_date<="'.strtotime($_POST['endDate']).'"';
		$groupByCondition=' GROUP BY user_security';
		$outHead.='<td><strong>Count</strong></td>';
	 }  
	  $sql.='FROM'.$tableName.$joinTable.$whereCondition.$groupByCondition;
	  //echo die($sql);
	  //echo $sql;
	  $result= DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
	  $i=0;
	  /*while ($row = DB::fetchArray($result)) 
	  {
	   $class = Render::setOddEvenClass($i, 'trc1', 'trc2');
	   $tableRows .= Render::tableData('',  array('10%','10%','80%'), array('left', 'left','left'), $class, '', array($row['user_name'],$row['Name'],gmdate('H:i',$row['totalTime'])), 'row',' Valign="top" ') ;
	   $i++;
	  }*/
	  $tr.= "<tr class='tdcHeading'>".$outHead."</tr>";
	  $x=0;
	  while ($row = DB::fetchArray($result))
	  {
	   $class = Render::setOddEvenClass($x, 'trc1', 'trc2');
	   $tr.= '<tr class="'.$class.'">';
	   for($i=0;$i<count($row);$i++)
	   {
	    if($_POST['searchType']=='typeA' && $i==2)
		 $tr.= "<td>".gmdate('H:i',$row[2])."</td>";
		else
		 $tr.= "<td>".$row[$i]."</td>";
	   }	
	   $tr.= '</tr>';
	   $x++;  
	  }
	  $html .= Render::table('100%', '0', '5', '0', 'tcBorder', $tr);
    }
	else
	{
	 $html .='<br/><center>date interval have to be less than 1 month</center>';
	}
   }
  }
  else
  {
   $html ='Only Team Leaders have access to this Page';
  }
  
  define ('OOZ_HEADING','Online duration per agent');
  define ('OOZ_BODY', $html);
  Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);		
  //echo '<script>AgentReport()<//script>';
?>