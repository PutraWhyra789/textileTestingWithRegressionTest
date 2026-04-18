<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class SpecificationTarget extends Model
{
    use HasFactory;
    use HasUuids;

    protected $table = 'specification_targets';

    protected $primaryKey = 'spec_id';

    public $incrementing = false;

    protected $keyType = 'string';

    public const UPDATED_AT = null;

    protected $fillable = [
        'result_id',
        'set_by',
        'standard_ref',
        'min_value_mms',
        'max_value_mms',
    ];

    protected function casts(): array
    {
        return [
            'min_value_mms' => 'decimal:2',
            'max_value_mms' => 'decimal:2',
        ];
    }

    public function result(): BelongsTo
    {
        return $this->belongsTo(TestResult::class, 'result_id', 'result_id');
    }

    public function setter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'set_by', 'user_id');
    }

    public function evaluation(): HasOne
    {
        return $this->hasOne(PassFailEvaluation::class, 'spec_id', 'spec_id');
    }
}
