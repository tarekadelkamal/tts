<?
$settings = parse_ini_file('configuration/server_settings.php');

foreach($settings as $key => $value) {
		define($key, $value);
	}


$link   = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
		  mysql_select_db(OOZ_SET_DATABASE_NAME);
		  mysql_query('TRUNCATE TABLE  simbaFTTH',$link);
		  
$strSQL = "select * from smb_vwftthcustomercontact ftth inner join smb_customers c on c.customerid=ftth.customerid 
inner join shr_objects sh on sh.objectid=c.objectid and sh.active=true";
$pgdb = pg_Connect( "host=".SMBHOST." port=".SMBPORT." dbname=".SMBDB." user=".SMBUSER." password=".SMBPASSWORD."" );
				$result = pg_Exec( $pgdb, $strSQL );
				//$arr = Array();
				$i=0;
				while($row = pg_fetch_array($result)){
				mysql_query("INSERT INTO  simbaFTTH (customerid,name,description,address,homephone,workphone,mobile1,mobile2,fax,ftthphone,areacode,phonenumber,lineowner,ftthexchangeid,ftthexchange,speed,ftthinstallationbuildingnumber,ftthcompoundid,compoundname)VALUES (
'".$row['customerid']."', '".$row['name']."','".$row['description']."','".$row['address']."','".$row['homephone']."','".$row['workphone']."','".$row['mobile1']."','".$row['mobile2']."','".$row['fax']."','".$row['ftthphone']."','".$row['areacode']."','".$row['phonenumber']."','".$row['lineowner']."','".$row['ftthexchangeid']."','".$row['ftthexchange']."','".$row['speed']."',  '".$row['ftthinstallationbuildingnumber']."','".$row['ftthcompoundid']."','".$row['compoundname']."'
)",$link);
          
				/*
			$arr[$i]['custom_field_22'] = $row[0];
			$arr[$i]['areacode'] = $row[10];						//areacode
			$arr[$i]['custom_field_45'] = '';						//username	
			$arr[$i]['custom_field_26'] = '';						//mail
			$arr[$i]['custom_field_27'] = $row[1];						//contact name
			$contPhone = explode("-",$row[4]);
			if( sizeof($contPhone) == "2" ) {
			$arr[$i]['custom_field_29'] = $contPhone[1];			//contact phone
			}else {
			$arr[$i]['custom_field_29'] =$contPhone[0];				//contact phone
			}	

			$ftthPhone = explode("-",$row[9]);
			if( sizeof($contPhone) == "2" ) {
			$arr[$i]['custom_field_25'] = $ftthPhone[1];			//contact phone
			}else {
			$arr[$i]['custom_field_25'] =$ftthPhone[0];				//contact phone
			}	
				
			
			$mobile = str_replace('-','',$row[6]);
			$arr[$i]['custom_field_28'] = $mobile;				//mobile
			$arr[$i]['custom_field_32'] = $row[12];				//line owner
			
			$arr[$i]['custom_field_33'] = $row[15];   //DSL speed
			$arr[$i]['custom_field_51'] = $row[16];
			$arr[$i]['custom_field_15'] = $row[18];
			$arr[$i]['custom_field_15'] = $row[18];
		    $i++;
			*/
	               }
				  // echo '<pre>';
				  // print_r($arr);
				   
			  
		  
?>