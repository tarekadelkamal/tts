<?php

defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Files controller for the Problems module
 *
 * @author		 OSS Dev Team
 * @package	 Modules\Problems\Controllers
 */
class Problems extends MY_Controller {
    /*
     * Constructor method 
     */

    public function __construct() {
        parent::__construct();
		$this->load->model('problems_model');

    }

    /**
     * check if problem exist in platefprm or not
     */
    public function if_exist($Problem, $platform) {
    	$problems= $this->problems_model->get_problems($platform);
    	if (in_array($Problem, $problems))
		{
			return $problems;
		}
		else
		{
			return false;
		}

    }
    //get all problems for platform
    public function _get_platform_problems($platform) {
    	$problems= $this->problems_model->get_platform_problems($platform);
        return $problems;
    }
     public function _all_get_platform_problems() {
    	$problems= $this->problems_model->get_all_problems();
        return $problems;
    }

    

}