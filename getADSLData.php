<?php
$settings = parse_ini_file('configuration/server_settings.php');

foreach($settings as $key => $value) {
    define($key, $value);
}


$link   = mysql_connect(OOZ_SET_DATABASE_HOST,OOZ_SET_DATABASE_USER,OOZ_SET_DATABASE_PWD);
mysql_select_db(OOZ_SET_DATABASE_NAME);
mysql_query('TRUNCATE TABLE  SimbaADSL',$link);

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

								  INNER JOIN shr_objects cstobj ON (cst.objectid = cstobj.objectid and cstobj.active=true) 

                                INNER JOIN smb_contacts cnt ON (cst.contactid = cnt.contactid)

                                LEFT JOIN smb_vwpackages p ON (p.packageid = acc.packageid)

                                LEFT JOIN (shr_districts dist INNER JOIN shr_cities city ON (dist.cityid = city.cityid) )  ON (cnt.districtid = dist.districtid)
                                LEFT JOIN shr_objectcategories oc on oc.objectid = cst.objectid and oc.objectcategoryid = 3202
                                LEFT JOIN shr_objectcategories oc2 ON oc2.objectid = cst.objectid AND oc2.objectcategoryid = 3355
                                LEFT JOIN smb_customers rslCst on cst.bcustomerid = rslCst.customerid
								  LEFT JOIN shr_objects rslobj on rslCst.objectid = rslobj.objectid and rslobj.active=true  
--WHERE cst.customerid =1564660
--WHERE aap.areacode =84 and aap.phonenumber=6770884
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
)";
$pgdb = pg_Connect( "host=".SMBHOST." port=".SMBPORT." dbname=".SMBDB." user=".SMBUSER." password=".SMBPASSWORD."" );
$result = pg_Exec( $pgdb, $strSQL );
//$arr = Array();
while($row = pg_fetch_assoc($result)){
    /*echo '<pre>';
    print_r($row);
    echo '</pre>';*/
    //die;
    //if($row['segmentation_category']==3202) $isPremium='YES';

    ($row['vdsl_flag'] == 't') ? $row['vdsl_flag'] = '1': $row['vdsl_flag'] = '0';
    mysql_query("INSERT INTO  SimbaADSL (customerid,name,description,address,homephone,workphone,mobile1,mobile2,fax,dslphone,areacode,phonenumber,lineowner,adslexchangeid,emailusername,model,hostingpackage,limited,khadamaty,speedname,segmentation_category,reseller_name,vdsl)VALUES (
'".$row['customerid']."',  '".$row['name']."', '".$row['description']."','".$row['address']."','".$row['homephone']."', '".$row['workphone']."','".$row['mobile1']."','".$row['mobile2']."','".$row['fax']."','".$row['dslphone']."','".$row['areacode']."','".$row['phonenumber']."','".$row['lineowner']."','".$row['adslexchangeid']."','".$row['emailusername']."','".$row['model']."','".$row['hostingpackage']."','".$row['limited']."','".$row['khadamaty']."','".$row['speedname']."','".$row['segmentation_category']."','".$row['reseller_name']."','".$row['vdsl_flag']."')",$link);
    /*
    $arr[]['custom_field_22'] = $row[0];
    if($row[9]=='Local Loop')
    {
        $dslPhone[0] ='2';
        $dslPhone[1] ='0';
    }
    else
    {
    $dslPhone = explode("-", $row[9]);
    }
    $arr[]['areacode'] = $dslPhone[0];						//areacode
    $arr[]['custom_field_25'] = $dslPhone[1];						//dslphone
    //$arr[]['custom_field_31'] = $row[2];						//pop name
    $arr[]['custom_field_45'] = $row[14];						//username
    $arr[]['custom_field_26'] = $row[14]."@tedata.net.eg";	//mail
        $arr[]['custom_field_27'] = $row[1];
if($row[20])
    {
    $arr[]['custom_field_23'] ='YES';
    }
                            //contact name
    $contPhone = explode("-",$row[4]);
        if( sizeof($contPhone) == "2" ) {
        $arr[]['custom_field_29'] = $contPhone[1];			//contact phone
        }else {
        $arr[]['custom_field_29'] =$contPhone[0];				//contact phone
        }
    //$arr[][''] = $row[3];									//address
    $mobile = str_replace('-','',$row[6]);
    $arr[]['custom_field_28'] = $mobile;				//mobile
    $arr[]['custom_field_32'] = $row[12];						//line owner
    $arr[][9] = $row[15];						//model
    $arr[][10]= $row[13];
    break;
    */
}
//echo '<pre>';
//print_r($arr);



?>