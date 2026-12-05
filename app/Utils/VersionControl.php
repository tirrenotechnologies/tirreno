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

class VersionControl {
    public const VERSION_MAJOR = 1;
    public const VERSION_MINOR = 0;
    public const VERSION_REVISION = 0;
    public const VERSION_SUFFIX = 'alpha';

    public static function versionString(): string {
        $version = sprintf('%d.%d.%d', static::VERSION_MAJOR, static::VERSION_MINOR, static::VERSION_REVISION);

        return $version . (static::VERSION_SUFFIX !== '' ? '-' . static::VERSION_SUFFIX : '');
    }

    public static function fullVersionString(): string {
        return 'v' . static::versionString();
    }
}
