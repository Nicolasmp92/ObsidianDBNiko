@php


@endphp

@component('mail::message')
# Hola!

<div><span style="color:black; font-size: 14px">Te estamos notificando por nuevos informes de <b>RECEPCION</b> de calidad correspondientes a <b>{{ Str::upper($recepciones->especie) }}</b></span></div><br>



<div style="margin-top: 10px; font-size: 12px">
    <div><span style="color:black"><b>Exportador:</b></span></div>
    <div><span style="color:black">{{ $recepciones->exportadora}}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>Productor:</b></span></div>
    <div><span style="color:black">{{ $recepciones->productor }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>Variedad:</b></span></div>
    <div><span style="color:black">{{ $recepciones->variedad }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>N° Bins:</b></span></div>
    <div><span style="color:black">{{ $recepciones->bins }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>Pre Frío:</b></span></div>
    <div><span style="color:black">{{ $recepciones->prefrio }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>Hidrocooler</b></span></div>
    <div><span style="color:black">{{ $recepciones->hidrocooler }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>Planta:</b></span></div>
    <div><span style="color:black">{{ $recepciones->planta }}</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>Nota Calidad:</b></span></div>
    <div><span style="color:black">@if($muestraFisrt->nota_calidad != "") <b>{{ $muestraFisrt->nota_calidad }}</b> @endif</span></div>
    <div style="margin-top: 10px"><span style="color:black"><b>Nota Condición:</b></span></div>
    <div><span style="color:black">@if($muestraFisrt->nota_condicion != "") <b>{{ $muestraFisrt->nota_condicion }}</b> @endif</span></div>
</div>





<div style="margin-top: 17px; font-size: 14px">
    <div><span style="color:black">Puedes visualizar tu informe aprentando en el siguiente botón</span></div>
    @component('mail::button', ['url' => $urlInformes.'/Dagen/Recepciones/Informe/'.$recepciones->id.'/'.'1' ])
        <span style="font-size: 11px"><b>VER INFORME</b></span>
    @endcomponent
</div>





<div style="text-align: center">
    <div><span style="font-size:10px">Para mayor seguridad en la recepción de esta información no olvide agregar a su lista de contactos a monfrut@qcmanager.cl</span></div>
    <div><span style="font-size:10px">Este es un mensaje automático, favor no responder</span></div>
 </div>
@endcomponent

