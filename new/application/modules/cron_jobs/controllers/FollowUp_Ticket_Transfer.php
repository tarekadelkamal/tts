<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

/**
 *
 */
class FollowUp_Ticket_Transfer extends Cronjob_Controller {

    function __construct() {

        parent::__construct();
		$this->load->model('Followup_ticket_transfer_model');
		$this->load->module('tickets/tickets');
        $this->load->model('cron_jobs/Cron_job_logs');
		$this->load->module('tickets/core/update_tickets');
    }

    /*
     * 
     * transfer Returned From FCC to follow up with status inprogress if line UP
     * */
    public function index() 
	{
		$tickets = $this->Followup_ticket_transfer_model->get_all();
		if(count($tickets) > 0)
		{
			foreach($tickets as $row)
			{
				$input['columns'] = "custom_field_3,group_security,custom_field_28,custom_field_54";
				$input['item_id'] = $row['item_id'];
				$data = $this->ticket_model->get_ticket_data_by_id($input);
				if($data['custom_field_3']  == "Waiting for response" && $data['group_security']==49)
				{
					$input_arr['custom_field_3'] = 'In Progress';
					$input_arr['group_security'] = 422;
					$input_arr['custom_field_18'] = "SA-Data only";
					$input_arr['item_id']=$row['item_id'];
					$this->update_tickets->_update_ticket($input_arr);
					$this->Followup_ticket_transfer_model->update($row['id'],1);
					echo $row['item_id']." success <br />";
				}
				else
				{
					$this->Followup_ticket_transfer_model->update($row['id'],2);
					echo $row['item_id']." failed <br />";
				}
				
				
				
			}
		}
		else
		{
			echo "no tickets to transfer";
		}
		
		exit();
		
	}
}

