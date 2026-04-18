<?php

namespace App\Models;

use App\Enums\PassFailStatus;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PassFailEvaluation extends Model
{
    use HasFactory;
    use HasUuids;

    protected $table = 'pass_fail_evaluations';

    protected $primaryKey = 'evaluation_id';

    public $incrementing = false;

    protected $keyType = 'string';

    public const CREATED_AT = 'evaluated_at';

    public const UPDATED_AT = null;

    protected $fillable = [
        'result_id',
        'spec_id',
        'status',
        'is_locked',
        'evaluated_at',
    ];

    protected function casts(): array
    {
        return [
            'is_locked' => 'boolean',
            'status' => PassFailStatus::class,
            'evaluated_at' => 'datetime',
        ];
    }

    public function result(): BelongsTo
    {
        return $this->belongsTo(TestResult::class, 'result_id', 'result_id');
    }

    public function specificationTarget(): BelongsTo
    {
        return $this->belongsTo(SpecificationTarget::class, 'spec_id', 'spec_id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(TestHistory::class, 'evaluation_id', 'evaluation_id');
    }
}
