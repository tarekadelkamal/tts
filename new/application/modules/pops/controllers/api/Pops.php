<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Pops controller for the Pops module
 *
 * @author		 OSS Dev Team
 * @package	 Modules\Pops\Controllers
 */
class Pops extends MY_Controller {
    /*
     * Constructor method
     */

    public function __construct()
    {
        parent::__construct();

        // Load the required classes
        $this->load->model('pops_model');
        $this->lang->load('pops');
    }

   
    /**
	 * Using ajax - Get categories by group.
	 *
	 * @param int $group_id.
	 * @return json
	 */
    public function get_pop_by_platform()
    {
    	$platform = $this->input->post('platform');
		if($platform == 'FTTH')
		{
			$platform = '2';
		}
		else
		{
			$platform = '1';
		}
		$input = array('columns' => array('POPId as id','POPName AS name'), 'conditions' => array('pop_type' => $platform));
	    $results = $this->pops_model->get_pop_by_platform($input);
		if ($results)
		{
			$pops = array();
			foreach ($results as $result)
			{
	        	$pops[$result -> id] = $result -> name;
	        }
	        echo json_encode($pops);
        }
        exit();
    }
	
}
