<?PHP
defined('BASEPATH') OR exit('No direct script access allowed');



class MY_Form_validation extends CI_Form_validation
{
    public function __construct($rules = array())
    {
      parent :: __construct($rules);
    }

    function run($module = '', $group = '')
    {
         (is_object($module)) AND $this->CI = &$module;
          return parent::run($group);
    }
    
  //Add any custom validation methods.

 public function unique_sr_id_platform()
    {
        $this->form_validation->set_message('unique_sr_id_platform', 'The field can not be the word "test"');
        return FALSE;
        $sr_id = $this->input->post('sr_id');
        $platform = $this->input->post('platform');

        //$check = $this->Sr_model->get_sr_data($sr_id, $platform);

        if ($check->num_rows() > 0) {
            //die('re'); 
            //$this->set_message('unique_platform_sr_id', 'This SR with this platform already exists');

            return FALSE;
        }
        //die('fs');
        return TRUE;
    }
}