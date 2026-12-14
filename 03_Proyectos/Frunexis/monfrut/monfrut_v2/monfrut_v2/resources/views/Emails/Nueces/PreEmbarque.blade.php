@php


@endphp

@component('mail::message')
# Hola!

<div><span style="color:black; font-size: 14px">Te estamos notificando por nuevos informes de <b>PRE EMBARQUES</b> correspondientes a <b>{{ Str::title($preEmbarques->especie) }}</b></span></div><br>



<div style="margin-top: 10px; font-size: 12px">
    <div><span style="color:black"><b>Exportador:</b></span></div>
    <div><span style="color:black">{{ $preEmbarques->exportadora }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>N° Orden:</b></span></div>
    <div><span style="color:black">{{ $preEmbarques->orden }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>N° Contenedor:</b></span></div>
    <div><span style="color:black">{{ $preEmbarques->contenedor }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>Variedad:</b></span></div>
    <div><span style="color:black">{{ $preEmbarques->variedad }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>Nave:</b></span></div>
    <div><span style="color:black">{{ $preEmbarques->nave }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>Fecha Despacho:</b></span></div>
    <div><span style="color:black">{{ $fechaDespacho }}</span></div>
</div>



<div style="margin-top: 17px; font-size: 14px">
    <div><span style="color:black">Puedes visualizar tu informe aprentando en el siguiente botón</span></div>
    @component('mail::button', ['url' => $urlInformes.'/Nueces/PreEmbarques/Informe/'.$preEmbarques->url.'/'.$muestraFirst->id.'/'.$preEmbarques->id ])
    <span style="font-size: 11px"><b>VER INFORME</b></span>
    @endcomponent
</div>









<div style="text-align: center">
    <div><span style="font-size:10px">Para mayor seguridad en la recepción de esta información no olvide agregar a su lista de contactos a monfrut@qcmanager.cl</span></div>
    <div><span style="font-size:10px">Este es un mensaje automático, favor no responder</span></div>
 </div>
@endcomponent

