<?php defined('BASEPATH') or exit('No direct script access allowed');
require APPPATH . 'core/AUTH_Controller.php';
require APPPATH . 'libraries/Format.php';

class Inventory extends AUTH_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->auth();
         $this->load->model('M_api_home');
        $this->load->model('M_barang');
        $this->load->library('CekToken');
        $this->load->library('Uuid');
        $this->load->library('HistoryBalancing');
        $this->load->helper(['authorization', 'encodedata']);
        $this->load->library('Inbox');
        $this->load->library('image_lib');
    }

    

    public function listInventory_post()
    {

        $profile = $this->M_api_home->profile($this->auth());

        if ($profile == null) {
            $this->Http_NotFound();
        } else {

            $limit = $this->post('limit');
            $offset = $this->post('offset');
            $list = $this->M_barang->getDataInventory($limit, $offset);
            if ($list != null) {
                $this->Http_Ok($list);
            } else {
                $status = parent::HTTP_NO_CONTENT;
                $this->response(['status' => $status, 'msg' => "list bast null"], $status);
            }
        }
    }

    public function addStokBarang_post(){
        $profile = $this->M_api_home->profile($this->auth());

        if ($profile == null) {
            $this->Http_NotFound();
        } else {

            $barangId = $this->post('barang_id');
            $qty = $this->post('qty');

            if (empty($barangId) || empty($qty)) {
                $status = parent::HTTP_BAD_REQUEST;
                $this->response(['status' => $status, 'msg' => "data tidak boleh kosong"], $status);
            } else {
                $data = [
                    'barang_id' => $barangId,
                    'qty' => $qty,
                    'created_by' => $profile->name,
                    'created_at' => date('Y-m-d H:i:s'),
                    'flag' => 1,
                    'status' => 1
                ];

                $insert = $this->M_barang->postAddStokBarang($data);
                if ($insert) {
                    $respon['code'] = 200;
                    $respon['msg'] = 'success insert datae';
                     $this->Http_Ok($respon);
                } else {
                    $status = parent::HTTP_INTERNAL_SERVER_ERROR;
                    $this->response(['status' => $status, 'msg' => "gagal insert data"], $status);
                }
            }
        }
    }

    

    

    

    
}
