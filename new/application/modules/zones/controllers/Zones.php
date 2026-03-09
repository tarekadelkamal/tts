<?php defined('BASEPATH') OR exit('No direct script access allowed');
 
/**
 * Zones controller for the Zones module
 *
 * @author		 OSS Dev Team
 * @package	 Modules\Zones\Controllers
 */
class Zones extends MY_Controller {
	
	/* 
	 * Constructor method 
	*/
	public function __construct()
	{
		parent::__construct();
		
		// Load the required classes
		$this->load->model('zones_model');
		$this->load->library('form_validation');
	}

    public function _get_all_zones($SDM = null)
    {
        $zones = $this->zones_model->get_all_zones($SDM);
        return $zones;
    }
    
    public function get_area_codes_by_zone($zone_id)
    {
        $res = $this->zones_model->get_area_codes_by_zone($zone_id);
        if($res)
        {
            $res = json_decode($res[0]->area_codes,true);   
        }
        return $res;
    }
    
}
