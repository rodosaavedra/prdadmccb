<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>LISTA DE MEMBRESIA</title>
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
            <h4 style="text-align: center"><strong>LISTA DE LIDERES POR DEPARTAMENTOS</strong></h4>
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>FAMILIA</th>
                        <th>NOMBRE Y APELLIDO</th>
                        <th>PARENTEZCO</th>
                        <th>FECHA NAC.</th>
                        <th>TELEFONO</th>
                        <th>DIRECCION</th>
                    </tr>
                </thead>
                <?php $cont = 1;
                $lid = ""; ?>
                <tbody>
                    @foreach ($familias as $ld)
                        <tr>
                            <?php echo ( $ld->mdFamDfam == $lid ? '<td></td>' : '<td>'. $cont .'</td>')?>
                            <?php echo ( $ld->mdFamDfam == $lid ? '<td></td>' : '<td>'. $ld->mdFamDfam .'</td>')?>
                            <td>{{ $ld->mdMieNmie }}</td>
                            <td>{{ $ld->mdMieParen }}</td>
                            <td>{{ $ld->mdMieFnac }}</td>
                            <td>{{ $ld->mdMieTelf }}</td>
                            <td>{{ $ld->mdMieDir }}</td>
                            <?php if($lid != $ld->mdFamDfam){ $cont++; $lid = $ld->mdFamDfam;}?>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </main>

</body>

</html>
