<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); 
/**
 * FCC model
 * 
 
  
 * @author      TE Data OSS Dev Team
 * @package     Modules\FCC\Models
 */
class Fcc_model extends CI_Model
{

    /**
     * insert into aims_services_items 
     * 
     * @param array
     * @return no
     */
    public function insert_service_items($data)
    {
        if (!empty($data))
        {
            $this->db->insert('aims_services_items', $data);
            return $this->db->insert_id();
        }
    }

    /**
     * insert into aims_services_request_response 
     * 
     * @param array
     * @return no
     */
    public function insert_services_request_response($data)
    {
        if (!empty($data))
        { 
            return $this->db->insert('aims_services_request_response', $data);
        }
    }

    /**
     * insert into aims_services_error_logs 
     * 
     * @param array
     * @return no
     */
    public function insert_services_error_logs($data)
    {
        if (!empty($data))
        {
            $this->db->insert('aims_services_error_logs', $data);
            return $this->db->insert_id();
        }
    }

    /**
     * Check FCC tickets exist or not  
     * 
     * @param Integer
     * @return Boolean
     */
    public function check_ticket_exist_fcc($ticket_id)
    {
        $result = $this->db
                ->select('id')
                ->where('item_id', $ticket_id)
                ->where_in('service_id', array('3', '6'))
                ->order_by('id', 'DESC')
                ->get('aims_services_items')
                ->row();

        if ($result)
        {
            return $result->id;
        }

        return FALSE;
    }

    /**
     * Check FCC tickets closed or not  
     * 
     * @param Integer
     * @return Boolean
     */
    public function check_ticket_closed_fcc($fun_data)
    {
        $result = $this->db
                ->select('return_id')
                ->where('return_id', $fun_data['fcc_id'])
                ->where('item_id', $fun_data['item_id'])
                ->where('service_id', '4')
                ->limit(1)
                ->get('aims_services_items')
                ->row();

        if ($result)
        {
            return $result->return_id;
        }

        return FALSE;
    }

    /**
     * Get last ticket FCC  
     * 
     * @param Integer
     * @return Boolean
     */
    public function get_last_ticket_fcc($ticket_id)
    {
        $result = $this->db
                ->select('return_id')
                ->where('item_id', $ticket_id)
                ->where_in('service_id', array('3', '6'))
                ->order_by('id', 'DESC')
				->limit('1')
                ->get('aims_services_items')
                ->row();
        if ($result)
        {
            return $result->return_id;
        }
        return FALSE;
    }

    /**
     * check ticket created and still opened  
     * 
     * @param Integer
     * @return Boolean
     */
    public function get_last_service_id_fcc($ticket_id)
    {
        $result = $this->db
                ->select('service_id')
                ->where('item_id', $ticket_id)
                ->order_by('id', 'DESC')
                ->get('aims_services_items')
                ->limit('1')
                ->row();

        if ($result)
        {
            if ($result->service_id == '3')
            {
                return FALSE;
            }
        }
        return TRUE;
    }
    
        /**
     * get last service id for tickets
     * 
     * @param Integer
     * @return Integer
     */
    public function get_ticket_serivce_id($ticket_id)
    {
        $result = $this->db
                ->select('service_id')
                ->where('item_id', $ticket_id)
                ->order_by('id', 'DESC')
                ->get('aims_services_items')
                ->row();

        if ($result)
        {
            return $result->service_id;
        }

        return FALSE;
    }
    
    
     /**
     * Get last FCC ticket and last service  
     * 
     * @param Integer
     * @return array
     */
    public function get_last_service_last_fcc_id($ticket_id)
    {
        $result = $this->db
                ->select('service_id, return_id')
                ->where('item_id', $ticket_id)
                ->order_by('id', 'DESC')
                ->LIMIT(1)
                ->get('aims_services_items')
                ->row(); 
        if ($result)
        {
            return $result;
        }
        return False;
    }
 
        public function get_ticket_created_fcc(){
            $range = $this->config->item('range_time_to_start');
            $Date =  date("Y-m-d H:i:s", strtotime("-$range months"));
            $timestamp = strtotime($Date);

                if($this->config->item('query_limit') == 1 ){
                     $tkt =  $this->db->select('max(id)  id, service_id, item_id')
                           ->from('aims_services_items')
                           ->where('created >',$timestamp)
                           ->where_in('service_id', array(3, 6)) 
                           ->limit($this->config->item('limit_value'))
                           ->group_by('item_id')
                           ->get()
                           ->result();
                     return $tkt;
                }else{
                     $tkt =  $this->db->select('max(id)  id, service_id, item_id')
                           ->from('aims_services_items')
                           ->where('created >',$timestamp)
                           ->where_in('service_id', array(3, 6)) 
                           ->group_by('item_id')
                           ->get()
                           ->result();
                     return $tkt;
                }
           
           }

       public function get_ticket_closed_fcc($ticket_id){
            $range = $this->config->item('range_time_to_start');
            $Date =  date("Y-m-d H:i:s", strtotime("-$range months"));
            $timestamp = strtotime($Date);
            
            $tickets = $this->db->select(' max(id) id, service_id')
                 ->from('aims_services_items')
                    ->where('created >',$timestamp)
                 ->where('item_id', $ticket_id)
                 ->where_in('service_id', array(1,2,4,5,7,8,9,10))
                 ->get()
                 ->row();
              return $tickets;
           }
 
        public function get_ticket_by_item_id($tickets_id){
            
            $result =  $this->db->select('group_security, item_id, custom_field_22, custom_field_19, custom_field_3, custom_field_18, custom_field_31, custom_field_25, areacode')
                ->from('aims_items')
                ->where('item_id', $tickets_id)
                ->where_not_in('custom_field_3', array('Closed','Pending FCC','Returned From FCC','Pending FCC Duplicated'))
                ->get()
                ->row();
            return $result;
        } 
        
         /**
     * Get message from services_status_code by status_code AND fcc_fun
     * 
     * @param Integer
     * @return Boolean
     */
    public function get_message_by_code($status_code, $fcc_fun)
    {
        $result = $this->db
                ->select('message')
                ->where('status_code', $status_code)
                ->where('fcc_fun', $fcc_fun)
                ->get('services_status_code')
                ->row();

        if ($result)
        {
            return $result->message;
        }
        return 'There is no mapping for this code';
    } 

    public function insert_transfer_ticket_date($input){
        $this->db->insert('transfer_ticket_date', $input);
            return $this->db->insert_id();
    }
    
    /*   *  * ******fayrouz ******start*** */

    public function get_transfared_tickets_date($coulms, $conditions, $limit) {

        $result = $this->db->select($coulms)
                ->from('transfer_ticket_date')
                ->where($conditions)
                ->limit($limit)
                ->order_by('id', 'DESC')
                ->get()
                ->row();
        //return $this->db->last_query();
        if ($result)
        {
            return $result;
        }
        return FALSE;
    }
    public function update_transfared_tickets($id, $data) {


        $this->db

            ->where('id', $id)

            ->where('flag', '0')

            ->limit('1')

			->update('transfer_ticket_date', $data['column']);
           return true;

    }

    /*     *   * ***** end************** */
    /*** for sls cron job */
    public function get_transfared_sl_tickets($coulms, $conditions, $limit) {

        $result = $this->db->select($coulms)
                ->from('transfer_ticket_date')
                ->where($conditions)
                ->limit($limit)
                ->get()
                ->result_array();
        if ($result)
        {
            return $result;
        }
        return FALSE;
    }

    /*** Get id by item_id */
    public function get_transfer_ticket_date_id($item_id) {

        $result = $this->db->select('id')
                ->from('transfer_ticket_date')
                ->where('item_id', $item_id)
                ->where('flag', '0')
                ->limit(1)
                ->get()
                ->row();

        //return $this->db->last_query();
        if ($result)
        {
            return $result->id;
        }
        return FALSE;
    }
	
	
	public function new_get_transfer_ticket_date_id($item_id) {

        $result = $this->db->select('id')
                ->from('transfer_ticket_date')
                ->where('item_id', $item_id)
                ->where('newArcFlag', '0')
                ->limit(1)
                ->get()
                ->row();

        //return $this->db->last_query();
        if ($result)
        {
            return $result->id;
        }
        return FALSE;
    }
	
   public function get_not_closed_interrupted_tickets($coulms,$limit=Null)
    {
        $result=$this->db->select($coulms)
        ->from('aims_items item')
        ->join('aims_services_error_logs log','log.item_id=item.item_id')
        ->where_not_in('log.services_status_code_id',array( '-11','-12','-7'))
        ->where_in('log.service_id', array('4','5'))
        ->where('item.custom_field_3 !=',"Closed")
        ->limit($limit)
        ->group_by(array('item.item_id'))
        ->order_by('log.id','desc')
        ->get()
        ->result_array();
        if($result)
        {
          //  $result=$this->db->select('')
           // return $this->db->last_query();
            return $result;
        }
        return false;
        
        

    }


    public function get_last_error_code_last_fcc_id($ticket_id)
    {
        $result = $this->db
                ->select(array('services_status_code_id','service_id'))
                ->where('item_id', $ticket_id)
                ->order_by('id', 'DESC')
                ->LIMIT(1)
                ->get('aims_services_error_logs')
                ->row(); 
        if ($result)
        {
            return $result;
        }
        return FALSE;
    }
 public function update_services_error_logs($data) {

        $this->db->where($data['condition']);
        $this->db->update('aims_services_error_logs', $data['data']);
        return $this->db->last_query();
    }
//$input['condition'] = array('ticket_id' => $old_ticket_data['item_id'], 'active' => 1);
/*$input['column'] = array(
                        'flag' => '0',
                        'newArcFlag' => '0',
                        'updated_by' => $this->session->access_user_id,
                        'updated_at' => $update_date
                  ); */
public function update_transfer_ticket_date($input_fun) {
	//echo "<pre>";print_r($input_fun);echo "</pre>";
		if(!empty($input_fun['condition']))
		{
			$this->db->where($input_fun['condition']);
		}
        
		if(!empty($input_fun['where_in']))
		{
			$this->db->where_in('id',$input_fun['where_in']);
		}
		if(!empty($input_fun['limit']))
		{
			$this->db->limit($input_fun['limit']);
		}
        $this->db->update('transfer_ticket_date', $input_fun['column']);
        //echo $this->db->last_query();
        return true;
    }
   public function get_transfer_ticket_date($item_id) {

        $result = $this->db->select('id')
                ->from('transfer_ticket_date')
                ->where('item_id', $item_id)
                ->where('flag', '0')
                ->get()
                ->result_array();
        //echo $this->db->last_query();
        if ($result)
        {
            return $result;
        }
        return FALSE;
    } 
}
