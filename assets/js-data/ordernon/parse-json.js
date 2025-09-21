onmessage = function(e) {

 var arr = e.data;
 const result = {};
  arr.forEach(function(s, i) {
  
  Object.keys(s).forEach(function(key) {
    
    var val = s[key], newKey = key.replace(/\s+/g, '_').toLowerCase();
    
    delete arr[i][key];

    arr[i][newKey] = val;
  });
});

var datasss = [];
for(let i = 0; i < arr.length; i++){ 
    if(arr[i]['orderid'] != ""){ 
        datasss.push({orderid : arr[i]['orderid'], nama : arr[i]['nama']});
    } 
}
postMessage(datasss);
  
};