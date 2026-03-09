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
		$columnArray = array('group_id', 'group_name');
		$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'groups', $columnArray);
		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		
		while ($row = DB::fetchArray($result)) {
		$groupValue[] = $row['group_id'];
		$groupName[] = $row['group_name'];
		}
		$condition=" WHERE custom_field_id=3";
		$columnArray = array('menu_value', 'menu_value');
		$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'custom_field_menu_values', $columnArray,$condition);
		//echo die($sql)
;		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		$statusValue[] = "0";
		$status[] = "All";
		while ($row = DB::fetchArray($result)) {
		$status[] = $row['menu_value'];
		}
		
		//////// CR# 11788 ///////
		$columnArray = array('Id', 'zone');
		$sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'Zones', $columnArray);
		//echo die($sql)
;		$result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		$zonesValue[] = "0";
		$zones[] = "All";
		while ($row = DB::fetchArray($result)) {
		 $zones[] = $row['zone'];
		 $zonesValue[]= $row['Id'];
		}
		//////// End of CR# 11788 ///////
				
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
		//section-title
		($_POST['searchType']=='')?$radioValue='typeB':$radioValue=$_POST['searchType'];
		$tableRows = Render::tableData('3', array('100%'), array('left'), '', 'section-title', array('<div><span>Search Criteria</span></div>','',''), 'row',' ') ;
		$tableRows .= Render::tableData('', array('35%', '35%','30%'), array('left', 'left','left'), '', 'tdc2', array('<strong>'.Render::radioButton('searchType', 'typeB',$radioValue,'searchRadio','').'From my group(s) to all groups :</strong>','<strong>Start Date :<br/>'.Render::textBox('startDate',$startDateStr, '20', 'formField').'</strong>','<strong>Status :<br/>'.Render::menu('statuses' ,$status,$status,$_POST['statuses'], 'formField','').'</strong>',''), 'row','  ') ;
		
		$tableRows .= Render::tableData('', array('35%', '35%','30%'), array('left', 'left','left'), '', 'tdc2', array('<strong>'.Render::radioButton('searchType', 'typeC',$_POST['searchType'],'searchRadio','').'From all groups to my group(s)</strong>','<strong>End Date :<br/>'.Render::textBox('endDate',$endDateStr, '20', 'formField').'</strong>','Zones: <br/>'.Render::menu('zones' ,$zonesValue,$zones,$_POST['zones'], 'formField','')), 'row',' ') ;

		$tableRows .=Render::tableData('', array('35%', '35%','30%'), array('left', 'left','left'), '', 'tdc1', array('<strong>'.Render::radioButton('searchType', 'typeA',$_POST['searchType'],'searchRadio','').'From one group to another group :</strong>'), 'row','  ');
		$tableRows .=Render::tableData('1', array('35%','35%','30%'), array('left','left','left'), '', 'tdc1', array('<strong><br/>From :&nbsp;&nbsp;'.Render::menu('fromGroups' ,$groupValue,$groupName,$_POST['fromGroups'], 'formField',''),'To :<br/>'.Render::menu('toGroups' ,$groupValue,$groupName,$_POST['toGroups'], 'formField',''),''), 'row',' ', 'GroupsRow" style=\'display:none;"\'');
		
		$tableRows .= Render::tableData('3', array('100%'), array('left'), '', 'section-title', array('<div><span>Group Results By</span></div>','',''), 'row',' ') ;
		
		//($_POST['groupByAgents']=='agents')? $style='style="display:none;"':$style='';
		$tableRows .=Render::tableData('', array('20%', '20%','20%','20%','20%'), array('left','left','left','left','left'), '', 'tdc2', array('Group&nbsp;:&nbsp;'.Render::menu('groupBy' ,array('','fromGroupId','toGroupId'),array('','From Group','To Group'),$_POST['groupBy'], 'formField','id="groupBy"'),'Status&nbsp;:&nbsp;'.Render::menu('groupBystatus' ,array('','status'),array('','status'),$_POST['groupBystatus'], 'formField',''),'Agent&nbsp;:&nbsp;'.Render::menu('groupByAgents' ,array('','agents'),array('','agents'),$_POST['groupByAgents'], 'formField',' id="groupByAgents"'),'Date&nbsp;:&nbsp;'.Render::menu('groupByDate' ,array('','date'),array('','date'),$_POST['groupByDate'], 'formField','')), 'row','');
		$tableRows .=Render::tableData('', array('20%'), array('left'), '', 'tdc2', array('Zone&nbsp;:&nbsp;'.Render::menu('groupByZone' ,array('','zone'),array('','zone'),$_POST['groupByZone'], 'formField','')), 'row','');
		$cellData[]='<input type="submit" value="Search" class="formField">';
		$tableRows .=Render::tableData('4','','','','tdc2',$cellData,'row');
				
		$html .= Render::table('100%', '1', '3', '2', 'report-form', $tableRows);
		$html .='</form>';
		
		if($_SERVER['REQUEST_METHOD']=="POST")
		{
		 /*if($_POST['searchType']=='typeB' || $_POST['searchType']=='typeC')
		 {
		  unset($_POST['fromGroups']);
		  unset($_POST['toGroups']);
		 }*/
		 if(strtotime($_POST['endDate'])-strtotime($_POST['startDate'])<2678400) // 60*60*24*31= 1 month
		 {
		  $sql=" select Count(T.item_id) as Counter";
		  //$groupByCondition=' GROUP BY ';
		  $outHead='<td><strong>Count</strong></td>';
		  $exportTitleArray= array ('Count'); // CR# 6500
		  if($_POST['groupBy']!='')
		  {
		   $sql.=' , group_name ';
		   if($_POST['groupBy']=='fromGroupId')
		   {
		    $outHead.='<td><strong>From Group</strong></td>';
		    $joinTable= "Left join aims_groups on group_id=fromGroupId ";
			$exportTitleArray[]= 'From Group'; // CR# 6500
		   }
		   else
		   {
		    $outHead.='<td><strong>To Group</strong></td>';
			$joinTable= " Left join aims_groups on group_id=toGroupId ";
			$exportTitleArray[]= 'To Group'; // CR# 6500
		   }		
		   $groupByCondition.=' GROUP BY '.$_POST['groupBy'].' ';
          }
		  
		  if($_POST['groupBystatus']!='')
		  {
		   $sql.=' , T.status ';
		   $outHead.='<td><strong>Status</strong></td>';
		   $exportTitleArray[]= 'Status'; // CR# 6500
		   if($_POST['groupBy']!='')
		    $groupByCondition.=' , ';
		   else
		    $groupByCondition=' GROUP BY ';
		   $groupByCondition.=' T.status';
		  }
		   
		  if($_POST['groupByAgents']!='')
		  {
		   $sql.=' , user_name ';
		   $outHead.='<td><strong>Agent</strong></td>';
		   $exportTitleArray[]= 'Agent'; // CR# 6500
		   if($_POST['groupBy']!='' || $_POST['groupBystatus']!='')
		    $groupByCondition.=' , ';
		   else
		    $groupByCondition=' GROUP BY ';
		   $groupByCondition.=' T.user_id';
		  }
		   
		  if($_POST['groupByDate']) // CR# 6500
		  {
		   $sql.=' ,DATE(FROM_UNIXTIME(transfareDate)) AS dayDate';
		   $outHead.='<td><strong>Date</strong></td>';
		   $exportTitleArray[]= 'Date'; // CR# 6500
		   if($_POST['groupBy']!='' || $_POST['groupBystatus']!='' || $_POST['groupByAgents']!='')
		    $groupByCondition.=' , ';
		   else
		    $groupByCondition=' GROUP BY ';
		   $groupByCondition.=' DATE(FROM_UNIXTIME(transfareDate))';
		  }
		  
		  if($_POST['groupByZone']!='') // CR# 11788
		  {
		   $sql.=' , Z.zone ';
		   $outHead.='<td><strong>Zone</strong></td>';
		   $exportTitleArray[]= 'Zone';
		   if($_POST['groupBy']!='')
		    $groupByCondition.=' , ';
		   else
		    $groupByCondition=' GROUP BY ';
		   $groupByCondition.=' Z.zone';
		  }
		  
		  
		  $joinTable.="  Left join aims_users on aims_users.user_id=T.user_id ";
		  $joinTable.="  Left join aims_items I on I.item_id=T.item_id LEFT JOIN aims_Pops_Zone P ON P.POPId=I.custom_field_8 LEFT JOIN aims_Zones Z ON P.Zone=Z.Id"; //CR# 11788
		  $whereCondition= " where transfareDate >='".strtotime($_POST['startDate'])."' and  transfareDate <='".strtotime($_POST['endDate'])."' " ;
		  
		  if($_POST['searchType']=='typeA') // From one group to another group
		  {
		   $whereCondition.=" AND fromGroupId=".$_POST['fromGroups']." AND toGroupId=".$_POST['toGroups'];
		  }
		  
		  if($_POST['searchType']=='typeB') // From my group(s) to all groups
		  {
		   $whereCondition.="  AND fromGroupId IN(".getUserGroups().") ";
		  }
		  
		  if($_POST['searchType']=='typeC') // From all groups to my group(s)
		  {
		   $whereCondition.=" AND toGroupId IN(".getUserGroups().") ";
		  }
		  
		  if($_POST['statuses']!='All')
		  {
		   $whereCondition.=" AND T.status='".$_POST['statuses']."'";
		  }
		  
		  ////// CR# 11788
		   if($_POST['zones']!='0')
		   { 
		    $whereCondition.= " AND Z.Id=".$_POST['zones'] ; 
		   }
		  /////////
		  
		  $sql.=' from aims_item_group_transfare T '.$joinTable.$whereCondition." ".$groupByCondition;
		  $_SESSION['SQL']=$sql; // CR# 6500
		  $_SESSION['exportTitle']=$exportTitleArray; // CR# 6500
		  //echo die($sql);
		  //echo $sql;
		  //select Count(item_id) as Counter ,DATE(FROM_UNIXTIME(transfareDate)) AS ForDate, user_name from aims_item_group_transfare Left join aims_users on aims_users.user_id=aims_item_group_transfare.user_id where transfareDate >='1377982800' and transfareDate <='1378846799' AND fromGroupId=2 AND toGroupId=31 Group by aims_item_group_transfare.user_id,DATE(FROM_UNIXTIME(transfareDate))
		  $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		
		
		$tr.= "<tr class='tdcHeading'>".$outHead."</tr>";
		$x=0;
		while ($row = DB::fetchArray($result)) {
		$class = Render::setOddEvenClass($x, 'trc1', 'trc2');
			$tr.= '<tr class="'.$class.'">';
			for($i=0;$i<count($row);$i++)
			 $tr.= "<td>".$row[$i]."</td>";
			$tr.= '</tr>';
			$x++;  
		}
		$html .= Render::table('100%', '0', '5', '5', 'tcBorder',$tr );
		$exportButton.= Render::formButton('button','exportToExcel',"Export To Excel",'formButton','onclick=window.open(\'exportExcel.php\')');
        $html .= Render::table('100%', '0', '5', '5', 'tcBorder',$exportButton);
		}
		else
		{
		  $html .='<br/><center>date interval have to be less than 1 month</center>';
		}
		
		
		$html .= Render::table('100%', '0', '5', '5', 'tcBorder',$DTr );
		
		
		 }
		 }
		 else
		 {
		 	$html ='Only team leaders have access to this Page';
		 }
		 
		define ('OOZ_HEADING','Number Of Transfered Tickets');
		define ('OOZ_BODY', $html);
		Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
		
		function getUserGroups()
		{
		 $sqlG = "select groups From aims_group_members WHERE user_id = ".$_SESSION['access_user_id'];
	     $resultOfG = DB::query($sqlG, DSN, OOZ_SET_SHOW_SQL);
	     $rowG = DB::fetchArray($resultOfG);
	     $groupArray = explode('}-{',$rowG['groups']);
	     $groupSTR   =implode(",", $groupArray);
		 $groupSTR=substr($groupSTR,0,-1);
		 $groupSTR=substr($groupSTR,1);
		 return $groupSTR;
		}
?>
<script>transferReport()</script>