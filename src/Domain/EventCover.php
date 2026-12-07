<?php

declare(strict_types=1);

namespace Cms89\Events\Domain;

use Cms89\Cms\Shared\Error\UserFacingError;

final readonly class EventCover
{
    public const string ID_FORMAT = '[a-f0-9]{64}\.(?:jpg|png|webp)';
    public const int ALT_LIMIT = 255;

    public string $alt;

    public function __construct(public string $assetId, string $alt = '')
    {
        if (!preg_match('/\A'.self::ID_FORMAT.'\z/', $assetId) || mb_strlen($alt) > self::ALT_LIMIT) {
            throw new UserFacingError('Choose an image from the media library and add a short image description.');
        }
        $this->alt = trim($alt);
    }
}
