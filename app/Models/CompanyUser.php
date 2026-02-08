<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanyUser extends Model
{
    protected $table = 'company_user';

    protected $fillable = [
        'company_id',
        'user_id',
        'is_captain',
        'created_at',
        'updated_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
            'is_captain' => 'boolean'
        ];
    }

    public function companies(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function users(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
