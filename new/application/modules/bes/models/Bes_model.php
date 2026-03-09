<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); 
/**
 * Bes model
 * 
 * @author		TE Data OSS Dev Team
 * @package		Modules\Bes\Models
 */
class Bes_model extends CI_Model
{

    /**
     * insert into aims_services_items 
     * 
     * @param array
     * @return no
     */
    public function service_success_logs($data)
    {
        if (!empty($data))
        {
            $this->db->insert('bes_service_success_logs', $data);
            return $this->db->insert_id();
        }
    }

    
    /**
     * insert into bes_service_error_logs 
     * 
     * @param array
     * @return no
     */
    public function insert_service_error_logs($data)
    {
        if (!empty($data))
        {
            $this->db->insert('bes_service_error_logs', $data);
            return $this->db->insert_id();
        }
    }

    public function update_service_error_logs($input_fun)
    {
        $this->db->where($input_fun['condition']);
        $this->db->update('bes_service_error_logs', $input_fun['column']);
    }

	public function if_exist($input_fun)
	{
		$result = $this->db
					->select('id')
					->from($input_fun['table_name'])
					->where($input_fun['condition'])
					->get()
					->row_array();
				
		return $result;
	}
    public function insert_bes_service_request_response($data)
    {
        if (!empty($data))
        {
            $this->db->insert('bes_service_request_response', $data);
        }
    }

}
