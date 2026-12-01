<?php

namespace App\Models\UTY;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class FindingAbnormality extends Model
{
    protected $table = 'tb_uty_finding_abnormality';

    protected $fillable = [
        'problem',
        'desc',
        'remarks',
        'status',
        'due_date',
        'photo_before',
        'photo_after',
        'process_status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'photo_before' => 'array',
        'photo_after'  => 'array',
        'due_date'     => 'date',
    ];

    /**
     * Relasi ke user pembuat
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Relasi ke user yang terakhir update
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}