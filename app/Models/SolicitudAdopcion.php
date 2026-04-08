<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolicitudAdopcion extends Model
{
    protected $table = 'solicitud_adopcion';
    protected $primaryKey = 'Soli_id';
    public $timestamps = false;
    protected $guarded = [];
}
