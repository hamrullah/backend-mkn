<?php defined('BASEPATH') or exit('No direct script access allowed');

class M_api_home extends CI_Model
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

  function profileDriver($id)
  {
    $this->db->select('*');
    $this->db->from('ms_driver');
    $this->db->where('id', $id);
    $query = $this->db->get();
    return $query->row();
  }

  function listGiGudangModel($param)
  {
    $this->db->select('id,name_warehouse');
    //$this->db->like('name_warehouse',$param);
    $query = $this->db->get('ms_warehouse');
    return $query->result();
  }

  function listDriverModel($param)
  {
    $this->db->like('name_driver', $param);
    $query = $this->db->get('ms_driver');
    return $query->result();
  }

  function listTruckModel($param)
  {
    $this->db->like('no_police', $param);
    $query = $this->db->get('ms_truck');
    return $query->result();
  }

  // function cekWarehouseModel()
  // {
  //     $sql = 'SELECT nn.id as warehouse_id,nn.name_warehouse,nn.code_warehouse,nn.limit_warehouse,coalesce(mm.qty_truck,0) as qty_truck from (
  //       select * from (
  //       select * from ms_warehouse where status = 1 order by name_warehouse asc)aa ) nn
  //        left join
  //       (SELECT * from (
  //       select warehouse_id,count(truck_id) as qty_truck from tc_queue  where upload_date is null
  // 				GROUP BY warehouse_id) bb) mm   on nn.id = mm.warehouse_id
  // 			where nn.limit_queue + nn.tolerant_queue > coalesce(mm.qty_truck,0)
  //       order by 5,2';
  //     $query = $this->db->query($sql);
  //     return $query->row();
  // }

  function cekWarehouseModel($kapasitas)
  {
    $sql = 'call sp_cekWarehouseModel (?)';
    $query = $this->db->query($sql, [$kapasitas]);
    $res = $query->row();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function cekWarehouseSembakoModel($kapasitas, $id_gudang)
  {
    $sql = 'call sp_cekWarehouseSembakoModel( ? , ? )';
    $query = $this->db->query($sql, [$kapasitas, $id_gudang]);
    $res = $query->row();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function cekWarehouseModelReRequestQueue2($kapasitas, $id)
  {

    $sql = 'call sp_cekWarehouseModelReRequestQueue2(?, ?)';
    $query = $this->db->query($sql, [$kapasitas, $id]);
    $res = $query->row();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function cekWarehouseModelReRequestQueue($kapasitas, $id)
  {

    $sql = 'call sp_cekWarehouseModelReRequestQueue(?, ?)';
    $query = $this->db->query($sql, [$kapasitas, $id]);
    $res = $query->row();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function checkWarehouseMasterModel($id)
  {
    $sql = 'call sp_checkWarehouseMasterModel(?)';
    $query = $this->db->query($sql, [$id]);
    $res = $query->row();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function checkQtyWarehouse($id)
  {
    $date = Date("Y-m-d");
    $sql = "call sp_checkQtyWarehouse(?, ?)";
    $query = $this->db->query($sql, [$id, $date]);
    $res = $query->row();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function getCountQueue($warehouse_id)
  {
    //$this->db->distinct();
    $date = Date("Y-m-d");
    $sql = "call sp_getCountQueue(?, ?)";
    $query = $this->db->count_all_results($sql, [$warehouse_id, $date]);
    return $query;
  }

  function insertQueueModel($dataQueue)
  {
    $this->db->insert('tc_queue', $dataQueue);
    return $this->db->insert_id();
  }

  function listQueue($param)
  {
    $sql = "call sp_listQueue(IN inwarehouseid integer)";
    $query = $this->db->query($sql, [$param]);
    $res = $query->row();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }
  function updateCeklistTimeIn($id)
  {
    $sql = "call sp_updateCeklistTimeIn(?, ?)";
    $this->db->query($sql, [$id, date('Y-m-d H:i:s')]);
    return ($this->db->affected_rows() != 1) ? false : true;
  }
  function updateTellySheetModel($data, $id)
  {
    $this->db->set($data);

    $this->db->where('id', $id);
    $this->db->update('tc_queue');
    return ($this->db->affected_rows() != 1) ? false : true;
  }

  function insertQtyWarehouse($data)
  {
    $this->db->insert('tc_warehouse', $data);
    return $this->db->insert_id();
  }

  function listGudangNewModel()
  {
    $this->db->where('status', 1);
    $query = $this->db->get('ms_warehouse');
    return $query->result();
  }

  function updateQtyNewModel($qty_wr, $warehouse_id)
  {
    $this->db->set('qty', $qty_wr);
    $this->db->where('id', $warehouse_id);
    $this->db->update('ms_warehouse');
    return ($this->db->affected_rows() != 1) ? false : true;
  }

  function listExpeditionModel($provinsi)
  {
    $sql = 'call sp_listExpeditionModel(?)';
    $query = $this->db->query($sql, [$provinsi]);
    $res = $query->result();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
    // $this->db->where('status', 1);
    // $query = $this->db->get('ms_expedition');
    // return $query->result();
  }

  function listQueueModel($param, $limit, $offset)
  {
    $this->db->select('id,queue_no,no_police,name_warehouse,expedition,created_date,TIMESTAMPDIFF(MINUTE,created_date,NOW())%60 as durasi');
    $this->db->where('is_entered!=', 1);
    $this->db->where('status!=', 0);
    $this->db->where('queue_date', date('Y-m-d'));
    $this->db->where('warehouse_id', $param);
    $this->db->order_by('queue_no', 'asc');
    $query = $this->db->get('view_queue', $limit, $offset);
    return $query->result();
  }

  function listQueueLoadingModel($param, $limit, $offset)
  {
    $date = date('Y-m-d H:i:s');
    $this->db->select('id,queue_no,no_police,name_warehouse,expedition,created_date,TIMESTAMPDIFF(MINUTE,enter_date,NOW())%60 as durasi');
    $this->db->where('is_entered', 1);
    $this->db->where('status', 1);
    $this->db->where('queue_date', date('Y-m-d'));
    $this->db->where('warehouse_id', $param);
    $this->db->order_by('queue_no', 'asc');
    $query = $this->db->get('view_queue', $limit, $offset);
    return $query->result();
  }

  function listQueueByTruckModel($param)
  {
    //$this->db->select('id,name_driver,phone_driver,no_police,name_warehouse,code_warehouse,expedition');
    $sql = 'call sp_listQueueByTruckModel(?, ?)';
    $query = $this->db->get($sql, [date('Y-m-d'), $param]);
    $res = $query->row();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function cekQueueModel($id)
  {
    $sql = 'call sp_cekQueueModel(?)';
    $query = $this->db->get($sql, [$id]);
    $res = $query->row();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function updateLoadDateQueueModel($id)
  {
    $this->db->set('load_date', date('Y-m-d H:i:s'));
    $this->db->where('id', $id);
    $this->db->update('tc_queue');
    return ($this->db->affected_rows() != 1) ? false : true;
  }

  function listBastDetailModel($param)
  {

    $sql = 'call sp_listBastDetailModel(?)';
    $query = $this->db->get($sql, [$param]);
    return $query->row();
  }

  function getBastDetailModel($param)
  {
    $sql = 'call sp_getBastDetailModel(?)';
    $query = $this->db->get($sql, [$param]);
    $res = $query->result();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function checkDataBastModel($id)
  {
    $this->db->where('id', $id);
    $query = $this->db->get('tc_bast_kelurahan');
    return $query->row();
  }

  // function listDataKpm($kabupaten, $kecamatan, $kelurahan, $limit, $offset)
  function listDataKpm($id, $limit, $offset)
  {
    $sql = "call sp_listDataKpmByStatus(?, ?, ?)";
    $query = $this->db->query($sql, [$id, $limit, $offset]);
    $res = $query->result();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
    // $this->db->where('kabupaten', $kabupaten);
    // $this->db->where('kecamatan', $kecamatan);
    // $this->db->where('kelurahan', $kelurahan);
    // $this->db->where('status', 0);
    // $this->db->order_by('nama_kep_kel', 'asc');
    // $query = $this->db->get('ms_bansos', $limit, $offset);
    // return $query->result();
  }
  // function listDataKpmCom($kabupaten, $kecamatan, $kelurahan, $limit, $offset)
  function listDataKpmCom($id, $limit, $offset)
  {
    $sql = "SELECT * FROM ms_bansos mb
      JOIN (SELECT * FROM tc_bast_kelurahan WHERE id = ?) tbk
      ON mb.provinsi = tbk.provinsi
      AND mb.kabupaten = tbk.kabupaten
      AND mb.kecamatan = tbk.kecamatan
      AND mb.kelurahan = tbk.kelurahan
      AND mb.status = 1
      ORDER BY nama_kep_kel ASC
      LIMIT ? OFFSET ?";
    $query = $this->db->query($sql, [$id, $limit, $offset]);
    return $query->result();
    // $this->db->where('kabupaten', $kabupaten);
    // $this->db->where('kecamatan', $kecamatan);
    // $this->db->where('kelurahan', $kelurahan);
    // $this->db->where('status', 1);
    // $this->db->order_by('nama_kep_kel', 'asc');
    // $query = $this->db->get('ms_bansos', $limit, $offset);
    // return $query->result();
  }
  // function listDataKpmFotoUlang($kabupaten, $kecamatan, $kelurahan, $limit, $offset)
  function listDataKpmFotoUlang($id, $limit, $offset)
  {
    $sql = "call sp_listDataKpmByStatus(?,?,?)";
    $query = $this->db->query($sql, [$id, $limit, $offset]);
    $res = $query->result();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
    // $this->db->where('kabupaten', $kabupaten);
    // $this->db->where('kecamatan', $kecamatan);
    // $this->db->where('kelurahan', $kelurahan);
    // $this->db->where('status', 2);
    // $this->db->order_by('nama_kep_kel', 'asc');
    // $query = $this->db->get('ms_bansos', $limit, $offset);
    // return $query->result();
  }
  // function listDataKpmFotoCompleted($kabupaten, $kecamatan, $kelurahan, $limit, $offset)
  function listDataKpmFotoCompleted($id, $limit, $offset)
  {
    $sql = "call sp_listDataKpmByStatus(?, ?, ?)";
    $query = $this->db->query($sql, [$id, $limit, $offset]);
    $res = $query->result();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
    // $this->db->where('kabupaten', $kabupaten);
    // $this->db->where('kecamatan', $kecamatan);
    // $this->db->where('kelurahan', $kelurahan);
    // $this->db->where('status', 3);
    // $this->db->order_by('nama_kep_kel', 'asc');
    // $query = $this->db->get('ms_bansos', $limit, $offset);
    // return $query->result();
  }
  function printQueueModel($id)
  {
    $sql = "call sp_printQueueModel(?)";
    $query = $this->db->query($sql, [$id]);
    $res = $query->row();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function insertImageKpmModel($datas, $id)
  {
    $this->db->set($datas);
    $this->db->where('id', $id);
    $this->db->update('ms_bansos');
    return ($this->db->affected_rows() != 1) ? false : true;
  }

  function insertImageSptjmModel($datas)
  {
    $this->db->insert('tc_bast_detail_photo', $datas);
    return $this->db->insert_id();
  }

  function listSptjmModel($id, $limit, $offset)
  {
    $this->db->where('bast_detail_id', $id);
    $this->db->where('tipe_data', 1);
    $query = $this->db->get('tc_bast_detail_photo', $limit, $offset);
    return $query->result();
  }

  function listBastModel($id, $limit, $offset)
  {
    $this->db->where('bast_detail_id', $id);
    $this->db->where('tipe_data', 2);
    $query = $this->db->get('tc_bast_detail_photo', $limit, $offset);
    return $query->result();
  }

  function driverCheckModel($id)
  {
    $sql = "call sp_driverCheckModel(?)";
    $query = $this->db->query($sql, [$id]);
    $res = $query->row();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function truckCheckModel($id)
  {
    $sql = "call sp_truckCheckModel(?)";
    $query = $this->db->query($sql, [$id]);
    $res = $query->row();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function expeditionCheckModel($id)
  {
    $sql = "call sp_expeditionCheckModel(?)";
    $query = $this->db->query($sql, [$id]);
    $res = $query->row();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function searchQueueModel($param)
  {
    $this->db->where('queue_no', $param);
    $query = $this->db->get('view_queue');
    $res = $query->row();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  // function getListQueueModel($limit, $offset)
  // {
  //   $this->db->where('queue_date', date('Y-m-d'));
  //   $this->db->where('warehouse_id', $wr_id);
  //   $this->db->where('status!=', 0);
  //   $this->db->order_by('created_date', 'desc');
  //   $query = $this->db->get('view_queue', $limit, $offset);
  //   return $query->result();
  // }

  function getListQueueModel($wr_id, $limit, $offset)
  {
    $this->db->where('queue_date', date('Y-m-d'));
    $this->db->where('warehouse_id', $wr_id);
    $this->db->where('status!=', 0);
    $this->db->order_by('created_date', 'desc');
    $query = $this->db->get('view_queue', $limit, $offset);
    return $query->result();
  }
  function getListQueueTotal()
  {
    $sql = 'call sp_getListQueueTotal()';
    $query = $this->db->query($sql);
    $res = $query->result();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  // function getListQueueTotalNew()
  // {
  //   $sql = 'SELECT aa.warehouse_id,aa.code_warehouse,aa.name_warehouse,aa.status_warehouse,COALESCE(aa.stock_5,0)as stock_5,
  //           COALESCE(aa.stock_20,0)as stock_20,COALESCE(aa.stock_25,0)as stock_25,COALESCE(zz.total_truck,0) as total_truck,COALESCE(mm.truck_progress,0) as truck_progress,aa.tanggal,
  //               (COALESCE(zz.total_truck,0) - COALESCE(mm.truck_progress,0)) as antrian_truck
  //               from (

  //               select a.id as warehouse_id,a.code_warehouse,a.name_warehouse,a.status as status_warehouse,COALESCE(sum(bb.qty_5_in),0) as stock_5,COALESCE(sum(bb.qty_20_in),0) as stock_20,COALESCE(sum(bb.qty_25_in),0) as stock_25,date(bb.created_date) as tanggal
  //               from ms_warehouse a left join ((select * from tc_warehouse  where date(created_date) = CURDATE() ) ) bb on  bb.warehouse_id = a.id
  //               GROUP BY a.id) aa

  //               left join

  //               (SELECT * from (
  //                       select warehouse_id,count(truck_id) as total_truck from tc_queue where queue_date = CURDATE() and status != 0   GROUP BY warehouse_id) bb)zz
  //               on zz.warehouse_id = aa.warehouse_id

  //               left JOIN

  //               (SELECT * from (
  //                       select warehouse_id,count(truck_id) as truck_progress from tc_queue  where is_entered = 1 and queue_date = CURDATE() and status != 0 GROUP BY warehouse_id) cc) mm
  //               on mm.warehouse_id = aa.warehouse_id

  //                     ORDER BY aa.status_warehouse desc,aa.name_warehouse asc';
  //   $query = $this->db->query($sql);
  //   return $query->result();
  // }

  function getListQueueTotalNew($wr_id)
  {
    $sql = 'call sp_getListQueueTotalNew(?)';
    $query = $this->db->query($sql, [$wr_id]);
    $res = $query->result();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function filterAntrianTruckModel($wr_id, $param, $value_filter, $limit, $offset)
  {
    $this->db->like($value_filter, $param);
    $this->db->where('warehouse_id', $wr_id);
    $this->db->where('date(created_date)', date('Y-m-d'));
    $this->db->order_by('id', 'desc');
    $query = $this->db->get('view_queue', $limit, $offset);
    return $query->result();
  }

  function cekReQueueModel($id)
  {
    $this->db->where('id', $id);
    $query = $this->db->get('view_queue');
    return $query->row();
  }
  function updateQueueNew($reQueueData, $queue_id)
  {
    $this->db->set($reQueueData);
    $this->db->where('id', $queue_id);
    $this->db->update('tc_queue');
    return ($this->db->affected_rows() != 1) ? false : true;
  }

  function getListRequestQueueModel($limit, $offset)
  {
    $this->db->where('queue_date', date('Y-m-d'));
    $this->db->where('is_entered', 0);
    $query = $this->db->get('view_queue', $limit, $offset);
    return $query->result();
  }

  function listTotalKpmByKelurahan($limit, $offset)
  {
    $sql = 'call sp_listTotalKpmByKelurahan(?, ?)';
    $query = $this->db->query($sql, [$limit, $offset]);
    $res = $query->result();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function listQtyWarehouse($warehouse_id)
  {

    $sql = 'call sp_listQtyWarehouse(?)';

    $query = $this->db->query($sql, [$warehouse_id]);

    $res = $query->result();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function checkQueueModel2($queue)
  {
    $this->db->where('queue_no', $queue);
    $query = $this->db->get('view_queue');
    return $query->result();
  }

  function checkQueueModel1($id)
  {
    $this->db->where('id', $id);
    $query = $this->db->get('view_queue');
    return $query->row();
  }

  function updateQueueNewModel($data, $queue_id)
  {
    $this->db->set($data);
    $this->db->where('id', $queue_id);
    $this->db->update('tc_queue');
    return ($this->db->affected_rows() != 1) ? false : true;
  }

  function listQtyWarehouseObject($param)
  {

    $sql = 'call sp_listQtyWarehouseObject(?)';

    $query = $this->db->query($sql, [$param]);

    $res = $query->row();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  public function cekNoPoliceQueuemodel($no_police, $warehouse_id)
  {
    $this->db->where('no_police', $no_police);
    $this->db->where('warehouse_id', $warehouse_id);
    $this->db->where('is_entered', 0);
    $this->db->where('status', 1);
    $this->db->where('queue_date', date('Y-m-d'));
    $query = $this->db->get('view_queue');
    return $query->result();
  }
  function listBastDriverModel1111($user_id, $limit, $offset)
  {
    $sql = 'call sp_listBastDriverModel1111(?, ?, ?)';
    $query = $this->db->query($sql, [$user_id, $limit, $offset]);
    $res = $query->result();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function listBastDriverModel($user_id, $limit, $offset)
  {
    $sql = "call sp_listBastDriverModel(?, ?, ?)";
    $query = $this->db->query($sql, [$user_id, $limit, $offset]);
    $res = $query->result();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }
  function listBastDriverModelbackup($limit, $offset)
  {
    $query = $this->db->get('tc_bast', $limit, $offset);
    return $query->result();
  }

  function uploadImageBastModel($datas, $bast_id)
  {
    $this->db->set($datas);
    $this->db->where('id', $bast_id);
    $this->db->update('tc_bast');
    return ($this->db->affected_rows() != 1) ? false : true;
  }

  function updateStatusWarehouseModel($datas, $warehouse_id)
  {
    $this->db->set($datas);
    $this->db->where('id', $warehouse_id);
    $this->db->update('ms_warehouse');
    return ($this->db->affected_rows() != 1) ? false : true;
  }

  function checkDataGudangModel($warehouse_id)
  {
    $sql = 'call sp_checkDataGudangModel(?)';
    $query = $this->db->query($sql, [$warehouse_id]);
    $res = $query->row();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function checkAntrianGenap($queue_no)
  {
    $this->db->where('queue_no', $queue_no);
    $query = $this->db->get('tc_queue');
    $res = $query->row();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function getListBastDriverModel($user_id, $limit, $offset)
  {
    $sql = 'SELECT bast.id as bast_detail_id,bast.bast_code as bast_detail,bast.kabupaten,bast.kecamatan,bast.kelurahan,"kampret" as name_arko,belum_terima,sudah_terima FROM (
      SELECT id,bast_code,provinsi,kabupaten,kecamatan,kelurahan FROM tc_bast_kelurahan tbk
      WHERE provinsi in (select distinct b.provinsi
            from ms_arko_child a join ms_arko_area b on a.arko_id = b.arko_id
              where a.user_id=?)
      ORDER BY provinsi,kabupaten,kecamatan,kelurahan ASC) bast
      JOIN (
      SELECT area.provinsi,area.kabupaten,area.kecamatan,area.kelurahan,belum_terima,sudah_terima FROM (select distinct b.provinsi,b.kabupaten,b.kecamatan,b.kelurahan
            from ms_arko_child a join ms_arko_area b on a.arko_id = b.arko_id
              where a.user_id=?) area
      JOIN
      (
      SELECT provinsi,kabupaten,kecamatan,kelurahan,sum(case when status = 0 then 1 else 0 end) as belum_terima,
              sum(case when status = 3 then 1 else 0 end) as sudah_terima
      FROM ms_bansos mb
      WHERE provinsi in (select distinct b.provinsi
            from ms_arko_child a join ms_arko_area b on a.arko_id = b.arko_id
              where a.user_id=?)
      GROUP BY provinsi,kabupaten,kecamatan,kelurahan) kpm
      ON kpm.provinsi = area.provinsi
      AND kpm.kabupaten = area.kabupaten
      AND kpm.kecamatan = area.kecamatan
      AND kpm.kelurahan = area.kelurahan
      ORDER BY area.provinsi,area.kabupaten,area.kecamatan,area.kelurahan ASC) kpm
      ON bast.provinsi = kpm.provinsi
      AND bast.kabupaten = kpm.kabupaten
      AND bast.kecamatan = kpm.kecamatan
      AND bast.kelurahan = kpm.kelurahan
      limit ' . $limit . '
          offset ' . $offset;
    $query = $this->db->query($sql, [$user_id, $user_id, $user_id]);
    return $query->result();
  }

  function getListBastDriverModelFilter($user_id, $limit, $offset, $value, $params)
  {

    $sql = 'SELECT bast_detail_id,bast_detail,kabupaten,kecamatan,kelurahan,no_rw,no_rt,name_arko,belum_terima,sudah_terima from (
          select tt.user_id,bb.* from
          (select * from (
          select a.user_id,a.arko_id,b.kabupaten,b.kecamatan,b.kelurahan
          from ms_arko_child a join ms_arko_area b on a.arko_id = b.arko_id
            where a.user_id=?
          GROUP BY b.kabupaten,b.kecamatan,b.kelurahan)aa)tt
            join
          (select * from (
          SELECT nn.bast_detail_id,nn.bast_detail,nn.kabupaten,nn.kecamatan,nn.kelurahan,nn.no_rw,nn.no_rt,cc.name_arko,mm.belum_terima,coalesce(vv.sudah_terima,0)as sudah_terima from (

        select a.id as bast_detail_id,a.bast_detail,a.kabupaten,a.kecamatan,a.kelurahan,a.no_rw,a.no_rt from tc_bast_detail a)nn

        left join (
        select a.id,a.kabupaten,a.kecamatan,a.kelurahan,a.no_rw,a.no_rt,count(a.id) as belum_terima
                    from ms_bansos a where a.status = 0
                      GROUP BY a.kabupaten,a.kecamatan,a.kelurahan,a.no_rw,a.no_rt) mm
                    on nn.kabupaten = mm.kabupaten and nn.kecamatan = mm.kecamatan and nn.kelurahan = mm.kelurahan and nn.no_rw = mm.no_rw and nn.no_rt = mm.no_rt
        left join (

        select a.id,a.kabupaten,a.kecamatan,a.kelurahan,a.no_rw,a.no_rt,count(a.id) as sudah_terima
                          from ms_bansos a where a.status = 1 GROUP BY a.kabupaten,a.kecamatan,a.kelurahan,a.no_rw,a.no_rt) vv
                  on nn.kabupaten = vv.kabupaten and nn.kecamatan = vv.kecamatan and nn.kelurahan = vv.kelurahan and nn.no_rw = vv.no_rw and nn.no_rt = vv.no_rt
        left join (
        select a.arko_id,a.kabupaten,a.kecamatan,a.kelurahan,b.name_arko from ms_arko_area a join ms_arko b on a.arko_id = b.id) cc
              on nn.kabupaten = cc.kabupaten and nn.kecamatan = cc.kecamatan and nn.kelurahan = cc.kelurahan
        left join (
        select a.code_bast,a.kabupaten,a.kecamatan,a.kelurahan,a.qty,a.status  from tc_bast a where status = 2)ww
              on nn.kabupaten = ww.kabupaten and nn.kecamatan = ww.kecamatan and nn.kelurahan = ww.kelurahan

      where ww.status = 2 )xx) bb on tt.kabupaten = bb.kabupaten and tt.kecamatan = bb.kecamatan and tt.kelurahan = bb.kelurahan ) qw
          where qw.' . $params . ' LIKE ?
          GROUP BY qw.bast_detail_id
      limit ' . $limit . '
          offset ' . $offset;
    $query = $this->db->query($sql, [$user_id, $value . '%']);
    return $query->result();
  }

  function getListBastDriverModelbck($user_id, $limit, $offset)
  {
    $sql = 'SELECT nn.bast_detail_id,nn.bast_detail,nn.kabupaten,nn.kecamatan,nn.kelurahan,nn.no_rw,nn.no_rt,cc.name_arko,mm.belum_terima,coalesce(vv.sudah_terima,0)as sudah_terima from (

          select a.id as bast_detail_id,a.bast_detail,a.kabupaten,a.kecamatan,a.kelurahan,a.no_rw,a.no_rt from tc_bast_detail a)nn

          left join (
          select a.id,a.kabupaten,a.kecamatan,a.kelurahan,a.no_rw,a.no_rt,count(a.id) as belum_terima
                      from ms_bansos a where a.status = 0
                        GROUP BY a.kabupaten,a.kecamatan,a.kelurahan,a.no_rw,a.no_rt) mm
                      on nn.kabupaten = mm.kabupaten and nn.kecamatan = mm.kecamatan and nn.kelurahan = mm.kelurahan and nn.no_rw = mm.no_rw and nn.no_rt = mm.no_rt
          left join (

          select a.id,a.kabupaten,a.kecamatan,a.kelurahan,a.no_rw,a.no_rt,count(a.id) as sudah_terima
                            from ms_bansos a where a.status = 1 GROUP BY a.kabupaten,a.kecamatan,a.kelurahan,a.no_rw,a.no_rt) vv
                    on nn.kabupaten = vv.kabupaten and nn.kecamatan = vv.kecamatan and nn.kelurahan = vv.kelurahan and nn.no_rw = vv.no_rw and nn.no_rt = vv.no_rt
          left join (
          select a.arko_id,a.kabupaten,a.kecamatan,a.kelurahan,b.name_arko from ms_arko_area a join ms_arko b on a.arko_id = b.id) cc
                on nn.kabupaten = cc.kabupaten and nn.kecamatan = cc.kecamatan and nn.kelurahan = cc.kelurahan
					left join (
					select a.code_bast,a.kabupaten,a.kecamatan,a.kelurahan,a.qty,a.status  from tc_bast a where status = 2)ww
								on nn.kabupaten = ww.kabupaten and nn.kecamatan = ww.kecamatan and nn.kelurahan = ww.kelurahan

        where ww.status = 2
          limit ' . $limit . '
          offset ' . $offset;
    $query = $this->db->query($sql, [$user_id]);
    return $query->result();
  }

  function checkTotalQtyWareHouse($warehouse_id)
  {
    $sql = 'call sp_checkTotalQtyWareHouse(?)';
    $query = $this->db->query($sql, [$warehouse_id]);
    $res = $query->result();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }
  function getDetailQueueModel($id)
  {
    $this->db->where('id', $id);
    $query = $this->db->get('view_queue');
    return $query->row();
  }

  function insertMasterWarehouseModel($data)
  {
    $this->db->insert('tc_warehouse', $data);
    return $this->db->insert_id();
  }

  function insertMasterWarehouseModel2($data)
  {
    $this->db->insert('ms_warehouse', $data);
    return $this->db->insert_id();
  }

  function qrCodeBastDriver($qrCode)
  {
    $sql = "call sp_qrCodeBastDriver(?)";
    $query = $this->db->query($sql, [$qrCode]);
    $res = $query->row();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }
  function checkZonasiKorlapModel($user_id)
  {
    $sql = 'call sp_checkZonasiKorlapModel(?)';
    $query = $this->db->query($sql, [$user_id]);
    $res = $query->row();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function checkIdWrModel($id_gdng)
  {
    $this->db->where('id', $id_gdng);
    $query = $this->db->get('ms_warehouse');
    $res = $query->row();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function insertQrCode($data)
  {
    $this->db->insert('tc_back_office', $data);
    return $this->db->insert_id();
  }

  function insertQrCodeDataHo($data)
  {
    $this->db->insert('tc_back_office_ho', $data);
    return $this->db->insert_id();
  }

  function checkDataScanQrCode($code_bast, $hal)
  {
    $sql = 'call sp_checkDataScanQrCode(?, ?)';
    $query = $this->db->query($sql, [$code_bast, $hal]);
    $res = $query->row();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function checkDataScanQrCodeDataHo($code_bast, $hal)
  {
    $this->db->where('bast', $code_bast);
    $this->db->where('page', $hal);
    $query = $this->db->get('tc_back_office_ho');
    return $query->row();
  }

  function listDataBackOfficeModel($limit, $offset, $user_id)
  {
    $this->db->where('create_user', $user_id);
    $this->db->order_by('created_date', 'desc');
    $query = $this->db->get('tc_back_office', $limit, $offset);
    return $query->result();
  }

  function listDataBackOfficeHoNewModel($limit, $offset, $user_id)
  {
    $this->db->where('create_user', $user_id);
    $this->db->order_by('created_date', 'desc');
    $query = $this->db->get('tc_back_office_ho', $limit, $offset);
    return $query->result();
  }

  function cekRoleModelBo($id)
  {
    $this->db->where('id', $id);
    $query = $this->db->get('ms_user');
    return $query->row();
  }

  function listBastRwModel($limit, $offset)
  {
    $sql = 'call sp_listBastRwModel(?, ?)';
    $query = $this->db->query($sql, [$limit, $offset]);
    $res = $query->result();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function listBastRwModelFilter($limit, $offset, $params, $value)
  {

    $sql = 'call sp_listBastRwModelFilter(?, ?, ?, ?)';
    $query = $this->db->query($sql, [$limit, $offset, $params, $value]);
    $res = $query->result();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function dataUntukCompleteModel($id)
  {
    $sql = 'call sp_dataUntukCompleteModel(?)';
    $query = $this->db->query($sql, [$id, $id, $id, $id]);
    $res = $query->row();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function uploadImageSptjmModel($data)
  {
    $this->db->insert('tc_bast_rw_photo', $data);
    return $this->db->insert_id();
  }

  function updateCompleteBastRwModel($data, $id)
  {
    $this->db->set($data);
    $this->db->where('id', $id);
    $this->db->update('tc_bast_rw');
    return ($this->db->affected_rows() != 1) ? false : true;
  }

  function getListBastKelurahanModel($user_id, $limit, $offset)
  {
    $sql = 'call sp_getListBastKelurahanModel(?, ?, ?)';
    $query = $this->db->query($sql, [$user_id, $limit, $offset]);
    $res = $query->result();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;

    // $this->db->order_by('id', 'desc');
    // $query = $this->db->get('tc_bast_kelurahan', $limit, $offset);
    // return $query->result();
  }

  function insertImageKelurahan($data)
  {
    $this->db->insert('tc_bast_kelurahan_photo', $data);
    return $this->db->insert_id();
  }

  function detailBastKelurahanModel($id)
  {
    $sql = "call sp_detailBastKelurahanModel(?, 2)";
    $query = $this->db->query($sql, [$id]);
    $res = $query->row();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
    // $this->db->where('bast_kelurahan_id',$id);
    // $query = $this->db->get('tc_bast_kelurahan_photo');
    // return $query->result();
  }

  function detailBastKelurahanModelSptjm($id)
  {
    $sql = "call sp_detailBastKelurahanModel(?, 3)";
    $query = $this->db->query($sql, [$id]);
    $res = $query->row();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
    // $this->db->where('bast_kelurahan_id',$id);
    // $query = $this->db->get('tc_bast_kelurahan_photo');
    // return $query->result();
  }

  function detailListDocBastDttModel($id)
  {
    $base_url = base_url();
    $sql = "select id,
        CONCAT('".$base_url."', 'assets/upload/image_sptjm_kelurahan/', image) as image,
        CASE 
          when tipe_data = 1 THEN 
            'DOC BAST DTT'
          WHEN  tipe_data = 2 THEN 
            'DOC BAST DTT' 
          WHEN tipe_data = 3 THEN 
            'SPTJM'
          WHEN tipe_data = 4 THEN 
            'DROP POINT'
          when tipe_data = 5 THEN 
            'DIWAKILKAN'
          when tipe_data = 6 THEN 
            'KHUSUS'
          when tipe_data = 7 THEN 
            'KOLEKTIF' 
          ELSE 
            ''
        END as ket_doc,
        CONCAT(description ,' ') as total
      from tc_bast_kelurahan_photo tbkp 
      where tipe_data not in (1,2,4) 
       and bast_kelurahan_id = ".$id;
      $query = $this->db->query($sql);
      return $query->result();

  }
  function ambilDataKelurahan($id)
  {
    $this->db->where('id', $id);
    $query = $this->db->get('tc_bast_kelurahan');
    return $query->row();
  }
  function ambilDataKelurahanBycode($code)
  {
    $this->db->where('bast_code', $code);
    $query = $this->db->get('tc_bast_kelurahan');
    return $query->row();
  }

  function ambilDataKelurahanSptjm($id)
  {
    $sql = "call sp_ambilDataKelurahanSptjm(?)";
    $query = $this->db->query($sql, [$id]);
    $res = $query->row();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
    // $this->db->where('id',$id);
    // $query = $this->db->get('tc_bast_kelurahan');
    // return $query->row();
  }

  function listBastKelurahanModelFilter($limit, $offset, $filter, $value, $user_id)
  {
    $sql = "call sp_listBastKelurahanModelFilter(?, ?, ?, ?, ?)";
    $query = $this->db->query($sql, [$filter, $user_id, $value, $limit, $offset]);
    $res = $query->result();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function listBastKelurahanModelFilter2($limit, $offset, $filter, $value, $user_id)
  {
    $sql = "call sp_listBastPengirimanModelFilter(?, ?, ?, ?, ?)";
    $query = $this->db->query($sql, [$filter, $user_id, $value, $limit, $offset]);
    $res = $query->result();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function updateAntrianCancelModel($id)
  {
    $this->db->set('status', 0);
    $this->db->where('id', $id);
    $this->db->update('tc_queue');
    return ($this->db->affected_rows() != 1) ? false : true;
  }
  // ==== schedule ====
  function listBastTersalur($user_id, $limit, $offset)
  {
    $sql = "call sp_listBastSalur(?, ?, ?)";
    $query = $this->db->query($sql, [$user_id, $limit, $offset]);
    $res = $query->result();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function getArkoIdByUserId($user_id){
    $sql = 'SELECT id
            FROM ms_arko ma 
            WHERE user_id = ?';
    $query = $this->db->query($sql, [$user_id]);
    $res = $query->row();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function listKabupatenSalur($provinsi,$id)
  {
    $sql = "call sp_listkabupatenbyarko(?, ?)";
    $query = $this->db->query($sql, [$provinsi,$id]);
    $res = $query->result();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function listKecamatanSalur($provinsi, $kabupaten,$id)
  {
    $sql = "call sp_listkecamatanbyarko(?, ?, ?)";
    $query = $this->db->query($sql, [$provinsi, $kabupaten,$id]);
    $res = $query->result();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function listKelurahanSalur($provinsi, $kabupaten, $kecamatan,$id)
  {
    $sql = "call sp_listkelurahanbyarko(?, ?, ?, ?)";
    $query = $this->db->query($sql, [$provinsi, $kabupaten, $kecamatan,$id]);
    $res = $query->result();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function listSchedule($arko_id, $provinsi, $kabupaten, $kecamatan, $limit, $offset)
  {
    $sql = "call sp_listSchedule(?, ?, ?, ?, ?, ?)";
    $query = $this->db->query($sql, [$arko_id, $provinsi, $kabupaten, $kecamatan, $limit, $offset]);
    $res = $query->result();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function sisaQTY($provinsi, $kabupaten, $kecamatan, $kelurahan)
  {
    $sql = "call sp_sisaQtyPlan(?, ?, ?, ?)";
    $query = $this->db->query($sql, [$provinsi, $kabupaten, $kecamatan, $kelurahan]);
    $res = $query->result();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function UpdateBastTersalur($id, $qty)
  {
    $sql = "call sp_updateBastSalur(?, ?)";
    $query = $this->db->query($sql, [$id, $qty]);
    $res = $this->db->affected_rows();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return ($res != 1) ? false : true;
  }

  function RemainingDelivery($provinsi, $kabupaten, $kecamatan, $kelurahan){
    $sql = 'SELECT c.provinsi,c.kabupaten,c.kecamatan,c.kelurahan, bst_qty - COALESCE(sum(b.qty_plan), 0) as sisa
            from ms_provinsi_kpm c
            left join (
              select b.provinsi,b.kabupaten,b.kecamatan,b.kelurahan,COALESCE(sum(a.qty_plan), 0) as qty_plan
              from ms_zonasi b
              join tc_schedule a on a.zonasi_id = b.id and a.status = 1
              GROUP BY b.provinsi,b.kabupaten,b.kecamatan,b.kelurahan
            ) b on b.provinsi = c.provinsi
              and b.kabupaten = c.kabupaten
              and b.kecamatan = c.kecamatan
              and b.kelurahan = c.kelurahan
            WHERE c.provinsi = ?
            AND c.kabupaten = ?
            AND c.kecamatan = ?
            AND c.kelurahan = ?
            GROUP BY c.provinsi,c.kabupaten,c.kecamatan,c.kelurahan';
    $query = $this->db->query($sql, [$provinsi, $kabupaten, $kecamatan, $kelurahan]);
    $res = $query->row();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }

  function UpdateSchedule($id, $date, $qty, $arkoid, $status)
  {
    $sql = "call sp_updateschedule(?, ?, ?, ?, ?)";
    $query = $this->db->query($sql, [$id, $date, $qty, $arkoid, $status]);
    $res = $this->db->affected_rows();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return ($res != 1) ? false : true;
  }

  function insertSchedule($provinsi, $kabupaten, $kecamatan, $kelurahan, $date, $qty, $id)
  {
    $sql = "call sp_insertschedule(?, ?, ?, ?, ?, ?, ?)";
    $query = $this->db->query($sql, [$provinsi, $kabupaten, $kecamatan, $kelurahan, $date, $qty, $id]);
    $res = $this->db->affected_rows();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return ($res != 1) ? false : true;
  }

  // ==== end schedule ====

  function listBastDriverSealModel($user_id, $limit, $offset)
  {
    $sql = 'call sp_listBastDriverSealModel(?, ?, ?)';
    $query = $this->db->query($sql, [$user_id,  $limit, $offset]);
    $res = $query->result();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }
  function  filterBastDriverSealModel($user_id, $limit, $offset, $params, $value)
  {
    $sql = 'SELECT id,queue_id,date_shipping,kabupaten,kecamatan,kelurahan,status,code_bast,name_driver,phone_driver,no_police from (
      select tt.user_id,bb.* from
      (select * from (
      select a.user_id,a.arko_id,b.kabupaten,b.kecamatan,b.kelurahan
      from ms_arko_child a join ms_arko_area b on a.arko_id = b.arko_id
        where a.user_id=' . $user_id . '
      GROUP BY b.kabupaten,b.kecamatan,b.kelurahan)aa)tt
        join
      (select * from (
      select a.*,b.name_driver,b.phone_driver,b.no_police from tc_bast a join view_queue b on a.queue_id = b.id where a.status != 0)xx)
      bb on tt.kabupaten = bb.kabupaten and tt.kecamatan = bb.kecamatan and tt.kelurahan = bb.kelurahan ) qw
            where qw.' . $params . ' like ?
            limit ' . $limit . '
              offset ' . $offset;
    $query = $this->db->query($sql, [$value . '%']);
    return $query->result();
  }
  function insertSealNumberBast($data)
  {
    $this->db->insert('tc_bast_seal', $data);
    return $this->db->insert_id();
  }

  function countNotificationModel($user_id)
  {
    $sql = 'SELECT tb.id,code_bast,tb.kelurahan,md.name_driver,mt.no_police FROM tc_bast tb
      JOIN (
        SELECT provinsi,kabupaten,kecamatan,kelurahan
        FROM ms_arko_area maa
        JOIN ms_arko_child mac
        ON maa.arko_id = mac.arko_id
        AND mac.user_id = ?) area
      ON tb.provinsi = area.provinsi
      AND tb.kabupaten = area.kabupaten
      AND tb.kecamatan = area.kecamatan
      AND tb.kelurahan = area.kelurahan
      AND tb.status = 1 AND tb.is_active = 1
      JOIN tc_queue tq
      ON tq.id = tb.queue_id
      JOIN ms_driver md
      ON tq.driver_id = md.id
      JOIN ms_truck mt
      ON tq.truck_id = mt.id';
    $query = $this->db->query($sql, [$user_id]);
    return $query->result();
  }

  function getlistCountNotificationKpm($user_id)
  {
    $sql = 'SELECT mb.nik_ktp,mb.nama_kep_kel,mb.kelurahan,mb.no_rw,mb.no_rt FROM ms_bansos mb
      JOIN (
        SELECT provinsi,kabupaten,kecamatan,kelurahan
        FROM ms_arko_area maa
        JOIN ms_arko_child mac
        ON maa.arko_id = mac.arko_id
        AND mac.user_id = ?) area
      ON mb.provinsi = area.provinsi
      AND mb.kabupaten = area.kabupaten
      AND mb.kecamatan = area.kecamatan
      AND mb.kelurahan = area.kelurahan
      AND mb.status = 2';
    $query = $this->db->query($sql, [$user_id]);
    return $query->result();
  }

  function countKpmFotoUlang($kabupaten, $kecamatan, $kelurahan)
  {
    $this->db->where('status', 2);
    $this->db->where('kabupaten', $kabupaten);
    $this->db->where('kecamatan', $kecamatan);
    $this->db->where('kelurahan', $kelurahan);
    $query = $this->db->get('ms_bansos');
    return $query->result();
  }

  function updateIsActiveNotificationModel($bast_id)
  {
    $this->db->set('is_active', 0);
    $this->db->where('id', $bast_id);
    $this->db->update('tc_bast');
    return ($this->db->affected_rows() != 1) ? false : true;
  }

  function listWarehouseSidebarModel($warehouse_id)
  {
    $sql = "SELECT id as warehouse_id,code_warehouse from ms_warehouse mw
    where parent_id = ? and status = 1
    order by code_warehouse asc";
    $query = $this->db->query($sql, [$warehouse_id]);
    return $query->result();
    // $this->db->select('id as warehouse_id,code_warehouse');
    // $this->db->where('parent_id', $warehouse_id);
    // $this->db->where('status', 1);
    // $query = $this->db->get('ms_warehouse');
    // return $query->result();
  }

  function listDataDriverNasional($limit, $offset, $driver_id)
  {
    $this->db->where('driver_id', $driver_id);
    $this->db->where('is_delivered', 0);
    $query = $this->db->get('view_bast_mtg', $limit, $offset);
    return $query->result();
  }

  function detailDataBastNasionalModel($kabupaten, $kecamatan, $kelurahan)
  {

    $this->db->where('kabupaten', $kabupaten);
    $this->db->where('kecamatan', $kecamatan);
    $this->db->where('kelurahan', $kelurahan);
    $query = $this->db->get('ms_code_bast');
    return $query->row();
  }

  function insertLatLong($data)
  {
    $this->db->insert('tc_coordinate', $data);
    return $this->db->insert_id();
  }

  function checkBastDriverNasional($id)
  {
    $this->db->where('id', $id);
    $query = $this->db->get('tc_bast');
    return $query->row();
  }

  function updateBastDriverDelivered($dt_update, $id)
  {
    $this->db->set($dt_update);
    $this->db->where('id', $id);
    $this->db->update('tc_bast');
    return ($this->db->affected_rows() != 1) ? false : true;
  }


  function checkCoordinateModel($provinsi, $kabupaten, $kecamatan, $kelurahan)
  {
    $this->db->where('provinsi', $provinsi);
    $this->db->where('kabupaten', $kabupaten);
    $this->db->where('kecamatan', $kecamatan);
    $this->db->where('kelurahan', $kelurahan);
    $query = $this->db->get('ms_code_bast');
    return $query->row();
  }

  function cekAreaKorlap($provinsi, $kabupaten, $kecamatan, $kelurahan)
  {
    $this->db->where('provinsi', $provinsi);
    $this->db->where('kabupaten', $kabupaten);
    $this->db->where('kecamatan', $kecamatan);
    $this->db->where('kelurahan', $kelurahan);
    $this->db->where('status', 1);
    $query = $this->db->get('ms_arko_area');
    return $query->row();
  }

  function cekArkoModel($arko)
  {
    $this->db->where('arko_id', $arko);
    $query = $this->db->get('ms_arko_child');
    return $query->result();
  }

  function BastDriverBackOfficeCheck($code_bast)
  {
    $this->db->where('code_bast', $code_bast);
    $query = $this->db->get('tc_bast');
    return $query->row();
  }

  function BastKelurahanBackOfficeCheck($code_bast)
  {
    $this->db->where('bast_code', $code_bast);
    $query = $this->db->get('tc_bast_kelurahan');
    return $query->row();
  }

  function BastRTTBackOfficeCheck($code_bast)
  {
    $this->db->where('bast_code', $code_bast);
    $query = $this->db->get('tc_bast_rtt');
    return $query->row();
  }

  function cekDataImageBastKelurahan($bast_kelurahan_id)
  {
    $this->db->where('bast_kelurahan_id', $bast_kelurahan_id);
    $this->db->where('tipe_data', 2);
    $query = $this->db->get('tc_bast_kelurahan_photo');
    return $query->result();
  }

  function cekDataImageBastKelurahanSptjm($bast_kelurahan_id)
  {
    $this->db->where('bast_kelurahan_id', $bast_kelurahan_id);
    $this->db->where('tipe_data', 3);
    $query = $this->db->get('tc_bast_kelurahan_photo');
    return $query->result();
  }

  function listDropPointModel($limit, $offset, $provinsi, $param)
  {
    $sql = "SELECT DISTINCT tdp.arko_area_id ,maa.provinsi,
            maa.kabupaten,maa.kecamatan,maa.kelurahan
              from tc_drop_point tdp
            join ms_arko_area maa on tdp.arko_area_id = maa.id
            where maa.provinsi = '$provinsi'
              and tdp.status = 1
              and maa.kelurahan like '%$param%'
            limit $limit offset $offset";
    $query = $this->db->query($sql);
    return $query->result();
  }


  function detailDropPointModel($area_id)
  {
    $sql = 'SELECT tdp.id,tdp.arko_area_id ,
            tdp.latitude ,tdp.longitude,maa.provinsi,
            maa.kabupaten,maa.kecamatan,maa.kelurahan
              from tc_drop_point tdp
            join ms_arko_area maa on tdp.arko_area_id = maa.id
            where tdp.arko_area_id = ?
            and tdp.status = 1';
    $query = $this->db->query($sql, [$area_id]);
    return $query->result();
  }

  function checkArkoModel($user)
  {
    $this->db->where('user_id', $user);
    $query = $this->db->get('ms_arko_child');
    return $query->row();
  }

  function listKabupatenDropPointModel($arko)
  {
    $sql = 'SELECT DISTINCT kabupaten as params from ms_arko_area maa
              where arko_id = ?';
    $query = $this->db->query($sql, [$arko]);
    return $query->result();
  }

  function listKecamatanDropPointModel($arko, $kabupaten)
  {
    $sql = 'select DISTINCT kecamatan as params from ms_arko_area maa
            where arko_id = ? and kabupaten = ?';
    $query = $this->db->query($sql, [$arko, $kabupaten]);
    return $query->result();
  }


  function listAreaArkoModel($arko, $kabupaten, $kecamatan)
  {
    $sql = "SELECT id as area_arko_id,provinsi,kabupaten ,kecamatan ,kelurahan from ms_arko_area maa
            where arko_id  = ?
            and kabupaten = ?
              and kecamatan = ?";
    $query = $this->db->query($sql, [$arko, $kabupaten, $kecamatan]);
    return $query->result();
  }

  function insertDropPoint($data)
  {
    $this->db->insert('tc_drop_point', $data);
    return $this->db->insert_id();
  }

  function listTargetApkGudangModel($limit, $offset, $provinsi, $type_send)
  {
    $sql = "SELECT today.*,COALESCE(backdate.back_date,0) as back_date,COALESCE(target_next.next_target,0) as next_target from (
      select provinsi ,kabupaten ,kecamatan ,kelurahan,date_plan ,target_today from (
      select mz.provinsi ,mz.kabupaten ,mz.kecamatan ,mz.kelurahan,mz.date_plan,kp.target_today from ms_zonasi mz
      join
      (
        select zn.provinsi,zn.kabupaten,zn.kecamatan,zn.kelurahan,(zn.kpm - COALESCE(bast.terkirim,0)) as target_today from (
        select provinsi,kabupaten ,kecamatan ,kelurahan ,count(id) as kpm from ms_bansos mb where type_send = '$type_send'
            group by provinsi,kabupaten,kecamatan,kelurahan )zn
            left join
            (select provinsi ,kabupaten ,kecamatan ,kelurahan ,sum(qty) as terkirim from tc_bast where status != 0 and type_send = '$type_send'
              group by provinsi,kabupaten,kecamatan,kelurahan) bast on zn.provinsi = bast.provinsi and zn.kabupaten = bast.kabupaten
                and zn.kecamatan = bast.kecamatan and zn.kelurahan = bast.kelurahan)
            kp on mz.provinsi  = kp.provinsi
              and mz.kabupaten = kp.kabupaten
              and mz.kecamatan = kp.kecamatan
              and mz.kelurahan = kp.kelurahan

              ) aa
              where date_plan = CURDATE()) today
              left join
      (select * from (
      select provinsi ,kabupaten ,kecamatan ,kelurahan,date_plan ,back_date  from (
      select mz.provinsi ,mz.kabupaten ,mz.kecamatan ,mz.kelurahan,mz.date_plan,kp.target_today as back_date from ms_zonasi mz
      join
      (
        select zn.provinsi,zn.kabupaten,zn.kecamatan,zn.kelurahan,(zn.kpm - COALESCE(bast.terkirim,0)) as target_today from (
        select provinsi,kabupaten ,kecamatan ,kelurahan ,count(id) as kpm from ms_bansos mb where type_send = '$type_send'
            group by provinsi,kabupaten,kecamatan,kelurahan )zn
            left join
            (select provinsi ,kabupaten ,kecamatan ,kelurahan ,sum(qty) as terkirim from tc_bast where status != 0 and type_send = '$type_send'
              group by provinsi,kabupaten,kecamatan,kelurahan) bast on zn.provinsi = bast.provinsi and zn.kabupaten = bast.kabupaten
                and zn.kecamatan = bast.kecamatan and zn.kelurahan = bast.kelurahan)
            kp on mz.provinsi  = kp.provinsi
              and mz.kabupaten = kp.kabupaten
              and mz.kecamatan = kp.kecamatan
              and mz.kelurahan = kp.kelurahan

              ) aa
              where date_plan = (DATE_SUB(CURDATE(),INTERVAL 1 DAY)))eee )backdate
              on today.provinsi = backdate.provinsi
              and today.kabupaten = backdate.kabupaten
              and today.kecamatan = backdate.kecamatan
              and today.kelurahan = backdate.kelurahan

          left join
          (select * from (
      select provinsi ,kabupaten ,kecamatan ,kelurahan,date_plan ,next_target from (
      select mz.provinsi ,mz.kabupaten ,mz.kecamatan ,mz.kelurahan,mz.date_plan,kp.target_today as next_target from ms_zonasi mz
      join
      (
        select zn.provinsi,zn.kabupaten,zn.kecamatan,zn.kelurahan,(zn.kpm - COALESCE(bast.terkirim,0)) as target_today from (
        select provinsi,kabupaten ,kecamatan ,kelurahan ,count(id) as kpm from ms_bansos mb where type_send = '$type_send'
            group by provinsi,kabupaten,kecamatan,kelurahan )zn
            left join
            (select provinsi ,kabupaten ,kecamatan ,kelurahan ,sum(qty) as terkirim from tc_bast where status != 0 and type_send = '$type_send'
              group by provinsi,kabupaten,kecamatan,kelurahan) bast on zn.provinsi = bast.provinsi and zn.kabupaten = bast.kabupaten
                and zn.kecamatan = bast.kecamatan and zn.kelurahan = bast.kelurahan)
            kp on mz.provinsi  = kp.provinsi
              and mz.kabupaten = kp.kabupaten
              and mz.kecamatan = kp.kecamatan
              and mz.kelurahan = kp.kelurahan

              ) aa
              where date_plan = (ADDDATE(CURDATE(),INTERVAL 1 DAY)))qqq) target_next
              on today.provinsi = target_next.provinsi
              and today.kabupaten = target_next.kabupaten
              and today.kecamatan = target_next.kecamatan
              and today.kelurahan = target_next.kelurahan

              where today.provinsi = ?
              limit " . $limit . " offset " . $offset;
    $query = $this->db->query($sql, [$provinsi]);
    return $query->result();
  }

  function targetPerHariGudang($provinsi, $type_send)
  {
    $sql = "SELECT target.provinsi,(target.targer_per_hari-realisasi.terkirim)as targer_per_hari,realisasi.terkirim as realisasi from (

        select wq.*,CEIL(wq.target_kpm/aa.parameter) as targer_per,CEIL((wq.target_kpm/aa.parameter)*aa.upper_target) as upper_target,
              (CEIL(wq.target_kpm/aa.parameter)+ CEIL((wq.target_kpm/aa.parameter)*aa.upper_target)) as targer_per_hari from (
            select provinsi,count(*) as target_kpm from ms_bansos mb where type_send = '$type_send'
              group by provinsi ) wq
              join
              (select * from ms_parameter) aa on wq.provinsi = aa.provinsi

              ) target
              join
       (select wq.*,COALESCE(zx.terkirim,0) terkirim from (
              select provinsi from ms_bansos mb where type_send = '$type_send' group by provinsi) wq
              left join
              (select provinsi ,sum(qty) as terkirim from tc_bast where status != 0 and type_send = '$type_send'
              and date_shipping  = CURDATE()) zx
              on wq.provinsi = zx.provinsi) realisasi
              on target.provinsi = realisasi.provinsi
              where target.provinsi = ?";
    $query = $this->db->query($sql, [$provinsi]);
    return $query->row();
  }

  function checkDataDropPointModel($drop)
  {
    $this->db->where('id', $drop);
    $query = $this->db->get('tc_drop_point');
    return $query->row();
  }
  function deleteDropModel($id)
  {
    $this->db->set('status', 0);
    $this->db->where('id', $id);
    $this->db->update('tc_drop_point');
    return ($this->db->affected_rows() != 1) ? false : true;
  }

  function listDoGudangModel($warehouse_id, $limit, $offset, $param)
  {
    $this->db->select('id,no_do,qty,photo');
    $this->db->where('status', 1);
    $this->db->where('warehouse_id', $warehouse_id);
    $this->db->like('no_do', $param);
    $query = $this->db->get('tc_do', $limit, $offset);
    return $query->result();
  }

  function detailDoGudangModel($id)
  {
    $this->db->where('id', $id);
    $query = $this->db->get('tc_do');
    return $query->row();
  }

  function insertDoGudangModel($data)
  {
    $this->db->insert('tc_do', $data);
    return $this->db->insert_id();
  }

  function checkDoGudangModel($no_do)
  {
    $this->db->where('no_do', $no_do);
    $this->db->where('status', 1);
    $query = $this->db->get('tc_do');
    return $query->row();
  }


  function updateDoGudangModel($id, $data)
  {
    $this->db->set($data);
    $this->db->where('id', $id);
    $this->db->update('tc_do');
    return ($this->db->affected_rows() != 1) ? false : true;
  }

  function deleteDoGudangModel($id)
  {
    $this->db->set('status', 0);
    $this->db->where('id', $id);
    $this->db->update('tc_do');
    return ($this->db->affected_rows() != 1) ? false : true;
  }


  // MGR GUDANG LIST DATA
  function getListKabByProv($provinsi, $type_send)
  {
    $sql = "SELECT distinct kabupaten
  FROM ms_zonasi_target
  WHERE provinsi = '$provinsi' AND type_send = $type_send
  ORDER BY kabupaten";
    $query = $this->db->query($sql);
    return $query->result();
  }

  function getListKecByProv($provinsi, $kabupaten, $type_send)
  {
    $sql = "SELECT distinct kecamatan FROM ms_zonasi_target WHERE provinsi = '$provinsi' AND kabupaten = '$kabupaten' AND type_send = $type_send ORDER BY kecamatan";
    $query = $this->db->query($sql);
    return $query->result();
  }

  function getListKelByProv($date, $provinsi, $kabupaten, $kecamatan, $type_send)
  {
    if ($type_send == 1) {
      $type = "bsb_qty";
    } else {
      $type = "bst_qty";
    }


    $sql = "SELECT *
            FROM
            (
              SELECT mzt.id, mzt.kelurahan, (mpk.$type-coalesce(tb.terkirim,0)) AS kpm,mzt.date_plan
              FROM ms_zonasi_target mzt
              JOIN ms_provinsi_kpm mpk ON mzt.provinsi = mpk.provinsi AND mzt.kabupaten = mpk.kabupaten AND mzt.kecamatan = mpk.kecamatan AND mzt.kelurahan = mpk.kelurahan
              LEFT JOIN
              (
                SELECT provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim
                FROM tc_bast tb WHERE status != 0 AND DATE(date_shipping) < DATE('$date')
                GROUP BY provinsi,kabupaten,kecamatan,kelurahan
              ) tb ON tb.provinsi = mpk.provinsi AND tb.kabupaten = mpk.kabupaten AND tb.kecamatan = mpk.kecamatan AND tb.kelurahan = mpk.kelurahan
              WHERE mzt.provinsi = '$provinsi'
                AND mzt.kabupaten = '$kabupaten'
                AND mzt.kecamatan = '$kecamatan'
                AND mzt.type_send = '$type_send'
              GROUP BY mzt.kabupaten, mzt.kecamatan, mzt.kelurahan
            ) as data_list
            WHERE kpm > 0";
    $query = $this->db->query($sql);
    return $query->result();
  }

  function getTotalByZonasi($date, $provinsi, $kabupaten, $kecamatan, $type_send)
  {
    if ($provinsi != "" && $kabupaten == "" && $kecamatan == "") {
      $grupby = 'mzt.provinsi';
    } else if ($provinsi != "" && $kabupaten != "") {
      $grupby = 'mzt.provinsi, mzt.kabupaten';
    } else {
      $grupby = 'mzt.provinsi, mzt.kabupaten, mzt.kecamatan';
    }

    if ($type_send == 1) {
      $type = "bsb_qty";
    } else {
      $type = "bst_qty";
    }

    $sql = "SELECT coalesce(SUM(mpk.$type-coalesce(tb.terkirim,0)),0) AS Total
  FROM ms_zonasi_target mzt
  JOIN ms_provinsi_kpm mpk ON mzt.provinsi = mpk.provinsi AND mzt.kabupaten = mpk.kabupaten AND mzt.kecamatan = mpk.kecamatan AND mzt.kelurahan = mpk.kelurahan
  LEFT JOIN
  (
    SELECT provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim
    FROM tc_bast tb WHERE status != 0 AND DATE(date_shipping) < DATE('$date')
    GROUP BY provinsi,kabupaten,kecamatan,kelurahan
  ) tb ON tb.provinsi = mpk.provinsi AND tb.kabupaten = mpk.kabupaten AND tb.kecamatan = mpk.kecamatan AND tb.kelurahan = mpk.kelurahan
  WHERE mzt.provinsi = '$provinsi'
    AND mzt.kabupaten LIKE '%$kabupaten%'
    AND mzt.kecamatan LIKE '%$kecamatan%'
    AND mzt.type_send = '$type_send'
    AND date(mzt.date_plan) = date('$date')
  GROUP BY $grupby";
    $query = $this->db->query($sql);
    return $query->row();
  }

  function updateZonasi($date, $id, $type_send)
  {
    $this->db->set('date_plan', $date);
    $this->db->where('id', $id);
    $this->db->where('type_send', $type_send);
    $this->db->update('ms_zonasi_target');
    return ($this->db->affected_rows() != 1) ? false : true;
  }

  function cekqrcode_bastpengiriman($code_bast, $provinsi, $params)
  {
    if ($params == 1) {
      $sql = "SELECT * FROM tc_bast where code_bast = '$code_bast' AND provinsi = '$provinsi' AND status = 2 AND verify_pdf != 1";
    } else {
      $sql = "SELECT * FROM tc_bast where code_bast = '$code_bast' AND filename_pdf IS NULL AND provinsi = '$provinsi' AND status = 2 AND verify_pdf != 1";
    }
    $query = $this->db->query($sql);
    return $query->row();
  }

  function cekqrcode_bastkelurahan($code_bast, $provinsi, $params)
  {
    if ($params == 1) {
      $sql = "SELECT * FROM tc_bast_kelurahan where bast_code = '$code_bast' AND provinsi = '$provinsi' AND status = 2 AND verify_pdf != 1";
    } else {
      $sql = "SELECT * FROM tc_bast_kelurahan where bast_code = '$code_bast' AND filename_pdf IS NULL AND provinsi = '$provinsi' AND status = 2 AND verify_pdf != 1";
    }
    $query = $this->db->query($sql);
    return $query->row();
  }

  public function uploadpdf($code_bast, $cek_bast)
  {
    if ($cek_bast > 13) {
      $config['upload_path'] = './assets/upload/pdfbast';
    } else {
      $config['upload_path'] = './assets/upload/pdfbast_kelurahan';
    }

    $config['allowed_types'] = 'pdf';
    $config['remove_spaces'] = TRUE;
    $config['file_name'] = $code_bast . '.pdf';

    $this->load->library('upload', $config);
    if ($this->upload->do_upload('filename_pdf')) {
      $return = array('result' => 'success', 'file' => $this->upload->data(), 'error' => '');
      return $return;
    } else {
      $return = array('result' => 'failed', 'file' => '', 'error' => $this->upload->display_errors());
      return $return;
    }
  }

  function SavePdfBast($id, $data, $cek_bast)
  {
    if ($cek_bast > 13) {
      $this->db->where('id', $id);
      $this->db->update('tc_bast', $data);
    } else {
      $this->db->where('id', $id);
      $this->db->update('tc_bast_kelurahan', $data);
    }
    return ($this->db->affected_rows() != 1) ? false : true;
  }

  function listbastpdf($provinsi, $limit, $offset)
  {
    $sql = "SELECT code_bast, updated_date FROM(
      SELECT bast_code as code_bast, updated_date FROM tc_bast_kelurahan where filename_pdf IS NOT NULL AND provinsi = '$provinsi' AND status = 2
      UNION
      SELECT code_bast, updated_date FROM tc_bast where filename_pdf IS NOT NULL AND provinsi = '$provinsi' AND status = 2) list_bast
      ORDER BY updated_date ASC LIMIT $limit OFFSET $offset";
    $query = $this->db->query($sql);
    return $query->result();
  }

  function listFotoDropPointModel($id)
  {
    $this->db->where('status!=', 0);
    $this->db->where('tipe_data', 4);
    $this->db->where('bast_kelurahan_id', $id);
    $query = $this->db->get('tc_bast_kelurahan_photo');
    return $query->result();
  }

  function insertAddphotoDropPoint($data)
  {
    $this->db->insert('tc_bast_kelurahan_photo', $data);
    return $this->db->insert_id();
  }

  function deletePhotoDropPointModel($id)
  {
    $this->db->set('status', 0);
    $this->db->where('id', $id);
    $this->db->update('tc_bast_kelurahan_photo');
    return ($this->db->affected_rows() != 1) ? false : true;
  }

  function cekInputMaxPaketModel()
  {
    $query = $this->db->get('ms_input_queue');
    return  $query->row();
  }

  function listprovinsi()
  {
    $sql = "SELECT DISTINCT provinsi 
            FROM ms_provinsi_kpm
            ORDER BY provinsi";
    $query = $this->db->query($sql);
    return $query->result();
  }

  function listTrucking($provinsi)
  {
    $sql = "call sp_getListTotalTruckingWarehouse(?)";
    $query = $this->db->query($sql, [$provinsi]);
    $res = $query->result();
    mysqli_next_result($this->db->conn_id);
    $query->free_result();
    return $res;
  }
}
