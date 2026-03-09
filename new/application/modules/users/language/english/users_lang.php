<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
 

// Index 
$lang['users:upload'] = 'Upload';

$lang['users:add_bulk_users'] = 'Add Bulk Users';
$lang['users:succeed'] = 'Succeed';
$lang['users:failed'] = 'Failed';
$lang['users:user_name_value_not_valid'] = 'User Name Value Not Valid.';
$lang['users:active_column_value_not_valid'] = 'Active Column Value Not Valid.';
$lang['users:user_not_found'] = 'User Not Found.';
$lang['users:user_name'] = 'User Name';
$lang['users:not_active'] = 'Not Active';
$lang['users:active'] = 'Active';
$lang['users:result'] = 'Result';
$lang['users:message'] = 'Message';
$lang['users:number'] = 'Number';
$lang['users:number_of_rows'] = 'Number Of Rows';
$lang['users:something_wrong'] = 'Something Wrong !!!';
$lang['users:user_bulk_active_deactive_update'] = 'Bulk Users Active And Deactive';
$lang['users:get_user_status'] = 'Get User Status By User Name.';
$lang['users:user_status'] = 'User Status';
$lang['users:show_user_status'] = 'Show User Status';
$lang['users:upload_excel_sheet'] = 'Upload Excel Sheet';
$lang['users:please_select_file'] = '* Please Select File.';
$lang['users:upload_instructions'] = '<b>* Bulk Users Active And Deactive Instructions</b>:
                                     <br/>- The sheet fields should be as (user_name,active) and the file type - extension - (.csv).
                                     <br/>- Data must start from the second row in .csv file and put user_name and active (or any other header) on the first row.
                                     <br/>- First Field (user_name) must contain user name.
                                     <br/>- Second Field (actvie) must be contain (1) OR (0)
                                     <br/><span style="color:red;font-weight:bold;font-size:14px">Note:</span> (1) for active user, (0) for deactivate';
$lang['users:upload_file_instructions_for_add'] = '<b>* Add Bulk Users for Group</b>:
			                                     <br/>- The sheet fields should be as (user_name,Group) and the file type - extension - (.csv).
			                                     <br/>- Data must start from the second row in .csv file and put user_name and Group (or any other header) on the first row.
			                                     <br/>- First Field (user_name) must contain user name.
			                                     <br/>- Second Field (Group) the same as in TTS if need more than one group just separate with , ex(NOC,IU Maintenance).';
$lang['users:upload_file_instructions_for_add_group'] = '<b>* Add Groups To Bulk Users</b>:
			                                     <br/>- The sheet fields should be as (user_name,Group) and the file type - extension - (.csv).
			                                     <br/>- Data must start from the second row in .csv file and put user_name and Group (or any other header) on the first row.
			                                     <br/>- First Field (user_name) must contain user name.
			                                     <br/>- Second Field (Group) the same as in TTS if need more than one group just separate with , ex(NOC,IU Maintenance).';
$lang['users:upload_file_instructions_for_remove_groups'] = '<b>* Remove User From Groups</b>:
			                                     <br/>- The sheet fields should be as (user_name,Group) and the file type - extension - (.csv).
			                                     <br/>- Data must start from the second row in .csv file and put user_name and Group (or any other header) on the first row.
			                                     <br/>- First Field (user_name) must contain user name.
			                                     <br/>- Second Field (Group) the same as in TTS if need more than one group just separate with , ex(NOC,IU Maintenance).';
$lang['users:upload_file_instructions_for_show_user_status'] = '<b>* Show User Status(Active/Not Active)</b>:
			                                     <br/>- The sheet fields should be as (User Name) and the file type - extension - (.csv).
			                                     <br/>- Data must start from the second row in .csv file and put User Name (or any other header) on the first row.';
	$lang['users:Required_Information']='Required Information';
        $lang['users:New_User']='New User';
        $lang['users:User_Name']='User Name';
        $lang['users:Password']='Password';
        $lang['users:Confirm_Password']='Confirm Password';
        $lang['users:First_Name']='First Name';
        $lang['users:Last_Name']='Last Name';
        $lang['users:Email_Address']='Email Address';
        $lang['users:Role']='Role';
        $lang['users:OneOrZero_Administrator']='OneOrZero Administrator';
        $lang['users:Administrator']='Administrator';
        $lang['users:Manager']='Manager';
        $lang['users:User']='User';
        $lang['users:Viewer']='Viewer';
        $lang['users:User_Information']='User Information';
        $lang['users:Phone_Number']='Phone Number';
        $lang['users:Address']='Address';
        $lang['users:City']='City';
        $lang['users:State_Province']='State/Province';
        $lang['users:Zip_Postal']='Zip/Postal';
        $lang['users:Country']='Country';
        $lang['users:Website']='Website';
        $lang['users:Other_Information']='Other Information';
        $lang['users:Secret_Question']='Secret Question';
        $lang['users:Secret_Answer']='Secret Answer';
        $lang['users:Show']='Show';
        $lang['users:Hide']='Hide';
        $lang['users:User_Preferences']='User Preferences';
        $lang['users:AIMS_Theme']='AIMS Theme';
        $lang['users:svn']='.svn';
        $lang['users:oneorzero']='oneorzero';
        $lang['users:Language']='Language';
        $lang['users:Arabic']='Arabic';
        $lang['users:Portuguese']='Portuguese';
        $lang['users:Chinese']='Chinese';
        $lang['users:Russian']='Russian';
        $lang['users:Spanish']='Spanish';
        $lang['users:Japanese']='Japanese';
        $lang['users:Dutch']='Dutch';
        $lang['users:Greek']='Greek';
        $lang['users:English']='English';
        $lang['users:French']='French';
        $lang['users:Italian']='Italian';
        $lang['users:German']='German';
        $lang['users:Application_Home']='Application Home';
        $lang['users:OneOrZero_Help_Desk']='OneOrZero Help Desk';
        $lang['users:OneOrZero_Report_Manager']='OneOrZero Report Manager';
        $lang['users:Show_Header']='Show Header';
        $lang['users:No']='No';
$lang['users:Yes'] ='Yes';
$lang['users:Show']='Show';
$lang['users:Hide']='Hide';
$lang['users:Team_Leader']='Team Leader';
$lang['users:Default_Show_Hide']='Default Show/Hide';
$lang['users:Show_Navigation_Graphics']='Show Navigation Graphics';
     $lang['users:upload_file_instructions_for_modification'] = '<b>* Modification Bulk Users Name </b>:
			                                     <br/>- The sheet fields should be as (old_user_anme, user_name) and the file type - extension - (.csv).
			                                     <br/>- Data must start from the second row in .csv file and put user_name and Group (or any other header) on the first row.
			                                     <br/>- First Field (old_user_anme) must contain old user name.
			                                     <br/>- Second Field (new_user_name) contain new user ';

$lang['users:old_user_name'] = 'Old User Name';
$lang['users:new_user_name'] = 'New User Name';
   