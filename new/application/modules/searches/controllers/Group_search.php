<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
/**
 * Searches controller for 
 *
 * @author		OSS Team TE Data
 * @author		OSS Dev Team
 * @package	 application\Modules\Searches\Controllers
 *
 */
class Group_search extends MY_Controller
{

	/**
	 * Constructor method
	 */
	public function __construct()
	{
		parent::__construct();
		$this->load->model('search_model');
		$this->load->library('form_validation');
		$this->load->helper(array('form', 'url'));
		$this->load->module('platforms');
		$this->load->module('problems');
		$this->load->module('statuses');
		$this->load->module('tickets');
	}

	/**
	 * Show Search criteria
	 */
	public function index()
	{
		$this->data['platforms'] = $this->platforms->all_platforms();
		$this->data['statuses'] = $this->statuses->get_all_statuses();
		if($_POST['submit'] == 'Search')
		{
			//print_r($_POST);die("in");
			if($_POST['custom_field_19'] != '' AND $_POST['custom_field_19'] != 'Please Select')
			{
				$condition['custom_field_19'] = $_POST['custom_field_19'];
			}
			if($_POST['custom_field_18'] != '' AND $_POST['custom_field_18'] != '0')
			{
				$condition['custom_field_18'] = $_POST['custom_field_18'];
			}
			if($_POST['custom_field_3'] != '' AND $_POST['custom_field_3'] != 'Please Select')
			{
				$condition['custom_field_3'] = $_POST['custom_field_3'];
			}
			if($_POST['custom_field_5'] != '' AND $_POST['custom_field_5'] != 'Please Select')
			{
				$condition['custom_field_5'] = $_POST['custom_field_5'];
			}
			if($_POST['custom_field_23'] != '' AND $_POST['custom_field_23'] != 'Please Select')
			{
				$condition['custom_field_23'] = $_POST['custom_field_23'];
			}
			$condition['custom_field_3 <>'] = "Closed";
			$columns = array ('item_id', 'item_title', 'custom_field_19', 'custom_field_18', 'create_date', 'custom_field_3', 'custom_field_31',
			'custom_field_25', 'areacode', 'custom_field_23', 'custom_field_45', 'custom_field_28', 'custom_field_22');
			$this->data['tickets'] = $this->tickets->_get_ticket_data($columns, $condition, '300');
			/*echo "<pre>";
		print_r($this->data['tickets'] );
		echo "</pre>";*/
		}
		$this->data['ajax_problems_url'] = site_url('problems/api/problems/get_problem_by_platform');
		$this->data['main_content'] = 'searches/group_search';
		$this->data['title'] = 'Group Search';
		$this->data['js'] = array( 'platform/js/problem.js', 'js/window_open.js', 'bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
			'reports/js/show_report.js');
        $this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
            'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css');
        $this->load->view('layouts/default', $this->data);
	}

}
