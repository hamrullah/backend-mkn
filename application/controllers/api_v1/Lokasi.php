<?php defined('BASEPATH') or exit('No direct script access allowed');
require APPPATH . 'core/AUTH_Controller.php';
require APPPATH . 'libraries/Format.php';

class Lokasi extends AUTH_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->auth();
         $this->load->model('M_api_home');
        $this->load->model('M_lokasi');
        $this->load->library('CekToken');
        $this->load->library('Uuid');
        $this->load->library('HistoryBalancing');
        $this->load->helper(['authorization', 'encodedata']);
        $this->load->library('Inbox');
        $this->load->library('image_lib');
        header("Access-Control-Allow-Origin: http://localhost:3000"); 
        header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
        header("Access-Control-Allow-Headers: Content-Type, Authorization");
        header("Access-Control-Allow-Credentials: true");

         if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
            http_response_code(200);
            exit();
        }
    }

    

    public function listLokasi_post()
    {

        $profile = $this->M_api_home->profile($this->auth());

        if ($profile == null) {
            $this->Http_NotFound();
        } else {

            $limit = $this->post('limit');
            $offset = $this->post('offset');
            $list = $this->M_lokasi->getData($limit, $offset);
            if ($list != null) {
                $this->Http_Ok($list);
            } else {
                $status = parent::HTTP_NO_CONTENT;
                $this->response(['status' => $status, 'msg' => "list bast null"], $status);
            }
        }
    }

    public function addLokasi_post(){
        $profile = $this->M_api_home->profile($this->auth());

        if ($profile == null) {
            $this->Http_NotFound();
        } else {

            $nama_lokasi = $this->post('nama_lokasi');

            if (empty($nama_lokasi)) {
                $status = parent::HTTP_BAD_REQUEST;
                $this->response(['status' => $status, 'msg' => "data tidak boleh kosong"], $status);
            } else {
                $data = [
                    'nama_lokasi' => $nama_lokasi,
                    'code_lokasi' => 'LOC-' . date('His'),
                    'created_by' => $profile->name,
                    'created_at' => date('Y-m-d H:i:s')
                ];

                $insert = $this->M_lokasi->postAdd($data);

                if ($insert) {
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

    public function updateLokasi_post(){
        $profile = $this->M_api_home->profile($this->auth());

        if ($profile == null) {
            $this->Http_NotFound();
        } else {

            $id = $this->post('id');
            $nama_lokasi = $this->post('nama_lokasi');

            if (empty($id) || empty($nama_lokasi)) {
                $status = parent::HTTP_BAD_REQUEST;
                $this->response(['status' => $status, 'msg' => "data tidak boleh kosong"], $status);
            } else {
                $data = [
                    'nama_lokasi' => $nama_lokasi,
                    'updated_by' => $profile->name,
                    'updated_at' => date('Y-m-d H:i:s')
                ];

                $update = $this->M_lokasi->postUpdate($id, $data);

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

    public function deleteLokasi_post(){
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

                $update = $this->M_lokasi->postUpdate($id, $data);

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
