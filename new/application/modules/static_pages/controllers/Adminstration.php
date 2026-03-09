<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class adminstration extends MY_Controller {

    /*
     * Constructor method
     */

    public function __construct() {
        parent::__construct();
    }
    
    public function index(){
        
        $this->data['main_content'] = 'static_pages/adminstration';
        $this->data['title'] = 'Adminstration';
        $this->load->view('layouts/default', $this->data);
    }
 
}
