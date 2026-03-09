<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Ivr admin model
 *
 * @author 		OSS Dev Team
 * @package 	TTS\Core\Modules\Ivr\Models 
 */
class Ivr_admin_model extends CI_Model
{

	public function get($id)
	{
		return $this->db->where('id', $id)
			->get('ivr_configurations')
			->row_array();
	}

	public function get_all()
	{
            return $this->db->select('ic.id, ic.platform, ic.status, ag.group_name, ic.problem')
                        ->from('ivr_configurations ic')
                        ->join('aims_groups ag','ag.group_id = ic.group_id','left')
                        ->where('ic.active', '1')
                        ->get()
                        ->result();
	}

	public function insert($input = array(), $skip_validation = false)
	{
		return $this->db->insert('ivr_configurations', array(
			'`platform`' => trim($input['platform']),
			'`group_id`' => $input['group_id'],
			'`status`' => trim($input['status']),
			'`problem`' => trim($input['problem'])
		));
	}

	public function update($id, $input = array(), $skip_validation = false)
	{
		$this->db->where(array(
			'id' => $id,
		));

		return $this->db->update('ivr_configurations', array(
			'`platform`' => trim($input['platform']),
			'`group_id`' => $input['group_id'],
			'`status`' => trim($input['status']),
			'`problem`' => trim($input['problem'])
		));
	}

	public function delete($id)
	{
		return $this->db->delete('ivr_configurations', array(
			'id' => $id,
		));
	}

}