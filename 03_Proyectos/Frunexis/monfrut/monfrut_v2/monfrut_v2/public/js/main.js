$(document).ready(function() {





    $('[name="borrarRegistros[]"]').click(function() {





        $('#DeleteMultiple').show(400);





    });





});




















// Botones para aparecer y ocultar buscador


//Buscar


$(document).ready(function() {


    $('#SearchButton').click('change', function() {


        $('#SearchSection').show(400);


    });


});


//Cerrar


$(document).ready(function() {


    $('#SearchButtonClose').click('change', function() {


        $('#SearchSection').hide(400);


        $('#instructivo').val('');


        $('#start_date').val('');


        $('#end_date').val('');


    });


});























jQuery(document).ready(function() {

    jQuery('.SPC').on('input', function(evt) {
        jQuery(this).val(jQuery(this).val().replace(/[^\d-]/g, ""));

    });
});


jQuery(document).ready(function() {

    jQuery('.SC').on('input', function(evt) {
        jQuery(this).val(jQuery(this).val().replace(/[^.\d-]/g, ""));

    });
});














$.datepicker.regional['es'] = {


    closeText: 'Cerrar',


    prevText: '< Ant',


    nextText: 'Sig >',


    currentText: 'Hoy',


    monthNames: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],


    monthNamesShort: ['Ene','Feb','Mar','Abr', 'May','Jun','Jul','Ago','Sep', 'Oct','Nov','Dic'],


    dayNames: ['Domingo', 'Lunes', 'Martes', 'Miércoles', 'Jueves', 'Viernes', 'Sábado'],


    dayNamesShort: ['Dom','Lun','Mar','Mié','Juv','Vie','Sáb'],


    dayNamesMin: ['Do','Lu','Ma','Mi','Ju','Vi','Sá'],


    weekHeader: 'Sm',


    dateFormat: 'dd-mm-yy',


    firstDay: 1,


    isRTL: false,


    showMonthAfterYear: false,


    yearSuffix: ''


};





$.datepicker.setDefaults($.datepicker.regional['es']);





$( function() {


    $(".datepicker").datepicker();


} );











$( function() {


    $(".datepickerWeekLockDays").datepicker({


      showWeek: true,


      firstDay: 1,





      beforeShowDay: function (day) {


        var day = day.getDay();


        if (day == 0 || day == 2 || day == 3 || day == 4 || day == 5 || day == 6) {


          return [false, "somecssclass"]


        } else {


          return [true, "someothercssclass"]


        }


      }


    });


  } );


