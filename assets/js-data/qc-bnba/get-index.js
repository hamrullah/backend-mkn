(function ($) {
    "use strict";
    let linkUrl =  `${base_url}QcBnba/getIndex/`;
    let param = "";
    let role = "";

    callIndex();

    function callIndex() {
        $("#overlay").fadeIn();
        loadPagination(0);
    }

    function loadPagination(pagno) {
    $.ajax({
        url: linkUrl + pagno,
        type: "get",
        dataType: "json",
        data: param,
        success: function (response) {
            linkUrl = response.url;
            param = response.params;
            role = response.role;
            $("#check-all").prop("checked", false);
            $("#overlay").fadeOut().delay(400);
            setTimeout(function () {
                $("#pagination").html(response.pagination);
                createTable(response.result, response.row);
            }, 500);
        },
        error: function (jqXHR, exception) {
            $("#overlay").fadeOut().delay(400);
            setTimeout(function () {
                $("#data").empty();
                let tr = "";
                if (jqXHR.status === 0) {
                    tr = `<tr>
                            <td colspan='12' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Not connect, Verify Network.</span></i></td>
                        </tr>`;
                } else if (jqXHR.status == 404) {
                    tr = `<tr>
                            <td colspan='12' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Requested page not found. [404]</span></i></td>
                        </tr>`;
                } else if (jqXHR.status == 500) {
                    tr = `<tr>
                            <td colspan='12' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Internal Server Error [500].</span></i></td>
                        </tr>`
                } else if (exception === "parsererror") {
                    tr = `<tr>
                            <td colspan='12' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Requested JSON parse failed.</span></i></td>
                        </tr>`;
                } else if (exception === "timeout") {
                    tr = `<tr>
                            <td colspan='12' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Time out error.</span></i></td>
                        </tr>`;
                } else if (exception === "abort") {
                    tr = `<tr>
                            <td colspan='12' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Ajax request aborted.</span></i></td>
                        </tr>`;
                } else {
                    tr = `<tr>
                            <td colspan='12' class='text-center' > <i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Uncaught Error. ${jqXHR.responseText}</span></i></td>
                        </tr>`;
                }
                $("#data").append(tr);
            }, 500);
        },
    });
    }

    function createTable(result, sno) {
        if (result.length > 0) {
            $("#data").empty();
            sno = Number(sno);
            let index;
            let id;
            let nama_kep_kel;
            let nik_ktp;
            let image;
            let tr;
            for (index in result) {
                id            = result[index].id;
                nama_kep_kel  = result[index].nama_kep_kel;
                nik_ktp       = result[index].nik_ktp;
                image         = result[index].image;
                sno+=1;
                tr = `<div class='col-lg-2'>
                        <a class='example-image-link' href="${base_url}assets/upload/image_kpm/${image}" data-lightbox='example-set'>
                            <div class='potrait-image'>
                                <img class='img-responsive fit-image'src="${base_url}assets/upload/image_kpm/${image}">
                            </div>
                        </a>
                        <table>
                            <tr>
                                <th width ='3%'><input type='checkbox' class='check-item' name='id[]' value='${id}'></th>
                                <th width ='97%'><center>${nama_kep_kel}</center></th>
                            </tr>
                            <tr>
                                <th width ='3%'></th>
                                <th width ='97%' align='center' colspan = '3'><center>${nik_ktp}<center></th>
                            </tr>
                        </table>
                    </div><br>`;
                $("#data").append(tr);
            }
        } else {
            $("#data").empty();
            tr = `<div class='table-responsive'>
                    <table class='table table-striped projects'>
                        <thead>
                            <tr>
                                <td></td>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <center><td class='text-center'><i class='fa fa-search-minus fa-lg text-secondary'><span class='errorFound'>Data kosong</span></i></td><center>
                            </tr>
                        </tbody>
                    </table>
                </div>`;
            $("#data").append(tr);
        }
    }

    $("#pagination").on("click", "a", function (e) {
        $("#overlay").fadeIn();

        e.preventDefault();

        var pageno = $(this).attr("data-ci-pagination-page");

        loadPagination(pageno);
    });

    $("#check-all").click(function(){
        if($(this).is(":checked"))
            $(".check-item").prop("checked", true);
        else
            $(".check-item").prop("checked", false);
    });

    let list_id = [];
    // FUNCTION UNCOMPLETE UPDATE BAST
    $("#btn-again").on("click", function (e) {
        $(".check-item:checked").each(function() {
            list_id.push(this.value);
        });

        if (list_id.length > 0) {
            e.preventDefault();
            $("#btn-again").text("Proses ...");
            $("#btn-again").attr("disabled", true);
            $.ajax({
                url: `${base_url}QcBnba/ImageFlagUpdate`,
                type: "POST",
                data: {
                    id: list_id,
                    status: 3
                },
                dataType: "json",
                success: function (response) {
                    if (response.code == 200) {
                        Swal.fire(
                            'Update Berhasil',
                            'Berhasil',
                            'success'
                        )
                        callIndex();
                    } else if (response.code == 401) {
                        Swal.fire(
                            'Gagal',
                            'Update Gagal',
                            'warning'
                        )
                    } else if (response.code == 402) {
                        Swal.fire(
                            'warning',
                            'Semua Data Telah Di Update',
                            'warning'
                        )
                        callIndex();
                    }
                    $("#btn-again").text("Foto Ulang");
                    $("#btn-again").attr("disabled", false);
                    list_id = [];
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    $("#btn-again").text("Foto Ulang");
                    $("#btn-again").attr("disabled", false);
                    Swal.fire(
                        'Gagal',
                        `Koneksi Database Gagal`,
                        'error'
                    )
                    list_id = [];
                },
            });
        } else {
            Swal.fire(
                'Gagal',
                `Silahkan Pilih Photo Yang Akan Di Update`,
                'warning'
            )
            list_id = [];
        }
    });

    // FUNCTION COMPLETE UPDATE BAST
    $("#btn-complete").on("click", function (e) {
        $(".check-item:checked").each(function() {
            list_id.push(this.value);
        });

        if (list_id.length > 0) {
            e.preventDefault();
            $("#btn-complete").text("Proses ...");
            $("#btn-complete").attr("disabled", true);
            $.ajax({
                url: `${base_url}QcBnba/ImageFlagUpdate`,
                type: "POST",
                data: {
                    id: list_id,
                    status: 4
                },
                dataType: "json",
                success: function (response) {
                    if (response.code == 200) {
                        Swal.fire(
                            'Update Berhasil',
                            'Berhasil',
                            'success'
                        )
                        callIndex();
                    } else if (response.code == 401) {
                        Swal.fire(
                            'Gagal',
                            'Update Gagal',
                            'warning'
                        )
                    } else if (response.code == 402) {
                        Swal.fire(
                            'warning',
                            'Semua Data Telah Di Update',
                            'warning'
                        )
                        callIndex();
                    }
                    $("#btn-complete").text("Foto Complete");
                    $("#btn-complete").attr("disabled", false);
                    list_id = [];
                },
                error: function(jqXHR, textStatus, errorThrown) {
                    $("#btn-complete").text("Foto Complete");
                    $("#btn-complete").attr("disabled", false);
                    Swal.fire(
                        'Gagal',
                        `Koneksi Database Gagal`,
                        'error'
                    )
                    list_id = [];
                },
            });
        } else {
            Swal.fire(
                'Gagal',
                `Silahkan Pilih Photo Yang Akan Di Update`,
                'warning'
            )
            list_id = [];
        }
    });



})(jQuery);
