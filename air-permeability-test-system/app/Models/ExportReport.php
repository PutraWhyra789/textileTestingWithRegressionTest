<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExportReport extends Model
{
    use HasFactory;
    use HasUuids;

    protected $table = 'export_reports';

    protected $primaryKey = 'export_id';

    public $incrementing = false;

    protected $keyType = 'string';

    public const CREATED_AT = 'generated_at';

    public const UPDATED_AT = null;

    protected $fillable = [
        'session_id',
        'exported_by',
        'export_format',
        'export_method',
        'record_count',
        'file_content',
        'generated_at',
    ];

    protected function casts(): array
    {
        return [
            'record_count' => 'integer',
            'generated_at' => 'datetime',
        ];
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(TestSession::class, 'session_id', 'session_id');
    }

    public function exporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'exported_by', 'user_id');
    }

    public function exportHistoryItems(): HasMany
    {
        return $this->hasMany(ExportHistoryItem::class, 'export_id', 'export_id');
    }
}
