<?php defined('BASEPATH') or exit('No direct script access allowed');

class M_open_api extends CI_Model
{

  public function __construct()
  {
    parent::__construct();
  }

  function profile($id)
  {
    $this->db->select('*');
    $this->db->from('ms_user');
    $this->db->where('id', $id);
    $query = $this->db->get();
    return $query->row();
  }


  function checkConnection($ip)
  {
      $this->db->where('ip',$ip);
      $query = $this->db->get('ms_config');
      return $query->row();
  }

  

  

  

}
