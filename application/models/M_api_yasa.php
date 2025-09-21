<?php defined('BASEPATH') or exit('No direct script access allowed');

class M_api_yasa extends CI_Model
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

    function listDoModel($limit, $offset, $warehouse, $param)
    {
        $sql = "SELECT aa.*,COALESCE(bb.terkirim,0) as terkirim,(aa.qty-COALESCE(bb.terkirim,0)) as sisa from (
            SELECT id as do_id,do_no,do_date,warehouse_id,status,qty from tc_do td 
                        where status != 0) aa
                left join 
            (select id as bast_id,do_id,SUM(qty) as terkirim from tc_bast tb 
                    where status != 0
                    GROUP BY do_id) bb on aa.do_id = bb.do_id
                    where aa.warehouse_id = " . $warehouse . "
                        and aa.do_date = CURDATE()
                        and aa.do_no like '%$param%'
                        limit " . $limit . " offset " . $offset;
        $query = $this->db->query($sql);
        return $query->result();
    }

    function cekDataDoModel($do_no, $warehouse)
    {
        $sql = "SELECT * from tc_do td 
        where do_no = ?
        and do_date = CURDATE()
        and warehouse_id = ?
        and status != 0";
        $query = $this->db->query($sql, [$do_no, $warehouse]);
        return $query->result();
    }

    function insertDoModel($data)
    {
        $this->db->insert('tc_do', $data);
        return $this->db->insert_id();
    }

    function autoCompleteDoModel($do_no, $warehouse)
    {
        $sql = "SELECT id as do_id,do_no,qty from tc_do td 
                    where do_no like '%$do_no%'
                    and warehouse_id  = ?
                    and do_date = CURDATE()
                    and status != 0";
        $query = $this->db->query($sql, [$warehouse]);
        return $query->result();
    }

    function cekDataWarehousemodel($warehouse)
    {
        $this->db->where('id', $warehouse);
        $query = $this->db->get('ms_warehouse');
        return $query->row();
    }

    function getKabupatenModel($provinsi, $warehouse, $type_send)
    {
        // $sql = "SELECT cc.kabupaten from (
        //     select aa.*,CASE 
        //                         when aa.type_send = 1 then bb.bsb
        //                         when aa.type_send = 2 then bb.bst
        //                         when aa.type_send = 3 then bb.bpnt
        //                         else 0
        //                 END as target
        //         from (
        //             SELECT provinsi,kabupaten,type_send,name_warehouse from ms_zonasi mz
        //                     where name_warehouse LIKE '%$warehouse%'
        //                 group by provinsi,kabupaten,type_send) aa
        //         join
        //             (Select provinsi,kabupaten,sum(bsb_qty) as bsb,sum(bst_qty) as bst,sum(bpnt_qty) as bpnt FROM  ms_provinsi_kpm mpk 
        //                                         group by provinsi,kabupaten ) bb on aa.provinsi = bb.provinsi
        //                                                                         and aa.kabupaten = bb.kabupaten) cc
        // left join 
        //     (SELECT  provinsi,kabupaten,type_send,sum(qty) as terkirim from tc_bast tb 
        //             where status  != 0
        //             GROUP BY provinsi ,kabupaten,type_send ) dd on cc.provinsi = dd.provinsi
        //                                                     and cc.kabupaten = dd.kabupaten
        //                                                     and cc.type_send = dd.type_send
        //                                         where cc.provinsi = ?
        //                                         and cc.type_send = ?
        //                                         and (cc.target-COALESCE(dd.terkirim,0)) > 0";
        $store = "call getKabupatenModel('" . $provinsi . "','" . $warehouse . "'," . $type_send . ")";
        $query = $this->db->query($store);
        return $query->result();
    }

    function getKecamatanModel($provinsi, $kabupaten, $warehouse, $type_send)
    {
        // $sql = "SELECT cc.kecamatan from (
        //     select aa.*,CASE 
        //                         when aa.type_send = 1 then bb.bsb
        //                         when aa.type_send = 2 then bb.bst
        //                         when aa.type_send = 3 then bb.bpnt
        //                         else 0
        //                 END as target
        //         from (
        //             SELECT provinsi,kabupaten,kecamatan,type_send,name_warehouse from ms_zonasi mz
        //                     where name_warehouse LIKE '%$warehouse%'
        //                 group by provinsi,kabupaten,kecamatan,type_send) aa
        //         left join
        //             (Select provinsi,kabupaten,kecamatan,sum(bsb_qty) as bsb,sum(bst_qty) as bst,sum(bpnt_qty) as bpnt FROM  ms_provinsi_kpm mpk 
        //                                         group by provinsi,kabupaten,kecamatan ) bb on aa.provinsi = bb.provinsi
        //                                                                         and aa.kabupaten = bb.kabupaten
        //                                                                         and aa.kecamatan = bb.kecamatan) cc
        // left join 
        //     (SELECT  provinsi,kabupaten,kecamatan,type_send,sum(qty) as terkirim from tc_bast tb 
        //             where status  != 0
        //             GROUP BY provinsi ,kabupaten,kecamatan,type_send ) dd on cc.provinsi = dd.provinsi
        //                                                     and cc.kabupaten = dd.kabupaten
        //                                                     and cc.kecamatan = dd.kecamatan
        //                                                     and cc.type_send = dd.type_send
        //                                         where cc.provinsi = ?
        //                                         and cc.kabupaten = ?
        //                                         and cc.type_send = ?
        //                                         and (cc.target-COALESCE(dd.terkirim,0)) > 0";
        $store = "call getKecamatanModel('" . $provinsi . "','" . $kabupaten . "','" . $warehouse . "'," . $type_send . ")";
        $query = $this->db->query($store);
        return $query->result();
    }

    function getKelurahanModel($provinsi, $kabupaten, $kecamatan, $warehouse, $type_send)
    {
        // $sql = "SELECT cc.provinsi,cc.kabupaten,cc.kecamatan,cc.kelurahan,(cc.target-COALESCE(dd.terkirim,0)) as sisa_kpm from (
        //     select aa.*,CASE 
        //                         when aa.type_send = 1 then bb.bsb
        //                         when aa.type_send = 2 then bb.bst
        //                         when aa.type_send = 3 then bb.bpnt
        //                         else 0
        //                 END as target,bb.id
        //         from (
        //             SELECT provinsi,kabupaten,kecamatan,kelurahan,type_send,name_warehouse from ms_zonasi mz
        //                     where name_warehouse LIKE '%$warehouse%'
        //                 group by provinsi,kabupaten,kecamatan,kelurahan,type_send) aa
        //         left join
        //             (Select id,provinsi,kabupaten,kecamatan,kelurahan,sum(bsb_qty) as bsb,sum(bst_qty) as bst,sum(bpnt_qty) as bpnt FROM  ms_provinsi_kpm mpk 
        //                                         group by provinsi,kabupaten,kecamatan,kelurahan ) bb on aa.provinsi = bb.provinsi
        //                                                                         and aa.kabupaten = bb.kabupaten
        //                                                                         and aa.kecamatan = bb.kecamatan
        //                                                                         and aa.kelurahan = bb.kelurahan) cc
        // left join 
        //     (SELECT  provinsi,kabupaten,kecamatan,kelurahan,type_send,sum(qty) as terkirim from tc_bast tb 
        //             where status  != 0
        //             GROUP BY provinsi ,kabupaten,kecamatan,kelurahan,type_send ) dd on cc.provinsi = dd.provinsi
        //                                                     and cc.kabupaten = dd.kabupaten
        //                                                     and cc.kecamatan = dd.kecamatan
        //                                                     and cc.kelurahan = dd.kelurahan
        //                                                     and cc.type_send = dd.type_send
        //                                         where cc.provinsi = ?
        //                                         and cc.kabupaten = ?
        //                                         and cc.kecamatan = ?
        //                                         and cc.type_send = ?
        //                                         and (cc.target-COALESCE(dd.terkirim,0)) > 0";
        $store = "call getKelurahanModel('" . $provinsi . "','" . $kabupaten . "','" . $kecamatan . "','" . $warehouse . "'," . $type_send . ")";
        $query = $this->db->query($store);
        return $query->result();
    }

    function listBastPengirimanModel($limit, $offset, $warehouse, $params, $value)
    {
        $sql = "SELECT tb.id as bast_id, tb.code_bast,tb.provinsi,tb.kabupaten,tb.kecamatan,tb.kelurahan,tb.qty,tt.warehouse_id,
                    CASE 
                        when type_send = 1 then 'BSB'
                        when type_send  = 2 then 'BST'
                        when type_send  = 3 then 'BPNT'
                        else ' '
                    END as type_send  
                    from tc_bast tb 
                        join tc_tallysheet tt on tb.tallysheet_id = tt.id 
                    where tb.status != 0
                    and tt.warehouse_id = ?
                and " . $params . " like '%" . $value . "%'
                limit " . $limit . " offset " . $offset;
        $query = $this->db->query($sql, [$warehouse]);
        return $query->result();
    }

    function autoCompleteDriverModel($provinsi, $param)
    {
        $sql = "SELECT md.id as driver_id,md.name_driver,md.phone
        from ms_driver md 
        join ms_user mu  on md.create_user = mu.id 
        where mu.provinsi  = ?
        and md.status != 0
        and md.name_driver  LIKE '%$param%'";
        $query = $this->db->query($sql, [$provinsi]);
        return $query->result();
    }

    function autoCompleteTruckModel($provinsi, $no_police)
    {
        $sql = "SELECT mt.id as truck_id,mt.no_police 
        from ms_truck mt 
        join ms_user mu  on mt.create_user = mu.id 
        where mu.provinsi  =  ?
        and mt.no_police  LIKE '%$no_police%'
        and mt.status  != 0";
        $query = $this->db->query($sql, [$provinsi]);
        return $query->result();
    }

    function insertDriverModel($drv)
    {
        $this->db->insert('ms_driver', $drv);
        return $this->db->insert_id();
    }

    function cekDriverModel($id)
    {
        $this->db->where('id', $id);
        $query = $this->db->get('ms_driver');
        return $query->row();
    }

    function insertTruckModel($trk)
    {
        $this->db->insert('ms_truck', $trk);
        return $this->db->insert_id();
    }

    function cekTruckModel($id)
    {
        $this->db->where('id', $id);
        $query = $this->db->get('ms_truck');
        return $query->row();
    }

    function insertTallyModel($telly)
    {
        $this->db->insert('tc_tallysheet', $telly);
        return $this->db->insert_id();
    }

    function updateBansosModel($provinsi, $kabupaten, $kecamatan, $kelurahan, $type_send, $qty, $bast_id)
    {
        $this->db->set('status', 1);
        $this->db->set('bast_id', $bast_id);
        $this->db->where('provinsi', $provinsi);
        $this->db->where('kabupaten', $kabupaten);
        $this->db->where('kecamatan', $kecamatan);
        $this->db->where('kelurahan', $kelurahan);
        $this->db->where('type_send', $type_send);
        $this->db->where('status', 0);
        $this->db->limit($qty);
        $this->db->update('ms_bansos');
        return ($this->db->affected_rows() != 1) ? false : true;
    }


    function totalTodayBsbBstModel($duration, $param, $tier)
    {
        $sql = '';
        if ($duration == 1) {

            if ($tier == 1) {
                //all
                $sql = "SELECT cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                        	case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT 1 as id,aa.provinsi,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan,(bsb_qty+bst_qty) as target from ms_provinsi_kpm mpk 
                                    where (bst_qty != 0 or bst_qty != 0) ) aa 
                        left join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE date_plan = CURDATE() 
                                    and type_send != 3) bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan) cc 
                    join 									
                        (SELECT 1 as id, provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0 
                                    and type_send != 3
                                    and date_shipping = CURDATE()) dd on cc.id = dd.id";
            } elseif ($tier == 2) {
                //provinsi
                $parameter = explode(';', $param);
                $sql = "SELECT cc.target,COALESCE(dd.terkirim,0)as terkirim ,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                        	case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT 1 as id,aa.provinsi,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan,(bsb_qty+bst_qty) as target from ms_provinsi_kpm mpk 
                                    where (bst_qty != 0 or bst_qty != 0)
                                    and provinsi = '$parameter[0]') aa 
                        left join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE date_plan = CURDATE() 
                                    and provinsi = '$parameter[0]'
                                    and type_send != 3) bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan) cc 
                    join 									
                        (SELECT 1 as id, provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0 
                                	and provinsi = '$parameter[0]'
                                    and type_send != 3
                                    and date_shipping = CURDATE()) dd on cc.id = dd.id";
            } elseif ($tier == 3) {
                //kabupaten
                $parameter = explode(';', $param);
                $sql = "SELECT cc.target,COALESCE(dd.terkirim,0)as terkirim ,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                        	case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT 1 as id,aa.provinsi,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan,(bsb_qty+bst_qty) as target from ms_provinsi_kpm mpk 
                                    where (bst_qty != 0 or bst_qty != 0)
                                    and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]') aa 
                        left join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE date_plan = CURDATE() 
                                    and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and type_send != 3) bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan) cc 
                    join 									
                        (SELECT 1 as id, provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0 
                                	and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and type_send != 3
                                    and date_shipping = CURDATE()) dd on cc.id = dd.id";
            } elseif ($tier == 4) {
                //kecamatan
                $parameter = explode(';', $param);
                $sql = "SELECT cc.target,COALESCE(dd.terkirim,0)as terkirim ,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                        	case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT 1 as id,aa.provinsi,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan,(bsb_qty+bst_qty) as target from ms_provinsi_kpm mpk 
                                    where (bst_qty != 0 or bst_qty != 0)
                                    and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and kecamatan = '$parameter[2]') aa 
                        left join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE date_plan = CURDATE() 
                                    and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and kecamatan = '$parameter[2]'
                                    and type_send != 3) bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan) cc 
                    join 									
                        (SELECT 1 as id, provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0 
                                	and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and kecamatan = '$parameter[2]'
                                    and type_send != 3
                                    and date_shipping = CURDATE()) dd on cc.id = dd.id";
            } else {
            }
        } elseif ($duration == 2) {
            if ($tier == 1) {
                //all
                $sql = "SELECT cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                        	case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT 1 as id,aa.provinsi,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan,(bsb_qty+bst_qty) as target from ms_provinsi_kpm mpk 
                                    where (bst_qty != 0 or bst_qty != 0) ) aa 
                        left join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE date_plan BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE() 
                                    and type_send != 3) bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan) cc 
                    join 									
                        (SELECT 1 as id, provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0 
                                    and type_send != 3
                                    and date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE()) dd on cc.id = dd.id";
            } elseif ($tier == 2) {
                //provinsi
                $parameter = explode(';', $param);
                $sql = "SELECT cc.target,COALESCE(dd.terkirim,0)as terkirim ,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                        	case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT 1 as id,aa.provinsi,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan,(bsb_qty+bst_qty) as target from ms_provinsi_kpm mpk 
                                    where (bst_qty != 0 or bst_qty != 0)
                                    and provinsi = '$parameter[0]') aa 
                        left join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE date_plan BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE() 
                                    and provinsi = '$parameter[0]'
                                    and type_send != 3) bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan) cc 
                    join 									
                        (SELECT 1 as id, provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0 
                                	and provinsi = '$parameter[0]'
                                    and type_send != 3
                                    and date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE()) dd on cc.id = dd.id";
            } elseif ($tier == 3) {
                //kabupaten
                $parameter = explode(';', $param);
                $sql = "SELECT cc.target,COALESCE(dd.terkirim,0)as terkirim ,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                        	case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT 1 as id,aa.provinsi,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan,(bsb_qty+bst_qty) as target from ms_provinsi_kpm mpk 
                                    where (bst_qty != 0 or bst_qty != 0)
                                    and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]') aa 
                        left join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE date_plan BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE() 
                                    and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and type_send != 3) bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan) cc 
                    join 									
                        (SELECT 1 as id, provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0 
                                	and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and type_send != 3
                                    and date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE()) dd on cc.id = dd.id";
            } elseif ($tier == 4) {
                //kecamatan
                $parameter = explode(';', $param);
                $sql = "SELECT cc.target,COALESCE(dd.terkirim,0)as terkirim ,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                        	case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT 1 as id,aa.provinsi,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan,(bsb_qty+bst_qty) as target from ms_provinsi_kpm mpk 
                                    where (bst_qty != 0 or bst_qty != 0)
                                    and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and kecamatan = '$parameter[2]') aa 
                        left join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE date_plan BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE() 
                                    and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and kecamatan = '$parameter[2]'
                                    and type_send != 3) bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan) cc 
                    join 									
                        (SELECT 1 as id, provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0 
                                	and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and kecamatan = '$parameter[2]'
                                    and type_send != 3
                                    and date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE()) dd on cc.id = dd.id";
            } else {
            }
        } elseif ($duration == 3) {
            if ($tier == 1) {
                //all
                $sql = "SELECT cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                        	case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT 1 as id,aa.provinsi,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan,(bsb_qty+bst_qty) as target from ms_provinsi_kpm mpk 
                                    where (bst_qty != 0 or bst_qty != 0) ) aa 
                        left join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE type_send != 3) bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan) cc 
                    join 									
                        (SELECT 1 as id, provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0 
                                    and type_send != 3) dd on cc.id = dd.id";
            } elseif ($tier == 2) {
                //provinsi
                $parameter = explode(';', $param);
                $sql = "SELECT cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                 FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                             case
                                  when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                                  when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                                  when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                                   else ''
                              end as warna from (
                     SELECT 1 as id,aa.provinsi,sum(aa.target) as target from (
                     SELECT  provinsi,kabupaten,kecamatan,kelurahan,(bsb_qty+bst_qty) as target from ms_provinsi_kpm mpk 
                                     where (bst_qty != 0 or bst_qty != 0)
                                     and provinsi= '$parameter[0]' ) aa 
                         left join
                         (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                     WHERE type_send != 3
                                     and provinsi = '$parameter[0]') bb on aa.provinsi = bb.provinsi
                                                         and aa.kabupaten = bb.kabupaten
                                                         and aa.kecamatan = bb.kecamatan
                                                         and aa.kelurahan = bb.kelurahan) cc 
                     join 									
                         (SELECT 1 as id, provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                 where status  != 0 
                                     and type_send != 3
                                     and provinsi = '$parameter[0]') dd on cc.id = dd.id";
            } elseif ($tier == 3) {
                //kabupaten
                $parameter = explode(';', $param);
                $sql = "SELECT cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                 FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                             case
                                  when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                                  when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                                  when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                                   else ''
                              end as warna from (
                     SELECT 1 as id,aa.provinsi,sum(aa.target) as target from (
                     SELECT  provinsi,kabupaten,kecamatan,kelurahan,(bsb_qty+bst_qty) as target from ms_provinsi_kpm mpk 
                                     where (bst_qty != 0 or bst_qty != 0)
                                     and provinsi = '$parameter[0]'
                                     and kabupaten = '$parameter[1]') aa 
                         left join
                         (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                     WHERE type_send != 3
                                     and provinsi = '$parameter[0]'
                                     and kabupaten = '$parameter[1]') bb on aa.provinsi = bb.provinsi
                                                         and aa.kabupaten = bb.kabupaten
                                                         and aa.kecamatan = bb.kecamatan
                                                         and aa.kelurahan = bb.kelurahan) cc 
                     join 									
                         (SELECT 1 as id, provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                 where status  != 0 
                                     and type_send != 3
                                     and provinsi = '$parameter[0]'
                                     and kabupaten = '$parameter[1]') dd on cc.id = dd.id";
            } elseif ($tier == 4) {
                //kabupaten
                $parameter = explode(';', $param);
                $sql = "SELECT cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                 FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                             case
                                  when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                                  when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                                  when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                                   else ''
                              end as warna from (
                     SELECT 1 as id,aa.provinsi,sum(aa.target) as target from (
                     SELECT  provinsi,kabupaten,kecamatan,kelurahan,(bsb_qty+bst_qty) as target from ms_provinsi_kpm mpk 
                                     where (bst_qty != 0 or bst_qty != 0) 
                                     and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and kecamatan = '$parameter[2]') aa 
                         left join
                         (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                     WHERE type_send != 3
                                     and provinsi = '$parameter[0]'
                                     and kabupaten = '$parameter[1]'
                                     and kecamatan = '$parameter[2]') bb on aa.provinsi = bb.provinsi
                                                         and aa.kabupaten = bb.kabupaten
                                                         and aa.kecamatan = bb.kecamatan
                                                         and aa.kelurahan = bb.kelurahan) cc 
                     join 									
                         (SELECT 1 as id, provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                 where status  != 0 
                                     and type_send != 3
                                     and provinsi = '$parameter[0]'
                                     and kabupaten = '$parameter[1]'
                                     and kecamatan = '$parameter[2]') dd on cc.id = dd.id";
            } else {
            }
        } else {
            $sql = "";
        }

        $query = $this->db->query($sql);
        return $query->row();
    }

    function lastUpdatBsbBstModel($duration, $param, $tier)
    {
        $sql = "";
        if ($duration == 1) {
            if ($tier == 1) {
                //all
                $sql = "SELECT DATE_FORMAT(created_date,'%d %M %Y') as tanggal,DATE_FORMAT(created_date,'%H:%i') as jam from tc_bast tb 
                where status != 0
                and type_send  != 3
                and date_shipping = CURDATE() 
                ORDER BY created_date DESC 
                limit 1";
            } elseif ($tier == 2) {
                //provinsi
                $parameter = explode(';', $param);
                $sql = "SELECT DATE_FORMAT(created_date,'%d %M %Y') as tanggal,DATE_FORMAT(created_date,'%H:%i') as jam from tc_bast tb 
                where status != 0
                and type_send  != 3
                and date_shipping = CURDATE() 
                and provinsi = '$parameter[0]'
                ORDER BY created_date DESC 
                limit 1";
            } elseif ($tier == 3) {
                //kabupaten
                $parameter = explode(';', $param);
                $sql = "SELECT DATE_FORMAT(created_date,'%d %M %Y') as tanggal,DATE_FORMAT(created_date,'%H:%i') as jam from tc_bast tb 
                where status != 0
                and type_send  != 3
                and date_shipping = CURDATE() 
                and provinsi = '$parameter[0]'
                and kabupaten = '$parameter[1]'
                ORDER BY created_date DESC 
                limit 1";
            } elseif ($tier == 4) {
                //kecamatan
                $parameter = explode(';', $param);
                $sql = "SELECT DATE_FORMAT(created_date,'%d %M %Y') as tanggal,DATE_FORMAT(created_date,'%H:%i') as jam from tc_bast tb 
                where status != 0
                and type_send  != 3
                and date_shipping = CURDATE() 
                and provinsi = '$parameter[0]'
                and kabupaten = '$parameter[1]'
                and kecamatan = '$parameter[2]'
                ORDER BY created_date DESC 
                limit 1";
            } else {
            }
        } elseif ($duration == 2) {
            if ($tier == 1) {
                //all
                $sql = "SELECT DATE_FORMAT(created_date,'%d %M %Y') as tanggal,DATE_FORMAT(created_date,'%H:%i') as jam from tc_bast tb 
                where status != 0
                and type_send  != 3
                and date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE() 
                ORDER BY created_date DESC 
                limit 1";
            } elseif ($tier == 2) {
                //provinsi
                $parameter = explode(';', $param);
                $sql = "SELECT DATE_FORMAT(created_date,'%d %M %Y') as tanggal,DATE_FORMAT(created_date,'%H:%i') as jam from tc_bast tb 
                where status != 0
                and type_send  != 3
                and date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE() 
                and provinsi = '$parameter[0]'
                ORDER BY created_date DESC 
                limit 1";
            } elseif ($tier == 3) {
                //kabupaten
                $parameter = explode(';', $param);
                $sql = "SELECT DATE_FORMAT(created_date,'%d %M %Y') as tanggal,DATE_FORMAT(created_date,'%H:%i') as jam from tc_bast tb 
                where status != 0
                and type_send  != 3
                and date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE() 
                and provinsi = '$parameter[0]'
                and kabupaten = '$parameter[1]'
                ORDER BY created_date DESC 
                limit 1";
            } elseif ($tier == 4) {
                //kecamatan
                $parameter = explode(';', $param);
                $sql = "SELECT DATE_FORMAT(created_date,'%d %M %Y') as tanggal,DATE_FORMAT(created_date,'%H:%i') as jam from tc_bast tb 
                where status != 0
                and type_send  != 3
                and date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE()
                and provinsi = '$parameter[0]'
                and kabupaten = '$parameter[1]'
                and kecamatan = '$parameter[2]'
                ORDER BY created_date DESC 
                limit 1";
            } else {
            }
        } elseif ($duration == 3) {
            if ($tier == 1) {
                //all
                $sql = "SELECT DATE_FORMAT(created_date,'%d %M %Y') as tanggal,DATE_FORMAT(created_date,'%H:%i') as jam from tc_bast tb 
                where status != 0
                and type_send  != 3
                ORDER BY created_date DESC 
                limit 1";
            } elseif ($tier == 2) {
                //provinsi
                $parameter = explode(';', $param);
                $sql = "SELECT DATE_FORMAT(created_date,'%d %M %Y') as tanggal,DATE_FORMAT(created_date,'%H:%i') as jam from tc_bast tb 
                where status != 0
                and type_send  != 3
                and provinsi = '$parameter[0]'
                ORDER BY created_date DESC 
                limit 1";
            } elseif ($tier == 3) {
                //kabupaten
                $parameter = explode(';', $param);
                $sql = "SELECT DATE_FORMAT(created_date,'%d %M %Y') as tanggal,DATE_FORMAT(created_date,'%H:%i') as jam from tc_bast tb 
                where status != 0
                and type_send  != 3
                and provinsi = '$parameter[0]'
                and kabupaten = '$parameter[1]'
                ORDER BY created_date DESC 
                limit 1";
            } elseif ($tier == 4) {
                //kecamatan
                $parameter = explode(';', $param);
                $sql = "SELECT DATE_FORMAT(created_date,'%d %M %Y') as tanggal,DATE_FORMAT(created_date,'%H:%i') as jam from tc_bast tb 
                where status != 0
                and type_send  != 3
                and provinsi = '$parameter[0]'
                and kabupaten = '$parameter[1]'
                and kecamatan = '$parameter[2]'
                ORDER BY created_date DESC 
                limit 1";
            } else {
            }
        } else {
        }

        $query = $this->db->query($sql);
        return $query->row();
    }

    function listDataProvinsinTodayBsbBst($duration, $param, $tier)
    {

        $sql = "";
        if ($duration == 1) {

            if ($tier == 1) {
                //all
                $sql = " SELECT cc.provinsi as location,cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT aa.provinsi,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan,(bsb_qty+bst_qty) as target from ms_provinsi_kpm mpk 
                                    where (bst_qty != 0 or bst_qty != 0) ) aa 
                        left  join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE date_plan = CURDATE() 
                                    and type_send != 3) bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan
                                                    group by aa.provinsi) cc
                    left join								
                   (SELECT provinsi,kabupaten,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0
                                and type_send != 3
                                and date_shipping = CURDATE()
                                GROUP BY provinsi ) dd on cc.provinsi = dd.provinsi";
            } else if ($tier == 2) {
                //provinsi
                $parameter = explode(';', $param);

                $sql = "SELECT cc.kabupaten as location,cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna  from (
                    SELECT aa.provinsi,aa.kabupaten,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan,(bsb_qty+bst_qty) as target from ms_provinsi_kpm mpk 
                                    where (bst_qty != 0 or bst_qty != 0)
                                    		and provinsi = '$parameter[0]') aa 
                        left  join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE date_plan = CURDATE()
                                    and provinsi  = '$parameter[0]'
                                    and type_send != 3) bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan
                                                    group by aa.provinsi,aa.kabupaten) cc
                    left join								
                   (SELECT provinsi,kabupaten,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0
                                and type_send != 3
                                and date_shipping = CURDATE()
                                and provinsi = '$parameter[0]'
                                GROUP BY provinsi,kabupaten ) dd on cc.provinsi = dd.provinsi
                                									and cc.kabupaten = dd.kabupaten";
            } elseif ($tier == 3) {
                //kabupaten
                $parameter = explode(';', $param);

                $sql = "SELECT cc.kecamatan as location,cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa ,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT aa.provinsi,aa.kabupaten,aa.kecamatan,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan,(bsb_qty+bst_qty) as target from ms_provinsi_kpm mpk 
                                    where (bst_qty != 0 or bst_qty != 0)
                                    		and provinsi = '$parameter[0]'
                                            and kabupaten = '$parameter[1]') aa 
                        left  join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE provinsi  = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and date_plan = CURDATE()
                                    and type_send != 3) bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan
                                                    group by aa.provinsi,aa.kabupaten,aa.kecamatan) cc
                    left join								
                   (SELECT provinsi,kabupaten,kecamatan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0
                                and type_send != 3
                                and date_shipping = CURDATE()
                                and provinsi = '$parameter[0]'
                                and kabupaten = '$parameter[1]'
                                GROUP BY provinsi,kabupaten,kecamatan ) dd on cc.provinsi = dd.provinsi
                                									and cc.kabupaten = dd.kabupaten
                                									and cc.kecamatan = dd.kecamatan";
            } elseif ($tier == 4) {
                //kecamatan
                $parameter = explode(';', $param);

                $sql = "SELECT cc.kelurahan as location,cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna  from (
                    SELECT aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan,(bsb_qty+bst_qty) as target from ms_provinsi_kpm mpk 
                                    where (bst_qty != 0 or bst_qty != 0)
                                    		and provinsi = '$parameter[0]'
                                            and kabupaten = '$parameter[1]'
                                            and kecamatan = '$parameter[2]') aa 
                        left  join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE provinsi  = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and kecamatan = '$parameter[2]'
                                    and date_plan = CURDATE()
                                    and type_send != 3) bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan
                                                    group by aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan) cc
                    left join								
                   (SELECT provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0
                                and type_send != 3
                                and date_shipping = CURDATE()
                                and provinsi = '$parameter[0]'
                                and kabupaten = '$parameter[1]'
                                and kecamatan = '$parameter[2]'
                                GROUP BY provinsi,kabupaten,kecamatan,kelurahan ) dd on cc.provinsi = dd.provinsi
                                									and cc.kabupaten = dd.kabupaten
                                									and cc.kecamatan = dd.kecamatan
                                                                    and cc.kelurahan = dd.kelurahan";
            } else {
                var_dump($tier);
                exit;
            }
        } elseif ($duration == 2) {
            if ($tier == 1) {
                //all
                $sql = " SELECT cc.provinsi as location,cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT aa.provinsi,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan,(bsb_qty+bst_qty) as target from ms_provinsi_kpm mpk 
                                    where (bst_qty != 0 or bst_qty != 0) ) aa 
                        left  join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE date_plan BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE() 
                                    and type_send != 3) bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan
                                                    group by aa.provinsi) cc
                    left join								
                   (SELECT provinsi,kabupaten,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0
                                and type_send != 3
                                and date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE()
                                GROUP BY provinsi ) dd on cc.provinsi = dd.provinsi";
            } elseif ($tier == 2) {
                //provinsi
                $parameter = explode(';', $param);

                $sql = "SELECT cc.kabupaten as location,cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna  from (
                    SELECT aa.provinsi,aa.kabupaten,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan,(bsb_qty+bst_qty) as target from ms_provinsi_kpm mpk 
                                    where (bst_qty != 0 or bst_qty != 0)
                                    		and provinsi = '$parameter[0]') aa 
                        left  join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE date_plan BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE()
                                    and provinsi  = '$parameter[0]'
                                    and type_send != 3) bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan
                                                    group by aa.provinsi,aa.kabupaten) cc
                    left join								
                   (SELECT provinsi,kabupaten,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0
                                and type_send != 3
                                and date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE()
                                and provinsi = '$parameter[0]'
                                GROUP BY provinsi,kabupaten ) dd on cc.provinsi = dd.provinsi
                                									and cc.kabupaten = dd.kabupaten";
            } elseif ($tier == 3) {
                //kabupaten
                $parameter = explode(';', $param);

                $sql = "SELECT cc.kecamatan as location,cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa ,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT aa.provinsi,aa.kabupaten,aa.kecamatan,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan,(bsb_qty+bst_qty) as target from ms_provinsi_kpm mpk 
                                    where (bst_qty != 0 or bst_qty != 0)
                                    		and provinsi = '$parameter[0]'
                                            and kabupaten = '$parameter[1]') aa 
                        left  join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE provinsi  = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and date_plan BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE()
                                    and type_send != 3) bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan
                                                    group by aa.provinsi,aa.kabupaten,aa.kecamatan) cc
                    left join								
                   (SELECT provinsi,kabupaten,kecamatan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0
                                and type_send != 3
                                and date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE()
                                and provinsi = '$parameter[0]'
                                and kabupaten = '$parameter[1]'
                                GROUP BY provinsi,kabupaten,kecamatan ) dd on cc.provinsi = dd.provinsi
                                									and cc.kabupaten = dd.kabupaten
                                									and cc.kecamatan = dd.kecamatan";
            } elseif ($tier == 4) {
                //kecamatan
                $parameter = explode(';', $param);

                $sql = "SELECT cc.kelurahan as location,cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna  from (
                    SELECT aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan,(bsb_qty+bst_qty) as target from ms_provinsi_kpm mpk 
                                    where (bst_qty != 0 or bst_qty != 0)
                                    		and provinsi = '$parameter[0]'
                                            and kabupaten = '$parameter[1]'
                                            and kecamatan = '$parameter[2]') aa 
                        left  join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE provinsi  = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and kecamatan = '$parameter[2]'
                                    and date_plan BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE()
                                    and type_send != 3) bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan
                                                    group by aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan) cc
                    left join								
                   (SELECT provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0
                                and type_send != 3
                                and date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE()
                                and provinsi = '$parameter[0]'
                                and kabupaten = '$parameter[1]'
                                and kecamatan = '$parameter[2]'
                                GROUP BY provinsi,kabupaten,kecamatan,kelurahan ) dd on cc.provinsi = dd.provinsi
                                									and cc.kabupaten = dd.kabupaten
                                									and cc.kecamatan = dd.kecamatan
                                                                    and cc.kelurahan = dd.kelurahan";
            } else {
            }
        } elseif ($duration == 3) {
            if ($tier == 1) {
                //all
                $sql = " SELECT cc.provinsi as location,cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT aa.provinsi,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan,(bsb_qty+bst_qty) as target from ms_provinsi_kpm mpk 
                                    where (bst_qty != 0 or bst_qty != 0) ) aa 
                        left  join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE type_send != 3) bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan
                                                    group by aa.provinsi) cc
                    left join								
                   (SELECT provinsi,kabupaten,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0
                                and type_send != 3
                                GROUP BY provinsi ) dd on cc.provinsi = dd.provinsi";
            } elseif ($tier == 2) {
                //kabupaten
                $parameter = explode(';', $param);
                $sql = " SELECT cc.kabupaten as location,cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT aa.provinsi,aa.kabupaten,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan,(bsb_qty+bst_qty) as target from ms_provinsi_kpm mpk 
                                    where (bst_qty != 0 or bst_qty != 0)
                                    and provinsi = '$parameter[0]' ) aa 
                        left  join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE type_send != 3
                                    and provinsi = '$parameter[0]'
                                    ) bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan
                                                    group by aa.provinsi,aa.kabupaten) cc
                    left join								
                   (SELECT provinsi,kabupaten,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0
                                and type_send != 3
                                and provinsi = '$parameter[0]'
                                GROUP BY provinsi,kabupaten ) dd on cc.provinsi = dd.provinsi
                                					and cc.kabupaten = dd.kabupaten";
            } elseif ($tier == 3) {
                //kabupaten
                $parameter = explode(';', $param);
                $sql = "SELECT cc.kecamatan as location,cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT aa.provinsi,aa.kabupaten,aa.kecamatan,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan,(bsb_qty+bst_qty) as target from ms_provinsi_kpm mpk 
                                    where (bst_qty != 0 or bst_qty != 0) 
                                    and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]') aa 
                        left  join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE type_send != 3
                                    and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    ) bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan
                                                    group by aa.provinsi,aa.kabupaten,aa.kecamatan) cc
                    left join								
                   (SELECT provinsi,kabupaten,kecamatan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0
                                and type_send != 3
                                and provinsi = '$parameter[0]'
                                and kabupaten = '$parameter[1]'
                                GROUP BY provinsi,kabupaten,kecamatan ) dd on cc.provinsi = dd.provinsi
                                					and cc.kabupaten = dd.kabupaten
                                					and cc.kecamatan = dd.kecamatan";
            } elseif ($tier == 4) {
                //kecamatan
                $parameter = explode(';', $param);
                $sql = " SELECT cc.kelurahan as location,cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan,(bsb_qty+bst_qty) as target from ms_provinsi_kpm mpk 
                                    where (bst_qty != 0 or bst_qty != 0)
                                    and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and kecamatan = '$parameter[2]') aa 
                        left  join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE type_send != 3
                                    and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and kecamatan = '$parameter[2]'
                                    ) bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan
                                                    group by aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan) cc
                    left join								
                   (SELECT provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0
                                and type_send != 3
                                and provinsi = '$parameter[0]'
                                and kabupaten = '$parameter[1]'
                                and kecamatan = '$parameter[2]'
                                GROUP BY provinsi,kabupaten,kecamatan,kelurahan ) dd on cc.provinsi = dd.provinsi
                                					and cc.kabupaten = dd.kabupaten
                                					and cc.kecamatan = dd.kecamatan
                                					and cc.kelurahan = dd.kelurahan";
            } else {
            }
        } else {
            $sql = " ";
        }

        $query = $this->db->query($sql);
        return $query->result();
    }


    function grafikBsbBstModel($duration, $param, $tier)
    {
        $sql = " ";
        if ($duration == 1) {
            if ($tier == 1) {
                //all
                $sql = "SELECT CONCAT(hours.jam,':00') as x,COALESCE (SUM(tb.pengiriman),0) as y 
                FROM (
                    SELECT 0 as jam
                    UNION SELECT 1
                    UNION SELECT 2
                    UNION SELECT 3
                    UNION SELECT 4
                    UNION SELECT 5
                    UNION SELECT 6
                    UNION SELECT 7
                    UNION SELECT 8
                    UNION SELECT 9
                    UNION SELECT 10
                    UNION SELECT 11
                    UNION SELECT 12
                    UNION SELECT 13
                    UNION SELECT 14
                    UNION SELECT 15
                    UNION SELECT 16
                    UNION SELECT 17
                    UNION SELECT 18
                    UNION SELECT 19
                    UNION SELECT 20
                    UNION SELECT 21
                    UNION SELECT 22
                    UNION SELECT 23
                ) hours
                LEFT JOIN (
                    SELECT date_shipping as tanggal,HOUR(created_date) as jam,SUM(QTY) as pengiriman 
                    FROM tc_bast
                    WHERE date_shipping = CURDATE() 
                    AND status != 0
                    AND type_send != 3
                    GROUP by date_shipping,HOUR(created_date)
                    ORDER BY 1,2
                ) tb
                ON hours.jam >= tb.jam
                GROUP BY hours.jam
                HAVING hours.jam BETWEEN min(tb.jam) and max(tb.jam)
                ORDER BY hours.jam";
            } elseif ($tier == 2) {
                //provinsi
                $parameter = explode(';', $param);
                $sql = "SELECT CONCAT(hours.jam,':00') as x,COALESCE (SUM(tb.pengiriman),0) as y 
                FROM (
                    SELECT 0 as jam
                    UNION SELECT 1
                    UNION SELECT 2
                    UNION SELECT 3
                    UNION SELECT 4
                    UNION SELECT 5
                    UNION SELECT 6
                    UNION SELECT 7
                    UNION SELECT 8
                    UNION SELECT 9
                    UNION SELECT 10
                    UNION SELECT 11
                    UNION SELECT 12
                    UNION SELECT 13
                    UNION SELECT 14
                    UNION SELECT 15
                    UNION SELECT 16
                    UNION SELECT 17
                    UNION SELECT 18
                    UNION SELECT 19
                    UNION SELECT 20
                    UNION SELECT 21
                    UNION SELECT 22
                    UNION SELECT 23
                ) hours
                LEFT JOIN (
                    SELECT date_shipping as tanggal,HOUR(created_date) as jam,SUM(QTY) as pengiriman 
                    FROM tc_bast
                    WHERE date_shipping = CURDATE() 
                    and provinsi = '$parameter[0]'
                    AND status != 0
                    AND type_send != 3
                    GROUP by date_shipping,HOUR(created_date)
                    ORDER BY 1,2
                ) tb
                ON hours.jam >= tb.jam
                GROUP BY hours.jam
                HAVING hours.jam BETWEEN min(tb.jam) and max(tb.jam)
                ORDER BY hours.jam";
            } elseif ($tier == 3) {
                //kabupaten
                $parameter = explode(';', $param);
                $sql = "SELECT CONCAT(hours.jam,':00') as x,COALESCE (SUM(tb.pengiriman),0) as y 
                FROM (
                    SELECT 0 as jam
                    UNION SELECT 1
                    UNION SELECT 2
                    UNION SELECT 3
                    UNION SELECT 4
                    UNION SELECT 5
                    UNION SELECT 6
                    UNION SELECT 7
                    UNION SELECT 8
                    UNION SELECT 9
                    UNION SELECT 10
                    UNION SELECT 11
                    UNION SELECT 12
                    UNION SELECT 13
                    UNION SELECT 14
                    UNION SELECT 15
                    UNION SELECT 16
                    UNION SELECT 17
                    UNION SELECT 18
                    UNION SELECT 19
                    UNION SELECT 20
                    UNION SELECT 21
                    UNION SELECT 22
                    UNION SELECT 23
                ) hours
                LEFT JOIN (
                    SELECT date_shipping as tanggal,HOUR(created_date) as jam,SUM(QTY) as pengiriman 
                    FROM tc_bast
                    WHERE date_shipping = CURDATE() 
                    and provinsi = '$parameter[0]'
                    and kabupaten = '$parameter[1]'
                    AND status != 0
                    AND type_send != 3
                    GROUP by date_shipping,HOUR(created_date)
                    ORDER BY 1,2
                ) tb
                ON hours.jam >= tb.jam
                GROUP BY hours.jam
                HAVING hours.jam BETWEEN min(tb.jam) and max(tb.jam)
                ORDER BY hours.jam";
            } elseif ($tier == 4) {
                //kecamatan
                $parameter = explode(';', $param);
                $sql = "SELECT CONCAT(hours.jam,':00') as x,COALESCE (SUM(tb.pengiriman),0) as y 
                FROM (
                    SELECT 0 as jam
                    UNION SELECT 1
                    UNION SELECT 2
                    UNION SELECT 3
                    UNION SELECT 4
                    UNION SELECT 5
                    UNION SELECT 6
                    UNION SELECT 7
                    UNION SELECT 8
                    UNION SELECT 9
                    UNION SELECT 10
                    UNION SELECT 11
                    UNION SELECT 12
                    UNION SELECT 13
                    UNION SELECT 14
                    UNION SELECT 15
                    UNION SELECT 16
                    UNION SELECT 17
                    UNION SELECT 18
                    UNION SELECT 19
                    UNION SELECT 20
                    UNION SELECT 21
                    UNION SELECT 22
                    UNION SELECT 23
                ) hours
                LEFT JOIN (
                    SELECT date_shipping as tanggal,HOUR(created_date) as jam,SUM(QTY) as pengiriman 
                    FROM tc_bast
                    WHERE date_shipping = CURDATE() 
                    and provinsi = '$parameter[0]'
                    and kabupaten = '$parameter[1]'
                    and kecamatan = '$parameter[2]'
                    AND status != 0
                    AND type_send != 3
                    GROUP by date_shipping,HOUR(created_date)
                    ORDER BY 1,2
                ) tb
                ON hours.jam >= tb.jam
                GROUP BY hours.jam
                HAVING hours.jam BETWEEN min(tb.jam) and max(tb.jam)
                ORDER BY hours.jam";
            } else {
            }
        } elseif ($duration == 2) {
            if ($tier == 1) {
                //all
                $sql = "SELECT aa.tanggal as x,COALESCE (aa.pengiriman,0) as y from(
                    SELECT DATE_FORMAT( date_shipping,'%d') as tanggal,HOUR(created_date) as jam,SUM(QTY) as pengiriman 
                        FROM tc_bast
                        WHERE date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE() 
                        AND status != 0
                        AND type_send != 3
                        GROUP by date_shipping
                        ORDER BY 1,2) aa";
            } elseif ($tier == 2) {
                //provinsi
                $parameter = explode(';', $param);
                $sql = "SELECT aa.tanggal as x,COALESCE (aa.pengiriman,0) as y from(
                    SELECT DATE_FORMAT( date_shipping,'%d') as tanggal,HOUR(created_date) as jam,SUM(QTY) as pengiriman 
                        FROM tc_bast
                        WHERE date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE() 
                        AND status != 0
                        AND type_send != 3
                        and provinsi = '$parameter[0]'
                        GROUP by date_shipping
                        ORDER BY 1,2) aa";
            } elseif ($tier == 3) {
                //kabupaten
                $parameter = explode(';', $param);
                $sql = "SELECT aa.tanggal as x,COALESCE (aa.pengiriman,0) as y from(
                    SELECT DATE_FORMAT( date_shipping,'%d') as tanggal,HOUR(created_date) as jam,SUM(QTY) as pengiriman 
                        FROM tc_bast
                        WHERE date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE() 
                        AND status != 0
                        AND type_send != 3
                        AND provinsi = '$parameter[0]'
                        AND kabupaten= '$parameter[1]'
                        GROUP by date_shipping
                        ORDER BY 1,2) aa";
            } elseif ($tier == 4) {
                //kecamatan
                $parameter = explode(';', $param);
                $sql = "SELECT aa.tanggal as x,COALESCE (aa.pengiriman,0) as y from(
                    SELECT DATE_FORMAT( date_shipping,'%d') as tanggal,HOUR(created_date) as jam,SUM(QTY) as pengiriman 
                        FROM tc_bast
                        WHERE date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE() 
                        AND status != 0
                        AND type_send != 3
                        AND provinsi = '$parameter[0]'
                        and kabupaten = '$parameter[1]'
                        and kecamatan = '$parameter[2]'
                        GROUP by date_shipping
                        ORDER BY 1,2) aa";
            } else {
            }
        } elseif (($duration == 3)) {
            $sql = "SELECT aa.tanggal as x,COALESCE (aa.pengiriman,0) as y from(
                SELECT DATE_FORMAT( date_shipping,'%d') as tanggal,HOUR(created_date) as jam,SUM(QTY) as pengiriman 
                    FROM tc_bast
                    WHERE status != 0
                    AND type_send != 3
                    GROUP by date_shipping
                    ORDER BY 1,2) aa";
        } else {
        }
        $query = $this->db->query($sql);
        return $query->result();
    }

    function listTallySheetModel($limit, $offset, $warehouse)
    {
        $sql = "SELECT aa.*,COALESCE(bb.terkirim,0) as terkirim,
                    (aa.qty-(COALESCE(bb.terkirim,0))) as sisa,bb.type_send,gd1k_no
                    from (
                select id as tallysheet_id,tallysheet_date,no_truck,driver_name,CONCAT(driver_phone,' ') as driver_phone,qty,warehouse_id,
                    image from tc_tallysheet tt 
                    where status  != 0) aa 
                    left join 
                    (SELECT tallysheet_id,COALESCE(sum(qty),0) as terkirim,type_send,gd1k_no from tc_bast tb 
                            where status  != 0 
                            GROUP  by tallysheet_id) bb on aa.tallysheet_id = bb.tallysheet_id
                            where (aa.qty-(COALESCE(bb.terkirim,0))) > 0
                            and warehouse_id = ?
                            and type_send is not NULL
                        limit " . $limit . " offset " . $offset;
        $query = $this->db->query($sql, [$warehouse]);
        return $query->result();
    }

    function getProvinsiDashboardModel($type_send, $provinsi, $kabupaten,$expeditionId)
    {
        $sql = "";
        if($provinsi == " "){
            if($expeditionId == NULL){
                $sql = "SELECT DISTINCT provinsi as column1
                    FROM ms_provinsi_kpm mpk 
                    WHERE bst_qty != 0";
            }else{
                $sql = "SELECT fullname as column1  from ms_provinsi mp where expedition_id = ".$expeditionId;
            }
           
        }elseif($kabupaten == " "){
            $sql = "SELECT DISTINCT kabupaten as column1
                    FROM ms_provinsi_kpm mpk 
                    WHERE bst_qty != 0
                    AND provinsi = '$provinsi'";
        }else{
            $sql = "SELECT DISTINCT kecamatan as column1
                    FROM ms_provinsi_kpm mpk 
                    WHERE bst_qty != 0
                    AND provinsi = '$provinsi'
                    AND kabupaten = '$kabupaten'";
        }
        $query = $this->db->query($sql);
        return $query->result();
    }


    function totalDashBoardByTypeSend($duration, $param, $tier, $type_send)
    {
        $column = '';
        if ($type_send == 1) {
            $column = 'bsb_qty';
        } elseif ($type_send == 2) {
            $column = 'bst_qty';
        } elseif ($type_send == 3) {
            $column = 'bpnt_qty';
        } else {
        }
        $sql = '';
        if ($duration == 1) {

            if ($tier == 1) {
                //all
                $sql = "SELECT cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                        	case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT 1 as id,aa.provinsi,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan," . $column . " as target from ms_provinsi_kpm mpk 
                                    where " . $column . " != 0 ) aa 
                        left join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE date_plan = CURDATE() 
                                    and type_send = '$type_send') bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan) cc 
                    join 									
                        (SELECT 1 as id, provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0 
                                    and type_send = '$type_send'
                                    and date_shipping = CURDATE()) dd on cc.id = dd.id";
            } elseif ($tier == 2) {
                //provinsi
                $parameter = explode(';', $param);
                $sql = "SELECT cc.target,COALESCE(dd.terkirim,0)as terkirim ,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                        	case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT 1 as id,aa.provinsi,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan," . $column . " as target from ms_provinsi_kpm mpk 
                                    where " . $column . " != 0 
                                    and provinsi = '$parameter[0]') aa 
                        left join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE date_plan = CURDATE() 
                                    and provinsi = '$parameter[0]'
                                    and type_send = '$type_send') bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan) cc 
                    join 									
                        (SELECT 1 as id, provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0 
                                	and provinsi = '$parameter[0]'
                                    and type_send = '$type_send'
                                    and date_shipping = CURDATE()) dd on cc.id = dd.id";
            } elseif ($tier == 3) {
                //kabupaten
                $parameter = explode(';', $param);
                $sql = "SELECT cc.target,COALESCE(dd.terkirim,0)as terkirim ,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                        	case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT 1 as id,aa.provinsi,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan," . $column . " as target from ms_provinsi_kpm mpk 
                                    where " . $column . " != 0 
                                    and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]') aa 
                        left join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE date_plan = CURDATE() 
                                    and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and type_send = '$type_send' ) bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan) cc 
                    join 									
                        (SELECT 1 as id, provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0 
                                	and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and type_send = '$type_send'
                                    and date_shipping = CURDATE()) dd on cc.id = dd.id";
            } elseif ($tier == 4) {
                //kecamatan
                $parameter = explode(';', $param);
                $sql = "SELECT cc.target,COALESCE(dd.terkirim,0)as terkirim ,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                        	case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT 1 as id,aa.provinsi,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan," . $column . " as target from ms_provinsi_kpm mpk 
                                    where " . $column . " != 0 
                                    and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and kecamatan = '$parameter[2]') aa 
                        left join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE date_plan = CURDATE() 
                                    and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and kecamatan = '$parameter[2]'
                                    and type_send = '$type_send') bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan) cc 
                    join 									
                        (SELECT 1 as id, provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0 
                                	and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and kecamatan = '$parameter[2]'
                                    and type_send = '$type_send'
                                    and date_shipping = CURDATE()) dd on cc.id = dd.id";
            } else {
            }
        } elseif ($duration == 2) {
            if ($tier == 1) {
                //all
                $sql = "SELECT cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                        	case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT 1 as id,aa.provinsi,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan," . $column . " as target from ms_provinsi_kpm mpk 
                                    where " . $column . " != 0) aa 
                        left join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE date_plan BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE() 
                                    and type_send = '$type_send') bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan) cc 
                    join 									
                        (SELECT 1 as id, provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0 
                                    and type_send = '$type_send'
                                    and date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE()) dd on cc.id = dd.id";
            } elseif ($tier == 2) {
                //provinsi
                $parameter = explode(';', $param);
                $sql = "SELECT cc.target,COALESCE(dd.terkirim,0)as terkirim ,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                        	case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT 1 as id,aa.provinsi,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan," . $column . " as target from ms_provinsi_kpm mpk 
                                    where " . $column . " != 0 
                                    and provinsi = '$parameter[0]') aa 
                        left join
                        (SELECT DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE date_plan BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE() 
                                    and provinsi = '$parameter[0]'
                                    and type_send = '$type_send') bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan) cc 
                    join 									
                        (SELECT 1 as id, provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0 
                                	and provinsi = '$parameter[0]'
                                    and type_send = '$type_send'
                                    and date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE()) dd on cc.id = dd.id";
            } elseif ($tier == 3) {
                //kabupaten
                $parameter = explode(';', $param);
                $sql = "SELECT cc.target,COALESCE(dd.terkirim,0)as terkirim ,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                        	case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT 1 as id,aa.provinsi,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan," . $column . " as target from ms_provinsi_kpm mpk 
                                    where " . $column . " != 0 
                                    and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]') aa 
                        left join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE date_plan BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE() 
                                    and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and type_send = '$type_send') bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan) cc 
                    join 									
                        (SELECT 1 as id, provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0 
                                	and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and type_send = '$type_send'
                                    and date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE()) dd on cc.id = dd.id";
            } elseif ($tier == 4) {
                //kecamatan
                $parameter = explode(';', $param);
                $sql = "SELECT cc.target,COALESCE(dd.terkirim,0)as terkirim ,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                        	case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT 1 as id,aa.provinsi,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan," . $column . " as target from ms_provinsi_kpm mpk 
                                    where " . $column . " != 0 
                                    and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and kecamatan = '$parameter[2]') aa 
                        left join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE date_plan BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE() 
                                    and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and kecamatan = '$parameter[2]'
                                    and type_send = '$type_send') bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan) cc 
                    join 									
                        (SELECT 1 as id, provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0 
                                	and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and kecamatan = '$parameter[2]'
                                    and type_send = '$type_send'
                                    and date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE()) dd on cc.id = dd.id";
            } else {
            }
        } elseif ($duration == 3) {
            if ($tier == 1) {
                //all
                $sql = "SELECT cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                        	case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT 1 as id,aa.provinsi,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan," . $column . " as target from ms_provinsi_kpm mpk 
                                    where " . $column . " != 0  ) aa 
                        left join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE type_send = '$type_send') bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan) cc 
                    join 									
                        (SELECT 1 as id, provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0 
                                    and type_send = '$type_send') dd on cc.id = dd.id";
            } elseif ($tier == 2) {
                //provinsi
                $parameter = explode(';', $param);
                $sql = "SELECT cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                 FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                             case
                                  when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                                  when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                                  when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                                   else ''
                              end as warna from (
                     SELECT 1 as id,aa.provinsi,sum(aa.target) as target from (
                     SELECT  provinsi,kabupaten,kecamatan,kelurahan," . $column . " as target from ms_provinsi_kpm mpk 
                                     where " . $column . " != 0 
                                     and provinsi= '$parameter[0]' ) aa 
                         left join
                         (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                     WHERE type_send = '$type_send'
                                     and provinsi = '$parameter[0]') bb on aa.provinsi = bb.provinsi
                                                         and aa.kabupaten = bb.kabupaten
                                                         and aa.kecamatan = bb.kecamatan
                                                         and aa.kelurahan = bb.kelurahan) cc 
                     join 									
                         (SELECT 1 as id, provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                 where status  != 0 
                                     and type_send = '$type_send'
                                     and provinsi = '$parameter[0]') dd on cc.id = dd.id";
            } elseif ($tier == 3) {
                //kabupaten
                $parameter = explode(';', $param);
                $sql = "SELECT cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                 FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                             case
                                  when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                                  when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                                  when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                                   else ''
                              end as warna from (
                     SELECT 1 as id,aa.provinsi,sum(aa.target) as target from (
                     SELECT  provinsi,kabupaten,kecamatan,kelurahan," . $column . " as target from ms_provinsi_kpm mpk 
                                     where " . $column . " != 0  
                                     and provinsi = '$parameter[0]'
                                     and kabupaten = '$parameter[1]') aa 
                         left join
                         (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                     WHERE type_send = '$type_send'
                                     and provinsi = '$parameter[0]'
                                     and kabupaten = '$parameter[1]') bb on aa.provinsi = bb.provinsi
                                                         and aa.kabupaten = bb.kabupaten
                                                         and aa.kecamatan = bb.kecamatan
                                                         and aa.kelurahan = bb.kelurahan) cc 
                     join 									
                         (SELECT 1 as id, provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                 where status  != 0 
                                     and type_send = '$type_send'
                                     and provinsi = '$parameter[0]'
                                     and kabupaten = '$parameter[1]') dd on cc.id = dd.id";
            } elseif ($tier == 4) {
                //kabupaten
                $parameter = explode(';', $param);
                $sql = "SELECT cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                 FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                             case
                                  when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                                  when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                                  when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                                   else ''
                              end as warna from (
                     SELECT 1 as id,aa.provinsi,sum(aa.target) as target from (
                     SELECT  provinsi,kabupaten,kecamatan,kelurahan," . $column . " as target from ms_provinsi_kpm mpk 
                                     where " . $column . " != 0 
                                     and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and kecamatan = '$parameter[2]') aa 
                         left join
                         (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                     WHERE type_send = '$type_send'
                                     and provinsi = '$parameter[0]'
                                     and kabupaten = '$parameter[1]'
                                     and kecamatan = '$parameter[2]') bb on aa.provinsi = bb.provinsi
                                                         and aa.kabupaten = bb.kabupaten
                                                         and aa.kecamatan = bb.kecamatan
                                                         and aa.kelurahan = bb.kelurahan) cc 
                     join 									
                         (SELECT 1 as id, provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                 where status  != 0 
                                     and type_send = '$type_send'
                                     and provinsi = '$parameter[0]'
                                     and kabupaten = '$parameter[1]'
                                     and kecamatan = '$parameter[2]') dd on cc.id = dd.id";
            } else {
            }
        } else {
            $sql = "";
        }

        $query = $this->db->query($sql);
        return $query->row();
    }

    function lastUpdatDashboardByTypeSend($duration, $param, $tier, $type_send)
    {
        $sql = "";
        if ($duration == 1) {
            if ($tier == 1) {
                //all
                $sql = "SELECT DATE_FORMAT(created_date,'%d %M %Y') as tanggal,DATE_FORMAT(created_date,'%H:%i') as jam from tc_bast tb 
                where status != 0
                and type_send  = '$type_send'
                and date_shipping = CURDATE() 
                ORDER BY created_date DESC 
                limit 1";
            } elseif ($tier == 2) {
                //provinsi
                $parameter = explode(';', $param);
                $sql = "SELECT DATE_FORMAT(created_date,'%d %M %Y') as tanggal,DATE_FORMAT(created_date,'%H:%i') as jam from tc_bast tb 
                where status != 0
                and type_send  = '$type_send'
                and date_shipping = CURDATE() 
                and provinsi = '$parameter[0]'
                ORDER BY created_date DESC 
                limit 1";
            } elseif ($tier == 3) {
                //kabupaten
                $parameter = explode(';', $param);
                $sql = "SELECT DATE_FORMAT(created_date,'%d %M %Y') as tanggal,DATE_FORMAT(created_date,'%H:%i') as jam from tc_bast tb 
                where status != 0
                and type_send  = '$type_send'
                and date_shipping = CURDATE() 
                and provinsi = '$parameter[0]'
                and kabupaten = '$parameter[1]'
                ORDER BY created_date DESC 
                limit 1";
            } elseif ($tier == 4) {
                //kecamatan
                $parameter = explode(';', $param);
                $sql = "SELECT DATE_FORMAT(created_date,'%d %M %Y') as tanggal,DATE_FORMAT(created_date,'%H:%i') as jam from tc_bast tb 
                where status != 0
                and type_send  = '$type_send'
                and date_shipping = CURDATE() 
                and provinsi = '$parameter[0]'
                and kabupaten = '$parameter[1]'
                and kecamatan = '$parameter[2]'
                ORDER BY created_date DESC 
                limit 1";
            } else {
            }
        } elseif ($duration == 2) {
            if ($tier == 1) {
                //all
                $sql = "SELECT DATE_FORMAT(created_date,'%d %M %Y') as tanggal,DATE_FORMAT(created_date,'%H:%i') as jam from tc_bast tb 
                where status != 0
                and type_send  = '$type_send'
                and date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE() 
                ORDER BY created_date DESC 
                limit 1";
            } elseif ($tier == 2) {
                //provinsi
                $parameter = explode(';', $param);
                $sql = "SELECT DATE_FORMAT(created_date,'%d %M %Y') as tanggal,DATE_FORMAT(created_date,'%H:%i') as jam from tc_bast tb 
                where status != 0
                and type_send  = '$type_send'
                and date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE() 
                and provinsi = '$parameter[0]'
                ORDER BY created_date DESC 
                limit 1";
            } elseif ($tier == 3) {
                //kabupaten
                $parameter = explode(';', $param);
                $sql = "SELECT DATE_FORMAT(created_date,'%d %M %Y') as tanggal,DATE_FORMAT(created_date,'%H:%i') as jam from tc_bast tb 
                where status != 0
                and type_send  = '$type_send'
                and date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE() 
                and provinsi = '$parameter[0]'
                and kabupaten = '$parameter[1]'
                ORDER BY created_date DESC 
                limit 1";
            } elseif ($tier == 4) {
                //kecamatan
                $parameter = explode(';', $param);
                $sql = "SELECT DATE_FORMAT(created_date,'%d %M %Y') as tanggal,DATE_FORMAT(created_date,'%H:%i') as jam from tc_bast tb 
                where status != 0
                and type_send  = '$type_send'
                and date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE()
                and provinsi = '$parameter[0]'
                and kabupaten = '$parameter[1]'
                and kecamatan = '$parameter[2]'
                ORDER BY created_date DESC 
                limit 1";
            } else {
            }
        } elseif ($duration == 3) {
            if ($tier == 1) {
                //all
                $sql = "SELECT DATE_FORMAT(created_date,'%d %M %Y') as tanggal,DATE_FORMAT(created_date,'%H:%i') as jam from tc_bast tb 
                where status != 0
                and type_send  = '$type_send'
                ORDER BY created_date DESC 
                limit 1";
            } elseif ($tier == 2) {
                //provinsi
                $parameter = explode(';', $param);
                $sql = "SELECT DATE_FORMAT(created_date,'%d %M %Y') as tanggal,DATE_FORMAT(created_date,'%H:%i') as jam from tc_bast tb 
                where status != 0
                and type_send  = '$type_send'
                and provinsi = '$parameter[0]'
                ORDER BY created_date DESC 
                limit 1";
            } elseif ($tier == 3) {
                //kabupaten
                $parameter = explode(';', $param);
                $sql = "SELECT DATE_FORMAT(created_date,'%d %M %Y') as tanggal,DATE_FORMAT(created_date,'%H:%i') as jam from tc_bast tb 
                where status != 0
                and type_send  = '$type_send'
                and provinsi = '$parameter[0]'
                and kabupaten = '$parameter[1]'
                ORDER BY created_date DESC 
                limit 1";
            } elseif ($tier == 4) {
                //kecamatan
                $parameter = explode(';', $param);
                $sql = "SELECT DATE_FORMAT(created_date,'%d %M %Y') as tanggal,DATE_FORMAT(created_date,'%H:%i') as jam from tc_bast tb 
                where status != 0
                and type_send  = '$type_send'
                and provinsi = '$parameter[0]'
                and kabupaten = '$parameter[1]'
                and kecamatan = '$parameter[2]'
                ORDER BY created_date DESC 
                limit 1";
            } else {
            }
        } else {
        }

        $query = $this->db->query($sql);
        return $query->row();
    }

    function listDataDashboardByTypeSend($duration, $param, $tier, $type_send)
    {
        $column = '';
        if ($type_send == 1) {
            $column = 'bsb_qty';
        } elseif ($type_send == 2) {
            $column = 'bst_qty';
        } elseif ($type_send == 3) {
            $column = 'bpnt_qty';
        } else {
        }
        $sql = "";
        if ($duration == 1) {

            if ($tier == 1) {
                //all
                $sql = " SELECT cc.provinsi as location,cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT aa.provinsi,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan," . $column . " as target from ms_provinsi_kpm mpk 
                                    where " . $column . " != 0 ) aa 
                        left  join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE date_plan = CURDATE() 
                                    and type_send = '$type_send') bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan
                                                    group by aa.provinsi) cc
                    left join								
                   (SELECT provinsi,kabupaten,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0
                                and type_send = '$type_send'
                                and date_shipping = CURDATE()
                                GROUP BY provinsi ) dd on cc.provinsi = dd.provinsi";
            } else if ($tier == 2) {
                //provinsi
                $parameter = explode(';', $param);

                $sql = "SELECT cc.kabupaten as location,cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna  from (
                    SELECT aa.provinsi,aa.kabupaten,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan," . $column . " as target from ms_provinsi_kpm mpk 
                                    where " . $column . " != 0 
                                    		and provinsi = '$parameter[0]') aa 
                        left  join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE date_plan = CURDATE()
                                    and provinsi  = '$parameter[0]'
                                    and type_send = '$type_send') bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan
                                                    group by aa.provinsi,aa.kabupaten) cc
                    left join								
                   (SELECT provinsi,kabupaten,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0
                                and type_send = '$type_send'
                                and date_shipping = CURDATE()
                                and provinsi = '$parameter[0]'
                                GROUP BY provinsi,kabupaten ) dd on cc.provinsi = dd.provinsi
                                									and cc.kabupaten = dd.kabupaten";
            } elseif ($tier == 3) {
                //kabupaten
                $parameter = explode(';', $param);

                $sql = "SELECT cc.kecamatan as location,cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa ,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT aa.provinsi,aa.kabupaten,aa.kecamatan,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan," . $column . " as target from ms_provinsi_kpm mpk 
                                    where " . $column . " != 0 
                                    		and provinsi = '$parameter[0]'
                                            and kabupaten = '$parameter[1]') aa 
                        left  join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE provinsi  = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and date_plan = CURDATE()
                                    and type_send = '$type_send') bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan
                                                    group by aa.provinsi,aa.kabupaten,aa.kecamatan) cc
                    left join								
                   (SELECT provinsi,kabupaten,kecamatan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0
                                and type_send = '$type_send'
                                and date_shipping = CURDATE()
                                and provinsi = '$parameter[0]'
                                and kabupaten = '$parameter[1]'
                                GROUP BY provinsi,kabupaten,kecamatan ) dd on cc.provinsi = dd.provinsi
                                									and cc.kabupaten = dd.kabupaten
                                									and cc.kecamatan = dd.kecamatan";
            } elseif ($tier == 4) {
                //kecamatan
                $parameter = explode(';', $param);

                $sql = "SELECT cc.kelurahan as location,cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna  from (
                    SELECT aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan," . $column . " as target from ms_provinsi_kpm mpk 
                                    where " . $column . " != 0 
                                    		and provinsi = '$parameter[0]'
                                            and kabupaten = '$parameter[1]'
                                            and kecamatan = '$parameter[2]') aa 
                        left  join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE provinsi  = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and kecamatan = '$parameter[2]'
                                    and date_plan = CURDATE()
                                    and type_send = '$type_send') bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan
                                                    group by aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan) cc
                    left join								
                   (SELECT provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0
                                and type_send = '$type_send'
                                and date_shipping = CURDATE()
                                and provinsi = '$parameter[0]'
                                and kabupaten = '$parameter[1]'
                                and kecamatan = '$parameter[2]'
                                GROUP BY provinsi,kabupaten,kecamatan,kelurahan ) dd on cc.provinsi = dd.provinsi
                                									and cc.kabupaten = dd.kabupaten
                                									and cc.kecamatan = dd.kecamatan
                                                                    and cc.kelurahan = dd.kelurahan";
            } else {
                var_dump($tier);
                exit;
            }
        } elseif ($duration == 2) {
            if ($tier == 1) {
                //all
                $sql = " SELECT cc.provinsi as location,cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT aa.provinsi,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan," . $column . " as target from ms_provinsi_kpm mpk 
                                    where " . $column . " != 0 ) aa 
                        left  join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE date_plan BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE() 
                                    and type_send = '$type_send') bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan
                                                    group by aa.provinsi) cc
                    left join								
                   (SELECT provinsi,kabupaten,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0
                                and type_send = '$type_send'
                                and date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE()
                                GROUP BY provinsi ) dd on cc.provinsi = dd.provinsi";
            } elseif ($tier == 2) {
                //provinsi
                $parameter = explode(';', $param);

                $sql = "SELECT cc.kabupaten as location,cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna  from (
                    SELECT aa.provinsi,aa.kabupaten,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan," . $column . " as target from ms_provinsi_kpm mpk 
                                    where " . $column . " != 0 
                                    		and provinsi = '$parameter[0]') aa 
                        left  join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE date_plan BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE()
                                    and provinsi  = '$parameter[0]'
                                    and type_send = '$type_send') bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan
                                                    group by aa.provinsi,aa.kabupaten) cc
                    left join								
                   (SELECT provinsi,kabupaten,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0
                                and type_send = '$type_send'
                                and date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE()
                                and provinsi = '$parameter[0]'
                                GROUP BY provinsi,kabupaten ) dd on cc.provinsi = dd.provinsi
                                									and cc.kabupaten = dd.kabupaten";
            } elseif ($tier == 3) {
                //kabupaten
                $parameter = explode(';', $param);

                $sql = "SELECT cc.kecamatan as location,cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa ,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT aa.provinsi,aa.kabupaten,aa.kecamatan,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan," . $column . " as target from ms_provinsi_kpm mpk 
                                    where " . $column . " != 0 
                                    		and provinsi = '$parameter[0]'
                                            and kabupaten = '$parameter[1]') aa 
                        left  join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE provinsi  = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and date_plan BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE()
                                    and type_send = '$type_send') bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan
                                                    group by aa.provinsi,aa.kabupaten,aa.kecamatan) cc
                    left join								
                   (SELECT provinsi,kabupaten,kecamatan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0
                                and type_send = '$type_send'
                                and date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE()
                                and provinsi = '$parameter[0]'
                                and kabupaten = '$parameter[1]'
                                GROUP BY provinsi,kabupaten,kecamatan ) dd on cc.provinsi = dd.provinsi
                                									and cc.kabupaten = dd.kabupaten
                                									and cc.kecamatan = dd.kecamatan";
            } elseif ($tier == 4) {
                //kecamatan
                $parameter = explode(';', $param);

                $sql = "SELECT cc.kelurahan as location,cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna  from (
                    SELECT aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan," . $column . " as target from ms_provinsi_kpm mpk 
                                    where " . $column . " != 0 
                                    		and provinsi = '$parameter[0]'
                                            and kabupaten = '$parameter[1]'
                                            and kecamatan = '$parameter[2]') aa 
                        left  join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE provinsi  = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and kecamatan = '$parameter[2]'
                                    and date_plan BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE()
                                    and type_send = '$type_send') bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan
                                                    group by aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan) cc
                    left join								
                   (SELECT provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0
                                and type_send = '$type_send'
                                and date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE()
                                and provinsi = '$parameter[0]'
                                and kabupaten = '$parameter[1]'
                                and kecamatan = '$parameter[2]'
                                GROUP BY provinsi,kabupaten,kecamatan,kelurahan ) dd on cc.provinsi = dd.provinsi
                                									and cc.kabupaten = dd.kabupaten
                                									and cc.kecamatan = dd.kecamatan
                                                                    and cc.kelurahan = dd.kelurahan";
            } else {
            }
        } elseif ($duration == 3) {
            if ($tier == 1) {
                //all
                $sql = " SELECT cc.provinsi as location,cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT aa.provinsi,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan," . $column . " as target from ms_provinsi_kpm mpk 
                                    where " . $column . " != 0  ) aa 
                        left  join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE type_send = '$type_send') bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan
                                                    group by aa.provinsi) cc
                    left join								
                   (SELECT provinsi,kabupaten,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0
                                and type_send = '$type_send'
                                GROUP BY provinsi ) dd on cc.provinsi = dd.provinsi";
            } elseif ($tier == 2) {
                //kabupaten
                $parameter = explode(';', $param);
                $sql = " SELECT cc.kabupaten as location,cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT aa.provinsi,aa.kabupaten,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan," . $column . " as target from ms_provinsi_kpm mpk 
                                    where " . $column . " != 0 
                                    and provinsi = '$parameter[0]' ) aa 
                        left  join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE type_send = '$type_send'
                                    and provinsi = '$parameter[0]'
                                    ) bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan
                                                    group by aa.provinsi,aa.kabupaten) cc
                    left join								
                   (SELECT provinsi,kabupaten,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0
                                and type_send = '$type_send'
                                and provinsi = '$parameter[0]'
                                GROUP BY provinsi,kabupaten ) dd on cc.provinsi = dd.provinsi
                                					and cc.kabupaten = dd.kabupaten";
            } elseif ($tier == 3) {
                //kabupaten
                $parameter = explode(';', $param);
                $sql = "SELECT cc.kecamatan as location,cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT aa.provinsi,aa.kabupaten,aa.kecamatan,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan," . $column . " as target from ms_provinsi_kpm mpk 
                                    where " . $column . " != 0 
                                    and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]') aa 
                        left  join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE type_send = '$type_send'
                                    and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    ) bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan
                                                    group by aa.provinsi,aa.kabupaten,aa.kecamatan) cc
                    left join								
                   (SELECT provinsi,kabupaten,kecamatan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0
                                and type_send = '$type_send'
                                and provinsi = '$parameter[0]'
                                and kabupaten = '$parameter[1]'
                                GROUP BY provinsi,kabupaten,kecamatan ) dd on cc.provinsi = dd.provinsi
                                					and cc.kabupaten = dd.kabupaten
                                					and cc.kecamatan = dd.kecamatan";
            } elseif ($tier == 4) {
                //kecamatan
                $parameter = explode(';', $param);
                $sql = " SELECT cc.kelurahan as location,cc.target,COALESCE(dd.terkirim,0) as terkirim,(cc.target-COALESCE(dd.terkirim,0)) as sisa,
                FORMAT(COALESCE(ROUND((dd.terkirim/cc.target*100),1),0),1,'de_DE') as persen,
                case
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) > 80 then '#2E7F09'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) <= 80 and COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) >=30  then '#2DBAC3'
                     			when COALESCE(ROUND((dd.terkirim/cc.target*100),1),0) < 30  then '#E03A50'
                     	 		else ''
                     		end as warna from (
                    SELECT aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,sum(aa.target) as target from (
                    SELECT  provinsi,kabupaten,kecamatan,kelurahan," . $column . " as target from ms_provinsi_kpm mpk 
                                    where " . $column . " != 0 
                                    and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and kecamatan = '$parameter[2]') aa 
                        left  join
                        (select DISTINCT provinsi,kabupaten,kecamatan,kelurahan from ms_zonasi mz 
                                    WHERE type_send = '$type_send'
                                    and provinsi = '$parameter[0]'
                                    and kabupaten = '$parameter[1]'
                                    and kecamatan = '$parameter[2]'
                                    ) bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan
                                                    group by aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan) cc
                    left join								
                   (SELECT provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim from tc_bast tb 
                                where status  != 0
                                and type_send = '$type_send'
                                and provinsi = '$parameter[0]'
                                and kabupaten = '$parameter[1]'
                                and kecamatan = '$parameter[2]'
                                GROUP BY provinsi,kabupaten,kecamatan,kelurahan ) dd on cc.provinsi = dd.provinsi
                                					and cc.kabupaten = dd.kabupaten
                                					and cc.kecamatan = dd.kecamatan
                                					and cc.kelurahan = dd.kelurahan";
            } else {
            }
        } else {
            $sql = " ";
        }

        $query = $this->db->query($sql);
        return $query->result();
    }

    function grafikByTypeSendModel($duration, $param, $tier, $type_send)
    {
        $sql = " ";
        if ($duration == 1) {
            if ($tier == 1) {
                //all
                $sql = "SELECT CONCAT(hours.jam,':00') as x,COALESCE (SUM(tb.pengiriman),0) as y 
                FROM (
                    SELECT 0 as jam
                    UNION SELECT 1
                    UNION SELECT 2
                    UNION SELECT 3
                    UNION SELECT 4
                    UNION SELECT 5
                    UNION SELECT 6
                    UNION SELECT 7
                    UNION SELECT 8
                    UNION SELECT 9
                    UNION SELECT 10
                    UNION SELECT 11
                    UNION SELECT 12
                    UNION SELECT 13
                    UNION SELECT 14
                    UNION SELECT 15
                    UNION SELECT 16
                    UNION SELECT 17
                    UNION SELECT 18
                    UNION SELECT 19
                    UNION SELECT 20
                    UNION SELECT 21
                    UNION SELECT 22
                    UNION SELECT 23
                ) hours
                LEFT JOIN (
                    SELECT date_shipping as tanggal,HOUR(created_date) as jam,SUM(QTY) as pengiriman 
                    FROM tc_bast
                    WHERE date_shipping = CURDATE() 
                    AND status != 0
                    AND type_send = '$type_send'
                    GROUP by date_shipping,HOUR(created_date)
                    ORDER BY 1,2
                ) tb
                ON hours.jam >= tb.jam
                GROUP BY hours.jam
                HAVING hours.jam BETWEEN min(tb.jam) and max(tb.jam)
                ORDER BY hours.jam";
            } elseif ($tier == 2) {
                //provinsi
                $parameter = explode(';', $param);
                $sql = "SELECT CONCAT(hours.jam,':00') as x,COALESCE (SUM(tb.pengiriman),0) as y 
                FROM (
                    SELECT 0 as jam
                    UNION SELECT 1
                    UNION SELECT 2
                    UNION SELECT 3
                    UNION SELECT 4
                    UNION SELECT 5
                    UNION SELECT 6
                    UNION SELECT 7
                    UNION SELECT 8
                    UNION SELECT 9
                    UNION SELECT 10
                    UNION SELECT 11
                    UNION SELECT 12
                    UNION SELECT 13
                    UNION SELECT 14
                    UNION SELECT 15
                    UNION SELECT 16
                    UNION SELECT 17
                    UNION SELECT 18
                    UNION SELECT 19
                    UNION SELECT 20
                    UNION SELECT 21
                    UNION SELECT 22
                    UNION SELECT 23
                ) hours
                LEFT JOIN (
                    SELECT date_shipping as tanggal,HOUR(created_date) as jam,SUM(QTY) as pengiriman 
                    FROM tc_bast
                    WHERE date_shipping = CURDATE() 
                    and provinsi = '$parameter[0]'
                    AND status != 0
                    AND type_send = '$type_send'
                    GROUP by date_shipping,HOUR(created_date)
                    ORDER BY 1,2
                ) tb
                ON hours.jam >= tb.jam
                GROUP BY hours.jam
                HAVING hours.jam BETWEEN min(tb.jam) and max(tb.jam)
                ORDER BY hours.jam";
            } elseif ($tier == 3) {
                //kabupaten
                $parameter = explode(';', $param);
                $sql = "SELECT CONCAT(hours.jam,':00') as x,COALESCE (SUM(tb.pengiriman),0) as y 
                FROM (
                    SELECT 0 as jam
                    UNION SELECT 1
                    UNION SELECT 2
                    UNION SELECT 3
                    UNION SELECT 4
                    UNION SELECT 5
                    UNION SELECT 6
                    UNION SELECT 7
                    UNION SELECT 8
                    UNION SELECT 9
                    UNION SELECT 10
                    UNION SELECT 11
                    UNION SELECT 12
                    UNION SELECT 13
                    UNION SELECT 14
                    UNION SELECT 15
                    UNION SELECT 16
                    UNION SELECT 17
                    UNION SELECT 18
                    UNION SELECT 19
                    UNION SELECT 20
                    UNION SELECT 21
                    UNION SELECT 22
                    UNION SELECT 23
                ) hours
                LEFT JOIN (
                    SELECT date_shipping as tanggal,HOUR(created_date) as jam,SUM(QTY) as pengiriman 
                    FROM tc_bast
                    WHERE date_shipping = CURDATE() 
                    and provinsi = '$parameter[0]'
                    and kabupaten = '$parameter[1]'
                    AND status != 0
                    AND type_send = '$type_send'
                    GROUP by date_shipping,HOUR(created_date)
                    ORDER BY 1,2
                ) tb
                ON hours.jam >= tb.jam
                GROUP BY hours.jam
                HAVING hours.jam BETWEEN min(tb.jam) and max(tb.jam)
                ORDER BY hours.jam";
            } elseif ($tier == 4) {
                //kecamatan
                $parameter = explode(';', $param);
                $sql = "SELECT CONCAT(hours.jam,':00') as x,COALESCE (SUM(tb.pengiriman),0) as y 
                FROM (
                    SELECT 0 as jam
                    UNION SELECT 1
                    UNION SELECT 2
                    UNION SELECT 3
                    UNION SELECT 4
                    UNION SELECT 5
                    UNION SELECT 6
                    UNION SELECT 7
                    UNION SELECT 8
                    UNION SELECT 9
                    UNION SELECT 10
                    UNION SELECT 11
                    UNION SELECT 12
                    UNION SELECT 13
                    UNION SELECT 14
                    UNION SELECT 15
                    UNION SELECT 16
                    UNION SELECT 17
                    UNION SELECT 18
                    UNION SELECT 19
                    UNION SELECT 20
                    UNION SELECT 21
                    UNION SELECT 22
                    UNION SELECT 23
                ) hours
                LEFT JOIN (
                    SELECT date_shipping as tanggal,HOUR(created_date) as jam,SUM(QTY) as pengiriman 
                    FROM tc_bast
                    WHERE date_shipping = CURDATE() 
                    and provinsi = '$parameter[0]'
                    and kabupaten = '$parameter[1]'
                    and kecamatan = '$parameter[2]'
                    AND status != 0
                    AND type_send = '$type_send'
                    GROUP by date_shipping,HOUR(created_date)
                    ORDER BY 1,2
                ) tb
                ON hours.jam >= tb.jam
                GROUP BY hours.jam
                HAVING hours.jam BETWEEN min(tb.jam) and max(tb.jam)
                ORDER BY hours.jam";
            } else {
            }
        } elseif ($duration == 2) {
            if ($tier == 1) {
                //all
                $sql = "SELECT aa.tanggal as x,COALESCE (aa.pengiriman,0) as y from(
                    SELECT DATE_FORMAT( date_shipping,'%d') as tanggal,HOUR(created_date) as jam,SUM(QTY) as pengiriman 
                        FROM tc_bast
                        WHERE date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE() 
                        AND status != 0
                        AND type_send = '$type_send'
                        GROUP by date_shipping
                        ORDER BY 1,2) aa";
            } elseif ($tier == 2) {
                //provinsi
                $parameter = explode(';', $param);
                $sql = "SELECT aa.tanggal as x,COALESCE (aa.pengiriman,0) as y from(
                    SELECT DATE_FORMAT( date_shipping,'%d') as tanggal,HOUR(created_date) as jam,SUM(QTY) as pengiriman 
                        FROM tc_bast
                        WHERE date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE() 
                        AND status != 0
                        AND type_send = '$type_send'
                        and provinsi = '$parameter[0]'
                        GROUP by date_shipping
                        ORDER BY 1,2) aa";
            } elseif ($tier == 3) {
                //kabupaten
                $parameter = explode(';', $param);
                $sql = "SELECT aa.tanggal as x,COALESCE (aa.pengiriman,0) as y from(
                    SELECT DATE_FORMAT( date_shipping,'%d') as tanggal,HOUR(created_date) as jam,SUM(QTY) as pengiriman 
                        FROM tc_bast
                        WHERE date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE() 
                        AND status != 0
                        AND type_send = '$type_send'
                        AND provinsi = '$parameter[0]'
                        AND kabupaten= '$parameter[1]'
                        GROUP by date_shipping
                        ORDER BY 1,2) aa";
            } elseif ($tier == 4) {
                //kecamatan
                $parameter = explode(';', $param);
                $sql = "SELECT aa.tanggal as x,COALESCE (aa.pengiriman,0) as y from(
                    SELECT DATE_FORMAT( date_shipping,'%d') as tanggal,HOUR(created_date) as jam,SUM(QTY) as pengiriman 
                        FROM tc_bast
                        WHERE date_shipping BETWEEN SUBDATE(CURDATE() , INTERVAL 7 DAY) and CURDATE() 
                        AND status != 0
                        AND type_send = '$type_send'
                        AND provinsi = '$parameter[0]'
                        and kabupaten = '$parameter[1]'
                        and kecamatan = '$parameter[2]'
                        GROUP by date_shipping
                        ORDER BY 1,2) aa";
            } else {
            }
        } elseif (($duration == 3)) {
            $sql = "SELECT aa.tanggal as x,COALESCE (aa.pengiriman,0) as y from(
                SELECT DATE_FORMAT( date_shipping,'%d') as tanggal,HOUR(created_date) as jam,SUM(QTY) as pengiriman 
                    FROM tc_bast
                    WHERE status != 0
                    AND type_send = '$type_send'
                    GROUP by date_shipping
                    ORDER BY 1,2) aa";
        } else {
        }
        $query = $this->db->query($sql);
        return $query->result();
    }

    function dataDashboardBsbBstModel($duration, $param, $tier)
    {
        $sql = "";
        if ($tier == 1) {
            $sql = "CALL sp_listDataProvinsinTodayBsbBst(" . $duration . "," . $tier . ",'','','');";
        } elseif ($tier == 2) {
            $parameter = explode(';', $param);
            $sql = "CALL sp_listDataProvinsinTodayBsbBst(" . $duration . "," . $tier . ",'" . $parameter[0] . "'" . ",''" . ",'');";
        } elseif ($tier == 3) {
            $parameter = explode(';', $param);
            $sql = "CALL sp_listDataProvinsinTodayBsbBst(" . $duration . "," . $tier . ",'" . $parameter[0] . "'" . ",'" . $parameter[1] . "'" . ",'');";
        } elseif ($tier == 4) {
            $parameter = explode(';', $param);
            $sql = "CALL sp_listDataProvinsinTodayBsbBst(" . $duration . "," . $tier . ",'" . $parameter[0] . "'" . ",'" . $parameter[1] . "'" . ",'" . $parameter[2] . "');";
        } else {
        }

        $query = $this->db->query($sql);
        return $query->result();
    }

    function grafikDashboardBsbBstModel($duration, $param, $tier)
    {
        $sql = "";
        if ($tier == 1) {
            $sql = "CALL sp_grafikBsbBstModel(" . $duration . "," . $tier . ",'','','');";
        } elseif ($tier == 2) {
            $parameter = explode(';', $param);
            $sql = "CALL sp_grafikBsbBstModel(" . $duration . "," . $tier . ",'" . $parameter[0] . "'" . ",''" . ",'');";
        } elseif ($tier == 3) {
            $parameter = explode(';', $param);
            $sql = "CALL sp_grafikBsbBstModel(" . $duration . "," . $tier . ",'" . $parameter[0] . "'" . ",'" . $parameter[1] . "'" . ",'');";
        } elseif ($tier == 4) {
            $parameter = explode(';', $param);
            $sql = "CALL sp_grafikBsbBstModel(" . $duration . "," . $tier . ",'" . $parameter[0] . "'" . ",'" . $parameter[1] . "'" . ",'" . $parameter[2] . "');";
        } else {
        }

        $query = $this->db->query($sql);
        return $query->result();
    }

    function totalSalurModel($duration, $tier, $type_send, $location,$expeditionId)
    {
        $sql = '';
        //today
        if ($duration == 1) {
            //all

            if ($type_send == 0) {
                if ($tier == 1) {
                    if($expeditionId == NULL){
                        $sql = "SELECT COALESCE(sum(target),0) as target,COALESCE(sum(terkirim),0) as terkirim,
                                        FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as persen,
                                        COALESCE (CASE 
                                            when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                                            when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                                            when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                                        END, '#E03A50') as warna
                                    from (
                                    select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                                CASE 
                                    when aa.type_send = 1 then bb.bsb_qty
                                    when aa.type_send = 2 then bb.bst_qty
                                    when aa.type_send = 3 then bb.bpnt_qty
                                END as target,COALESCE(xx.terkirim,0) as terkirim 
                                    from ( 
                                select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz	
                                where date_plan = CURDATE()) aa 
                                join 
                                (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                                from ms_provinsi_kpm mpk) bb on aa.provinsi = bb.provinsi
                                                                and aa.kabupaten = bb.kabupaten
                                                                and aa.kecamatan = bb.kecamatan
                                                                and aa.kelurahan = bb.kelurahan
                                    left JOIN 
                                    (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                                            from tc_bast tb
                                                where status != 0
                                                and date_shipping = CURDATE()
                                                group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                                and aa.kabupaten = xx.kabupaten
                                                                                                                and aa.kecamatan = xx.kecamatan
                                                                                                                and aa.kelurahan = xx.kelurahan
                                                                                                                and aa.type_send = xx.type_send
                                                                ) cc";
                    }else{
                        $sql = "SELECT COALESCE(sum(target),0) as target,COALESCE(sum(terkirim),0) as terkirim,
                                    FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as persen,
                                    COALESCE (CASE 
                                        when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                                        when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                                        when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                                    END, '#E03A50') as warna
                                from (
                                select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                            CASE 
                                when aa.type_send = 1 then bb.bsb_qty
                                when aa.type_send = 2 then bb.bst_qty
                                when aa.type_send = 3 then bb.bpnt_qty
                            END as target,COALESCE(xx.terkirim,0) as terkirim 
                                from ( 
                            select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz	
                            where date_plan = CURDATE()
                                and provinsi in (select fullname  from ms_provinsi mp where expedition_id = ".$expeditionId.")) aa 
                            join 
                            (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                            from ms_provinsi_kpm mpk
                                where mpk.provinsi in (
                                        select fullname  from ms_provinsi mp where expedition_id = ".$expeditionId."
                                )) bb on aa.provinsi = bb.provinsi
                                                            and aa.kabupaten = bb.kabupaten
                                                            and aa.kecamatan = bb.kecamatan
                                                            and aa.kelurahan = bb.kelurahan
                                left JOIN 
                                (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                                        from tc_bast tb
                                            where status != 0
                                            and date_shipping = CURDATE()
                                            and provinsi  in (select fullname  from ms_provinsi mp where expedition_id = ".$expeditionId.")
                                            group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                            and aa.kabupaten = xx.kabupaten
                                                                                                            and aa.kecamatan = xx.kecamatan
                                                                                                            and aa.kelurahan = xx.kelurahan
                                                                                                            and aa.type_send = xx.type_send
                                                            ) cc";
                    }
                    
                } elseif ($tier == 2) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT COALESCE(sum(target),0) as target,COALESCE(sum(terkirim),0) as terkirim,
                    FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as persen,
                     COALESCE (CASE 
                         when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                         when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                         when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                     END, '#E03A50') as warna
                 from (
                 select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                CASE 
                    when aa.type_send = 1 then bb.bsb_qty
                    when aa.type_send = 2 then bb.bst_qty
                    when aa.type_send = 3 then bb.bpnt_qty
                END as target,COALESCE(xx.terkirim,0) as terkirim 
                    from ( 
                select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz	
                where date_plan = CURDATE()
                and provinsi = '" . $parameter[0] . "') aa 
                join 
                (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                from ms_provinsi_kpm mpk) bb on aa.provinsi = bb.provinsi
                                                and aa.kabupaten = bb.kabupaten
                                                and aa.kecamatan = bb.kecamatan
                                                and aa.kelurahan = bb.kelurahan
                    left JOIN 
                    (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                            from tc_bast tb
                                where status != 0
                                and date_shipping = CURDATE()
                                and provinsi = '" . $parameter[0] . "'
                                group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                and aa.kabupaten = xx.kabupaten
                                                                                                and aa.kecamatan = xx.kecamatan
                                                                                                and aa.kelurahan = xx.kelurahan
                                                                                                and aa.type_send = xx.type_send
                                                ) cc ";
                } elseif ($tier == 3) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT COALESCE(sum(target),0) as target,COALESCE(sum(terkirim),0) as terkirim,
                    FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as persen,
                     COALESCE (CASE 
                         when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                         when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                         when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                     END, '#E03A50') as warna
                 from (
                 select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                CASE 
                    when aa.type_send = 1 then bb.bsb_qty
                    when aa.type_send = 2 then bb.bst_qty
                    when aa.type_send = 3 then bb.bpnt_qty
                END as target,COALESCE(xx.terkirim,0) as terkirim 
                    from ( 
                select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz	
                where date_plan = CURDATE()
                and provinsi = '" . $parameter[0] . "'
                and kabupaten = '" . $parameter[1] . "') aa 
                join 
                (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                from ms_provinsi_kpm mpk) bb on aa.provinsi = bb.provinsi
                                                and aa.kabupaten = bb.kabupaten
                                                and aa.kecamatan = bb.kecamatan
                                                and aa.kelurahan = bb.kelurahan
                    left JOIN 
                    (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                            from tc_bast tb
                                where status != 0
                                and date_shipping = CURDATE()
                                and provinsi = '" . $parameter[0] . "'
                                and kabupaten = '" . $parameter[1] . "'
                                group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                and aa.kabupaten = xx.kabupaten
                                                                                                and aa.kecamatan = xx.kecamatan
                                                                                                and aa.kelurahan = xx.kelurahan
                                                                                                and aa.type_send = xx.type_send
                                                ) cc ";
                } elseif ($tier == 4) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT COALESCE(sum(target),0) as target,COALESCE(sum(terkirim),0) as terkirim,
                    FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as persen,
                     COALESCE (CASE 
                         when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                         when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                         when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                     END, '#E03A50') as warna
                 from (
                 select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                CASE 
                    when aa.type_send = 1 then bb.bsb_qty
                    when aa.type_send = 2 then bb.bst_qty
                    when aa.type_send = 3 then bb.bpnt_qty
                END as target,COALESCE(xx.terkirim,0) as terkirim 
                    from ( 
                select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz	
                where date_plan = CURDATE()
                and provinsi = '" . $parameter[0] . "'
                and kabupaten = '" . $parameter[1] . "'
                and kecamatan = '" . $parameter[2] . "') aa 
                join 
                (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                from ms_provinsi_kpm mpk) bb on aa.provinsi = bb.provinsi
                                                and aa.kabupaten = bb.kabupaten
                                                and aa.kecamatan = bb.kecamatan
                                                and aa.kelurahan = bb.kelurahan
                    left JOIN 
                    (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                            from tc_bast tb
                                where status != 0
                                and date_shipping = CURDATE()
                                and provinsi = '" . $parameter[0] . "'
                                and kabupaten = '" . $parameter[1] . "'
                                and kecamatan = '" . $parameter[2] . "'
                                group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                and aa.kabupaten = xx.kabupaten
                                                                                                and aa.kecamatan = xx.kecamatan
                                                                                                and aa.kelurahan = xx.kelurahan
                                                                                                and aa.type_send = xx.type_send
                                                ) cc ";
                } else {
                }
            } else { //type_send
                if ($tier == 1) {
                    $sql = "SELECT COALESCE(sum(target),0) as target,COALESCE(sum(terkirim),0) as terkirim,
                    FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as persen,
                     COALESCE (CASE 
                         when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                         when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                         when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                     END, '#E03A50') as warna
                from (
                select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
               CASE 
                   when aa.type_send = 1 then bb.bsb_qty
                   when aa.type_send = 2 then bb.bst_qty
                   when aa.type_send = 3 then bb.bpnt_qty
               END as target,COALESCE(xx.terkirim,0) as terkirim 
                   from ( 
               select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz	
               where date_plan = CURDATE()
                   and type_send = " . $type_send . ") aa 
               join 
               (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
               from ms_provinsi_kpm mpk) bb on aa.provinsi = bb.provinsi
                                               and aa.kabupaten = bb.kabupaten
                                               and aa.kecamatan = bb.kecamatan
                                               and aa.kelurahan = bb.kelurahan
                   left JOIN 
                   (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                           from tc_bast tb
                               where status != 0
                               and date_shipping = CURDATE()
                               and type_send = " . $type_send . "
                               group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                               and aa.kabupaten = xx.kabupaten
                                                                                               and aa.kecamatan = xx.kecamatan
                                                                                               and aa.kelurahan = xx.kelurahan
                                                                                               and aa.type_send = xx.type_send
                                               ) cc";
                } elseif ($tier == 2) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT COALESCE(sum(target),0) as target,COALESCE(sum(terkirim),0) as terkirim,
                    FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as persen,
                     COALESCE (CASE 
                         when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                         when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                         when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                     END, '#E03A50') as warna
                 from (
                 select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                CASE 
                    when aa.type_send = 1 then bb.bsb_qty
                    when aa.type_send = 2 then bb.bst_qty
                    when aa.type_send = 3 then bb.bpnt_qty
                END as target,COALESCE(xx.terkirim,0) as terkirim 
                    from ( 
                select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz	
                where date_plan = CURDATE()
                and provinsi = '" . $parameter[0] . "'
                and type_send = " . $type_send . ") aa 
                join 
                (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                from ms_provinsi_kpm mpk) bb on aa.provinsi = bb.provinsi
                                                and aa.kabupaten = bb.kabupaten
                                                and aa.kecamatan = bb.kecamatan
                                                and aa.kelurahan = bb.kelurahan
                    left JOIN 
                    (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                            from tc_bast tb
                                where status != 0
                                and date_shipping = CURDATE()
                                and provinsi = '" . $parameter[0] . "'
                                and type_send = " . $type_send . "
                                group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                and aa.kabupaten = xx.kabupaten
                                                                                                and aa.kecamatan = xx.kecamatan
                                                                                                and aa.kelurahan = xx.kelurahan
                                                                                                and aa.type_send = xx.type_send
                                                ) cc ";
                } elseif ($tier == 3) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT COALESCE(sum(target),0) as target,COALESCE(sum(terkirim),0) as terkirim,
                    FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as persen,
                     COALESCE (CASE 
                         when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                         when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                         when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                     END, '#E03A50') as warna
                 from (
                 select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                CASE 
                    when aa.type_send = 1 then bb.bsb_qty
                    when aa.type_send = 2 then bb.bst_qty
                    when aa.type_send = 3 then bb.bpnt_qty
                END as target,COALESCE(xx.terkirim,0) as terkirim 
                    from ( 
                select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz	
                where date_plan = CURDATE()
                and provinsi = '" . $parameter[0] . "'
                and kabupaten = '" . $parameter[1] . "'
                and type_send = " . $type_send . ") aa 
                join 
                (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                from ms_provinsi_kpm mpk) bb on aa.provinsi = bb.provinsi
                                                and aa.kabupaten = bb.kabupaten
                                                and aa.kecamatan = bb.kecamatan
                                                and aa.kelurahan = bb.kelurahan
                    left JOIN 
                    (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                            from tc_bast tb
                                where status != 0
                                and date_shipping = CURDATE()
                                and provinsi = '" . $parameter[0] . "'
                                and kabupaten = '" . $parameter[1] . "'
                                and type_send = " . $type_send . "
                                group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                and aa.kabupaten = xx.kabupaten
                                                                                                and aa.kecamatan = xx.kecamatan
                                                                                                and aa.kelurahan = xx.kelurahan
                                                                                                and aa.type_send = xx.type_send
                                                ) cc ";
                } elseif ($tier == 4) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT COALESCE(sum(target),0) as target,COALESCE(sum(terkirim),0) as terkirim,
                    FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as persen,
                     COALESCE (CASE 
                         when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                         when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                         when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                     END, '#E03A50') as warna
                 from (
                 select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                CASE 
                    when aa.type_send = 1 then bb.bsb_qty
                    when aa.type_send = 2 then bb.bst_qty
                    when aa.type_send = 3 then bb.bpnt_qty
                END as target,COALESCE(xx.terkirim,0) as terkirim 
                    from ( 
                select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz	
                where date_plan = CURDATE()
                and provinsi = '" . $parameter[0] . "'
                and kabupaten = '" . $parameter[1] . "'
                and kecamatan = '" . $parameter[2] . "'
                and type_send = " . $type_send . ") aa 
                join 
                (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                from ms_provinsi_kpm mpk) bb on aa.provinsi = bb.provinsi
                                                and aa.kabupaten = bb.kabupaten
                                                and aa.kecamatan = bb.kecamatan
                                                and aa.kelurahan = bb.kelurahan
                    left JOIN 
                    (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                            from tc_bast tb
                                where status != 0
                                and date_shipping = CURDATE()
                                and provinsi = '" . $parameter[0] . "'
                                and kabupaten = '" . $parameter[1] . "'
                                and kecamatan = '" . $parameter[2] . "'
                                and type_send = " . $type_send . "
                                group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                and aa.kabupaten = xx.kabupaten
                                                                                                and aa.kecamatan = xx.kecamatan
                                                                                                and aa.kelurahan = xx.kelurahan
                                                                                                and aa.type_send = xx.type_send
                                                ) cc ";
                } else {
                }
            }
        } else { //all data
            if ($type_send == 0) {
                if ($tier == 1) {
                    if($expeditionId == NULL){
                        $sql = "SELECT COALESCE(sum(target),0) as target,COALESCE(sum(terkirim),0) as terkirim,
                                FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as persen,
                                COALESCE (CASE 
                                    when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                                    when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                                    when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                                END, '#E03A50') as warna
                            from (
                            select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                        CASE 
                            when aa.type_send = 1 then bb.bsb_qty
                            when aa.type_send = 2 then bb.bst_qty
                            when aa.type_send = 3 then bb.bpnt_qty
                        END as target,COALESCE(xx.terkirim,0) as terkirim 
                            from ( 
                        select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz) aa 
                        join 
                        (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                        from ms_provinsi_kpm mpk) bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan
                            left JOIN 
                            (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                                    from tc_bast tb
                                        where status != 0
                                        group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                        and aa.kabupaten = xx.kabupaten
                                                                                                        and aa.kecamatan = xx.kecamatan
                                                                                                        and aa.kelurahan = xx.kelurahan
                                                                                                        and aa.type_send = xx.type_send
                                                        ) cc";
                    }else{
                        $sql = "SELECT COALESCE(sum(target),0) as target,COALESCE(sum(terkirim),0) as terkirim,
                                FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as persen,
                                COALESCE (CASE 
                                    when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                                    when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                                    when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                                END, '#E03A50') as warna
                            from (
                            select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                        CASE 
                            when aa.type_send = 1 then bb.bsb_qty
                            when aa.type_send = 2 then bb.bst_qty
                            when aa.type_send = 3 then bb.bpnt_qty
                        END as target,COALESCE(xx.terkirim,0) as terkirim 
                            from ( 
                        select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz
                        	where provinsi in (select fullname  from ms_provinsi mp where expedition_id = ".$expeditionId.") ) aa 
                        join 
                        (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                        from ms_provinsi_kpm mpk
                        	where mpk.provinsi in (select fullname  from ms_provinsi mp where expedition_id = ".$expeditionId.")) bb on aa.provinsi = bb.provinsi
                                                        and aa.kabupaten = bb.kabupaten
                                                        and aa.kecamatan = bb.kecamatan
                                                        and aa.kelurahan = bb.kelurahan
                            left JOIN 
                            (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                                    from tc_bast tb
                                        where status != 0
                                        and provinsi  in (select fullname  from ms_provinsi mp where expedition_id = ".$expeditionId.")
                                        group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                        and aa.kabupaten = xx.kabupaten
                                                                                                        and aa.kecamatan = xx.kecamatan
                                                                                                        and aa.kelurahan = xx.kelurahan
                                                                                                        and aa.type_send = xx.type_send
                                                        ) cc";
                    }
                    
                } elseif ($tier == 2) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT COALESCE(sum(target),0) as target,COALESCE(sum(terkirim),0) as terkirim,
                    FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as persen,
                     COALESCE (CASE 
                         when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                         when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                         when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                     END, '#E03A50') as warna
                 from (
                 select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                CASE 
                    when aa.type_send = 1 then bb.bsb_qty
                    when aa.type_send = 2 then bb.bst_qty
                    when aa.type_send = 3 then bb.bpnt_qty
                END as target,COALESCE(xx.terkirim,0) as terkirim 
                    from ( 
                select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz	
                where provinsi = '" . $parameter[0] . "') aa 
                join 
                (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                from ms_provinsi_kpm mpk) bb on aa.provinsi = bb.provinsi
                                                and aa.kabupaten = bb.kabupaten
                                                and aa.kecamatan = bb.kecamatan
                                                and aa.kelurahan = bb.kelurahan
                    left JOIN 
                    (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                            from tc_bast tb
                                where status != 0
                                and provinsi = '" . $parameter[0] . "'
                                group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                and aa.kabupaten = xx.kabupaten
                                                                                                and aa.kecamatan = xx.kecamatan
                                                                                                and aa.kelurahan = xx.kelurahan
                                                                                                and aa.type_send = xx.type_send
                                                ) cc ";
                } elseif ($tier == 3) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT COALESCE(sum(target),0) as target,COALESCE(sum(terkirim),0) as terkirim,
                    FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as persen,
                     COALESCE (CASE 
                         when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                         when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                         when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                     END, '#E03A50') as warna
                 from (
                 select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                CASE 
                    when aa.type_send = 1 then bb.bsb_qty
                    when aa.type_send = 2 then bb.bst_qty
                    when aa.type_send = 3 then bb.bpnt_qty
                END as target,COALESCE(xx.terkirim,0) as terkirim 
                    from ( 
                select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz	
                where provinsi = '" . $parameter[0] . "'
                and kabupaten = '" . $parameter[1] . "') aa 
                join 
                (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                from ms_provinsi_kpm mpk) bb on aa.provinsi = bb.provinsi
                                                and aa.kabupaten = bb.kabupaten
                                                and aa.kecamatan = bb.kecamatan
                                                and aa.kelurahan = bb.kelurahan
                    left JOIN 
                    (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                            from tc_bast tb
                                where status != 0
                                and provinsi = '" . $parameter[0] . "'
                                and kabupaten = '" . $parameter[1] . "'
                                group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                and aa.kabupaten = xx.kabupaten
                                                                                                and aa.kecamatan = xx.kecamatan
                                                                                                and aa.kelurahan = xx.kelurahan
                                                                                                and aa.type_send = xx.type_send
                                                ) cc ";
                } elseif ($tier == 4) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT COALESCE(sum(target),0) as target,COALESCE(sum(terkirim),0) as terkirim,
                    FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as persen,
                     COALESCE (CASE 
                         when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                         when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                         when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                     END, '#E03A50') as warna
                 from (
                 select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                CASE 
                    when aa.type_send = 1 then bb.bsb_qty
                    when aa.type_send = 2 then bb.bst_qty
                    when aa.type_send = 3 then bb.bpnt_qty
                END as target,COALESCE(xx.terkirim,0) as terkirim 
                    from ( 
                select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz	
                where provinsi = '" . $parameter[0] . "'
                and kabupaten = '" . $parameter[1] . "'
                and kecamatan = '" . $parameter[2] . "') aa 
                join 
                (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                from ms_provinsi_kpm mpk) bb on aa.provinsi = bb.provinsi
                                                and aa.kabupaten = bb.kabupaten
                                                and aa.kecamatan = bb.kecamatan
                                                and aa.kelurahan = bb.kelurahan
                    left JOIN 
                    (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                            from tc_bast tb
                                where status != 0
                                and provinsi = '" . $parameter[0] . "'
                                and kabupaten = '" . $parameter[1] . "'
                                and kecamatan = '" . $parameter[2] . "'
                                group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                and aa.kabupaten = xx.kabupaten
                                                                                                and aa.kecamatan = xx.kecamatan
                                                                                                and aa.kelurahan = xx.kelurahan
                                                                                                and aa.type_send = xx.type_send
                                                ) cc ";
                } else {
                }
            } else {
                if ($tier == 1) {
                    $sql = "SELECT COALESCE(sum(target),0) as target,COALESCE(sum(terkirim),0) as terkirim,
                    FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as persen,
                     COALESCE (CASE 
                         when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                         when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                         when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                     END, '#E03A50') as warna
                from (
                select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
               CASE 
                   when aa.type_send = 1 then bb.bsb_qty
                   when aa.type_send = 2 then bb.bst_qty
                   when aa.type_send = 3 then bb.bpnt_qty
               END as target,COALESCE(xx.terkirim,0) as terkirim 
                   from ( 
               select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz	
               where type_send = " . $type_send . ") aa 
               join 
               (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
               from ms_provinsi_kpm mpk) bb on aa.provinsi = bb.provinsi
                                               and aa.kabupaten = bb.kabupaten
                                               and aa.kecamatan = bb.kecamatan
                                               and aa.kelurahan = bb.kelurahan
                   left JOIN 
                   (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                           from tc_bast tb
                               where status != 0
                               and type_send = " . $type_send . "
                               group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                               and aa.kabupaten = xx.kabupaten
                                                                                               and aa.kecamatan = xx.kecamatan
                                                                                               and aa.kelurahan = xx.kelurahan
                                                                                               and aa.type_send = xx.type_send
                                               ) cc";
                } elseif ($tier == 2) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT COALESCE(sum(target),0) as target,COALESCE(sum(terkirim),0) as terkirim,
                    FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as persen,
                     COALESCE (CASE 
                         when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                         when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                         when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                     END, '#E03A50') as warna
                 from (
                 select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                CASE 
                    when aa.type_send = 1 then bb.bsb_qty
                    when aa.type_send = 2 then bb.bst_qty
                    when aa.type_send = 3 then bb.bpnt_qty
                END as target,COALESCE(xx.terkirim,0) as terkirim 
                    from ( 
                select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz	
                where provinsi = '" . $parameter[0] . "'
                and type_send = " . $type_send . ") aa 
                join 
                (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                from ms_provinsi_kpm mpk) bb on aa.provinsi = bb.provinsi
                                                and aa.kabupaten = bb.kabupaten
                                                and aa.kecamatan = bb.kecamatan
                                                and aa.kelurahan = bb.kelurahan
                    left JOIN 
                    (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                            from tc_bast tb
                                where status != 0
                                and provinsi = '" . $parameter[0] . "'
                                and type_send = " . $type_send . "
                                group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                and aa.kabupaten = xx.kabupaten
                                                                                                and aa.kecamatan = xx.kecamatan
                                                                                                and aa.kelurahan = xx.kelurahan
                                                                                                and aa.type_send = xx.type_send
                                                ) cc ";
                } elseif ($tier == 3) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT COALESCE(sum(target),0) as target,COALESCE(sum(terkirim),0) as terkirim,
                    FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as persen,
                     COALESCE (CASE 
                         when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                         when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                         when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                     END, '#E03A50') as warna
                 from (
                 select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                CASE 
                    when aa.type_send = 1 then bb.bsb_qty
                    when aa.type_send = 2 then bb.bst_qty
                    when aa.type_send = 3 then bb.bpnt_qty
                END as target,COALESCE(xx.terkirim,0) as terkirim 
                    from ( 
                select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz	
                where provinsi = '" . $parameter[0] . "'
                and kabupaten = '" . $parameter[1] . "'
                and type_send = " . $type_send . ") aa 
                join 
                (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                from ms_provinsi_kpm mpk) bb on aa.provinsi = bb.provinsi
                                                and aa.kabupaten = bb.kabupaten
                                                and aa.kecamatan = bb.kecamatan
                                                and aa.kelurahan = bb.kelurahan
                    left JOIN 
                    (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                            from tc_bast tb
                                where status != 0
                                and provinsi = '" . $parameter[0] . "'
                                and kabupaten = '" . $parameter[1] . "'
                                and type_send = " . $type_send . "
                                group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                and aa.kabupaten = xx.kabupaten
                                                                                                and aa.kecamatan = xx.kecamatan
                                                                                                and aa.kelurahan = xx.kelurahan
                                                                                                and aa.type_send = xx.type_send
                                                ) cc ";
                } elseif ($tier == 4) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT COALESCE(sum(target),0) as target,COALESCE(sum(terkirim),0) as terkirim,
                    FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as persen,
                     COALESCE (CASE 
                         when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                         when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                         when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                     END, '#E03A50') as warna
                 from (
                 select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                CASE 
                    when aa.type_send = 1 then bb.bsb_qty
                    when aa.type_send = 2 then bb.bst_qty
                    when aa.type_send = 3 then bb.bpnt_qty
                END as target,COALESCE(xx.terkirim,0) as terkirim 
                    from ( 
                select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz	
                where provinsi = '" . $parameter[0] . "'
                and kabupaten = '" . $parameter[1] . "'
                and kecamatan = '" . $parameter[2] . "'
                and type_send = " . $type_send . ") aa 
                join 
                (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                from ms_provinsi_kpm mpk) bb on aa.provinsi = bb.provinsi
                                                and aa.kabupaten = bb.kabupaten
                                                and aa.kecamatan = bb.kecamatan
                                                and aa.kelurahan = bb.kelurahan
                    left JOIN 
                    (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                            from tc_bast tb
                                where status != 0
                                and provinsi = '" . $parameter[0] . "'
                                and kabupaten = '" . $parameter[1] . "'
                                and kecamatan = '" . $parameter[2] . "'
                                and type_send = " . $type_send . "
                                group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                and aa.kabupaten = xx.kabupaten
                                                                                                and aa.kecamatan = xx.kecamatan
                                                                                                and aa.kelurahan = xx.kelurahan
                                                                                                and aa.type_send = xx.type_send
                                                ) cc ";
                } else {
                }
            }
        }
        $query = $this->db->query($sql);
        return $query->row();
    }

    function totalRtt($duration, $tier, $type_send, $location,$expeditionId)
    {
        $sql = '';
        if ($duration == 1) {
            if ($type_send == 0) {
                if ($tier == 1) {
                    if($expeditionId == NULL){
                        $sql = "SELECT ww.target,ss.scan as terkirim,
                                FORMAT(COALESCE(ROUND(((sum(scan)/sum(target))*100),1),0),1,'de_DE') as persen ,
                                CASE 
                                            when ((sum(scan)/sum(target))*100) > 80 then '#2E7F09'
                                            when ((sum(scan)/sum(target))*100) <= 80 and ((sum(scan)/sum(target))*100) >=30  then '#2DBAC3'
                                            when ((sum(scan)/sum(target))*100) < 30  then '#E03A50'
                                        END as warna
                            from (                                                                
                            select 1 as id, sum(target) as target from ( 
                                select a.*,
                                CASE 
                                        when a.type_send = 1 then c.bsb_qty
                                        when a.type_send = 2 then c.bst_qty
                                        when a.type_send = 3 then c.bpnt_qty
                                end target
                                from (                                                            
                                SELECT DISTINCT provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                                from tc_bast_kelurahan tbk ) a
                                join
                                (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                                bst_qty,bpnt_qty from ms_provinsi_kpm mpk  ) c on a.provinsi = c.provinsi
                                                    and a.kabupaten = c.kabupaten
                                                    and a.kecamatan = c.kecamatan
                                                    and a.kelurahan = c.kelurahan ) cc) ww
                                join				
                            ( select 1 as id, COALESCE(sum(target),0) as scan from ( 
                                select a.*,
                                CASE 
                                        when a.type_send = 1 then c.bsb_qty
                                        when a.type_send = 2 then c.bst_qty
                                        when a.type_send = 3 then c.bpnt_qty
                                end target
                                from (                                                            
                                SELECT  bast_code,provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                                from tc_bast_kelurahan tbk ) a
                                    join 
                                    (select * from tc_back_office tbo
                                        where DATE_FORMAT(tbo.created_date,'%Y-%m-%d') = CURDATE()) b on a.bast_code = b.bast 
                                join
                                (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                                bst_qty,bpnt_qty from ms_provinsi_kpm mpk  ) c on a.provinsi = c.provinsi
                                                    and a.kabupaten = c.kabupaten
                                                    and a.kecamatan = c.kecamatan
                                                    and a.kelurahan = c.kelurahan ) cc) ss on ww.id = ss.id";
                    }else{
                        $sql = "SELECT ww.target,ss.scan as terkirim,
                                FORMAT(COALESCE(ROUND(((sum(scan)/sum(target))*100),1),0),1,'de_DE') as persen ,
                                CASE 
                                            when ((sum(scan)/sum(target))*100) > 80 then '#2E7F09'
                                            when ((sum(scan)/sum(target))*100) <= 80 and ((sum(scan)/sum(target))*100) >=30  then '#2DBAC3'
                                            when ((sum(scan)/sum(target))*100) < 30  then '#E03A50'
                                        END as warna
                            from (                                                                
                            select 1 as id, sum(target) as target from ( 
                                select a.*,
                                CASE 
                                        when a.type_send = 1 then c.bsb_qty
                                        when a.type_send = 2 then c.bst_qty
                                        when a.type_send = 3 then c.bpnt_qty
                                end target
                                from (                                                            
                                SELECT DISTINCT provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                                from tc_bast_kelurahan tbk
                                                where provinsi in (select fullname  from ms_provinsi mp where expedition_id = ".$expeditionId.")) a
                                join
                                (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                                bst_qty,bpnt_qty from ms_provinsi_kpm mpk
                                	where provinsi in (select fullname  from ms_provinsi mp where expedition_id = ".$expeditionId.")	
                                ) c on a.provinsi = c.provinsi
                                                    and a.kabupaten = c.kabupaten
                                                    and a.kecamatan = c.kecamatan
                                                    and a.kelurahan = c.kelurahan ) cc) ww
                                join				
                            ( select 1 as id, COALESCE(sum(target),0) as scan from ( 
                                select a.*,
                                CASE 
                                        when a.type_send = 1 then c.bsb_qty
                                        when a.type_send = 2 then c.bst_qty
                                        when a.type_send = 3 then c.bpnt_qty
                                end target
                                from (                                                            
                                SELECT  bast_code,provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                                from tc_bast_kelurahan tbk 
                                                	where provinsi in (select fullname  from ms_provinsi mp where expedition_id = ".$expeditionId.")) a
                                    join 
                                    (select * from tc_back_office tbo
                                        where DATE_FORMAT(tbo.created_date,'%Y-%m-%d') = CURDATE()) b on a.bast_code = b.bast 
                                join
                                (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                                bst_qty,bpnt_qty from ms_provinsi_kpm mpk 
                                	where provinsi in (select fullname  from ms_provinsi mp where expedition_id = ".$expeditionId.")
                                ) c on a.provinsi = c.provinsi
                                                    and a.kabupaten = c.kabupaten
                                                    and a.kecamatan = c.kecamatan
                                                    and a.kelurahan = c.kelurahan ) cc) ss on ww.id = ss.id";
                    }
                    
                } elseif ($tier == 2) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT ww.target,ss.scan as terkirim,
                    FORMAT(COALESCE(ROUND(((sum(scan)/sum(target))*100),1),0),1,'de_DE') as persen ,
                    CASE 
                                  when ((sum(scan)/sum(target))*100) > 80 then '#2E7F09'
                                  when ((sum(scan)/sum(target))*100) <= 80 and ((sum(scan)/sum(target))*100) >=30  then '#2DBAC3'
                                  when ((sum(scan)/sum(target))*100) < 30  then '#E03A50'
                              END as warna
                from (                                                                
                  select 1 as id, sum(target) as target from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT DISTINCT provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where provinsi= '" . $parameter[0] . "') a
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk 
                     	where provinsi = '" . $parameter[0] . "') c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ww
                     join				
                   ( select 1 as id, COALESCE(sum(target),0) as scan from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT  bast_code,provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where provinsi = '" . $parameter[0] . "') a
                         join 
                         (select * from tc_back_office tbo
                             where DATE_FORMAT(tbo.created_date,'%Y-%m-%d') = CURDATE()) b on a.bast_code = b.bast 
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk 
                     where provinsi = '" . $parameter[0] . "') c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ss on ww.id = ss.id";
                } elseif ($tier == 3) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT ww.target,ss.scan as terkirim,
                    FORMAT(COALESCE(ROUND(((sum(scan)/sum(target))*100),1),0),1,'de_DE') as persen ,
                    CASE 
                                  when ((sum(scan)/sum(target))*100) > 80 then '#2E7F09'
                                  when ((sum(scan)/sum(target))*100) <= 80 and ((sum(scan)/sum(target))*100) >=30  then '#2DBAC3'
                                  when ((sum(scan)/sum(target))*100) < 30  then '#E03A50'
                              END as warna
                from (                                                                
                  select 1 as id, sum(target) as target from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT DISTINCT provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where provinsi= '" . $parameter[0] . "'
                                     and kabupaten = '" . $parameter[1] . "') a
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk 
                     	where provinsi = '" . $parameter[0] . "'
                         and kabupaten = '" . $parameter[1] . "') c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ww
                     join				
                   ( select 1 as id, COALESCE(sum(target),0) as scan from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT  bast_code,provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where provinsi = '" . $parameter[0] . "'
                                     and kabupaten = '" . $parameter[1] . "') a
                         join 
                         (select * from tc_back_office tbo
                             where DATE_FORMAT(tbo.created_date,'%Y-%m-%d') = CURDATE()) b on a.bast_code = b.bast 
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk 
                     where provinsi = '" . $parameter[0] . "'
                        and kabupaten = '" . $parameter[1] . "') c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ss on ww.id = ss.id";
                } elseif ($tier == 4) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT ww.target,ss.scan as terkirim,
                    FORMAT(COALESCE(ROUND(((sum(scan)/sum(target))*100),1),0),1,'de_DE') as persen ,
                    CASE 
                                  when ((sum(scan)/sum(target))*100) > 80 then '#2E7F09'
                                  when ((sum(scan)/sum(target))*100) <= 80 and ((sum(scan)/sum(target))*100) >=30  then '#2DBAC3'
                                  when ((sum(scan)/sum(target))*100) < 30  then '#E03A50'
                              END as warna
                from (                                                                
                  select 1 as id, sum(target) as target from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT DISTINCT provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where provinsi= '" . $parameter[0] . "'
                                     and kabupaten = '" . $parameter[1] . "'
                                     and kecamatan = '" . $parameter[2] . "') a
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk 
                     	where provinsi = '" . $parameter[0] . "'
                         and kabupaten = '" . $parameter[1] . "'
                         and kecamatan = '" . $parameter[2] . "') c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ww
                     join				
                   ( select 1 as id, COALESCE(sum(target),0) as scan from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT  bast_code,provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where provinsi = '" . $parameter[0] . "'
                                     and kabupaten = '" . $parameter[1] . "'
                                     and kecamatan = '" . $parameter[2] . "') a
                         join 
                         (select * from tc_back_office tbo
                             where DATE_FORMAT(tbo.created_date,'%Y-%m-%d') = CURDATE()) b on a.bast_code = b.bast 
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk 
                     where provinsi = '" . $parameter[0] . "'
                        and kabupaten = '" . $parameter[1] . "'
                        and kecamatan = '" . $parameter[2] . "') c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ss on ww.id = ss.id";
                } else {
                }
            } else {
                if ($tier == 1) {
                    $sql = "SELECT ww.target,ss.scan as terkirim,
                    FORMAT(COALESCE(ROUND(((sum(scan)/sum(target))*100),1),0),1,'de_DE') as persen ,
                    CASE 
                                  when ((sum(scan)/sum(target))*100) > 80 then '#2E7F09'
                                  when ((sum(scan)/sum(target))*100) <= 80 and ((sum(scan)/sum(target))*100) >=30  then '#2DBAC3'
                                  when ((sum(scan)/sum(target))*100) < 30  then '#E03A50'
                              END as warna
                from (                                                                
                  select 1 as id, sum(target) as target from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT DISTINCT provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where type_send = " . $type_send . ") a
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk  ) c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ww
                     join				
                   ( select 1 as id, COALESCE(sum(target),0) as scan from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT  bast_code,provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where type_send = " . $type_send . ") a
                         join 
                         (select * from tc_back_office tbo
                             where DATE_FORMAT(tbo.created_date,'%Y-%m-%d') = CURDATE()) b on a.bast_code = b.bast 
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk  ) c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ss on ww.id = ss.id";
                } elseif ($tier == 2) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT ww.target,ss.scan as terkirim,
                    FORMAT(COALESCE(ROUND(((sum(scan)/sum(target))*100),1),0),1,'de_DE') as persen ,
                    CASE 
                                  when ((sum(scan)/sum(target))*100) > 80 then '#2E7F09'
                                  when ((sum(scan)/sum(target))*100) <= 80 and ((sum(scan)/sum(target))*100) >=30  then '#2DBAC3'
                                  when ((sum(scan)/sum(target))*100) < 30  then '#E03A50'
                              END as warna
                from (                                                                
                  select 1 as id, sum(target) as target from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT DISTINCT provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where provinsi= '" . $parameter[0] . "'
                                     and type_send = " . $type_send . ") a
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk 
                     	where provinsi = '" . $parameter[0] . "') c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ww
                     join				
                   ( select 1 as id, COALESCE(sum(target),0) as scan from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT  bast_code,provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where provinsi = '" . $parameter[0] . "'
                                     and type_send = " . $type_send . ") a
                         join 
                         (select * from tc_back_office tbo
                             where DATE_FORMAT(tbo.created_date,'%Y-%m-%d') = CURDATE()) b on a.bast_code = b.bast 
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk 
                     where provinsi = '" . $parameter[0] . "') c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ss on ww.id = ss.id";
                } elseif ($tier == 3) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT ww.target,ss.scan as terkirim,
                    FORMAT(COALESCE(ROUND(((sum(scan)/sum(target))*100),1),0),1,'de_DE') as persen ,
                    CASE 
                                  when ((sum(scan)/sum(target))*100) > 80 then '#2E7F09'
                                  when ((sum(scan)/sum(target))*100) <= 80 and ((sum(scan)/sum(target))*100) >=30  then '#2DBAC3'
                                  when ((sum(scan)/sum(target))*100) < 30  then '#E03A50'
                              END as warna
                from (                                                                
                  select 1 as id, sum(target) as target from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT DISTINCT provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where provinsi= '" . $parameter[0] . "'
                                     and kabupaten = '" . $parameter[1] . "'
                                     and type_send = " . $type_send . ") a
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk 
                     	where provinsi = '" . $parameter[0] . "'
                         and kabupaten = '" . $parameter[1] . "') c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ww
                     join				
                   ( select 1 as id, COALESCE(sum(target),0) as scan from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT  bast_code,provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where provinsi = '" . $parameter[0] . "'
                                     and kabupaten = '" . $parameter[1] . "'
                                     and type_send = " . $type_send . ") a
                         join 
                         (select * from tc_back_office tbo
                             where DATE_FORMAT(tbo.created_date,'%Y-%m-%d') = CURDATE()) b on a.bast_code = b.bast 
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk 
                     where provinsi = '" . $parameter[0] . "'
                     and kabupaten = '" . $parameter[1] . "') c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ss on ww.id = ss.id";
                } elseif ($tier == 4) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT ww.target,ss.scan as terkirim,
                    FORMAT(COALESCE(ROUND(((sum(scan)/sum(target))*100),1),0),1,'de_DE') as persen ,
                    CASE 
                                  when ((sum(scan)/sum(target))*100) > 80 then '#2E7F09'
                                  when ((sum(scan)/sum(target))*100) <= 80 and ((sum(scan)/sum(target))*100) >=30  then '#2DBAC3'
                                  when ((sum(scan)/sum(target))*100) < 30  then '#E03A50'
                              END as warna
                from (                                                                
                  select 1 as id, sum(target) as target from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT DISTINCT provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where provinsi= '" . $parameter[0] . "'
                                     and kabupaten = '" . $parameter[1] . "'
                                     and kecamatan = '" . $parameter[2] . "'
                                     and type_send = " . $type_send . ") a
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk 
                     	where provinsi = '" . $parameter[0] . "'
                         and kabupaten = '" . $parameter[1] . "'
                         and kecamatan = '" . $parameter[2] . "') c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ww
                     join				
                   ( select 1 as id, COALESCE(sum(target),0) as scan from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT  bast_code,provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where provinsi = '" . $parameter[0] . "'
                                     and kabupaten = '" . $parameter[1] . "'
                                     and kecamatan = '" . $parameter[2] . "'
                                     and type_send = " . $type_send . ") a
                         join 
                         (select * from tc_back_office tbo
                             where DATE_FORMAT(tbo.created_date,'%Y-%m-%d') = CURDATE()) b on a.bast_code = b.bast 
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk 
                     where provinsi = '" . $parameter[0] . "'
                     and kabupaten = '" . $parameter[1] . "'
                     and kecamatan = '" . $parameter[2] . "') c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ss on ww.id = ss.id";
                } else {
                }
            }
        } else {
            if ($type_send == 0) {
                if ($tier == 1) {
                    if($expeditionId == NULL){
                        $sql = "SELECT ww.target,ss.scan as terkirim,
                                FORMAT(COALESCE(ROUND(((sum(scan)/sum(target))*100),1),0),1,'de_DE') as persen ,
                                CASE 
                                            when ((sum(scan)/sum(target))*100) > 80 then '#2E7F09'
                                            when ((sum(scan)/sum(target))*100) <= 80 and ((sum(scan)/sum(target))*100) >=30  then '#2DBAC3'
                                            when ((sum(scan)/sum(target))*100) < 30  then '#E03A50'
                                        END as warna
                            from (                                                                
                            select 1 as id, sum(target) as target from ( 
                                select a.*,
                                CASE 
                                        when a.type_send = 1 then c.bsb_qty
                                        when a.type_send = 2 then c.bst_qty
                                        when a.type_send = 3 then c.bpnt_qty
                                end target
                                from (                                                            
                                SELECT DISTINCT provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                                from tc_bast_kelurahan tbk) a
                                join
                                (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                                bst_qty,bpnt_qty from ms_provinsi_kpm mpk  ) c on a.provinsi = c.provinsi
                                                    and a.kabupaten = c.kabupaten
                                                    and a.kecamatan = c.kecamatan
                                                    and a.kelurahan = c.kelurahan ) cc) ww
                                join				
                            ( select 1 as id, COALESCE(sum(target),0) as scan from ( 
                                select a.*,
                                CASE 
                                        when a.type_send = 1 then c.bsb_qty
                                        when a.type_send = 2 then c.bst_qty
                                        when a.type_send = 3 then c.bpnt_qty
                                end target
                                from (                                                            
                                SELECT  bast_code,provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                                from tc_bast_kelurahan tbk) a
                                    join 
                                    (select * from tc_back_office tbo ) b on a.bast_code = b.bast 
                                join
                                (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                                bst_qty,bpnt_qty from ms_provinsi_kpm mpk  ) c on a.provinsi = c.provinsi
                                                    and a.kabupaten = c.kabupaten
                                                    and a.kecamatan = c.kecamatan
                                                    and a.kelurahan = c.kelurahan ) cc) ss on ww.id = ss.id";
                    }else{
                        $sql = "SELECT ww.target,ss.scan as terkirim,
                                FORMAT(COALESCE(ROUND(((sum(scan)/sum(target))*100),1),0),1,'de_DE') as persen ,
                                CASE 
                                            when ((sum(scan)/sum(target))*100) > 80 then '#2E7F09'
                                            when ((sum(scan)/sum(target))*100) <= 80 and ((sum(scan)/sum(target))*100) >=30  then '#2DBAC3'
                                            when ((sum(scan)/sum(target))*100) < 30  then '#E03A50'
                                        END as warna
                            from (                                                                
                            select 1 as id, sum(target) as target from ( 
                                select a.*,
                                CASE 
                                        when a.type_send = 1 then c.bsb_qty
                                        when a.type_send = 2 then c.bst_qty
                                        when a.type_send = 3 then c.bpnt_qty
                                end target
                                from (                                                            
                                SELECT DISTINCT provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                                from tc_bast_kelurahan tbk
                                                	where provinsi  in (select fullname  from ms_provinsi mp where expedition_id = ".$expeditionId.")	
                                                ) a
                                join
                                (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                                bst_qty,bpnt_qty from ms_provinsi_kpm mpk where provinsi in (select fullname  from ms_provinsi mp where expedition_id = ".$expeditionId.") ) c on a.provinsi = c.provinsi
                                                    and a.kabupaten = c.kabupaten
                                                    and a.kecamatan = c.kecamatan
                                                    and a.kelurahan = c.kelurahan ) cc) ww
                                join				
                            ( select 1 as id, COALESCE(sum(target),0) as scan from ( 
                                select a.*,
                                CASE 
                                        when a.type_send = 1 then c.bsb_qty
                                        when a.type_send = 2 then c.bst_qty
                                        when a.type_send = 3 then c.bpnt_qty
                                end target
                                from (                                                            
                                SELECT  bast_code,provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                                from tc_bast_kelurahan tbk where provinsi in (select fullname  from ms_provinsi mp where expedition_id = ".$expeditionId.") ) a
                                    join 
                                    (select * from tc_back_office tbo ) b on a.bast_code = b.bast 
                                join
                                (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                                bst_qty,bpnt_qty from ms_provinsi_kpm mpk  
                                	where provinsi in (select fullname  from ms_provinsi mp where expedition_id = ".$expeditionId.")) c on a.provinsi = c.provinsi
                                                    and a.kabupaten = c.kabupaten
                                                    and a.kecamatan = c.kecamatan
                                                    and a.kelurahan = c.kelurahan ) cc) ss on ww.id = ss.id";
                    }
                    
                } elseif ($tier == 2) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT ww.target,ss.scan as terkirim,
                    FORMAT(COALESCE(ROUND(((sum(scan)/sum(target))*100),1),0),1,'de_DE') as persen ,
                    CASE 
                                  when ((sum(scan)/sum(target))*100) > 80 then '#2E7F09'
                                  when ((sum(scan)/sum(target))*100) <= 80 and ((sum(scan)/sum(target))*100) >=30  then '#2DBAC3'
                                  when ((sum(scan)/sum(target))*100) < 30  then '#E03A50'
                              END as warna
                from (                                                                
                  select 1 as id, sum(target) as target from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT DISTINCT provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where provinsi= '" . $parameter[0] . "') a
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk 
                     	where provinsi = '" . $parameter[0] . "') c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ww
                     join				
                   ( select 1 as id, COALESCE(sum(target),0) as scan from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT  bast_code,provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where provinsi = '" . $parameter[0] . "') a
                         join 
                         (select * from tc_back_office tbo) b on a.bast_code = b.bast 
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk 
                     where provinsi = '" . $parameter[0] . "') c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ss on ww.id = ss.id";
                } elseif ($tier == 3) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT ww.target,ss.scan as terkirim,
                    FORMAT(COALESCE(ROUND(((sum(scan)/sum(target))*100),1),0),1,'de_DE') as persen ,
                    CASE 
                                  when ((sum(scan)/sum(target))*100) > 80 then '#2E7F09'
                                  when ((sum(scan)/sum(target))*100) <= 80 and ((sum(scan)/sum(target))*100) >=30  then '#2DBAC3'
                                  when ((sum(scan)/sum(target))*100) < 30  then '#E03A50'
                              END as warna
                from (                                                                
                  select 1 as id, sum(target) as target from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT DISTINCT provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where provinsi= '" . $parameter[0] . "'
                                     and kabupaten = '" . $parameter[1] . "') a
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk 
                     	where provinsi = '" . $parameter[0] . "'
                         and kabupaten = '" . $parameter[1] . "') c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ww
                     join				
                   ( select 1 as id, COALESCE(sum(target),0) as scan from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT  bast_code,provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where provinsi = '" . $parameter[0] . "'
                                     and kabupaten = '" . $parameter[1] . "') a
                         join 
                         (select * from tc_back_office tbo) b on a.bast_code = b.bast 
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk 
                     where provinsi = '" . $parameter[0] . "'
                     and kabupaten = '" . $parameter[1] . "') c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ss on ww.id = ss.id";
                } elseif ($tier == 4) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT ww.target,ss.scan as terkirim,
                    FORMAT(COALESCE(ROUND(((sum(scan)/sum(target))*100),1),0),1,'de_DE') as persen ,
                    CASE 
                                  when ((sum(scan)/sum(target))*100) > 80 then '#2E7F09'
                                  when ((sum(scan)/sum(target))*100) <= 80 and ((sum(scan)/sum(target))*100) >=30  then '#2DBAC3'
                                  when ((sum(scan)/sum(target))*100) < 30  then '#E03A50'
                              END as warna
                from (                                                                
                  select 1 as id, sum(target) as target from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT DISTINCT provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where provinsi= '" . $parameter[0] . "'
                                     and kabupaten = '" . $parameter[1] . "'
                                     and kecamatan = '" . $parameter[2] . "') a
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk 
                     	where provinsi = '" . $parameter[0] . "'
                         and kabupaten = '" . $parameter[1] . "'
                         and kecamatan = '" . $parameter[2] . "') c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ww
                     join				
                   ( select 1 as id, COALESCE(sum(target),0) as scan from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT  bast_code,provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where provinsi = '" . $parameter[0] . "'
                                     and kabupaten = '" . $parameter[1] . "'
                                     and kecamatan = '" . $parameter[2] . "') a
                         join 
                         (select * from tc_back_office tbo) b on a.bast_code = b.bast 
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk 
                     where provinsi = '" . $parameter[0] . "'
                     and kabupaten = '" . $parameter[1] . "'
                     and kecamatan = '" . $parameter[2] . "') c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ss on ww.id = ss.id";
                } else {
                }
            } else {
                if ($tier == 1) {
                    $sql = "SELECT ww.target,ss.scan as terkirim,
                    FORMAT(COALESCE(ROUND(((sum(scan)/sum(target))*100),1),0),1,'de_DE') as persen ,
                    CASE 
                                  when ((sum(scan)/sum(target))*100) > 80 then '#2E7F09'
                                  when ((sum(scan)/sum(target))*100) <= 80 and ((sum(scan)/sum(target))*100) >=30  then '#2DBAC3'
                                  when ((sum(scan)/sum(target))*100) < 30  then '#E03A50'
                              END as warna
                from (                                                                
                  select 1 as id, sum(target) as target from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT DISTINCT provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where type_send = " . $type_send . ") a
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk  ) c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ww
                     join				
                   ( select 1 as id, COALESCE(sum(target),0) as scan from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT  bast_code,provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where type_send = " . $type_send . ") a
                         join 
                         (select * from tc_back_office tbo ) b on a.bast_code = b.bast 
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk  ) c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ss on ww.id = ss.id";
                } elseif ($tier == 2) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT ww.target,ss.scan as terkirim,
                    FORMAT(COALESCE(ROUND(((sum(scan)/sum(target))*100),1),0),1,'de_DE') as persen ,
                    CASE 
                                  when ((sum(scan)/sum(target))*100) > 80 then '#2E7F09'
                                  when ((sum(scan)/sum(target))*100) <= 80 and ((sum(scan)/sum(target))*100) >=30  then '#2DBAC3'
                                  when ((sum(scan)/sum(target))*100) < 30  then '#E03A50'
                              END as warna
                from (                                                                
                  select 1 as id, sum(target) as target from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT DISTINCT provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where provinsi= '" . $parameter[0] . "'
                                     and type_send = " . $type_send . ") a
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk 
                     	where provinsi = '" . $parameter[0] . "') c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ww
                     join				
                   ( select 1 as id, COALESCE(sum(target),0) as scan from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT  bast_code,provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where provinsi = '" . $parameter[0] . "'
                                     and type_send = " . $type_send . ") a
                         join 
                         (select * from tc_back_office tbo) b on a.bast_code = b.bast 
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk 
                     where provinsi = '" . $parameter[0] . "') c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ss on ww.id = ss.id";
                } elseif ($tier == 3) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT ww.target,ss.scan as terkirim,
                    FORMAT(COALESCE(ROUND(((sum(scan)/sum(target))*100),1),0),1,'de_DE') as persen ,
                    CASE 
                                  when ((sum(scan)/sum(target))*100) > 80 then '#2E7F09'
                                  when ((sum(scan)/sum(target))*100) <= 80 and ((sum(scan)/sum(target))*100) >=30  then '#2DBAC3'
                                  when ((sum(scan)/sum(target))*100) < 30  then '#E03A50'
                              END as warna
                from (                                                                
                  select 1 as id, sum(target) as target from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT DISTINCT provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where provinsi= '" . $parameter[0] . "'
                                     and kabupaten = '" . $parameter[1] . "'
                                     and type_send = " . $type_send . ") a
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk 
                     	where provinsi = '" . $parameter[0] . "'
                         and kabupaten = '" . $parameter[1] . "') c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ww
                     join				
                   ( select 1 as id, COALESCE(sum(target),0) as scan from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT  bast_code,provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where provinsi = '" . $parameter[0] . "'
                                     and kabupaten = '" . $parameter[1] . "'
                                     and type_send = " . $type_send . ") a
                         join 
                         (select * from tc_back_office tbo) b on a.bast_code = b.bast 
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk 
                     where provinsi = '" . $parameter[0] . "'
                     and kabupaten = '" . $parameter[1] . "') c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ss on ww.id = ss.id";
                } elseif ($tier == 4) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT ww.target,ss.scan as terkirim,
                    FORMAT(COALESCE(ROUND(((sum(scan)/sum(target))*100),1),0),1,'de_DE') as persen ,
                    CASE 
                                  when ((sum(scan)/sum(target))*100) > 80 then '#2E7F09'
                                  when ((sum(scan)/sum(target))*100) <= 80 and ((sum(scan)/sum(target))*100) >=30  then '#2DBAC3'
                                  when ((sum(scan)/sum(target))*100) < 30  then '#E03A50'
                              END as warna
                from (                                                                
                  select 1 as id, sum(target) as target from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT DISTINCT provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where provinsi= '" . $parameter[0] . "'
                                     and kabupaten = '" . $parameter[1] . "'
                                     and kecamatan = '" . $parameter[2] . "'
                                     and type_send = " . $type_send . ") a
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk 
                     	where provinsi = '" . $parameter[0] . "'
                         and kabupaten = '" . $parameter[1] . "'
                         and kecamatan = '" . $parameter[2] . "') c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ww
                     join				
                   ( select 1 as id, COALESCE(sum(target),0) as scan from ( 
                    select a.*,
                     CASE 
                             when a.type_send = 1 then c.bsb_qty
                             when a.type_send = 2 then c.bst_qty
                             when a.type_send = 3 then c.bpnt_qty
                     end target
                     from (                                                            
                     SELECT  bast_code,provinsi,kabupaten,kecamatan,kelurahan,type_send 
                                     from tc_bast_kelurahan tbk
                                     where provinsi = '" . $parameter[0] . "'
                                     and kabupaten = '" . $parameter[1] . "'
                                     and kecamatan = '" . $parameter[2] . "'
                                     and type_send = " . $type_send . ") a
                         join 
                         (select * from tc_back_office tbo) b on a.bast_code = b.bast 
                      join
                     (SELECT provinsi,kabupaten,kecamatan,kelurahan,bsb_qty,
                     bst_qty,bpnt_qty from ms_provinsi_kpm mpk 
                     where provinsi = '" . $parameter[0] . "'
                     and kabupaten = '" . $parameter[1] . "'
                     and kecamatan = '" . $parameter[2] . "') c on a.provinsi = c.provinsi
                                         and a.kabupaten = c.kabupaten
                                         and a.kecamatan = c.kecamatan
                                         and a.kelurahan = c.kelurahan ) cc) ss on ww.id = ss.id";
                } else {
                }
            }
        }
        $query = $this->db->query($sql);
        return $query->row();
    }

    function dataDocumentasi($duration, $tier, $type_send, $location,$expeditionId)
    {
        $sql = '';
        if ($duration == 1) {
            if ($type_send == 0) {
                if ($tier == 1) {
                    if($expeditionId == NULL){
                        $sql = "SELECT dd.provinsi as location,dd.salur,dd.bast,dd.warna,ee.dtt,ee.dtt as rtt FROM (														
                                    SELECT cc.provinsi ,FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as salur,
                                            FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as bast,
                                            CASE 
                                                when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                                                when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                                                when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                                            END as warna
                                        from (
                                        select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                                    CASE 
                                        when aa.type_send = 1 then bb.bsb_qty
                                        when aa.type_send = 2 then bb.bst_qty
                                        when aa.type_send = 3 then bb.bpnt_qty
                                    END as target,COALESCE(xx.terkirim,0) as terkirim 
                                        from ( 
                                    select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz
                                        where type_send != 0) aa 
                                    join 
                                    (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                                    from ms_provinsi_kpm mpk) bb on aa.provinsi = bb.provinsi
                                                                    and aa.kabupaten = bb.kabupaten
                                                                    and aa.kecamatan = bb.kecamatan
                                                                    and aa.kelurahan = bb.kelurahan
                                        left JOIN 
                                        (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                                                from tc_bast tb
                                                    where status != 0
                                                    and date_shipping = CURDATE()
                                                    and type_send != 0
                                                    group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                                    and aa.kabupaten = xx.kabupaten
                                                                                                                    and aa.kecamatan = xx.kecamatan
                                                                                                                    and aa.kelurahan = xx.kelurahan
                                                                                                                    and aa.type_send = xx.type_send
                                                                    ) cc
                                                                    GROUP BY cc.provinsi) dd
                                left JOIN             
                                    (select aa.provinsi,FORMAT(COALESCE(ROUND((COALESCE(bb.scan,0)/aa.dtt)*100),0),1,'de_DE') as dtt from (
                                    select provinsi,count(*) as dtt from tc_bast_kelurahan tbk 
                                        where type_send != 0
                                            group by provinsi) aa
                                    left join 
                                    (SELECT tbk.provinsi,tbk.kabupaten,count(*) scan,tbk.type_send from tc_back_office tbo 
                                        join tc_bast_kelurahan tbk on tbo.bast = tbk.bast_code 
                                                where DATE_FORMAT(tbo.created_date,'%Y-%m-%d') = CURDATE() 
                                                and tbk.type_send != 0
                                            group by tbk.provinsi ) bb on aa.provinsi = bb.provinsi) ee on dd.provinsi = ee.provinsi
                                            order BY 1 asc";
                    }else{
                        $sql = "SELECT * from (
                                SELECT dd.provinsi as location,dd.salur,dd.bast,dd.warna,ee.dtt,ee.dtt as rtt FROM (														
                                                        SELECT cc.provinsi ,FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as salur,
                                                                FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as bast,
                                                                CASE 
                                                                    when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                                                                    when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                                                                    when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                                                                END as warna
                                                            from (
                                                            select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                                                        CASE 
                                                            when aa.type_send = 1 then bb.bsb_qty
                                                            when aa.type_send = 2 then bb.bst_qty
                                                            when aa.type_send = 3 then bb.bpnt_qty
                                                        END as target,COALESCE(xx.terkirim,0) as terkirim 
                                                            from ( 
                                                        select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz
                                                            where type_send != 0) aa 
                                                        join 
                                                        (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                                                        from ms_provinsi_kpm mpk) bb on aa.provinsi = bb.provinsi
                                                                                        and aa.kabupaten = bb.kabupaten
                                                                                        and aa.kecamatan = bb.kecamatan
                                                                                        and aa.kelurahan = bb.kelurahan
                                                            left JOIN 
                                                            (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                                                                    from tc_bast tb
                                                                        where status != 0
                                                                        and date_shipping = CURDATE()
                                                                        and type_send != 0
                                                                        group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                                                        and aa.kabupaten = xx.kabupaten
                                                                                                                                        and aa.kecamatan = xx.kecamatan
                                                                                                                                        and aa.kelurahan = xx.kelurahan
                                                                                                                                        and aa.type_send = xx.type_send
                                                                                        ) cc
                                                                                        GROUP BY cc.provinsi) dd
                                                    left JOIN             
                                                        (select aa.provinsi,FORMAT(COALESCE(ROUND((COALESCE(bb.scan,0)/aa.dtt)*100),0),1,'de_DE') as dtt from (
                                                        select provinsi,count(*) as dtt from tc_bast_kelurahan tbk 
                                                            where type_send != 0
                                                                group by provinsi) aa
                                                        left join 
                                                        (SELECT tbk.provinsi,tbk.kabupaten,count(*) scan,tbk.type_send from tc_back_office tbo 
                                                            join tc_bast_kelurahan tbk on tbo.bast = tbk.bast_code 
                                                                    where DATE_FORMAT(tbo.created_date,'%Y-%m-%d') = CURDATE() 
                                                                    and tbk.type_send != 0
                                                                group by tbk.provinsi ) bb on aa.provinsi = bb.provinsi) ee on dd.provinsi = ee.provinsi
                                                                order BY 1 asc
                                                                ) rr 
                                                                where rr.location in (
                                                                    select fullname  from ms_provinsi mp where expedition_id = ".$expeditionId."
                                )";
                    }
                    
                } elseif ($tier == 2) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT dd.kabupaten as location,dd.salur,dd.bast,dd.warna,ee.dtt,ee.dtt as rtt FROM (														
                        SELECT cc.provinsi ,cc.kabupaten,cc.kecamatan,cc.kelurahan,FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as salur,
                                FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as bast,
                                CASE 
                                    when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                                    when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                                    when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                                END as warna
                            from (
                            select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                           CASE 
                               when aa.type_send = 1 then bb.bsb_qty
                               when aa.type_send = 2 then bb.bst_qty
                               when aa.type_send = 3 then bb.bpnt_qty
                           END as target,COALESCE(xx.terkirim,0) as terkirim 
                               from ( 
                           select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz
                               where type_send != 0
                               and provinsi = '" . $parameter[0] . "') aa 
                           join 
                           (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                           from ms_provinsi_kpm mpk
                           where provinsi= '" . $parameter[0] . "') bb on aa.provinsi = bb.provinsi
                                                           and aa.kabupaten = bb.kabupaten
                                                           and aa.kecamatan = bb.kecamatan
                                                           and aa.kelurahan = bb.kelurahan
                               left JOIN 
                               (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                                       from tc_bast tb
                                           where status != 0
                                           and date_shipping = CURDATE()
                                           and type_send != 0
                                           and provinsi = '" . $parameter[0] . "'
                                           group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                           and aa.kabupaten = xx.kabupaten
                                                                                                           and aa.kecamatan = xx.kecamatan
                                                                                                           and aa.kelurahan = xx.kelurahan
                                                                                                           and aa.type_send = xx.type_send
                                                           ) cc
                                                        GROUP BY cc.provinsi,cc.kabupaten) dd
                    left JOIN             
                        (select aa.provinsi,aa.kabupaten,FORMAT(COALESCE(ROUND((COALESCE(bb.scan,0)/aa.dtt)*100),0),1,'de_DE') as dtt from (
                        select provinsi,kabupaten,kecamatan,kelurahan,count(*) as dtt from tc_bast_kelurahan tbk 
                            where type_send != 0
                            and provinsi = '" . $parameter[0] . "'
                                group by provinsi,kabupaten) aa
                        left join 
                        (SELECT tbk.provinsi,tbk.kabupaten,kecamatan,kelurahan,count(*) scan,tbk.type_send from tc_back_office tbo 
                             join tc_bast_kelurahan tbk on tbo.bast = tbk.bast_code 
                                     where DATE_FORMAT(tbo.created_date,'%Y-%m-%d') = CURDATE() 
                                     and tbk.type_send != 0
                                     and tbk.provinsi = '" . $parameter[0] . "'
                                group by tbk.provinsi,tbk.kabupaten ) bb on aa.provinsi = bb.provinsi) ee on dd.provinsi = ee.provinsi
                                																	and dd.kabupaten = ee.kabupaten
                                order BY 1 asc";
                } elseif ($tier == 3) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT dd.kecamatan as location,dd.salur,dd.bast,dd.warna,ee.dtt,ee.dtt as rtt FROM (														
                        SELECT cc.provinsi ,cc.kabupaten,cc.kecamatan,cc.kelurahan,FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as salur,
                                FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as bast,
                                CASE 
                                    when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                                    when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                                    when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                                END as warna
                            from (
                            select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                           CASE 
                               when aa.type_send = 1 then bb.bsb_qty
                               when aa.type_send = 2 then bb.bst_qty
                               when aa.type_send = 3 then bb.bpnt_qty
                           END as target,COALESCE(xx.terkirim,0) as terkirim 
                               from ( 
                           select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz
                               where type_send != 0
                               and provinsi = '" . $parameter[0] . "'
                               and kabupaten = '" . $parameter[1] . "') aa 
                           join 
                           (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                           from ms_provinsi_kpm mpk
                           where provinsi= '" . $parameter[0] . "'
                           and kabupaten = '" . $parameter[1] . "') bb on aa.provinsi = bb.provinsi
                                                           and aa.kabupaten = bb.kabupaten
                                                           and aa.kecamatan = bb.kecamatan
                                                           and aa.kelurahan = bb.kelurahan
                               left JOIN 
                               (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                                       from tc_bast tb
                                           where status != 0
                                           and date_shipping = CURDATE()
                                           and type_send != 0
                                           and provinsi = '" . $parameter[0] . "'
                                           and kabupaten = '" . $parameter[1] . "'
                                           group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                           and aa.kabupaten = xx.kabupaten
                                                                                                           and aa.kecamatan = xx.kecamatan
                                                                                                           and aa.kelurahan = xx.kelurahan
                                                                                                           and aa.type_send = xx.type_send
                                                           ) cc
                                                        GROUP BY cc.provinsi,cc.kabupaten,cc.kecamatan) dd
                    left JOIN             
                        (select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,FORMAT(COALESCE(ROUND((COALESCE(bb.scan,0)/aa.dtt)*100),0),1,'de_DE') as dtt from (
                        select provinsi,kabupaten,kecamatan,kelurahan,count(*) as dtt from tc_bast_kelurahan tbk 
                            where type_send != 0
                            and provinsi = '" . $parameter[0] . "'
                            and kabupaten = '" . $parameter[1] . "'
                                group by provinsi,kabupaten,kecamatan) aa
                        left join 
                        (SELECT tbk.provinsi,tbk.kabupaten,tbk.kecamatan,tbk.kelurahan,count(*) scan,tbk.type_send from tc_back_office tbo 
                             join tc_bast_kelurahan tbk on tbo.bast = tbk.bast_code 
                                     where DATE_FORMAT(tbo.created_date,'%Y-%m-%d') = CURDATE() 
                                     and tbk.type_send != 0
                                     and tbk.provinsi = '" . $parameter[0] . "'
                                     and tbk.kabupaten = '" . $parameter[1] . "'
                                group by tbk.provinsi,tbk.kabupaten,kecamatan ) bb on aa.provinsi = bb.provinsi) ee on dd.provinsi = ee.provinsi
                                																	and dd.kabupaten = ee.kabupaten
                                																	and dd.kecamatan = ee.kecamatan
                                order BY 1 asc";
                } elseif ($tier == 4) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT dd.kelurahan as location,dd.salur,dd.bast,dd.warna,ee.dtt,ee.dtt as rtt FROM (														
                        SELECT cc.provinsi ,cc.kabupaten,cc.kecamatan,cc.kelurahan,FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as salur,
                                FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as bast,
                                CASE 
                                    when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                                    when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                                    when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                                END as warna
                            from (
                            select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                           CASE 
                               when aa.type_send = 1 then bb.bsb_qty
                               when aa.type_send = 2 then bb.bst_qty
                               when aa.type_send = 3 then bb.bpnt_qty
                           END as target,COALESCE(xx.terkirim,0) as terkirim 
                               from ( 
                           select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz
                               where type_send != 0
                               and provinsi = '" . $parameter[0] . "'
                               and kabupaten = '" . $parameter[1] . "'
                               and kecamatan = '" . $parameter[2] . "') aa 
                           join 
                           (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                           from ms_provinsi_kpm mpk
                           where provinsi= '" . $parameter[0] . "'
                           and kabupaten = '" . $parameter[1] . "'
                           and kecamatan = '" . $parameter[2] . "') bb on aa.provinsi = bb.provinsi
                                                           and aa.kabupaten = bb.kabupaten
                                                           and aa.kecamatan = bb.kecamatan
                                                           and aa.kelurahan = bb.kelurahan
                               left JOIN 
                               (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                                       from tc_bast tb
                                           where status != 0
                                           and date_shipping = CURDATE()
                                           and type_send != 0
                                           and provinsi = '" . $parameter[0] . "'
                                           and kabupaten = '" . $parameter[1] . "'
                                           and kecamatan = '" . $parameter[2] . "'
                                           group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                           and aa.kabupaten = xx.kabupaten
                                                                                                           and aa.kecamatan = xx.kecamatan
                                                                                                           and aa.kelurahan = xx.kelurahan
                                                                                                           and aa.type_send = xx.type_send
                                                           ) cc
                                                        GROUP BY cc.provinsi,cc.kabupaten,cc.kecamatan,cc.kelurahan) dd
                    left JOIN             
                        (select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,FORMAT(COALESCE(ROUND((COALESCE(bb.scan,0)/aa.dtt)*100),0),1,'de_DE') as dtt from (
                        select provinsi,kabupaten,kecamatan,kelurahan,count(*) as dtt from tc_bast_kelurahan tbk 
                            where type_send != 0
                            and provinsi = '" . $parameter[0] . "'
                            and kabupaten = '" . $parameter[1] . "'
                            and kecamatan = '" . $parameter[2] . "'
                                group by provinsi,kabupaten,kecamatan,kelurahan) aa
                        left join 
                        (SELECT tbk.provinsi,tbk.kabupaten,tbk.kecamatan,tbk.kelurahan,count(*) scan,tbk.type_send from tc_back_office tbo 
                             join tc_bast_kelurahan tbk on tbo.bast = tbk.bast_code 
                                     where DATE_FORMAT(tbo.created_date,'%Y-%m-%d') = CURDATE() 
                                     and tbk.type_send != 0
                                     and tbk.provinsi = '" . $parameter[0] . "'
                                     and tbk.kabupaten = '" . $parameter[1] . "'
                                     and tbk.kecamatan = '" . $parameter[2] . "'
                                group by tbk.provinsi,tbk.kabupaten,kecamatan,kelurahan ) bb on aa.provinsi = bb.provinsi) ee on dd.provinsi = ee.provinsi
                                																	and dd.kabupaten = ee.kabupaten
                                																	and dd.kecamatan = ee.kecamatan
                                																	and dd.kelurahan = ee.kelurahan
                                order BY 1 asc";
                } else {
                }
            } else {
                if ($tier == 1) {
                    $sql = "SELECT dd.provinsi as location,dd.salur,dd.bast,dd.warna,ee.dtt,ee.dtt as rtt FROM (														
                        SELECT cc.provinsi ,FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as salur,
                                FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as bast,
                                CASE 
                                    when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                                    when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                                    when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                                END as warna
                            from (
                            select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                           CASE 
                               when aa.type_send = 1 then bb.bsb_qty
                               when aa.type_send = 2 then bb.bst_qty
                               when aa.type_send = 3 then bb.bpnt_qty
                           END as target,COALESCE(xx.terkirim,0) as terkirim 
                               from ( 
                           select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz
                               where type_send = " . $type_send . ") aa 
                           join 
                           (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                           from ms_provinsi_kpm mpk) bb on aa.provinsi = bb.provinsi
                                                           and aa.kabupaten = bb.kabupaten
                                                           and aa.kecamatan = bb.kecamatan
                                                           and aa.kelurahan = bb.kelurahan
                               left JOIN 
                               (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                                       from tc_bast tb
                                           where status != 0
                                           and date_shipping = CURDATE()
                                           and type_send = " . $type_send . "
                                           group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                           and aa.kabupaten = xx.kabupaten
                                                                                                           and aa.kecamatan = xx.kecamatan
                                                                                                           and aa.kelurahan = xx.kelurahan
                                                                                                           and aa.type_send = xx.type_send
                                                           ) cc
                                                        GROUP BY cc.provinsi) dd
                    left JOIN             
                        (select aa.provinsi,FORMAT(COALESCE(ROUND((COALESCE(bb.scan,0)/aa.dtt)*100),0),1,'de_DE') as dtt from (
                        select provinsi,count(*) as dtt from tc_bast_kelurahan tbk 
                            where type_send = " . $type_send . "
                                group by provinsi) aa
                        left join 
                        (SELECT tbk.provinsi,tbk.kabupaten,count(*) scan,tbk.type_send from tc_back_office tbo 
                             join tc_bast_kelurahan tbk on tbo.bast = tbk.bast_code 
                                     where DATE_FORMAT(tbo.created_date,'%Y-%m-%d') = CURDATE() 
                                     and tbk.type_send = " . $type_send . "
                                group by tbk.provinsi ) bb on aa.provinsi = bb.provinsi) ee on dd.provinsi = ee.provinsi
                                order BY 1 asc";
                } elseif ($tier == 2) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT dd.kabupaten as location,dd.salur,dd.bast,dd.warna,ee.dtt,ee.dtt as rtt FROM (														
                        SELECT cc.provinsi ,cc.kabupaten,cc.kecamatan,cc.kelurahan,FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as salur,
                                FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as bast,
                                CASE 
                                    when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                                    when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                                    when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                                END as warna
                            from (
                            select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                           CASE 
                               when aa.type_send = 1 then bb.bsb_qty
                               when aa.type_send = 2 then bb.bst_qty
                               when aa.type_send = 3 then bb.bpnt_qty
                           END as target,COALESCE(xx.terkirim,0) as terkirim 
                               from ( 
                           select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz
                               where type_send != 0
                               and provinsi = '" . $parameter[0] . "'
                               and type_send = " . $type_send . ") aa 
                           join 
                           (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                           from ms_provinsi_kpm mpk
                           where provinsi= '" . $parameter[0] . "') bb on aa.provinsi = bb.provinsi
                                                           and aa.kabupaten = bb.kabupaten
                                                           and aa.kecamatan = bb.kecamatan
                                                           and aa.kelurahan = bb.kelurahan
                               left JOIN 
                               (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                                       from tc_bast tb
                                           where status != 0
                                           and date_shipping = CURDATE()
                                           and type_send != 0
                                           and provinsi = '" . $parameter[0] . "'
                                           and type_send = " . $type_send . "
                                           group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                           and aa.kabupaten = xx.kabupaten
                                                                                                           and aa.kecamatan = xx.kecamatan
                                                                                                           and aa.kelurahan = xx.kelurahan
                                                                                                           and aa.type_send = xx.type_send
                                                           ) cc
                                                        GROUP BY cc.provinsi,cc.kabupaten) dd
                    left JOIN             
                        (select aa.provinsi,aa.kabupaten,FORMAT(COALESCE(ROUND((COALESCE(bb.scan,0)/aa.dtt)*100),0),1,'de_DE') as dtt from (
                        select provinsi,kabupaten,kecamatan,kelurahan,count(*) as dtt from tc_bast_kelurahan tbk 
                            where type_send != 0
                            and provinsi = '" . $parameter[0] . "'
                            and type_send = " . $type_send . "
                                group by provinsi,kabupaten) aa
                        left join 
                        (SELECT tbk.provinsi,tbk.kabupaten,kecamatan,kelurahan,count(*) scan,tbk.type_send from tc_back_office tbo 
                             join tc_bast_kelurahan tbk on tbo.bast = tbk.bast_code 
                                     where DATE_FORMAT(tbo.created_date,'%Y-%m-%d') = CURDATE() 
                                     and tbk.type_send != 0
                                     and tbk.provinsi = '" . $parameter[0] . "'
                                     and tbk.type_send = " . $type_send . "
                                group by tbk.provinsi,tbk.kabupaten ) bb on aa.provinsi = bb.provinsi) ee on dd.provinsi = ee.provinsi
                                																	and dd.kabupaten = ee.kabupaten
                                order BY 1 asc";
                } elseif ($tier == 3) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT dd.kecamatan as location,dd.salur,dd.bast,dd.warna,ee.dtt,ee.dtt as rtt FROM (														
                        SELECT cc.provinsi ,cc.kabupaten,cc.kecamatan,cc.kelurahan,FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as salur,
                                FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as bast,
                                CASE 
                                    when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                                    when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                                    when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                                END as warna
                            from (
                            select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                           CASE 
                               when aa.type_send = 1 then bb.bsb_qty
                               when aa.type_send = 2 then bb.bst_qty
                               when aa.type_send = 3 then bb.bpnt_qty
                           END as target,COALESCE(xx.terkirim,0) as terkirim 
                               from ( 
                           select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz
                               where type_send = " . $type_send . "
                               and provinsi = '" . $parameter[0] . "'
                               and kabupaten = '" . $parameter[1] . "') aa 
                           join 
                           (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                           from ms_provinsi_kpm mpk
                           where provinsi= '" . $parameter[0] . "'
                           and kabupaten = '" . $parameter[1] . "') bb on aa.provinsi = bb.provinsi
                                                           and aa.kabupaten = bb.kabupaten
                                                           and aa.kecamatan = bb.kecamatan
                                                           and aa.kelurahan = bb.kelurahan
                               left JOIN 
                               (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                                       from tc_bast tb
                                           where status != 0
                                           and date_shipping = CURDATE()
                                           and type_send = " . $type_send . "
                                           and provinsi = '" . $parameter[0] . "'
                                           and kabupaten = '" . $parameter[1] . "'
                                           group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                           and aa.kabupaten = xx.kabupaten
                                                                                                           and aa.kecamatan = xx.kecamatan
                                                                                                           and aa.kelurahan = xx.kelurahan
                                                                                                           and aa.type_send = xx.type_send
                                                           ) cc
                                                        GROUP BY cc.provinsi,cc.kabupaten,cc.kecamatan) dd
                    left JOIN             
                        (select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,FORMAT(COALESCE(ROUND((COALESCE(bb.scan,0)/aa.dtt)*100),0),1,'de_DE') as dtt from (
                        select provinsi,kabupaten,kecamatan,kelurahan,count(*) as dtt from tc_bast_kelurahan tbk 
                            where type_send = " . $type_send . "
                            and provinsi = '" . $parameter[0] . "'
                            and kabupaten = '" . $parameter[1] . "'
                                group by provinsi,kabupaten,kecamatan) aa
                        left join 
                        (SELECT tbk.provinsi,tbk.kabupaten,tbk.kecamatan,tbk.kelurahan,count(*) scan,tbk.type_send from tc_back_office tbo 
                             join tc_bast_kelurahan tbk on tbo.bast = tbk.bast_code 
                                     where DATE_FORMAT(tbo.created_date,'%Y-%m-%d') = CURDATE() 
                                     and tbk.type_send = " . $type_send . "
                                     and tbk.provinsi = '" . $parameter[0] . "'
                                     and tbk.kabupaten = '" . $parameter[1] . "'
                                group by tbk.provinsi,tbk.kabupaten,kecamatan ) bb on aa.provinsi = bb.provinsi) ee on dd.provinsi = ee.provinsi
                                																	and dd.kabupaten = ee.kabupaten
                                																	and dd.kecamatan = ee.kecamatan
                                order BY 1 asc";
                } elseif ($tier == 4) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT dd.kelurahan as location,dd.salur,dd.bast,dd.warna,ee.dtt,ee.dtt as rtt FROM (														
                        SELECT cc.provinsi ,cc.kabupaten,cc.kecamatan,cc.kelurahan,FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as salur,
                                FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as bast,
                                CASE 
                                    when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                                    when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                                    when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                                END as warna
                            from (
                            select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                           CASE 
                               when aa.type_send = 1 then bb.bsb_qty
                               when aa.type_send = 2 then bb.bst_qty
                               when aa.type_send = 3 then bb.bpnt_qty
                           END as target,COALESCE(xx.terkirim,0) as terkirim 
                               from ( 
                           select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz
                               where type_send = " . $type_send . "
                               and provinsi = '" . $parameter[0] . "'
                               and kabupaten = '" . $parameter[1] . "'
                               and kecamatan = '" . $parameter[2] . "') aa 
                           join 
                           (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                           from ms_provinsi_kpm mpk
                           where provinsi= '" . $parameter[0] . "'
                           and kabupaten = '" . $parameter[1] . "'
                           and kecamatan = '" . $parameter[2] . "') bb on aa.provinsi = bb.provinsi
                                                           and aa.kabupaten = bb.kabupaten
                                                           and aa.kecamatan = bb.kecamatan
                                                           and aa.kelurahan = bb.kelurahan
                               left JOIN 
                               (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                                       from tc_bast tb
                                           where status != 0
                                           and date_shipping = CURDATE()
                                           and type_send = " . $type_send . "
                                           and provinsi = '" . $parameter[0] . "'
                                           and kabupaten = '" . $parameter[1] . "'
                                           and kecamatan = '" . $parameter[2] . "'
                                           group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                           and aa.kabupaten = xx.kabupaten
                                                                                                           and aa.kecamatan = xx.kecamatan
                                                                                                           and aa.kelurahan = xx.kelurahan
                                                                                                           and aa.type_send = xx.type_send
                                                           ) cc
                                                        GROUP BY cc.provinsi,cc.kabupaten,cc.kecamatan,cc.kelurahan) dd
                    left JOIN             
                        (select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,FORMAT(COALESCE(ROUND((COALESCE(bb.scan,0)/aa.dtt)*100),0),1,'de_DE') as dtt from (
                        select provinsi,kabupaten,kecamatan,kelurahan,count(*) as dtt from tc_bast_kelurahan tbk 
                            where type_send = " . $type_send . "
                            and provinsi = '" . $parameter[0] . "'
                            and kabupaten = '" . $parameter[1] . "'
                            and kecamatan = '" . $parameter[2] . "'
                                group by provinsi,kabupaten,kecamatan,kelurahan) aa
                        left join 
                        (SELECT tbk.provinsi,tbk.kabupaten,tbk.kecamatan,tbk.kelurahan,count(*) scan,tbk.type_send from tc_back_office tbo 
                             join tc_bast_kelurahan tbk on tbo.bast = tbk.bast_code 
                                     where DATE_FORMAT(tbo.created_date,'%Y-%m-%d') = CURDATE() 
                                     and tbk.type_send = " . $type_send . "
                                     and tbk.provinsi = '" . $parameter[0] . "'
                                     and tbk.kabupaten = '" . $parameter[1] . "'
                                     and tbk.kecamatan = '" . $parameter[2] . "'
                                group by tbk.provinsi,tbk.kabupaten,kecamatan,kelurahan ) bb on aa.provinsi = bb.provinsi) ee on dd.provinsi = ee.provinsi
                                																	and dd.kabupaten = ee.kabupaten
                                																	and dd.kecamatan = ee.kecamatan
                                																	and dd.kelurahan = ee.kelurahan
                                order BY 1 asc";
                } else {
                }
            }
        } else {
            if ($type_send == 0) {
                if ($tier == 1) {
                    if($expeditionId == NULL){
                        $sql = "SELECT dd.provinsi as location,dd.salur,dd.bast,dd.warna,ee.dtt,ee.dtt as rtt FROM (														
                            SELECT cc.provinsi ,FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as salur,
                                    FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as bast,
                                    CASE 
                                        when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                                        when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                                        when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                                    END as warna
                                from (
                                select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                               CASE 
                                   when aa.type_send = 1 then bb.bsb_qty
                                   when aa.type_send = 2 then bb.bst_qty
                                   when aa.type_send = 3 then bb.bpnt_qty
                               END as target,COALESCE(xx.terkirim,0) as terkirim 
                                   from ( 
                               select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz
                                   where type_send != 0) aa 
                               join 
                               (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                               from ms_provinsi_kpm mpk) bb on aa.provinsi = bb.provinsi
                                                               and aa.kabupaten = bb.kabupaten
                                                               and aa.kecamatan = bb.kecamatan
                                                               and aa.kelurahan = bb.kelurahan
                                   left JOIN 
                                   (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                                           from tc_bast tb
                                               where status != 0
                                               and type_send != 0
                                               group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                               and aa.kabupaten = xx.kabupaten
                                                                                                               and aa.kecamatan = xx.kecamatan
                                                                                                               and aa.kelurahan = xx.kelurahan
                                                                                                               and aa.type_send = xx.type_send
                                                               ) cc
                                                            GROUP BY cc.provinsi) dd
                        left JOIN             
                            (select aa.provinsi,FORMAT(COALESCE(ROUND((COALESCE(bb.scan,0)/aa.dtt)*100),0),1,'de_DE') as dtt from (
                            select provinsi,count(*) as dtt from tc_bast_kelurahan tbk 
                                where type_send != 0
                                    group by provinsi) aa
                            left join 
                            (SELECT tbk.provinsi,tbk.kabupaten,count(*) scan,tbk.type_send from tc_back_office tbo 
                                 join tc_bast_kelurahan tbk on tbo.bast = tbk.bast_code 
                                         where tbk.type_send != 0
                                    group by tbk.provinsi ) bb on aa.provinsi = bb.provinsi) ee on dd.provinsi = ee.provinsi
                                    order BY 1 asc";
                    }else{
                        $sql = "SELECT * from (      	
                         SELECT dd.provinsi as location,dd.salur,dd.bast,dd.warna,ee.dtt,ee.dtt as rtt FROM (														
                            SELECT cc.provinsi ,FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as salur,
                                    FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as bast,
                                    CASE 
                                        when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                                        when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                                        when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                                    END as warna
                                from (
                                select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                               CASE 
                                   when aa.type_send = 1 then bb.bsb_qty
                                   when aa.type_send = 2 then bb.bst_qty
                                   when aa.type_send = 3 then bb.bpnt_qty
                               END as target,COALESCE(xx.terkirim,0) as terkirim 
                                   from ( 
                               select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz
                                   where type_send != 0) aa 
                               join 
                               (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                               from ms_provinsi_kpm mpk) bb on aa.provinsi = bb.provinsi
                                                               and aa.kabupaten = bb.kabupaten
                                                               and aa.kecamatan = bb.kecamatan
                                                               and aa.kelurahan = bb.kelurahan
                                   left JOIN 
                                   (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                                           from tc_bast tb
                                               where status != 0
                                               and type_send != 0
                                               group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                               and aa.kabupaten = xx.kabupaten
                                                                                                               and aa.kecamatan = xx.kecamatan
                                                                                                               and aa.kelurahan = xx.kelurahan
                                                                                                               and aa.type_send = xx.type_send
                                                               ) cc
                                                            GROUP BY cc.provinsi) dd
                        left JOIN             
                            (select aa.provinsi,FORMAT(COALESCE(ROUND((COALESCE(bb.scan,0)/aa.dtt)*100),0),1,'de_DE') as dtt from (
                            select provinsi,count(*) as dtt from tc_bast_kelurahan tbk 
                                where type_send != 0
                                    group by provinsi) aa
                            left join 
                            (SELECT tbk.provinsi,tbk.kabupaten,count(*) scan,tbk.type_send from tc_back_office tbo 
                                 join tc_bast_kelurahan tbk on tbo.bast = tbk.bast_code 
                                         where tbk.type_send != 0
                                    group by tbk.provinsi ) bb on aa.provinsi = bb.provinsi) ee on dd.provinsi = ee.provinsi
                                    order BY 1 asc ) rr
                                    where rr.location in (
                                    		select fullname  from ms_provinsi mp where expedition_id = ".$expeditionId."
                                    )";

                    }
                   
                } elseif ($tier == 2) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT dd.kabupaten as location,dd.salur,dd.bast,dd.warna,ee.dtt,ee.dtt as rtt FROM (														
                        SELECT cc.provinsi ,cc.kabupaten,cc.kecamatan,cc.kelurahan,FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as salur,
                                FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as bast,
                                CASE 
                                    when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                                    when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                                    when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                                END as warna
                            from (
                            select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                           CASE 
                               when aa.type_send = 1 then bb.bsb_qty
                               when aa.type_send = 2 then bb.bst_qty
                               when aa.type_send = 3 then bb.bpnt_qty
                           END as target,COALESCE(xx.terkirim,0) as terkirim 
                               from ( 
                           select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz
                               where type_send != 0
                               and provinsi = '" . $parameter[0] . "') aa 
                           join 
                           (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                           from ms_provinsi_kpm mpk
                           where provinsi= '" . $parameter[0] . "') bb on aa.provinsi = bb.provinsi
                                                           and aa.kabupaten = bb.kabupaten
                                                           and aa.kecamatan = bb.kecamatan
                                                           and aa.kelurahan = bb.kelurahan
                               left JOIN 
                               (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                                       from tc_bast tb
                                           where status != 0
                                           and type_send != 0
                                           and provinsi = '" . $parameter[0] . "'
                                           group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                           and aa.kabupaten = xx.kabupaten
                                                                                                           and aa.kecamatan = xx.kecamatan
                                                                                                           and aa.kelurahan = xx.kelurahan
                                                                                                           and aa.type_send = xx.type_send
                                                           ) cc
                                                        GROUP BY cc.provinsi,cc.kabupaten) dd
                    left JOIN             
                        (select aa.provinsi,aa.kabupaten,FORMAT(COALESCE(ROUND((COALESCE(bb.scan,0)/aa.dtt)*100),0),1,'de_DE') as dtt from (
                        select provinsi,kabupaten,kecamatan,kelurahan,count(*) as dtt from tc_bast_kelurahan tbk 
                            where type_send != 0
                            and provinsi = '" . $parameter[0] . "'
                                group by provinsi,kabupaten) aa
                        left join 
                        (SELECT tbk.provinsi,tbk.kabupaten,kecamatan,kelurahan,count(*) scan,tbk.type_send from tc_back_office tbo 
                             join tc_bast_kelurahan tbk on tbo.bast = tbk.bast_code 
                                     where tbk.type_send != 0
                                     and tbk.provinsi = '" . $parameter[0] . "'
                                group by tbk.provinsi,tbk.kabupaten ) bb on aa.provinsi = bb.provinsi) ee on dd.provinsi = ee.provinsi
                                																	and dd.kabupaten = ee.kabupaten
                                order BY 1 asc";
                } elseif ($tier == 3) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT dd.kecamatan as location,dd.salur,dd.bast,dd.warna,ee.dtt,ee.dtt as rtt FROM (														
                        SELECT cc.provinsi ,cc.kabupaten,cc.kecamatan,cc.kelurahan,FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as salur,
                                FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as bast,
                                CASE 
                                    when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                                    when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                                    when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                                END as warna
                            from (
                            select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                           CASE 
                               when aa.type_send = 1 then bb.bsb_qty
                               when aa.type_send = 2 then bb.bst_qty
                               when aa.type_send = 3 then bb.bpnt_qty
                           END as target,COALESCE(xx.terkirim,0) as terkirim 
                               from ( 
                           select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz
                               where provinsi = '" . $parameter[0] . "'
                               and kabupaten = '" . $parameter[1] . "') aa 
                           join 
                           (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                           from ms_provinsi_kpm mpk
                           where provinsi= '" . $parameter[0] . "'
                           and kabupaten = '" . $parameter[1] . "') bb on aa.provinsi = bb.provinsi
                                                           and aa.kabupaten = bb.kabupaten
                                                           and aa.kecamatan = bb.kecamatan
                                                           and aa.kelurahan = bb.kelurahan
                               left JOIN 
                               (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                                       from tc_bast tb
                                           where status != 0
                                           and provinsi = '" . $parameter[0] . "'
                                           and kabupaten = '" . $parameter[1] . "'
                                           group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                           and aa.kabupaten = xx.kabupaten
                                                                                                           and aa.kecamatan = xx.kecamatan
                                                                                                           and aa.kelurahan = xx.kelurahan
                                                                                                           and aa.type_send = xx.type_send
                                                           ) cc
                                                        GROUP BY cc.provinsi,cc.kabupaten,cc.kecamatan) dd
                    left JOIN             
                        (select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,FORMAT(COALESCE(ROUND((COALESCE(bb.scan,0)/aa.dtt)*100),0),1,'de_DE') as dtt from (
                        select provinsi,kabupaten,kecamatan,kelurahan,count(*) as dtt from tc_bast_kelurahan tbk 
                            where provinsi = '" . $parameter[0] . "'
                            and kabupaten = '" . $parameter[1] . "'
                                group by provinsi,kabupaten,kecamatan) aa
                        left join 
                        (SELECT tbk.provinsi,tbk.kabupaten,tbk.kecamatan,tbk.kelurahan,count(*) scan,tbk.type_send from tc_back_office tbo 
                             join tc_bast_kelurahan tbk on tbo.bast = tbk.bast_code 
                                     where tbk.provinsi = '" . $parameter[0] . "'
                                     and tbk.kabupaten = '" . $parameter[1] . "'
                                group by tbk.provinsi,tbk.kabupaten,kecamatan ) bb on aa.provinsi = bb.provinsi) ee on dd.provinsi = ee.provinsi
                                																	and dd.kabupaten = ee.kabupaten
                                																	and dd.kecamatan = ee.kecamatan
                                order BY 1 asc";
                } elseif ($tier == 4) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT dd.kelurahan as location,dd.salur,dd.bast,dd.warna,ee.dtt,ee.dtt as rtt FROM (														
                        SELECT cc.provinsi ,cc.kabupaten,cc.kecamatan,cc.kelurahan,FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as salur,
                                FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as bast,
                                CASE 
                                    when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                                    when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                                    when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                                END as warna
                            from (
                            select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                           CASE 
                               when aa.type_send = 1 then bb.bsb_qty
                               when aa.type_send = 2 then bb.bst_qty
                               when aa.type_send = 3 then bb.bpnt_qty
                           END as target,COALESCE(xx.terkirim,0) as terkirim 
                               from ( 
                           select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz
                               where provinsi = '" . $parameter[0] . "'
                               and kabupaten = '" . $parameter[1] . "'
                               and kecamatan = '" . $parameter[2] . "') aa 
                           join 
                           (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                           from ms_provinsi_kpm mpk
                           where provinsi= '" . $parameter[0] . "'
                           and kabupaten = '" . $parameter[1] . "'
                           and kecamatan = '" . $parameter[2] . "') bb on aa.provinsi = bb.provinsi
                                                           and aa.kabupaten = bb.kabupaten
                                                           and aa.kecamatan = bb.kecamatan
                                                           and aa.kelurahan = bb.kelurahan
                               left JOIN 
                               (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                                       from tc_bast tb
                                           where status != 0
                                           and provinsi = '" . $parameter[0] . "'
                                           and kabupaten = '" . $parameter[1] . "'
                                           and kecamatan = '" . $parameter[2] . "'
                                           group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                           and aa.kabupaten = xx.kabupaten
                                                                                                           and aa.kecamatan = xx.kecamatan
                                                                                                           and aa.kelurahan = xx.kelurahan
                                                                                                           and aa.type_send = xx.type_send
                                                           ) cc
                                                        GROUP BY cc.provinsi,cc.kabupaten,cc.kecamatan,cc.kelurahan) dd
                    left JOIN             
                        (select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,FORMAT(COALESCE(ROUND((COALESCE(bb.scan,0)/aa.dtt)*100),0),1,'de_DE') as dtt from (
                        select provinsi,kabupaten,kecamatan,kelurahan,count(*) as dtt from tc_bast_kelurahan tbk 
                            where provinsi = '" . $parameter[0] . "'
                            and kabupaten = '" . $parameter[1] . "'
                            and kecamatan = '" . $parameter[2] . "'
                                group by provinsi,kabupaten,kecamatan,kelurahan) aa
                        left join 
                        (SELECT tbk.provinsi,tbk.kabupaten,tbk.kecamatan,tbk.kelurahan,count(*) scan,tbk.type_send from tc_back_office tbo 
                             join tc_bast_kelurahan tbk on tbo.bast = tbk.bast_code 
                                     where tbk.provinsi = '" . $parameter[0] . "'
                                     and tbk.kabupaten = '" . $parameter[1] . "'
                                     and tbk.kecamatan = '" . $parameter[2] . "'
                                group by tbk.provinsi,tbk.kabupaten,kecamatan,kelurahan ) bb on aa.provinsi = bb.provinsi) ee on dd.provinsi = ee.provinsi
                                																	and dd.kabupaten = ee.kabupaten
                                																	and dd.kecamatan = ee.kecamatan
                                																	and dd.kelurahan = ee.kelurahan
                                order BY 1 asc";
                } else {
                }
            } else {
                if ($tier == 1) {
                    $sql = "SELECT dd.provinsi as location,dd.salur,dd.bast,dd.warna,ee.dtt,ee.dtt as rtt FROM (														
                        SELECT cc.provinsi ,FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as salur,
                                FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as bast,
                                CASE 
                                    when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                                    when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                                    when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                                END as warna
                            from (
                            select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                           CASE 
                               when aa.type_send = 1 then bb.bsb_qty
                               when aa.type_send = 2 then bb.bst_qty
                               when aa.type_send = 3 then bb.bpnt_qty
                           END as target,COALESCE(xx.terkirim,0) as terkirim 
                               from ( 
                           select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz
                               where type_send = " . $type_send . ") aa 
                           join 
                           (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                           from ms_provinsi_kpm mpk) bb on aa.provinsi = bb.provinsi
                                                           and aa.kabupaten = bb.kabupaten
                                                           and aa.kecamatan = bb.kecamatan
                                                           and aa.kelurahan = bb.kelurahan
                               left JOIN 
                               (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                                       from tc_bast tb
                                           where status != 0
                                           and type_send = " . $type_send . "
                                           group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                           and aa.kabupaten = xx.kabupaten
                                                                                                           and aa.kecamatan = xx.kecamatan
                                                                                                           and aa.kelurahan = xx.kelurahan
                                                                                                           and aa.type_send = xx.type_send
                                                           ) cc
                                                        GROUP BY cc.provinsi) dd
                    left JOIN             
                        (select aa.provinsi,FORMAT(COALESCE(ROUND((COALESCE(bb.scan,0)/aa.dtt)*100),0),1,'de_DE') as dtt from (
                        select provinsi,count(*) as dtt from tc_bast_kelurahan tbk 
                            where type_send = " . $type_send . "
                                group by provinsi) aa
                        left join 
                        (SELECT tbk.provinsi,tbk.kabupaten,count(*) scan,tbk.type_send from tc_back_office tbo 
                             join tc_bast_kelurahan tbk on tbo.bast = tbk.bast_code 
                                     where tbk.type_send = " . $type_send . "
                                group by tbk.provinsi ) bb on aa.provinsi = bb.provinsi) ee on dd.provinsi = ee.provinsi
                                order BY 1 asc";
                } elseif ($tier == 2) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT dd.kabupaten as location,dd.salur,dd.bast,dd.warna,ee.dtt,ee.dtt as rtt FROM (														
                        SELECT cc.provinsi ,cc.kabupaten,cc.kecamatan,cc.kelurahan,FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as salur,
                                FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as bast,
                                CASE 
                                    when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                                    when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                                    when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                                END as warna
                            from (
                            select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                           CASE 
                               when aa.type_send = 1 then bb.bsb_qty
                               when aa.type_send = 2 then bb.bst_qty
                               when aa.type_send = 3 then bb.bpnt_qty
                           END as target,COALESCE(xx.terkirim,0) as terkirim 
                               from ( 
                           select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz
                               where type_send != 0
                               and provinsi = '" . $parameter[0] . "'
                               and type_send = " . $type_send . ") aa 
                           join 
                           (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                           from ms_provinsi_kpm mpk
                           where provinsi= '" . $parameter[0] . "') bb on aa.provinsi = bb.provinsi
                                                           and aa.kabupaten = bb.kabupaten
                                                           and aa.kecamatan = bb.kecamatan
                                                           and aa.kelurahan = bb.kelurahan
                               left JOIN 
                               (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                                       from tc_bast tb
                                           where status != 0
                                           and type_send != 0
                                           and provinsi = '" . $parameter[0] . "'
                                           and type_send = " . $type_send . "
                                           group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                           and aa.kabupaten = xx.kabupaten
                                                                                                           and aa.kecamatan = xx.kecamatan
                                                                                                           and aa.kelurahan = xx.kelurahan
                                                                                                           and aa.type_send = xx.type_send
                                                           ) cc
                                                        GROUP BY cc.provinsi,cc.kabupaten) dd
                    left JOIN             
                        (select aa.provinsi,aa.kabupaten,FORMAT(COALESCE(ROUND((COALESCE(bb.scan,0)/aa.dtt)*100),0),1,'de_DE') as dtt from (
                        select provinsi,kabupaten,kecamatan,kelurahan,count(*) as dtt from tc_bast_kelurahan tbk 
                            where type_send != 0
                            and provinsi = '" . $parameter[0] . "'
                            and type_send = " . $type_send . "
                                group by provinsi,kabupaten) aa
                        left join 
                        (SELECT tbk.provinsi,tbk.kabupaten,kecamatan,kelurahan,count(*) scan,tbk.type_send from tc_back_office tbo 
                             join tc_bast_kelurahan tbk on tbo.bast = tbk.bast_code 
                                     where tbk.type_send != 0
                                     and tbk.provinsi = '" . $parameter[0] . "'
                                     and tbk.type_send = " . $type_send . "
                                group by tbk.provinsi,tbk.kabupaten ) bb on aa.provinsi = bb.provinsi) ee on dd.provinsi = ee.provinsi
                                																	and dd.kabupaten = ee.kabupaten
                                order BY 1 asc";
                } elseif ($tier == 3) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT dd.kecamatan as location,dd.salur,dd.bast,dd.warna,ee.dtt,ee.dtt as rtt FROM (														
                        SELECT cc.provinsi ,cc.kabupaten,cc.kecamatan,cc.kelurahan,FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as salur,
                                FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as bast,
                                CASE 
                                    when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                                    when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                                    when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                                END as warna
                            from (
                            select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                           CASE 
                               when aa.type_send = 1 then bb.bsb_qty
                               when aa.type_send = 2 then bb.bst_qty
                               when aa.type_send = 3 then bb.bpnt_qty
                           END as target,COALESCE(xx.terkirim,0) as terkirim 
                               from ( 
                           select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz
                               where type_send = " . $type_send . "
                               and provinsi = '" . $parameter[0] . "'
                               and kabupaten = '" . $parameter[1] . "') aa 
                           join 
                           (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                           from ms_provinsi_kpm mpk
                           where provinsi= '" . $parameter[0] . "'
                           and kabupaten = '" . $parameter[1] . "') bb on aa.provinsi = bb.provinsi
                                                           and aa.kabupaten = bb.kabupaten
                                                           and aa.kecamatan = bb.kecamatan
                                                           and aa.kelurahan = bb.kelurahan
                               left JOIN 
                               (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                                       from tc_bast tb
                                           where status != 0
                                           and type_send = " . $type_send . "
                                           and provinsi = '" . $parameter[0] . "'
                                           and kabupaten = '" . $parameter[1] . "'
                                           group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                           and aa.kabupaten = xx.kabupaten
                                                                                                           and aa.kecamatan = xx.kecamatan
                                                                                                           and aa.kelurahan = xx.kelurahan
                                                                                                           and aa.type_send = xx.type_send
                                                           ) cc
                                                        GROUP BY cc.provinsi,cc.kabupaten,cc.kecamatan) dd
                    left JOIN             
                        (select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,FORMAT(COALESCE(ROUND((COALESCE(bb.scan,0)/aa.dtt)*100),0),1,'de_DE') as dtt from (
                        select provinsi,kabupaten,kecamatan,kelurahan,count(*) as dtt from tc_bast_kelurahan tbk 
                            where type_send = " . $type_send . "
                            and provinsi = '" . $parameter[0] . "'
                            and kabupaten = '" . $parameter[1] . "'
                                group by provinsi,kabupaten,kecamatan) aa
                        left join 
                        (SELECT tbk.provinsi,tbk.kabupaten,tbk.kecamatan,tbk.kelurahan,count(*) scan,tbk.type_send from tc_back_office tbo 
                             join tc_bast_kelurahan tbk on tbo.bast = tbk.bast_code 
                                     where tbk.type_send = " . $type_send . "
                                     and tbk.provinsi = '" . $parameter[0] . "'
                                     and tbk.kabupaten = '" . $parameter[1] . "'
                                group by tbk.provinsi,tbk.kabupaten,kecamatan ) bb on aa.provinsi = bb.provinsi) ee on dd.provinsi = ee.provinsi
                                																	and dd.kabupaten = ee.kabupaten
                                																	and dd.kecamatan = ee.kecamatan
                                order BY 1 asc";
                } elseif ($tier == 4) {
                    $parameter = explode(';', $location);
                    $sql = "SELECT dd.kelurahan as location,dd.salur,dd.bast,dd.warna,ee.dtt,ee.dtt as rtt FROM (														
                        SELECT cc.provinsi ,cc.kabupaten,cc.kecamatan,cc.kelurahan,FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as salur,
                                FORMAT(COALESCE(ROUND((sum(terkirim)/sum(target))*100),0),1,'de_DE') as bast,
                                CASE 
                                    when ((sum(terkirim)/sum(target))*100) then '#2E7F09'
                                    when ((sum(terkirim)/sum(target))*100) <= 80 and ((sum(terkirim)/sum(target))*100) >=30  then '#2DBAC3'
                                    when ((sum(terkirim)/sum(target))*100) < 30  then '#E03A50'
                                END as warna
                            from (
                            select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,
                           CASE 
                               when aa.type_send = 1 then bb.bsb_qty
                               when aa.type_send = 2 then bb.bst_qty
                               when aa.type_send = 3 then bb.bpnt_qty
                           END as target,COALESCE(xx.terkirim,0) as terkirim 
                               from ( 
                           select provinsi,kabupaten,kecamatan,kelurahan,type_send from ms_zonasi mz
                               where type_send = " . $type_send . "
                               and provinsi = '" . $parameter[0] . "'
                               and kabupaten = '" . $parameter[1] . "'
                               and kecamatan = '" . $parameter[2] . "') aa 
                           join 
                           (select provinsi,kabupaten,kecamatan,kelurahan ,bsb_qty ,bst_qty ,bpnt_qty 
                           from ms_provinsi_kpm mpk
                           where provinsi= '" . $parameter[0] . "'
                           and kabupaten = '" . $parameter[1] . "'
                           and kecamatan = '" . $parameter[2] . "') bb on aa.provinsi = bb.provinsi
                                                           and aa.kabupaten = bb.kabupaten
                                                           and aa.kecamatan = bb.kecamatan
                                                           and aa.kelurahan = bb.kelurahan
                               left JOIN 
                               (select provinsi,kabupaten,kecamatan,kelurahan,sum(qty) as terkirim ,type_send 
                                       from tc_bast tb
                                           where status != 0
                                           and type_send = " . $type_send . "
                                           and provinsi = '" . $parameter[0] . "'
                                           and kabupaten = '" . $parameter[1] . "'
                                           and kecamatan = '" . $parameter[2] . "'
                                           group by provinsi,kabupaten,kecamatan,kelurahan,type_send) xx on aa.provinsi = xx.provinsi
                                                                                                           and aa.kabupaten = xx.kabupaten
                                                                                                           and aa.kecamatan = xx.kecamatan
                                                                                                           and aa.kelurahan = xx.kelurahan
                                                                                                           and aa.type_send = xx.type_send
                                                           ) cc
                                                        GROUP BY cc.provinsi,cc.kabupaten,cc.kecamatan,cc.kelurahan) dd
                    left JOIN             
                        (select aa.provinsi,aa.kabupaten,aa.kecamatan,aa.kelurahan,FORMAT(COALESCE(ROUND((COALESCE(bb.scan,0)/aa.dtt)*100),0),1,'de_DE') as dtt from (
                        select provinsi,kabupaten,kecamatan,kelurahan,count(*) as dtt from tc_bast_kelurahan tbk 
                            where type_send = " . $type_send . "
                            and provinsi = '" . $parameter[0] . "'
                            and kabupaten = '" . $parameter[1] . "'
                            and kecamatan = '" . $parameter[2] . "'
                                group by provinsi,kabupaten,kecamatan,kelurahan) aa
                        left join 
                        (SELECT tbk.provinsi,tbk.kabupaten,tbk.kecamatan,tbk.kelurahan,count(*) scan,tbk.type_send from tc_back_office tbo 
                             join tc_bast_kelurahan tbk on tbo.bast = tbk.bast_code 
                                     where tbk.type_send = " . $type_send . "
                                     and tbk.provinsi = '" . $parameter[0] . "'
                                     and tbk.kabupaten = '" . $parameter[1] . "'
                                     and tbk.kecamatan = '" . $parameter[2] . "'
                                group by tbk.provinsi,tbk.kabupaten,kecamatan,kelurahan ) bb on aa.provinsi = bb.provinsi) ee on dd.provinsi = ee.provinsi
                                																	and dd.kabupaten = ee.kabupaten
                                																	and dd.kecamatan = ee.kecamatan
                                																	and dd.kelurahan = ee.kelurahan
                                order BY 1 asc";
                } else {
                }
            }
        }
        $query = $this->db->query($sql);
        return $query->result();
    }

    function listKpmModel($type_send, $flag, $limit, $offset, $provinsi, $kabupaten, $kecamatan, $kelurahan)
    {
        $sql = "SELECT id as kpm_id,nama_kep_kel,nik_ktp from ms_bansos mb 
                where provinsi = '" . $provinsi . "'
                and kabupaten = '" . $kabupaten . "'
                and kecamatan = '" . $kecamatan . "'
                and kelurahan = '" . $kelurahan . "'
                and flag_image = " . $flag . "
                and type_send = " . $type_send . "
                order by nama_kep_kel ASC 
                limit " . $limit . " offset " . $offset;
        $query = $this->db->query($sql);
        return $query->result();
    }

    function listBnbaModell($limit, $offset, $provinsi, $kabupaten, $kecamatan, $kelurahan)
    {

        //$sql = "call sp_getlistbastkelurahan('".$$provinsi."','".$kabupaten."','".$kecamatan."',2, ".$limit.", ".$offset.")";
        //$sql = "call sp_getlistbastkelurahan('".$provinsi."','".$kabupaten."','".$kecamatan."',2, ".$limit.", ".$offset.")";
        $sql = "SELECT a.id as dtt_id, a.code_bast, a.provinsi, a.kabupaten, a.kecamatan, a.kelurahan, a.qty, count(b.id) total_foto
			from tc_bast a
			left join (select * from ms_bansos where bast_id is not null) b on a.id = b.bast_id and a.type_send = b.type_send and 
				b.flag_image = 2 and a.provinsi = b.provinsi and a.kabupaten = b.kabupaten and a.kecamatan = b.kecamatan and a.kelurahan = b.kelurahan
			where a.status in (1,2)
					and a.type_send = 2
					and a.provinsi = '".$provinsi."'
					and a.kabupaten = '".$kabupaten."'
					and a.kecamatan = '".$kecamatan."'
			group by a.id, a.code_bast, a.provinsi, a.kabupaten, a.kecamatan, a.kelurahan, a.qty
			order by a.provinsi, a.kabupaten, a.kecamatan, a.kelurahan
				limit ".$limit."
				offset ".$offset;
        $query = $this->db->query($sql);
        return $query->result();
    }

    function detailBastDttModel($id)
    {
        $this->db->where('id',$id);
        $query = $this->db->get('tc_bast');
        return $query->row();
    }

    function detailBastDttModelScan($code)
    {
        $sql = "select * from tc_bast tb 
    	  		where code_bast = '".$code."'
    	  			and status > 0";
        
        $query = $this->db->query($sql);
        return $query->row();
    }



    function totalKpmBnba($provinsi, $kabupaten, $kecamatan, $kelurahan, $type_send)
    {
        $sql = "SELECT sum(case when flag_image=1 then 1 else 0 end) as kpm,
        sum(case when flag_image=3 then 1 else 0 end) as foto_ulang,
        sum(case when flag_image=4 then 1 else 0 end) as complete
        FROM ms_bansos mb 
        where provinsi = '" . $provinsi . "'
        and kabupaten = '" . $kabupaten . "'
        and kecamatan = '" . $kecamatan . "'
        and kelurahan = '" . $kelurahan . "'
        and type_send = " . $type_send;
        $query = $this->db->query($sql);
        return $query->row();
    }

    function detailKpmModel($id)
    {
        $sql = "SELECT id as kpm_id,nama_kep_kel,concat(nik_ktp,' ') nik_ktp,alamat,
        concat(COALESCE(nik_pengganti,''),' ') nik_pengganti ,
        concat(COALESCE(nama_pengganti,''),' ') nama_pengganti ,
        concat(COALESCE(nomor_pengganti,''),' ') nomor_pengganti ,
        concat(COALESCE(alamat_pengganti,''),' ') alamat_pengganti from ms_bansos mb 
        where id = " . $id;
        $query = $this->db->query($sql);
        return $query->row();
    }

    function kpmDataDttModel($provinsi,$kabupaten,$kecamatan,$kelurahan,$qty,$param)
    {
        $sql = "select mb.id as kpm_id, mb.nama_kep_kel ,
    	  	mb.alamat,
    	  		COALESCE(CONCAT('".base_url()."','assets/upload/image_kpm/',mb.image),'-') as image_kpm ,
                 COALESCE(CONCAT('".base_url()."','assets/upload/image_ktp/',mb.image_ktp),'-') as image_ktp,
                 COALESCE(mb.nik_pengganti,'-') as nik_pengganti,
                 COALESCE(mb.nama_pengganti,'-') as nama_pengganti ,
                 COALESCE(mb.alamat_pengganti,'-') as alamat_pengganti,
                 COALESCE (mb.nomor_pengganti,'-') as  nomor_pengganti 
    	  		from ms_bansos mb 
    	  			left join tc_bast tbk on mb.provinsi = tbk.provinsi 
    	  										and mb.kabupaten = tbk.kabupaten 
    	  										and mb.kecamatan = tbk.kecamatan 
    	  										and mb.kelurahan = tbk.kelurahan 
    	  			where tbk.provinsi = '".$provinsi."'
                        and tbk.kabupaten = '".$kabupaten."'
                        and tbk.kecamatan = '".$kecamatan."'
                        and tbk.kelurahan = '".$kelurahan."'
    	  				and mb.flag_image = 1
    	  				and tbk.status in (1,2)
                        and mb.nama_kep_kel like '%".$param."%'
                        order by mb.nama_kep_kel asc
                        ";
        $query = $this->db->query($sql);
        return $query->result();
    }

    function kpmDataDttSudahModel($provinsi,$kabupaten,$kecamatan,$kelurahan,$qty,$param)
    {
        $sql = "select mb.id as kpm_id, mb.nama_kep_kel ,
        mb.alamat,
            COALESCE(CONCAT('".base_url()."','assets/upload/image_kpm/',mb.image),'-') as image_kpm ,
             COALESCE(CONCAT('".base_url()."','assets/upload/image_ktp/',mb.image_ktp),'-') as image_ktp,
             COALESCE(mb.nik_pengganti,'-') as nik_pengganti,
                 COALESCE(mb.nama_pengganti,'-') as nama_pengganti ,
                 COALESCE(mb.alamat_pengganti,'-') as alamat_pengganti,
                 COALESCE (mb.nomor_pengganti,'-') as  nomor_pengganti 
            from ms_bansos mb 
                left join tc_bast tbk on mb.bast_id = tbk.id 
                where tbk.provinsi = '".$provinsi."'
                  and tbk.kabupaten = '".$kabupaten."'
                  and tbk.kecamatan = '".$kecamatan."'
                  and tbk.kelurahan = '".$kelurahan."'
                    and mb.flag_image = 2
                    and tbk.status in (1,2)
                  and mb.nama_kep_kel like '%".$param."%'
                  order by mb.nama_kep_kel asc
                  ";
            $query = $this->db->query($sql);
            return $query->result();
    }

    function updateDataKpmModel($id, $data)
    {
        $this->db->set($data);
        $this->db->where('id', $id);
        $this->db->update('ms_bansos');
        return ($this->db->affected_rows() != 1) ? false : true;
    }

    function cekKelurahanModel($code)
    {
        $this->db->where('bast_code', $code);
        $query = $this->db->get('tc_bast_kelurahan');
        return $query->row();
    }

    function scanKpmModel($provinsi, $kabupaten, $kecamatan, $kelurahan, $type_send, $nik)
    {
        $sql = "SELECT id as kpm_id,nama_kep_kel,concat(nik_ktp,' ') nik_ktp,alamat,
        concat(COALESCE(nik_pengganti,''),' ') nik_pengganti ,
        concat(COALESCE(nama_pengganti,''),' ') nama_pengganti ,
        concat(COALESCE(nomor_pengganti,''),' ') nomor_pengganti ,
        concat(COALESCE(alamat_pengganti,''),' ') alamat_pengganti,
        flag_image from ms_bansos mb 
        where provinsi = '" . $provinsi . "'
        and kabupaten = '" . $kabupaten . "'
        and kecamatan = '" . $kecamatan . "'
        and kelurahan = '" . $kelurahan . "'
        and type_send = " . $type_send . "
        and nik_ktp = '" . $nik . "'";
        $query = $this->db->query($sql);
        return $query->row();
    }

    function cekBastGd1kModel($tally_id,$provinsi,$kabupaten,$kecamatan,$kelurahan,$type_send)
    {
        $sql = "SELECT * from tc_bast tb 
        where tallysheet_id = $tally_id
            and provinsi  = '$provinsi'
            and kabupaten = '$kabupaten'
            and kecamatan = '$kecamatan'
            and kelurahan = '$kelurahan'
            and type_send = $type_send
            and status != 0
            and gd1k_no != ''";
        $query = $this->db->query($sql);
        return $query->row();
    }
}
