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

class Email extends \Tirreno\Models\Base {
    public function searchByEmail(string $query, array $apiKeys): array {
        [$params, $flatIds] = $this->getArrayPlaceholders($apiKeys);
        $params[':query'] = "%{$query}%";

        $query = (
            "SELECT
                event_email.account_id          AS id,
                'Email'                         AS \"groupName\",
                'id'                            AS \"entityId\",
                event_email.email               AS value,
                event_account.score             AS score,
                event_account.fraud             AS fraud,
                event_account.added_to_review   AS added_to_review

            FROM
                event_email

            LEFT JOIN
                event_account ON event_account.id = event_email.account_id

            WHERE
                LOWER(event_email.email) LIKE LOWER(:query) AND
                event_email.key IN ({$flatIds})

            LIMIT 25 OFFSET 0"
        );

        return $this->execQuery($query, $params);
    }
}
