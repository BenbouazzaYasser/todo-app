<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    public const STATUS_EN_COURS = 'en_cours';

    public const STATUS_TERMINEE = 'terminee';

    protected $fillable = [
        'title',
        'description',
        'status',
    ];

    public function isTerminee(): bool
    {
        return $this->status === self::STATUS_TERMINEE;
    }
}
