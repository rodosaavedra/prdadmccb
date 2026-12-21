<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Comprobantes | Transportes Ocaña</title>
    {{--<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">--}}
    <style>
        @font-face {
            font-family: 'Bebas Neue';
            src: url('https://sistema.transocana.com/fonts/BebasNeue.ttf') format('opentype');/*../../..*/
            font-style: normal;
            font-weight: 400;
        }

        .col-1st { width: 140px; }

        .wrapper { border:1px solid #555; background:#ffffff url("https://sistema.transocana.com/img/marcaaguacomprobante.jpg") no-repeat; background-position:center center; background-size: 600px; }
        .tabla-titulo { font-family:Arial, Helvetica, sans-serif; margin-top:10px; }
        .tdlogo { width:240px; padding-bottom:0; }
        .tdtitulop { width:310px; padding-bottom:0; text-align:center; }
        .tdmonto { width:160px; padding-bottom:0; }
        .logo { width:230px; padding:0 0 0 10px; }
        .titulo1 { font-size:20px; padding:0; font-weight:bold; }
        .tfecha { width:176px; text-align: center; margin:0 auto; font-size:10px; font-weight:bold; }
        .tdia { width:52px; background:darkblue; color:#fff; float:left; padding:3px 0px; border-radius:8px;  }
        .tmes { width:52px; background:darkblue; color:#fff; float:left; padding:3px 0px; border-radius:8px; margin-left:5px;  }
        .tanio{ width:62px; background:darkblue; color:#fff; float:left; padding:3px 0px; border-radius:8px; margin-left:5px;  }
        .fecha { width:176px; text-align: center; margin:0 auto; }
        .dia { width:50px; border:1px solid darkblue; border-radius:8px; padding:3px 0px; float:left; }
        .mes { width:50px; border:1px solid darkblue; border-radius:8px; padding:3px 0px; float:left; margin-left:5px; }
        .anio{ width:60px; border:1px solid darkblue; border-radius:8px; padding:3px 0px; float:left; margin-left:5px; }
        .monto { width:149px; text-align: center; margin:0 auto; }
        .monedadesc { width:50px; border:1px solid darkblue; border-radius:8px; padding:3px 0px; float:left; }
        .monedamonto { width:90px; border:1px solid darkblue; border-radius:8px; padding:3px 0px; float:left; margin-left:5px; }
        .nrocomprobante { width:149px; padding:3px 0px; text-align: center; font-weight: bold; color:red; }

        .tabla-contenido { font-family:Arial, Helvetica, sans-serif; font-size:15px;  }
        .tabla-contenido th, .tabla-contenido td { text-align: left; padding-left:15px; }
        .tabla-contenido td { padding-top:2px; padding-bottom:2px; }
        .desctitulo { width:145px; vertical-align: middle; }
        .descripcion { width:525px; padding:7px 0 4px 10px; border-radius: 8px; font-size:18px; border:1px groove #eeeeee; }

        .tipo { width:389px; }
        .checktipo { width:15px; padding:3px 2px; border-radius: 8px; font-size:15px; border:1px groove #eeeeee; float:left; }
        .checkdesc { width:65px; padding:3px 0 2px 5px; font-size:15px; float:left; }

        .tabla-pie { font-family:Arial, Helvetica, sans-serif; font-size:13px; margin:40px auto 0; }
        .piefirma { border-top:1px dotted #555555; }
        .pienombre1 { width:200px; word-wrap: break-word; }
        .piespacio  { width:80px; }
        .pienombre2 { width:200px; word-wrap: break-word; }

    </style>
    <script src="https://code.jquery.com/jquery-1.12.4.js"></script>
    {{--<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>--}}
</head>
<body>
<div class="wrapper">
    <table class="tabla-titulo">
        <tr>
            <td class="tdlogo">
                <img src='https://sistema.transocana.com/img/logocomprobante2.jpg' alt="" class="logo">
            </td>
            <td class="tdtitulop">
                <div class="titulo1">
                    COMPROBANTE DE {{$tipoComprobante}}
                </div>
                <div class="tfecha">
                    <span class="tdia">DÍA</span>
                    <span class="tmes">MES</span>
                    <span class="tanio">AÑO</span>
                    <span style="clear:both"></span>
                </div>
                <div class="fecha">
                    <span class="dia">{{date("d", strtotime($comprobante->Fecha))}}</span>
                    <span class="mes">{{date("m", strtotime($comprobante->Fecha))}}</span>
                    <span class="anio">{{date("Y", strtotime($comprobante->Fecha))}}</span>
                    <span style="clear:both"></span>
                </div>
            </td>
            <td class="tdmonto">
                <div class="monto">
                    <span class="monedadesc">Bs.</span>
                    <span class="monedamonto">{{$monedas->Sigla == "BOB" ? number_format($comprobante->Monto, 2, ",", ".") : "---"}}</span>
                    <span style="clear:both"></span>
                </div>
                <div class="monto" style="margin-top:2px;">
                    <span class="monedadesc">$us.</span>
                    <span class="monedamonto">{{$monedas->Sigla == "USD" ? number_format($comprobante->Monto, 2, ",", ".") : "---"}}</span>
                    <span style="clear:both"></span>
                </div>
                <div class="nrocomprobante" style="margin-top:2px;">
                    N° {{$comprobante->NumeroComprobante}}
                </div>
            </td>
        </tr>
    </table>
    <table class="tabla-contenido">
        <tr>
            <th class="desctitulo">He recibido de:</th>
            <td colspan="5">
                <div class="descripcion">
                    {{$comprobante->RecicbiDe}}
                </div>
            </td>
        </tr>
        <tr>
            <th class="desctitulo" style="vertical-align:initial; padding-top:13px">La suma de:</th>
            <td colspan="5">
                <div class="descripcion" style="height:52px;">
                    {{$literal}}
                </div>
            </td>
        </tr>
        <tr>
            <th class="desctitulo">Por concepto de:</th>
            <td colspan="5">
                <div class="descripcion">
                    {{$comprobante->PorConceptoDe}}
                </div>
            </td>
        </tr>
        <tr>
            <th class="desctitulo col-1st">Pagado en:</th>
            <td colspan="5">
                <div class="tipo">                    
                    <span class="checkdesc">Efectivo</span>
                    <span class="checktipo" style="text-align:center">{{$tipoPago == "EFECTIVO" ? "X" : "-" }}</span>
                    <span class="checkdesc">Cheque</span>
                    <span class="checktipo" style="text-align:center">{{$tipoPago == "CHEQUE" ? "X" : "-" }}</span>
                    <span class="checkdesc" style="width:90px;">Transacción</span>
                    <span class="checktipo" style="text-align:center">{{$tipoPago == "TRANSACCION" ? "X" : "-" }}</span>
                    <span class="checkdesc">Depósito</span>
                    <span class="checktipo" style="text-align:center">{{$tipoPago == "DEPOSITO" ? "X" : "-" }}</span>
                    <span style="clear:both"></span>
                </div>
            </td>
        </tr>
        <tr>
            <th class="desctitulo"></th>
            <td class="col-1st">
                @if(!empty($comprobante->NumeroBanco))
                    <div class="descripcion" style="width:100%;font-size:14px;font-weight:400;">
                        N° {{$comprobante->NumeroBanco}}
                    </div>
                @else
                    &nbsp;
                @endif
            </td>
            <th colspan="4">
                @if(!empty($comprobante->NombreBanco))
                    <div class="descripcion" style="width:100%;font-size:14px;font-weight:400;">
                        Banco: {{$comprobante->NombreBanco}}
                    </div>
                @else
                    &nbsp;
                @endif
            </th>
        </tr>
    </table>
    <table class="tabla-pie">
        <tr>
            <td class="pienombre1 piefirma" style="text-align:center;">Recibi Conforme</td>
            <td><span class="piespacio">&nbsp;</span></td>
            <td class="pienombre2 piefirma" style="text-align:center;">Entregue Conforme</td>
        </tr>
        <tr>
            <td class="pienombre1">Nombre:...........................................</td>
            <td><span class="piespacio">&nbsp;</span></td>
            <td class="pienombre2">Nombre:...........................................</td>
        </tr>
        <tr>
            <td class="pienombre1">C.I.:..................................................</td>
            <td><span class="piespacio">&nbsp;</span></td>
            <td class="pienombre2">C.I.:..................................................</td>
        </tr>
    </table>
</div>

<div class="wrapper" style="margin-top:80px;">
    <table class="tabla-titulo">
        <tr>
            <td class="tdlogo">
                <img src='https://sistema.transocana.com/img/logocomprobante2.jpg' alt="" class="logo">
            </td>
            <td class="tdtitulop">
                <div style="font-size:13px;font-weight:bold;">COPIA</div>
                <div class="titulo1" style="font-size:18px;">
                    COMPROBANTE DE {{$tipoComprobante}}
                </div>
                <div class="tfecha">
                    <span class="tdia">DÍA</span>
                    <span class="tmes">MES</span>
                    <span class="tanio">AÑO</span>
                    <span style="clear:both"></span>
                </div>
                <div class="fecha">
                    <span class="dia">{{date("d", strtotime($comprobante->Fecha))}}</span>
                    <span class="mes">{{date("m", strtotime($comprobante->Fecha))}}</span>
                    <span class="anio">{{date("Y", strtotime($comprobante->Fecha))}}</span>
                    <span style="clear:both"></span>
                </div>
            </td>
            <td class="tdmonto">
                <div class="monto">
                    <span class="monedadesc">Bs.</span>
                    <span class="monedamonto">{{$monedas->Sigla == "BOB" ? number_format($comprobante->Monto, 2, ",", ".") : "---"}}</span>
                    <span style="clear:both"></span>
                </div>
                <div class="monto" style="margin-top:2px;">
                    <span class="monedadesc">$us.</span>
                    <span class="monedamonto">{{$monedas->Sigla == "USD" ? number_format($comprobante->Monto, 2, ",", ".") : "---"}}</span>
                    <span style="clear:both"></span>
                </div>
                <div class="nrocomprobante" style="margin-top:2px;">
                    N° {{$comprobante->NumeroComprobante}}
                </div>
            </td>
        </tr>
    </table>
    <table class="tabla-contenido">
        <tr>
            <th class="desctitulo">He recibido de:</th>
            <td colspan="5">
                <div class="descripcion">
                    {{$comprobante->RecicbiDe}}
                </div>
            </td>
        </tr>
        <tr>
            <th class="desctitulo" style="vertical-align:initial; padding-top:13px">La suma de:</th>
            <td colspan="5">
                <div class="descripcion" style="height:52px;">
                    {{$literal}}
                </div>
            </td>
        </tr>
        <tr>
            <th class="desctitulo">Por concepto de:</th>
            <td colspan="5">
                <div class="descripcion">
                    {{$comprobante->PorConceptoDe}}
                </div>
            </td>
        </tr>
        <tr>
            <th class="desctitulo col-1st">Pagado en:</th>
            <td colspan="5">
                <div class="tipo">                    
                    <span class="checkdesc">Efectivo</span>
                    <span class="checktipo" style="text-align:center">{{$tipoPago == "EFECTIVO" ? "X" : "-" }}</span>
                    <span class="checkdesc">Cheque</span>
                    <span class="checktipo" style="text-align:center">{{$tipoPago == "CHEQUE" ? "X" : "-" }}</span>
                    <span class="checkdesc" style="width:90px;">Transacción</span>
                    <span class="checktipo" style="text-align:center">{{$tipoPago == "TRANSACCION" ? "X" : "-" }}</span>
                    <span class="checkdesc">Depósito</span>
                    <span class="checktipo" style="text-align:center">{{$tipoPago == "DEPOSITO" ? "X" : "-" }}</span>
                    <span style="clear:both"></span>
                </div>
            </td>
        </tr>
        <tr>
            <th class="desctitulo"></th>
            <td class="col-1st">
                @if(!empty($comprobante->NumeroBanco))
                    <div class="descripcion" style="width:100%;font-size:14px;font-weight:400;">
                        N° {{$comprobante->NumeroBanco}}
                    </div>
                @else
                    &nbsp;
                @endif
            </td>
            <th colspan="4">
                @if(!empty($comprobante->NombreBanco))
                    <div class="descripcion" style="width:100%;font-size:14px;font-weight:400;">
                        Banco: {{$comprobante->NombreBanco}}
                    </div>
                @else
                    &nbsp;
                @endif
            </th>
        </tr>
    </table>
    <table class="tabla-pie">
        <tr>
            <td class="pienombre1 piefirma" style="text-align:center;">Recibi Conforme</td>
            <td><span class="piespacio">&nbsp;</span></td>
            <td class="pienombre2 piefirma" style="text-align:center;">Entregue Conforme</td>
        </tr>
        <tr>
            <td class="pienombre1">Nombre:...........................................</td>
            <td><span class="piespacio">&nbsp;</span></td>
            <td class="pienombre2">Nombre:...........................................</td>
        </tr>
        <tr>
            <td class="pienombre1">C.I.:..................................................</td>
            <td><span class="piespacio">&nbsp;</span></td>
            <td class="pienombre2">C.I.:..................................................</td>
        </tr>
    </table>
</div>
</body>
</html>