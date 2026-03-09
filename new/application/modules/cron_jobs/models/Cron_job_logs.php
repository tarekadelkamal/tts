<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of Cron_job_logs
 *
 * @author Walid.Dahshour
 */
class Cron_job_logs extends CI_Model
{

    public function __construct()
    {
        $this->load->database();
    }
     public function time_for_first_run_log($input_fun)
    {
        
        if ($this->db->insert('cron_job_logs', $input_fun))
        {
            return $this->db->insert_id();
        }
        return FALSE;
    }
    public function  time_excution_file_log($input_fun){
       
        if ($this->db->insert('cron_job_result', $input_fun))
        {
            return $this->db->insert_id();
        }
        return FALSE;
    }
}
