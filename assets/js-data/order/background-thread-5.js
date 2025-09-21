onmessage = function(e) {

    var result_parse = e.data;
    for(let i = 0; i < result_parse.length; i++){ 
        var data_post = {
            alamat : result_parse[i]['alamat'],
            cs : result_parse[i]['cs'], 
            diskon : result_parse[i]['diskon'], 
            gudang : result_parse[i]['gudang'],
            hp : result_parse[i]['hp'],
            harga : result_parse[i]['harga'],
            kecamatan_kabupaten : result_parse[i]['kecamatan_kabupaten'],
            ket : result_parse[i]['ket'], 
            kuri : result_parse[i]['kurir'], 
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
        xml.onreadystatechange = function() {
            if (xml.readyState === 4) {  
                if (xml.status === 200) {
                    if (i == result_parse.length - 1) {
                        postMessage("success-semua");
                    }else{
                        postMessage("success mengirim data (" + (i + 1) + ") dari (" + result_parse.length + ")");
                    }
                } else if (xml.status != 200) {  
                    postMessage("failed");  
                }  
            } 
        };

        xml.open("POST", "../../../Order/importdata4", false);
        xml.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xml.onerror = function () {
          postMessage("failed");
        };
        xml.send(json_upload);                     
    }
	
};