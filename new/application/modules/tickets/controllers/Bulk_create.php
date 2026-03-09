<?php defined('BASEPATH') OR exit('No direct script access allowed');
  
class Bulk_create extends MY_Controller
{
    /*
     * Constructor method
     */
    public function __construct()
    {
        parent::__construct();

        // Load the required classes
        $this->load->model('ticket_model');
        $this->lang->load('tickets/tickets');
        $this->load->library('form_validation');
        $this->load->module('files');
        $this->config->load('tickets/config');
    }

    public function add_bulk_tickets()
    {
        $uploadButton= $this->input->post('upload_button');
        if($uploadButton == 'Upload')
        {
            $file_name = $this->session->access_user_id."_".date('m-d-Y_h_i_s_a');
            $upload_path = './uploads/tickets/add_bulk';
            $allowed_types = 'csv';
            $field_name = 'users_file';
            $redirect = 'tickets/bulk_create/add_bulk_tickets';
            $upload_res = $this->files->upload_file($file_name,$upload_path,$allowed_types,$field_name,$redirect);
            if($upload_res) {

                $file_path = './uploads/tickets/add_bulk/' . $file_name . '.' . $allowed_types;
                $type = '5';
                $sheetData = $this->files->read_excel_sheet($file_path, $type);
                $limit_bulk_tickets_create = $this->config->item('limit_bulk_tickets_create');
                if(sizeof($sheetData) <= $limit_bulk_tickets_create)
                {
                    $result = array();
                    $this->load->module('tickets/services/create_tickets_ws');
                    foreach ($sheetData as $sheet_key => $sheet_val) {

                        if ($sheet_key == 1) {
                            continue;
                        }

                        $input['custom_field_22'] = trim($sheet_val['A']); // Acc.
                        $input['custom_field_42'] = htmlspecialchars(trim($sheet_val['B'])); // Short Description.
                        $input['item_title'] = htmlspecialchars(trim($sheet_val['C'])); // Title.
                        $input['custom_field_13'] = trim($sheet_val['D']); // CPE.
                        $input['custom_field_18'] = trim($sheet_val['E']); // Problem.
                        $input['custom_field_19'] = trim($sheet_val['F']); // Platform.
                        $input['creator_security'] = trim($sheet_val['G']); // Creator.
                        $input['user_security'] = trim($sheet_val['H']); // Ticket Manager.
                        $input['group_security'] = trim($sheet_val['I']); // Supporter Group.
                        $input['custom_field_3'] = trim($sheet_val['J']); // Status
                        $input['comment'] = trim($sheet_val['K']); // Comment

                        $input['item_type_id'] = '1'; // Ticket type
                        $input['create_date'] = time(); // Creation date
                        $input['core_log_updated'] = time(); // Last log date
                        $input['custom_field_20'] = 'Telephone'; // Ticket Source
                        $input['custom_field_34'] = 'Consumer'; // Customer Type
                        $input['custom_field_2'] = 'Normal';  // Priority
                        $input['custom_field_5'] = 'NO';  // Is business

                        $this->load->module('users');
                        $input['creator_security'] = $this->users->if_exist($input['creator_security']);
                        $input['user_security'] = $this->users->if_exist($input['user_security']);
                        $this->load->module('groups');
                        $input['group_security'] = $this->groups->if_exist($input['group_security']);

                        $this->load->module('tickets/core/integration');
                        $this->load->module('tickets/core/create_tickets');

                        $ticket_info_res = $this->integration->_get_ticket_integration_data($input);
                        $input = array_merge($input, $ticket_info_res);
                        $input['fun_name'] = 'bulk_create';
                        $result_add = $this->create_tickets->_add_ticket($input);

                        $result[$sheet_key]['result'] = $result_add['type'];
                        $result[$sheet_key]['msg'] = $result_add['detail'];

                    }
                }
                else
                {
                    $result['1']['result'] = 'failed';
                    $result['1']['msg'] = 'Number of uploaded tickets more than (500) tickets.';
                }
            }
        }
        $this->data['file_name'] = $_FILES['users_file']['name'];
        $this->data['excel_result'] = $result;
        $this->data['main_content'] = 'tickets/add_bulk_tickets';
        $this->data['title']        = 'Add Bulk Tickets';
        $this->load->view('layouts/default',$this->data);
    }
}
