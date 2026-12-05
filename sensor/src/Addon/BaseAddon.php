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

namespace Sensor\Addon;

use Sensor\Dto\GetApiKeyDto;
use Sensor\Dto\InsertAccountDto;
use Sensor\Dto\InsertEventDto;
use Sensor\Entity\AccountEntity;
use Sensor\Model\CreateEventDto;

abstract class BaseAddon {
    protected \PDO $pdo;
    protected \Sensor\Service\Logger $logger;

    public function __construct() {
        $this->pdo = sensor('pdo');
        $this->logger = sensor('logger');
        $this->setup();
    }

    protected function setup(): void {
    }

    // if method is present in modMethods (modifies and returns one of arguments), keep this argument first

    /** Request parsed, api key known, nothing written yet. */
    public function onRequest(CreateEventDto $dto, GetApiKeyDto $apiKey): CreateEventDto {
        return $dto;
    }

    /** Account lookup done, before any write. $existing is null for a new entity. */
    public function onAccountResolved(AccountEntity $account, ?InsertAccountDto $resolved, GetApiKeyDto $apiKey): void {
    }

    /** Account row written, inside the event transaction. */
    public function onAccountStored(AccountEntity $account, ?InsertAccountDto $resolved, InsertAccountDto $stored, GetApiKeyDto $apiKey): void {
    }

    /** Event row written, still inside the transaction. */
    public function onEventStored(InsertEventDto $event, InsertAccountDto $account, CreateEventDto $dto, GetApiKeyDto $apiKey): void {
    }

    /** Transaction committed, nothing here can roll the event back. */
    public function onFinish(InsertEventDto $event, GetApiKeyDto $apiKey): void {
    }
}
