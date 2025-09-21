<?php defined('BASEPATH') or exit('No direct script access allowed');

class M_barang extends CI_Model
{

  public function __construct()
  {
    parent::__construct();
  }


   public function getData($num, $offset)
    {
        $this->db->where('flag', 1);
        $this->db->order_by('id', 'DESC');
        $query = $this->db->get("ms_barang", $num, $offset);
        return $query->result();
    }

    public function postAdd($data)
    {
        $this->db->insert('ms_barang', $data);
        return $this->db->insert_id();
    }

    public function postAddStokBarang($data)
    {
        $this->db->insert('ms_barang_stok', $data);
        return $this->db->insert_id();
    }

    public function getEditData($id)
    {
        $this->db->where("id", $id);
        $query = $this->db->get("ms_barang");
        return $query->row();
    }

    public function postUpdate($id, $data)
    {
        $this->db->set($data);
        $this->db->where('id', $id);
        $this->db->update('ms_barang');
        return $this->db->affected_rows();
    }

    public function getDataInventory($num, $offset)
    {
        $sql  = "SELECT aa.*, coalesce(bb.stok,0) as stok_awal,
                    coalesce (cc.qty_terjual,0) as terjual,
                    (coalesce(bb.stok,0) - coalesce (cc.qty_terjual,0)) as sisa_stok
                from (
                select mb.id as barang_id,mb.code_barang ,mb.nama_barang ,concat(mb.sku,'') as sku ,mb.harga 
                    from ms_barang mb 
                    join ms_lokasi_rak mlr on mb.lokasi_id = mlr.id 
                    where mb.flag = 1) aa
            left join
                (select mbs.barang_id ,sum(mbs.qty) as stok  from ms_barang_stok mbs 
                    where mbs.flag = 1
                    group by mbs.barang_id) bb on aa.barang_id = bb.barang_id
            left join(
                    select td.barang_id ,sum(qty)as qty_terjual from trx_detail td 
                    where flag = 1
                    group  by td.barang_id ) cc on aa.barang_id = cc.barang_id
                    order by aa.barang_id desc 
                    limit ".$num."
                    offset ".$offset." ";
        $query = $this->db->query($sql);
        return $query->result();
    }


  

  
}
