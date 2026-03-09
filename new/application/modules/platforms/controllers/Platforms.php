<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
/**
 * Platforms controller for the Platforms module
 *
 * @author       OSS Dev Team
 * @package  Modules\Platforms\Controllers
 */
class Platforms extends MY_Controller {
    /*
     * Constructor method 
     */

    public function __construct()
    {
        parent::__construct();

        // Load the required classes
        $this->load->model('platforms_model');
        $this->load->library('form_validation');
    }

    public function get_platform($platforms = null)
    {
        $platforms = $this->platforms_model->get_platform($platforms);
        return $platforms;
    }

    public function all_platforms()
    {
        $platforms = $this->platforms_model->all_platforms();
        return $platforms;
    }

    public function _get_platform_by_name($input_fun)
    {
        $res = $this->platforms_model->get_platform_by_name($input_fun);
        return $res;
    }
	
	public function _get_all()
    {
        $result = $this->platforms_model->get_all();
		$platform = array();
		$i =1;
		foreach ($result as $key => $value) {
			$platform[$i]->id = $value->platform;
			$platform[$i]->name = $value->platform;
			$i++;
		}
        return $platform;
    }

}
