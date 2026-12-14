//Generic
$(document).ready(function() {
    $('#Generic').DataTable({
        order: [
            [0, "desc"]
        ],
        pageLength: 10,
        lengthMenu: [
            [10, 30, 50, 100],
            [10, 30, 50, 100]
        ],

        language: {
            "paginate": {
                "first": "<B>Primera</B>",
                "last": "<B>Última</B>",
                "next": "&nbsp;&nbsp;&nbsp;<B>Siguiente</B>",
                "previous": "<B>Anterior</B>&nbsp;&nbsp;&nbsp;",
                "thousands": "."
            },
            "zeroRecords": "Lo sentimos, no se encontraron registros",
            "loadingRecords": "Cargando...",
            "processing": "Procesando...",
            "lengthMenu": "En Vista&nbsp;&nbsp;&nbsp; _MENU_ ",
            "info": "Vista _START_ de _END_ de _TOTAL_ Registros",
            "decimal": "",
        },

        columnDefs: [{
            targets: "_all",
            sortable: false
        }],

        dom: 'Btpl',
        buttons: [{
                extend: 'excelHtml5',
                text: '  <i style="font-size:18px" class="fas fa-file-excel fa-lg text-success"></i><b>&nbsp;&nbsp;Excel</b>',
                title: 'EXPORTACIÓN DE DATOS | QC MANAGER',
                titleAttr: 'Exportar a Excel',
                className: 'btn btn-sm',

            },
            {
                extend: 'pdfHtml5',
                text: '<i style="font-size:18px" class="fas fa-file-pdf fa-lg text-danger"></i><b>&nbsp;&nbsp;PDF</b>',
                title: 'EXPORTACIÓN DE DATOS | QC MANAGER',
                titleAttr: 'Exportar a Excel',
                className: 'btn btn-sm',

            }
        ],
    });

    var table = $('#Generic').DataTable();

    // #myInput is a <input type="text"> element
    $('#myInput').on('keyup', function() {
        table.search(this.value).draw();
    });
});








//Generic-2
$(document).ready(function() {
    $('#Generic-2').DataTable({
        order: [
            [0, "desc"]
        ],
        pageLength: 10,
        lengthMenu: [
            [10, 50, 100, 200],
            [10, 50, 100, 200]
        ],

        language: {
            "paginate": {
                "first": "<B>Primera</B>",
                "last": "<B>Última</B>",
                "next": "&nbsp;&nbsp;&nbsp;<B>Siguiente</B>",
                "previous": "<B>Anterior</B>&nbsp;&nbsp;&nbsp;",
                "thousands": "."
            },
            "zeroRecords": "Lo sentimos, no se encontraron registros",
            "loadingRecords": "Cargando...",
            "processing": "Procesando...",
            "lengthMenu": "En Vista&nbsp;&nbsp;&nbsp; _MENU_ ",
            "info": "Vista _START_ de _END_ de _TOTAL_ Registros",
            "decimal": "",
        },

        columnDefs: [{
            targets: "_all",
            sortable: false
        }],

        dom: 'Btpl',
        buttons: [{
                extend: 'excelHtml5',
                text: '  <i style="font-size:18px" class="fas fa-file-excel fa-lg text-success"></i><b>&nbsp;&nbsp;Excel</b>',
                title: 'EXPORTACIÓN DE DATOS | QC MANAGER',
                titleAttr: 'Exportar a Excel',
                className: 'btn btn-sm',

            },
        ],
    });

    var table = $('#Generic-2').DataTable();

    // #myInput is a <input type="text"> element
    $('#myInput').on('keyup', function() {
        table.search(this.value).draw();
    });
});





//Generic-2
$(document).ready(function() {
    $('#Generic-3').DataTable({
        order: [
            [0, "desc"]
        ],
        pageLength: 10,
        lengthMenu: [
            [10, 50, 100, 200],
            [10, 50, 100, 200]
        ],

        language: {
            "paginate": {
                "first": "<B>Primera</B>",
                "last": "<B>Última</B>",
                "next": "&nbsp;&nbsp;&nbsp;<B>Siguiente</B>",
                "previous": "<B>Anterior</B>&nbsp;&nbsp;&nbsp;",
                "thousands": "."
            },
            "zeroRecords": "Lo sentimos, no se encontraron registros",
            "loadingRecords": "Cargando...",
            "processing": "Procesando...",
            "lengthMenu": "En Vista&nbsp;&nbsp;&nbsp; _MENU_ ",
            "info": "Vista _START_ de _END_ de _TOTAL_ Registros",
            "decimal": "",
        },

        columnDefs: [{
            targets: "_all",
            sortable: false
        }],

        dom: 'tpl',
    });

    var table = $('#Generic-3').DataTable();

    // #myInput is a <input type="text"> element
    $('#myInput').on('keyup', function() {
        table.search(this.value).draw();
    });
});



//Generic-4
$(document).ready(function() {
    $('#Generic-4').DataTable({
        order: [
            [0, "desc"]
        ],
        pageLength: 10,
        lengthMenu: [
            [10, 50, 100, 200],
            [10, 50, 100, 200]
        ],

        language: {
            "paginate": {
                "first": "<B>Primera</B>",
                "last": "<B>Última</B>",
                "next": "&nbsp;&nbsp;&nbsp;<B>Siguiente</B>",
                "previous": "<B>Anterior</B>&nbsp;&nbsp;&nbsp;",
                "thousands": "."
            },
            "zeroRecords": "Lo sentimos, no se encontraron registros",
            "loadingRecords": "Cargando...",
            "processing": "Procesando...",
            "lengthMenu": "En Vista&nbsp;&nbsp;&nbsp; _MENU_ ",
            "info": "Vista _START_ de _END_ de _TOTAL_ Registros",
            "decimal": "",
        },

        columnDefs: [{
            targets: "_all",
            sortable: false
        }],

        dom: 'tp',
    });

    var table = $('#Generic-4').DataTable();

    // #myInput is a <input type="text"> element
    $('#myInput').on('keyup', function() {
        table.search(this.value).draw();
    });
});




//Generic-4
$(document).ready(function() {
    $('#Generic-5').DataTable({
        order: [
            [0, "desc"]
        ],
        pageLength: 10,
        lengthMenu: [
            [10, 50, 100, 200],
            [10, 50, 100, 200]
        ],

        language: {
            "paginate": {
                "first": "<B>Primera</B>",
                "last": "<B>Última</B>",
                "next": "&nbsp;&nbsp;&nbsp;<B>Siguiente</B>",
                "previous": "<B>Anterior</B>&nbsp;&nbsp;&nbsp;",
                "thousands": "."
            },
            "zeroRecords": "Lo sentimos, no se encontraron registros",
            "loadingRecords": "Cargando...",
            "processing": "Procesando...",
            "lengthMenu": "En Vista&nbsp;&nbsp;&nbsp; _MENU_ ",
            "info": "Vista _START_ de _END_ de _TOTAL_ Registros",
            "decimal": "",
        },

        columnDefs: [{
            targets: "_all",
            sortable: false
        }],

        dom: 'Btp',
        buttons: [{
            extend: 'excelHtml5',
            text: '  <i style="font-size:18px" class="fas fa-file-excel fa-lg text-success"></i><b>&nbsp;&nbsp;Excel</b>',
            title: 'EXPORTACIÓN DE DATOS | QC MANAGER',
            titleAttr: 'Exportar a Excel',
            className: 'btn btn-sm',

        },
    ],
    });

    var table = $('#Generic-5').DataTable();

    // #myInput is a <input type="text"> element
    $('#myInput').on('keyup', function() {
        table.search(this.value).draw();
    });
});










//ExportPdfHorizontal
$(document).ready(function() {
    $('#ExportPdfHorizontal').DataTable({
        order: [
            [0, "desc"]
        ],
        pageLength: 10,
        lengthMenu: [
            [10, 30, 50, 100],
            [10, 30, 50, 100]
        ],

        language: {
            "paginate": {
                "first": "<B>Primera</B>",
                "last": "<B>Última</B>",
                "next": "&nbsp;&nbsp;&nbsp;<B>Siguiente</B>",
                "previous": "<B>Anterior</B>&nbsp;&nbsp;&nbsp;",
                "thousands": "."
            },
            "zeroRecords": "Lo sentimos, no se encontraron registros",
            "loadingRecords": "Cargando...",
            "processing": "Procesando...",
            "lengthMenu": "En Vista&nbsp;&nbsp;&nbsp; _MENU_ ",
            "info": "Vista _START_ de _END_ de _TOTAL_ Registros",
            "decimal": "",
        },

        columnDefs: [{
            targets: "_all",
            sortable: false
        }],

        dom: 'Btpl',
        buttons: [{
                extend: 'excelHtml5',
                text: '  <i style="font-size:18px" class="fas fa-file-excel fa-lg text-success"></i><b>&nbsp;&nbsp;Excel</b>',
                title: 'EXPORTACIÓN DE DATOS | QC MANAGER',
                titleAttr: 'Exportar a Excel',
                className: 'btn btn-sm',

            },
            {
                extend: 'pdfHtml5',
                text: '<i style="font-size:18px" class="fas fa-file-pdf fa-lg text-danger"></i><b>&nbsp;&nbsp;PDF</b>',
                title: 'EXPORTACIÓN DE DATOS | QC MANAGER',
                titleAttr: 'Exportar a Excel',
                className: 'btn btn-sm',
                orientation: 'landscape',

            }
        ],
    });

    var table = $('#ExportPdfHorizontal').DataTable();

    // #myInput is a <input type="text"> element
    $('#myInput').on('keyup', function() {
        table.search(this.value).draw();
    });
});





//Consolidados
$(document).ready(function() {
    $('#Consolidados').DataTable({
        order: [
            [0, "desc"]
        ],
        pageLength: 20,
        lengthMenu: [
            [20, 50, 100, 500, 1000],
            [20, 50, 100, 500, 1000]
        ],

        language: {
            "paginate": {
                "first": "<B>Primera</B>",
                "last": "<B>Última</B>",
                "next": "&nbsp;&nbsp;&nbsp;<B>Siguiente</B>",
                "previous": "<B>Anterior</B>&nbsp;&nbsp;&nbsp;",
                "thousands": "."
            },
            "zeroRecords": "Lo sentimos, no se encontraron registros",
            "loadingRecords": "Cargando...",
            "processing": "Procesando...",
            "lengthMenu": "En Vista&nbsp;&nbsp;&nbsp; _MENU_ ",
            "info": "Vista _START_ de _END_ de _TOTAL_ Registros",
            "decimal": "",
        },

        columnDefs: [{
            targets: "_all",
            sortable: false
        }],

        dom: 'Btpl',
        buttons: [{
                extend: 'excelHtml5',
                text: '  <i style="font-size:18px" class="fas fa-file-excel fa-lg text-success"></i><b>&nbsp;&nbsp;Excel</b>',
                title: 'EXPORTACIÓN DE DATOS | QC MANAGER',
                titleAttr: 'Exportar a Excel',
                className: 'btn btn-sm',

            }
        ],
    });

    var table = $('#Consolidados').DataTable();

    // #myInput is a <input type="text"> element
    $('#myInput').on('keyup', function() {
        table.search(this.value).draw();
    });
});






//muestrasRecepcion
$(document).ready(function() {
    $('#muestrasInformes').DataTable({
        order: [
            [0, "desc"]
        ],
        pageLength: 10,
        lengthMenu: [
            [10, 30, 100],
            [10, 30, 100]
        ],
        language: {
            "paginate": {
                "first": "<B>Primera</B>",
                "last": "<B>Última</B>",
                "next": "&nbsp;&nbsp;&nbsp;<B>Siguiente</B>",
                "previous": "<B>Anterior</B>&nbsp;&nbsp;&nbsp;",
                "thousands": "."
            },
            "zeroRecords": "Lo sentimos, no se encontraron registros",
            "loadingRecords": "Cargando...",
            "processing": "Procesando...",
            "lengthMenu": "En Vista&nbsp;&nbsp;&nbsp; _MENU_ ",
            "info": "Vista _START_ de _END_ de _TOTAL_ Registros",
            "decimal": "",
        },

        columnDefs: [{
            targets: "_all",
            sortable: false
        }],

        dom: 'Btp',
        buttons: [{
                extend: 'excelHtml5',
                text:   '  <i style="font-size:18px" class="fas fa-file-excel fa-lg text-success"></i><b>&nbsp;&nbsp;Excel</b>',
                title:  'EXPORTACIÓN DE DATOS | QC MANAGER',
                titleAttr: 'Exportar a Excel',
                className: 'btn btn-sm',

            }
        ],
    });

    var table = $('#muestrasInformes').DataTable();

    // #myInput is a <input type="text"> element
    $('#myInput').on('keyup', function() {
        table.search(this.value).draw();
    });
});





//muestrasRecepcion
$(document).ready(function() {
    $('#muestrasRecepcion').DataTable({
        order: [
            [0, "desc"]
        ],
        pageLength: 10,
        lengthMenu: [
            [10, 30, 100],
            [10, 30, 100]
        ],
        language: {
            "paginate": {
                "first": "<B>Primera</B>",
                "last": "<B>Última</B>",
                "next": "&nbsp;&nbsp;&nbsp;<B>Siguiente</B>",
                "previous": "<B>Anterior</B>&nbsp;&nbsp;&nbsp;",
                "thousands": "."
            },
            "zeroRecords": "Lo sentimos, no se encontraron registros",
            "loadingRecords": "Cargando...",
            "processing": "Procesando...",
            "lengthMenu": "En Vista&nbsp;&nbsp;&nbsp; _MENU_ ",
            "info": "Vista _START_ de _END_ de _TOTAL_ Registros",
            "decimal": "",
        },

        columnDefs: [{
            targets: "_all",
            sortable: false
        }],

        dom: 'Bt',
        buttons: [{
                extend: 'excelHtml5',
                text:   '  <i style="font-size:18px" class="fas fa-file-excel fa-lg text-success"></i><b>&nbsp;&nbsp;Excel</b>',
                title:  'EXPORTACIÓN DE DATOS | QC MANAGER',
                titleAttr: 'Exportar a Excel',
                className: 'btn btn-sm',

            }
        ],
    });

    var table = $('#muestrasRecepcion').DataTable();

    // #myInput is a <input type="text"> element
    $('#myInput').on('keyup', function() {
        table.search(this.value).draw();
    });
});










//Muestras Procesos
$(document).ready(function() {
    $('#MuestrasProcesos').DataTable({
        order: [
            [0, "desc"]
        ],
        pageLength: 10,
        lengthMenu: [
            [10, 30, 100],
            [10, 30, 100]
        ],

        language: {
            "paginate": {
                "first": "<B>Primera</B>",
                "last": "<B>Última</B>",
                "next": "&nbsp;&nbsp;&nbsp;<B>Siguiente</B>",
                "previous": "<B>Anterior</B>&nbsp;&nbsp;&nbsp;",
                "thousands": "."
            },
            "zeroRecords": "Lo sentimos, no se encontraron registros",
            "loadingRecords": "Cargando...",
            "processing": "Procesando...",
            "lengthMenu": "En Vista&nbsp;&nbsp;&nbsp; _MENU_ ",
            "info": "Vista _START_ de _END_ de _TOTAL_ Registros",
            "decimal": "",
        },

        columnDefs: [{
            targets: "_all",
            sortable: false
        }],

        dom: 'tp',
    });

    var table = $('#MuestrasProcesos').DataTable();

    // #myInput is a <input type="text"> element
    $('#myInput').on('keyup', function() {
        table.search(this.value).draw();
    });
});






//PreSif
$(document).ready(function() {
    $('#PreSif').DataTable({
        order: [
            [0, "desc"]
        ],
        pageLength: 3000,
        lengthMenu: [
            [3000, 4000, 5000],
            [3000, 4000, 5000]
        ],

        language: {
            "paginate": {
                "first": "<B>Primera</B>",
                "last": "<B>Última</B>",
                "next": "&nbsp;&nbsp;&nbsp;<B>Siguiente</B>",
                "previous": "<B>Anterior</B>&nbsp;&nbsp;&nbsp;",
                "thousands": "."
            },
            "zeroRecords": "Lo sentimos, no se encontraron registros",
            "loadingRecords": "Cargando...",
            "processing": "Procesando...",
            "lengthMenu": "En Vista&nbsp;&nbsp;&nbsp; _MENU_ ",
            "info": "Vista _START_ de _END_ de _TOTAL_ Registros",
            "decimal": "",
        },

        columnDefs: [{
            targets: "_all",
            sortable: false
        }],

        dom: 'tpli',
    //     buttons: [{
    //         extend: 'excelHtml5',
    //         text: '  <i style="font-size:18px" class="fas fa-file-excel fa-lg text-success"></i><b>&nbsp;&nbsp;Excel</b>',
    //         title: 'EXPORTACION DE DATOS | CHAMONATE',
    //         titleAttr: 'Exportar a Excel',
    //         className: 'btn btn-sm',

    //     },
    // ],
    });

    var table = $('#PreSif').DataTable();

    // #myInput is a <input type="text"> element
    $('#myInput').on('keyup', function() {
        table.search(this.value).draw();
    });

    $('#myInput_2').on('keyup', function() {
        table.search(this.value).draw();
    });
});







//informes-1
$(document).ready(function() {
    $('#informes-1').DataTable({
        order: [
            [0, "desc"]
        ],
        pageLength: 10,

        language: {
            "paginate": {
                "first": "<B>Primera</B>",
                "last": "<B>Última</B>",
                "next": "&nbsp;&nbsp;&nbsp;<B>Siguiente</B>",
                "previous": "<B>Anterior</B>&nbsp;&nbsp;&nbsp;",
                "thousands": "."
            },
            "zeroRecords": "Lo sentimos, no se encontraron registros",
            "loadingRecords": "Cargando...",
            "processing": "Procesando...",
            "lengthMenu": "En Vista&nbsp;&nbsp;&nbsp; _MENU_ ",
            "info": "Vista _START_ de _END_ de _TOTAL_ Registros",
            "decimal": "",
        },

        columnDefs: [{
            targets: "_all",
            sortable: false
        }],

        dom: 'Btp',
        buttons: [{
                extend: 'excelHtml5',
                text: '  <i style="font-size:18px" class="fas fa-file-excel fa-lg text-success"></i><b>&nbsp;&nbsp;Excel</b>',
                title: 'EXPORTACIÓN DE DATOS | QC MANAGER',
                titleAttr: 'Exportar a Excel',
                className: 'btn btn-sm',

            },
        ],
    });

    var table = $('#informes-1').DataTable();

    // #myInput is a <input type="text"> element
    $('#myInput').on('keyup', function() {
        table.search(this.value).draw();
    });
});





//informes-2
$(document).ready(function() {
    $('#informes-2').DataTable({
        order: [
            [0, "desc"]
        ],
        pageLength: 10,

        language: {
            "paginate": {
                "first": "<B>Primera</B>",
                "last": "<B>Última</B>",
                "next": "&nbsp;&nbsp;&nbsp;<B>Siguiente</B>",
                "previous": "<B>Anterior</B>&nbsp;&nbsp;&nbsp;",
                "thousands": "."
            },
            "zeroRecords": "Lo sentimos, no se encontraron registros",
            "loadingRecords": "Cargando...",
            "processing": "Procesando...",
            "lengthMenu": "En Vista&nbsp;&nbsp;&nbsp; _MENU_ ",
            "info": "Vista _START_ de _END_ de _TOTAL_ Registros",
            "decimal": "",
        },

        columnDefs: [{
            targets: "_all",
            sortable: false
        }],

        dom: 'Btp',
        buttons: [{
                extend: 'excelHtml5',
                text: '  <i style="font-size:18px" class="fas fa-file-excel fa-lg text-success"></i><b>&nbsp;&nbsp;Excel</b>',
                title: 'EXPORTACIÓN DE DATOS | QC MANAGER',
                titleAttr: 'Exportar a Excel',
                className: 'btn btn-sm',

            },
        ],
    });

    var table = $('#informes-2').DataTable();

    // #myInput is a <input type="text"> element
    $('#myInput').on('keyup', function() {
        table.search(this.value).draw();
    });
});












