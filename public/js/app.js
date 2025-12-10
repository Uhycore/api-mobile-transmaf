$(document).ready(function () {
    console.log("app.js loaded");

    $(".datatable").each(function () {
        const $table = $(this);

        const hasCheckbox =
            $table.find('tbody tr:first td:first input[type="checkbox"]')
                .length > 0;

        const hasActionCol =
            $table.find("tbody tr:first td:last button").length > 0 ||
            $table.find('tbody tr:first td:last [data-bs-toggle="modal"]')
                .length > 0;

        const columnDefs = [];

        if (hasCheckbox) {
            columnDefs.push({
                targets: 0,
                orderable: false,
                searchable: false,
            });
        }

        if (hasActionCol) {
            columnDefs.push({
                targets: -1,
                orderable: false,
                searchable: false,
            });
        }

        const dt = $table.DataTable({
            paging: true,
            searching: true,
            ordering: true,
            responsive: true,
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                zeroRecords: "Data tidak ditemukan",
                info: "Menampilkan _START_–_END_ dari _TOTAL_ data",
                infoEmpty: "Tidak ada data",
                infoFiltered: "(disaring dari _MAX_ total data)",
                paginate: {
                    first: "«",
                    last: "»",
                    next: "›",
                    previous: "‹",
                },
            },
            columnDefs: columnDefs,
            // atur layout: atas (length + filter), tengah (table), bawah (info + paging)
            dom: '<"dt-top d-flex justify-content-between align-items-center mb-2"lf>rt<"dt-bottom d-flex justify-content-between align-items-center mt-2"ip>',
        });

        const wrap = $table.closest(".dataTables_wrapper");

        // dropdown "Show entries"
        wrap.find(".dataTables_length select").addClass(
            "form-select form-select-sm"
        );

        // input Search
        wrap.find(".dataTables_filter input")
            .addClass("form-control form-control-sm ms-2")
            .attr("placeholder", "Cari data...");

        // pagination
        wrap.find(".dataTables_paginate .paginate_button").addClass(
            "btn btn-sm btn-light mx-1"
        );

        wrap.find(".dataTables_paginate .paginate_button.current")
            .removeClass("btn-light")
            .addClass("btn-primary text-white");

        // simpan ke window kalau mau debug
        window.__dt = dt;
    });
});
