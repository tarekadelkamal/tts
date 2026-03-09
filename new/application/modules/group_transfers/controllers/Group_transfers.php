<?php defined('BASEPATH') OR exit('No direct script access allowed');
 
class Group_transfers extends MY_Controller {

   
    public function __construct()
    {
        parent::__construct();
        $this->load->model('group_transfer_model');
    }
    /** Add to log
     * @param  array 
     * @return Boolean
     */
    public function add($data)
    {
        if (!empty($data))
        {
            $this->load->module('ticket_transfers/ticket_transfers');
            $this->ticket_transfers->add_or_update($data);
            unset($data['type']);
            unset($data['creator_group']);
            return $this->group_transfer_model->add($data);
        }
        return FALSE;
    }
    /*get ticket previous group*/
    public function get_ticket_previous_group($ticket_number)
    {
        if (!empty($ticket_number))
        {
            return $this->group_transfer_model->get_ticket_previous_group($ticket_number);
        }
        return FALSE;
    }

	public function _get_escalation_date($input_fun)
    {
        if ( ! empty($input_fun))
        {
            return $this->group_transfer_model->get_escalation_date($input_fun);
        }
        return FALSE;
    }
}
