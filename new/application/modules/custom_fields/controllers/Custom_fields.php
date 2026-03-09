<?php      defined('BASEPATH') OR exit('No direct script access allowed');
 
/**
 * Custom fields controller for the custom fields module
 *
 * @author       OSS Dev Team
 * @package  Modules\Custom_fields\Controllers
 *
 *
 */
class Custom_fields extends MY_Controller {
    
    /* 
     * Constructor method 
    */
    public function __construct()
    {
        parent::__construct();
        
        // Load the required classes
        $this->load->model('custom_field_model');
		$this->lang->load('custom_fields/custom_fields');
		$this->load->library('form_validation');
		$this->load->model('tickets/group_model');
        // load groups and paltform
        $this->load->module('groups');
        $this->load->module('platforms');


    }

    public function get_all_custom_fields(){
        return $this->custom_field_model->get_custom_field();
    }

    public function all_validations(){
            return $this->custom_field_model->get_validation();
    }
    
    public function if_exist($custom_field_id, $value)
    {
        $menu_value_id = $this->custom_field_model->if_exist($custom_field_id, $value);
        if($menu_value_id != '')
        {
            return $menu_value_id;
        }
        else
        {
            return false;
        }
    }

    /**
     * get custom_field  values
     * @param $input
     * @return Array
     */
    public function get_custom_field_values($input)
    {
        $values = $this->custom_field_model->get_custom_field_values($input);
        return $values;
    }

    /**
     * get custom_fields for specific platform
     * @param $input
     * @return Array
     */
    public function get_custom_fields($input_fun)
    {
        $custom_fields = $this->custom_field_model->get_custom_fields($input_fun);
        return $custom_fields;
    }
	
	/*
	 * Shows the custome fields for specific group and category that appear when search tickets.
	 * @access 	public
	 * @return 	void
	 */
	public function groups_search() 
	{
		$form_type = 2;
		$this->input->post('group_id') ? $group_id = $this->input->post('group_id'): $group_id = '';
		$this->form_validation->set_rules('group_id','Group','required');

		if ($this->input->is_ajax_request())
		{
			if ($this->input->post('group_id'))
			{
				$data['validation_types'] = $this->custom_field_model->get_validation_type();
				$data['edit_fields'] =  $this->custom_field_model->get_fields($form_type, $group_id);
				$data['all_fields']  =  $this->custom_field_model->get_all();
				echo $this->load->view('custom_fields/partials/index',$data, true);
			}
			exit;
		}
		else if ($this->input->post('custom_field_id') && $this->form_validation->run())
		{
			$custom_field_id 	= $this->input->post('custom_field_id');
			$validation_type_id = $this->input->post('validation_type_id');
			$sort 				= $this->input->post('sort');
			
			if($this->custom_field_model->save($form_type, $group_id, $custom_field_id, $category_id, $validation_type_id, $sort))
			{
				$this->session->set_flashdata('message', lang('custom_fields:message_group_saved_success'));
				$this->input->post('btnAction') === 'save_exit' 
				? redirect('dashboard')
				: redirect('custom_fields/groups_search');
			}
		}
		else 
		{
			$data['group_id'] = array('type' => '', 'name' => 'group_id', 'id' => 'group_id','class' => 'form-control');
			$data['groups'] = $this->group_model->get_all();
			$data['custom_fields']= $this->custom_field_model->get_all();
			$data['ajax_url']  	  =  site_url('custom_fields/groups_search');
			$data['js'] 		  = array('custom_fields/js/groups_search.js');
			$data['main_content'] = 'custom_fields/groups_search';
	 		$data['title']        = 'List All custom fields - Trouble ticketing Systems';
	 		$this->load->view('layouts/default',$data);
		}
	}

    public function groups()
    {

        $all_groups = $this->groups->get_all_groups();
        $data['groups'] = $all_groups;

        $all_platforms = $this->platforms->all_platforms();
        $data['platforms'] = $all_platforms;

        $data['js'] 	      = array('workflows/custom_field.js');
        $data['main_content'] = 'custom_fields/custom_fields';
        $data['title']        = 'List All workflows - Trouble ticketing Systems';
        $this->load->view('layouts/default',$data  );

    }

    public function get_all_fields()
    {
         $data['validate']  = $this->custom_field_model->get_validation();
         $data['fields'] = $this->custom_field_model->get_fields();
         $data['checked'] = $this->custom_field_model->fields_checked($this->input->post("from_group"),$this->input->post("platform"));
         $this->load->view('custom_fields/fields_table', $data  );
    }


    public function add_new()
    {
        $tr = $this->input->post("custom_field_id") ;
        $arr = array();
         foreach($tr as $wa){
             $arr[] = array(
                "group_id"          => $this->input->post("group"),
                "platform_id"       => $this->input->post("platform"),
                "validation_type_id"=> $this->input->post("validation[$wa]")  ,
                "custom_field_id"   => $this->input->post("field_name[$wa]"),
                "order"             => $this->input->post("sort[$wa]"),
                "defualt_value"     => $this->input->post("defualt_value[$wa]"),
                "enabled"           => $this->input->post("enabled[$wa]"),
                "active"            => 1 ,
                "create_at"         => time() ,
                "create_by"         => $this->session->access_user_id ,
             );
         }
         $this->custom_field_model->update_insert( $arr, $this->input->post("group"), $this->input->post("platform"));
		 redirect('custom_fields/groups');
    }
 public function _get_all_menu_values($custom_field_id)
    {
         $custom_field_values = $this->custom_field_model->get_all_menu_values($custom_field_id);
		 return $custom_field_values;
    }

}

