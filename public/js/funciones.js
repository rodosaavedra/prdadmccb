$("div.proveedor").click(function() { obtieneDatosProveedor(); });
$("div.destinatariogf").click(function() { obtieneDatosDestinatario(); });
$("div.remitentegf").click(function() { obtieneDatosRemitente(); });
$("div.cliente1").click(function() { obtieneDatosCliente('1'); });
$("div.cliente2").click(function() { obtieneDatosCliente('2'); });
$("div.cliente3").click(function() { obtieneDatosCliente('3'); });

$("div.cliente4").click(function() { obtieneDatosCliente('4'); });
$("div.cliente5").click(function() { obtieneDatosCliente('5'); });

/* NUEVO INICIO */
$("div.empresa1").click(function() { obtieneDatosEmpresa(); });
$("div.camion1").click(function() { obtieneDatosCamion(); });
$("div.conductor1").click(function() { obtieneDatosConductor(); });
$("div.crtbuscar1").click(function() { obtieneDatosCRT1(); });
/* NUEVO FIN */

$("div.buscarlp1").click(function() { obtieneDatosLugarPais('1'); });
$("div.buscarlp2").click(function() { obtieneDatosLugarPais('2'); });
$("div.buscarlp3").click(function() { obtieneDatosLugarPais('3'); });

$("div.agencia").click(function() { obtieneDatosAgencia(); });

$("[name=EnviaRecibe]").change(function() {
    if($("[name=EnviaRecibe] option:selected").val() == 1)
        $("[name=Flete]").val(1);
    else $("[name=Flete]").val(2);
});
$("[name=Flete]").change(function() {
    if($("[name=Flete] option:selected").val() == 1)
        $("[name=EnviaRecibe]").val(1);
    else $("[name=EnviaRecibe]").val(2);
});

$('#Fecha, #PagoFecha, #FechaVencimiento').datepicker({
    prevText: 'Anterior',
    nextText: 'Siguiente',
    monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
    dayNamesMin: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sa'],
    dateFormat: 'yy-mm-dd',
    firstDay: 1,
    changeMonth: true,
    changeYear: true
});

$("[name*=FechaIni], [name*=FechaFin], [name*=Fecha1], [name*=Fecha2], [name*=Fecha3], [name*=Fecha4], [name*=Fecha5], [name*=Fechaa], [name*=Fechab], [name*=Fechac], [name*=Fechad], [name*=Fechae]").datepicker({
    prevText: 'Anterior',
    nextText: 'Siguiente',
    monthNamesShort: ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'],
    dayNamesMin: ['Do', 'Lu', 'Ma', 'Mi', 'Ju', 'Vi', 'Sa'],
    dateFormat: 'dd-mm-yy',
    firstDay: 1,
    changeMonth: true,
    changeYear: true
});

$("input.montogasto").on("blur", function () {
    sumaGastos();
});

$("input.notacobranza").on("blur", function () {
    sumaGastosContables();
    var literal = numeroALetras($("input[name=Total]").val(), {
        plural: 'DOLARES ESTADOUNIDENSES',
        singular: 'DOLAR ESTADOUNIDENSE',
        centPlural: '',//CENTAVOS
        centSingular: ''//CENTAVO
        });
    if(literal != "") {
        $("#literal").html(literal);
    }
});

$("select[name=IdMoneda]").change(function() {
    //alert($("select[name=IdMoneda] option:selected").text());
    var moneda = $("[name=IdMoneda] option:selected").text();
    var singularmoneda = "";
    var pluralmoneda = "";
    switch(moneda) {
        case "USD": singularmoneda = "DOLAR ESTADOUNIDENSE"; pluralmoneda = "DOLARES ESTADOUNIDENSES"; break;
        case "BOB": singularmoneda = "BOLIVIANO"; pluralmoneda = "BOLIVIANOS"; break;
        case "COP": singularmoneda = "PESO CHILENO"; pluralmoneda = "PESOS CHILENOS"; break;
    }
    $("#monedaTotal").html(moneda);
    var literal = numeroALetras($("input[name=Total]").val(), {
        plural: pluralmoneda,
        singular: singularmoneda,
        centPlural: '',//CENTAVOS
        centSingular: ''//CENTAVO
        });
    if(literal != "") {
        $("#literal").html(literal);
    }
});

/* (ActualFecha); */
sumaGastos();
ValidateLogistica();

$("select[name=IdMoneda]").change(function() {
    ActualizaMoneda('1', $("select[name=IdMoneda]").val());
});

$("select[name=IdMoneda2]").change(function() {
    ActualizaMoneda('2', $("select[name=IdMoneda2]").val());
});

function obtieneActualFecha() {
    var _token = $("input[name=_token]").val();

    $.ajax({
        type: "post",

        data: { _token: _token },
    }).done(function(res){

        var proveedor = JSON.parse(res);
        if(proveedor[0] != undefined) {
            $("input.Fecha1").val($("input[name=Fecha1]").datepicker("setDate", "0"));
        }
        else {
            $("input.Fecha1").val("");
        }
    });
}

function obtieneDatosProveedor() {
    var id = $("input.IdProvedorRemitente").val();
    var nombre = $("input.ProvedorRemitente").val();
    var _token = $("input[name=_token]").val();
    var urlDomain = window.location.pathname == '/logistica/create' ? '../proveedor/obtener' : '../../proveedor/obtener'; // '../proveedor/obtener'

    $.ajax({
        type: "post",
        url: urlDomain,
        data: { _token: _token, id: id, nombre: nombre },
    }).done(function(res){
        //alert("hola");
        var proveedor = JSON.parse(res);
        if(proveedor[0] != undefined) {
            $("input.IdProvedorRemitente").val(proveedor[0].id);
            $("input.ProvedorRemitente").val(proveedor[0].nombre);
            $("input.DireccionProvedorRemitente").val(proveedor[0].direccion);
            $("input.PaisProvedorRemitente").val(proveedor[0].pais);
            $("input.RutProvedorRemitente").val(proveedor[0].rut);
        }
        else {
            $("input.IdProvedorRemitente").val("");
            $("input.ProvedorRemitente").val("");
            $("input.DireccionProvedorRemitente").val("");
            $("input.PaisProvedorRemitente").val("");
            $("input.RutProvedorRemitente").val("");
        }
    });
}

function obtieneDatosDestinatario() {
    var id = $("input.IdDestinatariogf").val();
    var nombre = $("input.Destinatariogf").val();
    var _token = $("input[name=_token]").val();
    var urlDomain = window.location.pathname == '/guiafletes/create' ? '../../cliente/obtener' : '../../../cliente/obtener';
    // alert(nombre);
    $.ajax({
        type: "post",
        url: urlDomain,
        data: { _token: _token, id: id, nombre: nombre },
    }).done(function(res){
        // alert(res);
        var proveedor = JSON.parse(res);
        // alert(proveedor);
        if(proveedor[0] != undefined) {
            $("input.IdDestinatariogf").val(proveedor[0].id);
            $("input.Destinatariogf").val(proveedor[0].nombre);
            $("input.DireccionDestinatariogf").val(proveedor[0].direccion);
            /* $("input.PaisProvedorRemitente").val(proveedor[0].pais); */
            $("input.NitDestinatariogf").val(proveedor[0].nit);
        }
        else {
            $("input.IdDestinatariogf").val("");
            $("input.Destinatariogf").val("");
            $("input.DireccionDestinatariogf").val("");
            /* $("input.PaisProvedorRemitente").val(""); */
            $("input.NitDestinatariogf").val("");
        }
    });
}

function obtieneDatosRemitente() {
    var id = $("input.IdRemitentegf").val();
    var nombre = $("input.Remitentegf").val();
    var _token = $("input[name=_token]").val();
    var urlDomain = window.location.pathname == '/guiafletes/create' ? '../../proveedor/obtener' : '../../../proveedor/obtener';
    // alert(nombre);
    $.ajax({
        type: "post",
        url: urlDomain,
        data: { _token: _token, id: id, nombre: nombre },
    }).done(function(res){
        // alert(res);
        var proveedor = JSON.parse(res);
        // alert(proveedor);
        if(proveedor[0] != undefined) {
            $("input.IdRemitentegf").val(proveedor[0].id);
            $("input.Remitentegf").val(proveedor[0].nombre);
            $("input.DireccionRemitentegf").val(proveedor[0].direccion);
            $("input.DireccionRemitentegf2").val(proveedor[0].direccion);
            /* $("input.PaisProvedorRemitente").val(proveedor[0].pais); */
            $("input.RutRemitentegf").val(proveedor[0].rut);
        }
        else {
            $("input.IdRemitentegf").val("");
            $("input.Remitentegf").val("");
            $("input.DireccionRemitentegf").val("");
            $("input.DireccionRemitentegf2").val("");
            /* $("input.PaisProvedorRemitente").val(""); */
            $("input.RutRemitentegf").val("");
        }
    });
}

function obtieneDatosCliente(tipo) {
    var _token = $("input[name=_token]").val();
    var id = 0;
    var nombre = "";
    switch(tipo) {
        case '1':
            id = $("input.IdClienteDestinatario").val();
            nombre = $("input.ClienteDestinatario").val();
            break;
        case '2':
            id = $("input.IdClienteConsignatario").val();
            nombre = $("input.ClienteConsignatario").val();
            break;
        case '3':
            id = $("input.IdClienteNotificar").val();
            nombre = $("input.ClienteNotificar").val();
            break;
        case '4':
            id = $("input.IdClienteDestinatario").val();
            nombre = $("input.ClienteDestinatario").val();
            break;
        case '5':
            id = $("input.IdClienteConsignatario").val();
            nombre = $("input.ClienteConsignatario").val();
            break;
    }
    var urlDomain = window.location.pathname == '/logistica/create' ? '../cliente/obtener' : '../../cliente/obtener';

    $.ajax({
        type: "post",
        url: urlDomain,
        data: { _token: _token, id: id, nombre: nombre },
    }).done(function(res){
        var datos = JSON.parse(res);
        if(datos[0] != undefined) {
            switch(tipo) {
                case '1':
                    $("input.IdClienteDestinatario").val(datos[0].id);
                    $("input.ClienteDestinatario").val(datos[0].nombre);
                    $("input.DireccionClienteDestinatario").val(datos[0].direccion);
                    $("input.PaisClienteDestinatario").val(datos[0].pais);
                    $("input.NitClienteDestinatario").val(datos[0].nit);

                    $("input.IdClienteConsignatario").val(datos[0].id);
                    $("input.ClienteConsignatario").val(datos[0].nombre);
                    $("input.DireccionClienteConsignatario").val(datos[0].direccion);
                    $("input.PaisClienteConsignatario").val(datos[0].pais);
                    $("input.NitClienteConsignatario").val(datos[0].nit);
                    break;
                case '2':
                    $("input.IdClienteConsignatario").val(datos[0].id);
                    $("input.ClienteConsignatario").val(datos[0].nombre);
                    $("input.DireccionClienteConsignatario").val(datos[0].direccion);
                    $("input.PaisClienteConsignatario").val(datos[0].pais);
                    $("input.NitClienteConsignatario").val(datos[0].nit);
                    break;
                case '3':
                    $("input.IdClienteNotificar").val(datos[0].id);
                    $("input.ClienteNotificar").val(datos[0].nombre);
                    $("input.DireccionClienteNotificar").val(datos[0].direccion);
                    $("input.PaisClienteNotificar").val(datos[0].pais);
                    $("input.NitClienteNotificar").val(datos[0].nit);
                    break;
                case '4':
                    $("input.IdClienteDestinatario").val(datos[0].id);
                    $("input.ClienteDestinatario").val(datos[0].nombre);
                    $("input.DireccionClienteDestinatario").val(datos[0].direccion);
                    $("input.PaisClienteDestinatario").val(datos[0].pais);
                    $("input.NitClienteDestinatario").val(datos[0].nit);
                    break;
                case '5':
                    $("input.IdClienteConsignatario").val(datos[0].id);
                    $("input.ClienteConsignatario").val(datos[0].nombre);
                    $("input.DireccionClienteConsignatario").val(datos[0].direccion);
                    $("input.PaisClienteConsignatario").val(datos[0].pais);
                    $("input.NitClienteConsignatario").val(datos[0].nit);
                    break;
            }
        }
        else {
            switch(tipo) {
                case '1':
                    $("input.IdClienteDestinatario").val("");
                    $("input.ClienteDestinatario").val("");
                    $("input.DireccionClienteDestinatario").val("");
                    $("input.PaisClienteDestinatario").val("");
                    $("input.NitClienteDestinatario").val("");
                    break;
                case '2':
                    $("input.IdClienteConsignatario").val("");
                    $("input.ClienteConsignatario").val("");
                    $("input.DireccionClienteConsignatario").val("");
                    $("input.PaisClienteConsignatario").val("");
                    $("input.NitClienteConsignatario").val("");
                    break;
                case '3':
                    $("input.IdClienteNotificar").val("");
                    $("input.ClienteNotificar").val("");
                    $("input.DireccionClienteNotificar").val("");
                    $("input.PaisClienteNotificar").val("");
                    $("input.NitClienteNotificar").val("");
                    break;
                case '4':
                    $("input.IdClienteDestinatario").val("");
                    $("input.ClienteDestinatario").val("");
                    $("input.DireccionClienteDestinatario").val("");
                    $("input.PaisClienteDestinatario").val("");
                    $("input.NitClienteDestinatario").val("");
                    break;
                case '5':
                    $("input.IdClienteConsignatario").val("");
                    $("input.ClienteConsignatario").val("");
                    $("input.DireccionClienteConsignatario").val("");
                    $("input.PaisClienteConsignatario").val("");
                    $("input.NitClienteConsignatario").val("");
                    break;
            }
        }
    });
}

function obtieneDatosEmpresa() {
    var _token = $("input[name=_token]").val();
    var id1 = $("input.IdTransportista").val();
    var nombre1= $("input.Transportista").val();
    var urlDomain = window.location.pathname == '/empresatransporte/create' ? '../../empresatransporte/obtener' : '../../../empresatransporte/obtener';
    /* var urlDomain = '../../empresatransporte/obtener'; */
    $.ajax({
        type: "post",
        url: urlDomain,
        data: { _token: _token, id: id1, nombre: nombre1 },
    }).done(function(res){
        var datos = JSON.parse(res);
        if(datos[0] != undefined) {
            $("input.IdTransportista").val(datos[0].id);
            $("input.Transportista").val(datos[0].Nombre);
        }
        else {
            $("input.IdTransportista").val("");
            $("input.Transportista").val("");
        }
    });
}

function obtieneDatosCamion() {
    var _token = $("input[name=_token]").val();
    var id2 = $("input.IdCamion").val();
    var camion2= $("input.Camion").val();
    /* var urlDomain = window.location.pathname == 'camionremolque/create' ? '../../camionremolque/obtener' : '../../../camionremolque/obtener'; */
    var urlDomain = '../../camionremolque/obtener';
    $.ajax({
        type: "post",
        url: urlDomain,
        data: { _token: _token, id: id2, camion: camion2 },
    }).done(function(res){
        var datos = JSON.parse(res);
        if(datos[0] != undefined) {
            $("input.IdCamion").val(datos[0].id);
            $("input.Camion").val(datos[0].Placa);
        }
        else {
            $("input.IdCamion").val("");
            $("input.Camion").val("");
        }
    });
}

function obtieneDatosConductor() {
    var _token = $("input[name=_token]").val();
    var id3 = $("input.IdConductor").val();
    var conductor3= $("input.Conductor").val();
    /* var urlDomain = window.location.pathname == 'camionremolque/create' ? '../../camionremolque/obtener' : '../../../camionremolque/obtener'; */
    var urlDomain = '../../conductor/obtener';
    $.ajax({
        type: "post",
        url: urlDomain,
        data: { _token: _token, id: id3, conductor: conductor3 },
    }).done(function(res){
        var datos = JSON.parse(res);
        alert(datos);
        if(datos[0] != undefined) {
            $("input.IdConductor").val(datos[0].id);
            $("input.Conductor").val(datos[0].Nombres);
        }
        else {
            $("input.IdConductor").val("");
            $("input.Conductor").val("");
        }
    });
}

function obtieneDatosCRT1() {
    alert("hola");
    var crt = $("[name=CRTbuscar]").val();
    var _token = $("input[name=_token]").val();
    var urlDomain = window.location.pathname == '/guiafletes/create' ? '../../logistica/obtenerCRT1' : '../../../logistica/obtenerCRT1';
    /* var urlDomain = '../../logistica/obtenerCRT1'; */
    $.ajax({
        type: "post",
        url: urlDomain,
        data: { _token: _token, crt: crt },
    }).done(function(res){
        //
        var cartaporte = JSON.parse(res);
        if(cartaporte[0] != undefined || cartaporte[0] != null) {
            /* CAMPO 4 DEL CRT */
            $("[name=IdDestinatariogf]").val(cartaporte[0].idCliente);//
            $("[name=Destinatariogf]").val(cartaporte[0].Destinatario);//
            $("[name=DireccionDestinatariogf]").val(cartaporte[0].DireccionDestinatario);//
            $("[name=NitDestinatariogf]").val(cartaporte[0].NitDestinatario);//
            $("[name=IdDestinoEntrega]").val(cartaporte[0].IdDestino);//LUGAR DEL CAMPO 8
            /* CAMPO 1 DEL CRT */
            $("[name=IdRemitentegf]").val(cartaporte[0].idProveedos);//
            $("[name=Remitentegf]").val(cartaporte[0].Remitente);//
            $("[name=DireccionRemitentegf]").val(cartaporte[0].DireccionRemitente);//
            $("[name=DireccionRemitentegf2]").val(cartaporte[0].DireccionRemitente);//
            $("[name=RutRemitentegf]").val(cartaporte[0].RutRemitente);//
            $("[name=IdOrigenCargaPorteador]").val(cartaporte[0].IdOrigen);//LUGAR DEL CAMPO 7
            /* TABLA */
            $("[name=BultosCantidad1]").val(cartaporte[0].TotalBulto);
            $("[name=Contenido1]").val(cartaporte[0].TipoBulto + "\n\n" + cartaporte[0].CantidadBultos);
            /* $("[name=Contenido1]").val(cartaporte[0].CantidadBultos); */
            $("[name=PesoBruto1]").val(cartaporte[0].bruto);
            $("[name=PesoNeto1]").val(cartaporte[0].neto);

            $("[name=NombreCliente]").val(cartaporte[0].Destinatario);
            $("[name=DireccionCliente]").val(cartaporte[0].direccion);
            $("[name=PaisCliente]").val(cartaporte[0].pais);
            $("[name=TelefonoCliente]").val(cartaporte[0].TelefonoCliente);
            $("[name=idCliente]").val(cartaporte[0].idCliente);
            $("[name=IdCartaporte]").val(cartaporte[0].id);

            $("[name=Monto1]").val(cartaporte[0].TotalGastos);

            $("#CRT").html(cartaporte[0].CRT);
            $("#origen").html(cartaporte[0].PaisOrigen + "-" + cartaporte[0].LocalidadOrigen);
            $("#destino").html(cartaporte[0].PaisDestino + "-" + cartaporte[0].LocalidadDestino);
            $("#exportador").html(cartaporte[0].Remitente);
            $("#importador").html(cartaporte[0].Destinatario);
            if(cartaporte[0].Monto1 != null) {
                var TotalGasto = parseFloat(cartaporte[0].Monto1)+parseFloat(cartaporte[0].Monto2)
                                +parseFloat(cartaporte[0].Monto3)+parseFloat(cartaporte[0].Monto4)+parseFloat(cartaporte[0].Monto5);
                $("#montgastos").val(parseFloat(TotalGasto).toFixed(2));
                $("#totalgastos").val(parseFloat(TotalGasto).toFixed(2));
                $("[name=Descripcion1]").val("Servicio de Transporte por Tramo");
            }
        }
        else {
            Swal.fire(
                'CRT no encontrado!',
                'No se ha encontrado el N° de Cartaporte.',
                'warning'
            );
            $("[name=NombreCliente]").val("");
            $("[name=DireccionCliente]").val("");
            $("[name=PaisCliente]e").val("");
            $("[name=TelefonoCliente]").val("");
            $("#CRT").html("");
            $("#origen").html("");
            $("#destino").html("");
            $("#exportador").html("");
            $("#importador").html("");
            $("#montgastos").val(parseFloat(0).toFixed(2));
            $("#totalgastos").val(parseFloat(0).toFixed(2));
            $("[name=Total]").val(parseFloat(0).toFixed(2));
            $("[name=Descripcion1]").val("");
        }
    });
}

function obtieneDatosLugarPais(tipo) {
    var _token = $("input[name=_token]").val();
    var id = 0;
    var nombre = "";
    var url = "";
    switch(tipo) {
        case '1':
            id = $("[name=IdOrigenEmision]").val();
            nombre = $("[name=LugarOrigenEmision]").val();
            url = window.location.pathname == '/logistica/create' ? '../origen/obtener' : '../../origen/obtener';
            break;
        case '2':
            id = $("[name=IdOrigenCargaPorteador]").val();
            nombre = $("[name=LugarOrigenCargaPorteador]").val();
            url = window.location.pathname == '/logistica/create' ? '../origen/obtener' : '../../origen/obtener';
            break;
        case '3':
            id = $("[name=IdDestinoEntrega]").val();
            nombre = $("[name=LugarDestinoEntrega]").val();
            url = window.location.pathname == '/logistica/create' ? '../destino/obtener' : '../../destino/obtener';
            break;
    }

    $.ajax({
        type: "post",
        url: url,
        data: { _token: _token, id: id, nombre: nombre },
    }).done(function(res){
        var datos = JSON.parse(res);
        if(datos[0] != undefined) {
            switch(tipo) {
                case '1':
                    $("[name=IdOrigenEmision]").val(datos[0].id);
                    $("[name=LugarOrigenEmision]").val(datos[0].localidad + " - " + datos[0].pais);

                    $("[name=IdOrigenCargaPorteador]").val(datos[0].id);
                    $("[name=LugarOrigenCargaPorteador]").val(datos[0].localidad + " - " + datos[0].pais);
                    break;
                case '2':
                    $("[name=IdOrigenCargaPorteador]").val(datos[0].id);
                    $("[name=LugarOrigenCargaPorteador]").val(datos[0].localidad + " - " + datos[0].pais);
                    break;
                case '3':
                    $("[name=IdDestinoEntrega]").val(datos[0].id);
                    $("[name=LugarDestinoEntrega]").val(datos[0].localidad + " - " + datos[0].pais);
                    break;
            }
        }
        else {
            switch(tipo) {
                case '1':
                    $("[name=IdOrigenEmision]").val("");
                    $("[name=LugarOrigenEmision]").val("");
                    break;
                case '2':
                    $("[name=IdOrigenCargaPorteador]").val("");
                    $("[name=LugarOrigenCargaPorteador]").val("");
                    break;
                case '3':
                    $("[name=IdDestinoEntrega]").val("");
                    $("[name=LugarDestinoEntrega]").val("");
                    break;
            }
        }
    });
}

function sumaGastos() {

    var Monto1 = $("input[name=Monto1]").val() != "" ? $("input[name=Monto1]").val() : 0;
    var Monto2 = $("input[name=Monto2]").val() != "" ? $("input[name=Monto2]").val() : 0;
    var Monto3 = $("input[name=Monto3]").val() != "" ? $("input[name=Monto3]").val() : 0;
    var Monto4 = $("input[name=Monto4]").val() != "" ? $("input[name=Monto4]").val() : 0;
    var Monto5 = $("input[name=Monto5]").val() != "" ? $("input[name=Monto5]").val() : 0;

    var suma = parseFloat(Monto1) + parseFloat(Monto2) + parseFloat(Monto3) + parseFloat(Monto4) + parseFloat(Monto5);

    $("input[name=TotalMonto]").val(suma);
}

function ActualFecha(){
    If($("input[name=Fecha1]").val() =="")
    {
        $(tutextbox).val(datepicker("setDate", "0"))
    }
}

function ActualizaMoneda(tipo, valor) {
    if(tipo == '1') {
        $("select[name=IdMoneda2]").val(valor);
        $("select[name=IdMoneda3]").val(valor);
    }
    else {
        $("select[name=IdMoneda3]").val(valor);
    }

    var sigla = "";
    switch(valor) {
        case '1': sigla = "USD"; break;
        case '2': sigla = "BOB"; break;
        case '3': sigla = "COP"; break;
    }

    $("select[name=Moneda1]").val(sigla);
    $("select[name=Moneda2]").val(sigla);
    $("select[name=Moneda3]").val(sigla);
    $("select[name=Moneda4]").val(sigla);
    $("select[name=Moneda5]").val(sigla);
}

function obtieneDatosAgencia() {
    var id = $("input[name=IdAgenciaInstrFormalidadAduana]").val();
    var nombre = $("input[name=AgenciaInstrFormalidadAduana]").val();
    var _token = $("input[name=_token]").val();
    var urlDomain = window.location.pathname == '/logistica/create' ? '../agencia/obtener' : '../../agencia/obtener'; // '../proveedor/obtener'

    $.ajax({
        type: "post",
        url: urlDomain,
        data: { _token: _token, id: id, nombre: nombre },
    }).done(function(res){
        //alert("hola");
        var agencia = JSON.parse(res);
        if(agencia[0] != undefined) {
            $("input[name=IdAgenciaInstrFormalidadAduana]").val(agencia[0].id);
            $("input[name=AgenciaInstrFormalidadAduana]").val(agencia[0].Agencia);
            $("input[name=ContactoAgenciaInstrFormalidadAduana]").val(agencia[0].Contacto);
            $("input[name=TelefonoAgenciaInstrFormalidadAduana]").val(agencia[0].Telefono);
        }
        else {
            $("input[name=IdAgenciaInstrFormalidadAduana]").val("");
            $("input[name=AgenciaInstrFormalidadAduana]").val("");
            $("input[name=ContactoAgenciaInstrFormalidadAduana]").val("");
            $("input[name=TelefonoAgenciaInstrFormalidadAduana]").val("");
        }
    });
}

function ValidateLogistica() {
    // Numericos
    jQuery("[name=IdProvedorRemitente], [name=IdClienteDestinatario], [name=IdClienteDestinatario], [name=IdClienteNotificar],"+
      "[name=IdOrigenEmision], [name=IdOrigenCargaPorteador], [name=IdDestinoEntrega], [name=TotalBulto],"+
      "[name=IdAgenciaInstrFormalidadAduana]").on('input', function () {
        //this.value = this.value.replace(/[^0-9]/g, '');
        jQuery(this).val(jQuery(this).val().replace(/[^0-9]/g,''));
    });

    // Decimales
    jQuery("[name=PesoBruto], [name=PesoNeto], [name=Volumen], [name=Valor],"+
      "[name=Monto1], [name=Monto2], [name=Monto3], [name=Monto4], [name=Monto5],"+
      "[name=DeclaracionValorMercancia], [name=MontoFleteExterno], [name=MontoRembolsoContraentrega]").on('input', function () {
        //this.value = this.value.replace(/[^0-9\.]/g,'');
        jQuery(this).val(jQuery(this).val().replace(/[^0-9\.]/g,''));
    });

    // Texto
    jQuery("input[name=ProvedorRemitente], [name=ClienteDestinatario], [name=ClienteConsignatario], [name=ClienteNotificar],"+
      "[name=LugarOrigenEmision], [name=LugarOrigenCargaPorteador], [name=LugarDestinoEntrega]").on('input', function () {
        if (!/^[ A-Za-zÑñ]*$/i.test(this.value)) {
            //this.value = this.value.replace(/[^ A-Za-zÑñ]+/ig,'');
            jQuery(this).val(jQuery(this).val().replace(/[a-zñA-ZÑ]+/ig,''));
        }
    });

    // Texto numero y simpolos
    jQuery("[name=GastosAPagar1], [name=GastosAPagar2], [name=GastosAPagar3], [name=GastosAPagar4], [name=GastosAPagar5],"+
     "[name=AgenciaInstrFormalidadAduana], [name=NombreFirmaRemitenteRepresentante]").on('input', function () {
        if (!/^[ A-Z]*$/i.test(this.value)) {
            this.value = this.value.replace(/[^ A-Za-z0-9Ññ\.,º/-]+/ig,'');
            //jQuery(this).val(jQuery(this).val().replace(/[a-zñA-ZÑ0-9\ .,+º/\-]+/ig,''));
        }
    });
}

$("[name=archivarCartaporte]").click(function(e) { confirmacionArchivar(e); });

function confirmacionArchivar(e) {
    e.preventDefault();

    Swal.fire({
        title: '¿Esta seguro?',
        text: "Se va a archivar este cartaporte",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#218838',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Si, archivar!',
        cancelButtonText: 'Cancelar!'
        }).then((result) => {
        if (result.isConfirmed) {
            cambiarEstadoCartaporte(e);
        }
    });
}

function cambiarEstadoCartaporte(e) {
    var Id = $("input[name=Id]").val();
    var _token = $("input[name=_token]").val();
    var crt = $("input[name=CRT]").val();
    var urlDomain = '../../logistica/changeStatus'; // '../proveedor/obtener'
    $.ajax({
        type: "post",
        url: urlDomain,
        data: { _token: _token, Id: Id },
    }).done(function(res){
        Swal.fire(
            'Archivado!',
            'El cartaporte con '+crt+' ha sido archivado.',
            'success'
        );
        setTimeout(
            function()
            {
                window.location.href = "https://" + window.location.host + "/logistica/listado";
            }
        , 2000);
    });
}

$("[name=anularCartaporte]").click(function(e) { confirmacionAnular(e); });

function confirmacionAnular(e) {
    e.preventDefault();

    Swal.fire({
        title: '¿Esta seguro?',
        text: "Se va a anular este cartaporte",
        input: 'textarea',
        inputLabel: 'Motivo de la anulación (min. 20 caracteres)',
        inputPlaceholder: 'Describa el motivo de la anulación del cartaporte',
        inputAttributes: {
            minlength: 10,
            autocapitalize: 'off'
        },
        formFields: [
            { id: 'swal2-input' }
        ],
        showCancelButton: true,
        confirmButtonText: 'Si, anular',
        cancelButtonText: 'Cancelar',
        showLoaderOnConfirm: true,
        confirmButtonColor: '#218838',
        cancelButtonColor: '#d33',
      }).then((result) => {
        if (result.isConfirmed) {
            anularCartaporte();
        }
      });
}

function anularCartaporte() {
    var Id = $("input[name=Id]").val();
    var _token = $("input[name=_token]").val();
    var motivo = $("#swal2-input").val();
    var crt = $("input[name=CRT]").val();
    var urlDomain = '../../logistica/anularCartaporte';
    $.ajax({
        type: "post",
        url: urlDomain,
        data: { _token: _token, Id: Id, motivo: motivo },
    }).done(function(res){
        Swal.fire(
            '!Anulado!',
            'El cartaporte con '+crt+' ha sido anulado.',
            'success'
        );
        setTimeout(
            function()
            {
                window.location.href = "https://" + window.location.host + "/logistica/listado";
            }
        , 2000);
    });
}

function cambiarEstadoModuloARol(id, id_modulo) {
    var id_rol = $("input[name=id_rol]").val();
    var _token = $("input[name=_token]").val();
    var urlDomain = '../../roles/updateRolModulo';
    $.ajax({
        type: "post",
        url: urlDomain,
        data: { _token: _token, id_rol_modulo: id, id_rol: id_rol, id_modulo: id_modulo },
    });
}

function cambiarEstadoWriterModuloARol(id, id_modulo) {
    var id_rol = $("input[name=id_rol]").val();
    var _token = $("input[name=_token]").val();
    var urlDomain = '../../roles/updateWriterRolModulo';
    $.ajax({
        type: "post",
        url: urlDomain,
        data: { _token: _token, id_rol_modulo: id, id_rol: id_rol, id_modulo: id_modulo },
    });
}

function ListadoProveedores() {
    var cliente_busqueda = $("input[name=nombre_cliente]").val() != undefined ? $("input[name=nombre_cliente]").val() : "";
    //var _token = $("input[name=_token]").val();
    var urlDomain = window.location.pathname = 'proveedor/listado';

    $.ajax({
        type: "post",
        url: urlDomain,
        data: { cliente_busqueda: cliente_busqueda },
        dataType: "json",
        //datatype: "html",
        /*success: function(response) {
            alert("hola")
            //console.log(response.proveedores);
        }*/
    }).done(function(response){
        $("#divClientes").html(response);
        //console.log(response.proveedores);
    }).fail(function (jqXHR, ajaxOptions, thrownError){
        console.log('Server error occured');
    });
}


/* CONTABILIDAD */
function sumaGastosContables() {
    var Monto1 = $("input[name=Monto1]").val() != "" ? parseFloat($("input[name=Monto1]").val()) : 0;
    var Monto2 = $("input[name=Monto2]").val() != "" ? parseFloat($("input[name=Monto2]").val()) : 0;
    var Monto3 = $("input[name=Monto3]").val() != "" ? parseFloat($("input[name=Monto3]").val()) : 0;
    var Monto4 = $("input[name=Monto4]").val() != "" ? parseFloat($("input[name=Monto4]").val()) : 0;
    var Monto5 = $("input[name=Monto5]").val() != "" ? parseFloat($("input[name=Monto5]").val()) : 0;
    var Monto6 = $("input[name=Monto6]").val() != "" ? parseFloat($("input[name=Monto6]").val()) : 0;
    var Monto7 = $("input[name=Monto7]").val() != "" ? parseFloat($("input[name=Monto7]").val()) : 0;

    var Cantidad1 = $("input[name=Cantidad1]").val() != "" ? parseFloat($("input[name=Cantidad1]").val()) : 0;
    var Cantidad2 = $("input[name=Cantidad2]").val() != "" ? parseFloat($("input[name=Cantidad2]").val()) : 0;
    var Cantidad3 = $("input[name=Cantidad3]").val() != "" ? parseFloat($("input[name=Cantidad3]").val()) : 0;
    var Cantidad4 = $("input[name=Cantidad4]").val() != "" ? parseFloat($("input[name=Cantidad4]").val()) : 0;
    var Cantidad5 = $("input[name=Cantidad5]").val() != "" ? parseFloat($("input[name=Cantidad5]").val()) : 0;
    var Cantidad6 = $("input[name=Cantidad6]").val() != "" ? parseFloat($("input[name=Cantidad6]").val()) : 0;
    var Cantidad7 = $("input[name=Cantidad7]").val() != "" ? parseFloat($("input[name=Cantidad7]").val()) : 0;

    var subtotal1 = Monto1 * Cantidad1;
    var subtotal2 = Monto2 * Cantidad2;
    var subtotal3 = Monto3 * Cantidad3;
    var subtotal4 = Monto4 * Cantidad4;
    var subtotal5 = Monto5 * Cantidad5;
    var subtotal6 = Monto6 * Cantidad6;
    var subtotal7 = Monto7 * Cantidad7;
    var total = parseFloat(subtotal1) + parseFloat(subtotal2) + parseFloat(subtotal3) + parseFloat(subtotal4) + parseFloat(subtotal5) + parseFloat(subtotal6) + parseFloat(subtotal7);

    $("input[name=Total1]").val(subtotal1.toFixed(2));
    $("input[name=Total2]").val(subtotal2.toFixed(2));
    $("input[name=Total3]").val(subtotal3.toFixed(2));
    $("input[name=Total4]").val(subtotal4.toFixed(2));
    $("input[name=Total5]").val(subtotal5.toFixed(2));
    $("input[name=Total6]").val(subtotal6.toFixed(2));
    $("input[name=Total7]").val(subtotal7.toFixed(2));
    $("input[name=Total]").val(parseFloat(total).toFixed(2));
    //alert(total);
}

function obtieneDatosCuentaBancaria(nroCuenta) {
    //var id = $("input.IdProvedorRemitente").val();
    var idCuenta = $("[name=cuenta_bancaria"+nroCuenta+"] option:selected").val();
    var _token = $("input[name=_token]").val();
    //var urlDomain = '../obtenerCuentaBancaria';//window.location.pathname == '/contabilidad/createnota' ? '../contabilidad/obtenerCuentaBancaria' : '../../contabilidad/obtenerCuentaBancaria'; // '../proveedor/obtener'
    //var urlDomain = window.location.pathname.includes('/contabilidad/createnota') ? '../obtenerCuentaBancaria' : '../obtenerCuentaBancaria'; // '../proveedor/obtener'
    var urlDomain = window.location.pathname == '/contabilidad/createnota' ? '/contabilidad/obtenerCuentaBancaria' : '../obtenerCuentaBancaria';
    $.ajax({
        type: "post",
        url: urlDomain,
        data: { _token: _token, id: idCuenta },
    }).done(function(res){
        var cuenta = JSON.parse(res);
        if(cuenta[0] != undefined) {
            if(nroCuenta > 0) {
                $("#documento" + nroCuenta).html(cuenta[0].Documentoidentidad);
                $("#tipoDocumento" + nroCuenta).html(cuenta[0].TipoDocumento);
                $("#tipoCuenta" + nroCuenta).html(cuenta[0].TipoCuenta);
                $("#swift" + nroCuenta).html(cuenta[0].SwiftTid);
                $("#entidad" + nroCuenta).html(cuenta[0].Entidad);
                $("#moneda" + nroCuenta).html(cuenta[0].Moneda);
                $("#direccion" + nroCuenta).html(cuenta[0].Direccion);
                $("#pais" + nroCuenta).html(cuenta[0].Pais);
            }
        }
        else {
            $("#documento" + nroCuenta).html("");
            $("#tipoDocumento" + nroCuenta).html("");
            $("#tipoCuenta" + nroCuenta).html("");
            $("#swift" + nroCuenta).html("");
            $("#entidad" + nroCuenta).html("");
            $("#moneda" + nroCuenta).html("");
            $("#direccion" + nroCuenta).html("");
            $("#pais1" + nroCuenta).html("");
        }
    });
}

function obtieneDatosFirmante() {
    var idFirmante = $("[name=IdFirmante] option:selected").val();
    var _token = $("input[name=_token]").val();
    //var urlDomain = '../obtenerFirmante';//window.location.pathname == '/contabilidad/createnota' ? '../contabilidad/obtenerCuentaBancaria' : '../../contabilidad/obtenerCuentaBancaria'; // '../proveedor/obtener'
    var urlDomain = window.location.pathname == '/contabilidad/createnota' ? '../contabilidad/obtenerFirmante' : '../../contabilidad/obtenerFirmante'; // '../proveedor/obtener'
    $.ajax({
        type: "post",
        url: urlDomain,
        data: { _token: _token, id: idFirmante },
    }).done(function(res){
        var firmante = JSON.parse(res);
        if(firmante[0] != undefined) {
            $("#documentoFirmante").html(firmante[0].DocumentoIdentidad);
            $("#sucursalFirmante").html(firmante[0].Lugar);
        }
        else {
            $("#documentoFirmante").html("");
            $("#sucursalFirmante").html("");
        }
    });
}

function obtieneDatosCRT() {
    var crt = $("[name=CRTbuscar]").val();
    var _token = $("input[name=_token]").val();
    //var urlDomain = '../logistica/obtener';
    var urlDomain = window.location.pathname == '/contabilidad/createnota' ? '../logistica/obtener' : '../../logistica/obtener'; // '../proveedor/obtener'

    $.ajax({
        type: "post",
        url: urlDomain,
        data: { _token: _token, crt: crt },
    }).done(function(res){
        //
        var cartaporte = JSON.parse(res);
        if(cartaporte[0] != undefined || cartaporte[0] != null) {
            $("[name=NombreCliente]").val(cartaporte[0].Destinatario);
            $("[name=DireccionCliente]").val(cartaporte[0].direccion);
            $("[name=PaisCliente]").val(cartaporte[0].pais);
            $("[name=TelefonoCliente]").val(cartaporte[0].TelefonoCliente);
            $("[name=idCliente]").val(cartaporte[0].idCliente);
            $("[name=IdCartaporte]").val(cartaporte[0].id);

            $("[name=Monto1]").val(cartaporte[0].TotalGastos);

            $("#CRT").html(cartaporte[0].CRT);
            $("#origen").html(cartaporte[0].PaisOrigen + "-" + cartaporte[0].LocalidadOrigen);
            $("#destino").html(cartaporte[0].PaisDestino + "-" + cartaporte[0].LocalidadDestino);
            $("#exportador").html(cartaporte[0].Remitente);
            $("#importador").html(cartaporte[0].Destinatario);
            if(cartaporte[0].Monto1 != null) {
                var TotalGasto = parseFloat(cartaporte[0].Monto1)+parseFloat(cartaporte[0].Monto2)
                                +parseFloat(cartaporte[0].Monto3)+parseFloat(cartaporte[0].Monto4)+parseFloat(cartaporte[0].Monto5);
                $("#montgastos").val(parseFloat(TotalGasto).toFixed(2));
                $("#totalgastos").val(parseFloat(TotalGasto).toFixed(2));
                $("[name=Descripcion1]").val("Servicio de Transporte por Tramo");

                // Selecciona la moneda
                switch(cartaporte[0].Moneda1) {
                    case "USD": $("[name=idMoneda]").val('1'); break; //1
                    case "BOB": $("[name=idMoneda]").val('2'); break; //2
                    case "COP": $("[name=idMoneda]").val('3'); break; //3
                }

                // Actualizar total
                sumaGastosContables();
                var moneda = $("[name=idMoneda] option:selected").text();
                var idmoneda = $("[name=idMoneda] option:selected").val();
                var singular = "";
                var plural = "";
                switch(idmoneda) {
                    case "1": singular = "DOLAR AMERICANO"; plural = "DOLARES AMERICANOS"; break;
                    case "2": singular = "BOLIVIANO"; plural = "BOLIVIANOS"; break;
                    case "3": singular = "PESO CHILENO"; plural = "PESOS CHILENOS"; break;
                }
                var literal = numeroALetras($("input[name=Total]").val(), {
                    plural: plural,
                    singular: singular,
                    centPlural: '',//CENTAVOS
                    centSingular: ''//CENTAVO
                    });
                if(literal != "") {
                    $("#literal").html(literal);
                }
            }
        }
        else {
            Swal.fire(
                'CRT no encontrado!',
                'No se ha encontrado el N° de Cartaporte.',
                'warning'
            );
            $("[name=NombreCliente]").val("");
            $("[name=DireccionCliente]").val("");
            $("[name=PaisCliente]e").val("");
            $("[name=TelefonoCliente]").val("");
            $("#CRT").html("");
            $("#origen").html("");
            $("#destino").html("");
            $("#exportador").html("");
            $("#importador").html("");
            $("#montgastos").val(parseFloat(0).toFixed(2));
            $("#totalgastos").val(parseFloat(0).toFixed(2));
            $("[name=Total]").val(parseFloat(0).toFixed(2));
            $("[name=Descripcion1]").val("");

            var moneda = $("[name=idMoneda] option:selected").text();
            var idmoneda = $("[name=idMoneda] option:selected").val();
            var singular = "";
            var plural = "";
            switch(idmoneda) {
                case "1": singular = "DOLAR AMERICANO"; plural = "DOLARES AMERICANOS"; break;
                case "2": singular = "BOLIVIANO"; plural = "BOLIVIANOS"; break;
                case "3": singular = "PESO CHILENO"; plural = "PESOS CHILENOS"; break;
            }
            var literal = numeroALetras(0, {
                plural: plural,
                singular: singular,
                centPlural: '',//CENTAVOS
                centSingular: ''//CENTAVO
                });
            if(literal != "") {
                $("#literal").html(literal);
            }
        }
    });
}

function obtieneDatosClienteNC() {
    var nombreCliente = $("[name=NombreCliente]").val();
    var _token = $("input[name=_token]").val();
    //var urlDomain = '../logistica/obtener';
    var urlDomain = window.location.pathname == '/contabilidad/createnotamultiple' ? '../contabilidad/obtenercliente' : '../../../contabilidad/obtenercliente'; // '../proveedor/obtener'

    $.ajax({
        type: "post",
        url: urlDomain,
        data: { _token: _token, nombreCliente: nombreCliente },
    }).done(function(res){
        var cliente = JSON.parse(res);
        if(cliente[0] != undefined || cliente[0] != null) {
            $("[name=NombreCliente]").val(cliente[0].nombre);
            $("[name=DireccionCliente]").val(cliente[0].direccion);
            $("[name=PaisCliente]").val(cliente[0].pais);
            $("[name=TelefonoCliente]").val(cliente[0].telefono);
        }
        else {
            Swal.fire(
                'No se encontraron datos!',
                'No se ha encontrado el cliente/proveedor/consignatario.',
                'warning'
            );
            $("[name=NombreCliente]").val("");
            $("[name=DireccionCliente]").val("");
            $("[name=PaisCliente]e").val("");
            $("[name=TelefonoCliente]").val("");
        }
    });
}

function exportaPdfContabilidad() {
    var _token = $("[name=_token]").val();
    var FechaIni = $("[name=FechaIni]").val();
    var FechaFin = $("[name=FechaFin]").val();
    var EstadoNc = $("[name=EstadoNc] option:selected").val();
    var CrtNc = $("[name=CrtNc]").val();
    var FacturaNc = $("[name=FacturaNc]").val();
    var ClienteNc = $("[name=ClienteNc]").val();
    var urlDomain = '../../contabilidad/exportlist';
    $.ajax({
        type: "post",
        url: urlDomain,
        data: { _token:_token, FechaIni:FechaIni, FechaFin:FechaFin, EstadoNc:EstadoNc, CrtNc:CrtNc, FacturaNc:FacturaNc, ClienteNc:ClienteNc },
        contentType: false,
        processData: false,
        xhrFields: {
            responseType: 'blob'
        },
        success: function(response, status, xhr) {
            if (response) {
                var filename = "";
                var disposition = xhr.getResponseHeader('Content-Disposition');

                 if (disposition) {
                    var filenameRegex = /filename[^;=\n]*=((['"]).*?\2|[^;\n]*)/;
                    var matches = filenameRegex.exec(disposition);
                    if (matches !== null && matches[1]) filename = matches[1].replace(/['"]/g, '');
                }
                var linkelem = document.createElement('a');
                try {
                    var blob = new Blob([response], { type: 'application/octet-stream' });

                    if (typeof window.navigator.msSaveBlob !== 'undefined') {
                        //   IE workaround for "HTML7007: One or more blob URLs were revoked by closing the blob for which they were created. These URLs will no longer resolve as the data backing the URL has been freed."
                        window.navigator.msSaveBlob(blob, filename);
                    } else {
                        var URL = window.URL || window.webkitURL;
                        var downloadUrl = URL.createObjectURL(blob);

                        if (filename) {
                            // use HTML5 a[download] attribute to specify filename
                            var a = document.createElement("a");

                            // safari doesn't support this yet
                            if (typeof a.download === 'undefined') {
                                window.location = downloadUrl;
                            } else {
                                a.href = downloadUrl;
                                a.download = filename;
                                document.body.appendChild(a);
                                a.target = "_blank";
                                a.click();
                            }
                        } else {
                            window.location = downloadUrl;
                        }
                    }

                } catch (ex) {
                    console.log(ex);
                }

                /*var w = window.open(); // clave a considerar
                $(w.document.body).html(result); // clave a considerar*/
                //downloadFile(result);
            } else {
                console.log("error: "+response.message);
            }
        },
        error: function (xhr, status, error) {
            console.log("An error occured: " + xhr.status + " " + xhr.statusText);
        },
    }).done(downloadFile);
}
function downloadFile(response) {
    var blob = new Blob([response], {type: 'application/pdf'})
    var url = URL.createObjectURL(blob);
    location.assign(url);
}
/* FIN CONTABILIDAD */
function obtieneDatosCRT2() {
    var crt = $("[name=CRTbuscar]").val();
    var _token = $("input[name=_token]").val();
    //var urlDomain = '../logistica/obtener';
    var urlDomain =
        window.location.pathname == "/contabilidad/createnota"
            ? "../logistica/obtener"
            : "../../logistica/obtener"; // '../proveedor/obtener'

    $.ajax({
        type: "post",
        url: urlDomain,
        data: { _token: _token, crt: crt },
    }).done(function (res) {
        //
        var cartaporte = JSON.parse(res);
        if (cartaporte[0] != undefined || cartaporte[0] != null) {
            $("[name=NombreCliente]").val(cartaporte[0].Destinatario);
            $("[name=DireccionCliente]").val(cartaporte[0].direccion);
            $("[name=PaisCliente]").val(cartaporte[0].pais);
            $("[name=TelefonoCliente]").val(cartaporte[0].TelefonoCliente);
            $("[name=idCliente]").val(cartaporte[0].idCliente);
            $("[name=IdCartaporte]").val(cartaporte[0].id);

            $("[name=Monto1]").val(cartaporte[0].TotalGastos);

            $("#CRT").html(cartaporte[0].CRT);
            $("#origen").html(
                cartaporte[0].PaisOrigen + "-" + cartaporte[0].LocalidadOrigen
            );
            $("#destino").html(
                cartaporte[0].PaisDestino + "-" + cartaporte[0].LocalidadDestino
            );
            $("#exportador").html(cartaporte[0].Remitente);
            $("#importador").html(cartaporte[0].Destinatario);
            if (cartaporte[0].Monto1 != null) {
                var TotalGasto =
                    parseFloat(cartaporte[0].Monto1) +
                    parseFloat(cartaporte[0].Monto2) +
                    parseFloat(cartaporte[0].Monto3) +
                    parseFloat(cartaporte[0].Monto4) +
                    parseFloat(cartaporte[0].Monto5);
                $("#montgastos").val(parseFloat(TotalGasto).toFixed(2));
                $("#totalgastos").val(parseFloat(TotalGasto).toFixed(2));
                $("[name=Descripcion1]").val(
                    "Servicio de Transporte por Tramo"
                );

                // Selecciona la moneda
                switch (cartaporte[0].Moneda1) {
                    case "USD":
                        $("[name=idMoneda]").val("1");
                        break; //1
                    case "BOB":
                        $("[name=idMoneda]").val("2");
                        break; //2
                    case "COP":
                        $("[name=idMoneda]").val("3");
                        break; //3
                    case "EUR":
                        $("[name=idMoneda]").val("4");
                        break; //3
                }

                // Actualizar total
                sumaGastosContables();
                var moneda = $("[name=idMoneda] option:selected").text();
                var idmoneda = $("[name=idMoneda] option:selected").val();
                var singular = "";
                var plural = "";
                switch (idmoneda) {
                    case "1":
                        singular = "DOLAR AMERICANO";
                        plural = "DOLARES AMERICANOS";
                        break;
                    case "2":
                        singular = "BOLIVIANO";
                        plural = "BOLIVIANOS";
                        break;
                    case "3":
                        singular = "PESO CHILENO";
                        plural = "PESOS CHILENOS";
                        break;
                    case "4":
                        singular = "EURO";
                        plural = "EUROS";
                        break;
                }
                var literal = numeroALetras($("input[name=Total]").val(), {
                    plural: plural,
                    singular: singular,
                    centPlural: "", //CENTAVOS
                    centSingular: "", //CENTAVO
                });
                if (literal != "") {
                    $("#literal").html(literal);
                }
            }
        } else {
            Swal.fire(
                "CRT no encontrado!",
                "No se ha encontrado el N° de Cartaporte.",
                "warning"
            );
            $("[name=NombreCliente]").val("");
            $("[name=DireccionCliente]").val("");
            $("[name=PaisCliente]e").val("");
            $("[name=TelefonoCliente]").val("");
            $("#CRT").html("");
            $("#origen").html("");
            $("#destino").html("");
            $("#exportador").html("");
            $("#importador").html("");
            $("#montgastos").val(parseFloat(0).toFixed(2));
            $("#totalgastos").val(parseFloat(0).toFixed(2));
            $("[name=Total]").val(parseFloat(0).toFixed(2));
            $("[name=Descripcion1]").val("");

            var moneda = $("[name=idMoneda] option:selected").text();
            var idmoneda = $("[name=idMoneda] option:selected").val();
            var singular = "";
            var plural = "";
            switch (idmoneda) {
                case "1":
                    singular = "DOLAR AMERICANO";
                    plural = "DOLARES AMERICANOS";
                    break;
                case "2":
                    singular = "BOLIVIANO";
                    plural = "BOLIVIANOS";
                    break;
                case "3":
                    singular = "PESO CHILENO";
                    plural = "PESOS CHILENOS";
                    break;
                case "4":
                    singular = "EURO";
                    plural = "EUROS";
                    break;
            }
            var literal = numeroALetras(0, {
                plural: plural,
                singular: singular,
                centPlural: "", //CENTAVOS
                centSingular: "", //CENTAVO
            });
            if (literal != "") {
                $("#literal").html(literal);
            }
        }
    });
}
function obtieneDatosGUIA() {
    var crt = $("[name=GUIAbuscar]").val();
    var _token = $("input[name=_token]").val();
    //var urlDomain = '../logistica/obtener';
    console.log(crt);
    var urlDomain =
        window.location.pathname == "/contabilidad/createnota"
            ? "../guiaflete/obtenerguiaflete"
            : "../../guiaflete/obtenerguiaflete";
            // window.location.pathname == "/contabilidad/createnota"
            // ? "../logistica/obtener"
            // : "../../logistica/obtener"; // '../proveedor/obtener'
    $.ajax({
        type: "post",
        url: urlDomain,
        data: { _token: _token, crt: crt },
    }).done(function (res) {
    console.log("resultado: ",res);
        var guia = JSON.parse(res);
        if (guia[0] != undefined || guia[0] != null) {
            $("[name=NombreCliente]").val(guia[0].DestinatarioNombre);
            $("[name=DireccionCliente]").val(guia[0].DestinatarioDireccion);
            $("[name=PaisCliente]").val(guia[0].PaisDestino);
            $("[name=TelefonoCliente]").val(guia[0].TelefonoCliente);
            $("[name=idCliente]").val(guia[0].idCliente);
           // $("[name=IdCartaporte]").val(guia[0].id);

            $("[name=IdGuia]").val(guia[0].id);
            $("[name=Monto1]").val(guia[0].TotalGastos);

            $("#CRT").html(guia[0].CRT);
            $("#origen").html(
                guia[0].PaisOrigen + "-" + guia[0].LocalidadOrigen
            );
            $("#destino").html(
                guia[0].PaisDestino + "-" + guia[0].LocalidadDestino
            );
        $("#exportador").html(guia[0].RemitenteNombre);
            $("#importador").html(guia[0].DestinatarioNombre);
            if (guia[0].Monto1 != null) {
                var TotalGasto =
                    parseFloat(guia[0].Monto1) +
                    parseFloat(guia[0].Monto2) +
                    parseFloat(guia[0].Monto3) +
                    parseFloat(guia[0].Monto4) +
                    parseFloat(guia[0].Monto5);
                $("#montgastos").val(parseFloat(TotalGasto).toFixed(2));
                $("#totalgastos").val(parseFloat(TotalGasto).toFixed(2));
                $("[name=Descripcion1]").val(
                    "Servicio de Transporte por Tramo"
                );

                // Selecciona la moneda
                switch (guia[0].Moneda1) {
                    case "USD":
                        $("[name=idMoneda]").val("1");
                        break; //1
                    case "BOB":
                        $("[name=idMoneda]").val("2");
                        break; //2
                    case "COP":
                        $("[name=idMoneda]").val("3");
                        break; //3
                    case "EUR":
                        $("[name=idMoneda]").val("4");
                        break; //3
                }

                // Actualizar total
                sumaGastosContables();
                var moneda = $("[name=idMoneda] option:selected").text();
                var idmoneda = $("[name=idMoneda] option:selected").val();
                var singular = "";
                var plural = "";
                switch (idmoneda) {
                    case "1":
                        singular = "DOLAR AMERICANO";
                        plural = "DOLARES AMERICANOS";
                        break;
                    case "2":
                        singular = "BOLIVIANO";
                        plural = "BOLIVIANOS";
                        break;
                    case "3":
                        singular = "PESO CHILENO";
                        plural = "PESOS CHILENOS";
                        break;
                    case "4":
                        singular = "EURO";
                        plural = "EUROS";
                        break;
                }
                var literal = numeroALetras($("input[name=Total]").val(), {
                    plural: plural,
                    singular: singular,
                    centPlural: "", //CENTAVOS
                    centSingular: "", //CENTAVO
                });
                if (literal != "") {
                    $("#literal").html(literal);
                }
            }
        } else {
            Swal.fire(
                "GUIA no encontrado!",
                "No se ha encontrado el N° de Guia de flete.",
                "warning"
            );
            $("[name=NombreCliente]").val("");
            $("[name=DireccionCliente]").val("");
            $("[name=PaisCliente]e").val("");
            $("[name=TelefonoCliente]").val("");
            $("#CRT").html("");
            $("#origen").html("");
            $("#destino").html("");
            $("#exportador").html("");
            $("#importador").html("");
            $("#montgastos").val(parseFloat(0).toFixed(2));
            $("#totalgastos").val(parseFloat(0).toFixed(2));
            $("[name=Total]").val(parseFloat(0).toFixed(2));
            $("[name=Descripcion1]").val("");

            var moneda = $("[name=idMoneda] option:selected").text();
            var idmoneda = $("[name=idMoneda] option:selected").val();
            var singular = "";
            var plural = "";
            switch (idmoneda) {
                case "1":
                    singular = "DOLAR AMERICANO";
                    plural = "DOLARES AMERICANOS";
                    break;
                case "2":
                    singular = "BOLIVIANO";
                    plural = "BOLIVIANOS";
                    break;
                case "3":
                    singular = "PESO CHILENO";
                    plural = "PESOS CHILENOS";
                    break;
                case "4":
                    singular = "EURO";
                    plural = "EUROS";
                    break;
            }
            var literal = numeroALetras(0, {
                plural: plural,
                singular: singular,
                centPlural: "", //CENTAVOS
                centSingular: "", //CENTAVO
            });
            if (literal != "") {
                $("#literal").html(literal);
            }
        }
    });
}
$( "#search_product" ).autocomplete({
    source: function(request, response) {
      //  var price_group = $('#price_group').val() || ''; // Utiliza el valor de price_group si existe, de lo contrario, usa una cadena vacía
        console.log('Ingresado: ' + request.term);

        $.getJSON("/guiafletes/listas", { term: request.term }, function(data) {
            if (data.length === 0) {
                $('#pos_table').empty(); // Vacía la tabla si no hay resultados
                alert('Guía no encontrada');
            } else {
                console.log('Resultado: ' + data);
                updateResultsTable(data); // Llena la tabla con los resultados obtenidos
            }
        });
    },
    minLength: 1,
   select: function(evento, selected) {
    //console.log(selected.item.value);
        // Actualizar campo oculto
        $('#price_group').val(selected.item.value);
    }
});

var filaActual = 0;

function updateResultsTable(data) {
    var tableBody = $('#pos_table tbody');

    // Recorremos los datos y agregamos cada fila a la tabla
    //$.each(data, function(index, item) {
        var row = '<tr>' +
                  '<td>' + (data.NumeroFlete || '') + '</td>' +
                  '<td>' + (data.DestinatarioNombre || '') + '</td>' +
                  '<td>' + (data.CantidadClaseBulto || '') + '</td>' +
                  '<td>' + (data.RemitenteNombre || '') + '</td>' +
                  '<td>' + (data.DestinatarioLugar || '') + '</td>' +
                  '<td>' + (data.TotalBulto || '') + '</td>' +
                  '<td>' + (data.CRT || '') + '</td>' +
                  '<td><a href="#" class="eliminar-btn"><i class="fas fa-trash"></i></a></td>' +
                  '</tr>';

        // Agregamos la nueva fila al final de la tabla
        tableBody.append(row);

        // Agregamos un evento para eliminar la fila al hacer clic en el ícono de eliminar
   /*     $('.eliminar-btn').eq(filaActual).click(function (e) {
            e.preventDefault();
            $(this).closest('tr').remove();
        });*/

        filaActual++; // Incrementamos la variable para mantener un registro de las filas
   // });
}

/**recolectar los datos ingresados en la tabla */
function collectDataFromTable() {
    var data = [];

    $('#pos_table tbody tr').each(function () {
        var row = {};
        row.NumeroFlete = $(this).find('td:eq(0)').text();
        row.DestinatarioNombre = $(this).find('td:eq(1)').text();
        row.CantidadClaseBulto = $(this).find('td:eq(2)').text();
        row.RemitenteNombre = $(this).find('td:eq(3)').text();
        row.DestinatarioLugar = $(this).find('td:eq(4)').text();
        row.TotalBulto = $(this).find('td:eq(5)').text();
        row.CRT = $(this).find('td:eq(6)').text();

        data.push(row);
    });

    return data;
}
//***guardar datos de la consolidacionguia en la bd */
$('#guardar_btn').click(function () {
    var datos = collectDataFromTable();
    $.ajax({
        type: 'POST',
        url: '{{ route("guardarDatos") }}', // Utiliza la ruta definida en tus rutas web.php
        data: { datos: JSON.stringify(datos) }, // Enviar datos como JSON
        success: function (response) {
            // Procesar la respuesta del servidor (puede ser un mensaje de éxito o error)
            console.log(response);
        }
    });
});
$(document).on('click', '.eliminar-btn', function() {
    if (confirm("¿Estás seguro de que deseas eliminar esta fila?")) {
        $(this).closest('tr').remove();
    }
});


$( "#searchp2" ).autocomplete({
    source: function(request, response) {
      //  var price_group = $('#price_group').val() || ''; // Utiliza el valor de price_group si existe, de lo contrario, usa una cadena vacía
        console.log('Ingresado: ' + request.term);

        $.getJSON("/guiafletes/buscar", { term: request.term }, function(data) {
            if (data.length === 0) {
                $('#pos_table').empty(); // Vacía la tabla si no hay resultados
                alert('Guía no encontrada');
            } else {
                console.log('Resultado: ' + data);
                updateProducts(data); // Llena la tabla con los resultados obtenidos
            }
        });
    },
    minLength: 1,
   select: function(evento, selected) {
    //console.log(selected.item.value);
        // Actualizar campo oculto
        $('#price_group').val(selected.item.value);
    }
});

function updateProducts(data) {
    var tableBody = $('#pos_table tbody');

    // Recorremos los datos y agregamos cada fila a la tabla
    //$.each(data, function(index, item) {
        var row = '<tr>' +
                  '<td>' + (data.NumeroFlete || '') + '</td>' +
                  '<td>' + (data.DestinatarioNombre || '') + '</td>' +
                  '<td>' + (data.CantidadClaseBulto || '') + '</td>' +
                  '<td>' + (data.RemitenteNombre || '') + '</td>' +
                  '<td>' + (data.DestinatarioLugar || '') + '</td>' +
                  '<td>' + (data.TotalBulto || '') + '</td>' +
                  '<td>' + (data.CRT || '') + '</td>' +
                  '<td><a href="#" class="eliminar-btn"><i class="fas fa-trash"></i></a></td>' +
                  '</tr>';

        // Agregamos la nueva fila al final de la tabla
        tableBody.append(row);

        // Agregamos un evento para eliminar la fila al hacer clic en el ícono de eliminar
   /*     $('.eliminar-btn').eq(filaActual).click(function (e) {
            e.preventDefault();
            $(this).closest('tr').remove();
        });*/

        filaActual++; // Incrementamos la variable para mantener un registro de las filas
   // });
}
