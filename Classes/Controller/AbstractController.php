<?php

declare(strict_types=1);

namespace Cylancer\Eventplanner\Controller;

use Cylancer\Eventplanner\Domain\Model\Event;
use Cylancer\Eventplanner\Domain\Model\ValidationResults;
use Cylancer\Eventplanner\Domain\Repository\EventRepository;
use Cylancer\Eventplanner\Services\FrontendUserService;
use Cylancer\Eventplanner\Services\RegistrationService;
use TYPO3\CMS\Extbase\Mvc\Controller\ActionController;

/**
 *
 * This file is part of the "Event Planner" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 * (c) 2025-2026 C. Gogolin <service@cylancer.net>
 *
 */

abstract class AbstractController extends ActionController
{
    public function __construct(
        protected readonly EventRepository $eventRepository,
        protected readonly FrontendUserService $frontendUserService,
        protected readonly RegistrationService $registrationService
    ) {
    }

    /**
     * Uid of the content element which is rendered by this plugin instance.
     */
    protected function getContentElementUid(): int
    {
        return (int)($this->request->getAttribute('currentContentObject')?->data['uid'] ?? 0);
    }

    /**
     * All plugin instances of a page receive the same request.
     * Only the instance whose content element sent it may execute it.
     */
    protected function isAddressedInstance(int $ceUid): bool
    {
        return $ceUid > 0 && $ceUid === $this->getContentElementUid();
    }

    protected function getConfiguredEvent(): ?Event
    {
        $eventUid = (int)($this->settings['event'] ?? 0);
        return $eventUid > 0 ? $this->eventRepository->findByUid($eventUid) : null;
    }

    protected function register(int $placeOfWork): void
    {
        $userId = $this->frontendUserService->getCurrentUserUid();
        $event = $this->getConfiguredEvent();
        if ($userId !== null && $event !== null) {
            $this->registrationService->register($event, $placeOfWork, $userId);
        }
    }

    protected function deregister(int $placeOfWork): void
    {
        $userId = $this->frontendUserService->getCurrentUserUid();
        $event = $this->getConfiguredEvent();
        if ($userId !== null && $event !== null) {
            $this->registrationService->deregister($event, $placeOfWork, $userId);
        }
    }

    /**
     * The variables of the event block (partial "Event").
     */
    protected function getEventVariables(): array
    {
        $validationResults = new ValidationResults();
        $userId = $this->frontendUserService->getCurrentUserUid();
        $event = $this->getConfiguredEvent();

        if ($userId === null) {
            $validationResults->addError('notLoggedIn');
        } elseif ($event === null) {
            $validationResults->addError('eventNotFound');
        }

        if ($validationResults->hasErrors()) {
            return ['validationResults' => $validationResults];
        }

        $canRegister = [];
        $canDeregister = [];
        foreach ($event->getPlaceOfWork()->toArray() as $place) {
            $canRegister[$place->getUid()] = $this->registrationService->canRegister($event, $place, $userId);
            $canDeregister[$place->getUid()] = $this->registrationService->canDeregister($event, $place, $userId);
        }

        return [
            'validationResults' => $validationResults,
            'event' => $event,
            'canRegister' => $canRegister,
            'canDeregister' => $canDeregister,
            'ceUid' => $this->getContentElementUid(),
        ];
    }
}
