onmessage = function(e) {

	// var list = []; 
	// for (var i = 0; i < e.data.length; i++) {
	// 	list.push({
	// 		duration : e.data[i].duration, 
	// 		protocol_type : e.data[i].protocol_type, 
	// 		service : e.data[i].service
	// 	});
	// }

	var json_upload = "data=" + JSON.stringify({data: e.data});
	var xml = new XMLHttpRequest();
	xml.onreadystatechange = function() {
	    // if( xml.readyState== 4 && xml.status ==200 ){
	    //     console.log( xml );
	    //     postMessage("success");
	    // }else if (xml.readyState != 4 && xml.status !=200) {
	    // 	postMessage("failed");
	    // }
	    if (xml.readyState === 4) {  
	        if (xml.status === 200) {  
	          	console.log( xml );
	        	postMessage("success");
	        } else {  
	           	postMessage("failed");  
	        }  
	    } 
	};

	xml.open("POST", "../../../Order/importdata", false);
	xml.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
	xml.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
	xml.send(json_upload);

  // console.log("[B] : I receveid a " + e.data + " :-)");
  // console.log("[B] : I will respond with a PONG ;-)");
  // postMessage("PONG");
};