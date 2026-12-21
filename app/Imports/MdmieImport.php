<?php

namespace App\Imports;

use App\Models\Mdmie;
use Maatwebsite\Excel\Concerns\ToModel;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MdmieImport implements ToModel
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        return new Mdmie([
            'mdMieNmie'=>$row[0],
            'mdMieDir'=>$row[1],
            'mdMieTelf'=>$row[2],
            'mdMieCI'=>$row[3],
            'mdMieEciv'=>$row[4],
            'mdMieSexo'=>$row[5],
            'mdMieFnac'=>$row[6],
            'mdMieFconv'=>$row[7]
        ]);
    }
}
