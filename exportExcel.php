<?
session_start();
ob_clean();
header('Cache-control: private');
header('Content-type: text/csv');
header('Content-disposition:  attachment; filename="output.csv"');


$settings = parse_ini_file('configuration/server_settings.php');

foreach($settings as $key => $value) {
		define($key, $value);
	}

$link = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
mysql_select_db(OOZ_SET_DATABASE_NAME);
//echo $_SESSION['SQL'];
//echo $_SESSION['exportTitle'];

set_time_limit(300);
$sql = str_replace(',custom_field_28,',',',$_SESSION['SQL']);

$rs=mysql_query($sql,$link);

foreach ($_SESSION['exportTitle'] as $key)
{
	if($key!="Mobile") echo 	$key.',';
}
echo "\r\n";

while ( $row= mysql_fetch_row($rs))
{
foreach ($row as $key)
{
echo 	$key.',';
}
echo "\r\n";
}



?>