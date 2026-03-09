<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
  
/**
 * Pops controller for the Pops module
 *
 * @author       OSS Dev Team
 * @package  Modules\Pops\Controllers
 */
class Pops extends MY_Controller {
    /*
     * Constructor method 
     */

    public function __construct()
    {
        parent::__construct();

        // Load the required classes
        $this->load->model('pops_model');
        $this->lang->load('pops/pops');
        $this->load->library('form_validation');
        $this->lang->load('pops');
        $this->load->module('files');
    }

    /**
     *  pops sla bulk update by excel sheet
     */
    public function pops_sla_bulk_update()
    {
        $uploadButton = $this->input->post('upload_button');
        if ($uploadButton == 'Upload')
        {
            $file_name = $this->session->access_user_id . "_" . date('m-d-Y_h_i_s_a');
            $upload_path = './uploads/pops/';
            $allowed_types = 'csv';
            $field_name = 'pops_file';
            $redirect = 'pops/pops_sla_bulk_update';
            $upload_res = $this->files->upload_file($file_name, $upload_path, $allowed_types, $field_name, $redirect);

            if ($upload_res)
            {
                $file_path = './uploads/pops/' . $file_name . '.' . $allowed_types;
                $type = '1';
                $sheetData = $this->files->read_excel_sheet($file_path, $type);
                $resutArray = array();

                foreach ($sheetData as $key => $row)
                {
                    if ($key > 1)
                    {
                        $popId = trim($row['A']);
                        $sla = trim($row['B']);

                        $resutArray[$key]['popId'] = $popId;
                        $resutArray[$key]['sla'] = $sla;


                        if ($sla == "" || $sla == '0')
                        {
                            $sla = null;
                        }
                        elseif (is_numeric($sla) && $sla > 0)
                        {
                            $sla = floor($sla);
                        }
                        else
                        {
                            $resutArray[$key]['result'] = lang('pops:failed');
                            $resutArray[$key]['msg'] = lang('pops:sla_value_not_valid');
                            continue;
                        }

                        if (isset($popId))
                        {
                            $popData = $this->pops_model->get_pop_data($popId);
                            if (sizeof($popData) > 0)
                            {
                                $res = $this->pops_model->pop_sla_update($popId, $sla);
                                if ($res)
                                {
                                    $resutArray[$key]['result'] = lang('pops:succeed');
                                    $resutArray[$key]['msg'] = '';
                                }
                                else
                                {
                                    $resutArray[$key]['result'] = lang('pops:failed');
                                    $resutArray[$key]['msg'] = lang('pops:something_wrong');
                                }
                            }
                            else
                            {
                                $resutArray[$key]['result'] = lang('pops:failed');
                                $resutArray[$key]['msg'] = lang('pops:pop_id_not_found_in_ADSL_platform');
                            }
                        }
                        else
                        {
                            $resutArray[$key]['result'] = lang('pops:failed');
                            $resutArray[$key]['msg'] = lang('pops:pop_id_value_not_valid');
                            continue;
                        }
                    }
                }
                $this->data['file_name'] = $_FILES['pops_file']['name'];
                $this->data['excel_result'] = $resutArray;
            }
        }

        $this->data['main_content'] = 'pops/pops_sla_bulk_update_form';
        $this->data['title'] = lang('pops:pops_sla_bulk_update');
        $this->load->view('layouts/default', $this->data);
    }
    
    public function _get_zone_exchanges($zoneId, $SDM, $FCC, $platform) {
        if ($zoneId > '0') {
            $exchanges = $this->pops_model->get_exchanges($zoneId, $SDM, $FCC, $platform);
            function cmp($a, $b)
            {
                return strcmp($a->POPName, $b->POPName);
            }
            usort($exchanges, "cmp");
            return $exchanges;
        }
        return false;
    }


    public function _check_pop_fcc($pop_id)
    {
        $res = $this->pops_model->get_pop_fcc($pop_id);
        if ($res == '1')
        {
            return TRUE;
        }
        else
        {
            return FALSE;
        }
    }

    public function _get_pop_info($input_fun)
    {
        $res = $this->pops_model->get_pop_info($input_fun);
        return $res;
    }

	public function if_exist($pop_id, $pop_type = '1')
    {
        if(empty($pop_id))
        {
            return FALSE;
        }
        $pop_name = $this->pops_model->get_name_by_id($pop_id, $pop_type);
        if($pop_name != '')
        {
            return $pop_name;
        }
        return FALSE;
    }
}
