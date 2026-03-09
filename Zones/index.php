<?PHP
require_once 'reader.php';
 function parseExcel($excel_file_name_with_path)
{

    $data = new Spreadsheet_Excel_Reader();
    $data->setOutputEncoding('CP1251');
    $data->read($excel_file_name_with_path);

    //$colname=array('NAME','SKU','PROD GROUP','WAREHOUSE CODE','DATE','LENGTH','WIDTH','COLOR','WEIGHT LB','PACKAGING','COST','RETAIL','WHOLESALE','SHIPPING COST','QUANTITY','MIN INV','MAX INV','DESC');
	$colname=array('POP Id','POPName','Zones','Status','AreaCode','City');
    $startloging=false;
    $k=0;

    for ($i = 1; $i <= $data->sheets[0]['numRows']; $i++) 
	{

        for ($j = 1; $j <= $data->sheets[0]['numCols']; $j++) {

            if($data->sheets[0]['cells'][$i][$j]=='POP Id')
            {
                $startloging=true;
                break;
           }
           if($startloging)
            {
                $product[$k-1][$j-1]=$data->sheets[0]['cells'][$i][$j];
                $product[$k-1][$colname[$j-1]]=$data->sheets[0]['cells'][$i][$j];

            }

        }

        if($startloging)
        {

            $k=$k+1;

        }

    }

    return $product;

}
$arr=parseExcel('TTS Exchange.xls');
//echo '<pre>';
//print_r($arr);
//echo '</pre>';
//die;
$settings = parse_ini_file('../configuration/server_settings.php');

foreach($settings as $key => $value) {
		define($key, $value);
	}


$conn   = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
mysql_select_db(OOZ_SET_DATABASE_NAME);
		  
//$conn=mysql_connect('192.168.128.55','root','');
//mysql_select_db('tts_new');
mysql_query("TRUNCATE TABLE  `aims_Pops_Zone`");
$arr=parseExcel('TTS Exchange.xls');
$data='';
$data=array();
$i=0;
foreach($arr as $val)
{
 /*echo '<pre>';
 print_r($val);
 echo '</pre>';
 die;*/
 switch($val['Zones'])
 {
  case 'Alex':
   $zone=1;
  break;
  case 'Alex-GOV':
   $zone=2;
  break;
  case 'Daqahlia':
   $zone=3;
  break;
  case 'East Cairo':
   $zone=4;
  break;
  case 'Giza':
   $zone=5;
  break;
  case 'Gov-East Delta':
   $zone=6;
  break;
  case 'Gov-Modn El Qanah':
   $zone=7;
  break;
  case 'Gov-Shamal El Saed':
   $zone=8;
  break;
  case 'Gov-Wast Delta':
   $zone=9;
  break;
  case 'New Cairo':
   $zone=10;
  break;
  case 'Upper Egypt':
   $zone=11;
  break;
  case 'West Cairo':
   $zone=12;
  break;
  case 'SDM-Alex':
   $zone=13;
  break;
  case 'SDM-Cairo':
   $zone=14;
  break;
 }
 mysql_query("INSERT INTO `aims_Pops_Zone` (`Id`, `Zone`, `POPId`, `POPName`) VALUES (NULL, ".$zone.", ".$val['POP Id'].", '".$val['POPName']."')");
}
echo 'done';
/*$fp = fopen('file.csv', 'w');

foreach ($data as $fields) {
    fputcsv($fp, $fields);
}

fclose($fp);*/
?>