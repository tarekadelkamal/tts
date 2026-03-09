<?php defined('BASEPATH') OR exit('No direct script access allowed');

$lang['permissions:group']                       = 'Group';
$lang['permissions:roles']                       = 'Roles';
$lang['permissions:module']                      = 'Module';
$lang['permissions:edit']                        = 'Edit Permissions';
$lang['permissions:my_group']                    = 'My Group';

$lang['permissions:introduction']                = 'You can create custom permissions for different users by assigning them to groups in the Users > Manage Users area. Then you can Edit Permissions for each group and control what modules and "roles" a group can have.';

$lang['permissions:message_group_saved_success'] = 'The permissions for this group have been saved.';
$lang['permissions:message_group_saved_error']   = 'Sorry, the permissions for this group could not be saved.';
$lang['permissions:message_no_group_id_provided'] = 'The group id provided was not valid.';
$lang['permissions:admin_has_all_permissions'] = 'The Admin group has access to everything';
$lang['permissions:checkbox_tooltip_action_to_all'] = 'Check to give access permission to all modules for this group.';
$lang['permissions:checkbox_tooltip_give_access_to_module'] = 'Check to give access permission to the &quot;%s&quot; module for this group.';

$lang['permissions:upload'] = 'Upload';
$lang['permissions:upload_instructions_add_permission'] = '<b>* Bulk Add Permission Instructions</b>:
                                     <br/>- The sheet fields should be as (A1 UserName, B1 Link Name) and the file type - extension - (.csv).
                                     <br/>- Data must start from the Second row in .csv file and put Username and Links Name Separated By Comma  ';

$lang['permissions:add_remove_permissions'] = '<b>* Add OR Remove Permission Instructions</b>:
                                     <br/>- Group and Username are optional but if group selected the username should be in this group .
                                                       <br/>- You can select group only to change the permission of this group .
                                     <br/>- You can search by username only for specific user to change the permission of this user.';                                                           

$lang['permissions:upload_file_instructions_for_change_priority'] = '<b>* Add Or Remove Permission for change priority </b>:
                                     <br/>- The sheet fields should be as (Username, Active) and the file type - extension - (.csv).
                                     <br/>- Data must start from the second row in .csv file and put Username and Active (or any other header) on the first row.
                                     <br/>- First Field (user_name) must contain user name.
                                     <br/>- Second Field (actvie) must be contain (1) OR (0)
                                     <br/><span style="color:red;font-weight:bold;font-size:14px">Note:</span> (1) for active user, (0) for deactivate';
$lang['permissions:succeed'] = 'Succeed';
$lang['permissions:failed'] = 'Failed';   
$lang['permissions:message'] = 'Message';
$lang['permissions:number'] = 'Number';   
$lang['permissions:user_name'] = 'User Name';   
$lang['permissions:result'] = 'Result';
$lang['permissions:status'] = 'Status';   
$lang['permissions:list_users'] = 'List Users'; 
$lang['permissions:user_id'] = 'User ID'; 
                               