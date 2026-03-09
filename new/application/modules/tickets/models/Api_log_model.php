<?php
defined('BASEPATH') OR exit('No direct script access allowed');
 
class Api_log_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function log_request_response($item_id=null,$request_xml, $response_xml) {
        $data = [
            'item_id' => $item_id,
            'request_xml' => $request_xml,
            'response_xml' => $response_xml,
        ];

        return $this->db->insert('create_api_logs', $data);
    }

}


