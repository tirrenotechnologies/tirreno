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

class Database {
    public static function getDb(): \DB\SQL|false|null {
        return tirreno('storage')->get('APP_DATABASE');
    }

    public static function setDb(\DB\SQL|false|null $database): void {
        tirreno('storage')->set('APP_DATABASE', $database);
    }

    public static function initConnect(bool $keepSession = true): bool {
        try {
            $database = self::getDb();

            if (!$database) {
                $url = tirreno('utils')->variables->getDB();

                if ($url === null) {
                    return false;
                }

                self::setDb(self::getDbConnect($url));

                if ($keepSession) {
                    new \DB\SQL\Session(self::getDb(), 'dshb_sessions');
                }
            }

            return true;
        } catch (\Exception $e) {
            tirreno('response')->error(503);
        }

        return false;
    }

    private static function getDbConnect(string $databaseUrl): \DB\SQL {
        $parts = parse_url($databaseUrl);

        if (!is_array($parts)) {
            throw new \InvalidArgumentException('Invalid DSN format');
        }

        //$schm = $parts['scheme'] ?? '';
        $host = $parts['host'] ?? '';
        $port = $parts['port'] ?? 5432;
        $user = rawurldecode($parts['user'] ?? '');
        $pass = rawurldecode($parts['pass'] ?? '');
        $path = rawurldecode(ltrim($parts['path'] ?? '', '/'));

        if (!$host || !$port || !$user || !$pass || !$path) {
            throw new \InvalidArgumentException('Invalid DSN format');
        }

        $dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s', $host, $port, $path);
        $options = [
            \PDO::ATTR_ERRMODE => \PDO::ERRMODE_EXCEPTION,
        ];

        try {
            $db = new \DB\SQL($dsn, $user, $pass, $options);
            if (!tirreno('storage')->get('PRINT_SQL_LOG_AFTER_EACH_SCRIPT_CALL')) {
                $db->log(false);
            }

            return $db;
        } catch (\Exception $e) {
            throw new \Exception('Failed to establish database connection: ' . $e->getMessage());
        }
    }
}
