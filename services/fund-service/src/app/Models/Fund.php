<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Fund extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'funds';
    protected $primaryKey = '_id';
    public    $incrementing = false;
    protected $keyType = 'string';
    protected $guarded = [];
    public    $timestamps = false;
}
