@php

@endphp

@component('mail::message')

# HOLA!

<div><span style="color:black; font-size:12px">Te estamos notificando por nuevos informes de calidad para <b>CONTROL DE HUMEDAD EN SECADO NUECES</b></span></div><br>



<div style="margin-top: 10px; font-size:12px">
    <div><span style="color:black"><b>EXPORTADOR:</b></span></div>
    <div><span style="color:black">{{ $controles->exportadora }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>PRODUCTOR:</b></span></div>
    <div><span style="color:black">{{ $controles->productor }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>CAMPO:</b></span></div>
    <div><span style="color:black">{{ $controles->campo }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>CSG:</b></span></div>
    <div><span style="color:black">{{ $controles->csg }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>FECHA INICIO:</b></span></div>
    <div><span style="color:black">{{ $controles->fecha_inicio->format('d-m-Y') }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>FECHA TERMINO:</b></span></div>
    <div><span style="color:black">@if($controles->fecha_termino != "") {{ $controles->fecha_termino->format('d-m-Y') }} @endif</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>SECADOR:</b></span></div>
    <div><span style="color:black">{{ $controles->secador }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>TIPO SECADOR:</b></span></div>
    <div><span style="color:black">{{ $controles->tipo_secador }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>PLANTA</b></span></div>
    <div><span style="color:black">{{ $controles->planta }}</span></div>
</div>




<div style="margin-top: 17px">
    <div><span style="color:black; font-size:12px">Puedes visualizar tu informe aprentando en el siguiente botón</span></div>
    @component('mail::button', ['url' => $urlInformes.'/SecadoNueces/ControlHumedad/InformeWeb/'.$controles->url ])
    <span style="font-size: 12px"><b>VER INFORME</b></span>
    @endcomponent
</div>





<div style="text-align: center">
    <div><span style="font-size:10px">Para mayor seguridad en la recepción de esta información no olvide agregar a su lista de contactos a monfrut@qcmanager.cl</span></div>
    <div><span style="font-size:10px">Este es un mensaje automático, favor no responder</span></div>
 </div>
@endcomponent

