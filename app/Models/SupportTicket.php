<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SupportTicket extends Model
{
    public const CATEGORIES = ['hardware', 'software', 'red', 'otros'];

    public const PRIORITIES = ['baja', 'media', 'alta'];

    public const STATUSES = ['pendiente', 'en proceso', 'resuelto'];

    protected $fillable = ['title', 'description', 'category', 'priority', 'status'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
