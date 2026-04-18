<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TestSession extends Model
{
    use HasFactory;
    use HasUuids;

    protected $table = 'test_sessions';

    protected $primaryKey = 'session_id';

    public $incrementing = false;

    protected $keyType = 'string';

    public const CREATED_AT = 'started_at';

    public const UPDATED_AT = 'ended_at';

    protected $fillable = [
        'user_id',
        'is_active',
        'started_at',
        'ended_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'session_id';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'user_id');
    }

    public function parameters(): HasMany
    {
        return $this->hasMany(TestParameter::class, 'session_id', 'session_id');
    }

    public function results(): HasMany
    {
        return $this->hasMany(TestResult::class, 'session_id', 'session_id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(TestHistory::class, 'session_id', 'session_id');
    }

    public function exportReports(): HasMany
    {
        return $this->hasMany(ExportReport::class, 'session_id', 'session_id');
    }
}
