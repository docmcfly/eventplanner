<?php

declare(strict_types=1);

namespace Cylancer\Eventplanner\Services;

use Cylancer\Eventplanner\Domain\Model\Event;
use Cylancer\Eventplanner\Domain\Model\PlaceOfWork;
use Cylancer\Eventplanner\Domain\Repository\FrontendUserRepository;
use Cylancer\Eventplanner\Domain\Repository\PlaceOfWorkRepository;
use TYPO3\CMS\Core\SingletonInterface;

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

/**
 * The registration rules. The same methods decide which buttons are shown
 * and whether a request is executed.
 */
class RegistrationService implements SingletonInterface
{
    public function __construct(
        private readonly FrontendUserRepository $frontendUserRepository,
        private readonly PlaceOfWorkRepository $placeOfWorkRepository
    ) {
    }

    /**
     * Registration is open until the end (23:59:59) of the configured end date.
     * Without end date it is always open.
     */
    public function isRegisterActive(Event $event): bool
    {
        $registerEnd = $event->getRegisterEnd();
        if ($registerEnd === null) {
            return true;
        }
        $firstDayAfterEnd = \DateTimeImmutable::createFromMutable($registerEnd)->setTime(0, 0)->modify('+1 day');
        return new \DateTimeImmutable('now') < $firstDayAfterEnd;
    }

    public function canRegister(Event $event, PlaceOfWork $placeOfWork, int $userId): bool
    {
        return $this->isRegisterActive($event)
            && !$this->isMember($placeOfWork, $userId)
            && $this->hasFreeSeats($placeOfWork)
            && $this->hasVotesLeft($event, $userId);
    }

    public function canDeregister(Event $event, PlaceOfWork $placeOfWork, int $userId): bool
    {
        return $this->isRegisterActive($event) && $this->isMember($placeOfWork, $userId);
    }

    /**
     * Does nothing if the option does not belong to the event or the rules do not allow it.
     */
    public function register(Event $event, int $placeOfWorkUid, int $userId): void
    {
        $placeOfWork = $this->findPlaceOfWork($event, $placeOfWorkUid);
        if ($placeOfWork === null || !$this->canRegister($event, $placeOfWork, $userId)) {
            return;
        }
        $user = $this->frontendUserRepository->findByUid($userId);
        if ($user !== null) {
            $placeOfWork->addMember($user);
            $this->placeOfWorkRepository->update($placeOfWork);
        }
    }

    /**
     * Does nothing if the option does not belong to the event or the rules do not allow it.
     */
    public function deregister(Event $event, int $placeOfWorkUid, int $userId): void
    {
        $placeOfWork = $this->findPlaceOfWork($event, $placeOfWorkUid);
        if ($placeOfWork === null || !$this->canDeregister($event, $placeOfWork, $userId)) {
            return;
        }
        foreach ($placeOfWork->getMembers()->toArray() as $member) {
            if ($member->getUid() === $userId) {
                $placeOfWork->removeMember($member);
                $this->placeOfWorkRepository->update($placeOfWork);
            }
        }
    }

    private function findPlaceOfWork(Event $event, int $placeOfWorkUid): ?PlaceOfWork
    {
        foreach ($event->getPlaceOfWork()->toArray() as $place) {
            if ($place->getUid() === $placeOfWorkUid) {
                return $place;
            }
        }
        return null;
    }

    private function isMember(PlaceOfWork $placeOfWork, int $userId): bool
    {
        foreach ($placeOfWork->getMembers() as $member) {
            if ($member->getUid() === $userId) {
                return true;
            }
        }
        return false;
    }

    /**
     * maxMembers = 0 means: no limit.
     */
    private function hasFreeSeats(PlaceOfWork $placeOfWork): bool
    {
        return $placeOfWork->getMaxMembers() === 0
            || $placeOfWork->getMembers()->count() < $placeOfWork->getMaxMembers();
    }

    /**
     * maxVotes = 0 means: no limit.
     */
    private function hasVotesLeft(Event $event, int $userId): bool
    {
        if ($event->getMaxVotes() === 0) {
            return true;
        }
        $votes = 0;
        // toArray(): an ObjectStorage has only one iterator position, and the caller
        // may be iterating over the options at the same time.
        foreach ($event->getPlaceOfWork()->toArray() as $place) {
            if ($this->isMember($place, $userId)) {
                $votes++;
            }
        }
        return $votes < $event->getMaxVotes();
    }
}
