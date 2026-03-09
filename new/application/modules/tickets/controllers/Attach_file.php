<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Attach_file extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->lang->load('tickets/tickets');
        $this->load->model('attach_model');
        $this->load->model('ticket_model');
        $this->load->library('form_validation');
        $this->config->load('tickets/config');
        $this->load->module('files');
        $this->load->helper('download');
    }

    public function attach() {
        $ticket_id = $this->input->get('ticket_id');
        $uploadButton = $this->input->post('upload_button');
        if ($uploadButton == 'submit') {
            //get ticket data
            $columns = array('*');
            $condition = array('item_id' => $ticket_id);
            $ticket_data = $this->ticket_model->get_ticket_data($columns, $condition);
            $ticket_data = $ticket_data[0];
            if (empty($ticket_id)) {
                $this->session->set_flashdata('warning', 'Ticket number not found.');
                redirect('tickets/attach_file/attach?ticket_id=' . $ticket_id);
            } elseif ($ticket_data['custom_field_3'] == 'Closed') {
                $this->session->set_flashdata('warning', 'Ticket#' . $ticket_id . " is closed");
                redirect('tickets/attach_file/attach?ticket_id=' . $ticket_id);
            } elseif (empty($_FILES['users_file']['name'])) {
                $this->session->set_flashdata('warning', 'Kindly upload file');
                redirect('tickets/attach_file/attach?ticket_id=' . $ticket_id);
            } else {
                $redirect = 'tickets/attach_file/attach?ticket_id=' . $ticket_id;
                $this->upload($ticket_id, $redirect);
            }
        }

        $this->data['files'] = $this->attach_model->get_ticket_attach_by_id($ticket_id);
		$this->data['files_old'] = $this->attach_model->get_ticket_attach_by_id_old($ticket_id);
        $this->data['item_id'] = $ticket_id;
        $this->data['main_content'] = 'tickets/partials/attach';
        $this->data['title'] = 'Attachments of ticket#<a href="' . base_url('index.php/tickets/edit_ticket?ticket_id=' . $ticket_id) . '" ><b>' . $ticket_id . '</b></a>';
        $this->load->view('layouts/default', $this->data);
    }

    public function upload($ticket_id, $redirect = null) {
        $time = date('H.i');
        $full_time = rand(0,1000).time();
        $type = '8';
        if ($time >= $this->config->item('first_time') && $time < $this->config->item('second_time')) {
            $upload_path = './uploads/tickets/attachment/first/';
        } elseif ($time >= $this->config->item('second_time') && $time < $this->config->item('third_time')) {
            $upload_path = './uploads/tickets/attachment/second/';
        } elseif ($time >= $this->config->item('third_time') && $time < $this->config->item('fourth_time')) {
            $upload_path = './uploads/tickets/attachment/third/';
        } elseif ($time >= $this->config->item('fourth_time') OR $time < $this->config->item('fifth_time')) {
            $upload_path = './uploads/tickets/attachment/fourth/';
        } elseif ($time >= $this->config->item('fifth_time') && $time < $this->config->item('sixth_time')) {
            $upload_path = './uploads/tickets/attachment/fifth/';
        } elseif ($time >= $this->config->item('sixth_time') && $time < $this->config->item('first_time')) {
            $upload_path = './uploads/tickets/attachment/sixth/';
        }
        $allowed_types = 'jpeg|bmp|png|tiff|jpg';
        $file_name = $full_time . ',,' . str_replace(' ', '_', $_FILES['users_file']['name']);
        $file_path_name = base_url() . $upload_path . $file_name;
        $file = array('ticket_id' => $ticket_id, 'type' => $type, 'file_type' => $_FILES['users_file']['type'],
            'size' => $_FILES['users_file']['size'], 'active' => '1', 'filename' => $file_path_name, 'source' => 'TTS',
            'user_id' => $this->session->access_user_id, 'created' => $full_time, 'server_ip' => $_SERVER['SERVER_ADDR']);
        $field_name = 'users_file';
        $upload_res = $this->files->upload_file($file_name, $upload_path, $allowed_types, $field_name, $redirect);
        $upload_res = $this->files->insert_aims_files($file);

        $this->load->module('logs/core_log');
        $file_log_msg = "File " . $_FILES['users_file']['name'] . " has been uploaded.";
        $input = array('item_id' => $ticket_id, 'item_identifier' => 0, 'log_text' => $file_log_msg, 'security_id' => $this->session->access_user_id, 'create_date' => time());
        $this->core_log->add($input);
    }

    public function delete_attach() {
        $file_id = $this->input->get('file_id');
        $ticket_id = $this->input->get('ticket_id');
        $this->attach_model->deactive_attach($file_id);
        redirect('tickets/attach_file/attach?ticket_id=' . $ticket_id);
    }

}
