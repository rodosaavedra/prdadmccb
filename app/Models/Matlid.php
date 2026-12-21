<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Matlid extends Model
{
    use HasFactory;
    protected $fillable = [
    'maTlidCod',
    'maTlidNom',
    'maTlidDesc',
    'maTlidBaja'];
    protected $primaryKey = 'maTlidCod';
    public $timestamps = false;
}
