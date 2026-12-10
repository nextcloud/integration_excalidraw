<?php

/**
 * Nextcloud - Excalidraw
 *
 * This file is licensed under the Affero General Public License version 3 or
 * later. See the COPYING file.
 *
 * @author Julien Veyssier <eneiluj@posteo.net>
 * @copyright Julien Veyssier 2022
 */

namespace OCA\Excalidraw\Controller;

use OCA\Excalidraw\AppInfo\Application;
use OCA\Excalidraw\AuditLog\Operation;
use OCP\AppFramework\Controller;
use OCP\AppFramework\Http\DataResponse;
use OCP\EventDispatcher\IEventDispatcher;
use OCP\IConfig;
use OCP\IRequest;
use Psr\Log\LoggerInterface;

class ConfigController extends Controller {

	public function __construct(
		private string $AppName,
		IRequest $request,
		private IConfig $config,
		private LoggerInterface $logger,
		private IEventDispatcher $eventDispatcher,
		private ?string $userId,
	) {
		parent::__construct($AppName, $request);
	}

	/**
	 * set admin config values
	 *
	 * @param array $values
	 * @return DataResponse
	 */
	public function setAdminConfig(array $values): DataResponse {
		foreach ($values as $key => $value) {
			$this->config->setAppValue(Application::APP_ID, $key, $value);
		}
		if ($values !== []) {
			$this->eventDispatcher->dispatchTyped(Operation::AdminConfigUpdated->event('Excalidraw admin settings were changed: %s, base URL is %s', [
				'changedKeys' => implode(', ', array_keys($values)),
				'baseUrl' => $this->config->getAppValue(Application::APP_ID, 'base_url', Application::DEFAULT_BASE_URL) ?: Application::DEFAULT_BASE_URL,
			]));
		}
		$response = new DataResponse(1);
		return $response;
	}
}
