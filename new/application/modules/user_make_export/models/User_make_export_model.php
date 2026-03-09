<?php
defined('BASEPATH') OR exit('No direct script access allowed'); 
/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

class User_make_export_model extends CI_Model{
     public function add($data)
    {
        //echo $table."  ";
        //print_r($data);
        //die('ddsv');
        //$table = '';
          $data['created_at']= now();
        $this->db->insert('user_make_export', $data);
       
            }
          }