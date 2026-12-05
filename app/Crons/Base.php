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

namespace Tirreno\Crons;

abstract class Base {
    public string $summary = '';

    abstract public function process(): void;

    protected function logDebug(string $msg, mixed ...$args): void {
        tirreno('log')->debug('[%s] ' . $msg, $this->getName(), ...$args);
    }

    protected function logInfo(string $msg, mixed ...$args): void {
        tirreno('log')->info('[%s] ' . $msg, $this->getName(), ...$args);
    }

    protected function logWarning(string $msg, mixed ...$args): void {
        tirreno('log')->warning('[%s] ' . $msg, $this->getName(), ...$args);
    }

    protected function logError(string $msg, mixed ...$args): void {
        tirreno('log')->error('[%s] ' . $msg, $this->getName(), ...$args);
    }

    public function getName(): string {
        $cronName = get_class($this);

        return substr($cronName, strrpos($cronName, '\\') + 1);
    }
}
