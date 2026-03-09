<?php
 
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * @author      TEData OSS Dev Team
 * @package     Modules\files\Models
 */
class Files_model extends CI_Model {

    /**
     * insert into files table "for uploaded file"
     */
    public function file_table_insert($userId, $filePath, $type, $active = 0, $modified = null) {
        
        $data = array('user_id' => $userId, 'filename' => $filePath, 'active' => $active, 'created' => time(), 'modified' => $modified, 'type' => $type);
        $res = $this->db->insert('aims_files', $data);
        if ($res) {
            return true;
        } else {
            return false;
        }
    }

    public function add_item_attachment($input_fun)
    {
        $res = $this->db->insert('aims_item_attachments', $input_fun);
    }
    
    //Sara upload
    public function insert_file_table($data) 
    {
        $res = $this->db->insert('aims_files', $data);
        if ($res) {
            return true;
        } else {
            return false;
        }
    }
    
        /* get files info */

    public function get_file_info($input_fun) {
        $res = $this->db->select($input_fun['colmun'])
                ->from('aims_files')
                ->where($input_fun['condtions']);
        if (!empty($input_fun['order_by'])) {
            $res->order_by($input_fun['order_by']);
        }
        if (!empty($input_fun['limit'])) {
            $res->limit($input_fun['limit']);
        }
        
        return $res->get()->result();
    }

}