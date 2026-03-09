<?php  
defined('BASEPATH') OR exit('No direct script access allowed');
  

/*
|--------------------------------------------------------------------------
| Limit in reports results
|--------------------------------------------------------------------------
|
| 'limit_tickets_user'   = Set a limit if you need to list tickets assigned to specific user
| 'limit_tickets_groups' = Set a limit if you need to list tickets assigned to group
|
| Note: These settings will affect specific reports.
|
*/
/*
 * Limit on result
 */
$config['limit_tickets_user'] = '50';
$config['limit_tickets_groups'] = '50';
$config['limit_tickets_create_date'] = '15';

/*Limit for number of upload tickets in controller(Bulk_create) function(add_bulk_tickets) */
$config['limit_bulk_tickets_create'] = '500';
$config['limit_bulk_tickets_close'] = '500';
$config['limit_bulk_tickets_close_fcc'] = '200';

/*SSP Group Id*/
$config['ssp_group_id'] = '412';

/*time for attachments folders*/
$config['first_time']  = '10.00';
$config['second_time'] = '14.00';
$config['third_time']  = '18.00';
$config['fourth_time'] = '22.00';
$config['fifth_time']  = '02.00';
$config['sixth_time']  = '06.00';


$config['FCC_FTTH_user_name'] = 'fcc_ftth';
$config['FCC_FTTH_password']  = 'F##_F55h';


$config['limit_show_status_bulk_ticket'] = '1500';

$config['first_time']  = '10.00';
$config['second_time'] = '14.00';
$config['third_time']  = '18.00';
$config['fourth_time'] = '22.00';
$config['fifth_time']  = '02.00';
$config['sixth_time']  = '06.00';

