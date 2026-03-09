<?php
require_once OOZ_SET_FRAMEWORK_PATH . "/lib/ooz_render.class.php";
require_once OOZ_SET_FRAMEWORK_PATH . '/abstract/ooz_' . OOZ_SET_DB_TYPE . '_wrap.class.php';

require_once OOZ_SET_FRAMEWORK_PATH . '/lib/ooz_file.class.php';
require_once OOZ_SET_INSTALL_PATH . '/lib/ooz_actions.class.php';
if($_SESSION['TeamLeader']==1)
{
//$result=mysql_query("SELECT * FROM tickets_count LIMIT 0,30");
 $columnArray = array('ticket_count', 'creation_date');
 $sql = DB::sqlSelect(OOZ_SET_TABLE_PREFIX . 'tickets_count  ORDER BY creation_date DESC LIMIT 0,30', $columnArray);
 $result = DB::query($sql, DSN, OOZ_SET_SHOW_SQL);
 $ticketCounter[] = "";
 $ticketsDate[] = "";
 $count=0;
 $tableRows = Render::tableData('', array('15%','85%'), array('left','left'), 'tdcHeading', '', array('<strong>Tickets Counter </strong>','<strong>Date</strong>'), 'row','');
 while ($row = DB::fetchArray($result)) {
  //echo 'dddddddddd='.$row['ticket_count'].'<br>';
   //$ticketCounter[] = $row['ticket_count'];
   //$ticketsDate[] = $row['creation_date'];
   $class = Render::setOddEvenClass($count, 'trc1', 'trc2');
   $tableRows .=Render::tableData('', array('15%','85%'), array('left','left'), $class, '', array($row['ticket_count'], $row['creation_date']), 'row',' Valign="top"');   
   $count++;   
 }
 $html = '<div class="padding-all">'.Render::table('100%', '0', '5', '0', 'dublecell-list', $tableRows).'</div>';
}
else 
{
  $html ='Only Team Leaders have access to this Page';
}
	
 define ('OOZ_HEADING','Number Of Transferred Tickets');
 define ('OOZ_BODY', $html);
 Render::renderPage('all_actions', OOZ_SET_INSTALL_PATH, OOZ_SET_LANGUAGE, OOZ_SET_THEME, OOZ_SET_CACHED);

?>