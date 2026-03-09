<?php

defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Exchanges controller for the Exchanges module
 *
 * @author		 OSS Dev Team
 * @package	 Modules\Exchanges\Controllers
 */
class Exchanges extends MY_Controller {
    /*
     * Constructor method 
     */

    public function __construct() {
        parent::__construct();

        // Load the required classes
        $this->load->model('exchanges_model');
    }

    public function _get_zone_exchanges($zoneId, $SDM, $FCC, $platform) {
        if ($zoneId > '0') {
            $exchanges = $this->exchanges_model->get_exchanges($zoneId, $SDM, $FCC, $platform);
            return $exchanges;
        }
        return false;
    }

}
