$(document).ready(function () {
  
  function select_kab() {
    console.log(document.getElementById("state").value)
    $.ajax({
      type: 'POST',
      dataType: "html",

      url: 'Order/getKab',
      data: {
        'prov': document.getElementById("state").value,
      },
      error: function (request, error) {
        console.log(arguments);
        alert(" Can't do because: " + error);
    },
      success: function(response) {
        $('#city').html(response);
      }
    });
  }
  select_kab();

  $("#filter-manifest").on("click", function (e) {
    if ($("#city").val() != "" && $("#kecamatan").val() != "") {
      $("#overlay").fadeIn();

      linkUrl = "Arko/search_data/";

      //param = 'payment_status=' + $('#payment_status').val() + '&payment_method=' + $('#payment_method').val();
      param =
        "value=" +
        $("#code_manifest").val() +
        "&param=" +
        $("#id_filter").val();

      loadPagination(0);
    }
  });

  $("#download-pendahuluan").click(function () {
    window.open(
      "./Order/bansosPdf?date=" +
        $("#date_shipping").val() +
        "&korlap_id=" +
        $("#name_korlap").val(),
      "_blank"
    );
  });

  var kota_tujuan = "";

  var provinsi_tujuan = "";

  $("#new_order").bind("paste input propertychange", function (e) {
    var pastedData = this.value;

    setTimeout(function (e) {
      parserData(pastedData);
    }, 100);
  });

  $("#label").autocomplete({
    source: "Order/search",

    select: function (event, ui) {
      $('[name="label"]').val(ui.item.label);
    },
  });

  var linkUrl = "Order/getIndex/";

  var param = "";

  var role = ""; 

  callIndex();

  function callIndex() {
    $("#overlay").fadeIn();

    loadPagination(0);
  }

  $("#search-code-order").on("click", function (e) {
    if ($("#label").val() != "") {
      $("#overlay").fadeIn();

      linkUrl = "Order/search_data/";

      param = "label=" + $("#label").val();

      loadPagination(0);
    }
  });

  $("#download-data-by-date").on("click", function (e) {
    if (
      $("#dates_status").val() != "" &&
      $("#status_transactions").val() != ""
    ) {
      $("#overlay").fadeIn();

      $.ajax({
        type: "GET",

        url: "Order/download_data_by_date",

        cache: "false",

        dataType: "json",

        data: {
          date: $("#dates_status").val(),
          status: $("#status_transactions").val(),
        },

        success: function (data) {
          $("#overlay").fadeOut().delay(400);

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

            if (data.record[i].status == 0) {
              status = "pending";
            } else if (data.record[i].status == 1) {
              status = "processing";
            } else if (data.record[i].status == 5) {
              status = "cancelled";
            } else {
              status = "selesai";
            }

            var payment_status = "";

            if (data.record[i].payment_status == 1) {
              payment_status = "paid";
            } else if (data.record[i].payment_status == 2) {
              payment_status = "unpaid";
            }

            var temp_data_record = [
              { text: data.record[i].no },

              { text: data.record[i].code_order },

              { text: data.record[i].name_order },

              { text: data.record[i].created_date },

              { text: data.record[i].name_product },

              { text: data.record[i].email },

              { text: data.record[i].phone },

              { text: data.record[i].bump_price },

              { text: data.record[i].city },

              { text: data.record[i].state },

              { text: status },

              { text: payment_status },

              { text: data.record[i].handle_name },

              { text: data.record[i].coupon },

              { text: data.record[i].receipt_number },
            ];

            all_values.push(temp_data_record);
          }

          var tableData = [
            {
              sheetName: "Sheet1",

              data: all_values,
            },
          ];

          var options = {
            fileName:
              $("#dates_status").val() + "_" + $("#status_transactions").val(),
          };

          Jhxlsx.export(tableData, options);
        },
      });
    }
  });

  

  $("#download-area").on("click", function (e) {
    if (
      $("#state").val() != "" &&
      $("#city").val() != "" &&
      $("#type_send").val() != "" &&
      $("#district").val() != ""
    ) {
      $("#overlay").fadeIn();

      $.ajax({
        type: "GET",

        url: "Order/download_area",

        cache: "false",

        dataType: "json",

        data: {
          province: $("#state").val().split("+")[1],

          city: $("#city").val().split("+")[1],

          type_send:$("#type_send").val(),

          district: $("#district").val().split("+")[1],
        },

        success: function (data) {
          $("#overlay").fadeOut().delay(400);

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

            if (data.record[i].status == 0) {
              status = "pending";
            } else if (data.record[i].status == 1) {
              status = "processing";
            } else if (data.record[i].status == 5) {
              status = "cancelled";
            } else {
              status = "selesai";
            }

            var payment_status = "";

            if (data.record[i].payment_status == 1) {
              payment_status = "paid";
            } else if (data.record[i].payment_status == 2) {
              payment_status = "unpaid";
            }

            var temp_data_record = [
              { text: data.record[i].no },

              { text: data.record[i].provinsi },

              { text: data.record[i].kabupaten },

              { text: data.record[i].kecamatan },

              { text: data.record[i].kelurahan },

              { text: data.record[i].no_rw },

              { text: data.record[i].no_rt },

              { text: data.record[i].nik_ktp },

              { text: data.record[i].nama_kep_kel },

              { text: data.record[i].alamat },

              { text: data.record[i].kode_pos },

              { text: data.record[i].type_send },

            ];

            all_values.push(temp_data_record);
          }

          var tableData = [
            {
              sheetName: "Sheet1",

              data: all_values,
            },
          ];

          var options = {
            fileName:
              $("#state").val().split("+")[1] +
              "_" +
              $("#city").val().split("+")[1] +
              "_" +
              $("#district").val().split("+")[1],
          };

          Jhxlsx.export(tableData, options);
        },
      });
    }
  });

  $("#search-area").on("click", function (e) {
    if (
      $("#state").val() != "" &&
      $("#city").val() != "" &&
      $("#type_send").val() != "" &&
      $("#district").val() != ""
    ) {
      $("#overlay").fadeIn();

      linkUrl = "Order/search_area/";

      param =
        "province=" +
        $("#state").val().split("+")[1] +
        "&city=" +
        $("#city").val().split("+")[1] +
        "&district=" +
        $("#district").val().split("+")[1]+
        "&type_send="+
        $("#type_send").val();

      loadPagination(0);
    }
  });

  $("#download-payment").on("click", function (e) {
    if ($("#payment_status").val() != "" && $("#payment_method").val() != "") {
      $("#overlay").fadeIn();

      $.ajax({
        type: "GET",

        url: "Order/download_payment",

        cache: "false",

        dataType: "json",

        data: {
          payment_status: $("#payment_status").val(),
          payment_method: $("#payment_method").val(),
        },

        success: function (data) {
          $("#overlay").fadeOut().delay(400);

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

            if (data.record[i].status == 0) {
              status = "pending";
            } else if (data.record[i].status == 1) {
              status = "processing";
            } else if (data.record[i].status == 5) {
              status = "cancelled";
            } else {
              status = "selesai";
            }

            var payment_status = "";

            if (data.record[i].payment_status == 1) {
              payment_status = "paid";
            } else if (data.record[i].payment_status == 2) {
              payment_status = "unpaid";
            }

            var temp_data_record = [
              { text: data.record[i].no },

              { text: data.record[i].code_order },

              { text: data.record[i].name_order },

              { text: data.record[i].created_date },

              { text: data.record[i].name_product },

              { text: data.record[i].email },

              { text: data.record[i].phone },

              { text: data.record[i].bump_price },

              { text: data.record[i].city },

              { text: data.record[i].state },

              { text: status },

              { text: payment_status },

              { text: data.record[i].handle_name },

              { text: data.record[i].coupon },

              { text: data.record[i].receipt_number },
            ];

            all_values.push(temp_data_record);
          }

          var tableData = [
            {
              sheetName: "Sheet1",

              data: all_values,
            },
          ];

          var options = {
            fileName:
              $("#payment_status").val() + "_" + $("#payment_method").val(),
          };

          Jhxlsx.export(tableData, options);
        },
      });
    }
  });

  $("#filter-manifest").on("click", function (e) {
    alert("a");
    if ($("#code_manifest").val() != "") {
      $("#overlay").fadeIn();

      linkUrl = "Manifest/filterManifest/";

      //param = 'payment_status=' + $('#payment_status').val() + '&payment_method=' + $('#payment_method').val();
      param = "code_manifest=" + $("#code_manifest").val();

      loadPagination(0);
    }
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
          $("#pagination").html(response.pagination.replace(/\\/g, ""));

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
              "<td colspan='11' class='text-left'><i class='fa fa-exclamation-circle fa-lg text-danger'><span class='errorFound'>Not connect, Verify Network.</span></i></td>";

            tr += "</tr>";
          } else if (jqXHR.status == 404) {
            tr = "<tr>";

            tr +=
              "<td colspan='11' class='text-left'><i class='fa fa-exclamation-circle fa-lg text-danger'><span class='errorFound'>Requested page not found. [404]</span></i></td>";

            tr += "</tr>";
          } else if (jqXHR.status == 500) {
            tr = "<tr>";

            tr +=
              "<td colspan='11' class='text-left'><i class='fa fa-exclamation-circle fa-lg text-danger'><span class='errorFound'>Internal Server Error [500].</span></i></td>";

            tr += "</tr>";
          } else if (exception === "parsererror") {
            tr = "<tr>";

            tr +=
              "<td colspan='11' class='text-left'><i class='fa fa-exclamation-circle fa-lg text-danger'><span class='errorFound'>Requested JSON parse failed.</span></i></td>";

            tr += "</tr>";
          } else if (exception === "timeout") {
            tr = "<tr>";

            tr +=
              "<td colspan='11' class='text-left'><i class='fa fa-exclamation-circle fa-lg text-danger'><span class='errorFound'>Time out error.</span></i></td>";

            tr += "</tr>";
          } else if (exception === "abort") {
            tr = "<tr>";

            tr +=
              "<td colspan='11' class='text-left'><i class='fa fa-exclamation-circle fa-lg text-danger'><span class='errorFound'>Ajax request aborted.</span></i></td>";

            tr += "</tr>";
          } else {
            tr = "<tr>";

            tr +=
              "<td colspan='11' class='text-left'><i class='fa fa-exclamation-circle fa-lg text-danger'><span class='errorFound'>Uncaught Error. " +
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

      for (index in result) {
        var id = result[index].id;

        var alamat = result[index].alamat;

        var no_rt = result[index].no_rt;

        var no_rw = result[index].no_rw;

        var kelurahan = result[index].kelurahan;

        var kecamatan = result[index].kecamatan;
        var provinsi = result[index].provinsi;
        var kabupaten = result[index].kabupaten;
        var nik_ktp = result[index].nik_ktp;
        var kode_pos = result[index].kode_pos;
        var nama_kep_kel = result[index].nama_kep_kel;

        var jenis_bantuan = result[index].type_send;

        var jml_anggota_aktif = result[index].jml_anggota_aktif;

        sno += 1;

        var tr = "<tr>";

        tr += "<td class='no'>" + sno + "</td>";

        tr += "<td class='id_order'>" + provinsi + "</td>";
        tr += "<td class='id_order'>" + kabupaten + "</td>";

        tr += "<td class='name_user'>" + kecamatan + "</td>";

        tr += "<td class='name_product'>" + kelurahan + "</td>";

        tr += "<td class='bump'>" + no_rw + "</td>";

        tr += "<td class='status'>" + no_rt + "</td>";

        tr += "<td class='coupon'>" + nik_ktp + "</td>";

        tr += "<td class='payment_status'>" + nama_kep_kel + "</td>";

        tr += "<td class='handle'>" + alamat + "</td>";

        tr += "<td class='order_date'>" + kode_pos + "</td>";

        tr += "</tr>";

        $("#data tbody").append(tr);
      }

      checkShowHideColumn();
    } else {
      $("#data tbody").empty();

      var tr = "<tr>";

      tr +=
        "<td colspan='11' class='text-left'><i class='fa fa-search-minus fa-lg text-secondary'><span class='errorFound'>Data kosong</span></i></td>";

      tr += "</tr>";

      $("#data tbody").append(tr);
    }
  }

  function checkShowHideColumn() {
    $("input:checkbox:not(:checked)").each(function () {
      var column = "table ." + $(this).attr("name");

      $(column).hide();
    });
  }

  $("input:checkbox:not(:checked)").each(function () {
    var column = "table ." + $(this).attr("name");

    $(column).hide();
  });

  $("input:checkbox").click(function () {
    var column = "table ." + $(this).attr("name");

    $(column).toggle();
  });

  $("#pagination").on("click", "a", function (e) {
    $("#overlay").fadeIn();

    e.preventDefault();

    var pageno = $(this).attr("data-ci-pagination-page");

    loadPagination(pageno);
  });

  function getFormattedDate(dates) {
    var date = new Date(dates);

    var year = date.getFullYear();

    var month = (1 + date.getMonth()).toString();

    month = month.length > 1 ? month : "0" + month;

    var day = date.getDate().toString();

    day = day.length > 1 ? day : "0" + day;

    return day + "-" + month + "-" + year;
  }

  $("#btn-upload").on("click", function (e) {
    $("#success-upload").hide();

    $("#failed-upload").hide();

    $("#message-upload").text("Mempersiapkan data . . .");

    $("#loading-upload").show();

    $("#modal-footer-upload").hide();

    $("#modal-upload-excel").modal("show");

    setTimeout(function () {
      var fileUpload = $("#fileUpload")[0];

      var regex = /^([a-zA-Z0-9\s_\\.\-:])+(.xls|.xlsx)$/;

      if (regex.test(fileUpload.value.toLowerCase())) {
        if (typeof FileReader != "undefined") {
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
          $("#success-upload").hide();

          $("#failed-upload").show();

          $("#message-upload").text("Tidak support HTML5");

          $("#loading-upload").hide();

          $("#modal-footer-upload").show();
        }
      } else {
        $("#success-upload").hide();

        $("#failed-upload").show();

        $("#message-upload").text("Ekstensi file harus .xlx | .xlsx");

        $("#loading-upload").hide();

        $("#modal-footer-upload").show();
      }
    }, 3000);
  });

  function ProcessExcel(data) {
    var workbook = XLSX.read(data, {
      type: "binary",
    });

    var firstSheet = workbook.SheetNames[0];

    const jsonSheet = XLSX.utils.sheet_to_json(workbook.Sheets[firstSheet], {
      defval: "",
    });

    console.log(jsonSheet);

    if ("function" !== typeof window.Worker) {
      throw "Your browser doesn't support Web Workers";
    }

    var parse_data = new Worker("./assets/js-data/order/parse-json-fix.js");

    parse_data.onmessage = function (e) {
      var result_parse = JSON.parse(JSON.stringify(e.data));

      console.log(result_parse);

      if ("function" !== typeof window.Worker) {
        throw "Your browser doesn't support Web Workers";
      }

      var thread = new Worker(
        "./assets/js-data/order/background-thread-fix.js"
      );

      thread.onmessage = function (e) {
        console.log("[A] : I received a " + e.data + " :-P");

        if (e.data == "selesai") {
          $("#success-upload").show();

          $("#failed-upload").hide();

          $("#fileUpload").val(null);

          $("#message-upload").text("Berhasil upload data");

          $("#loading-upload").hide();

          $("#modal-footer-upload").show();

          // }

          // else if(e.data == "failed"){

          //   $('#success-upload').hide();

          //   $('#failed-upload').show();

          //   $('#message-upload').text("Gagal upload data");

          //   $('#loading-upload').hide();

          //   $('#modal-footer-upload').show();
        } else {
          $("#message-upload").text(e.data);
        }
      };

      thread.onerror = function (e) {
        console.log(e);

        $("#success-upload").hide();

        $("#failed-upload").show();

        $("#message-upload").text("Gagal upload data");

        $("#loading-upload").hide();

        $("#modal-footer-upload").show();
      };

      thread.postMessage(result_parse);
    };

    parse_data.postMessage(jsonSheet);
  }

  $("#quickForm").validate({
    rules: {
      orderid_order: {
        required: true,
      },

      nama_order: {
        required: true,
      },

      telepon_order: {
        required: true,
      },

      alamat_order: {
        required: true,
      },

      kecamatandankabupaten_order: {
        required: true,
      },

      produk_order: {
        required: true,
      },

      harga_order: {
        required: true,
      },

      payment_order: {
        required: true,
      },

      kurir_order: {
        required: true,
      },

      ongkir_order: {
        required: true,
      },
    },

    messages: {
      orderid_order: {
        required: "OrderId harus diisi",
      },

      nama_order: {
        required: "Nama Customer harus diisi",
      },

      telepon_order: {
        required: "Telepon Customer harus diisi",
      },

      alamat_order: {
        required: "Alamat Customer harus diisi",
      },

      kecamatandankabupaten_order: {
        required: "Kecamatan dan Kabupaten harus diisi",
      },

      produk_order: {
        required: "Produk harus diisi",
      },

      harga_order: {
        required: "Harga produk harus diisi",
      },

      payment_order: {
        required: "Payment harus diisi",
      },

      kurir_order: {
        required: "Kurir harus diisi",
      },

      ongkir_order: {
        required: "Ongkir harus diisi",
      },
    },

    submitHandler: function (form) {
      $("#content-form").hide();

      $("#loading_add_order").show();

      $("#loading-spinner-order").show();

      $("#text-message-add-order").html("Mohon Tunggu");

      $("#simpan-order").hide();

      setTimeout(function (e) {
        send_transaction();
      }, 2000);
    },

    errorElement: "span",

    errorPlacement: function (error, element) {
      error.addClass("invalid-feedback");

      element.closest(".form-group").append(error);
    },

    highlight: function (element, errorClass, validClass) {
      $(element).addClass("is-invalid");
    },

    unhighlight: function (element, errorClass, validClass) {
      $(element).removeClass("is-invalid");
    },
  });

  function send_transaction() {
    $.ajax({
      type: "GET",

      url: "Order/insertOrderParse",

      cache: "false",

      dataType: "json",

      data: {
        nama: $("#nama_order").val().trim(),

        alamat: $("#alamat_order").val().trim(),

        kecamatan: $("#kecamatan_order").val().trim(),

        code_product: $("#code_product").val().trim(),

        harga: $("#price_product").val().trim(),

        payment: $("#payment_order").val().trim(),

        kurir: $("#kurir_order").val().trim(),

        diskon: $("#diskon_order").val().trim(),

        ongkir: $("#ongkir_data_order").val().trim(),

        kota: kota_tujuan,

        provinsi: provinsi_tujuan,
      },

      success: function (data) {
        if (data.status == 200) {
          $("#loading-spinner-order").hide();

          $("#text-message-add-order").html(data.message);
        } else {
          $("#loading-spinner-order").hide();

          $("#text-message-add-order").html(data.message);
        }
      },

      error: function (jqXHR, exception) {
        $("#loading-spinner-order").hide();

        $("#text-message-add-order").html("Kirim data error");
      },
    });
  }

  $("#export-data-by-date").on("click", function (e) {
    var tableData = [
      {
        sheetName: "Sheet1",

        data: [
          [
            { text: "Name" },
            { text: "Position" },
            { text: "Office" },
            { text: "Age" },
            { text: "Start date" },
            { text: "Salary" },
          ],
          [
            { text: "Tiger Nixon" },
            { text: "System Architect" },
            { text: "Edinburgh" },
            { text: 61 },
            { text: "2011/04/25" },
            { text: "$320,800" },
          ],
          [
            { text: "Garrett Winters" },
            { text: "Accountant" },
            { text: "Tokyo" },
            { text: 63 },
            { text: "2011/07/25" },
            { text: "$170,750" },
          ],
          [
            { text: "Ashton Cox" },
            { text: "Junior Technical Author" },
            { text: "San Francisco" },
            { text: 66 },
            { text: "2009/01/12" },
            { text: "$86,000" },
          ],
          [
            { text: "Cedric Kelly" },
            { text: "Senior Javascript Developer" },
            { text: "Edinburgh" },
            { text: 22 },
            { text: "2012/03/29" },
            { text: "$433,060" },
          ],
          [
            { text: "Airi Satou" },
            { text: "Accountant" },
            { text: "Tokyo" },
            { text: 33 },
            { text: "2008/11/28" },
            { text: "$162,700" },
          ],
          [
            { text: "Brielle Williamson" },
            { text: "Integration Specialist" },
            { text: "New York" },
            { text: 61 },
            { text: "2012/12/02" },
            { text: "$372,000" },
          ],
          [
            { text: "Herrod Chandler" },
            { text: "Sales Assistant" },
            { text: "San Francisco" },
            { text: 59 },
            { text: "2012/08/06" },
            { text: "$137,500" },
          ],
          [
            { text: "Rhona Davidson" },
            { text: "Integration Specialist" },
            { text: "Tokyo" },
            { text: 55 },
            { text: "2010/10/14" },
            { text: "$327,900" },
          ],
        ],
      },
    ];

    var options = {
      fileName: "Export xlsx Sipmle Sheet",
    };

    Jhxlsx.export(tableData, options);
  });
});
