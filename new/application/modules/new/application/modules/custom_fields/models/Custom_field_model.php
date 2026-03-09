<?php
defined('BASEPATH') OR exit('No direct script access allowed');



/**
 * @author		TEData OSS Dev Team
 * @package		Modules\custom_fields\Models
 */
class Custom_field_model extends CI_Model {

    public function if_exist($custom_field_id, $value) {
        $result = $this->db
                ->select('menu_value_id')
                ->from('aims_custom_field_menu_values')
                ->where('custom_field_id', $custom_field_id)
                ->where('LTRIM(RTRIM(menu_value))', $value)
                ->get()
                ->row_array();

        return $result['menu_value_id'];
    }

    public function get_custom_field_values($input) {
        $result = $this->db
                ->select($input['columns'])
                ->from('aims_custom_field_menu_values')
                ->where($input['condition'])
                ->get()
                ->result_array();

        return $result;
    }

    public function get_custom_fields($input_fun) {
        if (empty($input_fun['cfp.platform_id'])) {
            $input_fun['cfp.platform_id'] = 1;
        }

        $result = $this->db
                ->select('*')
                ->from('aims_custom_fields acf')
                ->join('custom_fields_platforms cfp', 'cfp.custom_field_id = acf.custom_field_id', 'left')
                ->where($input_fun)
                ->where('cfp.active', '1')
                ->order_by('cfp.order', 'ASC')
                ->get()
                ->result_array();

        return $result;
    }

    /**
     * Get all active custom fields.
     * @param no
     * @return array
     */
    public function get_all() {
        $result = $this->db
                ->select('id, name, label, type')
                ->from('custom_fields')
                ->where('active', '1')
                ->get()
                ->result();

        $fields = array();

        foreach ($result as $key => $row) {
            // Either pass roles or just true
            $fields[$row->id]['id'] = $row->id;
            $fields[$row->id]['name'] = $row->name;
            $fields[$row->id]['label'] = $row->label;
            $fields[$row->id]['type'] = $row->type;
        }

        return $fields;
    }

    /**
     * Get a custom fields based on form type, group and category on admin panel.
     * 
     * @param int $form_type The type of the form Either Create or Search tickets
     * @param int $group_id The ID of the group
     * @param int $category_id The ID of the category
     * @return array
     */
    public function get_fields($form_type, $group_id, $category_id = '') {

        if (!$group_id) {
            return false;
        }
        $category_id != '' ? $this->db->where('ticket_category_id', $category_id) : $this->db->where('ticket_category_id', NULL);

        $result = $this->db
                ->select('custom_field_id, sort, validation_type_id')
                ->from('custom_fields_groups')
                ->where('groups_id', $group_id)
                ->where('form_type', $form_type)
                ->get()
                ->result();

        $fields = array();
        foreach ($result as $key => $value) {
            $fields[$value->custom_field_id]['custom_field_id'] = $value->custom_field_id;
            $fields[$value->custom_field_id]['sort'] = $value->sort;
            $fields[$value->custom_field_id]['validation_type_id'] = $value->validation_type_id;
        }

        return $fields;
    }

    /**
     * Save the custom fields passed
     *  
     * @param int $form_type The type of the form Either Create or Search tickets
     * @param int $group_id The ID of the group
     * @param array $custom_field_id The list of IDs of the custom fields
     * @param int $category_id The ID of the category
     * @param array $validation_type_id The list of IDs of the validation types ('required and etc..')
     * @param array $sort The list of arranged data
     * @return bool
     * 
     */
    public function save($form_type, $group_id, $custom_field_id, $category_id = '', $validation_type_id = '', $sort = '') {
        if (!$form_type OR ! $group_id) {
            return FALSE;
        }
        // Clear out the old ustom fields
        $category_id != '' ? $this->db->where('ticket_category_id', $category_id) : $this->db->where('ticket_category_id', NULL);

        $this->db->where('form_type', $form_type);
        $this->db->where('groups_id', $group_id)->delete('custom_fields_groups');
        if (!$custom_field_id) {
            return FALSE;
        }
        $created_at = time();
        // Save custom fields related with group or category or sub category
        foreach ($custom_field_id as $field_id => $field_val) {
            $data = array(
                'form_type' => $form_type,
                'groups_id' => $group_id,
                'custom_field_id' => $field_id,
                'created_at' => $created_at,
                'created_by' => $this->session->user_id,
            );
            $category_id != '' ? $data['ticket_category_id'] = $category_id : '';
            !empty($validation_type_id[$field_id]) ? $data['validation_type_id'] = $validation_type_id[$field_id] : '';
            !empty($sort[$field_id]) ? $data['sort'] = $sort[$field_id] : '';

            // Save this custom fields in the list of "allowed custom fields for group"
            if (!$result = $this->db->insert('custom_fields_groups', $data)) {
                // Fail, give up trying
                return false;
            }
        }

        return true;
    }

    /**
     * Gal all validation types
     * @param no
     * @return array
     */
    public function get_validation_type() {
        $result = $this->db
                ->select('id, name')
                ->from('validation_type')
                ->get()
                ->result();

        return $result;
    }

    public function fields_checked($group_id, $platform_id) {
        return $this->db->select()->
                        from("custom_fields_platforms")
                        ->where("group_id", $group_id)
                        ->where("platform_id", $platform_id)
                        ->where('active', 1)
                        ->get()
                        ->result();
    }

    public function get_validation() {
        return $this->db->select("*")->from("validation_type")->get()->result();
    }

    public function update_insert($dat, $group_id, $platform_id) {
        $this->db->trans_start();
        // update the active column with 0 VALUE
        $this->db->where("group_id", $group_id)->where("platform_id", $platform_id)->where("active", 1);
        $data['active'] = 0;
        $this->db->update("custom_fields_platforms", $data);
        // insert all record with active column = 1

        $this->db->insert_batch("custom_fields_platforms", $dat);
        if ($this->db->trans_status() === FALSE) {
            # Something went wrong.
            $this->db->trans_rollback();
            return FALSE;
        } else {
            # Everything is Perfect.
            # Committing data to the database.
            $this->db->trans_commit();
            return TRUE;
        }

        $this->db->trans_complete();
    }

    /**
     * Get access fields when Create or Search tickets based on form type, group and category.
     * 
     * @param int $form_type The type of the form Either Create or Search tickets
     * @param int $group_id The ID of the group
     * @param int $category_id The ID of the category
     * @return array
     */
    public function get_access_fields($form_type, $report_parameter_id) {
        if (!$report_parameter_id || !$form_type) {
            return false;
        }

        $result = $this->db
                    ->select('cf.label, cf.name, cf.type, cf.related_table, cf.related_table, cfg.sort, cfg.validation_type_id, vt.name AS validation_type_name, cf.parent_id, cfg.field_type, cfg.selected_value')
                    ->from('custom_fields_groups AS cfg')
                    ->join('custom_fields AS cf', 'cf.id = cfg.custom_field_id')
                    ->join('validation_type AS vt', 'vt.id = cfg.validation_type_id', 'LEFT')
                    ->where('cfg.report_parameter_id', $report_parameter_id)
                    ->where('cfg.form_type', $form_type)
                    ->where('cfg.active', '1')
                    ->get()
                    ->result();
        
        
               
                $fields = array();
        foreach ($result as $key => $value)
        {
            $fields[$value->name]['label'] = $value->label;
            $fields[$value->name]['name'] = $value->name;
            $fields[$value->name]['type'] = $value->type;
                        $fields[$value->name]['field_type'] = $value->field_type;
                        $fields[$value->name]['selected_value'] = $value->selected_value;
            $fields[$value->name]['related_table'] = $value->related_table;
            $fields[$value->name]['sort'] = $value->sort;
            $fields[$value->name]['validation_type_id'] = $value->validation_type_id;
            $fields[$value->name]['validation_type_name'] = $value->validation_type_name;
            $fields[$value->name]['parent_id'] = $value->parent_id;
        }

        return $fields;
    }

    public function get_result_fields($report_parameter_id) {
        if (!$report_parameter_id) {
            return false;
        }

        $result = $this->db
                ->select('label, name, related_table, sort, type, user_id')
                ->from('custom_field_group_results')
                ->where('report_parameter_id', $report_parameter_id)
                ->where('active', '1')
                ->order_by('custom_field_group_results.sort', "ASC")
                ->get()
                ->result();

        $fields = array();
        foreach ($result as $key => $value) {
            $fields[$value->name]['label'] = $value->label;
            $fields[$value->name]['name'] = $value->name;
            $fields[$value->name]['related_table'] = $value->related_table;
            $fields[$value->name]['sort'] = $value->sort;
            $fields[$value->name]['type'] = $value->type;
            $fields[$value->name]['user_id'] = $value->user_id;
        }
        return $fields;
    }

    public function get_all_menu_values($custom_field_id) {
        $result = $this->db
                ->select('menu_value_id, menu_value')
                ->from('aims_custom_field_menu_values')
                ->where('custom_field_id', $custom_field_id)
                ->get()
                ->result();

        return $result;
    }

}
