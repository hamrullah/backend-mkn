
<?php defined('BASEPATH') or exit('No direct script access allowed');
require APPPATH . 'libraries/REST_Controller.php';
require APPPATH . 'libraries/Format.php';

class Login extends REST_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->helper('jwt');
		$this->load->helper('authorization');
		$this->load->helper('encodedata');
		$this->load->helper('decodedata');
		$this->load->helper('generate_token');
		$this->load->model('M_api_login');
		$this->load->model('M_api_home');
		$this->load->model('M_barang');
		$this->load->model('M_lokasi');
		$this->load->model('M_order');
		$this->load->helper('update_token');
		//$this->load->helper('update_tokenDriver');
		header("Access-Control-Allow-Origin: http://localhost:3000"); 
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Credentials: true");
	}

	public function login_post()
	{
		// $captcha = $this->post('captcha');

		// $secretKey = "6LfkRqgZAAAAAJq7bqYzr-UyqWd5eLUtawX3YQf5";
		// $ip = $_SERVER['REMOTE_ADDR'];
		// // post request to server
		// $url = 'https://www.google.com/recaptcha/api/siteverify?secret=' . urlencode($secretKey) .  '&response=' . urlencode($captcha);
		// $response = file_get_contents($url);
		// $responseKeys = json_decode($response, true);

		// // should return JSON with success as true
		// if ($responseKeys["success"]) {
			$cek = $this->M_api_login->login($this->post('username'));

			$pass = MD5($this->post('password'));

			if ($cek != null) {
				if ($pass == $cek->password) {

					$access_token = generate_token();

					$update_token = update_token($access_token, $cek->id);

					$timestamp = time();
					$expire = $timestamp + 86400;
					if ($update_token > 0) {

						$token = AUTHORIZATION::generateToken(['id' => encodedata($cek->id), 'username' => $cek->name, 'token' => $access_token, 'timestamp' => $expire]);
						$status = parent::HTTP_OK;
						$response = [
							'status' => $status,
							'username' => $cek->name,
							'role' => $cek->role,
							'token' => $token
						];
						$this->response($response, $status);
					} else {

						$this->response(['msg' => 'update token failed'], parent::HTTP_NO_CONTENT);
					}
				} else {

					$this->response(['msg' => 'Invalid password!'], parent::HTTP_METHOD_NOT_ALLOWED); //405
				}
			} else {
				$this->response(['msg' => 'user tidak di temukan!'], parent::HTTP_NOT_FOUND); //404
			}
		// } else {
		// 	$this->response(['msg' => 'captcha error !!'], parent::HTTP_NOT_ACCEPTABLE); //406
		// }
	}

	public function listLokasi_post()
    {
		  $authHeader = $this->input->get_request_header('Authorization');
    if (!$authHeader) {
        return $this->response([
            'status' => false,
            'message' => 'Authorization header missing'
        ], parent::HTTP_UNAUTHORIZED);
    }

    // Token langsung dipakai
    $token = $authHeader;
	$decoded = AUTHORIZATION::validateToken($token);

        if ($decoded === false) {
            return $this->response([
                'status' => false,
                'message' => 'Invalid or expired token'
            ], parent::HTTP_UNAUTHORIZED);
        }

        // decode userId (karena di login kamu pakai encodedata)
        $userId = decodedata($decoded->id);

        $profile = $this->M_api_home->profile($userId);

        if ($profile == null) {
            $this->Http_NotFound();
        } else {

            $limit = $this->post('limit');
            $offset = $this->post('offset');
            $list = $this->M_lokasi->getData($limit, $offset);
            if ($list != null) {
                  return $this->response([
            'status' => true,
            'data' => $list
        ], parent::HTTP_OK);
            } else {
                $status = parent::HTTP_NO_CONTENT;
                $this->response(['status' => $status, 'msg' => "list bast null"], $status);
            }
        }
    }

	public function listLokasiDropdown_post()
    {
		  $authHeader = $this->input->get_request_header('Authorization');
			if (!$authHeader) {
				return $this->response([
					'status' => false,
					'message' => 'Authorization header missing'
				], parent::HTTP_UNAUTHORIZED);
			}

			// Token langsung dipakai
			$token = $authHeader;
			$decoded = AUTHORIZATION::validateToken($token);

				if ($decoded === false) {
					return $this->response([
						'status' => false,
						'message' => 'Invalid or expired token'
					], parent::HTTP_UNAUTHORIZED);
				}

				// decode userId (karena di login kamu pakai encodedata)
				$userId = decodedata($decoded->id);

				$profile = $this->M_api_home->profile($userId);

				if ($profile == null) {
					$this->Http_NotFound();
				} else {
					$list = $this->M_lokasi->getDataDropDwon();
					if ($list != null) {
						return $this->response([
					'status' => true,
					'data' => $list
				], parent::HTTP_OK);
					} else {
						$status = parent::HTTP_NO_CONTENT;
						$this->response(['status' => $status, 'msg' => "list bast null"], $status);
					}
				}
    }

	public function listUser_get()
    {
		  $authHeader = $this->input->get_request_header('Authorization');
			if (!$authHeader) {
				return $this->response([
					'status' => false,
					'message' => 'Authorization header missing'
				], parent::HTTP_UNAUTHORIZED);
			}

			// Token langsung dipakai
			$token = $authHeader;
			$decoded = AUTHORIZATION::validateToken($token);

				if ($decoded === false) {
					return $this->response([
						'status' => false,
						'message' => 'Invalid or expired token'
					], parent::HTTP_UNAUTHORIZED);
				}

				// decode userId (karena di login kamu pakai encodedata)
				$userId = decodedata($decoded->id);

				$profile = $this->M_api_home->profile($userId);

				if ($profile == null) {
					$this->Http_NotFound();
				} else {
					$list = $this->M_lokasi->getDataUser();
					if ($list != null) {
						return $this->response([
					'status' => true,
					'data' => $list
				], parent::HTTP_OK);
					} else {
						$status = parent::HTTP_NO_CONTENT;
						$this->response(['status' => $status, 'msg' => "list bast null"], $status);
					}
				}
    }

	public function addLokasi_post(){
        $authHeader = $this->input->get_request_header('Authorization');
    if (!$authHeader) {
        return $this->response([
            'status' => false,
            'message' => 'Authorization header missing'
        ], parent::HTTP_UNAUTHORIZED);
    }

    // Token langsung dipakai
    $token = $authHeader;
	$decoded = AUTHORIZATION::validateToken($token);

        if ($decoded === false) {
            return $this->response([
                'status' => false,
                'message' => 'Invalid or expired token'
            ], parent::HTTP_UNAUTHORIZED);
        }

        // decode userId (karena di login kamu pakai encodedata)
        $userId = decodedata($decoded->id);

        $profile = $this->M_api_home->profile($userId);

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
                    'created_at' => date('Y-m-d H:i:s'),
					'status' => 1,
					'flag' => 1
                ];

                $insert = $this->M_lokasi->postAdd($data);

                if ($insert) {
                    $respon['code'] = 200;
                    $respon['msg'] = "sukses insert data";
                     return $this->response([
            'status' => true,
            'data' => $respon
        ], parent::HTTP_OK);
                } else {
                    $status = parent::HTTP_INTERNAL_SERVER_ERROR;
                    $this->response(['status' => $status, 'msg' => "gagal insert data"], $status);
                }
            }
        }
    }

	public function updateLokasi_post(){
         $authHeader = $this->input->get_request_header('Authorization');
			if (!$authHeader) {
				return $this->response([
					'status' => false,
					'message' => 'Authorization header missing'
				], parent::HTTP_UNAUTHORIZED);
			}

			// Token langsung dipakai
			$token = $authHeader;
			$decoded = AUTHORIZATION::validateToken($token);

				if ($decoded === false) {
					return $this->response([
						'status' => false,
						'message' => 'Invalid or expired token'
					], parent::HTTP_UNAUTHORIZED);
				}

				// decode userId (karena di login kamu pakai encodedata)
				$userId = decodedata($decoded->id);

				$profile = $this->M_api_home->profile($userId);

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
                     return $this->response([
							'status' => true,
							'data' => $respon
						], parent::HTTP_OK);
                } else {
                    $status = parent::HTTP_INTERNAL_SERVER_ERROR;
                    $this->response(['status' => $status, 'msg' => "gagal update data"], $status);
                }
            }
        }
    }

	public function deleteLokasi_post(){
          $authHeader = $this->input->get_request_header('Authorization');
			if (!$authHeader) {
				return $this->response([
					'status' => false,
					'message' => 'Authorization header missing'
				], parent::HTTP_UNAUTHORIZED);
			}

			// Token langsung dipakai
			$token = $authHeader;
			$decoded = AUTHORIZATION::validateToken($token);

				if ($decoded === false) {
					return $this->response([
						'status' => false,
						'message' => 'Invalid or expired token'
					], parent::HTTP_UNAUTHORIZED);
				}

				// decode userId (karena di login kamu pakai encodedata)
				$userId = decodedata($decoded->id);

				$profile = $this->M_api_home->profile($userId);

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
                    return $this->response([
							'status' => true,
							'data' => $respon
						], parent::HTTP_OK);
                } else {
                    $status = parent::HTTP_INTERNAL_SERVER_ERROR;
                    $this->response(['status' => $status, 'msg' => "gagal delete data"], $status);
                }
            }
        }
    }

	public function listBarang_post()
    {

       $authHeader = $this->input->get_request_header('Authorization');
			if (!$authHeader) {
				return $this->response([
					'status' => false,
					'message' => 'Authorization header missing'
				], parent::HTTP_UNAUTHORIZED);
			}

			// Token langsung dipakai
			$token = $authHeader;
			$decoded = AUTHORIZATION::validateToken($token);

				if ($decoded === false) {
					return $this->response([
						'status' => false,
						'message' => 'Invalid or expired token'
					], parent::HTTP_UNAUTHORIZED);
				}

				// decode userId (karena di login kamu pakai encodedata)
				$userId = decodedata($decoded->id);

				$profile = $this->M_api_home->profile($userId);

        if ($profile == null) {
            $this->Http_NotFound();
        } else {

            $limit = $this->post('limit');
            $offset = $this->post('offset');
            $list = $this->M_barang->getData($limit, $offset);
            if ($list != null) {
                 return $this->response([
            'status' => true,
            'data' => $list
        ], parent::HTTP_OK);
            } else {
                $status = parent::HTTP_NO_CONTENT;
                $this->response(['status' => $status, 'msg' => "list bast null"], $status);
            }
        }
    }

	public function addBarang_post(){
        $authHeader = $this->input->get_request_header('Authorization');
			if (!$authHeader) {
				return $this->response([
					'status' => false,
					'message' => 'Authorization header missing'
				], parent::HTTP_UNAUTHORIZED);
			}

			// Token langsung dipakai
			$token = $authHeader;
			$decoded = AUTHORIZATION::validateToken($token);

				if ($decoded === false) {
					return $this->response([
						'status' => false,
						'message' => 'Invalid or expired token'
					], parent::HTTP_UNAUTHORIZED);
				}

				// decode userId (karena di login kamu pakai encodedata)
				$userId = decodedata($decoded->id);

				$profile = $this->M_api_home->profile($userId);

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
                    'flag' => 1,
					'status' => 1
                ];

                $insert = $this->M_barang->postAdd($data);
                if ($insert) {
                    $respon['code'] = 200;
                    $respon['msg'] = 'success insert datae';
                     return $this->response([
							'status' => true,
							'data' => $respon
						], parent::HTTP_OK);
                } else {
                    $status = parent::HTTP_INTERNAL_SERVER_ERROR;
                    $this->response(['status' => $status, 'msg' => "gagal insert data"], $status);
                }
            }
        }
    }

	public function updateBarang_post(){
        $authHeader = $this->input->get_request_header('Authorization');
			if (!$authHeader) {
				return $this->response([
					'status' => false,
					'message' => 'Authorization header missing'
				], parent::HTTP_UNAUTHORIZED);
			}

			// Token langsung dipakai
			$token = $authHeader;
			$decoded = AUTHORIZATION::validateToken($token);

				if ($decoded === false) {
					return $this->response([
						'status' => false,
						'message' => 'Invalid or expired token'
					], parent::HTTP_UNAUTHORIZED);
				}

				// decode userId (karena di login kamu pakai encodedata)
				$userId = decodedata($decoded->id);

				$profile = $this->M_api_home->profile($userId);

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
                    return $this->response([
							'status' => true,
							'data' => $respon
						], parent::HTTP_OK);
                } else {
                    $status = parent::HTTP_INTERNAL_SERVER_ERROR;
                    $this->response(['status' => $status, 'msg' => "gagal update data"], $status);
                }
            }
        }
    }

	public function deleteBarang_post(){
        $authHeader = $this->input->get_request_header('Authorization');
			if (!$authHeader) {
				return $this->response([
					'status' => false,
					'message' => 'Authorization header missing'
				], parent::HTTP_UNAUTHORIZED);
			}

			// Token langsung dipakai
			$token = $authHeader;
			$decoded = AUTHORIZATION::validateToken($token);

				if ($decoded === false) {
					return $this->response([
						'status' => false,
						'message' => 'Invalid or expired token'
					], parent::HTTP_UNAUTHORIZED);
				}

				// decode userId (karena di login kamu pakai encodedata)
				$userId = decodedata($decoded->id);

				$profile = $this->M_api_home->profile($userId);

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
                    return $this->response([
							'status' => true,
							'data' => $respon
						], parent::HTTP_OK);
                } else {
                    $status = parent::HTTP_INTERNAL_SERVER_ERROR;
                    $this->response(['status' => $status, 'msg' => "gagal delete data"], $status);
                }
            }
        }
    }

	public function listInventory_post()
    {

        $authHeader = $this->input->get_request_header('Authorization');
			if (!$authHeader) {
				return $this->response([
					'status' => false,
					'message' => 'Authorization header missing'
				], parent::HTTP_UNAUTHORIZED);
			}

			// Token langsung dipakai
			$token = $authHeader;
			$decoded = AUTHORIZATION::validateToken($token);

				if ($decoded === false) {
					return $this->response([
						'status' => false,
						'message' => 'Invalid or expired token'
					], parent::HTTP_UNAUTHORIZED);
				}

				// decode userId (karena di login kamu pakai encodedata)
				$userId = decodedata($decoded->id);

				$profile = $this->M_api_home->profile($userId);

        if ($profile == null) {
            $this->Http_NotFound();
        } else {

            $limit = $this->post('limit');
            $offset = $this->post('offset');
            $list = $this->M_barang->getDataInventory($limit, $offset);
            if ($list != null) {
                return $this->response([
					'status' => true,
					'data' => $list
				], parent::HTTP_OK);
            } else {
                $status = parent::HTTP_NO_CONTENT;
                $this->response(['status' => $status, 'msg' => "list bast null"], $status);
            }
        }
    }

	public function addStokBarang_post(){
       $authHeader = $this->input->get_request_header('Authorization');
			if (!$authHeader) {
				return $this->response([
					'status' => false,
					'message' => 'Authorization header missing'
				], parent::HTTP_UNAUTHORIZED);
			}

			// Token langsung dipakai
			$token = $authHeader;
			$decoded = AUTHORIZATION::validateToken($token);

				if ($decoded === false) {
					return $this->response([
						'status' => false,
						'message' => 'Invalid or expired token'
					], parent::HTTP_UNAUTHORIZED);
				}

				// decode userId (karena di login kamu pakai encodedata)
				$userId = decodedata($decoded->id);

				$profile = $this->M_api_home->profile($userId);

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
                    return $this->response([
							'status' => true,
							'data' => $respon
						], parent::HTTP_OK);
                } else {
                    $status = parent::HTTP_INTERNAL_SERVER_ERROR;
                    $this->response(['status' => $status, 'msg' => "gagal insert data"], $status);
                }
            }
        }
    }

	 public function listOrder_post()
    {

        $authHeader = $this->input->get_request_header('Authorization');
			if (!$authHeader) {
				return $this->response([
					'status' => false,
					'message' => 'Authorization header missing'
				], parent::HTTP_UNAUTHORIZED);
			}

			// Token langsung dipakai
			$token = $authHeader;
			$decoded = AUTHORIZATION::validateToken($token);

				if ($decoded === false) {
					return $this->response([
						'status' => false,
						'message' => 'Invalid or expired token'
					], parent::HTTP_UNAUTHORIZED);
				}

				// decode userId (karena di login kamu pakai encodedata)
				$userId = decodedata($decoded->id);

				$profile = $this->M_api_home->profile($userId);

        if ($profile == null) {
            $this->Http_NotFound();
        } else {

            $limit = $this->post('limit');
            $offset = $this->post('offset');
            $list = $this->M_order->listOrderModel($limit, $offset);
            if ($list != null) {
                 return $this->response([
					'status' => true,
					'data' => $list
				], parent::HTTP_OK);
            } else {
                $status = parent::HTTP_NO_CONTENT;
                $this->response(['status' => $status, 'msg' => "list bast null"], $status);
            }
        }
    }

	public function createOrder_post(){
        $authHeader = $this->input->get_request_header('Authorization');
			if (!$authHeader) {
				return $this->response([
					'status' => false,
					'message' => 'Authorization header missing'
				], parent::HTTP_UNAUTHORIZED);
			}

			// Token langsung dipakai
			$token = $authHeader;
			$decoded = AUTHORIZATION::validateToken($token);

				if ($decoded === false) {
					return $this->response([
						'status' => false,
						'message' => 'Invalid or expired token'
					], parent::HTTP_UNAUTHORIZED);
				}

				// decode userId (karena di login kamu pakai encodedata)
				$userId = decodedata($decoded->id);

				$profile = $this->M_api_home->profile($userId);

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
                            'created_at' => date('Y-m-d H:i:s'),
							'status' => 1,
							'flag' => 1
                        ];
                        $this->db->insert('trx_detail', $dataDetail);
                    }
                    $respon['code'] = 200;
                    $respon['msg'] = 'success insert datae';
                    return $this->response([
							'status' => true,
							'data' => $respon
						], parent::HTTP_OK);
                } else {
                    $status = parent::HTTP_INTERNAL_SERVER_ERROR;
                    $this->response(['status' => $status, 'msg' => "gagal insert data"], $status);
                }
            }
        }
    }

	public function detailOrder_post(){
        $authHeader = $this->input->get_request_header('Authorization');
			if (!$authHeader) {
				return $this->response([
					'status' => false,
					'message' => 'Authorization header missing'
				], parent::HTTP_UNAUTHORIZED);
			}

			// Token langsung dipakai
			$token = $authHeader;
			$decoded = AUTHORIZATION::validateToken($token);

				if ($decoded === false) {
					return $this->response([
						'status' => false,
						'message' => 'Invalid or expired token'
					], parent::HTTP_UNAUTHORIZED);
				}

				// decode userId (karena di login kamu pakai encodedata)
				$userId = decodedata($decoded->id);

				$profile = $this->M_api_home->profile($userId);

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
                    return $this->response([
							'status' => true,
							'data' => $respon
						], parent::HTTP_OK);
                } else {
                    $status = parent::HTTP_NO_CONTENT;
                    $this->response(['status' => $status, 'msg' => "data tidak ditemukan"], $status);
                }
            }
        }
    }

	

	public function me_get()
	{
		// Ambil Authorization header langsung
		$authHeader = $this->input->get_request_header('Authorization');
		if (!$authHeader) {
			return $this->response([
				'status' => false,
				'message' => 'Authorization header missing'
			], parent::HTTP_UNAUTHORIZED);
		}

		// Token langsung dipakai
		$token = $authHeader;

		try {
			// Decode token
			$decoded = AUTHORIZATION::validateToken($token);

			if ($decoded === false) {
				return $this->response([
					'status' => false,
					'message' => 'Invalid or expired token'
				], parent::HTTP_UNAUTHORIZED);
			}

			// decode userId (karena di login kamu pakai encodedata)
			$userId = decodedata($decoded->id);

			$user = $this->M_api_login->getUserById($userId);

			if (!$user) {
				return $this->response([
					'status' => false,
					'message' => 'User not found'
				], parent::HTTP_NOT_FOUND);
			}

			return $this->response([
				'status' => true,
				'user' => [
					'id'       => $user->id,
					'username' => $user->name,
					'email'    => $user->email,
					'role'     => $user->role,
				]
			], parent::HTTP_OK);

		} catch (Exception $e) {
			return $this->response([
				'status' => false,
				'message' => 'Token error: ' . $e->getMessage()
			], parent::HTTP_UNAUTHORIZED);
		}
	}


	
}
