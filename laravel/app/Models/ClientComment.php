<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Внутренний комментарий сотрудника к клиенту — на сайте не виден. */
class ClientComment extends Model
{
    protected $fillable = ['body', 'user_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
