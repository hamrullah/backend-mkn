(function ($) {
  "use strict";

  var linkUrl = "Qcauditor/getIndex/";

  var param;

  var role = "";

  callIndex();

  $("#filter-button").on("click", function (e) {
    var state = document.getElementById("state").value;
    var city = document.getElementById("city").value;
    var kecamatan = document.getElementById("kecamatan").value;
    if (kecamatan != "" && state != "") {
      $("#overlay").fadeIn();
      linkUrl = base_url + "Qcauditor/getIndex?";
      param =
        "state=" +
        state +
        "&city=" +
        city +
        "&kecamatan=" +
        kecamatan;
      loadPagination(0);
    }
  });

  function callIndex() {
    $("#overlay").fadeIn();

    loadPagination(0);
  }

  function loadPagination(pagno) {
    var tr = "";
    var state = document.getElementById("state").value;
    var city = document.getElementById("city").value;
    var kecamatan = document.getElementById("kecamatan").value;
    var params = "state=" + encodeURIComponent(state) + 
               "&city=" + encodeURIComponent(city) + 
               "&kecamatan=" + encodeURIComponent(kecamatan);
    $.ajax({
      url: linkUrl + pagno,

      type: "get",

      dataType: "json",

      data: params,

      success: function (response) {
        const stateSelect = document.getElementById("state");

        response.provinsi.forEach((province) => {
          const option = document.createElement("option");
          option.value = province.fullname;
          option.textContent = province.fullname;
          stateSelect.appendChild(option);
        });
        if (response == "31") {
          $("#overlay").fadeOut().delay(400);
          $("#data tbody").empty();
          tr = "<tr>";

          tr +=
            "<td colspan='10' class='text-center'><i class='fa fa-search-minus fa-lg text-secondary' style='margin-top: 15px;'><span class='errorFound'>Data kosong</span></i></td>";

          tr += "</tr>";
          $("#data tbody").append(tr);
        } else {
          linkUrl = response.url;

          param = response.params;

          $("#overlay").fadeOut().delay(400);

          setTimeout(function () {
            $("#pagination").html(response.pagination);

            createTable(response.result, response.row);
          }, 500);
        }
      },

      error: function (jqXHR, exception) {
        $("#overlay").fadeOut().delay(400);

        setTimeout(function () {
          $("#data tbody").empty();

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

      $("#isitabel").empty();

      for (let index in result) {
        var dtt_id = result[index].dtt_id;
        var code_bast = result[index].code_bast;
        var provinsi = result[index].provinsi;
        var kabupaten = result[index].kabupaten;
        var kecamatan = result[index].kecamatan;
        var kelurahan = result[index].kelurahan;
        var qty = result[index].qty;
        var total_foto = result[index].total_foto;

        sno += 1;

        var tr = "<tr>";
        tr += "<td data-field='id' class='no'>" + sno + "</td>";
        tr += "<td>" + code_bast + "</td>";
        tr += "<td>" + provinsi + "</td>";
        tr += "<td>" + kabupaten + "</td>";
        tr += "<td>" + kecamatan + "</td>";
        tr += "<td>" + kelurahan + "</td>";
        tr += "<td>" + qty + "</td>";
        tr += "<td>" + total_foto + "</td>";
        tr +=
          "<td><a href='" +
          base_url +
          "Qcauditor/getDetail?state=" +
          encodeURIComponent(provinsi) +
          "&city=" +
          encodeURIComponent(kabupaten) +
          "&kecamatan=" +
          encodeURIComponent(kecamatan) +
          "&kelurahan=" +
          encodeURIComponent(kelurahan) +
          "&dtt_id=" +
          encodeURIComponent(dtt_id) +
          "' class='btn btn-primary'>Detail</a></td>"; // Add action button or link
        tr += "</tr>";

        $("#isitabel").append(tr);
      }
    } else {
      $("#isitabel").empty();

      var tr = "<tr>";
      tr +=
        "<td colspan='10' class='text-center'><i class='fa fa-search-minus fa-lg text-secondary' style='margin-top: 15px;'><span class='errorFound'>Data kosong</span></i></td>";
      tr += "</tr>";

      $("#isitabel").append(tr);
    }
  }

  $("#pagination").on("click", "a", function (e) {
    $("#overlay").fadeIn();

    e.preventDefault();

    var pageno = $(this).attr("data-ci-pagination-page");

    loadPagination(pageno);
  });
})(jQuery);
