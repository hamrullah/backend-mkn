(function ($) {

 "use strict";

 

        

        



            $('#label').autocomplete({

                source: "Product/search",

     

                select: function (event, ui) {

                    $('[name="label"]').val(ui.item.label);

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

                linkUrl = 'Product/search_data/';

                param = 'label=' + $('#label').val();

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

                            $('#pagination').html(response.pagination);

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

                                tr += "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Not connect, Verify Network.</span></i></td>";

                                tr += "</tr>";

                            } else if (jqXHR.status == 404) {

                                tr = "<tr>";

                                tr += "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Requested page not found. [404]</span></i></td>";

                                tr += "</tr>";

                            } else if (jqXHR.status == 500) {

                                tr = "<tr>";

                                tr += "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Internal Server Error [500].</span></i></td>";

                                tr += "</tr>";

                            } else if (exception === 'parsererror') {

                                tr = "<tr>";

                                tr += "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Requested JSON parse failed.</span></i></td>";

                                tr += "</tr>";

                            } else if (exception === 'timeout') {

                                tr = "<tr>";

                                tr += "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Time out error.</span></i></td>";

                                tr += "</tr>";

                            } else if (exception === 'abort') {

                                tr = "<tr>";

                                tr += "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Ajax request aborted.</span></i></td>";

                                tr += "</tr>";

                            } else {

                                tr = "<tr>";

                                tr += "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Uncaught Error. "+jqXHR.responseText+"</span></i></td>";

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

                    var index;

                    for(index in result){

                       var id = result[index].id;

                        var alamat = result[index].alamat;

                       
                        var no_rt = result[index].no_rt;

                        var no_rw = result[index].no_rw;

                        var kelurahan = result[index].kelurahan;

                        var kecamatan = result[index].kecamatan;
                        var kabupaten = result[index].kabupaten;
                        var provinsi = result[index].provinsi;
                        var nik_ktp = result[index].nik_ktp;
                        var kode_pos = result[index].kode_pos;
                        var nama_kep_kel = result[index].nama_kep_kel;
                        var jml_anggota_aktif = result[index].jml_anggota_aktif;

                      


                        sno+=1;



                        var tr = "<tr>";

                        tr += "<td class='no'>"+ sno +"</td>";

                        tr += "<td class='id_order'>"+ alamat +"</td>";

                        tr += "<td class='name_user'>"+ no_rt +"</td>";

                        tr += "<td class='name_product'>"+ no_rw +"</td>";

                        tr += "<td class='bump'>"+ kelurahan +"</td>";

                        tr += "<td class='status'>"+ kecamatan +"</td>";

                        tr += "<td class='coupon'>"+ kabupaten +"</td>";
                        tr += "<td class='coupon'>"+ provinsi +"</td>";

                        tr += "<td class='payment_status'>"+ nik_ktp +"</td>";

                        tr += "<td class='handle'>"+ kode_pos +"</td>";

                        tr += "<td class='order_date'>"+ nama_kep_kel +"</td>";

                        tr += "<td>"+ jml_anggota_aktif +"</td>";

                        tr += "</tr>";

                        $('#data tbody').append(tr);

                        

                    }

                }else{

                        $('#data tbody').empty();

                        var tr = "<tr>";

                        tr += "<td colspan='10' class='text-center'><i class='fa fa-search-minus fa-lg text-secondary' style='margin-top: 15px;'><span class='errorFound'>Data kosong</span></i></td>";

                        tr += "</tr>";

                        $('#data tbody').append(tr);

                }

            }

            

            $('#pagination').on('click','a',function(e){

                $('#overlay').fadeIn();

                e.preventDefault(); 

                var pageno = $(this).attr('data-ci-pagination-page');

                loadPagination(pageno);

            });

            

            function rupiah(angka){

               var reverse = angka.toString().split('').reverse().join(''),

               ribuan = reverse.match(/\d{1,3}/g);

               ribuan = ribuan.join('.').split('').reverse().join('');

               return ribuan;

             }



	

})(jQuery); 