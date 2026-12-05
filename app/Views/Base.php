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

namespace Tirreno\Views;

abstract class Base {
    protected array|string $data = [];

    abstract public function render(): string|array|false|null;

    public function __set(string $name, mixed $value): void {
        $this->$name = $value;
        tirreno('storage')->set('LAST_RESPONSE', $value);
    }

    public function __get(string $name): mixed {
        return $this->$name;
    }
}
