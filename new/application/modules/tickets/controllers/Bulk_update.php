<?php 
  
defined('BASEPATH') OR exit('No direct script access allowed');

class Bulk_update extends MY_Controller {
    /*
     * Constructor method
     */

    public function __construct() {
        parent::__construct();

        // Load the required classes
        $this->lang->load('tickets/tickets');
        $this->load->library('form_validation');
        $this->load->module('files');
        $this->config->load('tickets/config');
    }

    public function close_bulk_tickets() {
        $uploadButton = $this->input->post('upload_button');
        if ($uploadButton == 'Upload') {
            $file_name = $this->session->access_user_id . "_" . date('m-d-Y_h_i_s_a');
            $upload_path = './uploads/tickets/close_bulk';
            $allowed_types = 'csv';
            $field_name = 'users_file';
            $redirect = 'tickets/bulk_update/close_bulk_tickets';
            $upload_res = $this->files->upload_file($file_name, $upload_path, $allowed_types, $field_name, $redirect);
            if ($upload_res) {

                $file_path = './uploads/tickets/close_bulk/' . $file_name . '.' . $allowed_types;
                $type = '7';
                $sheetData = $this->files->read_excel_sheet($file_path, $type);
                $limit_bulk_tickets_create = $this->config->item('limit_bulk_tickets_close');
                if (sizeof($sheetData) <= $limit_bulk_tickets_create) {
                    $result = array();

                    foreach ($sheetData as $sheet_key => $sheet_val) {

                        if ($sheet_key == 1) {
                            continue;
                        }

                        $time = time();
                        $item_id = htmlspecialchars(trim($sheet_val['A'])); // ticket number
                        //check if ticket number exist
                        $this->load->module('tickets/tickets');
                        //$columns = "*";
                        //$condition = array('item_id' => $item_id);
						$data_ticket['columns'] = '*';
						$data_ticket['item_id'] = $item_id;
			            $ticket_info = $this->ticktes->_get_ticket_data_by_id($data_ticket);
                        if ($ticket_info) {
                            if ($ticket_info['custom_field_3'] != 'Closed') {
                                $input['item_id'] = $item_id;
                                $input['custom_field_48'] = 'Wrong Creation';
                                $input['custom_field_3'] = 'Closed';
                                                         $input['action_take_by']='bulk' ;
                                                         $this->load->module('tickets/core/update_tickets');
                                $result_add = $this->update_tickets->_update_ticket($input);

                                $result[$sheet_key]['result'] = $result_add['type'];
                                if ($result_add['type'] == 'success') {
                                    $result[$sheet_key]['msg'] = '<b style="color: #008000">Ticket#<a href="' . $this->config->item('tts_url') . 'index.php?controller=item_management_main&subcontroller=item_management_manage&option=show_item&item_id=' . $item_id . '" target="_blank">' . $item_id . '</a> has been Closed successfully.</b>';
                                } else {
                                    $result[$sheet_key]['result'] = 'failed';
                                    $result[$sheet_key]['msg'] = $result_add['detail'];
                                }
                            } else {
                                $result[$sheet_key]['result'] = 'failed';
                                $result[$sheet_key]['msg'] = '<b style="color:red">Ticket#<a href="' . $this->config->item('tts_url') . 'index.php?controller=item_management_main&subcontroller=item_management_manage&option=show_item&item_id=' . $item_id . '" target="_blank">' . $item_id . '</a> was closed before !!!</b>';
                            }
                        } else {
                            $result[$sheet_key]['result'] = 'failed';
                            $result[$sheet_key]['msg'] = '<b style="color:red">Ticket#' . $item_id . ' not found !!!<b>';
                        }
                    }
                } else {
                    $result['1']['result'] = 'failed';
                    $result['1']['msg'] = 'Number of uploaded tickets more than (500) tickets.';
                }
            }
        }
        $this->data['file_name'] = $_FILES['users_file']['name'];
        $this->data['excel_result'] = $result;
        $this->data['main_content'] = 'tickets/close_bulk_tickets';
        $this->data['title'] = 'Close Bulk Tickets';
        $this->load->view('layouts/default', $this->data);
    }

    public function show_status_bulk_tickets() {
        $uploadButton = $this->input->post('upload_button');
        if ($uploadButton == 'Upload') {
            $input['column'] = "*";
            $input['condtions'] = array(
                'type' => 9,
                'user_id' => $this->session->access_user_id,
            );
            $input['order_by'] = "id DESC";
            $input['limit'] = "limit 1";
            $fileRes = $this->files->get_file_info($input);

            $last_upload_file_date = 0;
            if (!empty($fileRes)) {
                $last_upload_file_date = strtotime($fileRes[0]->created);
            }
//            $current_date = strtotime(date('Y-m-d'));
            if (time() >= ($last_upload_file_date + 86400)) {
                $file_name = $this->session->access_user_id . "_" . date('m-d-Y_h_i_s_a');
                $upload_path = './uploads/tickets/show_status_bulk_tickets';
                $allowed_types = 'csv';
                $field_name = 'users_file';
                $redirect = 'tickets/bulk_update/show_status_bulk_tickets';
                $upload_res = $this->files->upload_file($file_name, $upload_path, $allowed_types, $field_name, $redirect);
                if ($upload_res) {

                    $file_path = './uploads/tickets/show_status_bulk_tickets/' . $file_name . '.' . $allowed_types;

                    $objPHPExcel = PHPExcel_IOFactory::load($file_path);
                    $sheetData = $objPHPExcel->getActiveSheet()->toArray(null, true, true, true);

                    $limit_show_status_bulk_ticket = $this->config->item('limit_show_status_bulk_ticket');
                    if (!empty($sheetData)) {
                        if (sizeof($sheetData) <= $limit_show_status_bulk_ticket) {
                            $result = array();
                            $type = '9';
                            $sheat_has_data = false;
                            foreach ($sheetData as $sheet_key => $sheet_val) {

                                if ($sheet_key == 1) {
                                    continue;
                                }
                                $sheat_has_data = true;
                                $item_id = htmlspecialchars(trim($sheet_val['A'])); // ticket number
                                //check if ticket number exist
                                $this->load->module('tickets/tickets');
                               // $columns = "*";
                               // $condition = array('item_id' => $item_id);
								$data_ticket['columns'] = '*';
								$data_ticket['item_id'] = $item_id;
					            $ticket_info = $this->ticktes->_get_ticket_data_by_id($data_ticket);
                                if ($ticket_info) {

                                    $result[$sheet_key]['ticket_id'] = $item_id;
                                    $result[$sheet_key]['status'] = $ticket_info['custom_field_3'];
                                    $result[$sheet_key]['closing_date'] = '';
                                    if ($ticket_info['custom_field_3'] == 'Closed') {
                                        $result[$sheet_key]['closing_date'] = date('Y-m-d h:i', $ticket_info['core_log_updated']);
                                    }
                                    $result[$sheet_key]['msg'] = '';
                                } else {
                                    $result[$sheet_key]['ticket_id'] = $item_id;
                                    $result[$sheet_key]['status'] = '';
                                    $result[$sheet_key]['closing_date'] = '';
                                    $result[$sheet_key]['msg'] = '<b style="color:red">Ticket#' . $item_id . ' not found !!!<b>';
                                }
                            }

                            if ($sheat_has_data) {
                                $this->files->read_excel_sheet($file_path, $type);
                            }else{
                                                            $result['1']['ticket_id'] = '';
                            $result['1']['status'] = '';
                            $result['1']['closing_date'] = '';
                            $result['1']['msg'] = '<b style="color:red">No data found in uploaded sheet !!!.<b>';
                            }
                        } else {
                            $result['1']['ticket_id'] = '';
                            $result['1']['status'] = '';
                            $result['1']['closing_date'] = '';
                            $result['1']['msg'] = '<b style="color:red">Number of uploaded tickets more than (1500) tickets.<b>';
                        }
                    } else {
                        $result['1']['ticket_id'] = '';
                        $result['1']['status'] = '';
                        $result['1']['closing_date'] = '';
                        $result['1']['msg'] = '<b style="color:red">Uploaded cheet is empty !!!.<b>';
                    }
                }
            } else {
                $result['1']['ticket_id'] = '';
                $result['1']['status'] = '';
                $result['1']['closing_date'] = '';
                $result['1']['msg'] = '<b style="color:red">allowed one sheet only per day.<b>';
            }
        }
        $this->data['file_name'] = $_FILES['users_file']['name'];
        $this->data['excel_result'] = $result;
        $this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
            'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css');
        $this->data['js'] = array('bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
            'tickets/js/dataTable.export.js');

        $this->data['main_content'] = 'tickets/show_status_bulk_tickets';
        $this->data['title'] = 'Show Status Bulk Tickets';
        $this->load->view('layouts/default', $this->data);
    }

}
