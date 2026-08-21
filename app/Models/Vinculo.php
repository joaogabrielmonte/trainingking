<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vinculo extends Model
{
    protected $table = 'vinculos';

    protected $fillable = [
        'paciente_id',
        'profissional_id',
        'iniciado_em',
        'encerrado_em',
    ];

    protected function casts(): array
    {
        return [
            'iniciado_em' => 'datetime',
            'encerrado_em' => 'datetime',
        ];
    }

    public function paciente(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paciente_id');
    }

    public function profissional(): BelongsTo
    {
        return $this->belongsTo(User::class, 'profissional_id');
    }

    public function scopeAtivos(Builder $query): Builder
    {
        return $query->whereNull('encerrado_em');
    }
}
