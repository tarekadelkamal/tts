<?php defined('BASEPATH') OR exit('No direct script access allowed');  
/**
 * @author      OSS Dev Team
 * @package     TTS\Modules\Integrations\Models
 */
class Matrix_model extends MY_Model
{
    
    public function __construct()
    {
        	
        parent::__construct();
		//die("test");
    }

    public function insert_general_services_request_response($data)
    {
        if (!empty($data))
        {
            return $this->db->insert('general_services_request_response', $data);
        }
    }
}