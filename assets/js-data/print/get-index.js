(function ($) {
  "use strict";

  let linkUrl = "PrintPdf/getIndex/";
  let param = "";
  let role = "";
  let host_api_pdf= $("#base_url_api").val();
  callIndex();

  function callIndex() {
    $("#overlay").fadeIn();
    loadPagination(0);
  }

  $("#filter-manifest").on("click", function (e) {
    $("#overlay").fadeIn();
    param = `value=${$("#code_manifest").val()}&param=${$("#id_filter").val()}&type_send=${$('#type_send').val()}`;
    loadPagination(0);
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

          var tr = "";

          if (jqXHR.status === 0) {
            tr = "<tr>";

            tr +=
              "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Not connect, Verify Network.</span></i></td>";

            tr += "</tr>";
          } else if (jqXHR.status == 404) {
            tr = "<tr>";

            tr +=
              "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Requested page not found. [404]</span></i></td>";

            tr += "</tr>";
          } else if (jqXHR.status == 500) {
            tr = "<tr>";

            tr +=
              "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Internal Server Error [500].</span></i></td>";

            tr += "</tr>";
          } else if (exception === "parsererror") {
            tr = "<tr>";

            tr +=
              "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Requested JSON parse failed.</span></i></td>";

            tr += "</tr>";
          } else if (exception === "timeout") {
            tr = "<tr>";

            tr +=
              "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Time out error.</span></i></td>";

            tr += "</tr>";
          } else if (exception === "abort") {
            tr = "<tr>";

            tr +=
              "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Ajax request aborted.</span></i></td>";

            tr += "</tr>";
          } else {
            tr = "<tr>";

            tr +=
              "<td colspan='10' class='text-center'><i class='fa fa-exclamation-circle fa-lg text-danger' style='margin-top: 15px;'><span class='errorFound'>Uncaught Error. " +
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
        let provinsi = result[index].provinsi;
        let kabupaten = result[index].kabupaten;
        let kecamatan = result[index].kecamatan;
        let bsb_qty = result[index].bsb_qty;
        let bst_qty = result[index].bst_qty;
        let bpnt_qty = result[index].bpnt_qty;


      let btn_bst = `<button data-prov="${provinsi}" data-kab="${kabupaten}" data-kec="${kecamatan}" data-typesend="2" data-toggle="tooltip" title="Download" class="btn btn-default btn-sm download-new-version-pdf"><i class="fas fa-download mr-2"></i>Data PBP</button>`;

      var btn_bsb =
          '<a href="printPdf/bulkPdfBody?kabupaten=' +
          kabupaten +
          "&kecamatan=" +
          kecamatan +
          "&type_send=1" +
          '" target="_blank" rel="noopener noreferrer" data-message="Download Data BSB " data-name="' +
          kecamatan +
          '" style="margin-left: 5px;" >' +
          '<button data-toggle="tooltip" title="Download BSB" class="btn btn-default btn-sm"><i class="fas fa-download mr-2"></i>' +
          "Data BSB" +
          "</button>" +
          "</a>";

      var btn_bpnt =
          '<a href="printPdf/bulkPdfBody?kabupaten=' +
          kabupaten +
          "&kecamatan=" +
          kecamatan +
          "&type_send=3" +
          '" target="_blank" rel="noopener noreferrer" data-message="Download Data BPNT " data-name="' +
          kecamatan +
          '" style="margin-left: 5px;" >' +
          '<button data-toggle="tooltip" title="Download BSB" class="btn btn-default btn-sm"><i class="fas fa-download mr-2"></i>' +
          "Data BPNT" +
          "</button>" +
          "</a>";

        var btn_header_bsb =`
            <a href="printPdf/bulkPdfHead?provinsi=${provinsi}&kabupaten=${kabupaten}&kecamatan=${kecamatan}&type_send=1" target="_blank" rel="noopener noreferrer" data-message="Download Header" data-name="${kecamatan}" style="margin-left: 5px;" >
            <button data-toggle="tooltip" title="Download Header" class="btn btn-default btn-sm" ><i class="fas fa-download mr-2"></i>Header</button>
            </a>`;

        var btn_header_bst = `
            <a href="printPdf/bulkPdfHead?provinsi=${provinsi}&kabupaten=${kabupaten}&kecamatan=${kecamatan}&type_send=2" target="_blank" rel="noopener noreferrer" data-message="Download Header" data-name="${kecamatan}" style="margin-left: 5px;" >
              <button data-toggle="tooltip" title="Download Header" class="btn btn-default btn-sm" ><i class="fas fa-download mr-2"></i>Header</button>
            </a>`;

        var btn_header_bpnt = `
            <a href="printPdf/bulkPdfHead?provinsi=${provinsi}&kabupaten=${kabupaten}&kecamatan=${kecamatan}&type_send=3" target="_blank" rel="noopener noreferrer" data-message="Download Header" data-name="${kecamatan}" style="margin-left: 5px;" >
              <button data-toggle="tooltip" title="Download Header" class="btn btn-default btn-sm" ><i class="fas fa-download mr-2"></i>Header</button>
            </a>`;


        sno += 1;

        let btndownloadbsbheader = "";
        let btndownloadbsb = "";
        if (bsb_qty > 0) {
          btndownloadbsb = btn_bsb;
          btndownloadbsbheader = btn_header_bsb;
        }

        let btndownloadbstheader = "";
        let btndownloadbst = "";
        if (bst_qty > 0) {
          btndownloadbst = btn_bst;
          btndownloadbstheader = btn_header_bst;
        }

        let btndownloadbpheader = "";
        let btndownloadbp = "";
        if (bpnt_qty > 0) {
          btndownloadbp = btn_bpnt;
          btndownloadbpheader = btn_header_bpnt;
        }


        var tr = "<tr>";
        tr += "<td data-field='id' class='no'>" + sno + "</td>";
        tr += "<td>" + provinsi + "</td>";
        tr += "<td>" + kabupaten + "</td>";
        tr += "<td>" + kecamatan + "</td>";
        tr += "<td style='text-align: center;'>" + btndownloadbst + btndownloadbstheader +"</td>";
        tr += "</tr>";
        $("#data tbody").append(tr);
      }
    } else {
      $("#data tbody").empty();
      var tr = "<tr>";
      tr +=
        "<td colspan='10' class='text-center'><i class='fa fa-search-minus fa-lg text-secondary' style='margin-top: 15px;'><span class='errorFound'>Data empty</span></i></td>";
      tr += "</tr>";
      $("#data tbody").append(tr);
    }
  }

  $("#konfirmasi_body").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget);
    var message = button.data("message");
    var name = button.data("name");
    var href = button.data("href");
    var modal = $(this);
    modal.find("#modal-message").text(message);
    modal.find("#modal-name").text(name);
    $("#hapus_data").attr("href", href);
  });

  $("#konfirmasi_header").on("show.bs.modal", function (event) {
    var button = $(event.relatedTarget);
    var message = button.data("message");
    var name = button.data("name");
    var href = button.data("href");
    var modal = $(this);
    modal.find("#modal-message").text(message);
    modal.find("#modal-name").text(name);
    $("#hapus_data").attr("href", href);
  });

  $("#pagination").on("click", "a", function (e) {
    $("#overlay").fadeIn();

    e.preventDefault();

    var pageno = $(this).attr("data-ci-pagination-page");

    loadPagination(pageno);
  });

  function makeRequest(filename, retries) {
    return new Promise((resolve, reject) => {
      $.ajax({
        url: `${host_api_pdf}access/check/${filename}/${retries}`,
        type: 'GET',
        success: resolve,
        error: function (jqXHR, textStatus, errorThrown) {
          if (jqXHR.status === 400 || jqXHR.status === 404) {
            reject(jqXHR.status);
          } else {
            // Tampilkan pesan error jika request gagal dengan status kode selain 400 dan 404
            console.log('Error: ' + textStatus + ' ' + errorThrown);
          }
        }
      });
    });
  }

  function makeRequestMultiple(filename, retries) {
    return new Promise((resolve, reject) => {
      $.ajax({
        url: `${host_api_pdf}access/check?retries=${retries}`,
        type: 'POST',
        contentType: 'application/json',
        data:JSON.stringify(filename),
        success: resolve,
        error: function (jqXHR, textStatus, errorThrown) {
          if (jqXHR.status === 400 || jqXHR.status === 404) {
            reject(jqXHR.status);
          } else {
            console.log('Error: ' + textStatus + ' ' + errorThrown);
          }
        }
      });
    });
  }

  function wait(ms) {
    return new Promise((resolve) => setTimeout(resolve, ms));
  }

  async function retryRequest(retries, filename) {
    swal.fire({
      title: 'Memproses permintaan Generating PDF...',
      text: 'Mohon tunggu sebentar.',
      didOpen: () => {
        swal.showLoading();
      },
    });

    for (let i = 1; i <= retries; i++) {
      try {
        const response = await makeRequest(filename, i);

        $.ajax({
          type: 'GET',
          xhrFields: {
            responseType: 'blob', // Setel tipe respons menjadi 'blob'
          },
          url: `${host_api_pdf}access/download/${filename}.pdf`,
          success: function (response) {
            // Buat elemen <a> untuk menyimpan file
            const link = document.createElement('a');
            link.href = window.URL.createObjectURL(response);
            link.download = filename; // Setel atribut 'download' ke nama file
            link.style.display = 'none';

            // Tambahkan elemen <a> ke DOM dan klik untuk menyimpan file
            document.body.appendChild(link);
            link.click();

            // Hapus elemen <a> setelah file berhasil disimpan
            setTimeout(() => {
              document.body.removeChild(link);
              window.URL.revokeObjectURL(link.href);
            }, 100);

            swal.close();

            swal.fire({
              title: 'Berhasil mengunduh PDF',
              text: `File "${filename}.pdf" berhasil diunduh.`,
              icon: 'success',
              confirmButtonText: 'OK',
            });
          },
          error: function (jqXHR, textStatus, errorThrown) {
            if (jqXHR.status === 400 || jqXHR.status === 404) {
              swal.close();
              swal.fire({
                title: 'Gagal Generate PDF',
                text: 'Silakan coba lagi.',
                icon: 'warning',
                confirmButtonText: 'OK',
              });
            } else {
              // Tampilkan pesan error jika request gagal dengan status kode selain 400 dan 404
              console.log('Error: ' + textStatus + ' ' + errorThrown);
            }
          },
        });
        break; // Hentikan pengulangan jika request berhasil
      } catch (status) {
        console.log(`Request failed with status ${status}. Retrying... (${i}/${retries})`);
        if (i < retries) {
          console.log(`Waiting for 30 seconds before retrying...`);
          await wait(30000);
        } else {
          console.log('All retries failed. Please try again later.');
          swal.close();
          swal.fire({
            title: 'Gagal mengunduh PDF',
            text: 'Gagal mengunduh file PDF. Silakan coba lagi nanti.',
            icon: 'error',
            confirmButtonText: 'OK',
          });
        }
      }
    }
  }

  async function retryRequestMultiple(retries, filename, prov, kab, kec) {
    swal.fire({
      title: 'Memproses permintaan Generating ZIP PDF...',
      text: 'Mohon tunggu sebentar.',
      didOpen: () => {
        swal.showLoading();
      },
    });

    for (let i = 1; i <= retries; i++) {
      try {
        const response = await makeRequestMultiple(filename, i);

        $.ajax({
          url: `${host_api_pdf}access/download?provinsi=${prov}&kabupaten=${kab}&kecamatan=${kec}`,
          type: 'POST',
          data : JSON.stringify(filename),
          contentType: 'application/json',
          xhrFields: {
            responseType: 'blob', // Setel tipe respons menjadi 'blob'
          },
          success: function (response) {
            // Buat elemen <a> untuk menyimpan file
            const link = document.createElement('a');
            link.href = window.URL.createObjectURL(response);
            link.download = filename; // Setel atribut 'download' ke nama file
            link.style.display = 'none';

            // Tambahkan elemen <a> ke DOM dan klik untuk menyimpan file
            document.body.appendChild(link);
            link.click();

            // Hapus elemen <a> setelah file berhasil disimpan
            setTimeout(() => {
              document.body.removeChild(link);
              window.URL.revokeObjectURL(link.href);
            }, 100);

            swal.close();

            swal.fire({
              title: 'Berhasil mengunduh ZIP PDF',
              text: `File "${filename}.zip" berhasil diunduh.`,
              icon: 'success',
              confirmButtonText: 'OK',
            });
          },
          error: function (jqXHR, textStatus, errorThrown) {
            if (jqXHR.status === 400 || jqXHR.status === 404) {
              swal.close();
              swal.fire({
                title: 'Gagal Generate PDF',
                text: 'Silakan coba lagi.',
                icon: 'warning',
                confirmButtonText: 'OK',
              });
            } else {
              // Tampilkan pesan error jika request gagal dengan status kode selain 400 dan 404
              console.log('Error: ' + textStatus + ' ' + errorThrown);
            }
          },
        });
        break; // Hentikan pengulangan jika request berhasil
      } catch (status) {
        console.log(`Request failed with status ${status}. Retrying... (${i}/${retries})`);
        if (i < retries) {
          console.log(`Waiting for 30 seconds before retrying...`);
          await wait(30000);
        } else {
          console.log('All retries failed. Please try again later.');
          swal.close();
          swal.fire({
            title: 'Gagal mengunduh ZIP PDF',
            text: 'Gagal mengunduh file ZIP PDF. Silakan coba lagi nanti.',
            icon: 'error',
            confirmButtonText: 'OK',
          });
        }
      }
    }
  }

  $('#data').on('click', '.download-new-version-pdf', function() {
    let provinsi = $(this).data('prov');
    let kabupaten = $(this).data('kab');
    let kecamatan = $(this).data('kec');
    let typesend = $(this).data('typesend');

    $.ajax({
      url: `printPdf/bulkPdfBody?provinsi=${provinsi}kabupaten=${kabupaten}&kecamatan=${kecamatan}&type_send=${typesend}`,
      type: 'GET',
      data: {
        provinsi: provinsi,
        kabupaten: kabupaten,
        kecamatan: kecamatan,
        typesend: typesend
      },
      success: function(response) {

        let responseObject = JSON.parse(response);

        if (responseObject.status_code !== 200){
          swal.fire({
            title: 'Gagal mengunduh PDF',
            text: `Maaf data BST tidak tersedia untuk wilayah ${kecamatan}.`,
            icon: 'warning',
            confirmButtonText: 'OK',
          });
          return false;
        }

        if (responseObject.data.length === 1){
          for (var i = 0; i < responseObject.data.length; i++) {
            retryRequest(4, responseObject.data[i]);
          }
        }else{
            retryRequestMultiple(4, responseObject.data, provinsi, kabupaten, kecamatan);
        }

      /*  $.each(responseObject.data, function(index, value) {
          retryRequest(4, value);
        });*/
      },
      error: function(jqXHR, textStatus, errorThrown) {
        // Tampilkan pesan error jika request gagal
        console.log('Error: ' + textStatus + ' ' + errorThrown);
      }
    });
  });
})(jQuery);
