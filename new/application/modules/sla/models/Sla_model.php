<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * SLA model
 *
 * @author 		OSS Dev Team
 * @package 	TTS\Core\Modules\SLA\Models 
 */
class Sla_model extends CI_Model
{

	/**
	 * Get data by ticket id
	 * @param $conditions : where conditions
	 * @return Boolean.
	 */
	public function get($conditions = NULL)
	{
		if ($conditions != NULL)
		{
			$res =  $this->db->select('*')
					->where($conditions)
					->get('itemSLA')
					->row();
				
			if (isset($res))
			{
				return $res;
			}
			else
			{
				return FALSE;
			}
		}
	}
	
	/**
	 * Update itemSLA.
	 * @param array
	 * @return no
	 */
	public function update($id = NULL, $params = NULL)
	{
		if ($params != NULL && $id != NULL)
		{
			$this->db->set($params)
				->where('id', $id)
				->update('itemSLA');
		}
	}


	/**
	 *  @param input array
	 *  @return boolean
	 */
	 
	public function insert($input = NULL)
	{
		if ($input != NULL)
		{
			return $this->db->insert('itemSLA',$input);
		}
	}
        
         /**
	 * Get tickets exceeded SLA
	 * @param $conditions : where conditions
	 * @return array.
	 */
	public function get_tickets($conditions = NULL)
	{
		if ($conditions != NULL)
		{
                    $result = $this->db
                        ->select('i.itemId, ag.group_name, ai.custom_field_18 problem, i.status, ai.sla_date, i.slaTime')
                        ->from('itemSLA i')
                        ->join('aims_items ai', 'ai.item_id = i.itemId')
                        ->join('aims_groups ag', 'ag.group_id = i.groupId')
                        ->where($conditions)
                        ->where('from_unixtime(ai.create_date) >=', 'DATE_SUB(NOW(),INTERVAL 1 YEAR)', false)
                        ->get()
                        ->result_array();
                    if (isset($result))
                    {
                        return $result;
                    }

                    return FALSE;
		}
	}

}