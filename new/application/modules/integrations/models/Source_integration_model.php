<?php defined('BASEPATH') OR exit('No direct script access allowed');  
/**
 * @author      OSS Dev Team
 * @package     TTS\Modules\Integrations\Models
 */
 class Source_integration_model extends MY_Model
{
    
    public function __construct()
    {
        	
        parent::__construct();
		//die("test");
    }

    public function select_user_action($data)
    {
        
        $result = $this->db
        ->select($data['column'])
        ->from('integration_source_user_action')
        ->where($data['condition'])
        ->get()
        ->row();
        //return $this->db->last_query();
       return $result;
    }
}