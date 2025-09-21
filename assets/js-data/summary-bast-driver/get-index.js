(function ($) {
  "use strict";

  let linkUrl = "SummaryDriver/getIndex/";
  let param = "";
  let role = "";
  callIndex();

  function callIndex() {
    $("#overlay").fadeIn();
    loadPagination(0);
  }

  $("#btn-pdf-summary").on("click", function(e) {
    e.preventDefault();
    $('#btn-pdf-summary').text('Download...');
    $('#btn-pdf-summary').attr('disabled', true);
    const url = base_url + "SummaryDriver/cekPdf";
    let formData = new FormData($('#form')[0]);
    $.ajax({
      url: url,
      type: "POST",
      data: formData,
      contentType: false,
      processData: false,
      dataType: "JSON",
      success: function (data) {
        const errorRes = data.error_string.join(", ");
        if (data.status) {
          Swal.fire(
            'Generate Data Sukses',
            'Mohon Ditunggu, Halaman Akan Diarahkan',
            'success'
          )
        window.setTimeout(function () {
          const url_ridirect =data.url;
          window.open(url_ridirect, "_blank");
          }, 2000);
        } else {
          Swal.fire(
            'Gagal',
            `Pesan Error : ${errorRes}`,
            'error'
          );
        }
        $('#btn-pdf-summary').text('Download');
        $('#btn-pdf-summary').attr('disabled', false);

      },
      error: function(jqXHR, textStatus, errorThrown) {
        Swal.fire(
          'Gagal',
          'Terjadi Kesalahan Pada Server',
          'error'
        );
        $('#btn-pdf-summary').text('Download');
        $('#btn-pdf-summary').attr('disabled', false);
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
          createTable(response.result, response.row);
        }, 500);
      },

      error: function (jqXHR, exception) {
        $("#overlay").fadeOut().delay(400);

        setTimeout(function () {
          $("#data tbody").empty();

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
          $("#data tbody").append(tr);
        }, 500);
      },
    });
  }

  function createTable(result, sno) {
    if (result.length > 0) {
      sno = Number(sno);
      $("#data tbody").empty();
      let index;
      for (index in result) {
        let code_bast = result[index].code_bast;
        let kabupaten = result[index].kabupaten;
        let kecamatan = result[index].kecamatan;
        let kelurahan = result[index].kelurahan;
        let qty = result[index].qty;
        let warehouse = result[index].name_warehouse;
        let code_warehouse = result[index].code_warehouse;
        let queue_no = result[index].queue_no;
        let provinsi = result[index].provinsi;
        let gd1k_no = result[index].gd1k_no;



        sno += 1;

        let tr = `<tr>
                    <td data-field='id' class='no'>${sno}</td>
                    <td align='center'>${code_bast}</td>
                    <td align='center'>${gd1k_no}</td>
                    <td align='center'>${provinsi}</td>
                    <td align='center'>${kabupaten}</td>
                    <td align='center'>${kecamatan}</td>
                    <td align='center'>${kelurahan}</td>
                    <td align='center'>${warehouse} ( ${code_warehouse} )</td>
                    <td align='center'>${qty}</td >
                  </tr>`;
        $("#data tbody").append(tr);
      }
    } else {
      $("#data tbody").empty();
      let tr = "<tr>";
      tr +=
        "<td colspan='10' class='text-center'><i class='fa fa-search-minus fa-lg text-secondary' style='margin-top: 15px;'><span class='errorFound'>Data empty</span></i></td>";
      tr += "</tr>";
      $("#data tbody").append(tr);
    }
  }

  $("#konfirmasi_hapus").on("show.bs.modal", function (event) {
    let button = $(event.relatedTarget);
    let message = button.data("message");
    let name = button.data("name");
    let href = button.data("href");
    let modal = $(this);
    modal.find("#modal-message").text(message);
    modal.find("#modal-name").text(name);
    $("#hapus_data").attr("href", href);
  });

  $("#pagination").on("click", "a", function (e) {
    $("#overlay").fadeIn();

    e.preventDefault();

    let pageno = $(this).attr("data-ci-pagination-page");

    loadPagination(pageno);
  });
})(jQuery);
