(function ($) {
  "use strict";

  $("#label").autocomplete({
    source: "Product/search",

    select: function (event, ui) {
      $('[name="label"]').val(ui.item.label);
    },
  });

  var linkUrl = "Product/getIndex/";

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

      linkUrl = "Product/search_data/";

      param = "label=" + $("#label").val();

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
        var id = result[index].id;

        var code_product = result[index].code_product;

        var name_product = result[index].name_product;

        var weight = result[index].weight;

        var stock = result[index].stock;

        var price = rupiah(result[index].price);

        var cogs = rupiah(result[index].cogs);

        var price_grosir = rupiah(result[index].price_grosir);

        var button_edit =
          '<a href="Product/edit/?id=' +
          id +
          '" style="margin-left: 5px;" >' +
          '<button data-toggle="tooltip" title="edit" class="btn btn-default btn-sm">' +
          '<i class="nav-icon fas fa-edit" style="color: blue;"></i>' +
          "</button>" +
          "</a>";

        var button_delete =
          '<a data-toggle="modal" data-target="#konfirmasi_hapus" data-href="Product/deleteProduct/?id=' +
          id +
          '" data-message="Apakah anda yakin ingin menghapus produk" data-name="' +
          name_product +
          '" style="margin-left: 5px;" >' +
          '<button data-toggle="tooltip" title="delete" class="btn btn-default btn-sm">' +
          '<i class="fa fa-close" style="color: blue;"></i>' +
          "</button>" +
          "</a>";

        sno += 1;

        var tr = "<tr>";

        tr += "<td data-field='id' class='no'>" + sno + "</td>";

        tr += "<td>" + code_product + "</td>";

        tr +=
          "<td>" +
          '<span class="span-dots" title="' +
          result[index].name_product +
          '">' +
          result[index].name_product +
          "</span>" +
          "</td>";

        tr +=
          "<td>" +
          '<span class="span-dots" title="' +
          result[index].variant +
          '">' +
          result[index].variant +
          "</span>" +
          "</td>";

        tr += "<td>" + weight + "</td>";

        tr += "<td>" + stock + "</td>";

        tr += "<td>" + price + "</td>";

        tr += "<td>" + cogs + "</td>";

        tr += "<td>" + price_grosir + "</td>";

        tr += "<td>" + button_edit + button_delete + "</td>";

        tr += "</tr>";

        $("#data tbody").append(tr);
      }
    } else {
      $("#data tbody").empty();

      var tr = "<tr>";

      tr +=
        "<td colspan='10' class='text-center'><i class='fa fa-search-minus fa-lg text-secondary' style='margin-top: 15px;'><span class='errorFound'>Data kosong</span></i></td>";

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
