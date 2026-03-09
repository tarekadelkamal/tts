<?php 

defined('BASEPATH') OR exit('No direct script access allowed');

class Bulk_close_fcc extends MY_Controller {
    public function __construct() {
        parent::__construct();
        $this->lang->load('tickets/tickets');
        $this->load->model('tickets/ticket_model');
        $this->load->library('form_validation');
        $this->config->load('tickets/config');
	$this->load->module('files');
	$this->load->library('user_agent');
    }
     public function close_bulk_tickets_fcc() {
        
        $uploadButton = $this->input->post('upload_button');
        if ($uploadButton == 'Upload') {
            $file_name = $this->session->access_user_id . "_" . date('m-d-Y_h_i_s_a');
            //$upload_path = './uploads/tickets/close_bulk_fcc';
            // $upload_path = './uploads/tickets/close_bulk';
            $upload_path = './uploads/tickets/close_bulk_fcc';
            $allowed_types = 'csv';
            $field_name = 'close_bulk_fcc';
            $redirect = 'tickets/bulk_close_fcc/close_bulk_tickets_fcc';
            $upload_res = $this->files->upload_file($file_name, $upload_path, $allowed_types, $field_name, $redirect);
            if ($upload_res) {

                $file_path = './uploads/tickets/close_bulk_fcc/' . $file_name . '.' . $allowed_types;
                $type = '9';
                $sheetData = $this->files->read_excel_sheet($file_path, $type);
                $limit_bulk_tickets_create = $this->config->item('limit_bulk_tickets_close_fcc');
               
                if (sizeof($sheetData) <= $limit_bulk_tickets_create) {
                    $result = array();

                    foreach ($sheetData as $sheet_key => $sheet_val) {
                         $sheet_key.'<br>';
                        

                        if ($sheet_key == 1) {
                            continue;
                        }

                        $time = time();
                        $item_id = htmlspecialchars(trim($sheet_val['A'])); // ticket number
                         $input['columns'] = "item_id";
                        $input['item_id'] = $item_id;
                      $res = $this->ticket_model->get_ticket_data_by_id($input);
                     $input['columns'] = array('item_id','areacode','custom_field_25','custom_field_31');
            $input['item_id'] = $item_id;
            
            $res = $this->ticket_model->get_ticket_data_by_id($input);
            
            if (!empty($res)) {
                $input = array('item_id' => $item_id, '0');
                $this->load->module('fcc/fcc');
                $input['log_text_fcc']='fcc';//to make function fcc return log_text
               $result_fcc= $this->fcc->close_fcc_ticket($input);
              
                $this->data['item_id'] = $item_id;
                if($result_fcc['log_type']==0){
                    $result[$sheet_key]['msg'] = '<b style="color:green">'. ' closed !!!<b>'.$result_fcc['log_text'];
                }
                else{
                    $result[$sheet_key]['msg'] = '<b style="color:red">' . ' failed '.$result_fcc['log_text'];
                }
               // $result[$sheet_key]['msg'] = '<b style="color:red">Ticket#' . $item_id . ' closed !!!<b>';
               $result[$sheet_key]['ttsticket']=$res['item_id'];
                $result[$sheet_key]['areacode'] =$res['areacode'];//item_id
                $result[$sheet_key]['adsl'] =$res['custom_field_25'];
                 $result[$sheet_key]['exchangename']=$res['custom_field_31'];
                
            } else {
                 $result[$sheet_key]['msg'] = '<b style="color:red">Ticket  not found !!!<b>';
            
                 $result[$sheet_key]['ttsticket']=$item_id;
                $result[$sheet_key]['areacode'] ='';//item_id
                $result[$sheet_key]['adsl'] ='';
                 $result[$sheet_key]['exchangename']='';
            }
                       
        
                    }
                } else {
                    $result['1']['result'] = 'failed';
                    $result['1']['msg'] = 'Number of uploaded tickets more than (200) tickets.';
                }
                
            }
        }
        //die;
        $this->data['file_name'] = $_FILES['close_bulk_fcc']['name'];
        $this->data['excel_result'] = $result;
        $this->data['main_content'] = 'tickets/close_bulk_tickets_fcc';
        $this->data['title'] = 'Close Bulk Tickets fcc';
        $this->data['css'] = array('bower_components/datatables/media/css/dataTables.bootstrap.min.css',
            'bower_components/datatables/extensions/Buttons/css/buttons.dataTables.min.css');
        $this->data['js'] = array('bower_components/datatables/media/js/jquery.dataTables.min.js',
            'bower_components/datatables/media/js/dataTables.bootstrap.min.js',
            'bower_components/datatables/extensions/Buttons/js/dataTables.buttons.min.js',
            'bower_components/datatables/extensions/Buttons/js/buttons.html5.min.js',
            'tickets/js/dataTable.export.js');
        $this->load->view('layouts/default', $this->data);
    }

    
}
