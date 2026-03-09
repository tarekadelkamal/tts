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
$config['limit_tickets_create_date'] = '13';
