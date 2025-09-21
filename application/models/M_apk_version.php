<?php if (!defined('BASEPATH')) exit('No direct script access allowed');



class M_apk_version extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    function getData($num, $offset)
    {
        $this->db;
        $query = $this->db->get("ms_apk_version", $num, $offset);
        return $query->result();
    }

    function postAdd($data)
    {
        $this->db->insert('ms_apk_version', $data);
        return TRUE;
    }


    function getEditData($id)
    {
        $this->db->where('id', $id);
        $query = $this->db->get("ms_apk_version");
        return $query->row();
    }

    function get_update_apk($datas, $id)
    {
        $this->db->set($datas);
        $this->db->where('id', $id);
        $this->db->update('ms_apk_version');
        return $this->db->affected_rows();
    }

    function search($title)
    {
        $this->db->like('name_product', $title, 'both');
        $this->db->where('delete_flag', 1);
        $this->db->order_by('name_product', 'ASC');
        $this->db->limit(10);
        return $this->db->get('zrn_product')->result();
    }

    function search_apk($params, $value_filter, $rowperpage, $rowno)
    {
        $this->db->like($params, $value_filter);
        $query = $this->db->get("ms_apk_version");
        return $query->result();
    }
}
