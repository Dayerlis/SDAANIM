<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeguimientoAdopcion extends Model
{
    protected $table = 'seguimiento_adopcion';
    protected $primaryKey = 'Segui_id';
    public $timestamps = false;
    protected $guarded = [];
}
