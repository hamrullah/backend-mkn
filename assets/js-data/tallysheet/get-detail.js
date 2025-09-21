(function ($) {
    "use strict";
    let url = window.location.href;
    let str = url.substring(url.lastIndexOf('/getDetail?id=') + 1);
    const id = str.replace(`getDetail?id=`, "");




    function removeByValue(arr) {
        var what, a = arguments,
            L = a.length,
            ax;
        while (L > 1 && arr.length) {
            what = a[--L];
            while ((ax = arr.indexOf(what)) !== -1) {
                arr.splice(ax, 1);
            }
        }
        return arr;
    }

    if (id != "") {
        $.ajax({
            url: `${base_url}Tallysheet/getDetailBast`,
            type: "post",
            dataType: "json",
            data: {
                id : id
            },
            success: function (response) {
                let totalBast = 0;
                const dataAppand = [];
                let dataUcheck;

                const qtyBast = response.qty;
                const SisaPaket = response.sisa_paket;
                const noTruck = response.no_truck;
                const nmDriver = response.driver_name;
                const hpDriver = response.driver_phone;
                const type_send = response.type_send;
                const code_warehouse = response.code_warehouse;
                const name_warehouse = response.name_warehouse;
                const tallysheet_id = response.tallysheet_id;
                const gd1k = response.gd1k;
                const image = response.image;

                $('#qtytext').val(`${qtyBast}`);
                $('#qtysisa').val(`${SisaPaket}`);
                $('#notruck').val(`${noTruck}`);
                $('#nmdriver').val(nmDriver);
                $('#nohp').val(hpDriver);
                $(`#typesend option[value='${type_send}']`).prop('selected', true);
                $("#warehouse").val(code_warehouse+"-"+name_warehouse);

                $.ajax({
                    type: "POST",
                    url: `${base_url}BastPengiriman/getKabupatenBast`,
                    async: true,
                    dataType: "json",
                    data: {
                        whid: code_warehouse,
                        typesend: type_send
                    },
                    success: function(response) {
                        let data = response.list;
                        var html = "";
                        var i;
                        html += '<option value="">Pilih Kabupetan</option>';
                        for (i = 0; i < data.length; i++) {
                            html += `<option  value='${data[i].kabupaten}'>${data[i].kabupaten}</option>`;
                        }
                        $('#kabupaten').html(html);
                    },
                });

                $("#cek-zonasi").on("click", function(e) {
                    e.preventDefault();
                    $("#cek-zonasi").text("Cek Zonasi...");
                    $("#cek-zonasi").attr("disabled", true);

                    const kabupaten = $('#kabupaten').val();
                    const kecamatan = $('#kecamatan').val();
                    $.ajax({
                        url: `${base_url}BastPengiriman/GetKelurahanBast`,
                        type: "POST",
                        data: {
                            whid: code_warehouse,
                            typesend: type_send,
                            kabupaten: kabupaten,
                            kecamatan: kecamatan
                        },
                        dataType: "JSON",
                        success: function(response) {
                            if (response.status == 400) {
                                Swal.fire(
                                    'Gagal',
                                    'Cek Kembali Inputan',
                                    'error'
                                )
                                $("#cek-zonasi").text("Cek Zonasi");
                                $("#cek-zonasi").attr("disabled", false);
                                return false;
                            }

                            let data = response.list;
                            if (data != "") {
                                let html = "";
                                let str;
                                const cekDataBast = $(".datarow-bast");
                                $(cekDataBast).each(function() {
                                    if (!$(this).is(':checked')) {
                                        $('.inputFormRow[data-id=' + $(this).attr("data-id") + ']').remove();
                                        removeByValue(dataAppand, $(this).attr("data-id"));
                                    }
                                });

                                let data = response.list;

                                for (let index = 0; index < data.length; index++) {
                                    str = `${code_warehouse}${type_send}${data[index].kabupaten}${data[index].kecamatan}${index}${data[index].kelurahan}`.replace(/ /g, '');
                                    dataUcheck = str.replace(/\./g, '').replace(/[^a-z0-9\s]/gi, '').replace(/[_\s]/g, '-')                                    ;
                                    if (!dataAppand.includes(`${dataUcheck}`)) {
                                        dataAppand.push(dataUcheck);
                                        html += `<div class="inputFormRow" data-id='${dataUcheck}'>
                                                    <div class="row">
                                                        <div class="col-md-1">
                                                            <input class='datarow-bast form-control form-control-sm' data-type='2' data-id="${dataUcheck}" data-value='${data[index].sisa_kpm}'  data-warehouse='${warehouse}'  data-kabupaten='${data[index].kabupaten}' data-kecamatan='${data[index].kecamatan}' data-kelurahan='${data[index].kelurahan}' id='check${dataUcheck}' type="checkbox" name="checkbast[]">
                                                        </div>
                                                        <div class="col-md-3">
                                                            <input type="text" class="form-control form-control-sm" value='${data[index].kabupaten}' readonly>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <input type="text" class="form-control form-control-sm" value='${data[index].kecamatan}' readonly>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <input type="text" class="form-control form-control-sm" value='${data[index].kelurahan}' readonly>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <input type="text" name="sisakpm[]"  value='${data[index].sisa_kpm}' class="form-control form-control-sm" readonly>
                                                        </div>
                                                        <div class="col-md-2">
                                                            <input data-check="${dataUcheck}" type="text"  data-id="${data[index].sisa_kpm}" name="qty[]"  class="form-control-sm qtyRowBast form-control qtyRow qtyCheck${dataUcheck}">
                                                        </div>
                                                    </div>
                                                    <br>
                                                </div>
                                                `;
                                    }

                                }
                                $('#newrowUpdate').append(html);
                            } else {
                                Swal.fire(
                                    'Gagal',
                                    'Silahkan Update Zonasi',
                                    'warning'
                                )
                            }

                            $("#cek-zonasi").text("Cek Zonasi");
                            $("#cek-zonasi").attr("disabled", false);

                        },
                        error: function(jqXHR, textStatus, errorThrown) {
                            $("#cek-zonasi").text("Cek Zonasi");
                            $("#cek-zonasi").attr("disabled", false);
                        },
                    });
                });

                $(document).on('click', '.datarow-bast', function () {
                    let value_sisa = $(this).attr("data-value");
                    const idbast = $(this).attr("data-id");
                    const qtytruck = parseInt(SisaPaket);

                    let dataValueBast = $(this).attr("data-value") << 0;

                    if ($(this).is(':checked')) {
                        totalBast += dataValueBast;
                        if (totalBast > qtytruck) {
                            value_sisa = qtytruck - (totalBast - dataValueBast);
                            totalBast -= dataValueBast;
                            totalBast += value_sisa;
                            if (value_sisa <= 0) {
                                totalBast -= value_sisa;
                                Swal.fire(
                                    'Gagal',
                                    'Total Qty Bast Dan Total Qty Truck Sudah Sama',
                                    'warning'
                                )
                                return false;
                            }
                        }

                        $(`.qtyCheck${idbast}`).val(value_sisa);
                    } else {
                        if (totalBast >= qtytruck) {
                            totalBast -= $(`.qtyCheck${idbast}`).val();
                        } else {
                            totalBast -= $(this).attr("data-value") << 0;
                        }
                        $(`.qtyCheck${idbast}`).val("");
                    }
                });

                $(document).on('focus', '.qtyRow', function (e) {
                    e.preventDefault();
                    const idBast = $(this).attr("data-check");
                    const valueData = parseInt($(this).val());
                    if ($(`#check${idBast}`).is(':checked')) {
                        totalBast -= valueData;
                    }
                });

                $(document).on('focusout', '.qtyRow', function (e) {
                    e.preventDefault();
                    const idBast = $(this).attr("data-check");

                    if ($(`#check${idBast}`).is(':checked')) {
                        const valueData = parseInt($(this).val());
                        console.log(`value data = ${valueData}`);
                        if (valueData == 0 || isNaN(parseInt(valueData)) || valueData == "") {
                            Swal.fire({
                                title: '<strong>Warning</strong>',
                                icon: 'warning',
                                html:'Qty Kirim Tidak Boleh Kosong' ,
                                showDenyButton: false,
                                showCancelButton: false,
                                confirmButtonText: `ok`,
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    $(this).focus();
                                } else if (result.isDenied) {
                                    $(this).focus();
                                }
                            })
                            return false;
                        }

                        totalBast += valueData;
                        console.log(`total bast data = ${totalBast}`);
                    }
                });

                $("#save-bast").on("click", function(e) {
                    e.preventDefault();
                    $("#save-bast").text("Buat Bast...");
                    $("#save-bast").attr("disabled", true);

                    // CEK ARRAY DATA BAST YANG DI CEKLIST
                    if (dataAppand != "") {

                        let cekTotalChecked = $(".datarow-bast:checked");
                        let cekDataBast = $(".datarow-bast");
                        let arrQtyBastAll = $(".qtyRowBast");
                        let total = 0;
                        let sno = 0;
                        let AllDatQtyBast = [];
                        let dtkabupaten = [];
                        let dtkecamatan = [];
                        let dtkelurahan = [];
                        let dtqty = [];

                        //  PUSH ALL DATA QTY BAST TO ARRAY
                        arrQtyBastAll.each(function() {
                            AllDatQtyBast.push($(this).val());
                        });

                        // CEK DATA YANG AKAN DIKIRIM MELALUI CHECKBOX YANG DI CEK
                        if (cekTotalChecked.length > 0) {
                            let QtyBast;

                            // PUSH ALL DATA KE ARRAY YANG TELAH DI SIAPKAN
                            $(cekDataBast).each(function () {
                                QtyBast = AllDatQtyBast[sno++];
                                if ($(this).is(':checked')) {
                                    // console.log(QtyBast);
                                    if (QtyBast != "" || QtyBast > 0) {
                                        dtkabupaten.push($(this).attr("data-kabupaten"));
                                        dtkecamatan.push($(this).attr("data-kecamatan"));
                                        dtkelurahan.push($(this).attr("data-kelurahan"));
                                        dtqty.push(QtyBast);
                                    } else {
                                        Swal.fire(
                                            'Gagal',
                                            'Data Qty Tidak boleh Kosong',
                                            'warning'
                                        )
                                        $("#save-bast").text("Buat Bast");
                                        $("#save-bast").attr("disabled", false);
                                        return false;
                                    }
                                }
                            });

                            // CEK TOTAL QTY TRUCK DAN QTY CHECKBOX YANG AKAN DIKIRIM

                            for (var i = 0; i < dtqty.length; i++) {
                                total += parseInt(dtqty[i]);
                            }
                            const QtyTotalBast = parseInt(total);
                            const QtyTotalTruck = parseInt(SisaPaket);
                            let totalSelisih = QtyTotalBast - QtyTotalTruck;
                            const Selisihtotal = Math.abs(totalSelisih)
                            let ket = "";
                            if (parseInt(totalSelisih) > 0) {
                                ket = "berlebih";
                            } else if (parseInt(totalSelisih) < 0) {
                                ket = "kurang";
                            }

                            if (QtyTotalBast != QtyTotalTruck) {
                                Swal.fire(
                                    'Gagal',
                                    `Qty Total Harus Sama Dengan Qty Truck,<br> Selisih KPM Dari Total Qty Truck ${ket} <b>${Selisihtotal}</b>`,
                                    'warning'
                                )
                                $("#save-bast").text("Buat Bast");
                                $("#save-bast").attr("disabled", false);
                                return false;
                            }

                            // KIRIM DATA MELALUI FORMDATA KARENA MULTIPART
                            var fd = new FormData();

                            fd.append("kabupaten", dtkabupaten);
                            fd.append("kecamatan", dtkecamatan);
                            fd.append("kelurahan",dtkelurahan );
                            fd.append("qtyBast", dtqty);
                            fd.append("tallysheet_id", tallysheet_id);
                            fd.append("type_send", type_send);
                            fd.append("gd1k", gd1k);

                            $.ajax({
                                url: `${base_url}Tallysheet/UpdateBastTally`,
                                type: "POST",
                                data: fd,
                                cache: false,
                                contentType: false,
                                processData: false,
                                success: function(response) {
                                    if (response.status == 200) {
                                        Swal.fire(
                                            'Generate Bast Sukses',
                                            'Mohon Ditunggu, Halaman Akan Diarahkan',
                                            'success'
                                        )
                                        window.setTimeout(function() {
                                            const url_ridirect = `${base_url}Tallysheet`;
                                            window.location.href = url_ridirect;
                                        }, 2000);
                                    } else if (response.status == 400) {
                                        Swal.fire(
                                            'Gagal',
                                            `Bad Request, Cek Kembali Inputan`,
                                            'error'
                                        );
                                        $("#save-bast").text("Buat Bast");
                                        $("#save-bast").attr("disabled", false);
                                        return false;
                                    } else if (response.status == 500) {
                                        Swal.fire(
                                            'Gagal',
                                            `Koneksi Database Gagal`,
                                            'error'
                                        );
                                        $("#save-bast").text("Buat Bast");
                                        $("#save-bast").attr("disabled", false);
                                        return false;
                                    }
                                },
                                error: function(jqXHR, textStatus, errorThrown) {
                                    $("#save-bast").text("Buat Bast");
                                    $("#save-bast").attr("disabled", false);
                                    Swal.fire(
                                        'Gagal',
                                        `Koneksi Database Gagal`,
                                        'error'
                                    )
                                },
                            });
                        } else {
                            Swal.fire(
                                'Gagal',
                                `Silahkan Pilih Data Yang Akan Dikirim`,
                                'warning'
                            )
                            $("#save-bast").text("Buat Bast");
                            $("#save-bast").attr("disabled", false);
                            return false;
                        }
                    } else {
                        Swal.fire(
                            'Gagal',
                            `Data Detail Pengiriman Kosong<br>Silahkan Cek Zonasi`,
                            'warning'
                        )
                        $("#save-bast").text("Buat Bast");
                        $("#save-bast").attr("disabled", false);
                        return false;
                    }
                });

            },
            error: function(jqXHR, exception) {
                Swal.fire(
                    'Gagal',
                    `Koneksi Database Gagal`,
                    'error'
                );
                $("#save-bast").text("Buat Bast");
                $("#save-bast").attr("disabled", false);
            },
        });

        $('#kabupaten').on('change', function(e) {
            e.preventDefault();
            const str =$('#warehouse').val().split("-");
            const warehouse = str[0];
            const typesend = $('#typesend').val();
            const kabupaten = $('#kabupaten').val();
            if (typesend != "" && kabupaten != "" && warehouse != "") {
                $.ajax({
                    type: "POST",
                    url: `${base_url}BastPengiriman/getKecamatanBast`,
                    async: true,
                    dataType: "json",
                    data: {
                        whid: warehouse,
                        typesend: typesend,
                        kabupaten: kabupaten
                    },
                    success: function(response) {
                        let data = response.list;
                        var html = "";
                        var i;
                        html += '<option value="">Pilih Kecamatan</option>';
                        for (i = 0; i < data.length; i++) {
                            html += `<option value='${data[i].kecamatan}'>${data[i].kecamatan}</option>`;
                        }
                        $('#kecamatan').html(html);
                    },
                });
            } else {

                Swal.fire(
                    'Gagal Get Kecamatan',
                    'Silahkan Pilih Type Send, Warehouse & Kabupaten',
                    'error'
                )
            }
        });

        $(document).on('keyup', '.qtyRow', function (e) {
            e.preventDefault();
            const sisaKPM = $(this).attr("data-id");
            const valueData = $(this).val();
            if (parseInt(valueData) > parseInt(sisaKPM)) {
                Swal.fire(
                    'Gagal',
                    'Qty Kirim Tidak Boleh Dari Sisa KPM',
                    'error'
                )
                $(this).val('');
                return false;
            }
        });

    }
})(jQuery);
