<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;

class EmployeeAnalyticsEvent extends Model
{
    public const EVENT_CARD_VIEW = 'card_view';
    public const EVENT_VCARD_DOWNLOAD = 'vcard_download';
    public const EVENT_QR_DOWNLOAD = 'qr_download';
    public const EVENT_WHATSAPP_CLICK = 'whatsapp_click';
    public const EVENT_CALL_CLICK = 'call_click';
    public const EVENT_EMAIL_CLICK = 'email_click';

    public const EVENT_TYPES = [
        self::EVENT_CARD_VIEW,
        self::EVENT_VCARD_DOWNLOAD,
        self::EVENT_QR_DOWNLOAD,
        self::EVENT_WHATSAPP_CLICK,
        self::EVENT_CALL_CLICK,
        self::EVENT_EMAIL_CLICK,
    ];

    protected $fillable = [
        'employee_id',
        'event_type',
        'public_slug',
        'ip_hash',
        'user_agent_hash',
        'referer',
        'occurred_at',
    ];

    protected function casts(): array
    {
        return [
            'occurred_at' => 'datetime',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public static function isValidEventType(string $eventType): bool
    {
        return in_array($eventType, self::EVENT_TYPES, true);
    }
}
