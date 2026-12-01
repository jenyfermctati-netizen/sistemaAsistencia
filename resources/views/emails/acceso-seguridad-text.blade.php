{!! $marca !!} - {!! $submarca !!}
@if(!empty($empresaNombre))Organización: {!! $empresaNombre !!}
@endif
========================================

{!! $titulo !!}

{!! $saludo !!}

@foreach($introduccion as $parrafo)
{!! $parrafo !!}

@endforeach
@if(!empty($detalles))
Detalles:
@foreach($detalles as $campo => $valor)
- {!! $campo !!}: {!! $valor !!}
@endforeach

@endif
{!! $textoBoton !!}:
{!! $url !!}

@if(!empty($requisitos))
{!! $requisitos !!}

@endif
@if(!empty($avisoSeguridad))
Aviso de seguridad: {!! $avisoSeguridad !!}

@endif
----------------------------------------
Correo automático de {!! $marca !!} · {!! $submarca !!}.
