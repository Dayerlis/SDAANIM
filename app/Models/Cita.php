<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    protected $table = 'citas';
    protected $primaryKey = 'cita_id';
    public $timestamps = false;
    protected $guarded = [];
}
