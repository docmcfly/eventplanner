<?php

declare(strict_types=1);

namespace Cylancer\Eventplanner\Controller;

use Cylancer\Eventplanner\Domain\Repository\EventRepository;
use Cylancer\Eventplanner\Services\FrontendUserService;
use Cylancer\Eventplanner\Services\RegistrationService;
use Psr\Http\Message\ResponseInterface;
use TYPO3\CMS\Core\Http\PropagateResponseException;
use TYPO3\CMS\Core\Utility\ArrayUtility;
use TYPO3\CMS\Core\View\ViewFactoryData;
use TYPO3\CMS\Core\View\ViewFactoryInterface;
use TYPO3\CMS\Extbase\Configuration\ConfigurationManagerInterface;
use TYPO3\CMS\Extbase\Http\ForwardResponse;
use TYPO3\CMS\Extbase\Persistence\PersistenceManagerInterface;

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
 * Registers and deregisters without reloading the page.
 * The answer is JSON with the newly rendered event block.
 */
class AjaxConnectController extends AbstractController
{
    public function __construct(
        EventRepository $eventRepository,
        FrontendUserService $frontendUserService,
        RegistrationService $registrationService,
        private readonly PersistenceManagerInterface $persistenceManager,
        private readonly ViewFactoryInterface $viewFactory
    ) {
        parent::__construct($eventRepository, $frontendUserService, $registrationService);
    }

    public function registerUserAction(int $placeOfWork = 0, int $ceUid = 0): ResponseInterface
    {
        if (!$this->isAddressedInstance($ceUid)) {
            return $this->showEvent();
        }
        $this->register($placeOfWork);
        $this->sendEvent();
    }

    public function deregisterUserAction(int $placeOfWork = 0, int $ceUid = 0): ResponseInterface
    {
        if (!$this->isAddressedInstance($ceUid)) {
            return $this->showEvent();
        }
        $this->deregister($placeOfWork);
        $this->sendEvent();
    }

    private function showEvent(): ResponseInterface
    {
        return (new ForwardResponse('register'))->withControllerName('Event');
    }

    private function sendEvent(): never
    {
        // The exception below ends the request before Extbase would persist the changes.
        $this->persistenceManager->persistAll();

        $view = $this->viewFactory->create(new ViewFactoryData(
            templateRootPaths: $this->getViewPaths('template', 'EXT:eventplanner/Resources/Private/Templates/'),
            partialRootPaths: $this->getViewPaths('partial', 'EXT:eventplanner/Resources/Private/Partials/'),
            layoutRootPaths: $this->getViewPaths('layout', 'EXT:eventplanner/Resources/Private/Layouts/'),
            request: $this->request,
        ));
        $view->assignMultiple($this->getEventVariables());

        throw new PropagateResponseException(
            $this->jsonResponse(json_encode(['rendering' => $view->render('AjaxConnect/Event')], JSON_THROW_ON_ERROR)),
            200
        );
    }

    /**
     * The root paths of the plugin (the own paths of the site settings come after the default path of the extension).
     */
    private function getViewPaths(string $type, string $defaultPath): array
    {
        $paths = $this->configurationManager
            ->getConfiguration(ConfigurationManagerInterface::CONFIGURATION_TYPE_FRAMEWORK)['view'][$type . 'RootPaths'] ?? [];
        if (!is_array($paths) || empty($paths)) {
            return [$defaultPath];
        }
        $paths = ArrayUtility::sortArrayWithIntegerKeys($paths);
        return in_array($defaultPath, $paths) ? $paths : array_merge([$defaultPath], $paths);
    }
}
