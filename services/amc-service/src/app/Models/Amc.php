<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Amc extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'amcs';
    protected $primaryKey = '_id';
    public    $incrementing = false;
    protected $keyType = 'string';
    protected $guarded = [];
    public    $timestamps = false;
}
