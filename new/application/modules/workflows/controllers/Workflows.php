<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Custom fields controller for the Workflows module
 *
 * @author		 OSS Dev Team 
 * @package	 Modules\Workflows\Controllers 
 */
class Workflows extends MY_Controller {
	/*
	 * Constructor method
	*/
	public function __construct()
	{
		parent::__construct();
		 $this->load->module('platforms');
		 $this->load->module('groups');
		 $this->load->module('statuses');
		 $this->load->module('problems');
                 $this->load->model('workflows_model'); 

	}

	/*
	 * Shows the custome fields for specific group and category that appear when create ticket.
	 * @access 	public
	 * @return 	void
	 */
	 public function index()
	{
		$platform = $this->input->post('plateform_id');
		$data['platform_id'] = array('type' => '', 'name' => 'platform_id', 'id' => 'platform_id','class' => 'form-control');
		$data['from_group'] = array('type' => '', 'name' => 'from_group', 'id' => 'from_group','class' => 'form-control');
		$data['group_id'] = array('type' => '', 'name' => 'group_id', 'id' => 'group_id','class' => 'form-control');
		$all_platforms = $this->platforms->get_platform();
		$data['platforms'] = $all_platforms;
		$all_groups = $this->groups->get_all_groups();
		$data['groups'] = $all_groups;
		if ($this->input->is_ajax_request())
		{
			if ($this->input->post('from_group'))
			{
				$all_statuses = $this->statuses->get_all_statuses();
				$data['statuses'] = $all_statuses;
				$all_problems = $this->problems->_get_platform_problems($this->input->post('platform')); 
				$data['problems'] = $all_problems;
                                // call function of model for echo cheked status and problems
                $data['checked'] =  $this->workflows_model->get_by_group_platform($this->input->post('from_group'), $this->input->post('platform') )  ;
				echo $this->load->view('workflows/partials/admin/index',$data, true);
			}
			exit;
		}

		$data['ajax_url']     = site_url('workflows/index');
		$data['js'] 	      = array('workflows/admin/js/admin_workflows.js');
		$data['main_content'] = 'workflows/workflows/index';
	 	$data['title']        = 'List All workflows - Trouble ticketing Systems';
	 	$this->load->view('layouts/default',$data);
	}

    public function update_checked()
        {
           $get = $this->workflows_model->get_by_group_platform($this->input->post('from_group'),$this->input->post('platform_id'));
           if( ! empty($get) ){
                 $group_res = array();
                 $groups = $this->input->post('group_statuses');
                 foreach ($groups as $key => $val)
                 {
                    $group_res[$key] = (object) $val;
                 }

           // problems to json
                $group_prob = array();
                $group_pro = $this->input->post('group_problem');
                foreach ($group_pro as $key => $val)
                {
                    $group_prob[$key] = (object) $val;
                }
                $this->workflows_model->update_status_json($this->input->post('from_group'),json_encode($group_res) , json_encode($group_prob) ,  $this->input->post('active') , $this->input->post('platform_id') );
                $this->session->set_flashdata('success', 'success');
                header("location:".$_SERVER['HTTP_REFERER']) ;
            }else{
                $group_res = array();
                $groups = $this->input->post('group_statuses');
                foreach ($groups as $key => $val)
                {
                    $group_res[$key] = (object) $val;
                }

           // problems to json
                $group_prob = array();
                $group_pro = $this->input->post('group_problem');
                foreach ($group_pro as $key => $val)
                {
                    $group_prob[$key] = (object) $val;
                }
		        $input_fun = array(
		         			'platform' => $this->input->post('platform_id'),
							'group_id' => $this->input->post('from_group'),
				            'status'   => json_encode($group_res),
				            'problem'  => json_encode($group_prob),
							'active'   => $this->input->post('active')
				 );
                 $this->workflows_model->insert_row($input_fun);
                 $this->session->set_flashdata('success', 'Inserted');
                 header("location:".$_SERVER['HTTP_REFERER']) ;
            }
       }

	 public function same_as_group()
	{
		$data['group_id'] = array('type' => '', 'name' => 'group_id', 'id' => 'group_id','class' => 'form-control');
		$data['same_as_group'] = array('type' => '', 'name' => 'same_as_group', 'id' => 'same_as_group','class' => 'form-control');
		$all_groups = $this->groups->get_all_groups();
		$data['groups'] = $all_groups;
		if ($this->input->post('submit'))
		{
			$group_id = $this->input->post('group_id');
			$same_as_group = $this->input->post('same_as_group');
			$all_workflows = $this->workflows_model->get_all();
			foreach ($all_workflows as $all_workflow) 
			{
				
				if ($all_workflow->group_id == $same_as_group && $all_workflow->group_id != $group_id)
				{
					$input_fun = array(
								'group_id' => $this->input->post('group_id'), 
								'platform' => $all_workflow->platform,
								'status' => $all_workflow->status,
								'problem' => $all_workflow->problem,
								'active' => $all_workflow->active
					);
					$this->workflows_model->insert_row($input_fun);
				}
				$status  =  json_decode($all_workflow->status);
				$problem =  json_decode($all_workflow->problem);
					if (property_exists ($status, $same_as_group) && ! property_exists ($status, $group_id))
					{
						foreach ($status as $key => $value)
						{
							if ($key == $same_as_group)
							{
								$status->$group_id = $value;
								$status = json_encode($status);
								$data['column']    = array('status' => $status);
								$data['condition'] = array('id' => $all_workflow->id);
								$this->workflows_model->update_group_statuses_by_id($data);

							}
								
						}
					}
					if (property_exists ($problem, $same_as_group) && ! property_exists ($problem, $group_id))
					{
						foreach ($problem as $key => $value)
						{
							if ($key == $same_as_group)
							{
								$problem->$group_id = $value;
								$problem = json_encode($problem);
								$data['column']    = array('problem' => $problem);
								$data['condition'] = array('id' => $all_workflow->id);
								$this->workflows_model->update_group_statuses_by_id($data);
							}
								
						}
					}
			}
			
		}
		$data['main_content'] = 'workflows/workflows/same_as_group';
	 	$data['title']        = 'List All workflows - Trouble ticketing Systems';
	 	$this->load->view('layouts/default',$data);
	}
        
        public function list_all_workflows()
        {
            
        $all_workflows = $this->workflows_model->get_all();
        $array_from_group = array();
        $array_to_group = array();
        $array_platform = array();
        $array_status = array();
        $array_problems = array();
        foreach ($all_workflows as $key_work => $all_workflow) {
            $platform = $all_workflow->platform;
            $from_group = $this->groups->get_group_name_by_id($all_workflow->group_id);
            $statuses = json_decode($all_workflow->status);
            $problems = json_decode($all_workflow->problem);
            $all_problems = 'All';
            foreach ($statuses as $status_group_id => $all_statuses) {
                foreach ($problems as $problem_group_id => $all_problem) {
                    if ($problem_group_id == $status_group_id) {
                        $all_problems = (array) $all_problem;
                        $all_problems = implode(', ', $all_problems);
                    }
                }
                $all_statuses = (array) $all_statuses;
                $all_statuses = implode(', ', $all_statuses);
                $to_group = $this->groups->get_group_name_by_id($status_group_id);
                $array_from_group[] = $from_group;
                $array_to_group[] = $to_group;
                $array_platform[] = $platform;
                $array_status[] = $all_statuses;
                $array_problems[] = $all_problems;
                $data['results'] = array('from_group' => $from_group, 'to_group' => $to_group, 'platform' => $platform, 'status' => $all_statuses, 'problems' => $all_problems);
            }
        }

        $data['from_group'] = $array_from_group;
        $data['to_group'] = $array_to_group;
        $data['platform'] = $array_platform;
        $data['statuses'] = $array_status;
        $data['problems'] = $array_problems;
        $data['js'] = array('bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js', 'tickets/js/dataTable.export.js');
        $data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
            'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css');
        $data['main_content'] = 'workflows/workflows/list_all_workflows';
        $data['title'] = 'List All workflows';
        $this->load->view('layouts/default', $data);
    }
/*
 * $input =array('ticket_from_group_id' => $ticket_from_group_id, 'ticket_to_group_id' => $ticket_to_group_id, 'ticket_platform' => $platform,
                'problem' => $problem, 'status' => $status);
  */
	public function _check_valid_workflow($input)
	    {
	    	if($input['problem'])
			{
				$this->load->model('workflows/group_statuses_model');
				$problems_res = $this->group_statuses_model->get_problems($input['ticket_from_group_id'], $input['ticket_platform']);
				if ($problems_res != FALSE) {
		            $problems_res = json_decode($problems_res->problem);
		            if ($problems_res->$input['ticket_to_group_id']) {
		                $problems = (array) $problems_res->$input['ticket_to_group_id'];
		            }
		            else {
		                // Get all problems for this platform
		                $this->load->module('problems/problems');
		                $problems = $this->problems->_get_platform_problems($input['ticket_platform']);
		            }
				}
				else {
		            // Get all problems for this platform
		            $this->load->module('problems/problems');
		            $problems = $this->problems->_get_platform_problems($input['ticket_platform']);
				}
				
				if(in_array($input['problem'], $problems))
				{
					$validation['problem'] = "Yes";
				}
				else{
					$validation['problem'] = "No";
					$validation['msg'] = "Invalid workflow Problem ";
				}
			}
			if($input['status'])
			{
	            $this->load->module('groups/groups');
	            $statuses = $this->groups->get_group_transfer_statuses($input['ticket_from_group_id'], $input['ticket_to_group_id'], $input['ticket_platform']);
				if($input['ticket_to_group_id'] == '20' && ($input['status']=='Pending FCC' OR $input['status']=='FTTH-FCC Created' OR $input['status']=='Returned From FCC') && $input['fcc_update']=='1')
				{
					$validation['status'] = "Yes";
				}
				elseif(in_array($input['status'], $statuses))
				{
					$validation['status'] = "Yes";
				}
				else{
					$validation['status'] = "No";
					$validation['msg'] .= "Invalid workflow status ";
				}
			}	
			if(in_array('No', $validation))
			{
				return $validation['msg'];
			}
			else {
				return TRUE;
			}	
		}
    	          
}
