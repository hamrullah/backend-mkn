<?php defined('BASEPATH') or exit('No direct script access allowed');
require APPPATH . 'core/AUTH_Controller.php';
require APPPATH . 'libraries/Format.php';

class Barang extends AUTH_Controller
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

    

    public function listBarang_post()
    {

        $profile = $this->M_api_home->profile($this->auth());

        if ($profile == null) {
            $this->Http_NotFound();
        } else {

            $limit = $this->post('limit');
            $offset = $this->post('offset');
            $list = $this->M_barang->getData($limit, $offset);
            if ($list != null) {
                $this->Http_Ok($list);
            } else {
                $status = parent::HTTP_NO_CONTENT;
                $this->response(['status' => $status, 'msg' => "list bast null"], $status);
            }
        }
    }

    public function addBarang_post(){
        $profile = $this->M_api_home->profile($this->auth());

        if ($profile == null) {
            $this->Http_NotFound();
        } else {

            $nama_barang = $this->post('nama_barang');
            $sku = $this->post('sku');
            $lokasi_id = $this->post('lokasi_id');
            $harga = $this->post('harga');

            if (empty($nama_barang)) {
                $status = parent::HTTP_BAD_REQUEST;
                $this->response(['status' => $status, 'msg' => "data tidak boleh kosong"], $status);
            } else {
                $data = [
                    'nama_barang' => $nama_barang,
                    'code_barang' => 'BRG-' . date('His'),
                    'sku' => $sku,
                    'lokasi_id' => $lokasi_id,
                    'harga' => $harga,
                    'created_by' => $profile->name,
                    'created_at' => date('Y-m-d H:i:s'),
                    'flag' => 1
                ];

                $insert = $this->M_barang->postAdd($data);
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

    public function updateBarang_post(){
        $profile = $this->M_api_home->profile($this->auth());

        if ($profile == null) {
            $this->Http_NotFound();
        } else {

            $id = $this->post('id');
            $nama_barang = $this->post('nama_barang');
            $sku = $this->post('sku');
            $harga = $this->post('harga');

            if (empty($id) || empty($nama_barang)) {
                $status = parent::HTTP_BAD_REQUEST;
                $this->response(['status' => $status, 'msg' => "data tidak boleh kosong"], $status);
            } else {
                $data = [
                    'nama_barang' => $nama_barang,
                    'sku' => $sku,
                    'harga' => $harga,
                    'updated_by' => $profile->name,
                    'updated_at' => date('Y-m-d H:i:s')
                ];

                $update = $this->M_barang->postUpdate($id, $data);

                if ($update) {
                    $respon['code'] = 200;
                    $respon['msg'] = "sukses update data";
                    $this->Http_Ok($respon);
                } else {
                    $status = parent::HTTP_INTERNAL_SERVER_ERROR;
                    $this->response(['status' => $status, 'msg' => "gagal update data"], $status);
                }
            }
        }
    }

    public function deleteBarang_post(){
        $profile = $this->M_api_home->profile($this->auth());

        if ($profile == null) {
            $this->Http_NotFound();
        } else {

            $id = $this->post('id');
            if (empty($id)) {
                $status = parent::HTTP_BAD_REQUEST;
                $this->response(['status' => $status, 'msg' => "data tidak boleh kosong"], $status);
            } else {
                $data = [
                    'flag' => 0,
                    'updated_by' => $profile->name,
                    'updated_at' => date('Y-m-d H:i:s')
                ];

                $update = $this->M_barang->postUpdate($id, $data);

                if ($update) {
                    $respon['code'] = 200;
                    $respon['msg'] = "sukses delete data";
                    $this->Http_Ok($respon);
                } else {
                    $status = parent::HTTP_INTERNAL_SERVER_ERROR;
                    $this->response(['status' => $status, 'msg' => "gagal delete data"], $status);
                }
            }
        }
    }

    

    
}
