<?php   defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Created by PhpStorm.
 * User: Tarek.Kamaleldin
 * Date: 6/6/2018
 * Time: 11:33 AM
 */


class Quick_launch extends MY_Controller {
    public function __construct()
    {
        parent::__construct();

        $this->load->model("Groups_by_user_model");
    }



    public function index()
    {
         $user_id =  $this->session->access_user_id;
         $arr = array('2002',
                    '28326',
                    '14792',
                    '22088',
                    '3514',
                    '767',
                    '612',
                    '5599',
                    '19753',
                    '3989',
                    '1332',
                    '2055',
                    '1780',
                    '1551',
                    '832',
                    '1085',
                    '2017',
                    '279',
                    '41773',
                    '32590',
                    '41769',
                    '41770',
                    '41771',
                    '45360',
                    '45359',
                    '45358',
                    '41772',
                    '35243',
                    '43004',
                    '25623',
                    '6141'
             );
         if(in_array($user_id, $arr)){
             $this->data['iu_installation'] = true;
         }else{
              $this->data['iu_installation'] = false;
         }
        $all_groups  = $this->Groups_by_user_model->groups_by_user();
        $groups      = explode("}-{",$all_groups->groups);
        
        $this->data['report']       = $this->Groups_by_user_model->reports_by_group_id(array_filter($groups));
        $this->data['all_reports']  = $this->Groups_by_user_model->reports_by_privilege();
        $this->data['main_content'] = "quick_launch/quick_launch";
        $this->load->view('layouts/layout_full',$this->data);
    }
    
}
