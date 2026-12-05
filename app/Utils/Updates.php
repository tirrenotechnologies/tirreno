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

namespace Tirreno\Utils;

class Updates {
    protected const UPDATES_LIST = [
        \Tirreno\Updates\Update001::class,
        \Tirreno\Updates\Update002::class,
        \Tirreno\Updates\Update003::class,
        \Tirreno\Updates\Update004::class,
        \Tirreno\Updates\Update005::class,
        \Tirreno\Updates\Update006::class,
        \Tirreno\Updates\Update007::class,
        \Tirreno\Updates\Update008::class,
        \Tirreno\Updates\Update009::class,
        \Tirreno\Updates\Update010::class,
        \Tirreno\Updates\Update011::class,
    ];

    protected const SERVICE = 'core';

    public static function syncUpdates(): void {
        $applied = tirreno('models')->updates->checkDb(static::getUpdatesList());

        if ($applied) {
            // update only core rules
            tirreno('controllers')->rules->updateRules(false);
        }
    }

    protected static function getUpdatesList(): array {
        $data = [];

        foreach (static::UPDATES_LIST as $migration) {
            $data[] = [
                'migration' => $migration,
                'service'   => static::SERVICE,
            ];
        }

        return $data;
    }
}
