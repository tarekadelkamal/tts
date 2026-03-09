<?php if (!defined('BASEPATH')) exit('No direct script access allowed'); 
/**
 * Mapping model
 * 
 * @author		TE Data OSS Dev Team
 * @package		Modules\Bes\Models
 */
class Mapping_model extends CI_Model
{
	//mapping from tedata side
	public function get_sr_type_id_mapping($SRTypeID,$platform)
	{
		$result = $this->db
					->select('*')
					->from(bes_mapping_sr_type)
					->where('id', $SRTypeID)
					->where('platform',$platform)
					->where('active', '1')
					->get()
					->row_array();
				
		return $result;
	}
    
	//mapping from hwaui side
	public function get_sr_type_id($SRTypeID)
	{
                                     $result = $this->db
					->select('id')
					->from(bes_mapping_sr_type)
					->where('id', $SRTypeID)
					->where('active', '1')
					->get()
					->row_array();
				
		                   return $result;
	}
}
