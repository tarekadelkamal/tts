<?php   defined('BASEPATH') OR exit('No direct script access allowed');

class Assign_user extends MY_Controller {
	
	
	private $groups_ids_array = array(431,428,31,439,422,49,430,442,444);
	
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('form');
        $this->load->library('form_validation');
        $this->load->model("assign_user_model");
		$this->load->module('groups');
		$this->load->module('users');
		$this->load->module('logs/core_log');
    }
	  
	  
	public function index()
    {
		
		$group_ids = array(431,428,31,439,422,49,430,442,444);
		$this->form_validation->set_rules('creator_group', 'creator_group', 'required');
		
        if($this->input->post('submitForm'))
		{
			if ($this->form_validation->run($this) == TRUE)
			{
				$platform = $this->input->post('platform');
				$group = $this->input->post('creator_group');
				$status = $this->input->post('status');
				$problem = $this->input->post('problem');
				$ticket_data = array();
				if($this->input->post('platform')) $ticket_data['custom_field_19'] = $platform;
				if($this->input->post('creator_group')) $ticket_data['group_security'] = $group;
				if($this->input->post('status')) $ticket_data['custom_field_3'] = $status;
				if($this->input->post('problem')) $ticket_data['custom_field_18'] = $problem;
				if($this->input->post('ticket_after_hours'))
				{
					$four_hours_ago = strtotime('-4 hour');
					$ticket_data['custom_field_7'] = $four_hours_ago;
				}
				if($this->input->post('visit'))
				{
					$ticket_data['follow_up_time'] = $this->input->post('visit');
				}
				$ticket_ids = $this->_get_ticket_ids($ticket_data,0);
				$this->data['total_tickets_no'] = count($ticket_ids);
			}
		}
		else
		{
			$this->form_validation->set_rules('count_of_tickets', 'count_of_tickets', 'required|integer');
			$this->form_validation->set_rules('users', 'users', 'required');
			if ($this->form_validation->run($this) == TRUE)
			{
				$effected_tickets = $this->assign();
				$this->data['effected_tickets'] = $effected_tickets;
				$this->data['post_data'] = $this->input->post();
			}
		}
		
		
		


        $this->data['groups'] =   $this->groups->get_groups_by_id($group_ids); 
        $this->load->module('statuses');
        $this->data['statuses'] =   $this->statuses->get_all_statuses();
        $this->load->module('problems');
        $this->data['problems'] =   $this->problems->_get_platform_problems('ADSL');
        $this->data['js'] = array(
			'bower_components/datatables/media/js/jquery.dataTables.min.js',
				'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
				'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
				'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
			'tickets/js/dataTable.export.js'
			);
		
		$this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
					'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css');
			
		$this->data['main_content'] = "assign_user/index";
        $this->load->view('layouts/default',$this->data);
    }
	
	public function assign()
	{
		$this->assign_user_model->setQuerytime(time());
		
		$this->load->module('logs/core_log');
		
		$update_date = time();
		
		$platform = $this->input->post('platform');
		$group = $this->input->post('creator_group');
		$status = $this->input->post('status');
		$problem = $this->input->post('problem');
		$count_of_tickets_per_user = $this->input->post('count_of_tickets');
		$user_ids = $this->get_users_ids($this->input->post('users'));
		$user_ids_array= array();
		foreach($user_ids as $user){
			$user_id = $user['user_id'];
			$user_ids_array[] = $user['user_id'];
			$group_id_for_user = $this->groups->get_user_group_ids($user_id);
			if(! in_array($group, $group_id_for_user)){
				$input['columns'] = "user_name";
				$input['condition'] = "user_id = $user_id";
				//$user_name = $this->users->get_user($input);
				$group_name = $this->groups->get_groups_by_id($group);
				$this->session->set_flashdata('error_message', 'User '.$user['user_name'] .' Not Member In Group '.$group_name[0]->group_name);
				return false;
 				
			} 
				
		}
		$ticket_data = array();
		if($platform) $ticket_data['custom_field_19'] = $platform;
		if($group) $ticket_data['group_security'] = $group;
		if($status) $ticket_data['custom_field_3'] = $status;
		if($problem) $ticket_data['custom_field_18'] = $problem;
		if($this->input->post('ticket_after_hours'))
		{
			$four_hours_ago = strtotime('-4 hour');
			$ticket_data['custom_field_7'] = $four_hours_ago;
		}
		if($this->input->post('visit'))
		{
			$ticket_data['follow_up_time'] = $this->input->post('visit');
		}
		$count_of_tickets_per_user_ids = $this->get_assigned_ticket_per_user($user_ids_array, $ticket_data);	
		$total_assigned_tickets = array_sum(array_column($count_of_tickets_per_user_ids, 'total_tickets'));
		$limit = (count($user_ids_array)*$count_of_tickets_per_user) - $total_assigned_tickets;
		
		if($limit <= 0)
		{
			$this->session->set_flashdata('error_message', 'Users exceed limits of assigned tickets');
			// return redirect(base_url().'index.php/assign_user/index', 'refresh');
			return false;
 			
		}
		$ticket_ids = $this->_get_ticket_ids($ticket_data,$limit);
		
		if(count($ticket_ids) <= 0)
		{
			$this->session->set_flashdata('error_message', 'There is no tickets found to assgin');
			// return redirect(base_url().'index.php/assign_user/index', 'refresh');
			return false;
		}
		
		$old_key = 0;
		$assigned_tickets = array();
		foreach($user_ids as $key=>$value)
		{
			
			$key = array_search($value['user_id'], array_column($count_of_tickets_per_user_ids, 'user_security'));
			if(array_search($value['user_id'], array_column($count_of_tickets_per_user_ids, 'user_security')) !== false) {
				$num_of_tickets_to_assign = $count_of_tickets_per_user - $count_of_tickets_per_user_ids[$key]['total_tickets'];
				$old_ticket_no = $count_of_tickets_per_user_ids[$key]['total_tickets'];
			}
			else
			{
				$num_of_tickets_to_assign = $count_of_tickets_per_user ;
				$old_ticket_no = 0;
			}
			$sliced_array = array_slice($ticket_ids,$old_key,$num_of_tickets_to_assign,$count_of_tickets_per_user);
			$update_array= array(
				"item_ids" =>$sliced_array,
				"user_security"=>$value['user_id'],
				"old_ticket_no"=>$old_ticket_no,
				"user_name" => $value['user_name'],
				"created_at" 		=> $update_date
			);
			
			array_push($assigned_tickets, $update_array);
			if($num_of_tickets_to_assign > 0)
			{
				$this->assign_user_model->assign_tickets($update_array);
				foreach($sliced_array as $key=>$item_id)
				{
					$input = array('item_id' => $item_id, 'item_identifier' => 4, 'supporter_text' => $value['user_name'], 'create_date' => $update_date);
					$this->core_log->add($input);
				}
			}	
			$old_key+=$num_of_tickets_to_assign;
			
		}
		$this->session->set_flashdata('message', 'Auto Assign Done');
		return $assigned_tickets;
		// 
		// return $this->effected_tickets($assigned_tickets);
		
		
	}
	
	public function _get_ticket_ids($ticket_data,$limit)
	{
		return $this->assign_user_model->get_tickets_ids($ticket_data,$limit);
	}
	
	public function get_assigned_ticket_per_user($user_ids,$ticket_data){
		return $this->assign_user_model->get_count_of_tickets_asigned_per_user($user_ids,$ticket_data);
	}
	
	

	
	public function get_users_ids($users){
		 
		 $str = str_replace(PHP_EOL,',',$users);
		 $users = explode(',',$str);
		 $users = array_map('trim', $users);
		 $user_ids = $this->assign_user_model->get_users_ids($users);
		/*$ids = array();
		  foreach($user_ids as  $user_id){
			    $ids[] = $user_id->user_id  ;
		  } */
		 return $user_ids;
	}
	
	
	public function get_assigned_ticket_per_user_old($user_ids,$ticket_data){
		 $tickets_per_user = array();
		foreach($user_ids as $user_id){
			$tickets_per_user[$user_id] = $this->assign_user_model->get_count_of_tickets_asigned_per_user($user_id,$ticket_data);
		}
		 return $tickets_per_user;
	}
	
	public function assign_ticket_to_user($user_id, $limit, $ticket_data){
		 return $this->assign_user_model->assign_ticket_to_user($user_id, $limit, $ticket_data);
	}
	
	
	public function effected_tickets($data)
	{
		 
		$this->data['js'] = array(
        'bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
        'tickets/js/dataTable.export.js'
        );
    
        $this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
                'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css');
			
		$this->data['data']       = $data; 
        $this->data['main_content'] = "assign_user/effected_tickets";
        $this->load->view('layouts/default',$this->data);
	}

	
	// get count tickets of user
	public function get_count_user_tickets()
	{
		$groups = array(431,428,31,439,422,49,430,442,444);
        $users =   $this->assign_user_model->get_group_supporters($groups); 
		$this->form_validation->set_rules('user', 'user', 'required');
		if ($this->form_validation->run() == TRUE && $this->input->post()) {
			$user_id = $this->input->post('user');
			$count_tickets_per_user = $this->assign_user_model->count_tickets_per_user($user_id); 
			$this->data['count_tickets_per_user'] = $count_tickets_per_user;
		}
		$this->data['users'] = $users; 
		$this->data['main_content'] = "assign_user/count_user_tickets";
        $this->load->view('layouts/default',$this->data);
	}

public function export_group_data()
	{
		//die(";");
		
		$group_ids = array(431,428,31,439,422,49,430,442,444);
        
        $this->data['groups'] =   $this->groups->get_groups_by_id($group_ids); 
        $this->data['js'] = array(
        'bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
        'tickets/js/dataTable.export.js','tickets/js/export_sls_data.js'
        );
    
        $this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
                'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css');
		$this->data['main_content'] = "assign_user/export_data";
        $this->load->view('layouts/default',$this->data);
	}
	public function export()
    {
        //die("d");
        
        if($_POST['group_id']=="")
        {
            $this->session->set_flashdata('danger', "Please Select Group");
            redirect($_SERVER['HTTP_REFERER']);     }
                                    
        $group_id=$_POST['group_id'];
        $group_name= $_POST['group_name'];

          $condition = " custom_field_3 !='Closed' and group_security = " . $group_id;

        $columns = array('i.item_id','i.custom_field_22','i.item_title','i.areacode','i.custom_field_25','i.custom_field_7','i.custom_field_35','i.custom_field_31','i.custom_field_3','i.custom_field_18','u.user_name','i.user_security'
    );
			if($_POST['group_id'] == '49'){
				$columns[] = 'cc.close_code_name';
			}
           $tickets = $this->assign_user_model->get_tickets_report($columns,$condition) ;
              
           /** log user action ***/
            $this->load->model('user_make_export/User_make_export_model');
            $this->load->model('permissions/permission_model');
            $user_actions_attributes['url']=current_url();
            $user_actions_attributes['user_name']= $this->permission_model->get_username($this->session->access_user_id); 
           $user_actions_attributes['criteria']= $tickets['query'];
           $this->User_make_export_model->add($user_actions_attributes);

        /** end***/
        $this->load->library('lib/excel');
        $objPHPExcel = new PHPExcel();
        
        $objPHPExcel->setActiveSheetIndex(0);
        
        $objPHPExcel->getActiveSheet()->SetCellValue('A1', 'Ticket No');
        $objPHPExcel->getActiveSheet()->SetCellValue('B1', 'Account Number');
        $objPHPExcel->getActiveSheet()->SetCellValue('C1', 'Ticket Title');
        $objPHPExcel->getActiveSheet()->SetCellValue('D1', 'Area Code');
        $objPHPExcel->getActiveSheet()->SetCellValue('E1', 'Product Phone');
        $objPHPExcel->getActiveSheet()->SetCellValue('F1', 'Transfare Date');
        $objPHPExcel->getActiveSheet()->SetCellValue('G1', 'Need Follow Up');
        $objPHPExcel->getActiveSheet()->SetCellValue('H1', 'DSL Exchange');
        $objPHPExcel->getActiveSheet()->SetCellValue('I1', 'Status');
        $objPHPExcel->getActiveSheet()->SetCellValue('J1', 'Problem');
        $objPHPExcel->getActiveSheet()->SetCellValue('K1', 'Ticket Manager');
			if($_POST['group_id'] == '49'){
				 $objPHPExcel->getActiveSheet()
						->setCellValue('L1', 'Close Code')
                          ;
			}
        $rowCount = 2;
        
        foreach($tickets['data'] as $key=>$row){
                if($row['custom_field_7']=="")
               {
                $transfare_date="";
               }
                else
               {
               $transfare_date=date('Y-m-d H:i:s',$row['custom_field_7']);  
               }
            $item_title = preg_replace('/[^a-zA-Z0-9_ %\[\]\.\(\)%&-]/s', '', $row['item_title']);             
            $objPHPExcel->getActiveSheet()->SetCellValue('A' . $rowCount,$row["item_id"]);
            $objPHPExcel->getActiveSheet()->SetCellValue('B' . $rowCount,$row['custom_field_22']);
            $objPHPExcel->getActiveSheet()->SetCellValue('C' . $rowCount,$item_title);
            $objPHPExcel->getActiveSheet()->SetCellValue('D' . $rowCount,$row["areacode"]);
            $objPHPExcel->getActiveSheet()->SetCellValue('E' . $rowCount,$row['custom_field_25']);
            $objPHPExcel->getActiveSheet()->SetCellValue('F' . $rowCount,$transfare_date);
            $objPHPExcel->getActiveSheet()->SetCellValue('G' . $rowCount,$row["custom_field_35"]);
            $objPHPExcel->getActiveSheet()->SetCellValue('H' . $rowCount,$row["custom_field_31"]);
            $objPHPExcel->getActiveSheet()->SetCellValue('I' . $rowCount,$row["custom_field_3"]);
            $objPHPExcel->getActiveSheet()->SetCellValue('J' . $rowCount,$row["custom_field_18"]);
	    $objPHPExcel->getActiveSheet()->SetCellValue('K' . $rowCount,$row["user_name"]);
	    //$objPHPExcel->getActiveSheet()->setCellValue('L'.$i, $row['close_code_name']);
            if($_POST['group_id'] == '49'){
				$objPHPExcel->getActiveSheet()->setCellValue('L'.$rowCount, $row['close_code_name']);
			}

            $rowCount++;
              
        }
        $fileName = $group_name."_TicketsData.csv";
        header('Content-Type: application/vnd.ms-excel');
        header('Content-Disposition: attachment;filename='.$fileName);
        $object_writer = PHPExcel_IOFactory::createWriter($objPHPExcel, 'CSV');
        ob_end_clean();
        ob_start();
        $object_writer->save('php://output');
//return true;
        exit();
}



	
	public function get_and_count_user_tickets()
	{
		//$groups = array(431);
		$groups = array(431,428,31,439,422,49,430,442,444);
        $users =   $this->assign_user_model->get_group_supporters($groups); 
		foreach($users as $user){
			$group_users[$user['user_id']] = $user['user_name'];
		}
		$this->form_validation->set_rules('from_user', 'from_user', 'required');
		/* $from_user_id = $this->input->post('from_user'); */
		/* $to_user_id = $this->input->post('to_user'); */
		if($this->input->post('assign')=='Assign')
		{
			$this->form_validation->set_rules('to_user', 'to_user', 'required');
		}
		if ($this->form_validation->run() == TRUE && $this->input->post('get')=='Get Count') {
			
			$from_user_id = $this->get_users_ids($this->input->post('from_user'));
			if(! empty($from_user_id))
			{
				$from_user_ids_array= array();
				foreach($from_user_id as $user){
					$from_all_user_ids[] = $user['user_id'];
					if(array_key_exists($user['user_id'], $group_users))
					{
						$from_user_ids_array[] = $user['user_id'];
					}
				}
				if($from_user_ids_array){
					$count_tickets_per_users = $this->assign_user_model->count_tickets_user($from_user_ids_array);
					if(empty($count_tickets_per_users))
					{
						$this->session->set_flashdata('warning', 'The entered users do not have any tickets');
					}
				}
				else{
					$this->session->set_flashdata('warning', 'Please enter users in SLS groups');
				}
			}
			else{
				$this->session->set_flashdata('warning', 'Please enter valid users');
			}
			$sum_of_all_tickets = array_sum(array_column($count_tickets_per_users,"numrows"));
			$this->data['count_tickets_per_users'] = $count_tickets_per_users;
			$this->data['sum_of_all_tickets'] = $sum_of_all_tickets;
		}
		if ($this->form_validation->run() == TRUE && $this->input->post('assign')=='Assign') {
			
			$from_user_id = $this->get_users_ids($this->input->post('from_user'));
			$from_user_ids_array= array();
			foreach($from_user_id as $user){
				if(array_key_exists($user['user_id'], $group_users))
					{
						$from_user_ids_array[] = $user['user_id'];					}
					}
			$to_user_id = $this->get_users_ids($this->input->post('to_user'));
			$to_user_ids_array= array();
			foreach($to_user_id as $user){
				if(array_key_exists($user['user_id'], $group_users))
					{
						$to_user_ids_array[] = $user['user_id'];
					}
				
			}
			if($to_user_ids_array && $from_user_ids_array)
			{
				$sum_of_all_ticket = $this->assign_user_model->count_tickets_user($from_user_ids_array);
				$sum_of_all_tickets = array_sum(array_column($sum_of_all_ticket,"numrows"));
				$number_of_ticket_to_assign = floor($sum_of_all_tickets / count($to_user_ids_array));
				$count_all_tickets_assigned_to_users = $number_of_ticket_to_assign* count($to_user_ids_array);
				$reminder_tickets_no = $sum_of_all_tickets-$count_all_tickets_assigned_to_users;
				$all_tickets = $this->assign_user_model->get_all_tickets($from_user_ids_array);
					
				if($all_tickets)
				{
					foreach ($all_tickets as $all_ticket) {
						$all_ticket_ids[] = $all_ticket['item_id'];
					}
					$user_arrays = array();
					foreach($to_user_id as $key=>$value)
					{
						
						$new_number_of_ticket_to_assign = $number_of_ticket_to_assign;
						if($reminder_tickets_no > 0)
						{
							$new_number_of_ticket_to_assign= $number_of_ticket_to_assign+1;
							$reminder_tickets_no = $reminder_tickets_no-1;
						}
						$output = array_slice($all_ticket_ids, 0,$new_number_of_ticket_to_assign);
						$all_ticket_ids=array_diff($all_ticket_ids,$output);
						$update_array= array(
							"user_id" =>$value['user_id'],
							/* "user_name"=>$group_users[$value], */
							"user_name"=>$value['user_name'],
							"no_tickets"=>$new_number_of_ticket_to_assign,
							"item_id" => $output
						);
						$update_all_array[] = $update_array;
						
						$update_tickets = $this->assign_user_model->assign_tickets_users($update_array);
						$this->data['assigned_data'] = $update_array;
					}
					$this->data['assigned_data_all'] = $update_all_array;
					$this->session->set_flashdata('message', 'All Tickets Assigned successfully');
				}
				else {
					$this->session->set_flashdata('warning', 'there are no tickets to assgin');
				}
			}
			else
			{
				$this->session->set_flashdata('warning', 'Please enter valid users in SLS groups');
			}
		}
		$this->data['js'] = array(
        'bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
        'tickets/js/dataTable.export.js'
        );
    
        $this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
                'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css');
		$this->data['users'] = $group_users; 
		$this->data['main_content'] = "assign_user/assign_count_user_tickets";
        $this->load->view('layouts/default',$this->data);
	}

	
	
	public function auto_assign_ticket_ids()
	{
	
		
		$this->session->set_flashdata('error_message','');
		$this->session->set_flashdata('message','');
		$this->form_validation->set_rules('ticket_ids', 'ticket_ids', 'required');
		$this->form_validation->set_rules('to_users', 'to_users', 'required');
		
		if ($this->form_validation->run() == TRUE && $this->input->post()) 
		{
			$count_tickets_per_users = $this->assign_tickets_by_id_to_users();
			$this->data['count_tickets_per_users'] = $count_tickets_per_users;
			$this->data['post_data'] = $this->input->post();
		}
		$this->data['js'] = array(
        'bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
        'tickets/js/dataTable.export.js'
        );
    
        $this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
                'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css');
		
		$this->data['main_content'] = "assign_user/auto_assign_ticket_ids";
        $this->load->view('layouts/default',$this->data);
	}
	
	
	public function assign_tickets_by_id_to_users()
	{
		$this->assign_user_model->setQuerytime(time());
		$group_ids = $this->groups_ids_array;	
		$ticket_ids = $this->input->post('ticket_ids');
		$to_users = $this->input->post('to_users');
		$user_ids = $this->get_users_ids($this->input->post('to_users'));
		if(!$user_ids)
		{
			$this->session->set_flashdata('error_message', 'All Users are not a member in any of second level pools');
			return false;
		}

		$ticket_ids = $this->check_tickets_ids($ticket_ids);
		if(!$ticket_ids)
		{
			return false;
		}
		foreach($user_ids as $user)
		{
			$user_id = $user['user_id'];
			$user_ids_array[] = $user['user_id'];
			$group_id_for_user = $this->groups->get_user_group_ids($user_id);
			if(count(array_intersect($group_ids, $group_id_for_user)) <= 0)
			{
				$this->session->set_flashdata('error_message', 'User '.$user['user_name'] .' is not a member in any of second level pools');
				return false;
			}
			
		}
		$number_of_ticket_to_assign = floor(count($ticket_ids) / count($user_ids));
		$count_all_tickets_assigned_to_users = $number_of_ticket_to_assign* count($user_ids);
		$reminder_tickets_no = count($ticket_ids)-$count_all_tickets_assigned_to_users;
		$update_all_array = array();
		foreach($user_ids as $key=>$value)
		{
			$new_number_of_ticket_to_assign = $number_of_ticket_to_assign;
			if($reminder_tickets_no > 0)
			{
				$new_number_of_ticket_to_assign= $number_of_ticket_to_assign+1;
				$reminder_tickets_no = $reminder_tickets_no-1;
			}
			$output = array_slice($ticket_ids, 0,$new_number_of_ticket_to_assign);
			$ticket_ids=array_diff($ticket_ids,$output);
			$update_array= array(
				"user_id" =>$value['user_id'],
				"user_name"=>$value['user_name'],
				"no_tickets"=>$new_number_of_ticket_to_assign,
				"item_id" => $output
			);
			$update_all_array[] = $update_array;
			$this->assign_user_model->assign_tickets_users($update_array);
		}
		
		$this->session->set_flashdata('message', 'Auto Assign Done');
		return $update_all_array;
		
	}
	
	
	public function check_tickets_ids($ticketIds){
		 
		$str = str_replace(PHP_EOL,',',$ticketIds);
		$ticketIds = explode(',',$str);
		$ticketIds = array_map('trim', $ticketIds);
		$ticketIdsData = $this->assign_user_model->check_tickets_ids($ticketIds,$this->groups_ids_array);
		$diff = array_diff($ticketIds, $ticketIdsData);
		if(count($diff) > 0)
		{
			$diff = implode (", ", $diff);
			$this->session->set_flashdata('error_message', 'Ticket IDs '.$diff .' is not in any of second level pools OR Closed');
			return false;
		}
		else
		{
			return $ticketIdsData;
		}	
		
	}
    
}









    

