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

namespace Sensor\Core;

class Container {
    private function __construct() {
    }

    private static array $services = [
        'addon'         => \Sensor\Core\Services\Addon::class,
        'controller'    => \Sensor\Core\Services\Controller::class,
        //'dto'           => \Sensor\Core\Services\Dto::class,
        //'entity'        => \Sensor\Core\Services\Entity::class,
        //'exception'     => \Sensor\Core\Services\Exception::class,
        //'factory'       => \Sensor\Core\Services\Factory::class,
        //'model'         => \Sensor\Core\Services\Model::class,
        //'repository'    => \Sensor\Core\Services\Repository::class,
        'service'       => \Sensor\Core\Services\Service::class,
        //'type'          => \Sensor\Core\Services\Type::class,
        'pdo'           => \PDO::class,
        'logger'        => \Sensor\Service\Logger::class,
    ];

    private static array $instances = [];

    public static function resolve(string $name): object {
        if (!isset(self::$services[$name])) {
            throw new \Exception('Validation failed');
        }

        if (!isset(self::$instances[$name])) {
            self::$instances[$name] = new self::$services[$name]();
        }

        return self::$instances[$name];
    }

    public static function set(string $name, object $instance): void {
        if (!isset(self::$services[$name])) {
            throw new \Exception('Validation failed');
        }

        if (!$instance instanceof self::$services[$name]) {
            throw new \InvalidArgumentException('Invalid instance for service ' . $name);
        }

        self::$instances[$name] = $instance;
    }
}
