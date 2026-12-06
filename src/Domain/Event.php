<?php

declare(strict_types=1);

namespace Cms89\Events\Domain;

use App\Shared\Error\UserFacingError;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'plugin_events')]
#[ORM\Index(name: 'events_status_starts', columns: ['status', 'starts_at'])]
#[ORM\Index(name: 'events_organizer_starts', columns: ['organizer_reference', 'starts_at'])]
#[ORM\Index(name: 'events_cover_asset', fields: ['coverAssetId'])]
class Event
{
    #[ORM\Id]
    #[ORM\Column(length: 32)]
    private string $id;

    #[ORM\Column(length: 32, nullable: true)]
    private ?string $organizerReference;

    #[ORM\Column(length: 160)]
    private string $organizerName;

    #[ORM\Column(length: 160)]
    private string $title;

    #[ORM\Column(type: 'text')]
    private string $description;

    #[ORM\Column(length: 255)]
    private string $location;

    #[ORM\Column]
    private \DateTimeImmutable $startsAt;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $endsAt;

    #[ORM\Column(options: ['default' => false])]
    private bool $timeUnconfirmed = false;

    #[ORM\Column(length: 2048, nullable: true)]
    private ?string $url;

    #[ORM\Column(length: 69, nullable: true)]
    private ?string $coverAssetId = null;

    #[ORM\Column(length: 255, nullable: true)]
    private ?string $coverAlt = null;

    #[ORM\Column(length: 12, enumType: EventStatus::class)]
    private EventStatus $status;

    #[ORM\Version]
    #[ORM\Column(type: 'integer', options: ['default' => 1])]
    private int $version = 1;

    #[ORM\Column]
    private \DateTimeImmutable $updatedAt;

    public function __construct(
        EventDetails $details,
        ?string $organizerReference,
        string $organizerName,
        EventStatus $status,
    ) {
        $this->id = bin2hex(random_bytes(16));
        $this->organizerReference = $organizerReference;
        $this->organizerName = $organizerName;
        $this->edit($details, $status);
    }

    public function edit(EventDetails $details, EventStatus $status): void
    {
        $utc = new \DateTimeZone('UTC');
        $this->title = $details->title;
        $this->description = $details->description;
        $this->location = $details->location;
        $this->startsAt = ($details->startsAt ?? throw new UserFacingError('Choose an event start date.'))->setTimezone($utc);
        $this->timeUnconfirmed = $details->timeUnconfirmed;
        $this->endsAt = $this->timeUnconfirmed ? null : $details->endsAt?->setTimezone($utc);
        $this->url = $details->url;
        $this->setStatus($status);
    }

    public function setStatus(EventStatus $status): void
    {
        $this->status = $status;
        $this->updatedAt = new \DateTimeImmutable('now', new \DateTimeZone('UTC'));
    }

    public function cover(): ?EventCover
    {
        return null === $this->coverAssetId ? null : new EventCover($this->coverAssetId, $this->coverAlt ?? '');
    }

    public function setCover(?EventCover $cover): void
    {
        $this->coverAssetId = $cover?->assetId;
        $this->coverAlt = $cover?->alt;
    }

    public function id(): string
    {
        return $this->id;
    }

    public function organizerReference(): ?string
    {
        return $this->organizerReference;
    }

    public function organizerName(): string
    {
        return $this->organizerName;
    }

    public function status(): EventStatus
    {
        return $this->status;
    }

    public function version(): int
    {
        return $this->version;
    }

    public function details(): EventDetails
    {
        $utc = new \DateTimeZone('UTC');

        return new EventDetails($this->title, $this->description, $this->location,
            new \DateTimeImmutable($this->startsAt->format('Y-m-d H:i:s'), $utc),
            null === $this->endsAt ? null : new \DateTimeImmutable($this->endsAt->format('Y-m-d H:i:s'), $utc),
            $this->url, $this->timeUnconfirmed);
    }
}
