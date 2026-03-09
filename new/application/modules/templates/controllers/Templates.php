<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * Statuses controller for the Templates module
 *
 * @author		 OSS Dev Team
 * @package	 Modules\Templates\Controllers
 */
class Templates extends MY_Controller {

    /*
     * Constructor method 
     */
    public function __construct()
    {
        parent::__construct();

        $this->lang->load('templates/templates');
        $this->load->model('templates_model');
        $this->load->library('form_validation');
    }

    public function show_ticket_apply_template()
    {
        $report_id = $this->input->get('report_id');
        $item_id = $this->input->get('item_id');
        if(empty($report_id))
        {
            $this->data['error_messages'][] = lang('templates:sorry_report_id_not_defined');
        }
        else
        {

            $input['columns'][] = '*';

            if($report_id==4 || $report_id==6214)
            {
                $type='Commnet Maintenance Report';
            }
            else if ($report_id == 145671) {
                $type='Commnet Returned from FCC';
            }
            else if ($report_id == 4014) {
                $type='Commnet maintenance TE';
            }
            else if ($report_id == 14567) {
                $type='Commnet Pending FCC';
            }
            else if ($report_id == 680) {
                $type='Commnet Pending Fixing TE-IU';
            }
            else if ($report_id == 9) {
                $type='Commnet Pro-Active Project';
            }
            else
            {
                $type='Commnet Maintenance visit';
            }

            $input['condition']['type'] = $type;
            $templates_res = $this->_get_template($input);
            if($templates_res)
            {
             $this->data['templates'] = $templates_res;
            }
        }
        if(empty($item_id))
        {
            $this->data['error_messages'][] = lang('templates:sorry_number_not_defined');
        }
        $this->data['item_id'] = $item_id;
        $this->data['report_id'] = $report_id;
        $user_roles = array('2' => 'Administrator', '3'=> 'Manager', '4' => 'User', '5' => 'Viewer');
        $this->data['user_roles'] = $user_roles;
        $this->data['js']  = array('templates/js/show_ticket_apply_template.js');
        $this->data['get_template_url'] = base_url() . "/index.php/templates/ajax_get_template";
        $this->data['main_content'] = 'templates/show_ticket_apply_template';
        $this->data['title']        = lang('templates:add_template_to_ticket');
        $this->load->view('layouts/default',$this->data);
    }

    public function _get_template($input_fun)
    {
        $res = $this->templates_model->get_templates($input_fun);
        return $res;
    }

    public function ticket_apply_template()
    {
        $template_id = $this->input->post('template');
        $item_id = $this->input->post('item_id');
        $report_id = $this->input->post('report_id');
        $message = $this->input->post('message');
        $role_id = $this->input->post('role_id');

        $this->load->module('templates/core/ticket_template');
        $input = array('template_id' => $template_id, 'item_id' => $item_id, 'message' => $message, 'role_id' => $role_id);
        $res = $this->ticket_template->_ticket_apply_template($input);
        if($res['type'] == 'success')
        {
            $this->session->set_flashdata('message', $res['detail']);
            redirect('templates/show_ticket_apply_template?report_id=' . $report_id ."item_id=".$item_id);
        }
        elseif($res['type'] == 'failed')
        {
            $this->session->set_flashdata('warning', $res['detail']);
            redirect('templates/show_ticket_apply_template?report_id=' . $report_id ."item_id=".$item_id);
        }
        else
        {
            $this->session->set_flashdata('warning', lang('templates:something_wrong'));
            redirect('templates/show_ticket_apply_template?report_id=' . $report_id ."item_id=".$item_id);
        }
    }

    public function ajax_get_template()
    {
        if ($this->input->is_ajax_request()) {
            $input['columns'] = array("*");
            $input['condition']['sms_id'] = $this->input->post('template_id');
            $res = $this->templates_model->get_templates($input);
            $res[0]->templet = utf8_decode($res[0]->templet);
            exit(json_encode($res[0]));
        }
        return false;
    }

    public function ajax_ticket_apply_template()
    {
        $template_id = $this->input->post('template');
        $item_id = $this->input->post('item_id');
        $report_id = $this->input->post('report_id');
        $message = $this->input->post('message');
        $role_id = $this->input->post('role_id');
        $close_code_id=$this->input->post('close_code_id');

        $this->load->module('templates/core/ticket_template');
        $input = array('template_id' => $template_id, 'item_id' => $item_id, 'message' => $message, 'role_id' => $role_id,'close_code_id'=>$close_code_id);
        $res = $this->ticket_template->_ticket_apply_template($input);
        exit(json_encode($res));
    }

}
