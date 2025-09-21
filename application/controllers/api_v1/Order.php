<?php defined('BASEPATH') or exit('No direct script access allowed');
require APPPATH . 'core/AUTH_Controller.php';
require APPPATH . 'libraries/Format.php';

class Order extends AUTH_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->auth();
         $this->load->model('M_api_home');
        $this->load->model('M_order');
        $this->load->library('CekToken');
        $this->load->library('Uuid');
        $this->load->library('HistoryBalancing');
        $this->load->helper(['authorization', 'encodedata']);
        $this->load->library('Inbox');
        $this->load->library('image_lib');
    }

    

    public function listOrder_post()
    {

        $profile = $this->M_api_home->profile($this->auth());

        if ($profile == null) {
            $this->Http_NotFound();
        } else {

            $limit = $this->post('limit');
            $offset = $this->post('offset');
            $list = $this->M_order->listOrderModel($limit, $offset);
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

    public function detailOrder_post(){
        $profile = $this->M_api_home->profile($this->auth());

        if ($profile == null) {
            $this->Http_NotFound();
        } else {

            $id = $this->post('id');
            if (empty($id)) {
                $status = parent::HTTP_BAD_REQUEST;
                $this->response(['status' => $status, 'msg' => "data tidak boleh kosong"], $status);
            } else {
                $data = $this->M_order->getEditData($id);
                $detail = $this->M_order->detailOrderModel($id);
                if ($data) {
                    $respon['data'] = $data;
                    $respon['detail'] = $detail;
                    $this->Http_Ok($respon);
                } else {
                    $status = parent::HTTP_NO_CONTENT;
                    $this->response(['status' => $status, 'msg' => "data tidak ditemukan"], $status);
                }
            }
        }
    }

    public function createOrder_post(){
        $profile = $this->M_api_home->profile($this->auth());

        if ($profile == null) {
            $this->Http_NotFound();
        } else {

            $userId = $this->post('user_id');
            $totalHarga = $this->post('total_harga');
            $statusOrder = $this->post('status');
            $detail = $this->post('detail');

            if (empty($userId) || empty($totalHarga) || empty($statusOrder) || empty($detail)) {
                $status = parent::HTTP_BAD_REQUEST;
                $this->response(['status' => $status, 'msg' => "data tidak boleh kosong"], $status);
            } else {
                $codeTrx = 'TRX-' . date('YmdHis');
                $dataHeader = [
                    'user_id' => $userId,
                    'code_trx' => $codeTrx,
                    'tanggal' => date('Y-m-d H:i:s'),
                    'total_harga' => $totalHarga,
                    'status' => $statusOrder,
                    'flag' => 1,
                    'created_by' => $profile->name,
                    'created_at' => date('Y-m-d H:i:s')
                ];

                $insertHeader = $this->M_order->postAdd($dataHeader);
                if ($insertHeader) {
                    foreach ($detail as $item) {
                        $dataDetail = [
                            'header_id' => $insertHeader,
                            'barang_id' => $item['barang_id'],
                            'qty' => $item['qty'],
                            'harga' => $item['harga'],
                            'created_by' => $profile->name,
                            'created_at' => date('Y-m-d H:i:s')
                        ];
                        $this->db->insert('trx_detail', $dataDetail);
                    }
                    $respon['code'] = 200;
                    $respon['msg'] = "sukses insert data";
                    $this->Http_Ok($respon);
                } else {
                    $status = parent::HTTP_INTERNAL_SERVER_ERROR;
                    $this->response(['status' => $status, 'msg' => "gagal insert data"], $status);
                }
            }
        }
    }

    

    

    

    
}
