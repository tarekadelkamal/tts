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
		
		if(strtotime($_POST['endDate'])-strtotime($_POST['startDate'])>2678400)
	  {
	    $html ='Date interval have to be less than 30 day';
	    define('OOZ_BODY', $html);
	    define('OOZ_HEADING', '');
	    Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);
	    return;

	}

		$tableRows = Render::tableData('', array('11%', '11%','11%', '11%'), array('left', 'left','left', 'left'), '', 'tdc2', array('<strong>Group :</strong>',Render::menu('GroupId' , $groupValue, $groupName,"0", 'formField',''),'Exceed SLA',Render::checkBox('exceed_sla','', '', 'formField "id="count')), 'row',' Valign="top" ') ;
		$tableRows.= Render::tableData('', array('11%', '11%','11%', '11%'), array('left', 'left','left', 'left'), '', 'tdc2', array('<strong>Start Date :</strong>',Render::textBox('startDate',$startDateStr, '20', 'formField'),'<strong>End Date :</strong>',Render::textBox('endDate',$endDateStr, '20', 'formField')), 'row',' Valign="top" ') ;
		$tableRows .=Render::tableData('', array('11%'), array('left'), '', 'tdc1', array('<input type="submit" value="Search" class="formField">'), 'row',' Valign="top" ');
	
	if($_SERVER['REQUEST_METHOD']=="POST")
	{ 
		$tableRows .= Render::tableData('', array('11%', '11%','11%','11%','11%','11%','11%','11%'), array('left', 'left','left','left','left','left','left','left'), 
		'tdcHeading', '', array('Ticket ID','Account number','Problem type','Exceeded', 'Planned date', 'Actual Date', 'Creator', 'Closer', 'Age per hours' ), 'row',' ') ;
		
		//$sql ="SELECT item_id, custom_field_22, custom_field_18, custom_field_35 FROM aims_items WHERE custom_field_3 != 'Closed' AND create_date >='".strtotime($_POST['startDate'])."' AND  create_date <='".strtotime($_POST['endDate'])."' AND custom_field_35 <> '' AND custom_field_14 = '0' ";
		
		$sql = "SELECT tf.ticket_id, i.custom_field_22, i.custom_field_18, tf.planned_date,
				tf.actual_date, u.user_name AS creator, u_closer.user_name AS closer, tf.age_date, tf.exceed_sla, tf.updated_at, tf.created_at
				FROM aims_tickets_followup AS tf
				JOIN aims_items AS i ON i.item_id = tf.ticket_id
				JOIN aims_users AS u ON u.user_id = tf.created_by
				JOIN aims_users AS u_closer ON u_closer .user_id = tf.updated_by				
				WHERE tf.created_at >='".strtotime($_POST['startDate'])."' AND  tf.created_at <='".strtotime($_POST['endDate'])."'";
		
		
		if($_POST['GroupId']!='0')
		{
			$sql .= " AND tf.group_id = '".$_POST['GroupId']."'";
		}
		if(isset($_POST['exceed_sla']))
		{
			$sql .= " AND (exceed_sla = 1  OR ((updated_at IS NULL AND now() > tf.planned_date) OR tf.actual_date > tf.planned_date)) ";
			$exceed_sla = 'Yes';
		}
		else
		{
			$sql .= " AND (exceed_sla = 0  OR ((updated_at IS NULL AND now() < tf.planned_date) OR tf.actual_date < tf.planned_date))";
			$exceed_sla = 'No';
		}
		$result= DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
		while ($row = DB::fetchArray($result)) {
			$age = ( ! empty($row['actual_date'])) ? ($row['actual_date'] - $row['created_at'])/(60*60) : (time() - $row['created_at'])/(60*60);
			$age = round($age,2);
			$class = Render::setOddEvenClass($i, 'trc1', 'trc2');
			$tableRows .= Render::tableData('', array('11%', '11%','11%','11%','11%','11%','11%','11%'), array('left', 'left','left','left','left','left','left','left'),$class, '', 
			array($row['ticket_id'],$row['custom_field_22'],$row['custom_field_18'],$exceed_sla, date('Y-m-d H:i:s', $row['planned_date']), 
			date('Y-m-d H:i:s', $row['actual_date']), $row['creator'], $row['closer'], $age  
			 ), 'row',' Valign="top" ') ;
		}
		}
		$html .= Render::table('100%', '0', '5', '0', '', $tableRows);
		$html .='</form>';
	}
	else
	{
		$html ='Only Team Leaders have access to this Page';
	}
	
		define ('OOZ_HEADING','Need follow up tickets');
		define ('OOZ_BODY', $html);
		Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);		
?>