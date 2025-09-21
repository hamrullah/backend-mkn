onmessage = function(e) {

	var json_upload = JSON.stringify({"data": e.data});
    var xml = new XMLHttpRequest();
    xml.onreadystatechange = function() {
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
    xml.send(json_upload);

	
};