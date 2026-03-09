<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 *  controller for the redirects module
 *
 * @author 		OSS Dev Team
 * @package 	TTS\Application\Modules\Redirects\Controllers
 */
class Redirects extends MY_Controller
{
	/**
	 * Array containing the validation rules.
	 *
	 * @var array
	 */
	protected $validation_rules = array(
		array(
			'field' => 'type',
			'label' => 'lang:redirects.type',
			'rules' => 'trim|required|integer'
		),
		array(
			'field' => 'from',
			'label' => 'lang:redirects.from',
			'rules' => 'trim|required|max_length[250]'
		),
		array(
			'field' => 'to',
			'label' => 'lang:redirects.to',
			'rules' => 'trim|required|max_length[250]'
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
		$this->load->model('redirect_model');
		$this->lang->load('redirects');
		
		$this->form_validation->set_rules($this->validation_rules);
	}

	/**
	 * List all redirects
	 */
	public function index()
	{
		// Using this data, get the relevant results
		$this->data['redirects'] = $this->redirect_model->get_all();
		
		$this->data['main_content'] = 'redirects/index';
 		$this->data['title']        = 'Redirects';
 		$this->load->view('layouts/default',$this->data);
	}

	/**
	 * Create a new redirect
	 */
	public function add()
	{
		$messages = array();
		// Got validation?
		if ($this->form_validation->run())
		{
			if ($this->redirect_model->insert($_POST))
			{
				$this->session->set_flashdata('message', lang('redirects:add_success'));

				redirect('redirects/index');
			}
			$this->session->set_flashdata('warning', lang('redirects:add_error'));
		}

		// Loop through each validation rule
		$redirect = array();
		foreach($this->validation_rules as $rule)
		{
			$redirect[$rule['field']] = set_value($rule['field']);
		}
		$this->data['redirect'] = $redirect;
		$this->data['main_content'] = 'redirects/form';
 		$this->data['title']        = 'Add Redirect';
 		$this->load->view('layouts/default', $this->data);
	}

	/**
	 * Edit an existing redirect
	 *
	 * @param int $id The ID of the redirect
	 *
	 * @return void
	 */
	public function edit($id = 0)
	{
		// Got ID?
		$id or redirect('redirects/index');

		if ($this->form_validation->run())
		{
			if ($this->redirect_model->update($id, $_POST))
			{
				$this->session->set_flashdata('message', lang('redirects:edit_success'));

				redirect('redirects/index');
			}
			$this->session->set_flashdata('warning', lang('redirects:edit_error'));
		}

		// Get the redirect
		$this->data['redirect'] = $this->redirect_model->get($id);
		
		$this->data['main_content'] = 'redirects/form';
 		$this->data['title']        = 'Edit Redirect';
 		$this->load->view('layouts/default',$this->data);
	}

	/**
	 * Delete an existing redirect
	 *
	 * @param int $id The ID of the redirect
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
				if ($this->redirect_model->delete($id))
				{
					$deleted++;
				}
				else
				{
					$this->session->set_flashdata('warning', sprintf(lang('redirects:mass_delete_error'), $id));
				}
				$to_delete++;
			}

			if ($deleted > 0)
			{
				$this->session->set_flashdata('message', sprintf(lang('redirects:mass_delete_success'), $deleted, $to_delete));
			}
		}
		else
		{
			$this->session->set_flashdata('warning', lang('redirects:no_select_error'));
		}		
		
		redirect('redirects/index');
	}

}