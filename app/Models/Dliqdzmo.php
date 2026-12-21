<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dliqdzmo extends Model
{
    use HasFactory;
    protected $fillable = [
        'id_liqdzmo', // Asegúrate de agregar cualquier otra columna que necesites aquí
        'id_dzmo',
        'codmbro',
        'mes',
        'nrodom',
        'importe',
    ];
}
