$(document).ready(function(){

            $('#label').autocomplete({
					source: "Order/search",
		 
					select: function (event, ui) {
						$('[name="label"]').val(ui.item.label);
					}
				});
				
			
			$('#konfirmasi_cancel').on('show.bs.modal', function(e) {
                $(e.currentTarget).find('span.message').text($(e.relatedTarget).data('message'));
                $(e.currentTarget).find('b.action').text($(e.relatedTarget).data('action'));
                $(e.currentTarget).find('b.name').text($(e.relatedTarget).data('name'));
                $(this).find('.btn-ok').attr('href', $(e.relatedTarget).data('href'));
            });
            
            $('#konfirmasi_success').on('show.bs.modal', function(e) {
                $(e.currentTarget).find('span.message').text($(e.relatedTarget).data('message'));
                $(e.currentTarget).find('b.action').text($(e.relatedTarget).data('action'));
                $(e.currentTarget).find('b.name').text($(e.relatedTarget).data('name'));
                $(this).find('.btn-ok').attr('href', $(e.relatedTarget).data('href'));
            });

        });
        
        $(function() {
    		$('input[name="date"]').daterangepicker({
    			startDate: $('#date').attr("data-start"),
    			endDate: $('#date').attr("data-end"),
    			timePicker: false,
    			timePickerIncrement: 30,
    			locale: {
    				format: 'DD-MM-YYYY',
    				separator: ' s/d '
    			},
    			ranges: {
    			   'Today': [moment(), moment()],
    			   'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
    			   'Last 7 Days': [moment().subtract(6, 'days'), moment()],
    			   'Last 30 Days': [moment().subtract(29, 'days'), moment()],
    			   'This Month': [moment().startOf('month'), moment().endOf('month')],
    			   'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
    			}
    		});
        
            $(window).scroll(function() {
            	if ($('input[name="daterange"]').length) {
              		$('input[name="daterange"]').daterangepicker("close");
              }
            });
        
        $.ajax({
                type: "GET",
                url: "Order/getClosingRatio",
                cache: "false",
                dataType: "json",
                success: function(data) {
                    $('#count_order').text(data.count_order);
                    $('#count_paid').text(data.count_paid);
                    $('#closing_ratio').text(data.count_paid_ratio);
                    $('#count_unpaid_order').text(data.count_unpaid);
                    
                    // Morris.Area({
                    //         element: 'extra-area-chart',
                    //         data: data.statistic,
                    //         xkey: 'Period',
                    //         ykeys: ['Paid', 'Unpaid', 'Order'],
                    //         labels: ['Paid', 'Unpaid', 'Order'],
                    //         pointSize: 3,
                    //         fillOpacity: 0,
                    //         pointStrokeColors:['green', 'red', '#006DF0'],
                    //         behaveLikeLine: true,
                    //         gridLineColor: '#e0e0e0',
                    //         lineWidth: 1,
                    //         hideHover: 'auto',
                    //         lineColors: ['green', 'red', '#006DF0'],
                    //         resize: true  
                    // });
                }
        }); 
        
        $.ajax({
                type: "GET",
                url: "Order/getProvince",
                cache: "false",
                dataType: "json",
                success: function(data) {
                    $('#state').append($('<option></option>').attr('value', "").text("--pilih--"));
                    $.each(data, function (key, entry) {
                        $('#state').append($('<option></option>').attr('value', entry.id+'+'+entry.name).text(entry.name));
                    })
                }
        }); 
        
        $('#state').on('change', function() {
              var value = $(this).val();
              if(value != ''){
                    var value = $(this).val().split("+");
                    $('#city').find('option').remove().end();
                    $('#district').find('option').remove().end();
                    
                     $.ajax({
                        type: "GET",
                        url: "Order/getCity",
                        cache: "false",
                        dataType: "json",
                        data: { prov_id: value[0] },
                        success: function(data) {
                            $('#city').append($('<option></option>').attr('value', "").text("--pilih--"));
                            $.each(data, function (key, entry) {
                                $('#city').append($('<option></option>').attr('value', entry.id+'+'+entry.name).text(entry.name));
                            })
                        }
                  });       
              }
        });
        
        $('#city').on('change', function() {
              var value = $(this).val();
              if(value != ''){
                  
                    var value = $(this).val().split("+");
                    $('#district').find('option').remove().end();
                    
                     $.ajax({
                        type: "GET",
                        url: "Order/getDistrict",
                        cache: "false",
                        dataType: "json",
                        data: { city_id: value[0] },
                        success: function(data) {
                            $('#district').append($('<option></option>').attr('value', "").text("--pilih--"));
                            $.each(data, function (key, entry) {
                                $('#district').append($('<option></option>').attr('value', entry.id+'+'+entry.name).text(entry.name));
                            })
                        }
                  });       
              }
        });
        
        var linkUrl = 'Order/getIndex/';
        var param = '';
        var role = '';
        
        callIndex();
        
        function callIndex(){
            $('#overlay').fadeIn();
            loadPagination(0);   
        }
        
        $('#search-code-order').on('click', function(e){
            if($('#label').val() != ''){
                $('#overlay').fadeIn();
                linkUrl = 'Order/search_data/';
                param = 'label=' + $('#label').val();
                loadPagination(0);   
            }
        });
        
        $('#search-data-by-date').on('click', function(e){
            if($('#dates_status').val() != '' &&  $('#status_transactions').val() != ''){
                $('#overlay').fadeIn();
                linkUrl = 'Order/search_data_by_date/';
                param = 'date=' + $('#dates_status').val() + '&status=' + $('#status_transactions').val();
                loadPagination(0);
                
                $.ajax({
                        type: "GET",
                        url: "Order/getClosingRatioRate",
                        cache: "false",
                        dataType: "json",
                        data: { date: $('#dates_status').val() },
                        success: function(data) {
                                $('#overlay').fadeOut().delay(400);
                                $('#count_order').text(data.count_order);
                                $('#count_paid').text(data.count_paid);
                                $('#closing_ratio').text(data.count_paid_ratio);
                                $('#count_unpaid_order').text(data.count_unpaid);
                                    
                                $("#extra-area-chart").empty();
                                    
                                Morris.Area({
                                    element: 'extra-area-chart',
                                    data: data.statistic,
                                    xkey: 'Period',
                                    ykeys: ['Paid', 'Unpaid', 'Order'],
                                    labels: ['Paid', 'Unpaid', 'Order'],
                                    pointSize: 3,
                                    fillOpacity: 0,
                                    pointStrokeColors:['green', 'red', '#006DF0'],
                                    behaveLikeLine: true,
                                    gridLineColor: '#e0e0e0',
                                    lineWidth: 1,
                                    hideHover: 'auto',
                                    lineColors: ['green', 'red', '#006DF0'],
                                    resize: true
                                        
                                });
                        }
                }); 
            }
        });
        
        $('#search-area').on('click', function(e){
            if($('#state').val() != '' && $('#city').val() != '' && $('#district').val() != ''){
                $('#overlay').fadeIn();
                linkUrl = 'Order/search_area/';
                param = 'province=' + $('#state').val().split("+")[1] + '&city=' + $('#city').val().split("+")[1] + '&district=' + $('#district').val().split("+")[1];
                loadPagination(0);   
            }
        });
        
        $('#search-process').on('click', function(e){
            if( $('#status_process').val() != ''){
                $('#overlay').fadeIn();
                linkUrl = 'Order/search_progress/';
                param = 'status=' + $('#status_process').val() + '&date=' + $('#date_process').val();
                loadPagination(0);   
            }
        });
        
        $('#search-payment').on('click', function(e){
            if($('#payment_status').val() != '' && $('#payment_method').val() != ''){
                $('#overlay').fadeIn();
                linkUrl = 'Order/search_payment/';
                param = 'payment_status=' + $('#payment_status').val() + '&payment_method=' + $('#payment_method').val();
                loadPagination(0);   
            }
        });
        
        function loadPagination(pagno){
                $.ajax({
                    url: linkUrl+pagno,
                    type: 'get',
                    dataType: 'json',
                    data : param,
                    success: function(response){

                        linkUrl = response.url;
                        param = response.params;
                        role = response.role;

                        $('#overlay').fadeOut().delay(400);

                        setTimeout(function () {
                            $('#pagination').html(response.pagination.replace(/\\/g, ''));
                            createTable(response.result,response.row);  
                        }, 500);

                    },
                    error: function (jqXHR, exception) {
                        $('#overlay').fadeOut().delay(400);

                        setTimeout(function () {

                            $('#data tbody').empty();
                            var tr = '';
                            if (jqXHR.status === 0) {                                
                                tr = "<tr>";
                                tr += "<td colspan='11' class='text-left'><i class='fa fa-exclamation-circle fa-lg text-danger'><span class='errorFound'>Not connect, Verify Network.</span></i></td>";
                                tr += "</tr>";
                            } else if (jqXHR.status == 404) {
                                tr = "<tr>";
                                tr += "<td colspan='11' class='text-left'><i class='fa fa-exclamation-circle fa-lg text-danger'><span class='errorFound'>Requested page not found. [404]</span></i></td>";
                                tr += "</tr>";
                            } else if (jqXHR.status == 500) {
                                tr = "<tr>";
                                tr += "<td colspan='11' class='text-left'><i class='fa fa-exclamation-circle fa-lg text-danger'><span class='errorFound'>Internal Server Error [500].</span></i></td>";
                                tr += "</tr>";
                            } else if (exception === 'parsererror') {
                                tr = "<tr>";
                                tr += "<td colspan='11' class='text-left'><i class='fa fa-exclamation-circle fa-lg text-danger'><span class='errorFound'>Requested JSON parse failed.</span></i></td>";
                                tr += "</tr>";
                            } else if (exception === 'timeout') {
                                tr = "<tr>";
                                tr += "<td colspan='11' class='text-left'><i class='fa fa-exclamation-circle fa-lg text-danger'><span class='errorFound'>Time out error.</span></i></td>";
                                tr += "</tr>";
                            } else if (exception === 'abort') {
                                tr = "<tr>";
                                tr += "<td colspan='11' class='text-left'><i class='fa fa-exclamation-circle fa-lg text-danger'><span class='errorFound'>Ajax request aborted.</span></i></td>";
                                tr += "</tr>";
                            } else {
                                tr = "<tr>";
                                tr += "<td colspan='11' class='text-left'><i class='fa fa-exclamation-circle fa-lg text-danger'><span class='errorFound'>Uncaught Error. "+jqXHR.responseText+"</span></i></td>";
                                tr += "</tr>";
                            }
                            $('#data tbody').append(tr);
                        }, 500);
                    }
                });
            }
            
            function createTable(result, sno){
                if (result.length > 0) {
                    sno = Number(sno);
                    $('#data tbody').empty();
                    for(index in result){
                        var id = result[index].id;
                        var code_order = result[index].code_order;
                        var name_user = '<span style="color: #4b7ab3; font-weight: bold; font-size: 15px">' + result[index].name_order +'</span><br>'+
                                        '<span style="font-size: 13px; color: #929292;">'+ result[index].phone +'</span>';
                        var name_product = '<span class="span-dots" title="'+ result[index].name_product +'">'+ result[index].name_product +'</span>';
                        var bump_price = result[index].bump_price;
                        var status = result[index].status;
                        var state = result[index].state;
                        var payment_status = result[index].payment_status;
                        var coupon = result[index].coupon;
                        
                        var handle_name = '';
                        if(result[index].handle_name === null){
                            handle_name = '';
                        }else{
                            handle_name = result[index].handle_name;
                        }
                        
                        var created_date = getFormattedDate(result[index].created_date);

                        var label_status = '';
                        if(status == 0){
                            label_status = '<span class="ds-warning">Pending</span>';
                        }else if(status == 1 || status == 2){
                            label_status = '<span class="ds-processing">Processing</span>';
                        }else if(status == 4){
                            label_status = '<span class="ds-success">Success</span>';
                        }else if(status == 5){
                            label_status = '<span class="ds-cancel">Cancelled</span>';
                        }

                        var label_payment_status = '';
                        if(payment_status == 1){
                            label_payment_status = '<span class="ds-success">Paid</span>';
                        }else if(payment_status == 2){
                            label_payment_status = '<span class="ds-danger">Unpaid</span>';
                        }
                        
                        var button_edit = '<a href="Order/edit/?id='+ id + '" style="margin-left: 5px;" target="_blank">'+
                                                '<button data-toggle="tooltip" title="Edit Order" class="btn btn-default btn-sm">'+
                                                    '<i class="nav-icon fas fa-edit" style="color: #5bb505;"></i>'+
                                                '</button>'+
                                             '</a>';
                         
                         
                        var button_followup = '';
                        if(role == 'CS'){
                            if(status == 0 || status == 1){
                                button_followup = '<a href="https://api.whatsapp.com/send?phone='+result[index].phone+'&text=Hi%20'+result[index].name_order+'%20Kami%20Dari%20ZERONEJAPAN.%0APesanan%20Anda%20sedang%20diproses" style="margin-left: 5px;" target="_blank">'+
                                                    '<button data-toggle="tooltip" title="Send Message" class="btn btn-default btn-sm">'+
                                                                '<i class="fa fa-paper-plane fa-lg" style="color: skyblue;"></i>'+
                                                   '</button>'+
                                                '</a>';
                            }else if(status == 2){
                                var url = encodeURI('https://zeroneindonesia.com/cekResi/'+ result[index].receipt_number);
                                button_followup = '<a href="https://api.whatsapp.com/send?phone='+result[index].phone+'&text=Hi%20'+result[index].name_order+'%20Pesanan%20Anda%20sudah%20dikirim.%0ACek%20Resi%20%3A%20'+url+'" style="margin-left: 5px;" target="_blank">'+
                                                    '<button data-toggle="tooltip" title="Send Message" class="btn btn-default btn-sm">'+
                                                                '<i class="fa fa-paper-plane fa-lg" style="color: skyblue;"></i>'+
                                                   '</button>'+
                                                '</a>';
                            }
                        }
                        
                        var button_view = '';
                        if(role == 'CS'){
                            if(status >= 0 && status <= 2){
                                button_view = '<a href="Order/view/?id='+ id + '" style="margin-left: 5px;" target="_blank">'+
                                                '<button data-toggle="tooltip" title="Edit Order" class="btn btn-default btn-sm">'+
                                                    '<i class="fa fa-eye" style="color: #000000;"></i>'+
                                                '</button>'+
                                             '</a>';
                            }
                        }
                        
                        var button_cancel = '';
                        if(status < 4){
                                button_cancel = '<a data-toggle="modal" data-target="#konfirmasi_cancel" data-href="Order/cancelTransaction/?id='+ id + '" data-message="Apakah anda yakin ingin" data-name="'+ code_order +'" data-action="Membatalkan" style="margin-left: 5px;" >'+
                                                    '<button data-toggle="tooltip" title="Cancelled Order" class="btn btn-default btn-sm">'+
                                                        '<i class="fa fa-close" style="color: red;"></i>'+
                                                    '</button>'+
                                                '</a>';
                            }
                        
                        var button_success = '';
                        if(status > 0 && status < 4){
                                button_success = '<a data-toggle="modal" data-target="#konfirmasi_success" data-href="Order/successTransaction/?id='+ id + '" data-message="Apakah anda yakin no order" data-name="Telah Selesai" data-action="'+ code_order +'" style="margin-left: 5px;" >'+
                                                    '<button data-toggle="tooltip" title="Success Order" class="btn btn-default btn-sm">'+
                                                        '<i class="fa fa-check" style="color: green;"></i>'+
                                                    '</button>'+
                                                '</a>';
                            }

                        sno+=1;

                        var tr = "<tr>";
                        tr += "<td class='no'>"+ sno +"</td>";
                        tr += "<td class='id_order'>"+ code_order +"</td>";
                        tr += "<td class='name_user'>"+ name_user +"</td>";
                        tr += "<td class='name_product'>"+ name_product +"</td>";
                        tr += "<td class='bump'>"+ state +"</td>";
                        tr += "<td class='status'>"+ label_status +"</td>";
                        tr += "<td class='coupon'>"+ coupon +"</td>";
                        tr += "<td class='payment_status'>"+ label_payment_status +"</td>";
                        tr += "<td class='handle'>"+ handle_name +"</td>";
                        tr += "<td class='order_date'>"+ created_date +"</td>";
                        tr += "<td>"+ button_edit + button_followup + button_view + button_cancel + button_success +"</td>";
                        tr += "</tr>";
                        $('#data tbody').append(tr);
                        
                    }
                    checkShowHideColumn();
                }else{
                        $('#data tbody').empty();
                        var tr = "<tr>";
                        tr += "<td colspan='11' class='text-left'><i class='fa fa-search-minus fa-lg text-secondary'><span class='errorFound'>Data kosong</span></i></td>";
                        tr += "</tr>";
                        $('#data tbody').append(tr);
                }
            }
            
            function checkShowHideColumn(){
                $("input:checkbox:not(:checked)").each(function() {
                    var column = "table ." + $(this).attr("name");
                    $(column).hide();
                });
            }
            
            $("input:checkbox:not(:checked)").each(function() {
                var column = "table ." + $(this).attr("name");
                $(column).hide();
            });
            
            $("input:checkbox").click(function(){
                var column = "table ." + $(this).attr("name");
                $(column).toggle();
            });
            
            $('#pagination').on('click','a',function(e){
                $('#overlay').fadeIn();
                e.preventDefault(); 
                var pageno = $(this).attr('data-ci-pagination-page');
                loadPagination(pageno);
            });
        
            function getFormattedDate(dates) {
              var date = new Date(dates);  
              var year = date.getFullYear();
            
              var month = (1 + date.getMonth()).toString();
              month = month.length > 1 ? month : '0' + month;
            
              var day = date.getDate().toString();
              day = day.length > 1 ? day : '0' + day;
              
              return day + '-' + month + '-' + year;
            }

            $('#btn-upload').on('click', function(e){


                $('#success-upload').hide();
                $('#failed-upload').hide();
                $('#message-upload').text("Mohon tunggu . . .");
                $('#loading-upload').show();
                $('#modal-footer-upload').hide();
                $("#modal-upload-excel").modal('show');

                setTimeout(function(){
                    
                    var fileUpload = $("#fileUpload")[0];
 
                    var regex = /^([a-zA-Z0-9\s_\\.\-:])+(.xls|.xlsx)$/;
                    if (regex.test(fileUpload.value.toLowerCase())) {
                        if (typeof (FileReader) != "undefined") {
                            var reader = new FileReader();
             
                            if (reader.readAsBinaryString) {
                                reader.onload = function (e) {
                                    ProcessExcel(e.target.result);
                                };
                                reader.readAsBinaryString(fileUpload.files[0]);
                            } else {
                                
                                reader.onload = function (e) {
                                    var data = "";
                                    var bytes = new Uint8Array(e.target.result);
                                    for (var i = 0; i < bytes.byteLength; i++) {
                                        data += String.fromCharCode(bytes[i]);
                                    }
                                    ProcessExcel(data);
                                };
                                reader.readAsArrayBuffer(fileUpload.files[0]);
                            }
                        } else {
                            $('#success-upload').hide();
                            $('#failed-upload').show();
                            $('#message-upload').text("Tidak support HTML5");
                            $('#loading-upload').hide();
                            $('#modal-footer-upload').show();
                        }
                    } else {
                        $('#success-upload').hide();
                        $('#failed-upload').show();
                        $('#message-upload').text("Ekstensi file harus .xlx | .xlsx");
                        $('#loading-upload').hide();
                        $('#modal-footer-upload').show();
                    }

                }, 3000);

            });

            function ProcessExcel(data) {
        
                var workbook = XLSX.read(data, {
                    type: 'binary'
                });
     
                var firstSheet = workbook.SheetNames[0];
                var excelRows = XLSX.utils.sheet_to_row_object_array(workbook.Sheets[firstSheet]);
                console.log(excelRows);

                // var json_upload = JSON.stringify({"data": excelRows});
                // var xml = new XMLHttpRequest();
                // xml.onreadystatechange = function() {
                //     if (xml.readyState === 4) {  
                //         if (xml.status === 200) {  
                //             console.log( xml );
                //             postMessage("success");
                //         } else {  
                //             postMessage("failed");  
                //         }  
                //     } 
                // };

                // xml.open("POST", "Order/importdata", false);
                // xml.setRequestHeader("Content-type", "application/x-www-form-urlencoded");
                // xml.send(json_upload);

                if ("function" !== typeof window.Worker) {
                  throw "Your browser doesn't support Web Workers";
                }
                var thread = new Worker("./assets/js-data/order/background-thread-2.js");
                thread.onmessage = function(e) {
                  console.log("[A] : I received a " + e.data + " :-P");
                  if (e.data == "success") {
                    $('#success-upload').show();
                    $('#failed-upload').hide();
                    $("#fileUpload").val(null);
                    $('#message-upload').text("Berhasil upload data");
                    $('#loading-upload').hide();
                    $('#modal-footer-upload').show();
                  }else if(e.data == "failed"){
                    $('#success-upload').hide();
                    $('#failed-upload').show();
                    $('#message-upload').text("Gagal upload data");
                    $('#loading-upload').hide();
                    $('#modal-footer-upload').show();
                  }
                };
                thread.onerror = function(e) {
                  console.log(e);
                    $('#success-upload').hide();
                    $('#failed-upload').show();
                    $('#message-upload').text("Gagal upload data");
                    $('#loading-upload').hide();
                    $('#modal-footer-upload').show();
                };

                console.log("[A] : I'm sending a PING :-)");
                thread.postMessage(excelRows);

            }
        
    });    
