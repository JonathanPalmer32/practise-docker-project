<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Builder;
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class Reminder extends Model implements Auditable
{
    /** @use HasFactory<\Database\Factories\ReminderFactory> */
    use HasFactory;
    use SoftDeletes;
    use AuditableTrait;

    protected $fillable = ['user_id', 'title', 'body', 'remind_at', 'sent_at'];

    protected function casts(): array
    {
        return [
            'remind_at' => 'datetime',
            'sent_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Reminders that are due and haven't been emailed yet. */
    public function scopeDue(Builder $query): Builder
    {
        return $query->whereNull('sent_at')->where('remind_at', '<=', now());
    }
}
