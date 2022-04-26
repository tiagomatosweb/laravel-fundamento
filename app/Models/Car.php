<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Car extends Model
{
    use HasFactory, SoftDeletes;

    // protected $table = 'carros';
    // protected $primaryKey = 'car_id';
    // public $incrementing = false;
    // protected $connection = 'mysql2';
    protected $fillable = ['name', 'make', 'model', 'year'];
    // protected $guarded = ['id', 'name'];
    // protected $attributes = [
    //     'name' => 'A1',
    //     'maintenance' => true,
    // ];

    // public $timestamps = false;
    // public const CREATED_AT = 'criado_em';
    // public const UPDATED_AT = null;

    // protected $dateFormat = 'Y-m-d';

}
