onmessage = function(e) {

    var result_parse = e.data;
    var success = 0;
    var failed = 0;
    for(let i = 0; i < result_parse.length; i++){   

        var json_upload = JSON.stringify({"id_city": result_parse[i]['id_city'], "city" : result_parse[i]['city']});
        var xml = new XMLHttpRequest();
        xml.onload = function() {
            if (xml.readyState === 4) {  
                if (xml.status === 200) {
                    if (JSON.parse(xml.responseText)['status'] == "sukses") {
                        postMessage("selesai");
                    }else{
                        postMessage("gagal");
                    }
                } else if (xml.status != 200) {  
                    postMessage("gagal"); 
                }  
            } 
        };

        xml.open("POST", "../../../Order/insertSubDistrict", false);
        xml.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
        xml.onerror = function () {
            postMessage("gagal");
        };
        xml.send(json_upload);                     
    }
	
};