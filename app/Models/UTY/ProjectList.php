<?php

namespace App\Models\UTY;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProjectList extends Model
{
    protected $table = 'tb_uty_project_list';

    protected $fillable = [
        'desc',
        'remarks',
        'due_date',
        'status',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'updated_by');
    }
}