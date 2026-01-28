<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    //доступные поля
    protected $fillable = ['title', 'description', 'status'];
}
