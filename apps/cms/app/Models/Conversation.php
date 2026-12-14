<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    protected $fillable = ['community_id', 'low_id', 'high_id', 'name'];

    public function low(): BelongsTo
    {
        return $this->belongsTo(User::class, 'low_id');
    }

    public function high(): BelongsTo
    {
        return $this->belongsTo(User::class, 'high_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }
}
