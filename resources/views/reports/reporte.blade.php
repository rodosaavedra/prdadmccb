<!DOCTYPE html>
<html lang="en">

<head>
    <title>Document</title>
    <style>
        table {
            font-family: arial, sans-serif;
            border-color: collapse;
            border-collapse: collapse;
            width: 100%;
            font-size: 10px;
        }

        td,
        th {
            border: 1px solid #dddddd;
            text-align: left;
            padding: 8px;
        }

        tr:nth-child(even) {
            background-color: #ffffff;
        }

    </style>
</head>

<body>
    <h2>LISTA DE LIDERES</h2>
    <table>

        <tr>
            <th>Nro.</th>
            <th>LIDER</th>
            <th>DEPARTAMENTO</th>
            <th>CARGO</th>
        </tr>
        <?php $cont = 1;
        $lid = ""; ?>
        @foreach ($lideres as $ld)

            <tr>
                <?php echo ( $ld->lider == $lid ? '<td></td>' : '<td>'. $cont .'</td>')?>
                <?php echo ( $ld->lider == $lid ? '<td></td>' : '<td>'. $ld->lider .'</td>')?>
                <td>{{ $ld->depto }}</td>
                <td>{{ $ld->cargo }}</td>
                <?php if($lid != $ld->lider){ $cont++; $lid = $ld->lider;}?>
            </tr>
        @endforeach

    </table>
</body>

</html>
