
// user list with datatable
$(document).ready(function () {
    if ($("#users-table").length) {
        $("#users-table").DataTable({
            serverSide: true,
            processing: true,
            responsive: true,
            rowReorder: {
                selector: "td:nth-child(2)", 
            },
            dom:
                "<'row mb-3'<'col-sm-4'l><'col-sm-8 d-flex justify-content-end align-items-center gap-2'fB>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row mt-2'<'col-sm-6'i><'col-sm-6 d-flex justify-content-end'p>>",
            language: {
                lengthMenu:
                    '<select class="form-select">' +
                    '<option value="10">10</option>' +
                    '<option value="25">25</option>' +
                    '<option value="50">50</option>' +
                    '<option value="100">100</option>' +
                    '<option value="200">200</option>' +
                    "</select>",
            },
            buttons: [
                {
                    extend: "collection",
                    text: '<i class="bi bi-download"></i>',
                    className: "btn btn-light dropdown-toggle",
                    buttons: [
                        {
                            extend: "csv",
                            className: "dropdown-item",
                            exportOptions: { columns: [0, 1, 2,3] }, // ID, Name, Email
                        },
                        {
                            extend: "excel",
                            className: "dropdown-item",
                            exportOptions: { columns: [0, 1, 2,3] },
                        },
                        {
                            extend: "pdf",
                            className: "dropdown-item",
                            exportOptions: { columns: [0, 1, 2,3] },
                        },
                        {
                            extend: "print",
                            className: "dropdown-item",
                            exportOptions: { columns: [0, 1, 2,3] },
                        },
                    ],
                },
            ],
             ajax: "{{ route('users.list') }}",

            columns: [
    { data: "id", name: "id" },
    { data: "name", name: "name" },
    { data: "phone", name: "phone" },
    { data: "email", name: "email" },
    { data: "roles", name: "roles", orderable: false, searchable: false },
    { data: "action", name: "action", orderable: false, searchable: false },
],

        });
    }
});