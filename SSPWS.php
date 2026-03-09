<?php

error_reporting(0); 
require_once('nusoap.php');
$server = new soap_server;
// Register the method to expose
$server->configureWSDL('TTS Integration With SSP', 'urn:TTS');
$server->xml_encoding = 'UTF-8';
$server->soap_defencoding = 'UTF-8';
$server->decode_utf8 = false;

$server->register("newTicket",
    array("userName" => "xsd:string",
        "password" => "xsd:string",
        "ticketTitle"=> "xsd:string",
        "problemType" => "xsd:string",
        "platform" => "xsd:string",
        "problemDescription" => "xsd:string",
        "accountNumber" => "xsd:string",
        "attachmentPath" => "xsd:string",
        "ADSLPhoneNumber" => "xsd:string",
        "areaCode" => "xsd:string",                  
        "lastMile" => "xsd:string",
        "ADSLUserName" => "xsd:string",
        "isPremium" => "xsd:string",
        "customerMobile" => "xsd:string",
        "eMailUserName" => "xsd:string",
        "contactName" => "xsd:string",
        "contactPhoneNumber" => "xsd:string",
        "lineOwner" => "xsd:string",
        "Speed" => "xsd:string",
        "DSLAM" => "xsd:string",
        "Frame" => "xsd:string",
        "Card" => "xsd:string",
        "Port" => "xsd:string",
        "DSLAMTypeName" => "xsd:string",
        "DSLExchange" => "xsd:string",
        "DSLExchangeID" => "xsd:string",
        "ADSLActivationDate" => "xsd:string"),
    array("ticketNumber" => "xsd:string"),
    "newTicket",
    "urn:TTS#newTicket",
    'rpc',
    "encoded",
    'Create new ticekt on TTS through SSP'        // documentation
);

$server->register("viewTicket",
    array("userName" => "xsd:string",
        "password" => "xsd:string",
        "ticketNumber" => "xsd:string"),
    array("ticketNumber" => "xsd:string",
        "customerFullName"=>"xsd:string",
        "customerNumber"=>"xsd:string",
        "createDate"=>"xsd:string",
        "status" => "xsd:string",
        "subReason" => "xsd:string",
        "source" => "xsd:string",
        "problemDescription" => "xsd:string",
        "title" => "xsd:string",
        "problemType" => "xsd:string",
        "platform" => "xsd:string",
        "supporterGroup"=>"xsd:string",
        "closureDate" => "xsd:string",
        "comments" => "xsd:Array",
        "attachmentPath" => "xsd:Array"),
    "viewTicket",
    "urn:TTS#viewTicket",
    'rpc',
    "encoded",
    'view ticket details from TTS through SSP'        // documentation
);

$server->register("newComment",
    array("userName" => "xsd:string",
        "password" => "xsd:string",
        "ticketNumber"=> "xsd:string",
        "comment" => "xsd:string"),
    array("hasCommentCreated" => "xsd:string"),
    "newComment",
    "urn:TTS#newComment",
    'rpc',
    "encoded",
    'Add new comment on TTS through SSP'        // documentation
);

$server->register("viewTicketsList",
    array("userName" => "xsd:string",
        "password" => "xsd:string",
        "customerNumber"=> "xsd:int",
        "listCount"=> "xsd:int"),
    array("list"=> "xsd:Array"),
    "viewTicketsList",
    "urn:TTS#viewTicketsList",
    'rpc',
    "encoded",
    'view list of tickets for a certain customer limited with a certain number on TTS through SSP'        // documentation
);

$server->register("listProblemTypes",
    array("userName" => "xsd:string",
        "password" => "xsd:string",
		"platform" => "xsd:string"),
    array("list"=> "xsd:Array"),
    "listProblemTypes",
    "urn:TTS#listProblemTypes",
    'rpc',
    "encoded",
    'view list of problem types on TTS through SSP'        // documentation
);


$server->register("updateAttachment",
    array("userName" => "xsd:string",
        "password" => "xsd:string",
        "ticketNumber"=> "xsd:string",
        "attachmentPath" => "xsd:string"),
    array("hasAttachUpdated" => "xsd:string"),
    "updateAttachment",
    "urn:TTS#updateAttachment",
    'rpc',
    "encoded",
    'Add another attach on TTS through SSP'        // documentation
);

/*$server->register("getNonClosedTicketInfo",
		array("userName" => "xsd:string",
		      "password" => "xsd:string",
			  "ADSLno" => "xsd:string"),
		array("ticketStatus" => "xsd:string",
		      "supporterPool"=>"xsd:string",
			  "ticketNumber"=>"xsd:string",
			  "ticketTitle"=>"xsd:string",
			  "problemType"=>"xsd:string",
			  "creationTime"=>"xsd:string",
			  "logs"=>"xsd:Array"),
		"getNonClosedTicketInfo",
		"urn:TTS#getNonClosedTicketInfo",
		'rpc',
		"encoded",
		'get non closed ticket info, using ADSL number'        // documentation
);
*/
$server->register("updateTicketInfo",
    array("userName" => "xsd:string",
        "password" => "xsd:string",
        "ticketNumber" => "xsd:string",
        "logDescription" => "xsd:string",
        "problemType" => "xsd:string",
        "supporterGroup" => "xsd:string",
        "ticketStatus" => "xsd:string",
        "closingReason" => "xsd:string",
        "source" => "xsd:string"),
    array("output"=>"xsd:string"),
    "updateTicketInfo",
    "urn:TTS#updateTicketInfo",
    'rpc',
    "encoded",
    'update ticket information'        // documentation
);

function newTicket($userName,
                   $password,
                   $ticketTitle,
                   $problemType,
                   $platform,
                   $problemDescription,
                   $accountNumber,
                   $attachmentPath,
                   $ADSLPhoneNumber,
                   $areaCode,
                   $lastMile,
                   $ADSLUserName,
                   $isPremium,
                   $customerMobile,
                   $eMailUserName,
                   $contactName,
                   $contactPhoneNumber,
                   $lineOwner,
                   $Speed,
                   $DSLAM,
                   $Frame,
                   $Card,
                   $Port,
                   $DSLAMTypeName,
                   $DSLExchange,
                   $DSLExchangeID,
                   $ADSLActivationDate
)
{
    $settings = parse_ini_file('configuration/server_settings.php');
    if($settings['SSPUserName']==$userName && $settings['SSPPassword']==$password)
    {
        $validated='true';
        //echo die('"'.$attachmentPath.'"');
        if($ticketTitle=='' || $ticketTitle=='?')
        {
            //$ticketNumber='Ticket title is mandatory';
            $return = new soap_fault("Server",'Missed Input','Ticket title is mandatory','');
            $validated='false';
        }

        if($platform=='' || $platform=='?')
        {
            //$ticketNumber='Platform is mandatory';
            $return = new soap_fault("Server",'Missed Input','Platform is mandatory','');
            $validated='false';
        }

        if($accountNumber=='' || $accountNumber=='?')
        {
            //$ticketNumber='Account number is mandatory';
            $return = new soap_fault("Server",'Missed Input','Account number is mandatory','');
            $validated='false';
        }

        if($ADSLPhoneNumber=='' || $ADSLPhoneNumber=='?')
        {
            //$ticketNumber='ADSL phone number is mandatory';
            $return = new soap_fault("Server",'Missed Input','ADSL phone number is mandatory','');
            $validated='false';
        }

        if($areaCode=='' || $areaCode=='?')
        {
            //$ticketNumber='Area code is mandatory';
            $return = new soap_fault("Server",'Missed Input','Area code is mandatory','');
            $validated='false';
        }
        ///////////
        if($ADSLUserName=='' || $ADSLUserName=='?')
        {
            //$ticketNumber='ADSL user name is mandatory';
            $return = new soap_fault("Server",'Missed Input','ADSL user name is mandatory','');
            $validated='false';
        }

        if($customerMobile=='' || $customerMobile=='?')
        {
            //$ticketNumber='Customer mobile is mandatory';
            $return = new soap_fault("Server",'Missed Input','Customer mobile is mandatory','');
            $validated='false';
        }

        if($eMailUserName=='' || $eMailUserName=='?')
        {
            //$ticketNumber='Email user name is mandatory';
            $return = new soap_fault("Server",'Missed Input','Email user name is mandatory','');
            $validated='false';
        }

        if($contactName=='' || $contactName=='?')
        {
            //$ticketNumber='Contact name is mandatory';
            $return = new soap_fault("Server",'Missed Input','Contact name is mandatory','');
            $validated='false';
        }

        if($contactPhoneNumber=='' || $contactPhoneNumber=='?')
        {
            //$ticketNumber='Contact phone number is mandatory';
            $return = new soap_fault("Server",'Missed Input','Contact phone number is mandatory','');
            $validated='false';
        }

        if($lineOwner=='' || $lineOwner=='?')
        {
            //$ticketNumber='Line owner is mandatory';
            $return = new soap_fault("Server",'Missed Input','Line owner is mandatory','');
            $validated='false';
        }

        if($isPremium=='' || $isPremium=='?')
        {
            //$ticketNumber='Is premium, is mandatory';
            $return = new soap_fault("Server",'Missed Input','Is premium is mandatory','');
            $validated='false';
        }

        if($ADSLActivationDate=='' || $ADSLActivationDate=='?')
        {
            //$ticketNumber='ADSL activation date is mandatory';
            $return = new soap_fault("Server",'Missed Input','ADSL activation date is mandatory','');
            $validated='false';
        }
        if($DSLAMTypeName=='' || $DSLAMTypeName=='?')
        {
            //$ticketNumber='DSLAM type name is mandatory';
            $return = new soap_fault("Server",'Missed Input','DSLAM type name is mandatory','');
            $validated='false';
        }

        if($Speed=='' || $Speed=='?')
        {
            //$ticketNumber='Speed is mandatory';
            $return = new soap_fault("Server",'Missed Input','Speed is mandatory','');
            $validated='false';
        }


        if($DSLExchange=='' || $DSLExchange=='?')
        {
            //$ticketNumber='DSL exchange is mandatory';
            $return = new soap_fault("Server",'Missed Input','DSL exchange is mandatory','');
            $validated='false';
        }
        ///
        if($lastMile=='' || $lastMile=='?')
        {
            //$ticketNumber='Last Mile is mandatory';
            $return = new soap_fault("Server",'Missed Input','Last Mile is mandatory','');
            $validated='false';
        }

        if($DSLExchangeID=='' || $DSLExchangeID=='?')
        {
            //$ticketNumber='DSLExchangeID is mandatory';
            $return = new soap_fault("Server",'Missed Input','DSLExchangeID is mandatory','');
            $validated='false';
        }

        if($DSLAM=='' || $DSLAM=='?')
        {
            //$ticketNumber='DSLAM is mandatory';
            $return = new soap_fault("Server",'Missed Input','DSLAM is mandatory','');
            $validated='false';
        }

        if($Frame=='' || $Frame=='?')
        {
            //$ticketNumber='Frame is mandatory';
            $return = new soap_fault("Server",'Missed Input','Frame is mandatory','');
            $validated='false';
        }

        if($Card=='' || $Card=='?')
        {
            //$ticketNumber='Card is mandatory';
            $return = new soap_fault("Server",'Missed Input','Card is mandatory','');
            $validated='false';
        }

        if($Port=='' || $Port=='?')
        {
            //$ticketNumber='Port is mandatory';
            $return = new soap_fault("Server",'Missed Input','Port is mandatory','');
            $validated='false';
        }

        if($problemDescription=='' || $problemDescription=='?')
        {
            //$ticketNumber='Problem description is mandatory';
            $return = new soap_fault("Server",'Missed Input','Problem description is mandatory','');
            $validated='false';
        }
        //echo $validated.'dddddd'.$platform;
        if($validated=='true')
        {
            $link = mysql_connect($settings['OOZ_SET_DATABASE_HOST'],$settings['OOZ_SET_DATABASE_USER'],$settings['OOZ_SET_DATABASE_PWD']);
            mysql_select_db($settings['OOZ_SET_DATABASE_NAME']);
            $rs=mysql_query("SELECT * FROM aims_items WHERE custom_field_3!='Closed' AND custom_field_22='".$accountNumber."' AND custom_field_19='".$platform."'",$link);
            //echo "SELECT * FROM aims_items WHERE custom_field_3!='Closed' AND custom_field_22=".$accountNumber;
            if(mysql_num_rows($rs)==0) // Create new tickets
            {
                //$columnArray['item_id'] = NULL;
                $columnArray['item_title'] = $ticketTitle;
                $columnArray['create_date'] = time();
                $columnArray['core_log_updated'] = time();
                $columnArray['user_security'] = $settings['SSPUserID'];
                $columnArray['creator_security'] = $settings['SSPUserID'];
                $columnArray['group_security'] = $settings['SSPGroupID'];
                $columnArray['custom_field_18'] = $problemType;
                $columnArray['custom_field_3'] = 'Open';
                $columnArray['custom_field_5'] = 'NO';
                $columnArray['custom_field_19'] = $platform;
                $columnArray['item_type_id'] = '1';
                $columnArray['custom_field_20'] = 'SSP';
                $columnArray['custom_field_42'] = $problemDescription;
                $columnArray['custom_field_45'] = $ADSLUserName;
                $columnArray['custom_field_22'] = $accountNumber;
                $columnArray['custom_field_25'] = $ADSLPhoneNumber;
                $columnArray['areacode'] = $areaCode;
                $columnArray['custom_field_43'] = $lastMile;
                $columnArray['custom_field_23'] = $isPremium;
                $columnArray['custom_field_28'] = $customerMobile;
                $columnArray['custom_field_26'] = $eMailUserName;
                $columnArray['custom_field_27'] = $contactName;
                $columnArray['custom_field_29'] = $contactPhoneNumber;
                $columnArray['custom_field_32'] = $lineOwner;
                $columnArray['custom_field_33'] = $Speed;
                $columnArray['custom_field_38'] = $DSLAM;
                $columnArray['custom_field_37'] = $Frame;
                $columnArray['custom_field_39'] = $Card;
                $columnArray['custom_field_40'] = $Port;
                $columnArray['custom_field_50'] = $DSLAMTypeName;
                $columnArray['custom_field_31'] = $DSLExchange;
                $columnArray['custom_field_8'] = $DSLExchangeID;
                $columnArray['custom_field_41'] = date("d/m/Y",$ADSLActivationDate);
                $sql=sqlInsert('aims_items', $columnArray);
                //echo die($sql.'ddddddddddd');
                mysql_query($sql);
                unset($columnArray);
                $return=mysql_insert_id();
                //Add Log
                $log_status_sequence=1;
                $log_supportgroup_sequence=1;
                mysql_query("insert into aims_core_log (id,item_id,create_date,item_identifier,security_id,role_id,log_status_sequence,status_text) values (NULL,'".$return."','".time()."','1','1','0','".$log_status_sequence."','Open')",$link);
                mysql_query("insert into aims_core_log (id,item_id,create_date,item_identifier,security_id,role_id,log_supportgroup_sequence,support_group) values (NULL,'".$return."','".time()."','1','1','0','".$log_supportgroup_sequence."','SSP- Supporter Group')",$link);
                mysql_query("insert into aims_core_log (id,item_id,create_date,item_identifier,security_id,role_id,log_item_sequence,log_text ) values (NULL,'".$return."','".time()."','1','1','0','.$log_item_sequence.' ,'Ticket was created through SSP' )",$link);

                if($attachmentPath!='' && $attachmentPath!='?' && $attachmentPath!='null')
                {
                    if(file_exists($settings['SSP_ATTACHMENTS_PATH'].$attachmentPath))
                    {
                        //$fileName=substr($attachmentPath, strrpos($attachmentPath, '/') + 1);
                        //$fileName=basename($attachmentPath);
                        //$fixedName = preg_replace('/[^a-zA-Z0-9\.\$\%\'\`\-\@\{\}\~\!\#\(\)\&\_\^]/', '', str_replace(array (' ', '%20', '\'', '"'), array ('_', '_', '_', '_'), $fileName));    //echo die($fixedName);
                        //$time=time();
                        //copy($attachmentPath,$settings['OOZ_SET_ATTACHMENTS_PATH'] . $time . '_' . $fixedName);
                        $columnArray['id'] = lastID('aims_item_attachments', 'id', '')+1;
                        $columnArray['item_id'] = $return;
                        //$columnArray['file_name'] = $time . '_' . $fixedName;
                        $columnArray['file_name'] = $attachmentPath;
                        //$columnArray['file_name'] = $attachmentPath;
                        //$columnArray['file_type'] = mime_content_type ($attachmentPath);
                        $columnArray['file_type'] = get_mime_type($settings['SSP_ATTACHMENTS_PATH'].$attachmentPath);
                        $columnArray['file_size'] = filesize($settings['SSP_ATTACHMENTS_PATH'].$attachmentPath);
                        $columnArray['added_by'] = $settings['SSPUserID'];
                        $columnArray['create_date'] = time();
                        $columnArray['type'] = 'SSP';
                        // Insert into attachment table
                        mysql_query(sqlInsert('aims_item_attachments', $columnArray));
                    }
                    else
                    {
                        $return = new soap_fault("Server",'Missed input','The file is not exists','');
                    }
                }
                /*else
                {
                 $return = new soap_fault("Server",'Missed Input','File path is required','');
                }*/

            }
            else // report error
            {
                //$ticketNumber=0;
                $return = new soap_fault("Server",'Duplicate entry','Account has an open ticket','');
            }
        }
    }
    else
    {
        //$ticketNumber='Wrong user name or password';
        $return = new soap_fault("Server",'Wrong Input','Wrong user name or password','');
    }
    return  $return;
}

function viewTicket($userName,$password,$ticketNumber)
{
    $arr=array();
    $settings = parse_ini_file('configuration/server_settings.php');
    if($settings['SSPUserName']==$userName && $settings['SSPPassword']==$password)
    {
        if($ticketNumber!='' && $ticketNumber!='?')
        {
            $link = mysql_connect($settings['OOZ_SET_DATABASE_HOST'],$settings['OOZ_SET_DATABASE_USER'],$settings['OOZ_SET_DATABASE_PWD']);
            mysql_select_db($settings['OOZ_SET_DATABASE_NAME']);
            $rs=mysql_query("SELECT * FROM aims_items  LEFT JOIN aims_groups ON group_id=group_security WHERE item_id='".$ticketNumber."'",$link);
            //echo "SELECT * FROM aims_items LEFT JOIN aims_closing_reason ON platform=custom_field_19 AND problem=custom_field_18 AND status=custom_field_3 WHERE item_id=".$ticketNumber;
            if(mysql_num_rows($rs)>0)
            {
                $attachmentRs=mysql_query("SELECT * FROM aims_item_attachments WHERE item_id=".$ticketNumber,$link);
                $attachmentArray=array();
                $i=0;
                if(mysql_num_rows($attachmentRs)>0)
                {
                    while($attachmentRow=mysql_fetch_array($attachmentRs))
                    {
                        if($attachmentRow["type"]=='SSP')
                        {
                            $attachmentArray[$i]["attachmentPath"]=$attachmentRow["file_name"];
                            $i++;
                        }
                    }
                }
                $commentRs=mysql_query("SELECT * FROM aims_item_comments C LEFT JOIN aims_users U ON  C.user_id= U.user_id WHERE item_id=".$ticketNumber,$link);
                //echo "SELECT * FROM aims_item_comments C LEFT JOIN aims_users U ON  C.user_id= U.user_id WHERE item_id=".$ticketNumber;
                $commentsArray=array();
                $i=0;
                if(mysql_num_rows($commentRs)>0)
                {
                    while($commentRow=mysql_fetch_array($commentRs))
                    {
                        $commentsArray[$i]['user']=$commentRow["user_name"];
                        $commentsArray[$i]['time']=$commentRow["time"];
                        $commentsArray[$i]['comment']=$commentRow["comment"];
                        $i++;
                    }
                }
                //print_r($commentsArray);
                //echo die();
                $row=mysql_fetch_array($rs);
                $arr["ticketNumber"]=$row["item_id"];
                $arr["customerFullName"]=$row["custom_field_27"];
                $arr["customerNumber"]=$row["custom_field_22"];
                $arr["createDate"]=$row["create_date"];
                $arr["status"]=$row["custom_field_3"];
                //if($row["custom_field_3"]=='Waiting for customer')
                $arr["subReason"]=$row["custom_field_48"];
                //else
                //$arr["subReason"]=NULL;
                $arr["source"]=$row["custom_field_20"];
                $arr["problemDescription"]=$row["custom_field_42"];
                $arr["title"]=$row["item_title"];
                $arr["problemType"]=$row["custom_field_18"];
                $arr["platform"]=$row["custom_field_19"];
                $arr["supporterGroup"]=$row["group_name"];
                ($arr["status"]=='Closed')?$date=$row["core_log_updated"]:$date='';
                $arr["closureDate"]=$date;
                $arr["comments"]=$commentsArray;
                $arr["attachmentPath"]=$attachmentArray;
                $return=$arr;
            }
            else
            {
                //$arr["ticketNumber"]='There is no ticket matched with that number,'.$ticketNumber;
                $return = new soap_fault("Server",'Wrong Input','There is no ticket matched with that number,'.$ticketNumber,'');
            }
        }
        else
        {
            //$arr["ticketNumber"]='Ticket number is required';
            $return = new soap_fault("Server",'Missed Input','Ticket number is required','');
        }
    }
    else
    {
        //$arr["ticketNumber"]='Wrong user name or password';
        $return = new soap_fault("Server",'Wrong Input','Wrong user name or password','');
    }
    return $return;
}

function viewTicketsList($userName,$password,$customerNumber,$listCount)
{
    $settings = parse_ini_file('configuration/server_settings.php');
    if($settings['SSPUserName']==$userName && $settings['SSPPassword']==$password)
    {
        if($customerNumber!='' && $customerNumber!='?') //221226
        {
            $link = mysql_connect($settings['OOZ_SET_DATABASE_HOST'],$settings['OOZ_SET_DATABASE_USER'],$settings['OOZ_SET_DATABASE_PWD']);
            mysql_select_db($settings['OOZ_SET_DATABASE_NAME']);
            $sqlCount="SELECT * FROM aims_items WHERE custom_field_22='".$customerNumber."'";
            $rsCount=mysql_query($sqlCount,$link);
            if(mysql_num_rows($rsCount)>0)
            {
                ($listCount>0)?$limit=$listCount:$limit=1;
                $sql="SELECT item_id,custom_field_3,custom_field_20, item_title, custom_field_18,custom_field_19,create_date,custom_field_27,custom_field_22,custom_field_48 FROM aims_items WHERE custom_field_22='".$customerNumber."' ORDER BY item_id DESC LIMIT ".$limit;
                //echo $sql;
                $rs=mysql_query($sql,$link);
                if(mysql_num_rows($rs)>0)
                {
                    while($row=mysql_fetch_array($rs))
                    {
                        $return[]=array("ticketNumber"=>$row["item_id"],"status"=>$row["custom_field_3"],"source"=>$row["custom_field_20"],"title"=>$row["item_title"],"problemType"=>$row["custom_field_18"],"platform"=>$row["custom_field_19"],"createDate"=>$row["create_date"],"customerFullName"=>$row["custom_field_27"],"customerNumber"=>$row["custom_field_22"],"subReason"=>$row["custom_field_48"]);
                    }
                }
                else
                {
                    $return[]=array("ticketNumber"=>'',"status"=>'',"source"=>'',"title"=>'',"problemType"=>'',"platform"=>'',"createDate"=>'',"customerFullName"=>'',"customerNumber"=>'',"subReason"=>'');
                }
            }
            /*else
            {
             $return = new soap_fault("Server",'Missed Input','There are no tickets created for customer number,'.$customerNumber,'');
            }*/
        }
        else
        {
            $return = new soap_fault("Server",'Missed Input','Customer number is required','');
        }
    }
    else
    {
        $return = new soap_fault("Server",'Wrong Input','Wrong user name or password','');
    }
    return $return;
}


function newComment($userName,$password,$ticketNumber,$comment)
{
    $settings = parse_ini_file('configuration/server_settings.php');
    if($settings['SSPUserName']==$userName && $settings['SSPPassword']==$password)
    {
        if($ticketNumber!='' && $ticketNumber!='?')
        {
            if($comment!='' && $comment!='?')
            {
                // CR# 10863
                if(strlen($comment)<255)
                {
                    $link = mysql_connect($settings['OOZ_SET_DATABASE_HOST'],$settings['OOZ_SET_DATABASE_USER'],$settings['OOZ_SET_DATABASE_PWD']);
                    mysql_select_db($settings['OOZ_SET_DATABASE_NAME']);
                    $rs=mysql_query("SELECT * FROM aims_items WHERE (custom_field_19='ADSL' OR custom_field_19='VDSL') AND custom_field_3!='Closed' AND item_id=".$ticketNumber,$link);
                    if(mysql_num_rows($rs)>0)
                    {
                        $columnArray['comment_id'] = NULL;
                        $columnArray['item_id'] = $ticketNumber;
                        $columnArray['user_id'] = $settings['SSPUserID'];
                        $columnArray['time'] = time();
                        $columnArray['comment'] = $comment;
                        $sql=sqlInsert('aims_item_comments', $columnArray);
                        $rsAdd=mysql_query($sql);
                        ($rsAdd)?$return=1:$return=0;
                        unset($columnArray);
                        // CR# 10862
                        $row=mysql_fetch_array($rs);
                        if($row['custom_field_3']=='Waiting for customer')
                        {
                            mysql_query("UPDATE aims_items SET custom_field_3='Waiting for response', group_security='".$settings['SSPGroupID']."' WHERE item_id=".$ticketNumber);
                        }
                        // End of CR# 10862
                    }
                    else
                    {
                        //$hasCommentCreated='No matched ticket with this ticket number:'.$ticketNumber;
                        $return = new soap_fault("Server",'Wrong Input','No matched ticket with this ticket number:'.$ticketNumber,'');
                    }
                }
                else
                {
                    $return = new soap_fault("Server",'Wrong Input','Comment cannot be more than 255 char','');
                }
            }
            else
            {
                //$hasCommentCreated='Comment cannot be empty';
                $return = new soap_fault("Server",'Wrong Input','Comment cannot be empty','');
            }
        }
        else
        {
            //$hasCommentCreated='Ticket number is required';
            $return = new soap_fault("Server",'Wrong Input','Ticket number is required','');
        }
    }
    else
    {
        //$hasCommentCreated='Wrong user name or password';
        $return = new soap_fault("Server",'Wrong Input','Wrong user name or password','');
    }
    return $return;
}


function listProblemTypes($userName,$password,$platform)
{
    $settings = parse_ini_file('configuration/server_settings.php');
    if($settings['SSPUserName']==$userName && $settings['SSPPassword']==$password)
    {
        $link = mysql_connect($settings['OOZ_SET_DATABASE_HOST'],$settings['OOZ_SET_DATABASE_USER'],$settings['OOZ_SET_DATABASE_PWD']);
        mysql_select_db($settings['OOZ_SET_DATABASE_NAME']);
		if($platform!='' && $platform!='?')
        {
        	if($platform == 'VDSL' OR $platform == 'ADSL')
			{
		        $sql="SELECT sub_menu_values FROM  `aims_custom_field_menu_values` WHERE  `custom_field_id` =19 AND menu_value='".$platform."'";
		       // echo $sql;die;
		        $rs=mysql_query($sql,$link);
		        if(mysql_num_rows($rs)>0)
		        {
		            $row=mysql_fetch_array($rs);
		            $arr=explode(',',$row["sub_menu_values"]);
		            foreach($arr as $key => $value)
		            {
		                $return[]=$value;
		            }
		        }
			}
			else 
			{
				$return = new soap_fault("Server",'Invalid platform','platform must be ADSL or VDSL','');
			}
	    }
		else
        {
            //platform is required
            $return = new soap_fault("Server",'Missing platform','platform is required','');
        }
    }
    else
    {
        //$list='Wrong user name or password';
        $return = new soap_fault("Server",'Wrong Input','Wrong user name or password','');
    }
    return $return;
}

function updateAttachment($userName,$password,$ticketNumber,$attachmentPath)
{
    $settings = parse_ini_file('configuration/server_settings.php');
    if($settings['SSPUserName']==$userName && $settings['SSPPassword']==$password)
    {
        $link = mysql_connect($settings['OOZ_SET_DATABASE_HOST'],$settings['OOZ_SET_DATABASE_USER'],$settings['OOZ_SET_DATABASE_PWD']);
        mysql_select_db($settings['OOZ_SET_DATABASE_NAME']);
        $sql="SELECT * FROM  `aims_items` WHERE  `item_id` =".$ticketNumber;
        $rs=mysql_query($sql);
        if(mysql_num_rows($rs)>0)
        {
            if($attachmentPath!='' && $attachmentPath!='?')
            {
                if(file_exists($settings['SSP_ATTACHMENTS_PATH'].$attachmentPath))
                {
                    $fileName=basename($settings['SSP_ATTACHMENTS_PATH'].$attachmentPath);
                    $columnArray['id'] = lastID('aims_item_attachments', 'id', '')+1;
                    $columnArray['item_id'] = $ticketNumber;
                    $columnArray['file_name'] = $fileName;
                    //$columnArray['file_type'] = filetype($attachmentPath);
                    $columnArray['file_type'] = get_mime_type($fileName);
                    $columnArray['file_size'] = filesize($settings['SSP_ATTACHMENTS_PATH'].$attachmentPath);
                    $columnArray['added_by'] = $settings['SSPUserID'];
                    $columnArray['create_date'] = time();
                    $columnArray['type'] = 'SSP';
                    // Insert into attachment table
                    //echo sqlInsert('aims_item_attachments', $columnArray);
                    //die();
                    $sql=sqlInsert('aims_item_attachments', $columnArray);
                    $rsAdd=mysql_query($sql);
                    ($rsAdd)?$return=1:$return=0;
                }
                else
                {
                    $return = new soap_fault("Server",'Missed Input','The file is not exists','');
                }
            }
            else
            {
                //$hasAttachUpdated='File path is required';
                $return = new soap_fault("Server",'Missed Input','File path is required','');
            }
        }
        else
        {
            //$hasAttachUpdated='There is no ticket matched with that number,'.$ticketNumber;
            $return = new soap_fault("Server",'Wrong Input','There is no ticket matched with that number,'.$ticketNumber,'');
        }
    }
    else
    {
        //$hasAttachUpdated='Wrong user name or password';
        $return = new soap_fault("Server",'Wrong Input','Wrong user name or password','');
    }
    return $return;
}

function getNonClosedTicketInfo($userName,$password,$ADSLno)
{
    $arr=array();
    $settings = parse_ini_file('configuration/server_settings.php');
    if($settings['TEDYUserName']==$userName && $settings['TEDYPassword']==$password)
    {
        if($ADSLno!='' && $ADSLno!='?')
        {
            $link = mysql_connect($settings['OOZ_SET_DATABASE_HOST'],$settings['OOZ_SET_DATABASE_USER'],$settings['OOZ_SET_DATABASE_PWD']);
            mysql_select_db($settings['OOZ_SET_DATABASE_NAME']);
            $rs=mysql_query("SELECT item_id,item_title,custom_field_18,create_date,custom_field_3,group_name FROM aims_items I LEFT JOIN aims_groups G ON I.group_security=G.group_id  WHERE custom_field_25='".$ADSLno."' ORDER BY item_id DESC",$link);
            if(mysql_num_rows($rs)>0)
            {
                $row=mysql_fetch_array($rs);
                if($row["custom_field_3"]!='Closed')
                {
                    $arr["ticketStatus"]=$row["custom_field_3"];
                    $arr["supporterPool"]=$row["group_name"];
                    $arr["ticketNumber"]=$row["item_id"];
                    $arr["ticketTitle"]=$row["item_title"];
                    $arr["problemType"]=$row["custom_field_18"];
                    $arr["creationTime"]=$row["create_date"];
                    $rsLog=mysql_query("SELECT log_text,user_name,create_date FROM aims_core_log C LEFT JOIN aims_users U ON C.security_id=U.user_id  WHERE item_id=".$row["item_id"],$link);
                    while($rowLog=mysql_fetch_array($rsLog))
                    {
                        if($rowLog["log_text"]!='')
                        {
                            $arr["logs"][]=array("user_name"=>$rowLog["user_name"],"text"=>$rowLog["log_text"],"log_time"=>$rowLog["create_date"]);
                        }
                    }

                    $return=$arr;
                }
                else
                {
                    $return = new soap_fault("101",'No Data','All tickets for ADSL: '.$ADSLno.' are closed');
                }
            }
            else
            {
                $return = new soap_fault("102",'No Data','No tickets are found for ADSL: '.$ADSLno);
            }
        }
        else
        {
            $return = new soap_fault("103",'Wrong Input','ADSL number is mandatory','');
        }
    }
    else
    {
        $return = new soap_fault("104",'Wrong Input','Wrong user name or password','');
    }
    return $return;
}

function updateTicketInfo($userName,$password,$ticketNumber,$logDescription,$problemType,$supporterGroup,$ticketStatus,$closingReason,$source)
{
                
    /// This should be fixed later. Hack to fix FCC problem. You should add minOccurs='0' to your parameter
    // http://sourceforge.net/p/nusoap/mailman/message/9221105/
    if($problemType=='FCC' && $source=='')
    {
        $source='FCC';
        $problemType='';
    }
    ///
    $isLogChanged='true';
    $isProblemChanged='true';
    $isGroupChanged='true';
    $isStatusChanged='true';
	
    $settings = parse_ini_file('configuration/server_settings.php');
    
    if($settings['TEDYUserName']==$userName && $settings['TEDYPassword']==$password)
    {
        if($ticketNumber!='' && $ticketNumber!='?')
        {
    $link = mysql_connect($settings['OOZ_SET_DATABASE_HOST'],$settings['OOZ_SET_DATABASE_USER'],$settings['OOZ_SET_DATABASE_PWD']);
    mysql_select_db($settings['OOZ_SET_DATABASE_NAME']);
    $ip= gethostbyaddr($_SERVER['REMOTE_ADDR']);
    $data['tiketnumber']=$ticketNumber;
    $data['logDescription']= str_replace("'", "", $logDescription);
    $data['problemType']=str_replace("'", "", $problemType);;;
    $data['supporterGroup']=str_replace("'", "", $supporterGroup);
    $data['ticketStatus']=str_replace("'", "", $ticketStatus);
    $data['closingReason']=str_replace("'", "", $closingReason);
    $data['Source']=str_replace("'", "", $source);
    $service_name="updateTicketInfo";
     //$data['source']=$source;
     $description=json_encode($data);
     $time= time();        
    
   
     /********************** fayrouz*********************/
            
           
            $rs = mysql_query("SELECT custom_field_3 FROM aims_items WHERE item_id='".$ticketNumber."'",$link);
            if(mysql_num_rows($rs)>0)
            {
                if(mysql_result($rs,0,'custom_field_3')!='Closed') // closed ticket cannot be updated
                {
                    $ticketSource=getCurrentItem('menu_value','aims_custom_field_menu_values'," WHERE menu_value like binary '".$source."' AND custom_field_id='20'");
                    if($ticketSource!='')
                    {
                        //$agentUserID=getCurrentItem('user_id','aims_users'," WHERE user_name='".$agentUserName."'");
                        if($problemType!='' && $problemType!='?')
                        {
                            $problemTypes=explode(',',getCurrentItem('sub_menu_values','aims_custom_field_menu_values'," WHERE menu_value='ADSL'"));
                            if(!in_array($problemType,$problemTypes))
                            {
                                $isProblemChanged='false';
                                $return = new soap_fault("101",'Wrong Input','Problem type: "'.$problemType.'" is not recognized in TTS','');
                            }
                            else
                            {
                                $currentProblemType=getCurrentItem('custom_field_18','aims_items'," WHERE item_id='".$ticketNumber."'");
                                if($currentProblemType==$problemType)
                                {
                                    $isProblemChanged='false';
                                    $return = new soap_fault("102",'Wrong Input','The provided problem type is the same as, ticket number:'.$ticketNumber,'');
                                }
                            }
                        }

                        if($supporterGroup!='' && $supporterGroup!='?')
                        {
                            $givenGroupID=getCurrentItem('group_id','aims_groups'," WHERE group_name like binary '".$supporterGroup."'");
                            if($givenGroupID=='')
                            {
                                $return = new soap_fault("103",'Wrong Input','Group name: "'.$supporterGroup.'" is not recognized in TTS','');
                                $isGroupChanged='false';
                            }
                            else
                            {
                                $currentGroupName=getCurrentItem('group_name','aims_groups G LEFT JOIN aims_items I'," ON G.group_id=I.group_security WHERE item_id='".$ticketNumber."'");
                                //echo die($currentGroupName.'   '.$supporterGroup);
                                if($currentGroupName==$supporterGroup)
                                {
                                    //if (!preg_match("/".$currentGroupName."/i", $supporterGroup))
                                    $isGroupChanged='false';
                                    $return = new soap_fault("104",'Wrong Input','The provided supporter group is the same as, ticket number:'.$ticketNumber,'');
                                }
                                elseif($givenGroupID == 20) 
                                {
                                    $IU_transfer_problem = array('Data Down','Voice Down','Data and Voice Down','Wrong Card and Port','BLQ','Physical Instability','Voice Overlapping');
                                    $problem_error_messages = 'Problem must be one of the follows:(Data Down, Voice Down, Data and Voice Down, Wrong Card and Port, BLQ, Physical Instability, Voice Overlapping';
                                    if($currentGroupName == 'Maintenance Visits')
                                    {
                                        $IU_transfer_problem[] = 'Change Frame';
                                        $problem_error_messages .= ', Change Frame';
                                    }
                                    $problem_error_messages .= ').';
                                    $transfer_problem = $problemType;
                                    if($transfer_problem === '' || $transfer_problem =='?') {
                                        $transfer_problem =  getCurrentItem('custom_field_18', 'aims_items', " WHERE item_id='" . $ticketNumber . "'");
                                    }
                                    if(! in_array($transfer_problem, $IU_transfer_problem))
                                    {
                                        $isGroupChanged='false';
                                        $return = new soap_fault("116",'Wrong Input',$problem_error_messages);
                                    }

                                }
                            }
                        }

                        if($ticketStatus!='' && $ticketStatus!='?')
                        {
                            $systemStatuses=getCurrentItem('menu_value','aims_custom_field_menu_values'," WHERE custom_field_id='3' AND menu_value like binary '".$ticketStatus."'");
                            if($systemStatuses=='')
                            {
                                $isStatusChanged='false';
                                $return = new soap_fault("105",'Wrong Input','Status: "'.$ticketStatus.'" is not recognized in TTS','');
                            }
                            else
                            {
                                if($ticketStatus=='Closed' || $ticketStatus=='Waiting for customer')
                                {
                                    if($closingReason=='' || $closingReason=='?')
                                    {
                                        $return = new soap_fault("106",'Wrong Input','Closing reason is needed for both statuses Closed, or Waiting for customer','');
                                        $isStatusChanged='false';
                                    }
                                    else
                                    {
                                        $currentStatus=getCurrentItem('custom_field_3','aims_items'," WHERE item_id='".$ticketNumber."'");
                                        if($ticketStatus==$currentStatus)
                                        {
                                            $isStatusChanged='false';
                                            $return = new soap_fault("107",'Wrong Input','The provided ticket status is the same as, ticket number:'.$ticketNumber,'');
                                        }
                                        else
                                        {
                                            $currentProblemType=getCurrentItem('custom_field_18','aims_items'," WHERE item_id='".$ticketNumber."'");
                                            ($problemType=='' || $problemType=='?') ? $problem=$currentProblemType: $problem=$problemType;
                                            $currentClosingReasone=getCurrentItem('closingReason','aims_closing_reason'," WHERE platform='ADSL' AND problem like binary '".$problem."' AND status like binary '".$ticketStatus."' AND closingReason like binary '".$closingReason."'");
                                            //echo die($currentClosingReasone);
                                            if($currentClosingReasone=='')
                                            {
                                                $return = new soap_fault("108",'Wrong Input','Closing reason: "'.$closingReason.'" is not recognized in TTS for problem type: "'.$problem.'", and status: "'.$ticketStatus.'"','');
                                                $isStatusChanged='false';
                                            }
                                        }
                                    }
                                }
                                else
                                {
                                    $currentStatus=getCurrentItem('custom_field_3','aims_items'," WHERE item_id='".$ticketNumber."'");
                                    if($ticketStatus==$currentStatus)
                                    {
                                        $isStatusChanged='false';
                                        $return = new soap_fault("109",'Wrong Input','The provided ticket status is the same as, ticket number:'.$ticketNumber,'');
                                    }
                                }
                            }
                        }
                        if($isLogChanged=='true' && $isProblemChanged=='true' && $isGroupChanged=='true' && $isStatusChanged=='true')
                        {
                            if(($supporterGroup=='' || $supporterGroup=='?') && ($ticketStatus=='' || $ticketStatus=='?') && ($problemType=='' || $problemType=='?') && ($logDescription=='' || $logDescription=='?'))
                            {
                                $return = new soap_fault("110",'Wrong Input','At least one of these values is needed supporterGroup,ticketStatus,updateProblemType, or logDescription','');
                            }
                            else
                            {
                                if($source!='FCC')
                                {
                                    updateSupporterGroup($supporterGroup,$ticketNumber);
                                    updateProblemType($problemType,$ticketNumber);
                                }
								elseif($source == 'FCC')
								{
									$service_id = '7';
									$ticketStatus = 'Returned From FCC';
									$fcc_id_res = mysql_fetch_row(mysql_query("SELECT return_id FROM `aims_services_items` WHERE item_id = '".$ticketNumber."' ORDER BY id DESC LIMIT 1"));
									$status_code_res = '0';
									mysql_query("INSERT INTO `aims_services_items` (`service_id`, `service_request_id`, `item_id`, `return_id`, `services_status_code_id`, `created`) VALUES ('".$service_id."', '".$time."', '".$ticketNumber."', '".$fcc_id_res['0']."', '".$status_code_res."', '".$time."')");
									mysql_query("INSERT INTO `internal_service_log` (`ticket_id`, `status_code`, `service_id`, `source`, `created_at`) VALUES ('".$ticketNumber."', '1', '".$service_id."', 'FCC', '".time()."')");
								}
                                /**** insert log service******* fror monitoring soure ip server*/
                              $sql= "insert into log_service (item_id,ip,service_name,description,created_at) values(".$ticketNumber.",'".$ip."','".$service_name."','".$description."',".$time.") ";
                               mysql_query($sql);
                               /**********************************/                                                            
                                updateStatus($ticketStatus,$closingReason,$ticketNumber,$source);
                                updateLog($ticketNumber,$logDescription,$source);
                                $return=1;
                            }
                        }
                        /*if($isChanged!=0)
                        {
                         $return = new soap_fault("Server",'Missed Input','Nothing has changed','');
                        }*/
                    }
                    else
                    {
                        $return = new soap_fault("111",'Wrong Input','Source '.$source.' is not recognized in TTS','');
                    }
                }
                else
                {
                    $return = new soap_fault("112",'Wrong Input','Ticket is closed, and cannot modified','');
                }
            }
            else
            {
                $return = new soap_fault("113",'Wrong Input','Ticket number is not exist in TTS DB','');
            }
        }
        else
        {
            $return = new soap_fault("114",'Missed Input','Ticket number is mandatory','');
        }
    }
    else
    {
        $return = new soap_fault("115",'Wrong Input','Wrong user name or password','');
    }
        return $return;
}

/*function isItemExist($tableName,$condition,$returnValue)
{
 $settings = parse_ini_file('configuration/server_settings.php');
 $link = mysql_connect($settings['OOZ_SET_DATABASE_HOST'],$settings['OOZ_SET_DATABASE_USER'],$settings['OOZ_SET_DATABASE_PWD']);
 mysql_select_db($settings['OOZ_SET_DATABASE_NAME']);
 $rsItem=mysql_query("SELECT * FROM ".$tableName." WHERE ".$condition,$link);
 return mysql_result($rsItem,0,$returnValue);
}

/*function getUserIDByUserName($tableName,$condition,$returnValue)
{
 $isExist=isItemExist($tableName,$condition,$returnValue);
 if(isExist!='')
 {
  $settings = parse_ini_file('configuration/server_settings.php');
  $link = mysql_connect($settings['OOZ_SET_DATABASE_HOST'],$settings['OOZ_SET_DATABASE_USER'],$settings['OOZ_SET_DATABASE_PWD']);
  mysql_select_db($settings['OOZ_SET_DATABASE_NAME']);
  $rsAgent=mysql_query("SELECT ".$return." FROM ".$tableName." WHERE ".$condition,$link);
  $return=mysql_result($rsAgent,0,$returnValue);
 }
 return $return;
}*/

function getCurrentItem($item,$table,$condition)
{
    $settings = parse_ini_file('configuration/server_settings.php');
    $link = mysql_connect($settings['OOZ_SET_DATABASE_HOST'],$settings['OOZ_SET_DATABASE_USER'],$settings['OOZ_SET_DATABASE_PWD']);
    mysql_select_db($settings['OOZ_SET_DATABASE_NAME']);
    $rsItem=mysql_query("SELECT ".$item." FROM ".$table."  ".$condition,$link);
    //echo "SELECT ".$item." FROM ".$table."  ".$condition;
    return mysql_result($rsItem,0,$item);
}

function updateProblemType($problemType,$ticketNumber)
{
    if($problemType!='' && $problemType!='?')
    {
        $settings = parse_ini_file('configuration/server_settings.php');
        $currentProblemType=getCurrentItem('custom_field_18','aims_items'," WHERE item_id='".$ticketNumber."'");
        $log_text ="Problem has changed from ".$currentProblemType." to ".$problemType;
        $loSquRow=mysql_fetch_array(mysql_query("select max(log_item_sequence) as log_item_sequence FROM aims_core_log  where item_id='".$ticketNumber."'",$link));
        $log_item_sequence=$loSquRow['log_item_sequence'];

        $columnArray['item_id'] = $ticketNumber;
        $columnArray['create_date'] = time();
        $columnArray['item_identifier'] = '1';
        $columnArray['security_id'] = $settings['TEDYUserID'];
        $columnArray['role_id'] = '0';
        $columnArray['log_item_sequence'] = $log_item_sequence['log_item_sequence'];
        $columnArray['log_text'] = $log_text;
        $sql=sqlInsert('aims_core_log', $columnArray);
        mysql_query($sql);
        unset($columnArray);

        mysql_query("UPDATE aims_items SET lastLogId='".mysql_insert_id()."' WHERE item_id='".$ticketNumber."'");

        /*$columnArray['item_id'] = $ticketNumber;
        $columnArray['log_id'] = mysql_insert_id();
        $columnArray['system_name'] = 'TEDY';
        $columnArray['time'] = time();
        $sql=sqlInsert('aims_third_parties_logs', $columnArray);
        mysql_query($sql);
        unset($columnArray);*/
        mysql_query("UPDATE aims_items SET custom_field_18='".$problemType."' WHERE item_id='".$ticketNumber."'");
    }
}

function updateSupporterGroup($supporterGroup,$ticketNumber)
{
    if($supporterGroup!='' && $supporterGroup!='?')
    {
        $settings = parse_ini_file('configuration/server_settings.php');
        $currentGroupName=getCurrentItem('group_name','aims_groups G LEFT JOIN aims_items I'," ON G.group_id=I.group_security WHERE item_id='".$ticketNumber."'");
        $currentGroupID=getCurrentItem('group_id','aims_groups G LEFT JOIN aims_items I'," ON G.group_id=I.group_security WHERE item_id='".$ticketNumber."'");
        $newGroupID=getCurrentItem('group_id','aims_groups'," WHERE group_name='".$supporterGroup."'");
        $currentStatus=getCurrentItem('custom_field_3','aims_items'," WHERE item_id='".$ticketNumber."'");
        $loSquRow=mysql_fetch_array(mysql_query("select max(log_supportgroup_sequence) as log_supportgroup_sequence FROM aims_core_log  where item_id='".$ticketNumber."'",$link));

        $columnArray['item_id'] = $ticketNumber;
        $columnArray['create_date'] = time();
        $columnArray['item_identifier'] = '1';
        $columnArray['security_id'] = $settings['TEDYUserID'];
        $columnArray['role_id'] = '0';
        $columnArray['log_item_sequence'] = $loSquRow['log_supportgroup_sequence'];
        $columnArray['support_group'] = $supporterGroup;
        $sql=sqlInsert('aims_core_log', $columnArray);
        mysql_query($sql);
        unset($columnArray);

        mysql_query("UPDATE aims_items SET lastLogId='".mysql_insert_id()."' WHERE item_id='".$ticketNumber."'");

        /*$columnArray['item_id'] = $ticketNumber;
        $columnArray['log_id'] = mysql_insert_id();
        $columnArray['system_name'] = 'TEDY';
        $columnArray['time'] = time();
        $sql=sqlInsert('aims_third_parties_logs', $columnArray);
        mysql_query($sql);
        unset($columnArray);*/

        $columnArray['item_id'] = $ticketNumber;
        $columnArray['user_id'] = $settings['TEDYUserID'];
        $columnArray['fromGroupId'] = $currentGroupID;
        $columnArray['toGroupId'] = $newGroupID;
        $columnArray['transfareDate'] = time();
        $columnArray['status'] = $currentStatus;
        $sql=sqlInsert('aims_item_group_transfare', $columnArray);
        mysql_query($sql);
        unset($columnArray);

        if($newGroupID ==20)
        {
            mysql_query("UPDATE aims_items SET aims_IUgroup_update_count=aims_IUgroup_update_count+1, aims_IUgroup_update_time='".time()."' WHERE item_id='".$ticketNumber."'");
        }

        if($newGroupID ==40)
        {
            mysql_query("UPDATE aims_items SET aims_MVgroup_update_count=aims_MVgroup_update_count+1 WHERE item_id='".$ticketNumber."'");
        }

        mysql_query("UPDATE aims_items SET group_security='".$newGroupID."' WHERE item_id='".$ticketNumber."'");
    }
}

function updateStatus($ticketStatus,$closingReason,$ticketNumber,$source)
{    
    
          
       
      
      if($ticketStatus!='' && $ticketStatus!='?')
    {
        $settings = parse_ini_file('configuration/server_settings.php');
                
        
        if(($ticketStatus=='Closed' || $ticketStatus=='Waiting for customer') && $closingReason!='' && $closingReason!='?')
        {
            $closing=' , custom_field_48="'.$closingReason.'"';
        }
        else
        {
            $closing=' , custom_field_48=""';
        }

        if ($source == 'FCC')
        {
            $userID=$settings['FCCUserID'];

            //core log table columns
            $columnArray['item_id'] = $ticketNumber;
            $columnArray['create_date'] = time();
            $columnArray['security_id'] = $userID;
            $columnArray['role_id'] = '0';

            //get ticket info
            $ticket_data_row = mysql_fetch_array(mysql_query("select * FROM aims_items  where item_id='" . $ticketNumber . "'"));

            //if ticket in (Pending FCC) status
            if($ticket_data_row['group_security'] == '20' and $ticket_data_row['custom_field_3'] == 'Pending FCC')
            {
                //This code means there is a duplication in FCC due to duplicate request from TEData(error code -10).
                $ticketStatus = 'Returned From FCC';
                //log status
                $loSquRow=mysql_fetch_array(mysql_query("select max(log_status_sequence) as log_status_sequence FROM aims_core_log  where item_id='".$ticketNumber."'",$link));
                $columnArray['log_status_sequence'] = $loSquRow['log_status_sequence'];
                $columnArray['item_identifier'] = '1';
                $columnArray['status_text'] = $ticketStatus;
                $sql=sqlInsert('aims_core_log', $columnArray);
                mysql_query($sql);

                unset($columnArray);
                //update ticket
                mysql_query("UPDATE aims_items SET custom_field_3='" . $ticketStatus . "' " . $closing . ", lastLogId='" . mysql_insert_id() . "' WHERE item_id='" . $ticketNumber . "'");
            }
            elseif($ticket_data_row['group_security'] == '20' and $ticket_data_row['custom_field_3'] == 'Pending FCC Duplicated')
            {
                //This code means there is a duplication in FCC due to a requester outside TEData(error code -2).
                $ticketStatus = 'In Progress';
                $ticketGroup = '49';

                //log group
                $loSquRow=mysql_fetch_array(mysql_query("select max(log_supportgroup_sequence) as log_supportgroup_sequence FROM aims_core_log  where item_id='".$ticketNumber."'",$link));
                $columnArray['log_supportgroup_sequence'] = $loSquRow['log_supportgroup_sequence'];
                $columnArray['item_identifier'] = '3';
                $columnArray['support_group'] = 'CC-Follow up';
                $sql=sqlInsert('aims_core_log', $columnArray);
                mysql_query($sql);

                //log status
                $loSquRow=mysql_fetch_array(mysql_query("select max(log_status_sequence) as log_status_sequence FROM aims_core_log  where item_id='".$ticketNumber."'",$link));
                $columnArray['log_status_sequence'] = $loSquRow['log_status_sequence'];
                $columnArray['item_identifier'] = '1';
                $columnArray['status_text'] = $ticketStatus;
                unset($columnArray['support_group']);
                unset($columnArray['log_supportgroup_sequence']);
                $sql=sqlInsert('aims_core_log', $columnArray);
                mysql_query($sql);

                //add log message
                $loSquRow=mysql_fetch_array(mysql_query("select max(log_item_sequence) as log_item_sequence FROM aims_core_log  where item_id='".$ticketNumber."'",$link));
                $columnArray['log_item_sequence'] = $loSquRow['log_item_sequence'];
                $columnArray['item_identifier'] = '0';
                $columnArray['log_text'] = 'Voice Problem Solved';
                unset($columnArray['status_text']);
                unset($columnArray['log_status_sequence']);
                $sql=sqlInsert('aims_core_log', $columnArray);
                mysql_query($sql);

                unset($columnArray);

                //upudate ticket
                mysql_query("UPDATE aims_items SET custom_field_3='" . $ticketStatus . "', group_security='" . $ticketGroup . "' " . $closing . ", lastLogId='" . mysql_insert_id() . "' WHERE item_id='" . $ticketNumber . "'");
            }
            else
            {
                //add log message
                $loSquRow=mysql_fetch_array(mysql_query("select max(log_item_sequence) as log_item_sequence FROM aims_core_log  where item_id='".$ticketNumber."'",$link));
                $columnArray['log_item_sequence'] = $loSquRow['log_item_sequence'];
                $columnArray['item_identifier'] = '0';
                $columnArray['log_text'] = 'Voice Problem Solved';
                $sql=sqlInsert('aims_core_log', $columnArray);
                mysql_query($sql);

                unset($columnArray);
                //update ticket
                mysql_query("UPDATE aims_items SET lastLogId='" . mysql_insert_id() . "' WHERE item_id='" . $ticketNumber . "'");
            }

            $cmd = "nohup php get_selt.php ticket_number=".$ticketNumber;
            execInBackground($cmd);
        }
        else
        {
            
            
            $loSquRow=mysql_fetch_array(mysql_query("select max(log_status_sequence) as log_status_sequence FROM aims_core_log  where item_id='".$ticketNumber."'",$link));
            $columnArray['item_id'] = $ticketNumber;
            $columnArray['create_date'] = time();
            $columnArray['item_identifier'] = '1';
            $columnArray['security_id'] = $userID;
            $columnArray['role_id'] = '0';
            $columnArray['log_status_sequence'] = $loSquRow['log_status_sequence'];
            $columnArray['status_text'] = $ticketStatus;
            $sql=sqlInsert('aims_core_log', $columnArray);
            mysql_query($sql);
            unset($columnArray);

            mysql_query("UPDATE aims_items SET custom_field_3='".$ticketStatus."' ".$closing.", lastLogId='".mysql_insert_id()."' WHERE item_id='".$ticketNumber."'");
        }
    }
}

function updateLog($ticketNumber,$logDescription,$source)
{
    if($logDescription!='' && $logDescription!='?')
    {
        $settings = parse_ini_file('configuration/server_settings.php');
        switch($source)
        {
            case 'FCC':
                $userID=$settings['FCCUserID'];
                break;

            case 'TEDY':
                $userID=$settings['TEDYUserID'];
                break;
        }
        $loSquRow=mysql_fetch_array(mysql_query("select max(log_item_sequence) as log_item_sequence FROM aims_core_log  where item_id='".$ticketNumber."'",$link));
        $columnArray['item_id'] = $ticketNumber;
        $columnArray['create_date'] = time();
        $columnArray['item_identifier'] = '1';
        $columnArray['security_id'] = $userID;
        $columnArray['role_id'] = '0';
        $columnArray['log_item_sequence'] = $loSquRow['log_item_sequence'];
        $columnArray['log_text'] = $logDescription;
        $sql=sqlInsert('aims_core_log', $columnArray);
        mysql_query($sql);
        unset($columnArray);

        mysql_query("UPDATE aims_items SET lastLogId='".mysql_insert_id()."' WHERE item_id='".$ticketNumber."'");

        /*$columnArray['item_id'] = $ticketNumber;
        $columnArray['log_id'] = mysql_insert_id();
        $columnArray['system_name'] = 'TEDY';
        $columnArray['time'] = time();
        $sql=sqlInsert('aims_third_parties_logs', $columnArray);
        mysql_query($sql);
        unset($columnArray);*/
    }
}

function getSelt($ticketNumber)
{
    $settings = parse_ini_file('configuration/server_settings.php');
    $accountNumber=getCurrentItem('custom_field_22','aims_items'," WHERE item_id='".$ticketNumber."'");
    $currentProblemType=getCurrentItem('custom_field_18','aims_items'," WHERE item_id='".$ticketNumber."'");
    if($currentProblemType=='Data Down' || $currentProblemType=='Data and Voice Down' || $currentProblemType=='Change Frame')
    {
        $RqUID=time();
        require_once('oozfw/lib/ooz_render.class.php');
        require_once('oozfw/lib/ooz_xml.class.php');
        $FCCID=get_last_FCC_ticket($ticketNumber);
        if($FCCID>0)
        {
            require_once('WSDLs/FCC/getSELTTestResultAsyncBody.php');
            $result=Render::create_WSDL_Request($getSELTTestResultAsyncRequest,$settings['SELT_SOAPAction']."/GetSELTTestResultAsync");
            if(substr($result, 0, 5) == "<?xml") // returned xml data
            {
                $index=XML::XMLtoArray($result);
                $columnArray['service_id'] = 1;
                $columnArray['service_request_id'] = $RqUID;
                $columnArray['item_id'] = $ticketNumber;
                $columnArray['return_id'] = $FCCID;
                $columnArray['status'] = 0;
                $columnArray['attempt'] = 3;
                $columnArray['created'] = time();
                $columnArray['modified'] = '';
                if(is_array($index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['NS1:FAULT'])) // error represented
                {
                    $statusCode=$index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['NS1:FAULT']['DETAIL']['ESBGENERALEXCEPTION']['STATUSCODE'];
                    $columnArray['services_status_code_id'] = $statusCode;
                    $sql=sqlInsert('aims_services_error_logs', $columnArray);
                    mysql_query($sql);
                }
                else
                {
                    $SeltStatus=$index['SOAPENV:ENVELOPE']['SOAPENV:BODY']['WEB:GETSELTTESTRESULTASYNCRESPONSE']['WEB:RETURN']['WEB:RESULT'];
                    $seltValue="SELT: ".$SeltStatus;
                    updateLog($ticketNumber,$seltValue,$source);
                }
            }
            /*else // service is not reachable
            {
             $log_text=OOZ_TXT_675;
             updateLog($ticketNumber,$log_text,$source);
            }*/
        }
        else
        {
            $return = new soap_fault("Server",'Missed Input','Ticket number '.$ticketNumber.' does not have FCC ticket','');
        }
    }
}

function sqlInsert($tableName, $columnArray)
{
    // Open statement
    $sql1 = "INSERT INTO $tableName (";
    $sql2 = " VALUES (";
    $otherColumns == false;
    foreach($columnArray as $key => $value) {
        if ($otherColumns == true) {
            // Output other columns and values
            $sql1 .= ", " . $key;
            $sql2 .= ", '$value'";
        } else {
            // Output first column and value
            $sql1 .= $key;
            $sql2 .= "'$value'";
            $otherColumns = true;
        }
    }
    // Close statement and return formatted insert query
    return $sql1 . ")" . $sql2 . ")";
}


function lastID($tableName, $columnName, $condition = '')
{
    $sql = "SELECT MAX(" . $columnName . ") FROM " . $tableName . " " . $condition;
    //echo $sql;
    $result = mysql_query($sql);
    $row = mysql_fetch_array($result);
    return $row[0];
}

function get_mime_type($file)
{

    // our list of mime types
    $mime_types = array(
        "pdf"=>"application/pdf"
    ,"docx"=>"application/msword"
    ,"doc"=>"application/msword"
    ,"xls"=>"application/vnd.ms-excel"
    ,"gif"=>"image/gif"
    ,"png"=>"image/png"
    ,"jpeg"=>"image/jpg"
    ,"jpg"=>"image/jpg"
    );

    $extension = strtolower(end(explode('.',$file)));

    return $mime_types[$extension];
}

function get_last_FCC_ticket($item_id)
{
    $settings = parse_ini_file('configuration/server_settings.php');
    $sql = "SELECT return_id FROM " . $settings['OOZ_SET_TABLE_PREFIX'] . "services_items WHERE item_id = '".$item_id."' ORDER BY id DESC LIMIT 1";
    $result = mysql_query($sql);
    if (mysql_num_rows($result) > 0) {
        $row = mysql_fetch_array($result);
        $fcc_id = $row['return_id'];
        return $fcc_id;
    } else {
        return false;
    }
}

function execInBackground($cmd)
{
    exec($cmd . " > /dev/null &");
}

// Use the request to (try to) invoke the service
$HTTP_RAW_POST_DATA = isset($GLOBALS['HTTP_RAW_POST_DATA'])? $GLOBALS['HTTP_RAW_POST_DATA'] : '';
$server->service($HTTP_RAW_POST_DATA);
//////// End of Waleed Raslan ////////
exit();
?>