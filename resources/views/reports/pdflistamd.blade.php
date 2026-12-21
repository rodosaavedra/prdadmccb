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
            <h4 style="text-align: center"><strong>LISTA DE MEMBRESIA POR DEPARTAMENTOS</strong></h4>
            <h4 style="text-align: center"><strong>DEPARTAMENTO/MINISTERIO: {{ $dep->maDepNdep }}</strong></h4>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>NOMBRE Y APELLIDO</th>
                        <th>DIRECCION</th>
                        <th>TELEFONO</th>
                        <th>FECHA DE NAC.</th>
                        <th>FECHA DE CONV.</th>
                        <th>CARNET DE ID.</th>
                        <th>TIPO MEMBRESIA</th>
                        <th>NOTAS</th>
                    </tr>
                </thead>
                <?php $cont = 1;?>
                <tbody>
                    @foreach ($miegrp as $ld)
                        <tr>
                            <?php echo ('<td>'. $cont .'</td>')?>
                            <td>{{ $ld->mdMieNmie }}</td>
                            <td>{{ $ld->mdMieDir }}</td>
                            <td>{{ $ld->mdMieTelf }}</td>
                            <td>{{ $ld->mdMieFnac }}</td>
                            <td>{{ $ld->mdMieFConv }}</td>
                            <td>{{ $ld->mdMieCI }}</td>
                            <td>{{ $ld->mdMieDepTmie}}</td>
                            <td>{{ $ld->mdMieDepNotas}}</td>
                            <?php $cont++; ?>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>

</body>

</html>
