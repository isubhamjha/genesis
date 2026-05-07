<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class User extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'users';
    protected $guarded = [];
    protected $hidden = ['password_hash'];
    public    $timestamps = true;
}
