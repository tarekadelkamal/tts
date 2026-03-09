<?php

defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Files controller for the Files module
 *
 * @author       OSS Dev Team
 * @package  Modules\Files\Controllers
 */
class Files extends MY_Controller {
    /*
     * Constructor method 
     */

    public function __construct() {
        parent::__construct();

        // Load the required classes
        $this->load->library('lib/Excel');
        $this->load->model('Files_model');
    }

    /**
     * upload excel sheet
     */
    public function upload_file($file_name, $upload_path, $allowed_types, $field_name, $redirect = null) {
        $config['upload_path'] = $upload_path;
        $config['allowed_types'] = $allowed_types;
        $config['file_name'] = $file_name;

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload($field_name))
        {
            $error = array('error' => $this->upload->display_errors());
            $this->session->set_flashdata('warning', $error['error']);
			if($redirect != null)
			{
            	redirect($redirect);
			}
        }
        else
        {
            return true;
		}
    }

    /**
     * read excel sheet
     */
    public function read_excel_sheet($file_path, $type) {
        if(!empty($type))
        {
            $this->Files_model->file_table_insert($this->session->access_user_id, $file_path, $type);
        }
        $objPHPExcel = PHPExcel_IOFactory::load($file_path);
        $sheetData = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);
        return $sheetData;
    }

    /**
     * upload attachment for ticket
     * @param Array of ("upload_path", "allowed_types", "max_size", "max_width", "max_height", "field_name")
     * @return Array of upload file info
     */
    public function upload_item_attachment($input_fun)
    {
        $config['upload_path'] = $input_fun['upload_path'];
        $config['allowed_types'] = $input_fun['allowed_types'];
        $config['max_size'] = $input_fun['max_size'];
        $config['max_width'] = $input_fun['max_width'];
        $config['max_height'] = $input_fun['max_height'];

        $this->load->library('upload', $config);
        $res = array();
        if (!$this->upload->do_upload($input_fun['field_name']))
        {
            $res['upload'] = FALSE;
            $res['upload_error'] = $this->upload->display_errors();
            return $res;
        }

        $res['upload'] = TRUE;
        $res['upload_info'] = $this->upload->data();
        return $res;

    }

    public function add_item_attachment($input)
    {
        $res = $this->Files_model->add_item_attachment($input);
    }
    
    //Sara upload
    public function insert_aims_files($file) {
        
        $this->Files_model->insert_file_table($file);
        
    }
    /* get files info */

    public function get_file_info($input_fun) {
        $res = $this->Files_model->get_file_info($input_fun);
        return $res;
    }


}