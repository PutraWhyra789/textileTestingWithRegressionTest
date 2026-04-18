<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TestHistory extends Model
{
    use HasFactory;
    use HasUuids;

    protected $table = 'test_histories';

    protected $primaryKey = 'history_id';

    public $incrementing = false;

    protected $keyType = 'string';

    public const CREATED_AT = 'recorded_at';

    public const UPDATED_AT = null;

    protected $fillable = [
        'session_id',
        'result_id',
        'evaluation_id',
        'sequence_no',
        'is_deleted',
        'recorded_at',
    ];

    protected function casts(): array
    {
        return [
            'is_deleted' => 'boolean',
            'recorded_at' => 'datetime',
        ];
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(TestSession::class, 'session_id', 'session_id');
    }

    public function result(): BelongsTo
    {
        return $this->belongsTo(TestResult::class, 'result_id', 'result_id');
    }

    public function evaluation(): BelongsTo
    {
        return $this->belongsTo(PassFailEvaluation::class, 'evaluation_id', 'evaluation_id');
    }

    public function exportHistoryItems(): HasMany
    {
        return $this->hasMany(ExportHistoryItem::class, 'history_id', 'history_id');
    }
}
