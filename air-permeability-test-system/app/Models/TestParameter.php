<?php

namespace App\Models;

use App\Enums\AirflowUnit;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class TestParameter extends Model
{
    use HasFactory;
    use HasUuids;

    protected $table = 'test_parameters';

    protected $primaryKey = 'param_id';

    public $incrementing = false;

    protected $keyType = 'string';

    public const UPDATED_AT = null;

    protected $fillable = [
        'session_id',
        'created_by',
        'sample_name',
        'test_area_cm2',
        'pressure_pa',
        'airflow_rate',
        'airflow_unit',
        'airflow_converted_mls',
        'default_area_applied',
        'default_pressure_applied',
    ];

    protected function casts(): array
    {
        return [
            'test_area_cm2' => 'decimal:4',
            'pressure_pa' => 'decimal:4',
            'airflow_rate' => 'decimal:4',
            'airflow_converted_mls' => 'decimal:4',
            'default_area_applied' => 'boolean',
            'default_pressure_applied' => 'boolean',
            'airflow_unit' => AirflowUnit::class,
        ];
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(TestSession::class, 'session_id', 'session_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }

    public function result(): HasOne
    {
        return $this->hasOne(TestResult::class, 'param_id', 'param_id');
    }
}
