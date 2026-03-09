<?php defined('BASEPATH') OR exit('No direct script access allowed');
 
class Ticket_transfers extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('ticket_transfer_model');
    }
    
    /** Add to log
     * @param  array 
     * @return Boolean
     */
    public function add_or_update($data)
    {
        if (!empty($data))
        {
            $problem = $this->get_ticket_data($data['item_id']);
            $data['problem'] = $problem;    
            return $this->ticket_transfer_model->add_or_update($data);
        }
        return FALSE;
    }





    public function get_ticket_data($ticket_id=null)
    {
        if($ticket_id)
        {
            $this->load->model('tickets/ticket_model');
            $input['columns'] = "custom_field_18";
            $input['item_id'] = $ticket_id;
            $res = $this->ticket_model->get_ticket_data_by_id($input);
            return $res ? $res['custom_field_18'] : null;
        }
        return FALSE;
        
    }

    public function get_not_closed_cron_ticket_transfer_data($input)
    {
        if($input)
        {
            return $this->ticket_transfer_model->get_not_closed_cron_ticket_transfer_data($input);
        }
        return FALSE;
        
    }

    public function update_row($item_id,$data)
    {
        if($item_id && $data)
        {
            return $this->ticket_transfer_model->update_row($item_id,$data);
        }
        return FALSE;
        
    }

  
}
