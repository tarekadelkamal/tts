<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Update_tickets_api extends MX_Controller {
    public function __construct() {
        parent::__construct();
        $this->load->helper('url');
        $this->load->model('Ticket_model'); // Assuming tickets_model handles ticket database operations
    }

    // Update ticket details (POST request)
    public function update_ticket() {
        $input = json_decode(trim(file_get_contents('php://input')), true);
		
        // Extract inputs from JSON
        $username = $input['username'] ? $input['username']: '';
        $password = $input['password'] ? $input['password']: '';
        $source = $input['source'] ? $input['source']: '';
        $ticketID = $input['ticketID'] ? $input['ticketID']: '';
        $current_group = $input['current_group'] ? $input['current_group']: '';
        $current_status = $input['current_status'] ? $input['current_status']: '';
        $status = $input['status'] ? $input['status']: '';
        $closingReason = $input['closingReason'] ? $input['closingReason']: '';
        $supporterGroup = $input['supporterGroup'] ? $input['supporterGroup']: '';
        $comment = $input['comment'] ? $input['comment']: '';
        $problemtype = $input['problemtype'] ? $input['problemtype']: '';

        // Validate inputs
        if (empty($username) || empty($password)) {
            return $this->response(['error' => 'Username and password are required'], 400);
        }

 
        // Load configuration to validate username and password
        $this->config->load('tickets/' . ENVIRONMENT . '/services/config');
        if ($username !== $this->config->item('update_ticket_rpa_ws_un') || $password !== $this->config->item('update_ticket_rpa_ws_pass')) {
            return $this->response(['error' => 'Invalid username or password'], 401);
        }
		// Add closing reason if status is 'Closed'
        if ($status === 'Closed' && empty($closingReason)) {
            return $this->response(['error' => 'Closing Reason is required while Status is closed'], 400);
        }

        if (empty($status) && empty($supporterGroup) && empty($comment) && empty($problemtype)) {
            return $this->response(['error' => 'Please enter at least one of them (status, comment, SupporterGroup,  problemType)'], 400);
        }
		$data['item_id'] = $ticketID;
		$data['columns'] = array('item_id','custom_field_3','group_security');
		$ticket_old_data = $this->Ticket_model->get_ticket_data_by_id($data);
		
		//print_r($ticket_old_data['custom_field_3']);
		if($ticket_old_data['custom_field_3']!= $current_status OR $ticket_old_data['group_security'] != $current_group)
		{
			return $this->response(['error' => 'ticket not in the same group or Status'], 400);
		}
		
		if($ticket_old_data['custom_field_3'] == 'Closed' )
		{
			return $this->response(['error' => 'Cannot update closed ticket'], 400);
		}
		// Condition for get tickets.
			$condition = array(
				'item_id' => $ticketID
			);
			if ($status == 'Closed')
                    {
                        $required_fields['custom_field_48'] = 'Closing Reason';
                        $updated_fields['custom_field_48'] = $closingReason;
                        $condition['custom_field_48'] = $closingReason;
                    }
        // Prepare the update fields
        $updated_fields = [
            'custom_field_3' => $status,
            'group_security' => $supporterGroup,
            'comment' => $comment,
            'custom_field_18' => $problemtype,
            'source' => $source,
			'custom_field_48' => $closingReason,
        ];
		if ($supporterGroup == '2')
			{
				$updated_fields['custom_field_65'] = '0'; 
			}
        foreach ($updated_fields as $con_key => $con_value)
			{
				if(empty($con_value) OR $con_value == '?')
				{
					unset($updated_fields[$con_key]);
				}
			}
			//
			$this->load->module('tickets/core/update_tickets');
			
            $result = $this->update_tickets->_update_ticket_ws($updated_fields, $condition, $required_fields);
			
		if ($result['type'] == 'failed')
			{
				// Error.
				 return $this->response(['error' => $result['detail']], $result['fault_code']);
				 
			}
			else if($result['type'] == 'success')
			{
				return $this->response(['message' => $result['detail']], 200);
				
			}
			else
			{
				// Error if invalid value.
				return $this->response(['error' => 'Exception not defined'], -1);
				//$result = new soap_fault('-1','Error','Exception not defined');
			}
       /* if ($resultt) {
            return $this->response(['message' => 'Ticket updated successfully'], 200);
        } else {
            return $this->response(['error' => 'Failed to update the ticket'], 500);
        }*/
    }

   

    // Common method to send JSON response
	private function response($data, $http_code = 200) {
		//echo $http_code;
		// Ensure HTTP code is valid; fallback to 500 if not valid
		if (!in_array($http_code, [200, 400, 401, 404, 500])) {
			$http_code = 500; // Internal Server Error 
		}
		// Disable profiler or any potential HTML output
    $this->output->enable_profiler(false);

    // Clear any potential output buffer before sending the response
    ob_clean(); 
		
		$this->output
			->set_status_header($http_code)
			->set_content_type('application/json', 'utf-8')
			->set_output(json_encode($data, JSON_PRETTY_PRINT))
			->_display();
		exit;
	}

   
}
