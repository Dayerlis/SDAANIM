<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarea extends Model
{
    protected $table = 'tarea';
    protected $primaryKey = 'Tar_id';
    public $timestamps = false;
    protected $guarded = [];
}
