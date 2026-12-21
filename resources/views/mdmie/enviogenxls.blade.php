<table>
    <thead>
    <tr>
        <th>Codigo</th>
        <th>Nombres</th>
        <th>C. Iden.</th>
        <th>Direccion</th>
        <th>Telefono</th>
        <th>Fecha Nac.</th>
        <th>Lugar Nac.</th>
        <th>Estado civil</th>
        <th>Fecha Conv.</th>
        <th>Lugar Conv.</th>
        <th>Fecha Bautiz.</th>
        <th>Lugar Bautiz.</th>
        <th>Clasif.</th>
    </tr>
    </thead>
    <tbody>

    @foreach($rlistas as $l)
        <tr>
            <td>{{ $l->mdMieCmie }}</td>
            <td>{{ $l->mdMieNmie }}</td>
            <td>{{ $l->mdMieCI }}</td>
            <td>{{ $l->mdMieDir }}</td>
            <td>{{ $l->mdMieTelf }}</td>
            <td>{{ $l->mdMieFnac }}</td>
            <td>{{ $l->mdMieLnac }}</td>
            <td>{{ $l->mdMieEciv }}</td>
            <td>{{ $l->mdMieFConv }}</td>
            <td>{{ $l->mdMieLConv }}</td>
            <td>{{ $l->mdMieFBau }}</td>
            <td>{{ $l->mdMieLBau }}</td>
            <td>{{ $l->mdMieClas }}</td>
        </tr>
    @endforeach
    </tbody>
</table>
