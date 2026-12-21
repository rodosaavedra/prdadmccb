<?php

namespace App\Exports;

use App\Models\Mdmie;
use Maatwebsite\Excel\Concerns\FromCollection;

class CumpleExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Mdmie::all();
    }
}
