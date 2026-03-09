<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); 

/**
 * FCC model
 * 
 * @author		TE Data OSS Dev Team
 * @package		Modules\Request_responses\Models
 */
class Request_responses_model extends CI_Model
{
	function get_service_names($app_name)
    {
            $query = $this->db->select('id, name')
                    ->from('aims_services')
                    ->where('app_name', $app_name)
                    ->get()
					->result_array();

            return $query;
    }
	function get_request_response_by_item_id_service_id($input)
    {
        if (empty($input))
        {
            return FALSE;
        }

        $res = $this->db->select($input['columns'])
            ->from('aims_services_request_response')
            ->where($input['condition'])
            ->get()
            ->result_array();
        return $res;

    }
}
