<?php

declare(strict_types=1);

namespace Cms89\Events\Application;

use Cms89\Cms\Media\Contracts\MediaLibrary;
use Cms89\Cms\Shared\Error\UserFacingError;
use Cms89\Events\Domain\EventCover;
use Symfony\Component\HttpFoundation\File\UploadedFile;

final readonly class EventCoverMedia
{
    public function __construct(private MediaLibrary $media)
    {
    }

    public function upload(UploadedFile $file, string $alt): EventCover
    {
        $asset = $this->media->upload($file->getPathname(), $file->getClientOriginalName());

        return new EventCover($asset->id, $alt);
    }

    public function validateSelection(?EventCover $candidate, ?EventCover $current): ?EventCover
    {
        if (null !== $candidate && $candidate->assetId !== $current?->assetId) {
            $asset = $this->media->find($candidate->assetId);
            if (null === $asset || 'image' !== $asset->kind || $asset->archived || null === $this->media->binary($candidate->assetId)) {
                throw new UserFacingError('Choose an available image from the media library.');
            }
        }

        return $candidate;
    }
}
