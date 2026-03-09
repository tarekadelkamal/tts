<?php   defined('BASEPATH') OR exit('No direct script access allowed'); 


/**
*
*
*
**
 * Statuses controller for the Statuses module
 *
 * @author		 OSS Dev Team
 * @package	 Modules\Statuses\Controllers
 */
// tarek
class Statuses extends MY_Controller {
    /*
     * Constructor method
     *
     * 
     */

    public function __construct()
    {
        parent::__construct();

        // Load the required classes
        $this->load->model('Statuses_model');
        $this->load->library('form_validation');
    }

    public function get_all_statuses()
    {
        $statuses = $this->Statuses_model->get_all_statuses();
        return $statuses;
    }
    
   public function _get_id_by_name($stauts)
    {
        $status_id = $this->Statuses_model->get_id_by_name($stauts);
        return $status_id;
    }

}
