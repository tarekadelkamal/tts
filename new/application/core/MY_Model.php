<?php defined('BASEPATH') OR exit('No direct script access allowed'); 

/**
 * A base model to provide the basic CRUD actions for all models that inherit
 * from it.

 */
class MY_Model extends CI_Model
{

    /**
     * The Replica database , only set if you want to connect to Replica and this connection only when select data.
     *
     * @var object
     */
    protected $other_db;
	protected $sel_db;

 
    /**
     * The class constructor.
     *
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Get Replica
     *
     * @param avoid.
     * @return DB object
     */
    public function other_db()
    {
        return $this->other_db;
    }

    /**
     * Set replica
     *
     * @param object $replica The object for the Replica.
     * @return avoid 
     */
    public function set_other_db($other_db = null)
    {
        $this->other_db = $this->load->database($other_db, TRUE);
    }

}