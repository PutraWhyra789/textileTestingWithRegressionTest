<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExportHistoryItem extends Model
{
    use HasFactory;
    use HasUuids;

    protected $table = 'export_history_items';

    protected $primaryKey = 'export_item_id';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $fillable = [
        'export_id',
        'history_id',
    ];

    public function exportReport(): BelongsTo
    {
        return $this->belongsTo(ExportReport::class, 'export_id', 'export_id');
    }

    public function history(): BelongsTo
    {
        return $this->belongsTo(TestHistory::class, 'history_id', 'history_id');
    }
}
