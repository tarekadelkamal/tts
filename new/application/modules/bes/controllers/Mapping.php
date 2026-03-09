<?php
/* 
 * Created By TTS team
 */
defined('BASEPATH') OR exit('No direct script access allowed');

 class Mapping extends MY_Controller { 
     
     public function __construct()
    {
        parent::__construct();
        
        $this->load->model("mapping_model");
        
    }
	//mapping tedata side
    public function _get_sr_type_id_mapping($SRTypeID, $platform) {
    	
    	$result = $this->mapping_model->get_sr_type_id_mapping($SRTypeID, $platform);
		return $result;

    }
    

     //mapping huawi side
    public function _get_sr_type_id($input_fun) {
    	
    	$result = $this->mapping_model->get_sr_type_id($input_fun);
		return $result;

    }
 }
