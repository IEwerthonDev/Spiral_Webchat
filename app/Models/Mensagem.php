<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mensagem extends Model
{
    use HasFactory;

    protected $table = 'mensagems';

    protected $fillable = ['de', 'para', 'conteudo'];

    protected $casts = [
        'de' => 'integer',
        'para' => 'integer',
    ];

    public function scopeConversaEntre(Builder $query, int $usuarioA, int $usuarioB): Builder
    {
        return $query->where(function (Builder $q) use ($usuarioA, $usuarioB) {
            $q->where('de', $usuarioA)->where('para', $usuarioB);
        })->orWhere(function (Builder $q) use ($usuarioA, $usuarioB) {
            $q->where('de', $usuarioB)->where('para', $usuarioA);
        });
    }
}
