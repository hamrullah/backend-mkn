<?php if (!defined('BASEPATH')) exit('No direct script access allowed');

class M_login extends CI_Model
{

  public function __construct()
  {
    parent::__construct();
  }

  function getUser($name)
  {
    $this->db->where('name', $name);
    $this->db->where('status', 1);
    $query = $this->db->get('ms_user');
    return $query->row();
  }

  function getMenu($user_id)
  {
    $sql = "SELECT mm.module_name,mm.icon,mm.module_url,is_parent,mml.`order` FROM (
      SELECT * FROM ms_user
      WHERE id = ?) mu
      JOIN ms_role mr 
      ON mu.role = mr.role
      JOIN ms_module_link mml 
      ON mr.id=mml.role_id 
      AND mml.status = 1
      JOIN ms_module mm 
      ON mml.module_id = mm.id 
      ORDER BY `order` ASC";
    $query = $this->db->query($sql, [$user_id]);
    return $query->result();
  }

  function getUrl_logo($user_id)
  {
    $sql = "SELECT me.logo_url
    FROM ms_user mu
    left join ms_provinsi mp on mu.provinsi = mp.fullname 
        left join ms_expedition me on mp.expedition_id = me.id
    WHERE mu.id = ?";
    $query = $this->db->query($sql, [$user_id]);
    $result = $query->row(); // Mengambil satu baris hasil query

    if ($result) {
        return $result->logo_url; // Kembalikan nilai logo_url
    } else {
        return null; // Kembalikan null jika tidak ada hasil
    }
  }

  function getUrl_logo1($user_id)
  {
    $sql = "SELECT e.logo_url
    FROM bapang.ms_user u
    JOIN bapang.ms_expedition e ON u.expedition_id = e.id
    WHERE u.id = ?";
    $query = $this->db->query($sql, [$user_id]);
    $result = $query->row(); // Mengambil satu baris hasil query

    if ($result) {
        return $result->logo_url; // Kembalikan nilai logo_url
    } else {
        return null; // Kembalikan null jika tidak ada hasil
    }
  }

  function getModuleRole($role)
  {
    $condition = "status != 0 AND role_name='" . $role . "' order by id asc";
    $this->db->where($condition);
    $query = $this->db->get('ms_user_module');

    return $query->result();
  }

  function getRoleRedirect($role)
  {
    $this->db->where('role_name', $role);
    $query = $this->db->get('ms_role');

    return $query->result();
  }

  function getRole($user_id)
  {
    $this->db->where('user_id', $user_id);
    $query = $this->db->get('v_access');
    return $query->result();
  }
}
