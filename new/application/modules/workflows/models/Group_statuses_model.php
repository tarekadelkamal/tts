<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * @author      TEData OSS Dev Team
 * @package     Modules\Web Services\Models 
 */
class Group_statuses_model extends CI_Model
{
   
    
    /**
    * Get problems for group and platform.
    *
    * @param int $my_group.
    * @param str $platform.
    * @return array
    */ 

    

    
    public function get_problems($my_group, $platform)
    {
        if ( ! $my_group || ! $platform)
        { 
                return FALSE;
                
        }
        $result = $this->db
                    ->select('gs.problem')
                    ->from('group_statuses gs')
                    ->where('platform', $platform)
                    ->where('group_id', $my_group)
                    ->where('gs.active', '1')
                    ->get();
        if ($result->num_rows() > 0)
        {
            return $result->row();
        }
        return FALSE;
    }


    public function get_restricted_groups($my_group, $platform)
    {
        if ( ! $my_group || ! $platform)
        { 
                return FALSE;
        }
        $result = $this->db
                    ->select('gs.restricted_groups')
                    ->from('group_statuses gs')
                    ->where('platform', $platform)
                    ->where('group_id', $my_group)
                    ->where('gs.active', '1')
                    ->get();
        if ($result->num_rows() > 0)
        {
            return $result->row();
        }
        return FALSE;
    }

    public function is_restricted_groups($my_group, $platform)
    {
        if ( ! $my_group || ! $platform)
        { 
                return FALSE;
        }
        $result = $this->db
                    ->select('gs.restricted_groups')
                    ->from('group_statuses gs')
                    ->where('platform', $platform)
                    ->where('group_id', $my_group)
                    ->where('gs.active', '1')
                ->where('gs.restricted_groups !=',  '')
                    ->get();
        if ($result->num_rows() > 0)
        {
            return TRUE;
        }
        return FALSE;
    }

}