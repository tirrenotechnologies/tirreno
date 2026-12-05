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

namespace Tirreno\Updates;

class Update011 extends Base {
    public static string $version = 'v1.0.0-alpha';

    private static int $operatorRoleId = 3;
    private static int $sensorRoleId = 3;
    private static int $apiRoleId = 4;

    private static int $reservedRoleIds = 100;

    private static array $roles = [
        3 => ['value' => 'sensor', 'name' => 'Sensor'],
        4 => ['value' => 'api', 'name' => 'API'],
    ];

    private static array $pages = [
        'sensor'            => '/sensor/',
        'blacklistSearch'   => '/api/v1/blacklist/search',
    ];

    private static int $agentId = 32;
    private static string $agentEmail = 'tracking ID';

    private static int $pageViewPermissionId = 1;
    private static int $pagePublishPermissionId = 4;

    private static int $superuserRoleId = 1;
    private static int $reservedOperatorsLimit = 100;

    private static int $pageErrorEventTypeId = 12;

    public static function apply(\DB\SQL $database): void {
        $queries = [
            'ALTER TABLE dshb_api_co_owners ADD COLUMN owner bigint',   // add not null after
            'ALTER TABLE dshb_api_co_owners DROP CONSTRAINT dshb_api_co_owners_operator_key',
            'CREATE INDEX dshb_api_co_owners_operator_idx ON dshb_api_co_owners USING btree (operator)',
            ('UPDATE dshb_api_co_owners
                SET
                    owner = (
                        SELECT creator AS owner
                        FROM dshb_api
                        WHERE dshb_api.id = dshb_api_co_owners.api
                    )
            '),
            'ALTER TABLE ONLY dshb_api_co_owners ADD CONSTRAINT dshb_api_co_owners_owner_fkey FOREIGN KEY (owner) REFERENCES dshb_operators(id) ON UPDATE CASCADE ON DELETE CASCADE',
            'ALTER TABLE dshb_api_co_owners ALTER COLUMN owner SET NOT NULL',
        ];

        foreach ($queries as $sql) {
            $database->exec($sql);
        }

        // delete operator role
        $params = [':operator_role_id' => self::$operatorRoleId];
        $sql = 'DELETE FROM dshb_roles WHERE id = :operator_role_id';
        $database->exec($sql, $params);

        // assign superuser to everyone
        $params = [
            ':superuser'    => self::$superuserRoleId,
            ':reserved'     => self::$reservedOperatorsLimit,
        ];

        $sql = ('
            INSERT INTO dshb_operators_roles (operator, role)
            SELECT
               id AS operator,
               :superuser AS role
            FROM
                dshb_operators
            WHERE id > :reserved
            ON CONFLICT (operator, role) DO NOTHING
        ');

        $database->exec($sql, $params);

        $sql = 'INSERT INTO dshb_roles (id, name, value) VALUES (:id, :name, :value)';

        foreach (self::$roles as $roleId => $role) {
            $params = [
                ':id'       => $roleId,
                ':name'     => $role['name'],
                ':value'    => $role['value'],
            ];

            $database->exec($sql, $params);
        }

        $params = [':shift' => self::$reservedRoleIds];
        $sql = 'SELECT setval(\'dshb_roles_id_seq\', :shift, true)';
        $database->exec($sql, $params);

        $queries = [
            'ALTER TABLE event_payload ALTER COLUMN payload TYPE jsonb USING payload::jsonb',
            'CREATE INDEX event_payload_payload_idx ON event_payload USING GIN (payload)',
            'ALTER TABLE ONLY event DROP CONSTRAINT event_payload_fkey',
            'ALTER TABLE ONLY event ADD CONSTRAINT event_payload_fkey FOREIGN KEY (payload) REFERENCES event_payload(id) ON UPDATE CASCADE ON DELETE CASCADE',
        ];

        foreach ($queries as $sql) {
            $database->exec($sql);
        }

        $queries = [
            'UPDATE dshb_permissions SET name = \'View\' WHERE value = \'page_view\'',
            'UPDATE dshb_permissions SET name = \'Edit\' WHERE value = \'page_edit\'',
            'UPDATE dshb_permissions SET name = \'Delete\' WHERE value = \'page_delete\'',
            'UPDATE dshb_permissions SET name = \'Publish\' WHERE value = \'page_publish\'',
            'UPDATE dshb_permissions SET name = \'Admin\' WHERE value = \'user_admin\'',
        ];

        foreach ($queries as $sql) {
            $database->exec($sql);
        }

        $params = [
            ':agent_id'     => self::$agentId,
            ':agent_email'  => self::$agentEmail,
        ];

        $sql = ('
            INSERT INTO dshb_operators
                (id, email)
            VALUES
                (:agent_id, :agent_email)
        ');
        $database->exec($sql, $params);

        // add roles to agent operator
        $params = [
            ':agent_id'     => self::$agentId,
            ':sensor_role'  => self::$sensorRoleId,
            ':api_role'     => self::$apiRoleId,
        ];

        $sql = ('
            INSERT INTO dshb_operators_roles (operator, role)
            VALUES (:agent_id, :sensor_role), (:agent_id, :api_role)
        ');
        $database->exec($sql, $params);

        $params = [
            ':sensor_role'  => self::$sensorRoleId,
            ':api_role'     => self::$apiRoleId,
            ':page_view'    => self::$pageViewPermissionId,
            ':page_publish' => self::$pagePublishPermissionId,
        ];

        $sql = ('
            INSERT INTO dshb_roles_permissions (role, permission)
            VALUES (:sensor_role, :page_publish), (:api_role, :page_view)
        ');
        $database->exec($sql, $params);

        // add pages /sensor/ and /api/v1/blacklist/search
        foreach (self::$pages as $alias => $route) {
            self::addRoute($route, $alias, $database);
        }

        // add pages permissions - sensor [publish /sensor/], api [page_view /api/v1/blacklist/search]
        self::addRoutePermissions('sensor', self::$sensorRoleId, self::$pagePublishPermissionId, $database);
        self::addRoutePermissions('blacklistSearch', self::$apiRoleId, self::$pageViewPermissionId, $database);

        $queries = [
            'DROP INDEX event_account_fraud_true_id_idx',
            'CREATE INDEX event_account_fraud_true_key_idx ON event_account USING btree (key) WHERE fraud IS TRUE',
            'UPDATE event_account SET score_details = jsonb_build_array(score_details) WHERE score_details IS NOT NULL AND jsonb_typeof(score_details) = \'object\'',
        ];

        foreach ($queries as $sql) {
            $database->exec($sql);
        }

        $sql = 'UPDATE dshb_api SET retention_policy = retention_policy * 7 * 24';
        $database->exec($sql);

        $params = [
            ':page_error_id'    => self::$pageErrorEventTypeId,
        ];
        $sql = 'UPDATE event_type SET name = \'Error Code\' WHERE id = :page_error_id';
        $database->exec($sql, $params);


        $queries = [
            'UPDATE event_account SET lastip = NULL',
            'ALTER TABLE event_account ALTER COLUMN lastip TYPE bigint USING NULL::bigint',
            ('
                UPDATE event_account
                SET lastip = latest.ip
                FROM (
                    SELECT DISTINCT ON (account)
                        account,
                        ip
                    FROM event
                    ORDER BY account, "time" DESC, id DESC
                ) latest
                WHERE event_account.id = latest.account'
            ),
            'ALTER TABLE ONLY event_account ADD CONSTRAINT event_account_lastip_fkey FOREIGN KEY (lastip) REFERENCES event_ip(id)',
            'ALTER TABLE event_email DROP CONSTRAINT event_email_domain_fkey',
            'ALTER TABLE event_email ADD CONSTRAINT event_email_domain_fkey FOREIGN KEY (domain) REFERENCES event_domain(id) ON DELETE SET NULL',
            'ALTER TABLE event_device DROP CONSTRAINT event_device_user_agent_fkey',
            'ALTER TABLE event_device ADD CONSTRAINT event_device_user_agent_fkey FOREIGN KEY (user_agent) REFERENCES event_ua_parsed(id) ON DELETE CASCADE',
        ];

        foreach ($queries as $sql) {
            $database->exec($sql);
        }
    }

    protected static function addRoute(string $route, string $alias, \DB\SQL $database): int {
        $params = [
            ':route'    => $route,
            ':alias'    => $alias,
        ];

        $sql = 'INSERT INTO dshb_pages (name, value) VALUES (:alias, :route) RETURNING id';

        return $database->exec($sql, $params)[0]['id'];
    }

    protected static function addRoutePermissions(string $alias, int $roleId, int $permissionId, \DB\SQL $database): void {
        $params = [
            ':alias'        => $alias,
            ':role'         => $roleId,
            ':permission'   => $permissionId,
        ];

        $sql = ('
            INSERT INTO dshb_pages_permissions (page, role_permission)
            SELECT
                dshb_pages.id AS page,
                dshb_roles_permissions.id AS role_permission
            FROM dshb_pages
            CROSS JOIN dshb_roles_permissions
            WHERE
                dshb_pages.name = :alias AND
                dshb_roles_permissions.role = :role AND
                dshb_roles_permissions.permission = :permission
        ');

        $database->exec($sql, $params);
    }
}
