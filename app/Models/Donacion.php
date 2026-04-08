<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donacion extends Model
{
    protected $table = 'donacion';
    protected $primaryKey = 'Don_id';
    public $timestamps = false;
    protected $guarded = [];
}
