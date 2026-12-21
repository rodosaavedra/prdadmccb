<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>LISTA DE MEMBRESIA POR GRUPO FAMILIAR</title>
    {{-- <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css"
        integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous"> --}}
    <style>
        @page {
            margin: 0cm 0cm;
            font-size: 10px;
        }

        body {
            margin: 3cm 2cm 2cm;
        }

        header {
            position: fixed;
            top: 0cm;
            left: 0cm;
            right: 0cm;
            height: 2cm;
            background-color: #46C66B;
            color: white;
            text-align: center;
            line-height: 30px;
        }

        footer {
            position: fixed;
            bottom: 0cm;
            left: 0cm;
            right: 0cm;
            height: 2cm;
            background-color: #46C66B;
            color: white;
            text-align: center;
            line-height: 35px;
        }

    </style>
</head>

<body>

    <main>
        <div class="container">
            <h4 style="text-align: center"><strong>LISTA DE MEMBRESIA POR GRUPO</strong></h4>
            <h4 style="text-align: center"><strong>GRUPO FAMILIAR NRO: {{ $mggrpid }}</strong></h4>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>NOMBRE Y APELLIDO</th>
                        <th>CARGO</th>
                        <th>DIRECCION</th>
                        <th>TELEFONO</th>
                        <th>FECHA DE NAC.</th>
                        <th>FECHA DE CONV.</th>
                        <th>CLASIF.</th>
                    </tr>
                </thead>
                <?php $cont = 1;?>
                <tbody>
                    @foreach ($miegrp as $ld)
                        <tr>
                            <?php echo ('<td>'. $cont .'</td>')?>
                            <td>{{ $ld->mgGrpMieNmie }}</td>
                            <td>{{ $ld->mgGrpMieCargo }}</td>
                            <td>{{ $ld->mgGrpMieDir }}</td>
                            <td>{{ $ld->mgGrpMieTelf }}</td>
                            <td>{{ $ld->mgGrpMieFnac }}</td>
                            <td>{{ $ld->mgGrpMieFconv }}</td>
                            <td>{{ $ld->mgGrpMieClas}}</td>
                            <?php $cont++; ?>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>

</body>

</html>
