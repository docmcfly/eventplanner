<?php
namespace Cylancer\Eventplanner\Domain\Model;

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

use TYPO3\CMS\Extbase\Persistence\ObjectStorage;
use TYPO3\CMS\Extbase\DomainObject\AbstractEntity;

class PlaceOfWork extends AbstractEntity
{

    protected ?string $name = '';

    protected int $maxMembers = 0;

    /** @var ObjectStorage<FrontendUser> */
    protected ObjectStorage $members;

    public function __construct()
    {
        $this->initializeObject();
    }

    /**
     * Extbase does not call the constructor when it loads an object from the database.
     */
    public function initializeObject(): void
    {
        $this->members ??= new ObjectStorage();
    }

    public function getName(): string
    {
        return $this->name ?? '';
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getMaxMembers(): int
    {
        return $this->maxMembers;
    }

    public function setMaxMembers(int $maxMembers): void
    {
        $this->maxMembers = $maxMembers;
    }

    public function addMember(FrontendUser $member): void
    {
        $this->members->attach($member);
    }

    public function removeMember(FrontendUser $memberToRemove): void
    {
        $this->members->detach($memberToRemove);
    }

    /** @return ObjectStorage<FrontendUser> */
    public function getMembers(): ObjectStorage
    {
        return $this->members;
    }
}
