var base_url = $('#base').val();
(function ($) {
    "use strict";
    setTimeout(function() {
        $("div.alert").remove();
    }, 5000);
    var linkUrl = base_url + "Qcpdf/getIndex/";
    var param;
    var save_method;

    callIndex();
    function callIndex() {
        $("#overlay").fadeIn();
        loadPagination(0);
    }

    $("#filter-button").on("click", function(e) {
        if ($("#parameter").val() != "" && $("#id_filter").val() != "") {
            $("#overlay").fadeIn();

            linkUrl = base_url + "Qcpdf/getIndex/";
            param = "param=" + $("#id_filter").val() + "&values=" + $("#parameter").val();
            loadPagination(0);
        }
    });
    
    $(document).on('click', 'button.btn_view_pdf',function(event) {
        var id = $(this).data('id');
        $('#modal_form').modal('show');
        $('.modal-title').text('view pdf');
        $('#print_content').html('<iframe width="100%" onload="ifrhgh()" src="'+id+'" frameborder="0" height="640" width="850" scrolling="yes" id="print_frame"></iframe>');
        
        // console.log(id);
    });

    $("#check-all").click(function(){
        if($(this).is(":checked"))
        $(".check-item").prop("checked", true);
        else
        $(".check-item").prop("checked", false);
    });

    $("#comp-button").click(function(){
        var list_id = [];
        $(".check-item:checked").each(function() {
            list_id.push(this.value);
        });
        if(list_id.length > 0){
            Swal.fire({
                title: 'Konfirmasi',
                text: "Apakah Anda Yakin Akan Mengkonfirmasi "+list_id.length+" Data Ini ?",
                type: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Iya',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                cancelButtonText: 'Tidak',
                reverseButtons: true
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        url: base_url+'Qcpdf/Save/',
                        method: "Post",
                        data : {
                            list_id : list_id,
                            tipe : "update"
                        },
                        success: function(data) {
                            let timerInterval
                            Swal.fire({
                            title: 'Silahkan Tunggu!',
                            html: 'Sedang Memuat Data Baru <b></b> milliseconds.',
                            timer: 2000,
                            timerProgressBar: true,
                            didOpen: () => {
                            Swal.showLoading()
                            timerInterval = setInterval(() => {
                                const content = Swal.getContent()
                                    if (content) {
                                        const b = content.querySelector('b')
                                    if (b) {
                                        b.textContent = Swal.getTimerLeft()
                                    }
                                }
                            }, 100)
                            },
                            willClose: () => {
                            clearInterval(timerInterval)
                            }
                        }).then((result) => {
                            if (result.dismiss === Swal.DismissReason.timer) {
                                callIndex();
                                $("#check-all").prop("checked", false);
                            }
                        })
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            Swal.fire(
                                'Error',
                                'Connection',
                                'error'
                            )
                        }
                    })
                } else if (result.dismiss === swal.DismissReason.cancel) {
                    Swal.fire(
                        'Batal',
                        'Anda membatalkan Proses',
                        'error'
                    )
                }
            })
        }else{
            Swal.fire(
                'Gagal',
                'Silahkan Pilih Bast',
                'error'
            )
        }
    });

    $("#agn-button").click(function(){
        var list_id = [];
        $(".check-item:checked").each(function() {
            list_id.push(this.value);
        });
        if(list_id.length > 0){
            Swal.fire({
                title: 'Konfirmasi',
                text: "Apakah Anda Yakin Akan Membatalkan "+list_id.length+" Data Ini ?",
                type: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Iya',
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                cancelButtonText: 'Tidak',
                reverseButtons: true
            }).then((result) => {
                if (result.value) {
                    $.ajax({
                        url: base_url+'Qcpdf/Save/',
                        method: "Post",
                        data : {
                            list_id : list_id,
                            tipe : "reject"
                        },
                        success: function(data) {
                            let timerInterval
                            Swal.fire({
                            title: 'Silahkan Tunggu!',
                            html: 'Sedang Memuat Data Baru <b></b> milliseconds.',
                            timer: 2000,
                            timerProgressBar: true,
                            didOpen: () => {
                            Swal.showLoading()
                            timerInterval = setInterval(() => {
                                const content = Swal.getContent()
                                    if (content) {
                                        const b = content.querySelector('b')
                                    if (b) {
                                        b.textContent = Swal.getTimerLeft()
                                    }
                                }
                            }, 100)
                            },
                            willClose: () => {
                            clearInterval(timerInterval)
                            }
                        }).then((result) => {
                            if (result.dismiss === Swal.DismissReason.timer) {
                                callIndex();
                                $("#check-all").prop("checked", false);
                            }
                        })
                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            Swal.fire(
                                'Error',
                                'Connection',
                                'error'
                            )
                        }
                    })
                } else if (result.dismiss === swal.DismissReason.cancel) {
                    Swal.fire(
                        'Batal',
                        'Anda membatalkan Proses',
                        'error'
                    )
                }
            })
        }else{
            Swal.fire(
                'Gagal',
                'Silahkan Pilih Bast',
                'error'
            )
        }
    });

    function loadPagination(pagno) {
        $.ajax({
            url: linkUrl + pagno,

            type: "get",

            dataType: "json",

            data: param,

            success: function(response) {
                linkUrl = response.url;

                param = response.params;

                $("#overlay").fadeOut().delay(400);

                setTimeout(function() {
                    $("#pagination").html(response.pagination);

                    createTable(response.result, response.row);
                }, 500);
            },

            error: function(jqXHR, exception) {
                $("#overlay").fadeOut().delay(400);

                setTimeout(function() {
                    $("#data tbody").empty();

                    var tr = "";

                    if (jqXHR.status === 0) {
                        tr = "<tr>";

                        tr +=
                            "<td colspan='12' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Not connect, Verify Network.</span></i></td>";

                        tr += "</tr>";
                    } else if (jqXHR.status == 404) {
                        tr = "<tr>";

                        tr +=
                            "<td colspan='12' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Requested page not found. [404]</span></i></td>";

                        tr += "</tr>";
                    } else if (jqXHR.status == 500) {
                        tr = "<tr>";

                        tr +=
                            "<td colspan='12' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Internal Server Error [500].</span></i></td>";

                        tr += "</tr>";
                    } else if (exception === "parsererror") {
                        tr = "<tr>";

                        tr +=
                            "<td colspan='12' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Requested JSON parse failed.</span></i></td>";

                        tr += "</tr>";
                    } else if (exception === "timeout") {
                        tr = "<tr>";

                        tr +=
                            "<td colspan='12' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Time out error.</span></i></td>";

                        tr += "</tr>";
                    } else if (exception === "abort") {
                        tr = "<tr>";

                        tr +=
                            "<td colspan='12' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Ajax request aborted.</span></i></td>";

                        tr += "</tr>";
                    } else {
                        tr = "<tr>";

                        tr +=
                            "<td colspan='12' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Uncaught Error. " +
                            jqXHR.responseText +
                            "</span></i></td>";

                        tr += "</tr>";
                    }

                    $("#data tbody").append(tr);
                }, 500);
            },
        });
    }

    function createTable(result, sno) {
        if (result.length > 0) {
            sno = Number(sno);

            $("#data tbody").empty();

            var index;
            for (index in result) {
                var provinsi  = result[index].provinsi;
                var kabupaten = result[index].kabupaten;
                var kecamatan = result[index].kecamatan;
                var kelurahan = result[index].kelurahan;
                var code_bast = result[index].code_bast;
                var url_pdf   = result[index].url_pdf;
                var tipe_bast = result[index].tipe_bast;
                sno += 1;
                var btn_new_tab =
                '<a href="'+url_pdf+'" type="button" class="btn btn-custon-four btn-default btn-sm" target="_blank"><i class="fas fa-download" aria-hidden="true"></i></a>';
                var btn_pop_up =
                '<button type="button" data-id='+url_pdf+' class="btn btn-custon-four btn-default btn-sm btn_view_pdf"><i class="fas fa-eye" aria-hidden="true"></i></button>';
                var tr = "<tr>";
                tr += "<td><input type='checkbox' class='check-item' value='"+code_bast+"'>" + sno + "</td>";
                tr += "<td>" + code_bast + "</td>";
                tr += "<td>" + provinsi + "</td>";
                tr += "<td>" + kabupaten + "</td>";
                tr += "<td>" + kecamatan + "</td>";
                tr += "<td>" + kelurahan + "</td>";
                tr += "<td>" + tipe_bast + "</td>";
                tr += "<td>" + btn_pop_up + btn_new_tab+ "</td>";
                tr += "</tr>";

                $("#data tbody").append(tr);
            }
        } else {
            $("#data tbody").empty();

            var tr = "<tr>";

            tr +=
                "<td colspan='12' class='text-center'><i class='fa fa-search-minus fa-lg text-secondary' style='margin-top: 15px;'><span class='errorFound'>Data kosong</span></i></td>";

            tr += "</tr>";

            $("#data tbody").append(tr);
        }
    }

    $("#pagination").on("click", "a", function(e) {
        $("#overlay").fadeIn();

        e.preventDefault();

        var pageno = $(this).attr("data-ci-pagination-page");

        loadPagination(pageno);
    });

})(jQuery);
function ifrhgh(){
    var iframehght =  $("#print_frame").contents().height();
    $("#print_frame").height(iframehght);
}







