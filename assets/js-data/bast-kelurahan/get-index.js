(function ($) {
  "use strict";

  var linkUrl = "BastKelurahan/getIndex/";

  var param = "";

  var role = "";

  callIndex();

  function callIndex() {
    $("#overlay").fadeIn();

    loadPagination(0);
  }

  $("#filter-manifest").on("click", function (e) {
    if ($("#code_manifest").val() != "" && $("#id_filter").val() != "") {
      $("#overlay").fadeIn();

      linkUrl = "BastKelurahan/filterManifest/";
      param = `value=${$("#code_manifest").val()}&param=${$("#id_filter").val()}`;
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

      var index;

      for (index in result) {
        var id = result[index].id;
        var bast_code = result[index].bast_code;
        var provinsi = result[index].provinsi;
        var kabupaten = result[index].kabupaten;
        var kecamatan = result[index].kecamatan;
        var kelurahan = result[index].kelurahan;
        var type_send = result[index].type_send;

        var type = '';
        if(type_send == 1){
          type = 'BSB';
        }
        else if(type_send == 2){
          type = 'BST';
        }else if(type_send == 3){
          type = 'BP';
        }
        var button_edit = `
        <a href="BastKelurahan/getBastKelurahan/?id=${id}" style="margin-left: 15px;">
          <button data-toggle="tooltip" title="view List" class="btn btn-default btn-sm">
            <i class="nav-icon fas fa-edit" style="color: #2dbac3;"></i>
          </button>
        </a>`;

        sno += 1;
        var tr = `<tr>
          <td>${sno}</td>
          <td>
              <a style="color: #2dbac3; margin-left: 40px;" href='BastKelurahan/getBastKelurahan/?id=${id}'>${bast_code}</a>
          </td>
          <td>${provinsi}</td>
          <td>${kabupaten}</td>
          <td>${kecamatan}</td>
          <td>${kelurahan}</td>
          <td>${button_edit}</td>
        </tr>`

        $("#data tbody").append(tr);
      }
    } else {
      $("#data tbody").empty();

      let tr = "<tr>";

      tr +=
        "<td colspan='12' class='text-center'><i class='fa fa-search-minus fa-lg text-secondary' style='margin-top: 15px;'><span class='errorFound'>Data kosong</span></i></td>";

      tr += "</tr>";

      $("#data tbody").append(tr);
    }
  }

  $("#pagination").on("click", "a", function (e) {
    $("#overlay").fadeIn();

    e.preventDefault();

    var pageno = $(this).attr("data-ci-pagination-page");

    loadPagination(pageno);
  });

  function rupiah(angka) {
    var reverse = angka.toString().split("").reverse().join(""),
      ribuan = reverse.match(/\d{1,3}/g);

    ribuan = ribuan.join(".").split("").reverse().join("");

    return ribuan;
  }
})(jQuery);
