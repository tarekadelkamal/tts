<?php defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Code here is run before ALL controllers
 */
class MY_Controller extends MX_Controller {


    public $data;
    public $user_id;
    public $user_name;
    public $groups_id;
    public $group_permissions;
    public $menu_val;

    public function __construct() {
        parent::__construct();
        $this->load->model('auth/Ion_auth_model');
        $this->load->model('permissions/permission_model');

        $this->load->library('session');
        $this->lang->load('global_lang');
        if (!$this->session->access_user_id) {
            redirect($this->config->item('tts_url'), 'refresh');
        }
        // Check redirects if GET and Not AJAX
        if (!$this->input->is_ajax_request() and $_SERVER['REQUEST_METHOD'] == 'GET') {
            $this->load->model('redirects/redirect_model');
            $uri = trim(uri_string(), '/');

            if ($uri and $redirect = $this->redirect_model->get_from($uri)) {
                // Check if it was direct match
                if ($redirect->from == $uri) {
                    redirect($redirect->to, 'location', $redirect->type);
                }

                // If it has back reference
                if (strpos($redirect->to, '$') !== false) {
                    $from = str_replace('%', '(.*?)', $redirect->from);
                    $redirect->to = preg_replace('#^' . $from . '$#', $redirect->to, $uri);
                }
                // Redirect with wanted redirect header type
                redirect($redirect->to, 'location', $redirect->type);
            }
        }


        // get menu id by complete URI..
        $menu_id = $this->permission_model->get_menu_id(uri_string());

        $user_rule = $this->permission_model->get_user_rule($this->session->access_user_id);
        $this->groups_id = $this->Ion_auth_model->get_users_groups();
        $this->user_id = $this->session->access_user_id;
        if ($user_rule == 1) {
            $navbarMenus = $this->permission_model->get_all_navbar_menus();
            $group_permisssions = $this->permission_model->get_all_permissions($menu_id);
        } else {
            $navbarMenus = $this->permission_model->get_navbar_menus($this->groups_id);
            $group_permisssions = $this->permission_model->get_permissions($this->groups_id, $menu_id);
        }

		foreach ($group_permisssions as $group_permisssion) {
			$action_name[]=$group_permisssion['action_name'];
                }
		foreach ($navbarMenus as $navbarMenu) {
			$action_name[]=$navbarMenu['menu_action'];
                }
		if(!in_array($uri, $action_name) && $this->session->access_user_id != "1" && $uri && $user_rule != 1){
			$this->session->set_flashdata('message', 'You are not allawed to access this URL.');
			redirect($this->config->item('tts_url').'/index.php?action=logoff', 'refresh');
		}
        $this->data['selectedMenu'] = $menu_id;
        $this->data['navbarMenus'] = $navbarMenus;
        $this->data['group_permisssions'] = $group_permisssions;
        $this->data['username'] = $this->permission_model->get_username($this->session->access_user_id);

        switch (ENVIRONMENT) {
            case 'development':
                $this->output->enable_profiler(TRUE);
                $this->benchmark->mark('my_controller_start');
                $this->benchmark->mark('my_controller_end');
                break;

            case 'testing':
                $this->output->enable_profiler(TRUE);
                $this->benchmark->mark('my_controller_start');
                $this->benchmark->mark('my_controller_end');
                break;
            case 'production':
                // get specific users from DB in order to show benchmarks.
                $this->load->model('debug/debug_model');
                $bechmark_users = $this->debug_model->get_benchmark_users();
                foreach ($bechmark_users as $key => $bechmark_user) {
                    if ($this->user_id == $bechmark_user['user_id'])
                    {
                        if ($bechmark_user['type'] == '2') {
                                error_reporting(-1);
                                ini_set('display_errors', 1);
                        }

                        $this->output->enable_profiler(TRUE);
                        $this->benchmark->mark('my_controller_start');
                        $this->benchmark->mark('my_controller_end');
                    }
                }
                break;
        }
    }

    function ci() {
        return get_instance();
    }

}