@php

@endphp

@component('mail::message')

# HOLA!

<div><span style="color:black; font-size:12px">Te estamos notificando por nuevos informes de <b>PROCESOS</b> de calidad correspondientes a <b>{{ $procesos->especie }}</b></span></div><br>



<div style="margin-top: 10px; font-size:12px">
    <div><span style="color:black"><b>EXPORTADOR:</b></span></div>
    <div><span style="color:black">{{ $procesos->exportadora }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>PRODUCTOR:</b></span></div>
    <div><span style="color:black">{{ $procesos->productor }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>CAMPO:</b></span></div>
    <div><span style="color:black">{{ $procesos->campo }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>CSG:</b></span></div>
    <div><span style="color:black">{{ $procesos->csg }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>FECHA PROCESO:</b></span></div>
    <div><span style="color:black">{{ $procesos->fecha_proceso->format('d-m-Y') }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>PLANTA</b></span></div>
    <div><span style="color:black">{{ $procesos->planta }}</span></div>
    @foreach ($embalajes as $item)
        <div style="margin-top:8px"><span style="color:black;">EMBALAJE:</span> <span style="margin-left:5px; color:black"><b>{{ $item->embalaje }}</b></span></div>
        <div><span style="color:black">QC SCORE:</span> <span style="margin-left:5px; color:black"><b>{{ $item->nota_calidad }} - {{ $item->nota_condicion }}</b></span></div>
    @endforeach
</div>




<div style="margin-top: 17px">
    <div><span style="color:black; font-size:12px">Puedes visualizar tu informe aprentando en el siguiente botón</span></div>
    @component('mail::button', ['url' => $urlInformes.'/Manzanas/Procesos/InformeWeb/'.$procesos->id.'/'.'1' ])
    <span style="font-size: 12px"><b>VER INFORME</b></span>
    @endcomponent
</div>





<div style="text-align: center">
    <div><span style="font-size:10px">Para mayor seguridad en la recepción de esta información no olvide agregar a su lista de contactos a monfrut@qcmanager.cl</span></div>
    <div><span style="font-size:10px">Este es un mensaje automático, favor no responder</span></div>
 </div>
@endcomponent

