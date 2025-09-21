<?php defined('BASEPATH') or exit('No direct script access allowed');

class M_lokasi extends CI_Model
{

  public function __construct()
  {
    parent::__construct();
  }


   public function getData($num, $offset)
    {
        $this->db->where('flag', 1);
        $this->db->order_by('id', 'DESC');
        $query = $this->db->get("ms_lokasi_rak", $num, $offset);
        return $query->result();
    }

    public function getDataDropDwon()
    {
        $this->db->where('flag', 1);
        $this->db->order_by('id', 'ASC');
        $query = $this->db->get("ms_lokasi_rak");
        return $query->result();
    }

    public function getDataUser()
    {
        $this->db->where('status', 1);
        $this->db->order_by('id', 'ASC');
        $query = $this->db->get("ms_user");
        return $query->result();
    }

    public function postAdd($data)
    {
        $this->db->insert('ms_lokasi_rak', $data);
        return $this->db->insert_id();
    }

    public function getEditData($id)
    {
        $this->db->where("id", $id);
        $query = $this->db->get("ms_lokasi_rak");
        return $query->row();
    }

    public function postUpdate($id, $data)
    {
        $this->db->set($data);
        $this->db->where('id', $id);
        $this->db->update('ms_lokasi_rak');
        return $this->db->affected_rows();
    }


  

  
}
