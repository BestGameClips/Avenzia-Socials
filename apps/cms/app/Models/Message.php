<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    protected $fillable = ['author_id', 'client_id', 'body'];

    protected function casts(): array
    {
        return ['deleted' => 'boolean', 'revision' => 'integer'];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function payload(): array
    {
        return [
            'id' => $this->id,
            'client_id' => $this->client_id,
            'body' => $this->body,
            'deleted' => $this->deleted ?? false,
            'revision' => $this->revision ?? 1,
            'author' => $this->author->profile(),
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}
