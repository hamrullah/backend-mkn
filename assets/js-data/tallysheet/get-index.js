(function ($) {
    "use strict";
    setTimeout(function() {
        $("div.alert").remove();
    }, 5000);
    let linkUrl = base_url + "Tallysheet/getIndex?";
    let param;

    callIndex();

    function callIndex() {
        $("#overlay").fadeIn();
        loadPagination(0);
    }

    $("#filter-button").on("click", function(e) {
        if ($("#filter-params").val() != "" && $("#filter-value").val() != "") {
            $("#overlay").fadeIn();
            linkUrl = base_url + "Qc/getIndex?";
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
            for (index in result) {
                let id = result[index].id;
                let tallysheet_date = result[index].tallysheet_date;
                let qty = result[index].qty;
                let status = result[index].qty;
                let no_truck = result[index].no_truck;
                let driver_phone = result[index].driver_phone;
                let driver_name = result[index].driver_name;
                let sisa_tally = result[index].sisa_tally;

                let button_detail = `
                    <a href="${base_url}Tallysheet/getDetail?id=${id}" style="margin-left: 5px;"
                        <button data-toggle="tooltip" title="Detail Tallysheet " class="btn btn-default btn-sm">
                            <i class="nav-icon fas fa-list-ol" style="color: #2dbac3;"></i>
                        </button>
                    </a >`;
                sno += 1;
                tr = `<tr>
                            <td>${sno}</td>
                            <td>${tallysheet_date}</td>
                            <td>${driver_name}</td>
                            <td>${driver_phone}</td>
                            <td>${no_truck}</td>
                            <td>${qty}</td>
                            <td>${sisa_tally}</td>
                            <td>${status}</td>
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
