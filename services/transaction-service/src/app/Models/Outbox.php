<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Outbox extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'outbox';
    protected $guarded = [];
    public    $timestamps = false;

    public static function emit(string $topic, string $eventType, array $payload): void
    {
        self::create([
            'topic'          => $topic,
            'event_type'     => $eventType,
            'event_id'       => bin2hex(random_bytes(8)),
            'schema_version' => 1,
            'payload'        => $payload,
            'published'      => false,
            'created_at'     => now()->toIso8601String(),
        ]);
    }
}
