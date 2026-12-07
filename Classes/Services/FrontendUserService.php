<?php

declare(strict_types=1);

namespace Cylancer\Eventplanner\Services;

use Cylancer\Eventplanner\Domain\Model\FrontendUser;
use Cylancer\Eventplanner\Domain\Repository\FrontendUserRepository;
use TYPO3\CMS\Core\Context\Context;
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

class FrontendUserService implements SingletonInterface
{
    public function __construct(
        private readonly FrontendUserRepository $frontendUserRepository,
        private readonly Context $context
    ) {
    }

    /**
     * Returns the logged in frontend user or null if nobody is logged in.
     */
    public function getCurrentUser(): ?FrontendUser
    {
        $uid = $this->getCurrentUserUid();
        return $uid === null ? null : $this->frontendUserRepository->findByUid($uid);
    }

    /**
     * Returns the uid of the logged in frontend user or null if nobody is logged in.
     */
    public function getCurrentUserUid(): ?int
    {
        if (!$this->isLogged()) {
            return null;
        }
        return (int)$this->context->getPropertyFromAspect('frontend.user', 'id');
    }

    public function isLogged(): bool
    {
        return (bool)$this->context->getPropertyFromAspect('frontend.user', 'isLoggedIn', false);
    }
}
