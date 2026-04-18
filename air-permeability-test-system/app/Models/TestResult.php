<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TestResult extends Model
{
    use HasFactory;
    use HasUuids;

    protected $table = 'test_results';

    protected $primaryKey = 'result_id';

    public $incrementing = false;

    protected $keyType = 'string';

    public const CREATED_AT = 'calculated_at';

    public const UPDATED_AT = null;

    protected $fillable = [
        'param_id',
        'session_id',
        'ap_value_mms',
        'formula_used',
        'formula_substitution',
        'classification_id',
        'calculated_at',
    ];

    protected function casts(): array
    {
        return [
            'ap_value_mms' => 'decimal:2',
            'calculated_at' => 'datetime',
        ];
    }

    public function parameter(): BelongsTo
    {
        return $this->belongsTo(TestParameter::class, 'param_id', 'param_id');
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(TestSession::class, 'session_id', 'session_id');
    }

    public function classification(): BelongsTo
    {
        return $this->belongsTo(FabricClassification::class, 'classification_id', 'classification_id');
    }

    public function specificationTarget(): HasOne
    {
        return $this->hasOne(SpecificationTarget::class, 'result_id', 'result_id');
    }

    public function evaluation(): HasOne
    {
        return $this->hasOne(PassFailEvaluation::class, 'result_id', 'result_id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(TestHistory::class, 'result_id', 'result_id');
    }
}
