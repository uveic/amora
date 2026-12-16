<?php

namespace Amora\Core\Module\Analytics\Model;

use Amora\Core\Module\Analytics\Value\EventType;
use Amora\Core\Util\DateUtil;
use DateTimeImmutable;

readonly class EventProcessedDenormalised
{
    public function __construct(
        public int $rawId,
        public EventType $type,
        public int $userId,
        public int $sessionId,
        public string $url,
        public DateTimeImmutable $createdAt,
        public ?string $referrer = null,
        public ?string $languageIsoCode = null,
        public ?string $platform = null,
        public ?string $browser = null,
        public ?string $ip = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            rawId: isset($data['event_processed_raw_id']) ? (int)$data['event_processed_raw_id'] : null,
            type: EventType::from($data['event_processed_type_id']),
            userId: $data['event_processed_user_id'] ?? null,
            sessionId: $data['event_processed_session_id'] ?? null,
            url: $data['event_processed_url'],
            createdAt: DateUtil::convertStringToDateTimeImmutable($data['event_processed_created_at']),
            referrer: $data['event_processed_referrer'] ?? null,
            languageIsoCode: $data['event_processed_language_iso_code'] ?? null,
            platform: $data['event_processed_platform'] ?? null,
            browser: $data['event_processed_browser'] ?? null,
            ip: $data['event_processed_ip'] ?? null,
        );
    }
}
