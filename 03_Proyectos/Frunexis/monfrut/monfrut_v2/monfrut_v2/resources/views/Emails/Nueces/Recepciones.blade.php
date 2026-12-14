@php


@endphp

@component('mail::message')
# Hola!

<div><span style="color:black; font-size: 14px">Te estamos notificando por nuevos informes de <b>RECEPCION</b> de calidad correspondientes a <b>{{ Str::title($recepciones->Especie->nombre) }}</b></span></div><br>



<div style="margin-top: 10px; font-size: 12px">
    <div><span style="color:black"><b>Exportador:</b></span></div>
    <div><span style="color:black">{{ $recepciones->exportadora }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>Productor:</b></span></div>
    <div><span style="color:black">{{ $recepciones->productor }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>Campo:</b></span></div>
    <div><span style="color:black">{{ $recepciones->campo }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>CSG:</b></span></div>
    <div><span style="color:black">{{ $recepciones->csg }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>Variedad:</b></span></div>
    <div><span style="color:black">{{ $recepciones->variedad }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>Humedad:</b></span></div>
    <div><span style="color:black">{{ $muestraFisrt->humedad_1 }}</span></div>
    @if ($muestraFisrt->humedad_2 != "")
        <div style="margin-top: 10px"><span style="color:black"><b>Humedad 2:</b></span></div>
        <div><span style="color:black">{{ $muestraFisrt->humedad_2 }}</span></div>
    @endif
    <div style="margin-top: 10px"><span style="color:black"><b>Rendimiento Semilla (%):</b></span></div>
    <div><span style="color:black">{{ $muestraFisrt->rendimiento_porcent }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>Calificaciones:</b></span></div>
    <div><span style="color:black"><b style="font-size: 14px">{{ $muestraFisrt->nota_externos }}</b> - <b style="font-size: 14px">{{ $muestraFisrt->nota_internos }}</b></span></div>
</div>



<div style="margin-top: 17px; font-size: 14px">
    <div><span style="color:black">Puedes visualizar tu informe aprentando en el siguiente botón</span></div>
    @component('mail::button', ['url' => $urlInformes.'/Nueces/Recepciones/Informe/'.$recepciones->url.'/'.'1' ])
    <span style="font-size: 11px"><b>VER INFORME</b></span>
    @endcomponent
</div>









<div style="text-align: center">
    <div><span style="font-size:10px">Para mayor seguridad en la recepción de esta información no olvide agregar a su lista de contactos a monfrut@qcmanager.cl</span></div>
    <div><span style="font-size:10px">Este es un mensaje automático, favor no responder</span></div>
 </div>
@endcomponent

