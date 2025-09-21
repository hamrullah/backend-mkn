onmessage = function(e) {

 var arr = e.data;
 const result = {};
  arr.forEach(function(s, i) {
  
  Object.keys(s).forEach(function(key) {
    
    var val = s[key], newKey = key.replace(/\s+/g, '_').replace("&", "_)").toLowerCase();
    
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
            cs : arr[i]['cs'], 
            diskon : arr[i]['diskon'], 
            gudang : arr[i]['gudang'],
            hp : arr[i]['hp'],
            harga : arr[i]['harga'],
            kecamatan_kabupaten : arr[i]['kecamatan_kabupaten'],
            ket : arr[i]['ket'], 
            kuri : arr[i]['kurir'], 
            nama : arr[i]['nama'],
            no_pesanan : arr[i]['no_pesanan'], 
            ongkir : arr[i]['ongkir'], 
            orderid : arr[i]['orderid'], 
            produk : arr[i]['produk'], 
            resi : arr[i]['resi'], 
            resi_booking : arr[i]['resi_booking'], 
            source : arr[i]['source'], 
            status : arr[i]['status'], 
            tanggal_closing : arr[i]['tanggal_closing'], 
            tanggal_input : arr[i]['tanggal_input'], 
            total_cod : arr[i]['total_cod'], 
            link : arr[i]['link'], 
            payment_metode : arr[i]['payment_metode']
        });
    } 
}
postMessage(datasss);
  
};