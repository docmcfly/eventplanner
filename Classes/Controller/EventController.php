<?php

declare(strict_types=1);

namespace Cylancer\Eventplanner\Controller;

use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Extbase\Http\ForwardResponse;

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
 * Shows the event. The actions registerUser and deregisterUser reload the page
 * and are used if JavaScript is not available.
 */
class EventController extends AbstractController
{
    public function registerAction(): ResponseInterface
    {
        $this->view->assignMultiple($this->getEventVariables());
        return $this->htmlResponse();
    }

    public function registerUserAction(int $placeOfWork = 0, int $ceUid = 0): ResponseInterface
    {
        if (!$this->isAddressedInstance($ceUid)) {
            return new ForwardResponse('register');
        }
        $this->register($placeOfWork);
        return $this->redirect('register');
    }

    public function deregisterUserAction(int $placeOfWork = 0, int $ceUid = 0): ResponseInterface
    {
        if (!$this->isAddressedInstance($ceUid)) {
            return new ForwardResponse('register');
        }
        $this->deregister($placeOfWork);
        return $this->redirect('register');
    }
}
