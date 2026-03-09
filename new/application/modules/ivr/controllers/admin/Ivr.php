<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 *  controller for the Ivr module
 *
 * @author 		OSS Dev Team
 * @package 	TTS\Application\Modules\ivr\admin\Controllers
 */
class Ivr extends MY_Controller
{
	/**
	 * Array containing the validation rules.
	 *
	 * @var array
	 */
	protected $validation_rules = array(
		array(
			'field' => 'platform',
			'label' => 'lang:ivr.platform',
			'rules' => 'trim|required'
		),
		array(
			'field' => 'group_id',
			'label' => 'lang:ivr.group',
			'rules' => 'trim|required'
		),
		array(
			'field' => 'status',
			'label' => 'lang:ivr.status',
			'rules' => 'trim|required'
		),
		array(
			'field' => 'problem',
			'label' => 'lang:ivr.problem',
			'rules' => 'trim|required'
		)
	);

	/**
	 * Constructor method
	 */
	public function __construct()
	{
		parent::__construct();

		// Load the required classes
		$this->load->library('form_validation');
		$this->load->model('ivr_admin_model');
		$this->lang->load('ivr');
		
		$this->form_validation->set_rules($this->validation_rules);
	}

	/**
	 * List all Ivr configurations
	 */
	public function index()
	{
		// Using this data, get the relevant results
		$this->data['ivr_configurations'] = $this->ivr_admin_model->get_all();
		
		$this->data['main_content'] = 'ivr/admin/index';
 		$this->data['title']        = 'IVR Configurations';
 		$this->load->view('layouts/default',$this->data);
	}

	/**
	 * Create a new Ivr configuration
	 */
	public function add()
	{
		$messages = array();
		// Got validation?
		if ($this->form_validation->run())
		{
			if ($this->ivr_admin_model->insert($_POST))
			{
				$this->session->set_flashdata('message', lang('ivr:add_success'));
				redirect('ivr/admin/ivr/index');
			}
			$this->session->set_flashdata('warning', lang('ivr:add_error'));
		}
        // Get all groups
        $this->load->module('groups');
        $this->data['groups'] = $this->groups->get_all_groups();
        
        // Get all Platforms
        $this->load->module('platforms');
        $this->data['platforms'] = $this->platforms->all_platforms();
        
        // Get all Statuses
        $this->load->module('statuses');
        $this->data['statuses'] = $this->statuses->get_all_statuses();
		$this->data['ajax_problems_url'] = site_url('problems/api/problems/get_problem_by_platform');
		$this->data['main_content'] = 'ivr/admin/form';
		$this->data['js'] = array('platform/js/problem.js');
 		$this->data['title']        = 'IVR configuration';
 		$this->load->view('layouts/default', $this->data);
	}

	/**
	 * Edit an existing IVR configuration
	 *
	 * @param int $id The ID of the IVR configuration
	 *
	 * @return void
	 */
	public function edit($id = 0)
	{
		// Got ID?
		$id or redirect('ivr/admin/index');

		if ($this->form_validation->run())
		{
			if ($this->ivr_admin_model->update($id, $_POST))
			{
				$this->session->set_flashdata('message', lang('ivr:edit_success'));

				redirect('ivr/admin/ivr/index');
			}
			$this->session->set_flashdata('warning', lang('ivr:edit_error'));
		}
                 // Get all groups
                $this->load->module('groups');
                $this->data['groups'] = $this->groups->get_all_groups();
                
                // Get all Platforms
                $this->load->module('platforms');
                $this->data['platforms'] = $this->platforms->all_platforms();
                
                // Get all Statuses
                $this->load->module('statuses');
                $this->data['statuses'] = $this->statuses->get_all_statuses();
                
		// Get the IVR configuration
		$ivr_configurations = $this->ivr_admin_model->get($id);
		
		// Get all problems - platform
                $this->load->module('problems');
                $this->data['problems'] = $this->problems->_get_platform_problems($ivr_configurations['platform']);
		$this->data['ivr_configurations'] = $ivr_configurations;
		$this->data['ajax_problems_url'] = site_url('problems/api/problems/get_problem_by_platform');
		$this->data['main_content'] = 'ivr/admin/form';
		$this->data['js'] = array('platform/js/problem.js');
 		$this->data['title']        = 'Ivr configurations';
 		$this->load->view('layouts/default',$this->data);
	}

	/**
	 * Delete an existing IVR configurations
	 *
	 * @param int $id The ID of the IVR configuration
	 *
	 * @return void
	 */
	public function delete($id = 0)
	{
		$id_array = ( ! empty($id)) ? array($id) : $this->input->post('action_to');

		// Delete multiple
		if( ! empty($id_array))
		{
			$deleted = 0;
			$to_delete = 0;
			foreach ($id_array as $id)
			{
				if ($this->ivr_admin_model->delete($id))
				{
					$deleted++;
				}
				else
				{
					$this->session->set_flashdata('warning', sprintf(lang('ivr:mass_delete_error'), $id));
				}
				$to_delete++;
			}

			if ($deleted > 0)
			{
				$this->session->set_flashdata('message', sprintf(lang('ivr:mass_delete_success'), $deleted, $to_delete));
			}
		}
		else
		{
			$this->session->set_flashdata('warning', lang('ivr:no_select_error'));
		}		
		
		redirect('ivr/admin/ivr/index');
	}

}