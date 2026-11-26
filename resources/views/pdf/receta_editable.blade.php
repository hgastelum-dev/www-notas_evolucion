<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title>Receta Médica</title>

    <style>
        @page { margin: {{ (int) ($margenTop ?? 200) }}px 49px 60px 49px; }
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 16px;
            margin: 0;
        }
        .campo-cab { position: absolute; white-space: nowrap; font-size: 19px; }
        .rx { margin-top: 20px; font-weight: bold; font-size: 56px; }
        .contenido-editable p { margin: 6px 0; }
        .contenido-editable ul,
        .contenido-editable ol { margin: 4px 0 10px 24px; }
    </style>
  </head>
  <body>

    @php
      $mLat = 49;                         
      $mTop = (int) ($margenTop ?? 200);  
      $pac  = $cita->getPaciente;
      $nombreCompleto = trim(($pac->nombre_s ?? '') . ' ' . ($pac->apellido_paterno ?? '') . ' ' . ($pac->apellido_materno ?? ''));
      $tamNombre = mb_strlen($nombreCompleto) > 36 ? 15 : 19;
      $p = fn($campo) => 'left:' . ($pos[$campo]['x'] - $mLat) . 'px; top:' . ($pos[$campo]['y'] - $mTop) . 'px;';
    @endphp

    <div class="campo-cab" style="{{ $p('nombre') }} font-size: {{ $tamNombre }}px;"><b><i>{{ $nombreCompleto }}</i></b></div>
    <div class="campo-cab" style="{{ $p('fecha_nac') }}">{{ \Carbon\Carbon::parse($pac->fecha_nacimiento)->format('d/M/y') ?? '' }}</div>
    <div class="campo-cab" style="{{ $p('edad') }}">
      @if(!empty($pac->fecha_nacimiento))
        {{ \Carbon\Carbon::parse($pac->fecha_nacimiento)->age }} años
      @endif
    </div>
    <div class="campo-cab" style="{{ $p('fecha_cita') }}"><i>{{ \Carbon\Carbon::parse($cita->fecha)->format('d/M/y') }}</i></div>
    
    <div style="height: 72px;"></div>

    <div class="rx">Rx</div>

    <div class="contenido-editable">
      {!! $contenidoHtml !!}
    </div>

  </body>
</html>