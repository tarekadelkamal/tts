<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); 




/**
 * FCC model
 * 
 * @author		TE Data OSS Dev Team
 * @package		Modules\FCC\Models
 */
class Fcc_admin_model extends CI_Model
{

   public function get_count_tickets_failure($func, $from_date, $to_date){
         return $this->db->select('*')
               ->from('aims_services_error_logs')
               ->where('service_id',$func)
               ->where('services_status_code_id','2')
               ->where('created >=',$from_date)
                ->where('created <=', $to_date)
               ->get()
               ->result();
   }
   
   public function get_count_tickets_success($func, $from_date, $to_date){
        
         return $this->db->select('*')
               ->from('aims_services_items')
               ->where('service_id',$func)
               ->where('created >=',$from_date)
                ->where('created <=', $to_date)
               ->get()
               ->result();
   }
   
   
   
}
 