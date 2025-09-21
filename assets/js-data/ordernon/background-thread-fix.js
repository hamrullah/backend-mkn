onmessage = function(e) {



    var result_parse = e.data;

    var success = 0;

    var failed = 0;
    
    for(let i = 0; i < result_parse.length; i++){   

        var data_post = {

            alamat : result_parse[i]['alamat'],

            no_rt : result_parse[i]['no_rt'], 

            no_rw : result_parse[i]['no_rw'], 

            kelurahan : result_parse[i]['kelurahan'],

            kecamatan : result_parse[i]['kecamatan'],

            kabupaten : result_parse[i]['kabupaten'],

            nik_ktp : result_parse[i]['nik_ktp'],

            kode_pos : result_parse[i]['kode_pos'], 

            nama_kep_kel : result_parse[i]['nama_kep_kel'], 

            jml_anggota_aktif : result_parse[i]['jml_anggota_aktif']



        };

        var json_upload = JSON.stringify({"data": data_post});

        var xml = new XMLHttpRequest();

        xml.onload = function() {

            if (xml.readyState === 4) {  

                if (xml.status === 200) {

                    if (JSON.parse(xml.responseText)['status'] == "sukses") {

                        success += 1;

                        if (failed + success == result_parse.length) {

                            postMessage("selesai");

                        }else{

                            if (failed > 0) {

                                postMessage("gagal (" + failed + ") | success mengirim data (" + success + ") dari (" + result_parse.length + ")");

                            }else{

                                postMessage("success mengirim data (" + success + ") dari (" + result_parse.length + ")");

                            }

                        }

                    }else{

                        failed += 1;

                        if (failed + success == result_parse.length) {

                            postMessage("selesai");

                        }else{

                            if (failed > 0) {

                                postMessage("gagal (" + failed + ") | success mengirim data (" + success + ") dari (" + result_parse.length + ")");

                            }else{

                                postMessage("success mengirim data (" + success + ") dari (" + result_parse.length + ")");

                            }

                        }

                    }

                } else if (xml.status != 200) {  

                    failed += 1;

                    if (failed + success == result_parse.length) {

                            postMessage("selesai");

                        }else{

                            if (failed > 0) {

                                postMessage("gagal (" + failed + ") | success mengirim data (" + success + ") dari (" + result_parse.length + ")");

                            }else{

                                postMessage("success mengirim data (" + success + ") dari (" + result_parse.length + ")");

                            }

                        }

                }  

            } 

        };



        xml.open("POST", "../../../OrderNon/importdata5", false);

        xml.setRequestHeader("Content-type", "application/x-www-form-urlencoded");

        xml.onerror = function () {

            failed += 1;

            if (failed + success == result_parse.length) {

                postMessage("selesai");

            }else{

                if (failed > 0) {

                    postMessage("gagal (" + failed + ") | success mengirim data (" + success + ") dari (" + result_parse.length + ")");

                }else{

                    postMessage("success mengirim data (" + success + ") dari (" + result_parse.length + ")");

                }

            }

        };

        xml.send(json_upload);                     

    }

	

};