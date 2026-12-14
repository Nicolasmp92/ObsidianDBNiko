@component('mail::message')

# Hola, {{ $name }}!



<div><span style="color:black; font-size: 12px">Hemos creado o modificado tus datos de acceso a nuestra plataforma <b>QC MANAGER</b>.</span></div><br>



<div style="margin-top: 10px; font-size: 12px">
    <div><span style="color:black"><b>EMAIL:</b></span></div>
    <div><span style="color:black">{{ $email }}</span></div>
    <div style="margin-top: 16px"><span style="color:black;"><b>CONTRASEÑA:</b></span></div>
    <div><span style="color:black;">{{ $password }}</span> <span style="margin-left: 10px; color:black"></span></div>
    <div style="margin-top: 16px"><span style="color:black;"><b>ROL:</b></span></div>
    <div><span style="color:black;">{{ $rol }}</span> <span style="margin-left: 10px; color:black"></span></div>
</div>





<div style="margin-top: 17px">
    <div><span style="color:black; font-size: 12px">Te invitamos a visitar nuestra plataforma haciendo click a continuación</span></div>
    @component('mail::button', ['url' => $urlLogin])
    <span><b style="font-size: 12px">QC MANAGER</b></span>
    @endcomponent
</div>






<div style="text-align: center">
    <div><span style="font-size:10px">Para mayor seguridad en la recepción de esta información no olvide agregar a su lista de contactos a contacto@qcmanager.cl</span></div>
    <div><span style="font-size:10px">Este es un mensaje automático, favor no responder</span></div>
</div>
@endcomponent

