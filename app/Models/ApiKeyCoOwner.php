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

namespace Tirreno\Models;

class ApiKeyCoOwner extends \Tirreno\Models\Base {
    protected string $tableName = 'dshb_api_co_owners';

    public function getCoOwnershipKeyId(int $operatorId): ?int {
        $params = [
            ':operator_id'  => $operatorId,
        ];

        $query = (
            'SELECT
                api AS key
            FROM
                dshb_api_co_owners
            WHERE
                dshb_api_co_owners.operator = :operator_id'
        );

        $results = $this->execQuery($query, $params);

        return $results[0]['key'] ?? null;
    }

    public function getCoOwnershipKeyIds(int $operatorId): ?array {
        $params = [
            ':operator_id'  => $operatorId,
        ];

        $query = (
            'SELECT
                dshb_api_co_owners.api AS key
            FROM
                dshb_api_co_owners
            WHERE
                dshb_api_co_owners.operator = :operator_id
            ORDER BY dshb_api_co_owners.api ASC'
        );

        return $this->execQuery($query, $params);
    }

    public function getCoOwnedKeyIds(int $invitedOperatorId, int $ownerOperatorId): array {
        $params = [
            ':invited_operator_id'  => $invitedOperatorId,
            ':owner_operator_id'    => $ownerOperatorId,
        ];

        $query = (
            'SELECT
                api AS key
            FROM
                dshb_api_co_owners
            WHERE
                dshb_api_co_owners.operator = :invited_operator_id AND
                dshb_api_co_owners.owner = :owner_operator_id'
        );

        return $this->execQuery($query, $params);
    }

    public function insertRecord(int $invitedOperatorId, int $ownerOperatorId, int $apiKey): void {
        $params = [
            ':invited_operator_id'  => $invitedOperatorId,
            ':owner_operator_id'    => $ownerOperatorId,
            ':api_key'              => $apiKey,
        ];

        $query = (
            'INSERT INTO dshb_api_co_owners (operator, api, owner)
            VALUES (:invited_operator_id, :api_key, :owner_operator_id)'
        );

        $this->execQuery($query, $params);
    }

    public function deleteCoOwnership(int $invitedOperatorId, int $ownerOperatorId): bool {
        $params = [
            ':invited_operator_id'  => $invitedOperatorId,
            ':owner_operator_id'    => $ownerOperatorId,
        ];

        $query = (
            'DELETE FROM dshb_api_co_owners
            WHERE
                operator = :invited_operator_id AND
                owner = :owner_operator_id'
        );

        return boolval($this->execQuery($query, $params));
    }

    public function getSharedApiKeyOperators(int $operatorId): array {
        $params = [
            ':creator' => $operatorId,
        ];

        $query = (
            'SELECT DISTINCT
                dshb_operators.id,
                dshb_operators.email,
                dshb_operators.is_active
            FROM
                dshb_api_co_owners

            JOIN dshb_operators
            ON dshb_operators.id = dshb_api_co_owners.operator

            WHERE
                dshb_api_co_owners.owner = :creator'
        );

        return $this->execQuery($query, $params);
    }
}
