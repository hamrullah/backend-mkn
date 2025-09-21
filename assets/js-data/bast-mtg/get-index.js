(function ($) {
  "use strict";

  let linkUrl = "BastPengiriman/getIndex/";
  let param = "";
  let role = "";

  callIndex();

  function callIndex() {
    $("#overlay").fadeIn();

    loadPagination(0);
  }

  $("#filter-manifest").on("click", function (e) {
    if ($("#code_manifest").val() != "" && $("#id_filter").val() != "") {
      $("#overlay").fadeIn();

      linkUrl = "BastPengiriman/filterManifest/";
      param =`value=${$("#code_manifest").val()}&param=${$("#id_filter").val()}`;
      loadPagination(0);
    }
  });

  $(document).on('click', 'button.edit_data',function(e) {
      e.preventDefault();
      let id = $(this).data('id');
      $.ajax({
        type  : 'POST',
        url   : base_url + "BastPengiriman/get_edit",
        async: true,
        data: {
          id: id,
          type : "UBAH"
        },
        dataType : 'json',
        success: function (response) {
          // console.log(response.data);
          let res = response.data;
          $('#form')[0].reset(); // reset form on modals
          let date = res.date_shipping;
          $('input[name="date_shipping"]').daterangepicker({
            startDate: `${date}`,
            autoApply: true,
            singleDatePicker: true,
            timePicker: true,
            timePicker24Hour: true,
            timePickerSeconds: true,
            showDropdowns: true,
            drops: "up",
            maxDate: `${date}`,
            locale: {
              format: 'DD-MM-YYYY HH:mm:ss'
            }
          });

          $('#id_bast').val(res.id);
          $('#bast_no').val(res.code_bast);
          $('#kecamatan').val(res.kecamatan);
          $('#driver').val(res.name_driver);
          $('#type_send').val(res.type_send);
          $('#provinsi').val(res.provinsi);
          $('#kelurahan').val(res.kelurahan);
          $('#gd1k').val(res.gd1k);
          $('#qty').val(res.qty);
          $('#kabupaten').val(res.kabupaten);
          $('#warehouse').val(res.name_warehouse);
          $('#no_police').val(res.no_police);
          $('#date_shipping').val(res.date_shipping);
          if (role == "BACK-OFFICE" || role == "SUPER ADMIN" ) {
            $("#date_shipping").prop('disabled', false);
          }else{
            $("#date_shipping").prop('disabled', true);
          }
          $('#gd1k').val(res.gd1k_no);
        }
    });
  });

  $(document).on('click', 'button.delete_data',function(e) {
    e.preventDefault();
    let id = $(this).data('id');
    $.ajax({
      type: 'POST',
      url   : base_url + "BastPengiriman/get_edit",
      async: true,
      data: {
        id: id,
        type : "HAPUS"
      },
      dataType : 'json',
      success: function (res) {
        $('#formHapus')[0].reset(); // reset form on modals
        $('#idbast').val(res.data.id);
        $('#bast_code').text(res.data.code_bast);
      }
    });
  });


  $("#btnUpdate").on("click", function(e) {
    e.preventDefault();
    $('#btnUpdate').text('Update...');
    $('#btnUpdate').attr('disabled', true);

    let url;
    url = base_url + "BastPengiriman/UpdateBast";

    let formData = new FormData($('#form')[0]);
    $.ajax({
        url: url,
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        dataType: "JSON",
        success: function (data) {
        if (data.status) {
                Swal.fire(
                    'Update Data',
                    'Sukses',
                    'success'
                )
                window.setTimeout( function(){
                  window.location.href = window.location.href;
              }, 200 );
        }else {
                Swal.fire(
                    'Gagal',
                    'DOC - OUT TIDAK BOLEH KOSONG',
                    'error'
                );
            }
            $('#btnUpdate').text('Update');
            $('#btnUpdate').attr('disabled', false);

        },
        error: function(jqXHR, textStatus, errorThrown) {
            Swal.fire(
                'Gagal',
                'Update Data',
                'error'
            );
            $('#btnUpdate').text('Update');
            $('#btnUpdate').attr('disabled', false);
        }
    });
  });

  $("#btnDelete").on("click", function(e) {
    e.preventDefault();
    $('#btnDelete').text('Delete...');
    $('#btnDelete').attr('disabled', true);

    let url;
    url = base_url + "BastPengiriman/deleteBastPengiriman";
    let formData = new FormData($('#formHapus')[0]);
    $.ajax({
        url: url,
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        dataType: "JSON",
        success: function (res) {
          if (res.status == 200) {
            Swal.fire(
              'Delete Data',
              'Sukses',
              'success'
            )
            $('#DeleteBastModal').modal('hide');
            callIndex();
          } else if (res.status == 400) {
            Swal.fire(
              'Gagal',
              'Alasan Delete Tidak Boleh Kosong',
              'warning'
            );
          } else if (res.status == 500) {
            Swal.fire(
              'Gagal',
              'Koneksi Terputus',
              'error'
            );
          } else if (res.status == 401) {
            Swal.fire(
              'Gagal',
              'Bast Tidak Ditemukan',
              'error'
            );
          }

          $('#btnDelete').text('Delete');
          $('#btnDelete').attr('disabled', false);
        },
        error: function(jqXHR, textStatus, errorThrown) {
            Swal.fire(
                'Gagal',
                'Delete Data',
                'error'
            );
            $('#btnDelete').text('Delete');
            $('#btnDelete').attr('disabled', false);
        }
    });
  });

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
        $("#overlay").fadeOut().delay(400);
        setTimeout(function () {
          $("#pagination").html(response.pagination);
          createTable(response.result, response.row, response.role);
        }, 500);
      },

      error: function (jqXHR, exception) {
        $("#overlay").fadeOut().delay(400);
        setTimeout(function () {
          $("#data tbody").empty();
          let tr = "";
            if (jqXHR.status === 0) {
                tr = `<tr>
                        <td colspan='13' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Not connect, Verify Network.</span></i></td>
                    </tr>`;
            } else if (jqXHR.status == 404) {
                tr = `<tr>
                        <td colspan='13' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Requested page not found. [404]</span></i></td>
                    </tr>`;
            } else if (jqXHR.status == 500) {
                tr = `<tr>
                        <td colspan='13' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Internal Server Error [500].</span></i></td>
                    </tr>`
            } else if (exception === "parsererror") {
                tr = `<tr>
                        <td colspan='13' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Requested JSON parse failed.</span></i></td>
                    </tr>`;
            } else if (exception === "timeout") {
                tr = `<tr>
                        <td colspan='13' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Time out error.</span></i></td>
                    </tr>`;
            } else if (exception === "abort") {
                tr = `<tr>
                        <td colspan='13' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Ajax request aborted.</span></i></td>
                    </tr>`;
            } else {
                tr = `<tr>
                        <td colspan='13' class='text-center' > <i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Uncaught Error. ${jqXHR.responseText}</span></i></td>
                        </tr>`;
            }
          $("#data tbody").append(tr);
        }, 500);
      },
    });
  }

  function createTable(result, sno, role) {
    if (result.length > 0) {
      sno = Number(sno);
      $("#data tbody").empty();
      let index;
      let button_delete;
      let button_edit;
      let ket_status;

      for (index in result) {
        let id = result[index].id;
        let code_bast = result[index].code_bast;
        let name_warehouse = result[index].name_warehouse;
        let kabupaten = result[index].kabupaten;
        let kecamatan = result[index].kecamatan;
        let kelurahan = result[index].kelurahan;
        let qty = result[index].qty;
        let type_send = result[index].type_send;
        let status = result[index].status;
        let count_download = result[index].count_download;
        let gd1k_no = (result[index].gd1k_no != null) ? result[index].gd1k_no : "";

        //Button Update
        let button_edit_ok  = `<button  data-toggle="modal" data-target="#gd1kmodal" class="edit_data btn btn-sm btn-default" type="button" title="Edit DOC - OUT" data-id='${id}'><i class="fas fa-edit"  style="color: #2dbac3;"></i></button>`;
        let button_edit_no  = `<button  data-toggle="modal" data-target="#myModalNotifikasiAksi" class="btn btn-sm btn-default" type="button" title="Edit DOC - OUT" data-id='${id}'><i class="fas fa-edit"  style="color: #2dbac3;"></i></button>`;

        //Button Delete
        let button_delete_ok =`<button  data-toggle="modal" data-target="#DeleteBastModal" class="delete_data btn btn-sm btn-default" type="button" title="Delete Bast" data-id='${id}'><i class="fas fa-times"  style="color: red;"></i></button>`;
        let button_delete_no =`<button  data-toggle="modal" data-target="#myModalNotifikasi" class="btn btn-sm btn-default" type="button" title="Delete" ><i class="fa fa-times"  style="color: red;"></i></button>`;
        let button_delete_no_access =`<button  data-toggle="modal" data-target="#myModalNotifikasiAksi" class="btn btn-sm btn-default" type="button" title="Delete" ><i class="fa fa-times"  style="color: red;"></i></button>`;


        if (status == 1 ) {
          ket_status  = "Dikirim";
          if (role == "BACK-OFFICE" || role == "SUPER ADMIN" || role == "ADMIN") {
            button_delete = button_delete_ok;
            button_edit = button_edit_ok;
          } else {
            button_delete = button_delete_no_access;
            button_edit = button_edit_no;
          }

        }else if(status == 2){
          ket_status  = "Diterima";
          if (role == "BACK-OFFICE" || role == "ADMIN" || role == "SUPER ADMIN") {
            button_edit = button_edit_ok;
          } else {
            button_edit = button_edit_no;
          }
          button_delete = button_delete_no;
        }

        let ket_send = '';
        if(type_send == 1){
          ket_send = 'BSB';
        }else if(type_send == 2){
          ket_send = 'BST';
        }else if (type_send == 3) {
          ket_send = 'BPNT';
        } else {
          ket_send = '-';
        }

        let button_view =`<a href="BastPengiriman/getBastPengirimanDetail/?id=${id}" style="margin-left: 5px;" >
        <button data-toggle="tooltip" title="view List" class="btn btn-default btn-sm">
        <i class="nav-icon fas fa-download" style="color: #2dbac3;"></i>
        </button>
        </a>`;



        sno += 1;
        let tr = `<tr>
        <td data-field='id' class='no'>${sno}</td>
        <td align='center'><a  style="color: #2dbac3;" href='BastPengiriman/getBastPengirimanDetail/?id=${id}'>${code_bast}</a></td>
        <td>${gd1k_no}</td>
        <td>${kabupaten}</td>
        <td>${kecamatan}</td>
        <td align='center'>${kelurahan}</td>
        <td>${name_warehouse}</td>";
        <td>${qty}</td>
        <td>${ket_status}</td>
        <td>${count_download}</td>
        <td align='center'>${button_edit} ${button_view} ${button_delete}</td>
        </tr>`;

        $("#data tbody").append(tr);
      }
    } else {
      $("#data tbody").empty();

      let tr = "<tr>";

      tr +=
        "<td colspan='13' class='text-center'><i class='fa fa-search-minus fa-lg text-secondary' style='margin-top: 15px;'><span class='errorFound'>Data kosong</span></i></td>";

      tr += "</tr>";

      $("#data tbody").append(tr);
    }
  }

  $("#pagination").on("click", "a", function (e) {
    $("#overlay").fadeIn();

    e.preventDefault();

    let pageno = $(this).attr("data-ci-pagination-page");

    loadPagination(pageno);
  });
})(jQuery);
