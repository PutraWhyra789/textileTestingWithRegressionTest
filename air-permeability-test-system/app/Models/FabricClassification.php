<?php

namespace App\Models;

use App\Enums\FabricClassificationLabel;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FabricClassification extends Model
{
    use HasFactory;
    use HasUuids;

    protected $table = 'fabric_classifications';

    protected $primaryKey = 'classification_id';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'label',
        'ap_range_min',
        'ap_range_max',
        'display_color',
    ];

    protected function casts(): array
    {
        return [
            'label' => FabricClassificationLabel::class,
            'ap_range_min' => 'decimal:2',
            'ap_range_max' => 'decimal:2',
        ];
    }

    public function testResults(): HasMany
    {
        return $this->hasMany(TestResult::class, 'classification_id', 'classification_id');
    }
}
