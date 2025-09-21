(function ($) {
    "use strict";
    setTimeout(function() {
        $("div.alert").remove();
    }, 5000);
    let linkUrl = base_url + "BastRTT/getIndex?";
    let param;

    callIndex();

    function callIndex() {
        $("#overlay").fadeIn();
        loadPagination(0);
    }

    $("#filter-button").on("click", function(e) {
        if ($("#filter-params").val() != "" && $("#ilter-value").val() != "") {
            $("#overlay").fadeIn();
            linkUrl = base_url + "BastRTT/getIndex?";
            param = "param=" + $("#filter-params").val() + "&values=" + $("#filter-value").val();
            loadPagination(0);
        }
    });

    function loadPagination(pagno) {
        $.ajax({
            url: linkUrl + pagno,
            type: "get",
            dataType: "json",
            data: param,
            success: function(response) {
                linkUrl = response.url;
                param = response.params;
                $("#overlay").fadeOut().delay(400);
                setTimeout(function() {
                    $("#pagination").html(response.pagination);
                    createTable(response.result, response.row);
                }, 500);
            },

            error: function(jqXHR, exception) {
                $("#overlay").fadeOut().delay(400);
                setTimeout(function() {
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
        let tr;
        if (result.length > 0) {
            sno = Number(sno);
            $("#data tbody").empty();
            let index;
            let button_detail;
            let id
            let bast_code;
            let provinsi;
            let kabupaten;
            let type_send;
            let total_kpm_scan;
            let total_kpm;
            let encrybast;
            for (index in result) {
                id = result[index].id;
                bast_code = result[index].bast_code;
                provinsi = result[index].provinsi;
                kabupaten = result[index].kabupaten;
                total_kpm = result[index].total_kpm;
                encrybast = result[index].encrybast;
                total_kpm_scan = result[index].total_kpm_scan;
            //     button_detail = `
            //     <a type="button" target="_blank" href="BastRTT/getPDF?code_bast=${encrybast}" title="Download RTT" class="btn btn-default btn-sm">
            //         <i class="nav-icon fas fa-download" style="color: #2dbac3;"></i>
            //     </a>
            // `;
            //result[index].total_kpm_scan == result[index].total_kpm
                if (1 == 1) {
                    button_detail = `
                    <a type="button" target="_blank" href="BastRTT/getPDF?code_bast=${encrybast}" title="Download RTT" class="btn btn-default btn-sm">
                        <i class="nav-icon fas fa-download" style="color: #2dbac3;"></i>
                    </a>
                `;
                } else {
                    button_detail = `
                        <button title="Download RTT" class="btn btn-default btn-sm" disabled>
                            <i class="nav-icon fas fa-download" style="color: #2dbac3;"></i>
                        </button>`;
                }

                sno += 1;
                tr = `<tr>
                            <td>${sno}</td>
                            <td>${bast_code}</td>
                            <td>${provinsi}</td>
                            <td>${kabupaten}</td>
                            <td style="text-align:center">${total_kpm}</td>
                            <td style="text-align:center">${total_kpm_scan}</td>
                            <td>${button_detail}</td>
                        </tr>`;
                $("#data tbody").append(tr);
            }
        } else {
            $("#data tbody").empty();
            tr = `<tr>
                    <td colspan='12' class='text-center'><i class='fa fa-search-minus fa-lg text-secondary' style='margin-top: 15px;'><span class='errorFound'>Data kosong</span></i></td>
                </tr>`;
            $("#data tbody").append(tr);
        }
    }


    $("#pagination").on("click", "a", function(e) {
        $("#overlay").fadeIn();

        e.preventDefault();

        let pageno = $(this).attr("data-ci-pagination-page");

        loadPagination(pageno);
    });

})(jQuery);
