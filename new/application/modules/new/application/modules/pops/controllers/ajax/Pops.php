<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
 

 
/**
 * Pops controller for the Pops module
 *
 * @author       OSS Dev Team
 * @package  Modules\Pops\Controllers
 */
class Pops extends MY_Controller {
    /*
     * Constructor method 
     */

    public function __construct()
    {
        parent::__construct();

        $this->load->model('Pops_model');
    }
    
    public function ajax_get_zone_exchanges() {
        if ($this->input->is_ajax_request()) {
            $zoneId = $this->input->get('zoneId');
            $report_id = $this->input->get('report_id');
            $platform = $this->input->get('platform');
            $report_parameters = $this->Pops_model->get_report_parameters($report_id);
            $SDM = $report_parameters['SDM'];
            $FCC = $report_parameters['FCC'];
            if ($zoneId > '0') {
                   $exchanges = $this->Pops_model->get_exchanges($zoneId, $SDM, $FCC, $platform);
                    function cmp($a, $b)
                    {
                        return strcmp($a->POPName, $b->POPName);
                    }
                    usort($exchanges, "cmp");
                    return $exchanges;
                    
                    
            }
        }
        return false;
    }

}
