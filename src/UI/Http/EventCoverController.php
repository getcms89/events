<?php

declare(strict_types=1);

namespace Cms89\Events\UI\Http;

use Cms89\Cms\Media\Contracts\ImageVariants;
use Cms89\Cms\Media\Contracts\MediaLibrary;
use Cms89\Cms\Plugins\Contracts\PluginManager;
use Cms89\Cms\Shared\Error\UserFacingError;
use Cms89\Events\Application\DirectoryOrganizers;
use Cms89\Events\Domain\Events;
use Cms89\Events\EventsPlugin;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class EventCoverController extends AbstractController
{
    #[Route('/account/events/{id}/cover', name: 'events_owner_cover', requirements: ['id' => '[a-f0-9]{32}'], methods: ['GET'])]
    #[IsGranted('ROLE_USER')]
    public function __invoke(
        string $id,
        Events $events,
        DirectoryOrganizers $directory,
        PluginManager $plugins,
        MediaLibrary $media,
        ImageVariants $variants,
    ): BinaryFileResponse {
        if (!$plugins->isEnabled(EventsPlugin::ID) || null === ($event = $events->find($id))
            || !isset($directory->owned()[$event->organizerReference()])
            || null === ($cover = $event->cover()) || null === ($file = $media->binary($cover->assetId))) {
            throw $this->createNotFoundException();
        }
        try {
            $file = $variants->get($file, 640);
        } catch (UserFacingError) {
            // Serve the already-authorized original when a variant cannot be generated.
        }

        return new BinaryFileResponse($file->path, headers: [
            'Content-Type' => $file->mimeType,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ], public: false);
    }
}
