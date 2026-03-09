<?php defined('BASEPATH') OR exit('No direct script access allowed');  
/**
 * @author      OSS Dev Team
 * @package     TTS-Te\Modules\Integrations\Models
 */
class Simba_model extends MY_Model
{
    
    public function __construct()
    {
        parent::__construct();
        // Connect to Simba database
        if ($this->config->item('using_simba_db'))
        {
            $this->set_other_db('simba');
            $this->sel_db = $this->other_db;
        }
        else
        {
            return FALSE;   
        }
    }

    /**
     * Get data from Simba DB.
     *
     * @param array $area_code, $phone_no, $customer_no.
     * @return array (
     *              [customerid] => 00000
                    [name] => Sample Name
                    [description] => Dokki
                    [reseller_name] => 
                    [address] => 
                    [homephone] => 2-33372854
                    [workphone] => -
                    [mobile1] => 0120-7843942
                    [mobile2] => 0122-0109106
                    [fax] => -
                    [dslphone] => 2-33372854
                    [areacode] => 2
                    [phonenumber] => 33372854
                    [lineowner] => ''
                    [adslexchangeid] => 6
                    [emailusername] => 33372854
                    [model] => NORMAL
                    [hostingpackage] => 
                    [limited] => 0
                    [khadamaty] => 0
                    [speedname] => 2048/4
                    [segmentation_category] => 
                    [vdsl_flag] => f
     *          )
     */
    public function get_customer_data($input)
    {
        if (empty($input))
        { 
            return FALSE;
        }
        if ($input['customer_no'])
        {
            $where = ' WHERE cst.customerid ='. $input['customer_no'];
        }
        elseif ($input['phone_no'] && $input['area_code'])
        {
            $where = ' WHERE aap.areacode ='.$input['area_code'].' and aap.phonenumber='.$input['phone_no'];
        }elseif($input['phone_no']){
            $where = ' WHERE aap.phonenumber='.$input['phone_no'];
        }
        else
        {
            return FALSE;
        }
        $sql = "
        (SELECT cst.customerid, cstobj.name, dist.description, rslobj.name  as Reseller_Name ,
            (CASE WHEN cnt.buildingnumber IS NULL THEN '' ELSE cnt.buildingnumber END) || (CASE WHEN cnt.streetname IS NULL THEN '' ELSE cnt.streetname END) || ', ' || (CASE WHEN dist.description IS NULL THEN '' ELSE dist.description END) || ', ' || (CASE WHEN city.description IS NULL THEN '' ELSE city.description END) || ', Flat : ' ||(CASE WHEN cnt.flatnumber IS NULL THEN '' ELSE cnt.flatnumber END)  AS address,
            (CASE WHEN cnt.homephoneareacode IS NULL THEN '' ELSE cnt.homephoneareacode::text END) || '-' || (CASE WHEN cnt.homephonenumber IS NULL THEN '' ELSE cnt.homephonenumber::text END ) as homephone ,
            (CASE WHEN cnt.workphoneareacode IS NULL THEN '' ELSE cnt.workphoneareacode::text END) || '-' || (CASE WHEN cnt.workphonenumber IS NULL THEN '' ELSE cnt.workphonenumber::text END ) as workphone,
            (CASE WHEN cnt.mobile1networkprefix IS NULL THEN '' ELSE cnt.mobile1networkprefix::text END) || '-' || (CASE WHEN cnt.mobile1number IS NULL THEN '' ELSE cnt.mobile1number::text END ) as mobile1,
            (CASE WHEN cnt.mobile2networkprefix IS NULL THEN '' ELSE cnt.mobile2networkprefix::text END) || '-' || (CASE WHEN cnt.mobile2number IS NULL THEN '' ELSE cnt.mobile2number::text END ) as mobile2,
            (CASE WHEN cnt.faxareacode IS NULL THEN '' ELSE cnt.faxareacode::text END) || '-' || (CASE WHEN cnt.faxnumber IS NULL THEN '' ELSE cnt.faxnumber::text END ) as fax ,
            ( CASE WHEN localloop THEN 'Local Loop' Else ( aap.areacode || '-' || aap.phonenumber ) end) as dslphone,aap.areacode,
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
            INNER JOIN shr_objects cstobj ON (cst.objectid = cstobj.objectid and cstobj.active=true )
            INNER JOIN smb_contacts cnt ON (cst.contactid = cnt.contactid)
            LEFT JOIN smb_vwpackages p ON (p.packageid = acc.packageid)
            LEFT JOIN (shr_districts dist INNER JOIN shr_cities city ON (dist.cityid = city.cityid) )  ON (cnt.districtid = dist.districtid)
            LEFT JOIN shr_objectcategories oc on oc.objectid = cst.objectid and oc.objectcategoryid = 3202
            LEFT JOIN shr_objectcategories oc2 ON oc2.objectid = cst.objectid AND oc2.objectcategoryid = 3355
            LEFT JOIN smb_customers rslCst on cst.bcustomerid = rslCst.customerid
            LEFT JOIN shr_objects rslobj on rslCst.objectid = rslobj.objectid and rslobj.active=true
            ".$where." 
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
            INNER JOIN shr_objects cstobj ON (cst.objectid = cstobj.objectid and cstobj.active=true)
            INNER JOIN smb_corporates cor ON (cst.corporateid = cor.corporateid)
            LEFT JOIN smb_vwpackages p ON (p.packageid = acc.packageid)
            LEFT JOIN (shr_districts dist INNER JOIN shr_cities city ON (dist.cityid = city.cityid) )  ON (cor.districtid = dist.districtid)
            LEFT JOIN shr_objectcategories oc on oc.objectid = cst.objectid and oc.objectcategoryid = 3202
            LEFT JOIN shr_objectcategories oc2 ON oc2.objectid = cst.objectid AND oc2.objectcategoryid = 3355
            LEFT JOIN smb_customers rslCst on cst.bcustomerid = rslCst.customerid
            LEFT JOIN shr_objects rslobj on rslCst.objectid = rslobj.objectid and rslobj.active=true
            ".$where." 
        )";
        
        $query = $this->sel_db->query($sql);

        return $query->row_array();
    }

    /**
     * Get Domain and Hosts data from Simba DB.
     * param array $domain_name, $customer_no.
     */
    public function get_domain_customer_data($input)
    {
        if (empty($input))
        {
            return FALSE;
        }

        $domain_name = $input['domain_name'];
        $account_number = $input['account_number'];

        if(! empty($account_number))
        {

            $sql = "(SELECT customerid,name,description,reseller_name,address,homephone,MAX(workphone)workphone,mobile1,mobile2,fax,MAX(dslphone)dslphone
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
                    WHERE cst.customerid = '$account_number'
                    )as main
                    GROUP BY
                    customerid,name,description,reseller_name,address,homephone,mobile1,mobile2,fax,model,limited,khadamaty,segmentation_category,vdsl_flag,ispremium
                    )";

        }
        elseif(! empty($domain_name))
        {
            $sql = "(SELECT cst.customerid,cstname.name,'' description,''reseller_name,(CASE WHEN cnt.buildingnumber IS NULL THEN '' ELSE cnt.buildingnumber END) || (CASE WHEN cnt.streetname IS NULL THEN '' ELSE cnt.streetname END) || ', ' || (CASE WHEN dist.description IS NULL THEN '' ELSE dist.description END) || ', ' || (CASE WHEN city.description IS NULL THEN '' ELSE city.description END) || ', Flat : ' ||(CASE WHEN cnt.flatnumber IS NULL THEN '' ELSE cnt.flatnumber END)  AS address,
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
                        AND opv4.propertyvalue = '$domain_name'
                        )";
        }
        else
        {
            return FALSE;
        }

        $query = $this->sel_db->query($sql);

        return $query->row_array();
    }

    /**
     * Get EVDO data from Simba DB.
     * param array $area_code, $phone_no, $customer_no.
     */
    public function get_evdo_customer_data($input)
    {
        if (empty($input))
        {
            return FALSE;
        }

        if ($input['phone_no'])
        {
                if($input['area_code'])
                {
                    $where = " WHERE areacode = ".$input['area_code']." AND phonenumber = ".$input['phone_no'];
                }
                else
                {
                    $where = " WHERE phonenumber = ".$input['phone_no'];
                }
        }
        elseif ($input['account_number'])
        {
            $where = ' WHERE customerid ='. $input['account_number'];
        }
        else
        {
            return FALSE;
        }

        $sql="Select * from smb_vwevdocustomercontact  ".$where;

        $query = $this->sel_db->query($sql);

        return $query->row_array();
    }

    /**
     * Get FTTH customer data.
     *
     * @param array $area_code, $phone_no, $customer_no.
     * @return array
     */
    public function get_ftth_customer_data($input)
    {
    	
		//select * from smb_vwftthcustomercontact ftth inner join smb_customers c on c.customerid=ftth.customerid and ftth.customerid =888888
//inner join shr_objects sh on sh.objectid=c.objectid and sh.active=true
		
        if (empty($input))
        {
            return FALSE;
        }

        if ($input['phone_no'])
        {
            if($input['area_code'])
            {
                $where = " areacode = '".$input['area_code']."' AND phonenumber = '".$input['phone_no']."'";
            }
            else
            {
                $where = " phonenumber = '".$input['phone_no']."'";
            }
        }
        elseif ($input['account_number'])
        {
            $where = " customerid ='". $input['account_number']."'";
        }
        else
        {
            return FALSE;
        }

       // $sql = "select * from smb_vwftthcustomercontact where ".$where;
	$sql = "select * from smb_vwftthcustomercontact ftth inner join smb_customers c on c.customerid=ftth.customerid and ftth.".$where."inner join shr_objects sh on sh.objectid=c.objectid and sh.active=true";
        $query = $this->sel_db->query($sql);

        return $query->row_array();
    }
}
