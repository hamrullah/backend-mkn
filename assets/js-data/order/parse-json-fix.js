onmessage = function(e) {



 var arr = e.data;

 const result = {};

  arr.forEach(function(s, i) {

  

  Object.keys(s).forEach(function(key) {

    

    var val = s[key], newKey = key.replace(/\s+/g, '_').replace("&", "_").toLowerCase();

    

    delete arr[i][key];



    arr[i][newKey] = val;

  });

});



console.log(arr);

var datasss = [];

for(let i = 0; i < arr.length; i++){ 

    if(arr[i]['orderid'] != ""){ 

        datasss.push({

        	alamat : arr[i]['alamat'],

            no_rt : arr[i]['no_rt'], 

            no_rw : arr[i]['no_rw'], 

            kelurahan : arr[i]['kelurahan'],

            kecamatan : arr[i]['kecamatan'],

            kabupaten : arr[i]['kabupaten'],

            nik_ktp : arr[i]['nik_ktp'],

            kode_pos : arr[i]['kode_pos'], 

            nama_kep_kel : arr[i]['nama_kep_kel'], 

            jml_anggota_aktif : arr[i]['jml_anggota_aktif']

        });

    } 

}

postMessage(datasss);

  

};