<?php defined('BASEPATH') OR exit('No direct script access allowed');     
 
$lang['tickets:id']                       = 'Ticket ID';
$lang['tickets:title']                    = 'Title';
$lang['tickets:status']                   = 'Status';
$lang['tickets:exchange']                 = 'Exchange';
$lang['tickets:transfer_date']            = 'Transfer Date';
$lang['tickets:product']            	  = 'Product';
$lang['tickets:created_on']               = 'Created on';
$lang['tickets:manage']                   = 'Manage';
$lang['tickets:attachments']              = 'Attachments';
$lang['tickets:logs']   		          = 'Logs';
$lang['tickets:category']        		  = 'Category';
$lang['tickets:product_phone']            = 'ADSL No';
$lang['tickets:close']                    = 'Close';
$lang['tickets:redirect_to_ticket']       = 'Redirect To Ticket';
$lang['tickets:ticket_number_not_exist']  = 'Ticket Number Not Exist';
$lang['tickets:ticket_number']            = 'Ticket Number';
$lang['tickets:number']                   = 'Number';
$lang['tickets:result']                   = 'Result';
$lang['tickets:message']                  = 'Message';
$lang['tickets:assigned_group']        	  = 'Tickets Assigned To Group';
$lang['tickets:assigned_user']        	  = 'Tickets Assigned To User';
$lang['tickets:please_select_ticket_to_update'] = 'Please select ticket to update.';
$lang['tickets:please_select_group_and_status'] = 'Please select group and status to update.';
$lang['tickets:the_tickets_has_been_updated'] = 'The Tickets has been Updated.';
$lang['tickets:upload'] = 'Upload';
$lang['tickets:closing_date'] = 'Closing Date';
$lang['tickets:upload_instructions'] = '<b>* Create Bulk Tickets Instructions</b>:
                                     <br/>- The sheet fields should be as (Account Number, Short Description, Title, CPE, Problem, Platform, Creator,
                                    <br/> Ticket Manager, Supporter Group, Status, Comment) and the file type - extension - (.csv).
                                     <br/>- Data must start from the second row in .csv file and put header as above (or any other header) on the first row';
$lang['tickets:close_upload_instructions'] = '<b>* Close Bulk Tickets Instructions</b>:
                                     <br/>- The sheet fields should be as:
                                     <br />  (Tikcet Number) and the file type - extension - (.csv).
                                     <br />- Data must start from the second row in .csv file
                                     <br />  and put header as above (or any other header) on the first row
                                     <br />- Closing Reason: "Wrong Creation"';
$lang['tickets:follow_up']                = 'follow up time';
$lang['tickets:file_name']                = 'File Name';
$lang['tickets:type']                     = 'Type';
$lang['tickets:size']                     = 'Size(KB)';
$lang['tickets:create_date']              = 'Create Date';
$lang['tickets:attachment']               = 'Attachment Source';
$lang['tickets:action']                   = 'Action';
$lang['tickets:browse']                   = 'Browse'; 
$lang['tickets:show_status_bulk_upload_instructions'] = '<b>* Show Status for Bulk Tickets Instructions</b>:
                                     <br/>- The sheet fields should be as:
                                     <br />  (Tikcet Number) and the file type - extension - (.csv).
                                     <br />- Data must start from the second row in .csv file
                                     <br />  and put header as above (or any other header) on the first row
                                     <br />- Max tickets per sheet: 1500';
$lang['tickets:upload_instructions_last_comment'] = '<b>* Bulk Last Comment Instructions</b>:
                                     <br/>- The sheet fields should be as (ticket number, user_name) and the file type - extension - (.csv).
                                     <br/>- Data must start from the second row in .csv file and put ticket number and user_name (or any other header) on the first row.
                                     <br/>- First Field (ticket number) must contain ticket number.
                                     <br/>- Second Field (user_name) must contain valid user_name or empty';
$lang['tickets:number'] = 'Number';
$lang['tickets:user_name'] = 'User Name';
$lang['tickets:last_comment'] = 'Last Comment';
$lang['tickets:get_last_comment'] = 'Get Last Comment';
$lang['tickets:Change_status_not_allowed'] = "It is not allowed to change status from pending fcc.";