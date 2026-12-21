<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Admin CCB</title>
    <style>
        table {
            /* table-layout: fixed;*/
            width: 740px;
            padding: 0;
            border-collapse: collapse;
            border-spacing: 0;
            margin-bottom: 10px;
        }

        table,
        td,
        th {
            border: 1px solid #595959;
            font-size: 10px;
            font-family: "Arial", Helvetica, sans-serif;
            position: relative;
            padding: 0;
            border: none;
        }

        td,
        th {
            padding: 3px 5px;
            /* width: 20px;*/
            height: 25px;
            vertical-align: top;
            border: none;
            /*word-wrap: break-word;*/
        }

        /*       th {
            background: #2b2929;
            color: #fff;
        } */
        th {
            padding: 2px;
            text-align: center;
            vertical-align: middle;
        }

        th:first-child {
            border-radius: 8px 0 0 8px;
        }

        th:last-child {
            border-radius: 0 8px 8px 0;
        }

        td.primeracol {
            width: 100px;
        }

        td.segundacol {
            width: 340px;
        }

        .centrado {
            text-align: center;
        }

        .final {
            text-align: right;
        }

        .negrita {
            font-weight: bold;
        }

        .danger {
            color: red;
        }

        .reducido {
            vertical-align: top;
            padding: 0;
            margin: 0
        }

        .interline-small-title {
            line-height: 7px;
        }

        .interline-small {
            line-height: 7px;
            padding-bottom: 7px;
        }

        .interline-big {
            line-height: 20px;
        }

        .interline {
            line-height: 15px;
        }

        .interline2 {
            line-height: 20px;
        }

        .interline-porteador {
            line-height: 40px;
        }

        .xsmalltext {
            font-size: 7px;
            display: block;
            padding: 0;
        }

        .smalltext {
            font-size: 9px;
            display: block;
        }

        .midtext {
            font-size: 12px;
            display: block;
            padding: 0;
        }

        .bigtext2 {
            font-size: 25px;
            font-weight: bold;
            display: block;
            padding: 0;
        }

        .bigtext {
            font-size: 14px;
            font-weight: bold;
            display: block;
            padding: 0;
        }

        .even {
            background: #fbf8f0;
        }

        .odd {
            background: #fefcf9;
        }

        .logo-ocana {
            width: 65px;
            margin: 3px;
            margin-left: 50px
        }

        .logo-ocana2 {
            width: 100px;
            margin: 8px;
            margin-left: 140px
        }

        span,
        p,
        {
        padding: 0;
        }

        .bigtext1 {
            font-size: 14px;
            font-weight: bold;
            display: block;
            padding: 0;
            line-height: 15px;
            overflow-wrap: break-word;
            width: 355px;
            word-wrap: break-word;
            /*text-overflow: clip;*/
        }

        .tabla-titulo {
            font-family: Arial, Helvetica, sans-serif;
            margin-top: 10px;
        }

        .tdlogo {
            width: 200px;
            padding-bottom: 0;
        }

        .tdtitulop {
            width: 400px;
            padding-bottom: 0;
            text-align: center;
        }

        .tdmonto {
            width: 100px;
            padding-bottom: 0;
        }

        .logo {
            width: 130px;
            padding: 0 0 0 10px;
        }

        .titulo1 {
            width: 400px;
            font-size: 16px;
            padding: 0;
            padding-left: 5px;
            font-weight: bold;
        }

        .tfecha {
            width: 376px;
            text-align: center;
            margin: 0 auto;
            font-size: 10px;
        }

        .tdia {
            width: 72px;
            background: darkblue;
            color: #fff;
            float: left;
            padding: 3px 0px;
            border-radius: 8px;
        }

        .tmes {
            width: 52px;
            background: darkblue;
            color: #fff;
            float: left;
            padding: 3px 0px;
            border-radius: 8px;
            margin-left: 5px;
        }

        .tanio {
            width: 82px;
            background: darkblue;
            color: #fff;
            float: left;
            padding: 3px 0px;
            border-radius: 8px;
            margin-left: 5px;
        }

        .fecha {
            width: 376px;
            text-align: center;
            margin: 0 auto;
            font-size: 10px;
        }

        .dia {
            width: 50px;
            border: 1px solid darkblue;
            border-radius: 8px;
            padding: 3px 0px;
            float: left;
        }

        .mes {
            width: 50px;
            border: 1px solid darkblue;
            border-radius: 8px;
            padding: 3px 0px;
            float: left;
            margin-left: 5px;
        }

        .anio {
            width: 60px;
            border: 1px solid darkblue;
            border-radius: 8px;
            padding: 3px 0px;
            float: left;
            margin-left: 5px;
        }

        .monto {
            width: 149px;
            text-align: center;
            margin: 0 auto;
        }

        .monedadesc {
            width: 50px;
            border: 1px solid darkblue;
            border-radius: 8px;
            padding: 3px 0px;
            float: left;
        }

        .monedamonto {
            width: 90px;
            border: 1px solid darkblue;
            border-radius: 8px;
            padding: 3px 0px;
            float: left;
            margin-left: 5px;
        }

        .nrocomprobante {
            width: 149px;
            padding: 3px 0px;
            text-align: center;
            font-weight: bold;
            color: red;
        }

        .tt1 {
            width: 40px;
            border-radius: 8px;
            padding: 3px 0px;
            float: left;
            margin-left: 5px;
            font-weight: bold;
        }

        .tt2 {
            width: 50px;
            border-radius: 8px;
            padding: 3px 0px;
            float: left;
            margin-left: 5px;
            font-weight: bold;
            text-align: left;
        }

        .tt3 {
            width: 80px;
            border-radius: 8px;
            padding: 3px 0px;
            float: left;
            margin-left: 5px;
            font-weight: bold;
            text-align: right;
        }

        .valor {
            width: 80px;
            border-radius: 8px;
            padding: 3px 0px;
            float: left;
            margin-left: 5px;
            text-align: left;
        }

        .valor2 {
            width: 280px;
            border-radius: 8px;
            padding: 3px 0px;
            float: left;
            margin-left: 5px;
            text-align: left;
        }

        .tfecha span {
            display: block;
            margin-bottom: 1px;
        }

        .tt4 {
            width: 700px;
            background: rgb(111, 111, 117);
            color: #fff;
            float: left;
            padding: 3px 0px;
            border-radius: 8px;
            margin-left: 5px;
        }

        .columna-numero {
            width: 40px;
        }

        .columna-crt {
            width: 50px;
        }

        .columna-remitente {
            width: 180px;
        }

        .columna-destinatario {
            width: 180px;
        }

        .columna-fecha {
            width: 80px;
        }

        .columna-responsable {
            width: 80px;
        }

        .columna-estado {
            width: 60px;
        }
    </style>
</head>

<body>
    <table class="tabla-titulo">
        <tr>
            <td class="tdlogo">
                {{-- <img src='https://sistema.transocana.com/img/Logo-Transportes-Ocaña-1-768x322.png' alt="" class="logo"> --}}
            </td>
            <td class="tdtitulop">
                <div class="titulo1">
                    {{-- Liquidación de Cuentas por Cobrar --}}
                </div>
                {{-- <div class="tfecha">

                    <SPAN class="tt3">DE CRT</SPAN>
                    <span class="valor">10990</span>
                    <SPan class="tt1">A CRT</SPan>
                    <span class="valor">11000</span>
                    <span style="clear:both"></span>
                </div> --}}
                {{--  <div class="fecha">
                    <span class="tt3">DE FECHA</span>
                    <span class="valor"></span>
                    <span class="tt2">A FECHA</span>
                    <span class="valor"></span>
                    <span style="clear:both"></span>

                </div> --}}
                {{-- <div class="tfecha">
                    <span class="tt3">REMITENTE</span>
                    <span class="valor2">IMPORTADORA PACIFIC COLOR S.A.</span>

                    <span style="clear:both"></span>

                </div>
                <div class="tfecha">
                    <span class="tt3">DESTINATARIO</span>
                    <span class="valor2">FINNING BOLIVIA S.A. FINNING</span>

                    <span style="clear:both"></span>

                </div> --}}
            </td>
            <td class="tdmonto">
                {{-- <div class="monto">
                    <span class="monedadesc">Bs.</span>
                    <span class="monedamonto">1234</span>
                    <span style="clear:both"></span>
                </div>
                <div class="monto" style="margin-top:2px;">
                    <span class="monedadesc">$us.</span>
                    <span class="monedamonto">1234</span>
                    <span style="clear:both"></span>
                </div>
                <div class="nrocomprobante" style="margin-top:2px;">
                    N° 2535
                </div> --}}
            </td>
        </tr>
    </table>

    <table>
        <tr>
            <td class="tdlogo"><img src='https://sistema.transocana.com/img/Logo-Transportes-Ocaña-1-768x322.png'
                    alt="" class="logo"></td>
            <td style="background-color:white;" class="tdtitulop">
                <div class="titulo1">
                    Registro de diezmos por nota
                </div>
            </td>
            <td style="background-color:white;" class="tdmonto">
                <div style="font-size:8.5px; text-align:right; line-height:9px;">
                    <br>
                    Fecha : {{ $fechaActual }}
                    <br>
                    Hora : {{ $horaActual }}
                    <br>
                    Usuario : {{ $nusr }}
                </div>
            </td>
        </tr>
    </table>
    <table style="font-size:9px; padding:5px 9px;">
        <tr>
            <td style=" background-color:white; width:340px; text-align:left">
                Nro trans.: {{ $nroliq }}
            </td>
            <td style=" background-color:white; width:200px; text-align:left">
                Fecha: {{ $fecha }}
            </td>
        </tr>
        <tr>
            <td style=" background-color:white; width:340px; text-align:left">
                Contacto: {{ $cliente }}
            </td>
            <td style=" background-color:white; width:200px; text-align:left">
            </td>
        </tr>
        <tr>
            <td style=" background-color:white; width:340px; text-align:left">
                Cobrador: {{ $usuario }}
            </td>
            <td style=" background-color:white; width:200px; text-align:left">
                Glosa: {{ $glosa }}
            </td>
        </tr>
    </table>

    @if ($diezmos->count() > 0)
        <table>
            <thead>
                <tr>
                    <td style="border-bottom: 1px solid #666;background-color:white; width:50px; text-align:center">Item
                    </td>
                    <td style="border-bottom: 1px solid #666;background-color:white; width:70px; text-align:center">
                        No. </td>
                    <td style="border-bottom: 1px solid #666;background-color:white; width:210px; text-align:center">
                        Nombres</td>
                    <td style="border-bottom: 1px solid #666;background-color:white; width:70px; text-align:center">
                        Mes</td>
                    <td style="border-bottom: 1px solid #666;background-color:white; width:70px; text-align:center">A
                        Nro Dom.</td>

                    <td style="border-bottom: 1px solid #666;background-color:white; width:70px; text-align:center">
                        Importe</td>

                </tr>
            </thead>
            <tbody>
                @php
                    $totalS = 0;
                @endphp
                @foreach ($diezmos as $item)
                    <tr>
                        <td style=" color:#333; background-color:white; width:50px; text-align:center">
                            {{ $loop->index + 1 }}
                        </td>
                        <td style=" color:#333; background-color:white; width:70px; text-align:center">
                            {{ $item->codmbro }}
                        </td>
                        <td style=" color:#333; background-color:white; width:210px; text-align:left">
                            {{ $item->mdMieNmie }}
                        </td>
                        <td style=" color:#333; background-color:white; width:70px; text-align:center">
                            {{ $item->mes }}
                        </td>
                        <td style=" color:#333; background-color:white; width:70px; text-align:center">
                            {{ $item->nrodom }}
                        </td>

                        <td style=" color:#333; background-color:white; width:70px; text-align:center">
                            {{ $item->importe }}
                        </td>
                      {{--   <td style=" color:#333; background-color:white; width:70px; text-align:center">
                            {{ $item->mcdliqcxcimporte }}
                        </td> --}}
                    </tr>
                    @php
                        $totalS = $totalS + $item->importe;
                    @endphp
                @endforeach
            </tbody>
        </table><br>
        <table style="font-size:8px; padding:5px 9px;">

            <tr>

                <td style="background-color:white; width:470px; text-align:right">
                    Importe de liq. :
                </td>

                <td style="border-top: 1px solid #666; background-color:white; width:70px; text-align:center">
                    {{ $totalS }}
                </td>

            </tr>

            <tr>
                <td style=" background-color:white; width:470px; text-align: right">
                    Intereses:
                </td>

                <td style=" background-color:white; width:70px; text-align:center">
                    0.00
                </td>

            </tr>

            <tr>
                <td style=" background-color:white; width:470px; text-align: right">
                    Cargos:
                </td>

                <td style=" background-color:white; width:70px; text-align:center">
                    0.00
                </td>

            </tr>

            <tr>
                <td style=" background-color:white; width:470px; text-align: right">
                    Importe total:
                </td>

                <td style="border-top: 1px solid #666;  background-color:white; width:70px; text-align:center">
                    {{ $totalS }}
                </td>

            </tr>


        </table>

        <table style="font-size:8px; padding:0px 0px;width: 600px;">
            <tr>
                <td style=" color:#333; background-color:white; width:50px; text-align:center">

                </td>
            </tr>
            <tr>
                <td style=" color:#333; background-color:white; width:50px; text-align:center">

                </td>
            </tr>
            <tr>
                <td style="color:#333; background-color:white; width:50px; text-align:center">

                </td>

            </tr>
            <tr>
                <td style=" color:#333; background-color:white; width:40px; text-align:center">

                </td>
                <td
                    style="border-top: 1px solid #666; color:#333; background-color:white; width:100px; text-align:center">
                    {{ $usuario }}
                </td>
                <td style=" color:#333; background-color:white; width:40px; text-align:center">

                </td>
                <td
                    style="border-top: 1px solid #666; color:#333; background-color:white; width:100px; text-align:center">
                    {{ $cliente }}
                </td>

            </tr>
        </table>
        {{-- <div class="d-flex justify-content-center">
            {!! $items->appends(request()->input())->links() !!}
        </div> --}}
    @else
        <h4 class="text-gray">No se encontraron elementos</h4>
    @endif
</body>

</html>
