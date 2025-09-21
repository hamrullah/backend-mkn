onmessage = function(e) {

    var result_parse = e.data;
    var success = 0;
    var failed = 0;
    for(let i = 0; i < result_parse.length; i++){   
        var data_post = {
            alamat : result_parse[i]['alamat'],
            cs : result_parse[i]['cs'], 
            diskon : result_parse[i]['diskon'], 
            gudang : result_parse[i]['gudang'],
            hp : result_parse[i]['hp'],
            harga : result_parse[i]['harga'],
            //kecamatan_kabupaten : result_parse[i]['kecamatan_kabupaten'],
            ket : result_parse[i]['ket'], 
            kurir : result_parse[i]['kurir'], 
            nama : result_parse[i]['nama'],
            no_pesanan : result_parse[i]['no_pesanan'], 
            ongkir : result_parse[i]['ongkir'], 
            orderid : result_parse[i]['orderid'], 
            produk : result_parse[i]['produk'], 
            resi : result_parse[i]['resi'], 
            resi_booking : result_parse[i]['resi_booking'], 
            source : result_parse[i]['source'], 
            status : result_parse[i]['status'], 
            tanggal_closing : result_parse[i]['tanggal_closing'], 
            tanggal_input : result_parse[i]['tanggal_input'], 
            total_cod : result_parse[i]['total_cod'], 
            link : result_parse[i]['link'], 
            payment_metode : result_parse[i]['payment_metode']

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
                        // postMessage("failed");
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
                    // postMessage("failed");  
                }  
            } 
        };

        xml.open("POST", "../../../Order/importdata5", false);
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
          // postMessage("failed");
        };
        xml.send(json_upload);                     
    }
	
};