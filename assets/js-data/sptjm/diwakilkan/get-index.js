(function ($) {
    "use strict";

    let linkUrl = "SptjmDiwakilkan/getIndex/";
    let param = "";
    let role = "";

    callIndex();
    getKabupaten()
    function callIndex() {
        $("#overlay").fadeIn();
        loadPagination(0);
    }
    function getKabupaten(){
        $.ajax({
            type: "POST",
            url: "SptjmDiwakilkan/getCities",
            async: true,
            dataType: "json",
            data: {
                provinsi: $("#provinsi_value").val()
            },
            success: function (response) {
                let html = `<option value="">Pilih Kabupaten</option>
                            ${response.map(item => `<option value='${item.kabupaten}'>${item.kabupaten}</option>`).join('')}
                `;
                $('#kabupaten_value').html(html);
            },
        });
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
            let index;
            for (index in result) {
                let id = result[index].id;
                let provinsi = result[index].provinsi;
                let kabupaten = result[index].kabupaten;
                let kecamatan = result[index].kecamatan;
                let kelurahan = result[index].kelurahan;
                let code_bast = result[index].code_bast;
                let qty = result[index].qty_sptjm;
                let params_download = `id=${id}`
                let btn_download = `
                    <a href="SptjmDiwakilkan/download_pdf?${params_download}" target="_blank" rel="noopener noreferrer" data-message="Download PDF" style="margin-left: 5px;" >
                      <button data-toggle="tooltip" title="Download PDF" class="btn btn-default btn-sm" ><i class="fas fa-download mr-2"></i></button>
                    </a>`;
                sno += 1;

                let tr = `
                    <tr>
                        <td>${sno}</td>
                        <td>${provinsi}</td>
                        <td>${kabupaten}</td>
                        <td>${kecamatan}</td>
                        <td>${kelurahan}</td>
                        <td>${code_bast}</td>
                        <td>${qty}</td>
                        <td>${btn_download}</td>
                    </tr>`;

                $("#data tbody").append(tr);
            }
        } else {
            $("#data tbody").empty();
            let tr = `
                                <tr>
                                    <td colspan='8' class='text-center'>
                                        <i class='fa fa-search-minus fa-lg text-secondary' style='margin-top: 15px;'>
                                            <span class='errorFound'>Data empty</span>
                                        </i>
                                    </td>
                                </tr>
                            `;

            $("#data tbody").append(tr);
        }
    }

    $("#pagination").on("click", "a", function (e) {
        $("#overlay").fadeIn();

        e.preventDefault();

        let pageno = $(this).attr("data-ci-pagination-page");

        loadPagination(pageno);
    });

    $("#provinsi_value").on("change", function (e) {
        $("#overlay").fadeIn();
        getKabupaten()
        param = `provinsi=${$("#provinsi_value").val()}&kabupaten=`;
        $("#overlay").fadeOut().delay(400);
    });

    $("#kabupaten_value").on("change", function (e) {
        $("#overlay").fadeIn();
        param = `provinsi=${$("#provinsi_value").val()}&kabupaten=${$("#kabupaten_value").val()}`;
        loadPagination(0);
    });
})(jQuery);
