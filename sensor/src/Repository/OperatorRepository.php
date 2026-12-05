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

namespace Sensor\Repository;

class OperatorRepository {
    public function __construct(
        private \PDO $pdo,
    ) {
    }

    public function hasAccess(string $path, int $permissionId, int $operatorId): bool {
        $sql = 'SELECT
                    1
                FROM dshb_pages

                LEFT JOIN dshb_pages_permissions ON
                dshb_pages_permissions.page = dshb_pages.id

                LEFT JOIN dshb_roles_permissions ON
                dshb_roles_permissions.id = dshb_pages_permissions.role_permission

                LEFT JOIN dshb_operators_roles ON
                dshb_operators_roles.role = dshb_roles_permissions.role

                WHERE
                    dshb_pages.value = :path AND
                    dshb_roles_permissions.permission = :permission AND
                    dshb_operators_roles.operator = :operator
                LIMIT 1';

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':path', $path);
        $stmt->bindValue(':permission', $permissionId);
        $stmt->bindValue(':operator', $operatorId);

        $stmt->execute();

        return $stmt->fetchColumn() !== false;
    }
}
