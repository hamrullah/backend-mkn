<?php defined('BASEPATH') or exit('No direct script access allowed');

class M_order extends CI_Model
{

  public function __construct()
  {
    parent::__construct();
  }


   public function listOrderModel($num, $offset)
    {
        $sql = "select th.id,th.user_id ,th.code_trx ,th.tanggal ,th.total_harga ,th.status ,th.flag ,
		mu.name 
	from trx_header th
		join ms_user mu on th.user_id = mu.id 
		where th.flag = 1
		order by id desc
		limit ".$num."
		offset ".$offset;
        $query = $this->db->query($sql);
        return $query->result();
    }

    public function detailOrderModel($id)
    {
        $sql = "SELECT td.id as detail_id,
				td.barang_id ,
				td.qty ,
				td.harga ,
				mb.code_barang ,
				mb.nama_barang ,
				concat(' ',mb.sku) as sku 
			from trx_detail td 
			join ms_barang mb on td.barang_id = mb.id 
				where td.header_id = ".$id;
        $query = $this->db->query($sql);
        return $query->result();
    }

    public function postAdd($data)
    {
        $this->db->insert('trx_header', $data);
        return $this->db->insert_id();
    }

    public function getEditData($id)
    {
        $this->db->where("id", $id);
        $query = $this->db->get("trx_header");
        return $query->row();
    }

    public function postUpdate($id, $data)
    {
        $this->db->set($data);
        $this->db->where('id', $id);
        $this->db->update('trx_header');
        return $this->db->affected_rows();
    }


  

  
}
