@php

@endphp

@component('mail::message')

# Hola!

<div><span style="color:black; font-size:14px">Te estamos notificando por nuevos informes de <b>PROCESOS DE ENSACADO</b> de calidad correspondientes a <b>NUECES</b></span></div><br>



<div style="margin-top: 10px; font-size:12px">
    <div><span style="color:black"><b>N° Proceso:</b></span></div>
    <div><span style="color:black">{{ $procesos->proceso}}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>Exportador:</b></span></div>
    <div><span style="color:black">{{ $procesos->exportadora }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>Productor:</b></span></div>
    <div><span style="color:black">{{ $procesos->productor }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>Campo:</b></span></div>
    <div><span style="color:black">{{ $procesos->campo }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>CSG:</b></span></div>
    <div><span style="color:black">{{ $procesos->csg }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>Variedad:</b></span></div>
    <div><span style="color:black">{{ $procesos->variedad }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>Planta:</b></span></div>
    <div><span style="color:black">{{ $procesos->planta }}</span></div>
    @foreach ($embalajes as $item)
        <div style="margin-top:8px"><span style="color:black;">EMBALAJE:</span> <span style="margin-left:5px; color:black"><b>{{ $item->embalaje }}</b></span></div>
        <div><span style="color:black">QC SCORE:</span> <span style="margin-left:5px; color:black"><b>{{ $item->nota_muestra }}</b></span></div>
    @endforeach
</div>




<div style="margin-top: 17px">
    <div><span style="color:black; font-size:14px">Puedes visualizar tu informe aprentando en el siguiente botón</span></div>
    @component('mail::button', ['url' => $urlInformes.'/Nueces/Ensacado/InformeWeb/'.$procesos->url.'/'.'1' ])
    <span style="font-size: 11px"><b>VER INFORME</b></span>
    @endcomponent
</div>





<div style="text-align: center">
    <div><span style="font-size:10px">Para mayor seguridad en la recepción de esta información no olvide agregar a su lista de contactos a monfrut@qcmanager.cl</span></div>
    <div><span style="font-size:10px">Este es un mensaje automático, favor no responder</span></div>
 </div>
@endcomponent

