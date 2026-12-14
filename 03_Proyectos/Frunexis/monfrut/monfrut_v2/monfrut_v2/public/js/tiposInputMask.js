/*Rut*/
var rutEmpresa = document.getElementById("rut_empresa");
var inputRutEmpresa = new Inputmask({
    mask: '9{1,2}.9{3}.9{3}-(K|k|9)',
    numericInput: true,
    casing: 'upper',
    positionCaretOnClick: 'none'
});
inputRutEmpresa.mask(rutEmpresa);

/*Rut Persona*/
var rutPersona = document.getElementById("rut_persona");
var inputRutPersona = new Inputmask({
    mask: '9{1,2}.9{3}.9{3}-(K|k|9)',
    numericInput: true,
    casing: 'upper',
    positionCaretOnClick: 'none'
});
inputRutPersona.mask(rutPersona);


/*fecha*/
var fecha = document.getElementById("fecha");
var inputFecha = new Inputmask("99-99-9999");
inputFecha.mask(fecha);


