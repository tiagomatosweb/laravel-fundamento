<?php

namespace App\Models;

use App\Events\CarCreated;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Car extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['name', 'make', 'model', 'year'];

    // protected $dispatchesEvents = [
    //     'created' => CarCreated::class,
    // ];

    protected static function booted()
    {
        // static::addGlobalScope('carOfTheYear', function (Builder $builder) {
        //     $builder->where('year', '>=', '2000');
        // });

        // static::created(function($car) {
        //     dd($car);
        // });
    }

    public function scopeCarOfTheYear($query, $year = null)
    {
        return $query->where('year', $year ?? date('Y'));
    }

}
