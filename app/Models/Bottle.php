<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Bottle extends Model
{
    /** @use HasFactory<\Database\Factories\BottleFactory> */
    use HasFactory;

    protected $fillable = ['name', 'description', 'img_url'];
    
    protected function imgUrl(): Attribute
    {
        return Attribute::get(fn ($value) => $value ? asset('bottles/' . $value) : null);
    }
}
