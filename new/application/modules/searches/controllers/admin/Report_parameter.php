<?php  defined('BASEPATH') OR exit('No direct script access allowed');
/**
*
*
*
*
*
 * Created by PhpStorm.
 * User: Tarek.Kamaleldin
 * Date: 5/27/2018
 * Time: 10:16 AM
 */


class Report_parameter extends MY_Controller{
    /**
     * Constructor method
     */
    public function __construct()
    {
        parent::__construct();
        $this->load->model('search_model');
        $this->load->library('form_validation');
        $this->load->library('session');
        $this->load->helper(array('form', 'url'));
        $this->load->model("Groups_report");
         // laod the statuses 
        $this->load->module('statuses');
    }


    public function index()
    {
        $this->data["groups"]       = $this->Groups_report->all_groups();
        $this->data["reports"]      = $this->Groups_report->all_report();
        $this->data['js'] 	    = array('report-parameter/report_show.js');
        $this->data['main_content'] = 'searches/admin/report-parameter';
        $this->data['title']        = 'Report Parameters';
        $this->load->view('layouts/default',$this->data);
    }
    
    public function show()
    {
        $data['statuses'] = $this->statuses->get_all_statuses();
        $data["report"]   = $this->search_model->get_report($this->input->post("from_group"), $this->input->post("report"));
        $this->load->view('searches/admin/report',$data);
    }
    
   public function save()
    {       
       if($this-> search_model->get_report($this->input->post('group'),$this->input->post('report'))){
            $data['name']  =  $this->input->post("report_name") ;
            $data['url']   =  $this->input->post("report_url") ;
            $data['type']  =  $this->input->post("type") ;
            $data['SDM']   =  $this->input->post("sdm")  ;
            $data['FCC']   =  $this->input->post("fcc")  ;
            $tempate =  array();
            $tempate[] =  $this->input->post("template_id");
              json_encode((object)$tempate);
            $data['template_id']  = json_encode((object)$tempate);  
            $data['active']       = $this->input->post("active")  ;
            $data['updated_at']   = time();
            $data['updated_by']   = $this->session->access_user_id ;

            $tr = $this->input->post("status");
            $status =  (object) array();
            foreach($tr as $key => $abc){
                 $status-> $key = $abc;
            }
            $data['status']   =  json_encode($status);
            
            $this->search_model->update($data,$this->input->post('group'),$this->input->post('report'));
       }else{
           $data['group_id']  = $this->input->post("group") ;
           //$data['report_id'] = $this->input->post("report") ;
            $data['name']  =  $this->input->post("report_name") ;
            $data['url']   =  $this->input->post("report_url") ;
            $data['type']  =  $this->input->post("type") ;
            $data['SDM']   =  $this->input->post("sdm")  ;
            $data['FCC']   =  $this->input->post("fcc")  ;
            $tempate   =  array();
            $tempate[] =  $this->input->post("template_id");
              json_encode((object)$tempate);
            $data['template_id']  = json_encode((object)$tempate);  
            $data['active']       = $this->input->post("active")  ;
            $data['created_at']   = time();
            $data['created_by']   = $this->session->access_user_id ;

            $tr = $this->input->post("status");
            $status =  (object) array();
            foreach($tr as $key => $abc){
                 $status-> $key = $abc;
            }
            $data['status'] =  json_encode($status);
           //
            $modules_rules = array(
            'module_id'   => 6 ,
            'rule_name'   => $this->input->post("report_name"),
            'action_name' => $this->input->post("report_url") ,
            'template'    => 'Report Options',
            'menu_id'     => 1,
            'type'        => 1,
            'active'      => 1,
            'created_at'  => time(),
            'created_by'  =>  $this->session->access_user_id,
        );
            $this->search_model->add_new_record($data,$modules_rules,$this->input->post('group'));
       } 
        redirect($this->config->item('base_url').'searches/admin/report_parameter/index', 'refresh');
    }
    
   
    
//     //
//            $modules_rules = array(
//            'module_id'   => 6 ,
//            'rule_name'   => $this->input->post("report_name"),
//            'action_name' => $this->input->post("report_url") ,
//            'template'    => 'Report Options',
//            'menu_id'     => 1,
//            'type'        => 1,
//            'active'      => 1,
//            'created_at'  => time(),
//            'created_by'  =>  $this->session->access_user_id,
//        );
    
}