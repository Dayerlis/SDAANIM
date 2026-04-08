<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HistorialMedico extends Model
{
    protected $table = 'historial_medico';
    protected $primaryKey = 'Hist_id';
    public $timestamps = false;
    protected $guarded = [];
}
