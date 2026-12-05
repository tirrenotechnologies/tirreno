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

namespace Tirreno\Models\Search;

class Ip extends \Tirreno\Models\Base {
    public function searchByIp(string $query, array $apiKeys): array {
        [$params, $flatIds] = $this->getArrayPlaceholders($apiKeys);
        $params[':query'] = "%{$query}%";

        $query = (
            "SELECT
                event_ip.id         AS id,
                'IP'                AS \"groupName\",
                'ip'                AS \"entityId\",
                event_ip.ip         AS value,
                countries.iso       AS country_iso

            FROM
                event_ip

            LEFT JOIN
                countries ON countries.id = event_ip.country

            WHERE
                LOWER(TEXT(event_ip.ip)) LIKE LOWER(:query) AND
                event_ip.key IN ({$flatIds})

            LIMIT 25 OFFSET 0"
        );

        return $this->execQuery($query, $params);
    }
}
