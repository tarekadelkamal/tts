<?php

/**
 * Search for customer in CRM unsing:
 * 1. subscription ref.
 * 2. ADSL phone no.
 * 3. ADSL user name.
 */


header("Cache-Control: no-cache, must-revalidate");
header("Expires: Sat, 26 Jul 1997 05:00:00 GMT");
$settings = parse_ini_file('configuration/server_settings.php');
foreach($settings as $key => $value) {
    define($key, $value);
}
switch ($_REQUEST['func']) {
    case "searchForCustomer":
        searchForCustomer();

        break;
    case "searchForFTTHCustomer":
        searchForFTTHCustomer();
        break;

    case "replaceONT":
        replaceONT();
        break;

    case "searchForDomainCustomer":
        searchForDomainCustomer();
        break;

    case "searchForofflineCustomer":
        searchForofflineCustomer();

        break;
    case "searchForofflineFTTHCustomer":
        searchForofflineFTTHCustomer();
        break;

    case "searchForofflineDomainCustomer":
        searchForofflineDomainCustomer();
        break;

    case "searchForWIFICustomer":
        searchForWIFICustomer();

        break;

    case "searchForEVDOCustomer":
        searchForEVDOCustomer();

        break;

    case "supporter_list" :
        supporterList($_GET['val']);

        break;
    case "closingReasonByPlatformAndProblem" :
        closingReasonByPlatformAndProblem($_GET['val']);
        break;

    case "ClosingReasonsByProblem":
        ClosingReasonsByProblem();
        break;

    case "loadManagers":
        managersMenu();
        break;

    case "loadplatforms":
        platformsMenu();
        break;

    default:
        makeError("No function specified.");

        break;
}

function searchForWIFICustomer(){
    require_once('controllers/nusoap.php');
    $client = new nusoap_client('http://webservice.tedata.net/WIFI.asmx?WSDL', true);
    $resofWIFI = $client->call("GetWIFIUserInfo", array("UserName" => $_POST['username'],"UserMobile" =>$_POST['mobile'],"StuffUN" =>'TEDATAOPSDEPT',"StuffPass" =>'$ConfUSInfo@WIFI$'));
    $wifidataarray=split(',',$resofWIFI['GetWIFIUserInfoResult']);
    for($i=0;$i<count($wifidataarray);$i++)
    {
        $wifidataarray[$i]=split('=',$wifidataarray[$i]);
    }

    $arr['custom_field_22'] = $wifidataarray[0][1];
    $arr['custom_field_45'] = $wifidataarray[1][1];
    $arr['custom_field_28'] = $wifidataarray[2][1];
    $arr['custom_field_26'] = $wifidataarray[3][1];
    $arr['custom_field_27'] = $wifidataarray[4][1].' '.$wifidataarray[5][1];
    $arr['custom_field_38']	= '0';
    $arr['custom_field_37']	= '0';
    $arr['custom_field_39']	= '0';
    $arr['custom_field_40']	= '0';
    $arr['custom_field_50']	= '0';
    $arr['custom_field_8']	= '0';
    $arr['custom_field_25'] = '0';
    foreach($arr AS $k => $v) {
        echo "$k:$v\n";
    }
}

function searchForEVDOCustomer()
{
    //customerid = 126266 , areacode = 2 and phonenumber = 38341616
    $SQL="Select * from smb_vwevdocustomercontact  ";
    $ADSLPhoneNumber = $_POST['ADSLPhoneNumber'];
    $SubscriptionId = $_POST['AccountNumber'];
    $in = false;
    if($SubscriptionId!='')
    {
        $SQL = $SQL." WHERE customerid = $SubscriptionId";
        $in = true;
    }
    else
    {
        if($ADSLPhoneNumber<>'')
        {
            $phonenumber = explode("-", $ADSLPhoneNumber);
            if($phonenumber != '-' && $phonenumber != '')
            {
                if( sizeof($phonenumber) == "2" )
                {
                    $SQL = $SQL." WHERE areacode = ".$phonenumber[0]." AND phonenumber = ".$phonenumber[1];
                    $in = true;
                }
                else
                {
                    $SQL = $SQL." WHERE phonenumber = ".$phonenumber[0];
                    $in = true;
                }
            }
        }
    }
    //echo die($SQL);
    if($in)
    {
        $pgdb = pg_Connect( "host=".SMBHOST." port=".SMBPORT." dbname=".SMBDB." user=".SMBUSER." password=".SMBPASSWORD."");
        $result = pg_Exec( $pgdb, $SQL);
        //echo die($result.);
        $arr = Array();
        if($row = pg_fetch_row($result))
        {
            //print_r($row);
            $arr['custom_field_22']=$row[0]; // customer Number
            $arr['custom_field_27']=$row[1]; // customer Name
            $arr['custom_field_29']=$row[4]; // home phone
            $arr['custom_field_28']=$row[6]; // Mobile
            $EVDOPhone= explode('-', $row[9]);
            //echo $row[9].'dddddddddddd<br/>';
            if(is_array($EVDOPhone))
            {
                $arr['areacode'] = $EVDOPhone[0]; // Area Code
                $arr['custom_field_25']=$EVDOPhone[1]; // EVDO Phone
            }
            else
            {
                $arr['custom_field_25']=$row[9]; // EVDO Phone
            }
            $arr['custom_field_32']=$row[12]; // Line Owner
            $arr['custom_field_31']=$row[14]; // EVDO Exchange
            $arr['custom_field_33']=$row[15]; // Speed
            $arr['custom_field_38']=0; // DSLAM
            $arr['custom_field_37']=0; // Frame
            $arr['custom_field_39']=0; // Crad
            $arr['custom_field_40']=0; // Port
        }
    }
    foreach($arr AS $k => $v)
    {
        echo "$k:$v\n";
    }
}

function searchForCustomer() // CR# 13229
{
    $ADSLPhoneNumber = $_POST['ADSLPhoneNumber'];
    $ADSLUserName = $_POST['username'];
    $SubscriptionId = $_POST['AccountNumber'];
    if($ADSLPhoneNumber!='')
    {
        $phonenumber = explode("-", $ADSLPhoneNumber);
        if( sizeof($phonenumber) == "2" )
        {
            $sqlSelect="SELECT * FROM  SimbaADSL WHERE  dslphone ='".$phonenumber[1]."' and areacode='".$phonenumber[0]."'";
        }
        else
        {
            $sqlSelect="SELECT * FROM  SimbaADSL WHERE  dslphone ='".$ADSLPhoneNumber."'";
        }
    }
    elseif($SubscriptionId!='')
    {
        $sqlSelect="SELECT * FROM  SimbaADSL WHERE  customerid ='".$SubscriptionId."'";
    } else {
        return;
    }
    $link = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
    mysql_select_db(OOZ_SET_DATABASE_NAME);
    $result = mysql_query($sqlSelect,$link);
    $num=mysql_num_rows($result);
    if($num>0) {
        if ($_POST['bulkCreate'] == 'yes') {
            return searchForofflineCustomer($result);
        }
        searchForofflineCustomer($result);
    } else {
        if ($_POST['bulkCreate'] == 'yes') {
            return searchSimbaADSL();
        }
        searchSimbaADSL();
    }

}

function searchSimbaADSL(){
    require_once('controllers/nusoap.php');
    $ADSLPhoneNumber = $_POST['ADSLPhoneNumber'];
    $ADSLUserName = $_POST['username'];
    $SubscriptionId = $_POST['AccountNumber'];
    $in = false;
    if($SubscriptionId<>''){
        $whereCondition = " WHERE cst.customerid = $SubscriptionId";
        $in = true;
    }else
        if($ADSLPhoneNumber<>''){
            $phonenumber = explode("-", $ADSLPhoneNumber);
            if($phonenumber != '-' && $phonenumber != ''){
                if( sizeof($phonenumber) == "2" ) {
                    $whereCondition = " WHERE aap.areacode =".$phonenumber[0]." and aap.phonenumber=".$phonenumber[1];
                    $in = true;
                }
                else {
                    $whereCondition = " WHERE aap.phonenumber=".$phonenumber[0];
                    $in = true;
                }

            }

        }else if($ADSLUserName<>''){
            $whereCondition = " WHERE cst.customerid =".$ADSLUserName;
            $in = true;
        }
    $strSQL = "(
SELECT cst.customerid, cstobj.name, dist.description, rslobj.name  as Reseller_Name ,

                                (CASE WHEN cnt.buildingnumber IS NULL THEN '' ELSE cnt.buildingnumber END) || (CASE WHEN cnt.streetname IS NULL THEN '' ELSE cnt.streetname END) || ', ' || (CASE WHEN dist.description IS NULL THEN '' ELSE dist.description END) || ', ' || (CASE WHEN city.description IS NULL THEN '' ELSE city.description END) || ', Flat : ' ||(CASE WHEN cnt.flatnumber IS NULL THEN '' ELSE cnt.flatnumber END)  AS address,

                                (CASE WHEN cnt.homephoneareacode IS NULL THEN '' ELSE cnt.homephoneareacode::text END) || '-' || (CASE WHEN cnt.homephonenumber IS NULL THEN '' ELSE cnt.homephonenumber::text END ) as homephone ,

                                (CASE WHEN cnt.workphoneareacode IS NULL THEN '' ELSE cnt.workphoneareacode::text END) || '-' || (CASE WHEN cnt.workphonenumber IS NULL THEN '' ELSE cnt.workphonenumber::text END ) as workphone,

                                (CASE WHEN cnt.mobile1networkprefix IS NULL THEN '' ELSE cnt.mobile1networkprefix::text END) || '-' || (CASE WHEN cnt.mobile1number IS NULL THEN '' ELSE cnt.mobile1number::text END ) as mobile1,

                                (CASE WHEN cnt.mobile2networkprefix IS NULL THEN '' ELSE cnt.mobile2networkprefix::text END) || '-' || (CASE WHEN cnt.mobile2number IS NULL THEN '' ELSE cnt.mobile2number::text END ) as mobile2,

                                (CASE WHEN cnt.faxareacode IS NULL THEN '' ELSE cnt.faxareacode::text END) || '-' || (CASE WHEN cnt.faxnumber IS NULL THEN '' ELSE cnt.faxnumber::text END ) as fax ,

                                ( CASE WHEN localloop THEN 'Local Loop' Else ( aap.areacode || '-' || aap.phonenumber ) end) as dslphone,

                                aap.areacode,

                                (CASE WHEN localloop THEN 'Local Loop' Else aap.phonenumber::text END ) as phonenumber,

                                (lineownerfirstname || ' ' || (CASE WHEN lineownermiddlename IS NULL THEN '' ELSE lineownermiddlename END) || ' ' || (CASE WHEN lineownerlastname IS NULL THEN '' ELSE lineownerlastname END) ) as lineowner,

                                aap.adslexchangeid, aap.emailusername, (CASE WHEN cst.isflex THEN 'FLEX' ELSE 'NORMAL' END ) as model,

                                (CASE WHEN (position('Basic' in p.name) <> 0) Then '1'

                                 WHEN (position('Bronze' in p.name) <> 0) Then '2'

                                 WHEN (position('Silver' in p.name) <> 0) Then '3'

                                 WHEN (position('Gold' in p.name) <> 0) Then '4'

                                 WHEN (position('Platinum' in p.name) <> 0) Then '5'

                                 WHEN (position('Business' in p.name) <> 0) Then '6'

         ELSE ''

                                 END) AS hostingpackage,

                                 (CASE WHEN p.name ilike '%ADSL%limit%' THEN '1' ELSE '0' END) as limited,

                                 (CASE WHEN p.name ILIKE '%khadamaty%' THEN '1' ELSE '0' END) as khadamaty,

                                 p.downloadspeed || '/' || p.uploadratio AS speedName,
                                 oc.objectcategoryid as segmentation_category, (case when oc2.objectcategoryid is not null then true
when p.name ilike '%vdsl%' then true else false End) as vdsl_flag

                                FROM smb_customers cst

                                INNER JOIN smb_accounts acc ON (cst.customerid = acc.customerid and acc.serviceid IN (69, 48, 325))

                                LEFT JOIN smb_adslaccountproperties aap ON (acc.accountid = aap.accountid)

                                INNER JOIN shr_objects cstobj ON (cst.objectid = cstobj.objectid)

                                INNER JOIN smb_contacts cnt ON (cst.contactid = cnt.contactid)

                                LEFT JOIN smb_vwpackages p ON (p.packageid = acc.packageid)

                                LEFT JOIN (shr_districts dist INNER JOIN shr_cities city ON (dist.cityid = city.cityid) )  ON (cnt.districtid = dist.districtid)
                                LEFT JOIN shr_objectcategories oc on oc.objectid = cst.objectid and oc.objectcategoryid = 3202
                                LEFT JOIN shr_objectcategories oc2 ON oc2.objectid = cst.objectid AND oc2.objectcategoryid = 3355
                                LEFT JOIN smb_customers rslCst on cst.bcustomerid = rslCst.customerid
                                LEFT JOIN shr_objects rslobj on rslCst.objectid = rslobj.objectid
--WHERE cst.customerid =1564660
--WHERE aap.areacode =84 and aap.phonenumber=6770884
".$whereCondition."
)
UNION
(
SELECT cst.customerid, cstobj.name, dist.description, rslobj.name as Reseller_Name,

                                cor.address  AS address,

                                cor.phone1 as homephone ,

                                cor.phone2 as workphone,

                                cor.phone3 as mobile1,

                                cor.phone4 as mobile2,

                                cor.fax1 as fax ,

                                ( CASE WHEN localloop THEN 'Local Loop' Else ( aap.areacode || '-' || aap.phonenumber ) end) as dslphone,

                                aap.areacode,

                                (CASE WHEN localloop THEN 'Local Loop' Else aap.phonenumber::text END ) as phonenumber,

                                (lineownerfirstname || ' ' || (CASE WHEN lineownermiddlename IS NULL THEN '' ELSE lineownermiddlename END) || ' ' || (CASE WHEN lineownerlastname IS NULL THEN '' ELSE lineownerlastname END) ) as lineowner,

                                aap.adslexchangeid, aap.emailusername, (CASE WHEN cst.isflex THEN 'FLEX' ELSE 'NORMAL' END ) as model,

                                (CASE WHEN (position('Basic' in p.name) <> 0) Then '1'

                                 WHEN (position('Bronze' in p.name) <> 0) Then '2'

                                 WHEN (position('Silver' in p.name) <> 0) Then '3'

                                 WHEN (position('Gold' in p.name) <> 0) Then '4'

                                 WHEN (position('Platinum' in p.name) <> 0) Then '5'

                                 WHEN (position('Business' in p.name) <> 0) Then '6'

         ELSE ''

                                 END) AS hostingpackage,

                                 (CASE WHEN p.name ilike '%ADSL%limit%' THEN '1' ELSE '0' END) as limited,

                                 (CASE WHEN p.name ILIKE '%khadamaty%' THEN '1' ELSE '0' END) as khadamaty,

                                 p.downloadspeed || '/' || p.uploadratio AS speedName,
                                 oc.objectcategoryid as segmentation_category, (case when oc2.objectcategoryid is not null then true when
p.name ilike '%vdsl%' then true Else false End) as vdsl_flag

                                FROM smb_customers cst

                                INNER JOIN smb_accounts acc ON (cst.customerid = acc.customerid and acc.serviceid IN (69, 48, 325))

                                LEFT JOIN smb_adslaccountproperties aap ON (acc.accountid = aap.accountid)

                                INNER JOIN shr_objects cstobj ON (cst.objectid = cstobj.objectid)

                                INNER JOIN smb_corporates cor ON (cst.corporateid = cor.corporateid)

                                LEFT JOIN smb_vwpackages p ON (p.packageid = acc.packageid)

                                LEFT JOIN (shr_districts dist INNER JOIN shr_cities city ON (dist.cityid = city.cityid) )  ON (cor.districtid = dist.districtid)
                                LEFT JOIN shr_objectcategories oc on oc.objectid = cst.objectid and oc.objectcategoryid = 3202
                                LEFT JOIN shr_objectcategories oc2 ON oc2.objectid = cst.objectid AND oc2.objectcategoryid = 3355
                                LEFT JOIN smb_customers rslCst on cst.bcustomerid = rslCst.customerid
                                LEFT JOIN shr_objects rslobj on rslCst.objectid = rslobj.objectid
--WHERE cst.customerid =1564660
--WHERE aap.areacode =84 and aap.phonenumber=6770884
".$whereCondition."
)";
    //echo die($strSQL);

    if($in){

        //$pgdb = pg_Connect( "host=212.103.165.40 port=5432 dbname=Intranet2 user=webuser password=ImagineIt" );
        $pgdb = pg_Connect( "host=".SMBHOST." port=".SMBPORT." dbname=".SMBDB." user=".SMBUSER." password=".SMBPASSWORD."" );
        $result = pg_Exec( $pgdb, $strSQL );
        $arr = Array();

        if($row = pg_fetch_row($result)){
            //print_r($row);
            $arr['custom_field_22'] = $row[0];
            if($row[9]=='Local Loop')
            {
                $dslPhone[0] ='2';
                $dslPhone[1] ='0';
            }
            else
            {
                $dslPhone = explode("-", $row[10]);
            }
            $arr['areacode'] = $dslPhone[0];						//areacode
            $arr['custom_field_25'] = $dslPhone[1];					//dslphone
            //$arr['custom_field_31'] = $row[2];					//pop name
            $arr['custom_field_45'] = $row[15];						//username
            $arr['custom_field_26'] = $row[15]."@tedata.net.eg";	//mail
            $arr['custom_field_27'] = $row[1];
            if ($row[22] == 't')
            {
                $arr['custom_field_55'] = 1;                    //VDSL Value
            }
            if($row[21]==3202) // CR# 6445, 3202 is defined value at SIMBA
            {
                $arr['custom_field_23'] ='YES';
            }
            //contact name
            $contPhone = explode("-",$row[5]);
            if( sizeof($contPhone) == "2" ) {
                $arr['custom_field_29'] = $contPhone[1];			//contact phone
            }else {
                $arr['custom_field_29'] =$contPhone[0];				//contact phone
            }
            //$arr[''] = $row[3];									//address
            $mobile = str_replace('-','',$row[7]);
            $arr['custom_field_28'] = $mobile;				//mobile
            $arr['custom_field_32'] = $row[13];						//line owner
            $arr[9] = $row[16];						//model
            $arr[10]= $row[14];

            ////////// CR# 3151 //////////////////////////////
            if($row[3])
            {
                $arr['custom_field_36'] =$row[3];
            }
            ////////// End o CR# 3151 ////////////////////////

        }

        //calling matrix pop details
        //$client = new nusoap_client('http://matrix-int/webservice/server.php?wsdl', true);
        /*
      * get EMS order ID from EMS --Ali Farag.
      * Date: 13-7-2016
* CR# 21330
     */
        $ems_order_id = get_ems_order_id($ADSLPhoneNumber, $arr['custom_field_22']);
        if($ems_order_id)
        {
            $arr['custom_field_56'] = $ems_order_id;
        }
        /**************End OF CR# 21330*******************/


        if($ADSLPhoneNumber <> '')
        {
            $client = new nusoap_client(MATRIXURL.'webservice/server.php?wsdl', true);
            $resofpop = $client->call("getCustomerPortByPhone", array("cityCode" => $_POST['ADSLAreaCode'],"phone" =>$ADSLPhoneNumber));
            $arr['custom_field_38']	= $resofpop['dslamNo'];
            $arr['custom_field_37']	= $resofpop['frame'];
            $arr['custom_field_39']	= $resofpop['cardNo'];
            $arr['custom_field_40']	= $resofpop['portNo'];
            $arr['custom_field_50']	= $resofpop['dslamType'];
            $popId = $resofpop['popId'];
            $arr['custom_field_8']	= $popId;
            //to get pop name from matrix

            $client2 = new nusoap_client(MATRIXURL.'webservice/matrixInterface.php?wsdl', true);
            $resofpop = $client2->call("getExchange", array("exchangeId" => $popId));
            $arr['custom_field_31']	= $resofpop['exchangeName'];
            $arr['custom_field_43']	= ($resofpop['lastMile']===true || $resofpop['lastMile']==1)?'true':'false';
            $popname = $arr['custom_field_31'];
            $sqlSDM = mysql_query("SELECT SDM FROM `aims_Pops_Zone` WHERE POPName = '$popname' LIMIT 1");
            $rowsdm = mysql_fetch_row($sqlSDM);
            $arr['custom_field_52']	= $rowsdm[0];
            $resofspeed = $client->call("getconfigurespeed",array("wsusername"=>"websermatrix" , "wspassword"=>"zdyb1fgk","customerno" => $arr['custom_field_22']));
            if($resofspeed == '' or $resofspeed == 'Error , No results found for your input in matrix, please try another one'){
                $resofspeed =0;
            }
            $arr['custom_field_33'] = $resofspeed;   //DSL speed
            $pop_sla_sql = mysql_query("SELECT sla FROM `aims_Pops_Zone` WHERE POPName = '".$popname."'");
            $pop_sla = mysql_fetch_row($pop_sla_sql);
            $arr['pop_sla'] = $pop_sla[0];

        }
        else
        {
            $client = new nusoap_client(MATRIXURL.'webservice/server.php?wsdl', true);
            $resofpop = $client->call("getCustomerPort", array("customerno" => $arr['custom_field_22']));
            $arr['custom_field_38']	= $resofpop['dslamNo'];
            $arr['custom_field_37']	= $resofpop['frame'];
            $arr['custom_field_39']	= $resofpop['cardNo'];
            $arr['custom_field_40']	= $resofpop['portNo'];
            $arr['custom_field_50']	= $resofpop['dslamType'];
            $popId = $resofpop['popId'];
            $arr['custom_field_8']	= $popId;
            //to get pop name from matrix
            $client2 = new nusoap_client(MATRIXURL.'webservice/matrixInterface.php?wsdl', true);
            $resofpop = $client2->call("getExchange", array("exchangeId" => $popId));
            //$resofpop = $client->call("getPopDetails", array("popId" => $popId));
            $arr['custom_field_31']	= $resofpop['exchangeName'];
            $popname = $arr['custom_field_31'];
            $sqlSDM = mysql_query("SELECT SDM FROM `aims_Pops_Zone` WHERE POPName = '$popname' LIMIT 1");
            $rowsdm = mysql_fetch_row($sqlSDM);
            $arr['custom_field_52']	= $rowsdm[0];
            //$arr['custom_field_43']	= $resofpop['lastMile'];
            $arr['custom_field_43']	= ($resofpop['lastMile']===true || $resofpop['lastMile']==1)?'true':'false';
            $resofspeed = $client->call("getconfigurespeed",array("wsusername"=>"websermatrix" , "wspassword"=>"zdyb1fgk","customerno" => $arr['custom_field_22']));
            if($resofspeed == '' or $resofspeed == 'Error , No results found for your input in matrix, please try another one'){
                $resofspeed =0;
            }
            $arr['custom_field_33'] = $resofspeed;   //DSL speed
            $pop_sla_sql = mysql_query("SELECT sla FROM `aims_Pops_Zone` WHERE POPName = '".$popname."'");
            $pop_sla = mysql_fetch_row($pop_sla_sql);
            $arr['pop_sla'] = $pop_sla[0];

        }					/*$link = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
					mysql_select_db(OOZ_SET_DATABASE_NAME);
     				$sql ="SELECT menu_value FROM aims_custom_field_menu_values WHERE pop_id ='".$popId."'";
     				$result = mysql_query($sql,$link);
     				$row = mysql_fetch_array($result);
					$arr['custom_field_31']	= $row['menu_value'];*/
        $client = new nusoap_client(ORDERSURL.'webservices/ordersTTSInterface.php?wsdl', true);
        $client->setCredentials("ttsWS", "s02cl2o4", 'basic');
        $resofpop = $client->call("getAutomatiConfigurationDate", array("customerNo" => $arr['custom_field_22']));
        $arr['custom_field_41']= date("d/m/Y",$resofpop );
        if ($_POST['bulkCreate'] == 'yes') {
            return $arr;
        } else {
            foreach($arr AS $k => $v) {
                echo "$k:$v\n";
            }
        }
    }
}





function searchForofflineCustomer($result=''){
    if($_POST['func']=='searchForofflineCustomer')
    {
        $ADSLPhoneNumber = $_POST['ADSLPhoneNumber'];
        $ADSLUserName = $_POST['username'];
        $SubscriptionId = $_POST['AccountNumber'];

        if($ADSLPhoneNumber!='')
        {
            /*$phonenumber = explode("-", $ADSLPhoneNumber);
            if( sizeof($phonenumber) == "2" )
            {*/
            //$sqlSelect="SELECT * FROM  SimbaADSL WHERE  dslphone ='".$phonenumber[1]."' and areacode='".$phonenumber[0]."'";
            $sqlSelect="SELECT * FROM  SimbaADSL WHERE  (dslphone ='".$ADSLPhoneNumber."' OR dslphone ='".$_POST['ADSLAreaCode']."-".$ADSLPhoneNumber."') and areacode='".$_POST['ADSLAreaCode']."'";
            /*}
            else
            {
                $sqlSelect="SELECT * FROM  SimbaADSL WHERE  dslphone ='".$ADSLPhoneNumber."'";
            }*/
        }
        elseif($SubscriptionId!='')
        {
            $sqlSelect="SELECT * FROM  SimbaADSL WHERE  customerid ='".$SubscriptionId."'";
        }
        //echo $sqlSelect;
        $link = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
        mysql_select_db(OOZ_SET_DATABASE_NAME);
        $result = mysql_query($sqlSelect,$link);
    }
    if(mysql_num_rows($result))
    {
        $arr=array();
        if($row = mysql_fetch_array($result))
        {
            $arr['custom_field_22'] = $row[0];
            if($row[9]=='Local Loop')
            {
                $dslPhone[0] ='2';
                $dslPhone[1] ='0';
            }
            else
            {
                $dslPhone = explode("-", $row[9]);
            }
            $arr['areacode'] = $dslPhone[0];						//areacode
            $arr['custom_field_25'] = $dslPhone[1];						//dslphone
            $arr['custom_field_45'] = $row[14];						//username
            $arr['custom_field_26'] = $row[14]."@tedata.net.eg";	//mail
            $arr['custom_field_27'] = $row[1];
            $arr['custom_field_36'] = $row[21]; // reseller name
            if ($row[22] == '1')
            {
                $arr['custom_field_55'] = 1;                    //VDSL Value
            }

            if($row[20])
            {
                $arr['custom_field_23'] ='YES';
            }
            //contact name
            $contPhone = explode("-",$row[4]);
            if( sizeof($contPhone) == "2" ) {
                $arr['custom_field_29'] = $contPhone[1];			//contact phone
            }else {
                $arr['custom_field_29'] = $contPhone[0];				//contact phone
            }
            //$arr[''] = $row[3];									//address
            $mobile = str_replace('-','',$row[6]);
            $arr['custom_field_28'] = $mobile;				//mobile
            $arr['custom_field_32'] = $row[12];						//line owner
            $arr[9] = $row[15];						//model
            $arr[10]= $row[13];



        }



        require_once('controllers/nusoap.php');

        /*
      * get EMS order ID from EMS --Ali Farag.
      * Date: 13-7-2016
* CR# 21330
     */
        $ems_order_id = get_ems_order_id($ADSLPhoneNumber, $arr['custom_field_22']);
        if($ems_order_id)
        {
            $arr['custom_field_56'] = $ems_order_id;
        }
        /**************End OF CR# 21330*******************/

        if($ADSLPhoneNumber <> '')
        {
            $client = new nusoap_client(MATRIXURL.'webservice/server.php?wsdl', true);
            $resofpop = $client->call("getCustomerPortByPhone", array("cityCode" => $_POST['ADSLAreaCode'],"phone" =>$ADSLPhoneNumber));
            $arr['custom_field_38']	= $resofpop['dslamNo'];
            $arr['custom_field_37']	= $resofpop['frame'];
            $arr['custom_field_39']	= $resofpop['cardNo'];
            $arr['custom_field_40']	= $resofpop['portNo'];
            $arr['custom_field_50']	= $resofpop['dslamType'];
            $popId = $resofpop['popId'];
            $arr['custom_field_8']	= $popId;
            //to get pop name from matrix

            $client2 = new nusoap_client(MATRIXURL.'webservice/matrixInterface.php?wsdl', true);
            $resofpop = $client2->call("getExchange", array("exchangeId" => $popId));
            $arr['custom_field_31']	= $resofpop['exchangeName'];
            $arr['custom_field_43']	= ($resofpop['lastMile']===true || $resofpop['lastMile']==1)?'true':'false';
            $popname = $arr['custom_field_31'];
            $sqlSDM = mysql_query("SELECT SDM FROM `aims_Pops_Zone` WHERE POPName = '$popname' LIMIT 1");
            $rowsdm = mysql_fetch_row($sqlSDM);
            $arr['custom_field_52']	= $rowsdm[0];
            $resofspeed = $client->call("getconfigurespeed",array("wsusername"=>"websermatrix" , "wspassword"=>"zdyb1fgk","customerno" => $arr['custom_field_22']));
            if($resofspeed == '' or $resofspeed == 'Error , No results found for your input in matrix, please try another one'){
                $resofspeed =0;
            }
            $arr['custom_field_33'] = $resofspeed;   //DSL speed
            $pop_sla_sql = mysql_query("SELECT sla FROM `aims_Pops_Zone` WHERE POPName = '".$popname."'");
            $pop_sla = mysql_fetch_row($pop_sla_sql);
            $arr['pop_sla'] = $pop_sla[0];

        }
        else
        {
            $client = new nusoap_client(MATRIXURL.'webservice/server.php?wsdl', true);
            $resofpop = $client->call("getCustomerPort", array("customerno" => $arr['custom_field_22']));
            $arr['custom_field_38']	= $resofpop['dslamNo'];
            $arr['custom_field_37']	= $resofpop['frame'];
            $arr['custom_field_39']	= $resofpop['cardNo'];
            $arr['custom_field_40']	= $resofpop['portNo'];
            $arr['custom_field_50']	= $resofpop['dslamType'];
            $popId = $resofpop['popId'];
            $arr['custom_field_8']	= $popId;
            //to get pop name from matrix
            $client2 = new nusoap_client(MATRIXURL.'webservice/matrixInterface.php?wsdl', true);
            $resofpop = $client2->call("getExchange", array("exchangeId" => $popId));
            //$resofpop = $client->call("getPopDetails", array("popId" => $popId));
            $arr['custom_field_31']	= $resofpop['exchangeName'];
            //$arr['custom_field_43']	= $resofpop['lastMile'];
            $arr['custom_field_43']	= ($resofpop['lastMile']===true || $resofpop['lastMile']==1)?'true':'false';
            $popname = $arr['custom_field_31'];
            $sqlSDM = mysql_query("SELECT SDM FROM `aims_Pops_Zone` WHERE POPName = '$popname' LIMIT 1");
            $rowsdm = mysql_fetch_row($sqlSDM);
            $arr['custom_field_52']	= $rowsdm[0];
            $resofspeed = $client->call("getconfigurespeed",array("wsusername"=>"websermatrix" , "wspassword"=>"zdyb1fgk","customerno" => $arr['custom_field_22']));
            if($resofspeed == '' or $resofspeed == 'Error , No results found for your input in matrix, please try another one')
            {
                $resofspeed =0;
            }
            $arr['custom_field_33'] = $resofspeed;   //DSL speed
            $pop_sla_sql = mysql_query("SELECT sla FROM `aims_Pops_Zone` WHERE POPName = '".$popname."'");
            $pop_sla = mysql_fetch_row($pop_sla_sql);
            $arr['pop_sla'] = $pop_sla[0];
        }

        $client = new nusoap_client(ORDERSURL.'webservices/ordersTTSInterface.php?wsdl', true);
        $client->setCredentials("ttsWS", "s02cl2o4", 'basic');
        $resofpop = $client->call("getAutomatiConfigurationDate", array("customerNo" => $arr['custom_field_22']));
        $arr['custom_field_41']= date("d/m/Y",$resofpop );

        if ($_POST['bulkCreate'] == 'yes') {
            return $arr;
        } else {
            foreach($arr AS $k => $v) {
                echo "$k:$v\n";
            }
        }

    }





}

/**
 * Makes an error
 * @param $msg
 * @return unknown_type
 */
function makeError($msg) {
    die("Error:".$msg);
}
function supporterList($val){

    $link = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
    mysql_select_db(OOZ_SET_DATABASE_NAME);
    $sql ="SELECT g.user_id,user_name from ".OOZ_SET_TABLE_PREFIX."group_members g
					INNER JOIN ".OOZ_SET_TABLE_PREFIX."users u ON g.user_id = u.user_id WHERE g.groups like '%{".$_GET['val']."}%'ORDER BY user_name ASC";
    $result = mysql_query($sql,$link);
    $myarray=array();
    $str="";

    while($row_ = mysql_fetch_array($result)){
        $str=$str .$row_['user_name'].",";
        $strID=$strID .$row_['user_id'].",";
        // echo 'myArray['.$row_['user_id'].'] = "'.$row_['user_name'].'";';

    }
    $str=substr($str,0,(strLen($str)-1)).'llllll'; // Removing the last char , from the string
    $strID=substr($strID,0,(strLen($strID)-1)); // Removing the last char , from the string
   // echo $str.$strID;

}

function closingReasonByPlatformAndProblem($val){

    $link = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
    mysql_select_db(OOZ_SET_DATABASE_NAME);
    list($platform,$problem)=explode (',',$val);
    $sql ="select closingReason from aims_closing_reason where platform='".$platform."' and problem='".$problem."'";
    $result = mysql_query($sql,$link);


    $myarray=array();
    $str="";

    while($row_ = mysql_fetch_array($result)){
        $str=$str .$row_['closingReason'].",";


    }
    $str=substr($str,0,(strLen($str)-1));
    echo $str;

}

//location="http://10.12.188.30:7777/eai_enu/start.swe?SWEExtSource=WebService&amp;SWEExtCmd=Execute&amp;UserName=OMSUSER&amp;Password=OMSUSER"
function ClosingReasonsByProblem()
{
    $DBlink = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
    mysql_select_db(OOZ_SET_DATABASE_NAME);

    $query ="SELECT id,closingReason,sub_closing_reason FROM aims_closing_reason WHERE (problem ='".trim($_POST['problem'])."' OR closing_reason_type='2') AND platform='".trim($_POST['platform'])."' AND status='".trim($_POST['status'])."'";

    $rs = mysql_query($query,$DBlink);
    $arr=array();
    while($row_=mysql_fetch_array($rs))
    {
        $arr[] = $row_;
    }
    exit(json_encode($arr));
}

function searchForFTTHCustomer(){

    $ADSLPhoneNumber = $_POST['ADSLPhoneNumber'];
    $SubscriptionId = $_POST['AccountNumber'];
    $in = false;
    if($SubscriptionId<>''){
        $condition = "  customerid = $SubscriptionId";
        $in = true;
    }else
    {
        if($ADSLPhoneNumber<>''){
            $phonenumber = explode("-", $ADSLPhoneNumber);
            if($phonenumber != '-' && $phonenumber != ''){
                if( sizeof($phonenumber) == "2" ) {
                    $condition = " areacode =".$phonenumber[0]." AND phonenumber=".$phonenumber[1];
                    $in = true;
                }
                else {
                    $condition = "  phonenumber  = ".$phonenumber[0];
                    $in = true;
                }
            }
        }
    }


    $strSQL = "select * from smb_vwftthcustomercontact where ".$condition;
    //echo $strSQL;


    //	'222765432' // 1339768
    if($in){


        $pgdb = pg_Connect( "host=".SMBHOST." port=".SMBPORT." dbname=".SMBDB." user=".SMBUSER." password=".SMBPASSWORD."" );
        $result = pg_Exec( $pgdb, $strSQL );
        $arr = Array();

        if($row = pg_fetch_row($result)){
            //print_r($row);
            //echo die();
            $arr['custom_field_22'] = $row[0];
            $arr['areacode'] = $row[10];						//areacode
            $arr['custom_field_45'] = '';						//username
            $arr['custom_field_26'] = '';						//mail
            $arr['custom_field_27'] = $row[1];						//contact name
            $contPhone = explode("-",$row[4]);
            if( sizeof($contPhone) == "2" ) {
                $arr['custom_field_29'] = $contPhone[1];			//contact phone
            }else {
                $arr['custom_field_29'] =$contPhone[0];				//contact phone
            }

            $ftthPhone = explode("-",$row[9]);
            if( sizeof($contPhone) == "2" ) {
                $arr['custom_field_25'] = $ftthPhone[1];			//contact phone
            }else {
                $arr['custom_field_25'] =$ftthPhone[0];				//contact phone
            }


            $mobile = str_replace('-','',$row[6]);
            $arr['custom_field_28'] = $mobile;				//mobile
            $arr['custom_field_32'] = $row[12];				//line owner

            $arr['custom_field_33'] = $row[15];   //DSL speed
            $arr['custom_field_51'] = $row[16];
            $arr['custom_field_15'] = $row[18];
            $arr['custom_field_15'] = $row[18];


            //Get ONT S.N. from EMatrix
            require_once('controllers/nusoap.php');
            $client = new nusoap_client(EMatrix, true);
            $resof = $client->call("GetPortLocationByCustomerNumber", array("_customerno" =>$SubscriptionId));
            $resArray=$resof["GetPortLocationByCustomerNumberResult"]["string"];
            $arr['custom_field_8']=$resArray[0];
            $arr['custom_field_31']=$resArray[1];
            $arr['custom_field_38']=$resArray[3];
            $arr['custom_field_37']='0';
            $arr['custom_field_39']=$resArray[5];
            $arr['custom_field_40']=$resArray[6];
            $arr['custom_field_50']='0';
            $arr['custom_field_49']=$resArray[7];

            //print_r(["string"]);
            /*$client = new nusoap_client(CPEHOST, true);
            $resofCPE = $client->call("GetCPEs", array("Customerid" =>$row[0],"user" =>array("UserName" =>'_jhakhsdfkhsdf',"Password" =>'~dfghjsj4873dkdfjosj')));
            $SerialModels=$resofCPE['GetCPEsResult']['SerialModel'];

            if(is_array($SerialModels))
            {
             foreach($SerialModels as $serialModel)
             {

                if(preg_match('/ont/i',$serialModel['Model']))
                {
                    $arr['custom_field_49']=$serialModel['Serial'];
                    break;
                }

             }
            }*/
            //$arr['custom_field_49']=$resofCPE['GetCPEsResult']['string'];





            foreach($arr AS $k => $v) {
                echo "$k:$v\n";
            }

        }
    }
}



function searchForofflineFTTHCustomer(){
    require_once('controllers/nusoap.php');
    $ADSLPhoneNumber = $_POST['ADSLPhoneNumber'];
    $SubscriptionId = $_POST['AccountNumber'];
    $in = false;
    if($SubscriptionId<>''){
        $condition = "customerid ='$SubscriptionId'";
        $in = true;
    }else
    {
        if($ADSLPhoneNumber<>''){
            $phonenumber = explode("-", $ADSLPhoneNumber);
            if($phonenumber != '-' && $phonenumber != ''){
                if( sizeof($phonenumber) == "2" ) {
                    $condition = " areacode ='".$phonenumber[0]."' AND phonenumber='".$phonenumber[1]."'";
                    $in = true;
                }
                else {
                    $condition = "  phonenumber  = '".$phonenumber[0]."'";
                    $in = true;
                }
            }
        }
    }


    $strSQL = "select * from simbaFTTH where ".$condition;
    if($in){
        $DBlink = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
        mysql_select_db(OOZ_SET_DATABASE_NAME);
        $result = mysql_query($strSQL,$DBlink);
        if($row = mysql_fetch_array($result)){
            $arr['custom_field_22'] = $row[0];
            $arr['areacode'] = $row[10];						//areacode
            $arr['custom_field_45'] = '';						//username
            $arr['custom_field_26'] = '';						//mail
            $arr['custom_field_27'] = $row[1];						//contact name
            $contPhone = explode("-",$row[4]);
            if( sizeof($contPhone) == "2" ) {
                $arr['custom_field_29'] = $contPhone[1];			//contact phone
            }else {
                $arr['custom_field_29'] =$contPhone[0];				//contact phone
            }

            $ftthPhone = explode("-",$row[9]);
            if( sizeof($contPhone) == "2" ) {
                $arr['custom_field_25'] = $ftthPhone[1];			//contact phone
            }else {
                $arr['custom_field_25'] =$ftthPhone[0];				//contact phone
            }


            $mobile = str_replace('-','',$row[6]);
            $arr['custom_field_28'] = $mobile;				//mobile
            $arr['custom_field_32'] = $row[12];				//line owner

            $arr['custom_field_33'] = $row[15];   //DSL speed
            $arr['custom_field_51'] = $row[16];
            $arr['custom_field_15'] = $row[18];
            $arr['custom_field_15'] = $row[18];

            //Get ONT S.N. from EMatrix
            require_once('controllers/nusoap.php');
            $client = new nusoap_client(EMatrix, true);
            $resof = $client->call("GetPortLocationByCustomerNumber", array("_customerno" =>$SubscriptionId));
            $resArray=$resof["GetPortLocationByCustomerNumberResult"]["string"];
            $arr['custom_field_8']=$resArray[0];
            $arr['custom_field_31']=$resArray[1];
            $arr['custom_field_38']=$resArray[3];
            $arr['custom_field_37']='0';
            $arr['custom_field_39']=$resArray[5];
            $arr['custom_field_40']=$resArray[6];
            $arr['custom_field_50']='0';
            $arr['custom_field_49']=$resArray[7];


        }


    }
    foreach($arr AS $k => $v) {
        echo "$k:$v\n";
    }

}




function replaceONT() //ONT Replacment, Hassan on May 9th, 2012
{
    //Get ONT S.N. from CPE
    require_once('controllers/nusoap.php');
    $client = new nusoap_client(EMatrix, true);
    $resof = $client->call("GetPortLocationByCustomerNumber", array("_customerno" =>$SubscriptionId));
    $resArray=$resof["GetPortLocationByCustomerNumberResult"]["string"];
    $arr['custom_field_49']=$resArray[6];
    foreach($arr AS $k => $v) {
        echo "$k:$v\n";
    }
}


function searchForDomainCustomer(){

    $DomainName = $_POST['DomainName'];
    $SubscriptionId = $_POST['AccountNumber'];
    $in = false;

    if($SubscriptionId<>''){
        $strSQL = "(SELECT customerid,name,description,reseller_name,address,homephone,MAX(workphone)workphone,mobile1,mobile2,fax,MAX(dslphone)dslphone
                    ,MAX(areacode)areacode,MAX(phonenumber)phonenumber,MAX(lineowner)lineowner,MAX(adslexchangeid)adslexchangeid,
                    MAX(emailusername)emailusername,model,MAX(hostingpackage)hostingpackage,
                    limited,khadamaty,MAX(speedname)speedname,segmentation_category,vdsl_flag,ispremium,MAX(domainname)domainname

                    FROM
                    (
                    SELECT cst.customerid, cstobj.name, dist.description, rslobj.name  as Reseller_Name ,

                    (CASE WHEN cnt.buildingnumber IS NULL THEN '' ELSE cnt.buildingnumber END) || (CASE WHEN cnt.streetname IS NULL THEN '' ELSE cnt.streetname END) || ', ' || (CASE WHEN dist.description IS NULL THEN '' ELSE dist.description END) || ', ' || (CASE WHEN city.description IS NULL THEN '' ELSE city.description END) || ', Flat : ' ||(CASE WHEN cnt.flatnumber IS NULL THEN '' ELSE cnt.flatnumber END)  AS address,


                    (CASE WHEN cnt.homephoneareacode IS NULL THEN '' ELSE cnt.homephoneareacode::text END) || '-' || (CASE WHEN cnt.homephonenumber IS NULL THEN '' ELSE cnt.homephonenumber::text END ) as homephone ,


                    (CASE WHEN cnt.workphoneareacode IS NULL THEN '' ELSE cnt.workphoneareacode::text END) || '-' || (CASE WHEN cnt.workphonenumber IS NULL THEN '' ELSE cnt.workphonenumber::text END ) as workphone,


                    (CASE WHEN cnt.mobile1networkprefix IS NULL THEN '' ELSE cnt.mobile1networkprefix::text END) || '-' || (CASE WHEN cnt.mobile1number IS NULL THEN '' ELSE cnt.mobile1number::text END ) as mobile1,


                    (CASE WHEN cnt.mobile2networkprefix IS NULL THEN '' ELSE cnt.mobile2networkprefix::text END) || '-' || (CASE WHEN cnt.mobile2number IS NULL THEN '' ELSE cnt.mobile2number::text END ) as mobile2,


                    (CASE WHEN cnt.faxareacode IS NULL THEN '' ELSE cnt.faxareacode::text END) || '-' || (CASE WHEN cnt.faxnumber IS NULL THEN '' ELSE cnt.faxnumber::text END ) as fax ,


                    ( CASE WHEN localloop THEN 'Local Loop' Else ( aap.areacode || '-' || aap.phonenumber ) end) as dslphone,

                    aap.areacode,

                    (CASE WHEN localloop THEN 'Local Loop' Else aap.phonenumber::text END ) as phonenumber,

                    (lineownerfirstname || ' ' || (CASE WHEN lineownermiddlename IS NULL THEN '' ELSE lineownermiddlename END) || ' ' || (CASE WHEN lineownerlastname IS NULL THEN '' ELSE lineownerlastname END) ) as lineowner,

                    aap.adslexchangeid, aap.emailusername, (CASE WHEN cst.isflex THEN 'FLEX' ELSE 'NORMAL' END ) as model,

                    (CASE WHEN (position('Basic' in p.name) <> 0) Then '1'

                    WHEN (position('Bronze' in p.name) <> 0) Then '2'

                    WHEN (position('Silver' in p.name) <> 0) Then '3'

                    WHEN (position('Gold' in p.name) <> 0) Then '4'

                    WHEN (position('Platinum' in p.name) <> 0) Then '5'

                    WHEN (position('Business' in p.name) <> 0) Then '6'

                    ELSE ''

                    END) AS hostingpackage,

                    (CASE WHEN p.name ilike '%ADSL%limit%' THEN '1' ELSE '0' END) as limited,

                    (CASE WHEN p.name ILIKE '%khadamaty%' THEN '1' ELSE '0' END) as khadamaty,

                    p.downloadspeed || '/' || p.uploadratio AS speedName,
                    oc.objectcategoryid as segmentation_category, case when oc2.objectcategoryid is null then false Else true End as vdsl_flag
                    ,case when oc.objectcategoryid=3202 then 'true' else 'false' end as  isPremium,domainname.name  AS domainname
                    FROM smb_customers cst

                    INNER JOIN smb_accounts acc ON (cst.customerid = acc.customerid )--and acc.serviceid IN(69,59))

                    LEFT JOIN smb_adslaccountproperties aap ON (acc.accountid = aap.accountid)

                    INNER JOIN shr_objects cstobj ON (cst.objectid = cstobj.objectid)

                    INNER JOIN smb_contacts cnt ON (cst.contactid = cnt.contactid)

                    LEFT JOIN smb_vwpackages p ON (p.packageid = acc.packageid)

                    LEFT JOIN (shr_districts dist INNER JOIN shr_cities city ON (dist.cityid = city.cityid) )  ON (cnt.districtid = dist.districtid)
                    LEFT JOIN shr_objectcategories oc on oc.objectid = cst.objectid and oc.objectcategoryid = 3202
                    LEFT JOIN shr_objectcategories oc2 ON oc2.objectid = cst.objectid AND oc2.objectcategoryid = 3355
                    LEFT JOIN smb_customers rslCst on cst.bcustomerid = rslCst.customerid
                    LEFT JOIN shr_objects rslobj on rslCst.objectid = rslobj.objectid
                    LEFT JOIN(SELECT cst.customerid,opv4.propertyvalue  AS name FROM smb_customers cst
                    INNER JOIN smb_accounts acc ON cst.customerid = acc.customerid --and acc.serviceid IN(60,415,325,72,253,91,73,49,92,74,85,75,93)
                    LEFT JOIN shr_objectpropertyvalues4 opv4 ON (opv4.objectid = acc.objectid  AND opv4.propertyid =274)
                    WHERE opv4.propertyvalue  IS NOT NULL )AS domainname ON domainname.customerid = cst.customerid
                    --WHERE cst.customerid =384871
                    WHERE cst.customerid = '$SubscriptionId'
                    )as main
                    GROUP BY
                    customerid,name,description,reseller_name,address,homephone,mobile1,mobile2,fax,model,limited,khadamaty,segmentation_category,vdsl_flag,ispremium
                    )";
        $in = true;
    }else
    {
        if($DomainName<>''){
            $strSQL = "(SELECT cst.customerid,cstname.name,'' description,''reseller_name,(CASE WHEN cnt.buildingnumber IS NULL THEN '' ELSE cnt.buildingnumber END) || (CASE WHEN cnt.streetname IS NULL THEN '' ELSE cnt.streetname END) || ', ' || (CASE WHEN dist.description IS NULL THEN '' ELSE dist.description END) || ', ' || (CASE WHEN city.description IS NULL THEN '' ELSE city.description END) || ', Flat : ' ||(CASE WHEN cnt.flatnumber IS NULL THEN '' ELSE cnt.flatnumber END)  AS address,
                        (CASE WHEN cnt.homephoneareacode IS NULL THEN '' ELSE cnt.homephoneareacode::text END) || '-' || (CASE WHEN cnt.homephonenumber IS NULL THEN '' ELSE cnt.homephonenumber::text END ) as homephone ,
                        (CASE WHEN cnt.workphoneareacode IS NULL THEN '' ELSE cnt.workphoneareacode::text END) || '-' || (CASE WHEN cnt.workphonenumber IS NULL THEN '' ELSE cnt.workphonenumber::text END ) as workphone,
                        (CASE WHEN cnt.mobile1networkprefix IS NULL THEN '' ELSE cnt.mobile1networkprefix::text END) || '-' || (CASE WHEN cnt.mobile1number IS NULL THEN '' ELSE cnt.mobile1number::text END ) as mobile1,
                        (CASE WHEN cnt.mobile2networkprefix IS NULL THEN '' ELSE cnt.mobile2networkprefix::text END) || '-' || (CASE WHEN cnt.mobile2number IS NULL THEN '' ELSE cnt.mobile2number::text END ) as mobile2,
                        (CASE WHEN cnt.faxareacode IS NULL THEN '' ELSE cnt.faxareacode::text END) || '-' || (CASE WHEN cnt.faxnumber IS NULL THEN '' ELSE cnt.faxnumber::text END ) as fax ,
                        '' dslphone
                        ,'' areacode,'' phonenumber,'' lineowner,'' adslexchangeid,
                        '' emailusername,'' model,'' hostingpackage,
                        '' limited,'' khadamaty,'' speedname,'' segmentation_category,case when oc2.objectcategoryid is null then false Else true End as vdsl_flag,'' ispremium,opv4.propertyvalue domainname

                        FROM smb_customers cst
                        INNER JOIN smb_accounts acc ON cst.customerid = acc.customerid
                        inner join shr_objects cstname on cstname.objectid = cst.objectid
                        INNER JOIN smb_contacts cnt ON (cst.contactid = cnt.contactid)
                        LEFT JOIN shr_objectcategories oc2 ON oc2.objectid = cst.objectid AND oc2.objectcategoryid = 3355
                        LEFT JOIN (shr_districts dist INNER JOIN shr_cities city ON (dist.cityid = city.cityid) )  ON (cnt.districtid = dist.districtid)
                        LEFT JOIN shr_objectpropertyvalues4 opv4 ON (opv4.objectid = acc.objectid  AND opv4.propertyid =274)
                        WHERE opv4.propertyvalue  IS NOT NULL
                        AND opv4.propertyvalue = '$DomainName'
                        )";
            $in = true;
        }
    }




    //echo $strSQL;
    //	'222765432' // 1339768
    if($in){
        $pgdb = pg_Connect( "host=".SMBHOST." port=".SMBPORT." dbname=".SMBDB." user=".SMBUSER." password=".SMBPASSWORD."" );
        $result = pg_Exec( $pgdb, $strSQL );
        $arr = Array();

        if($row = pg_fetch_assoc($result)){
            $arr['custom_field_22'] = $row['customerid'];                  // Account Number
            $arr['custom_field_27'] = $row['name'];                  // Customer Name
            $arr['custom_field_29'] = $row['homephone'];			        //contact phone
            $arr['custom_field_25'] = '00000000';			     //product phone no
            $arr['custom_field_28'] = $row['mobile1'];				//mobile
            $arr['custom_field_9'] = $row['domainname'];				//Domain
            $arr['custom_field_45'] = 0;				// user name
            $arr['custom_field_38'] = 0;				// DSLAM
            $arr['custom_field_37'] = 0;				// FRAME
            $arr['custom_field_39'] = 0;				// CRAD
            $arr['custom_field_40'] = 0;				// PORT
            if ($row['vdsl_flag'] == 't')
            {
                $arr['custom_field_55'] = 1;                    //VDSL Value
            }
            foreach($arr AS $k => $v) {
                echo "$k:$v\n";
            }

        }
    }
}


function searchForofflineDomainCustomer(){

    $DomainName = $_POST['DomainName'];
    $SubscriptionId = $_POST['AccountNumber'];
    $in = false;
    if($SubscriptionId<>''){
        $condition = " customerid = $SubscriptionId";
        $in = true;
    }else
    {
        if($DomainName<>''){
            $condition = " domainname = '".$DomainName."'";
            $in = true;
        }
    }


    $strSQL = "select * from simbaDomain WHERE ".$condition."";


    if($in){
        $DBlink = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
        mysql_select_db(OOZ_SET_DATABASE_NAME);
        $result = mysql_query($strSQL,$DBlink);
        if($row = mysql_fetch_array($result)){
            $arr['custom_field_22'] = $row[0];                  // Account Number
            $arr['custom_field_27'] = $row[1];                  // Customer Name
            $arr['custom_field_29'] = $row[4];			        //contact phone
            $arr['custom_field_25'] = '00000000';			     //product phone no
            $arr['custom_field_28'] = $row[6];				//mobile
            $arr['custom_field_9'] = $row[9];				//Domain
            $arr['custom_field_45'] = 0;				// user name
            $arr['custom_field_38'] = 0;				// DSLAM
            $arr['custom_field_37'] = 0;				// FRAME
            $arr['custom_field_39'] = 0;				// CRAD
            $arr['custom_field_40'] = 0;				// PORT
            foreach($arr AS $k => $v) {
                echo "$k:$v\n";
            }

        }
    }

}


function loadMenuData($parameters)
{
    //$arr=array();
    //$columnArray = $parameters['columns'];
    ($parameters['condition']!='')?$condition=' WHERE  '.$parameters['condition']:$condition='';
    $sql = "SELECT ".implode(',',$parameters['columns'])." FROM ". $parameters['tableName']. $condition;
    //echo $sql.'<br>';
    $select='<select name="managers[]" id="managers[]" class="formField" multiple><option value="">All</option>';
    $DBlink = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
    mysql_select_db(OOZ_SET_DATABASE_NAME);
    $result = mysql_query($sql,$DBlink);
    while ($row=mysql_fetch_array($result))
    {
        //$arr[]=$row[$parameters["returnColumn"]];
        $select.='<option value="'.$row[$parameters["indexColumn"]].'">'.$row[$parameters["returnColumn"]].'</option>';
    }
    $select.='</select>';
    /*echo '<pre>';
    print_r($arr);
    echo '</pre><br>';*/
    echo $select;
    //return $select;
}

function managersMenu()
{
    //SELECT groups from aims_group_members WHERE user_id = '".$_SESSION['access_user_id']."' AND groups LIKE '%{20}%'
    $arr=explode(',',$_POST['ID']);
    //echo $_POST['ID'].'...';
    //print_r($arr);
    //SELECT aims_group_members.user_id,user_name FROM aims_group_members,aims_users WHERE aims_group_members.user_id=aims_users.user_id AND (groups LIKE '%{3}%' OR groups LIKE '%{4}%')
    $like='(';
    if(is_array($arr))
    {
        foreach($arr as $value)
        {
            //echo $value.'<br/><br/><br/>';
            $like.=" groups LIKE '%{".$value."}%' OR ";
        }
    }
    $like=substr($like, 0, -3).')';
    //echo $like.'<br/><br/><br/>';
    $managers=loadMenuData(array("columns"=>array('DISTINCT  user_name',OOZ_SET_TABLE_PREFIX.'group_members.user_id'),"tableName"=>OOZ_SET_TABLE_PREFIX."group_members,".OOZ_SET_TABLE_PREFIX."users","condition"=> OOZ_SET_TABLE_PREFIX."group_members.user_id=".OOZ_SET_TABLE_PREFIX."users.user_id AND  ".$like,'indexColumn'=>'user_id',"returnColumn"=>"user_name"));
    return '';//Render::menu('managers' ,$managers,$managers,'', 'formField',' id="managers"  multiple');
}

function platformsMenu()
{
    $arr=explode(',',$_POST['ID']);
    $column='';
    if(count($arr)>1)
    {
        foreach($arr as $value)
            $column.="menu_value='".$value."' OR ";
    }
    else
    {
        $column="menu_value='".$arr[0]."' OR ";
    }
    $column=substr($column,0,-4);
    /*$data="menu_value='".$_POST['ID']."'";
    $column=str_replace(','," ' OR ".$data,$data);*/
    $sql = "SELECT sub_menu_values FROM ".OOZ_SET_TABLE_PREFIX."custom_field_menu_values WHERE ".$column;
    echo $sql;
    //$select='<select id="problems" name="problems[]" class="formField" multiple><option value="">All</option>';
    $select='';
    $DBlink = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
    mysql_select_db(OOZ_SET_DATABASE_NAME);
    $result = mysql_query($sql,$DBlink);
    while($row=mysql_fetch_array($result))
    {
        $arr=explode(',',$row['sub_menu_values']);
        foreach($arr as $value)
        {
            $select.='<option value="'.$value.'">'.$value.'</option>';
        }
    }
    //$select.='</select>';
    echo $select;
    //return $select;
}

//get ems order id
function get_ems_order_id($dsl_phone_num, $account_number)
{
    $settings = parse_ini_file('configuration/server_settings.php');

    $SOAPEnvelope='<soapenv:Envelope xmlns:lis="http://webservices.tedata.net/ListADSLOrder"
					xmlns:soapenv="http://schemas.xmlsoap.org/soap/envelope/"
					xmlns:ted="http://webservices.tedata.net/V3/TEDATACommonTypes">';

    $SOAPHeader='<soapenv:Header>
              <wsse:Security soapenv:mustUnderstand="1" xmlns:wsse="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-secext-1.0.xsd" xmlns:wsu="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-wssecurity-utility-1.0.xsd">
                 <wsse:UsernameToken wsu:Id="UsernameToken-4">
                    <wsse:Username>'.$settings['EMS_ESB_username'].'</wsse:Username>
                    <wsse:Password Type="http://docs.oasis-open.org/wss/2004/01/oasis-200401-wss-username-token-profile-1.0#PasswordText">'.$settings['EMS_ESB_password'].'</wsse:Password>
                 </wsse:UsernameToken>
              </wsse:Security>
           </soapenv:Header>';

    $listADSLOrderRequest = '<lis:listADSLOrderRequest>
                            <MessageHeader></MessageHeader>
                            <MessageBody>
                                <_SimbaAccountNo>'.$account_number.'</_SimbaAccountNo>
                                <_ADSLPhoneNo>'.$dsl_phone_num.'</_ADSLPhoneNo>
                            </MessageBody>
                        </lis:listADSLOrderRequest>';

    $SOAPBody='<soapenv:Body>'.$listADSLOrderRequest.'</soapenv:Body></soapenv:Envelope>';
    $finalSOAP=$SOAPEnvelope.$SOAPHeader.$SOAPBody;
    $headers = array(
        'Content-Type: text/xml; charset=utf-8',
        'Content-Length: '.strlen($finalSOAP),
        'SOAPAction: "http://ListADSLOrder/listADSLOrder'
    );

    $url = $settings['EMS_WSDL_url'];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_POST, TRUE);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $finalSOAP);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
    $result = curl_exec($ch);

    if ($result == FALSE) {
        $result='cURL error: '.curl_error($ch).'<br />\n';
        return FALSE;
    } else {
        require_once('oozfw/lib/ooz_xml.class.php');
        $res =XML::XMLtoArray($result);
        $ems_order_id = $res['SOAPENV:ENVELOPE']['SOAPENV:BODY']['NS1:LISTADSLORDERRESPONSE']['MESSAGEBODY']
        ['LISTADSLORDERRESULT']['DIFFGRAM']['DOCUMENTELEMENT']['SEARCH']['ORDERID'];
        return $ems_order_id;
    }
}
?>