<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Клиент: из заявки с сайта (по номеру телефона) или заведённый вручную — звонок, Instagram, рекомендация. */
class Client extends Model
{
    protected $fillable = ['name', 'phone', 'messenger', 'address', 'status', 'source', 'measure_at', 'photos'];

    public const STATUSES = [
        'new' => 'Новый',
        'potential' => 'Потенциальный',
        'in_work' => 'В работе',
        'regular' => 'Постоянный',
        'refused' => 'Отказ',
    ];

    public const SOURCES = [
        'site' => 'Сайт (калькулятор)',
        'phone' => 'Звонок',
        'messenger' => 'Telegram / Viber',
        'instagram' => 'Instagram',
        'referral' => 'Рекомендация',
        'other' => 'Другое',
    ];

    protected function casts(): array
    {
        return ['measure_at' => 'datetime', 'photos' => 'array'];
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ClientComment::class);
    }

    public function leads(): HasMany
    {
        return $this->hasMany(Lead::class);
    }
}
