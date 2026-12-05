<?php

/**
 * tirreno ~ security framework
 * Copyright (c) Tirreno Technologies Sàrl (https://www.tirreno.com)
 *
 * Licensed under GNU Affero General Public License version 3 of the or any later version.
 * For full copyright and license information, please see the LICENSE
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright     Copyright (c) Tirreno Technologies Sàrl (https://www.tirreno.com)
 * @license       https://opensource.org/licenses/AGPL-3.0 AGPL License
 * @link          https://www.tirreno.com Tirreno(tm)
 */

declare(strict_types=1);

namespace Sensor\Service;

use Sensor\Service\Constants;

class AuthService {
    private \Sensor\Repository\OperatorRepository $repository;

    public function __construct(
        private \PDO $pdo,
    ) {
    }

    public function canView(): bool {
        return $this->getRepository()->hasAccess($this->getPath(), Constants::PAGE_VIEW_PERMISSION_ID, Constants::AGENT_OPERATOR_ID);
    }

    public function canEdit(): bool {
        return $this->getRepository()->hasAccess($this->getPath(), Constants::PAGE_EDIT_PERMISSION_ID, Constants::AGENT_OPERATOR_ID);
    }

    public function canDelete(): bool {
        return $this->getRepository()->hasAccess($this->getPath(), Constants::PAGE_DELETE_PERMISSION_ID, Constants::AGENT_OPERATOR_ID);
    }

    public function canPublish(): bool {
        return $this->getRepository()->hasAccess($this->getPath(), Constants::PAGE_PUBLISH_PERMISSION_ID, Constants::AGENT_OPERATOR_ID);
    }

    public function canAdmin(): bool {
        return $this->getRepository()->hasAccess($this->getPath(), Constants::USER_ADMIN_PERMISSION_ID, Constants::AGENT_OPERATOR_ID);
    }

    protected function getPath(): string {
        //return parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);;
        /*$basePath = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/.');
        $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        if ($basePath !== '' && ($path === $basePath || str_starts_with($path, $basePath . '/'))) {
            $path = substr($path, strlen($basePath)) ?: '/';
        }

        return $path;
        */
        return '/sensor/';
    }

    protected function getRepository(): \Sensor\Repository\OperatorRepository {
        return $this->repository ??= new \Sensor\Repository\OperatorRepository($this->pdo);
    }
}
