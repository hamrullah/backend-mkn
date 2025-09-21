$(document).ready(function(){
			
			var kota_tujuan = "";
			var provinsi_tujuan = "";

            $("#new_order").bind("paste input propertychange", function(e){
                  var pastedData = this.value;
                  setTimeout(function(e) {
                    parserData(pastedData);
                  }, 100);
              });

            function parserData(datas){
				$('#nama_order').val("");
				$('#produk_order').val("");
				$('#payment_order').val("");
				$('#kurir_order').val("");
				$('#diskon_order').val("");
				$('#alamat_order').val("");
				$('#kecamatan_order').val("");
				$('#ongkir_data_order').val("");
				$('#code_product').val("");
				$('#price_product').val("");
				$('#pilih_kecamatan').hide();
				$('#select-subdistrict').find('option').remove().end()
				$('#loading-ongkir').hide();
				
				var dataarray = datas.split("\n");
                for(let i = 0; i < dataarray.length; i++){ 
					var values;
					if(dataarray[i].includes("=")){
						values = dataarray[i].split("=");
					}else if(dataarray[i].includes(":")){
						values = dataarray[i].split(":"); 
					}
					
					if($('#' + values[0].toLowerCase().replace(/\s/g, "") + "_order").attr("data-type") == "number"){
						if($.isNumeric(values[1])){
							$('#' + values[0].toLowerCase().replace(/\s/g, "") + "_order").val(values[1]);
						}else{
							$('#' + values[0].toLowerCase().replace(/\s/g, "") + "_order").val(""); 
						}
					}else{
						$('#' + values[0].toLowerCase().replace(/\s/g, "") + "_order").val(values[1])   
					}    
                }
                $('#simpan-order').show(); 
				getOngkir();  
            }
			
			function getOngkir(){
				if($('#produk_order').val().trim() != '' && $('#kecamatan_order').val().trim() && $('#kurir_order').val().trim()){
					$('#loading-ongkir').show();
					$.ajax({
							type: "GET",
							url: "Order/cekOngkirFromProductAndAddress",
							cache: "false",
							dataType: "json",
							data: { address: $('#kecamatan_order').val().trim(), 
									product : $('#produk_order').val().trim(),
									kurir : $('#kurir_order').val().trim() 
									},
							success: function(data) {
								if(data.status == 200){
									$('#loading-ongkir').hide();
									kota_tujuan = data.kotatujuan;
									provinsi_tujuan = data.provinsitujuan;
									$('#ongkir_data_order').val(data.harga);
									$('#code_product').val(data.code_product);
									$('#price_product').val(data.harga_product);
								}else if(data.status == 300){
									$('#loading-ongkir').hide();
									$('#ongkir_data_order').val("");
									$('#code_product').val(data.code_product);
									$('#price_product').val(data.harga_product);
									$('#pilih_kecamatan').show();
									$('#select-subdistrict').find('option').remove().end()
									$('#select-subdistrict').append($('<option></option>').attr('value', "").text("--pilih kecamatan--"));
									$.each(data.data, function (key, entry) {
										$('#select-subdistrict').append($('<option></option>').attr('value', entry.sub_district + '+' + data.weight).text(entry.name_city + " - " + entry.name));
									})
								}else{
									kota_tujuan = "";
									provinsi_tujuan = "";
									$('#loading-ongkir').hide();
									$('#ongkir_data_order').val("");
								}
							},
							error: function (jqXHR, exception) {
								$('#loading-ongkir').hide();
								$('#ongkir_data_order').val(exception);
							}
					}); 
				}
			}
			
			$('#select-subdistrict').on('change', function() {
				  var value = $(this).val();
				  $('#loading-ongkir').show();
				  if(value != '' && $('#kurir_order').val().trim() != ""){
					    $('#ongkir_data_order').val("");
						var value = $(this).val().split("+");
						 $.ajax({
							type: "GET",
							url: "Order/getCostFromSelectMultiSubDistrict",
							cache: "false",
							dataType: "json",
							data: { sub_district: value[0], weight: value[1], courier : $('#kurir_order').val().trim(), },
							success: function(data) {
								$('#loading-ongkir').hide();
								$('#ongkir_data_order').val(data.harga);
								kota_tujuan = data.kotatujuan;
								provinsi_tujuan = data.provinsitujuan;
							},
							error: function (jqXHR, exception) {
								$('#loading-ongkir').hide();
							}
					  });       
				  }
			});


            $('#label').autocomplete({
					source: "Order/search",
		 
					select: function (event, ui) {
						$('[name="label"]').val(ui.item.label);
					}
				});
				
			$('#modal-add-order').on('show.bs.modal', function(e){
                $(this).find('form')[0].reset();
                $(e.currentTarget).find('#content-form').show();
                $(e.currentTarget).find('#loading_add_order').hide();
                $(e.currentTarget).find('#simpan-order').hide();
				$(e.currentTarget).find('span.error').text("");
				$(e.currentTarget).find('.is-invalid').removeClass("is-invalid");
				$(e.currentTarget).find('#pilih_kecamatan').hide();
				$(e.currentTarget).find('#select-subdistrict').find('option').remove().end();
				$(e.currentTarget).find('#loading-ongkir').hide();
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
		
		$('#download-data-by-date').on('click', function(e){
            if($('#dates_status').val() != '' &&  $('#status_transactions').val() != ''){
				
                $('#overlay').fadeIn();
                $.ajax({
                        type: "GET",
                        url: "Order/download_data_by_date",
                        cache: "false",
                        dataType: "json",
                        data: { date: $('#dates_status').val(), status : $('#status_transactions').val() },
                        success: function(data) {
                                $('#overlay').fadeOut().delay(400);
								var all_values = [];
								var kolom = [];
								var record = [];
								for (var i = 0; i < data.column.length; i++) {
									var clonedobj = new Object(); 
									clonedobj.text = data.column[i];
									kolom.push(clonedobj);
								}
								all_values.push(kolom);
								for (var i = 0; i < data.record.length; i++) {
									var status = "";
									if(data.record[i].status == 0){
	                                    status = "pending";
	                                }else if(data.record[i].status == 1){
	                                    status = "processing";
	                                }else if(data.record[i].status == 5){
	                                    status = "cancelled";
	                                }else{
	                                    status = "selesai";
	                                }
									
									var payment_status = "";
									if(data.record[i].payment_status == 1){
	                                    payment_status = "paid";
	                                }else if(data.record[i].payment_status == 2){
	                                    payment_status = "unpaid";
	                                }
									
									var temp_data_record = [
														{"text": data.record[i].no}, 
														{"text": data.record[i].code_order}, 
														{"text": data.record[i].name_order}, 
														{"text": data.record[i].created_date}, 
														{"text": data.record[i].name_product},
														{"text": data.record[i].email},
														{"text": data.record[i].phone},
														{"text": data.record[i].bump_price},
														{"text": data.record[i].city},
														{"text": data.record[i].state},
														{"text": status},
														{"text": payment_status},
														{"text": data.record[i].handle_name},
														{"text": data.record[i].coupon},
														{"text": data.record[i].receipt_number}
														];
									all_values.push(temp_data_record);
								}
								var tableData = [
									{
										"sheetName": "Sheet1",
										"data": all_values
									}
								];
								var options = {
									fileName: $('#dates_status').val() + "_" + $('#status_transactions').val()
								};
								Jhxlsx.export(tableData, options);
                        }
                }); 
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
		
		$('#download-area').on('click', function(e){
            if($('#state').val() != '' && $('#city').val() != '' && $('#district').val() != ''){
                $('#overlay').fadeIn();
                $.ajax({
                        type: "GET",
                        url: "Order/download_area",
                        cache: "false",
                        dataType: "json",
                        data: { 
								province : $('#state').val().split("+")[1],
								city : $('#city').val().split("+")[1],
								district : $('#district').val().split("+")[1]
							},
                        success: function(data) {
                                $('#overlay').fadeOut().delay(400);
								var all_values = [];
								var kolom = [];
								var record = [];
								for (var i = 0; i < data.column.length; i++) {
									var clonedobj = new Object(); 
									clonedobj.text = data.column[i];
									kolom.push(clonedobj);
								}
								all_values.push(kolom);
								for (var i = 0; i < data.record.length; i++) {
									var status = "";
									if(data.record[i].status == 0){
	                                    status = "pending";
	                                }else if(data.record[i].status == 1){
	                                    status = "processing";
	                                }else if(data.record[i].status == 5){
	                                    status = "cancelled";
	                                }else{
	                                    status = "selesai";
	                                }
									
									var payment_status = "";
									if(data.record[i].payment_status == 1){
	                                    payment_status = "paid";
	                                }else if(data.record[i].payment_status == 2){
	                                    payment_status = "unpaid";
	                                }
									
									var temp_data_record = [
														{"text": data.record[i].no}, 
														{"text": data.record[i].code_order}, 
														{"text": data.record[i].name_order}, 
														{"text": data.record[i].created_date}, 
														{"text": data.record[i].name_product},
														{"text": data.record[i].email},
														{"text": data.record[i].phone},
														{"text": data.record[i].bump_price},
														{"text": data.record[i].city},
														{"text": data.record[i].state},
														{"text": status},
														{"text": payment_status},
														{"text": data.record[i].handle_name},
														{"text": data.record[i].coupon},
														{"text": data.record[i].receipt_number}
														];
									all_values.push(temp_data_record);
								}
								var tableData = [
									{
										"sheetName": "Sheet1",
										"data": all_values
									}
								];
								var options = {
									fileName: $('#state').val().split("+")[1] + "_" + $('#city').val().split("+")[1] + "_" + $('#district').val().split("+")[1]
								};
								Jhxlsx.export(tableData, options);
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
		
		$('#download-payment').on('click', function(e){
            if($('#payment_status').val() != '' && $('#payment_method').val() != ''){
                $('#overlay').fadeIn();
                $.ajax({
                        type: "GET",
                        url: "Order/download_payment",
                        cache: "false",
                        dataType: "json",
                        data: { payment_status : $('#payment_status').val(), payment_method : $('#payment_method').val() },
                        success: function(data) {
                                $('#overlay').fadeOut().delay(400);
								var all_values = [];
								var kolom = [];
								var record = [];
								for (var i = 0; i < data.column.length; i++) {
									var clonedobj = new Object(); 
									clonedobj.text = data.column[i];
									kolom.push(clonedobj);
								}
								all_values.push(kolom);
								for (var i = 0; i < data.record.length; i++) {
									var status = "";
									if(data.record[i].status == 0){
	                                    status = "pending";
	                                }else if(data.record[i].status == 1){
	                                    status = "processing";
	                                }else if(data.record[i].status == 5){
	                                    status = "cancelled";
	                                }else{
	                                    status = "selesai";
	                                }
									
									var payment_status = "";
									if(data.record[i].payment_status == 1){
	                                    payment_status = "paid";
	                                }else if(data.record[i].payment_status == 2){
	                                    payment_status = "unpaid";
	                                }
									
									var temp_data_record = [
														{"text": data.record[i].no}, 
														{"text": data.record[i].code_order}, 
														{"text": data.record[i].name_order}, 
														{"text": data.record[i].created_date}, 
														{"text": data.record[i].name_product},
														{"text": data.record[i].email},
														{"text": data.record[i].phone},
														{"text": data.record[i].bump_price},
														{"text": data.record[i].city},
														{"text": data.record[i].state},
														{"text": status},
														{"text": payment_status},
														{"text": data.record[i].handle_name},
														{"text": data.record[i].coupon},
														{"text": data.record[i].receipt_number}
														];
									all_values.push(temp_data_record);
								}
								var tableData = [
									{
										"sheetName": "Sheet1", 
										"data": all_values
									}
								];
								var options = {
									fileName: $('#payment_status').val() + "_" + $('#payment_method').val()
								};
								Jhxlsx.export(tableData, options); 
                        }
                }); 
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
                        
                        var button_edit = '<a class="dropdown-item" href="Order/edit/?id='+ id + '">'+
                                                'Edit'+
                                             '</a>';
                         
                         
                        var button_followup = '';
                        if(status == 0 || status == 1){
                                button_followup = '<a class="dropdown-item" href="https://api.whatsapp.com/send?phone='+result[index].phone+'&text=Hi%20'+result[index].name_order+'%20Kami%20Dari%20ZERONEJAPAN.%0APesanan%20Anda%20sedang%20diproses" target="_blank">'+
                                                    'Follow Up'+
                                                '</a>';
                        }else if(status == 2){
                                var url = encodeURI('https://zeroneindonesia.com/cekResi/'+ result[index].receipt_number);
                                button_followup = '<a class="dropdown-item" href="https://api.whatsapp.com/send?phone='+result[index].phone+'&text=Hi%20'+result[index].name_order+'%20Pesanan%20Anda%20sudah%20dikirim.%0ACek%20Resi%20%3A%20'+url+'" target="_blank">'+
                                                    'Follow Up'+
                                                '</a>';
                        }
                        
                        var button_view = '';
                        if(status >= 0 && status <= 2){
                                button_view = '<a class="dropdown-item" href="Order/view/?id='+ id + '">'+
                                                'View'+
                                             '</a>';
                        }
                        
                        var button_cancel = '';
                        if(status < 4){
                                button_cancel = '<a class="dropdown-item" href="#" data-toggle="modal" data-target="#konfirmasi_cancel" data-href="Order/cancelTransaction/?id='+ id + '" data-message="Apakah anda yakin ingin" data-name="'+ code_order +'" data-action="Membatalkan" >'+
                                                    'Cancelled'+
                                                '</a>';
                        }
                        
                        var button_success = '';
                        if(status > 0 && status < 4){
                                button_success = '<a class="dropdown-item" href="#" data-toggle="modal" data-target="#konfirmasi_success" data-href="Order/successTransaction/?id='+ id + '" data-message="Apakah anda yakin no order" data-name="Telah Selesai" data-action="'+ code_order +'" >'+
                                                    'Success'+
                                                '</a>';
                            }

                        sno+=1;
						
						var button_group = '<div class="btn-group" role="group">' +
											'<button id="btnGroupDrop1" type="button" class="btn btn-default dropdown-toggle btn-sm" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">' +
											  '<i class="fas fa-ellipsis-h" style="margin-right : 5px;"></i>' +
											'</button>' +
											'<div class="dropdown-menu" aria-labelledby="btnGroupDrop1">' +
											  button_edit + button_followup + button_view + button_cancel + button_success +
											'</div>' +
										  '</div>';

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
                        tr += "<td>"+ button_group +"</td>";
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
                $('#message-upload').text("Mempersiapkan data . . .");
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
                const jsonSheet = XLSX.utils.sheet_to_json(workbook.Sheets[firstSheet], { defval: "" });
                console.log(jsonSheet);


                if ("function" !== typeof window.Worker) {
                  throw "Your browser doesn't support Web Workers";
                }
                var parse_data = new Worker("./assets/js-data/order/cs/parse-json.js");
                parse_data.onmessage = function(e) {
                    var result_parse = JSON.parse(JSON.stringify(e.data));
                    console.log(result_parse);
                    if ("function" !== typeof window.Worker) {
                              throw "Your browser doesn't support Web Workers";
                            }
                            var thread = new Worker("./assets/js-data/order/cs/background-thread.js");
                            thread.onmessage = function(e) {
                              console.log("[A] : I received a " + e.data + " :-P");
                              if (e.data == "selesai") {
                                $('#success-upload').show();
                                $('#failed-upload').hide();
                                $("#fileUpload").val(null);
                                $('#message-upload').text("Berhasil upload data");
                                $('#loading-upload').hide();
                                $('#modal-footer-upload').show();   
                              // }
                              // else if(e.data == "failed"){
                              //   $('#success-upload').hide();
                              //   $('#failed-upload').show();
                              //   $('#message-upload').text("Gagal upload data");
                              //   $('#loading-upload').hide();
                              //   $('#modal-footer-upload').show();
                              }else {
                                $('#message-upload').text(e.data);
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
                            thread.postMessage(result_parse);
                        
                };
                parse_data.postMessage(jsonSheet);

            }

            $('#quickForm').validate({
                rules: {
                  orderid_order: {
                    required: true
                  },
                  nama_order: {
                    required: true
                  },
                  telepon_order: {
                    required: true
                  },
                  alamat_order: {
                    required: true
                  },
                  kecamatandankabupaten_order: {
                    required: true
                  },
                  produk_order: {
                    required: true  
                  },
                  harga_order: {
                    required: true
                  },
                  payment_order: {
                    required: true  
                  },
                  kurir_order: {
                    required: true  
                  },
                  ongkir_order: {
                    required: true  
                  }
                },
                messages: {
                  orderid_order: {
                    required: "OrderId harus diisi"
                  },
                  nama_order: {
                    required: "Nama Customer harus diisi"
                  },
                  telepon_order: {
                    required: "Telepon Customer harus diisi"
                  },
                  alamat_order: {
                    required: "Alamat Customer harus diisi"
                  },
                  kecamatandankabupaten_order: {
                    required: "Kecamatan dan Kabupaten harus diisi"
                  },
                  produk_order: {
                    required: "Produk harus diisi"  
                  },
                  harga_order: {
                    required: "Harga produk harus diisi" 
                  },
                  payment_order: {
                    required: "Payment harus diisi"  
                  },
                  kurir_order: {
                    required: "Kurir harus diisi"  
                  },
                  ongkir_order: {
                    required: "Ongkir harus diisi"  
                  }
                },
                submitHandler: function(form) {
                    $('#content-form').hide();
                    $('#loading_add_order').show();
                    $('#loading-spinner-order').show();
                    $('#text-message-add-order').html('Mohon Tunggu');
                    $('#simpan-order').hide();
                    setTimeout(function(e) {
                        send_transaction(); 
                    }, 2000);
                               
                },
                errorElement: 'span',
                errorPlacement: function (error, element) {
                  error.addClass('invalid-feedback');
                  element.closest('.form-group').append(error);
                },
                highlight: function (element, errorClass, validClass) {
                  $(element).addClass('is-invalid');
                },
                unhighlight: function (element, errorClass, validClass) {
                  $(element).removeClass('is-invalid');
                }
              });

            function send_transaction(){
									
                $.ajax({
                        type: "GET",
                        url: "Order/insertOrderParse",
                        cache: "false",
                        dataType: "json",
                        data: { 
                            nama : $('#nama_order').val().trim(),
                            alamat : $('#alamat_order').val().trim(),
                            kecamatan : $('#kecamatan_order').val().trim(),
                            code_product : $('#code_product').val().trim(),
                            harga : $('#price_product').val().trim(),
                            payment : $('#payment_order').val().trim(),
                            kurir : $('#kurir_order').val().trim(),
							diskon : $('#diskon_order').val().trim(),
                            ongkir : $('#ongkir_data_order').val().trim(),
							kota : kota_tujuan,
							provinsi : provinsi_tujuan
                        },
                        success: function(data) {
                            if (data.status == 200) {
                                $('#loading-spinner-order').hide();
                                $('#text-message-add-order').html(data.message);
                            }else{
                                $('#loading-spinner-order').hide();
                                $('#text-message-add-order').html(data.message);
                            }
                        },
                        error: function (jqXHR, exception) {
                            $('#loading-spinner-order').hide();
                            $('#text-message-add-order').html("Kirim data error");
                        }
                  }); 
            }

            $('#export-data-by-date').on('click', function(e){
                var tableData = [
                    {
                        "sheetName": "Sheet1",
                        "data": [[{"text":"Name"},{"text":"Position"},{"text":"Office"},{"text":"Age"},{"text":"Start date"},{"text":"Salary"}],[{"text":"Tiger Nixon"},{"text":"System Architect"},{"text":"Edinburgh"},{"text":61},{"text":"2011/04/25"},{"text":"$320,800"}],[{"text":"Garrett Winters"},{"text":"Accountant"},{"text":"Tokyo"},{"text":63},{"text":"2011/07/25"},{"text":"$170,750"}],[{"text":"Ashton Cox"},{"text":"Junior Technical Author"},{"text":"San Francisco"},{"text":66},{"text":"2009/01/12"},{"text":"$86,000"}],[{"text":"Cedric Kelly"},{"text":"Senior Javascript Developer"},{"text":"Edinburgh"},{"text":22},{"text":"2012/03/29"},{"text":"$433,060"}],[{"text":"Airi Satou"},{"text":"Accountant"},{"text":"Tokyo"},{"text":33},{"text":"2008/11/28"},{"text":"$162,700"}],[{"text":"Brielle Williamson"},{"text":"Integration Specialist"},{"text":"New York"},{"text":61},{"text":"2012/12/02"},{"text":"$372,000"}],[{"text":"Herrod Chandler"},{"text":"Sales Assistant"},{"text":"San Francisco"},{"text":59},{"text":"2012/08/06"},{"text":"$137,500"}],[{"text":"Rhona Davidson"},{"text":"Integration Specialist"},{"text":"Tokyo"},{"text":55},{"text":"2010/10/14"},{"text":"$327,900"}]]
                    }
                ];
                var options = {
                    fileName: "Export xlsx Sipmle Sheet"
                };
                Jhxlsx.export(tableData, options);
            });
        
    });    
