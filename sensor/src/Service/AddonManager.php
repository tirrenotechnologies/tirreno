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

namespace Sensor\Service;

class AddonManager {
    protected array $addons = [];
    protected array $modMethods = ['onRequest' => [0]];
    protected bool $initiated = false;

    protected string $assetsDir = '/assets/sensor/';
    protected string $namespace = '\\Sensor\\Addon';

    // for each undefined method -> try to find it in addons;
    // onRequest, onAccountResolved, onAccountStored, onEventStored, onFinish
    public function __call(string $method, array $args): mixed {
        $modArgs = $this->modMethods[$method] ?? null;

        if (!$modArgs) {
            foreach ($this->addons as $addon) {
                if (is_callable([$addon, $method])) {
                    $addon->$method(...$args);
                }
            }

            return null;
        }

        $result = count($modArgs) === 1 ? $args[$modArgs[0]] : [];
        if (count($modArgs) > 1) {
            foreach ($modArgs as $argIdx) {
                $result[] = $args[$argIdx];
            }
        }

        foreach ($this->addons as $addon) {
            if (!is_callable([$addon, $method])) {
                continue;
            }

            $result = $addon->$method(...$args);

            $data = count($modArgs) === 1 ? [$result] : $result;

            foreach ($modArgs as $idx => $argIdx) {
                $args[$argIdx] = $data[$idx];
            }
        }

        return $result;
    }

    public function init(): void {
        if ($this->initiated) {
            return;
        }

        $namespace = $this->namespace;
        $directory = $this->getDirectory();

        $iter = new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($directory));

        foreach ($iter as $file) {
            if ($file->isFile() && $file->getExtension() === 'php') {
                $name = null;
                try {
                    $subPath = $iter->getSubPath();
                    $name = basename($file->getFilename(), '.php');

                    if ($subPath === lcfirst($name) && !isset($this->addons[$name])) {
                        $filePath = $file->getRealPath();
                        $cls = $namespace . '\\' . $name;
                        $this->validateAddon($filePath, $cls);
                        $this->addons[$name] = new $cls();
                    }
                } catch (\Throwable $e) {
                    sensor('logger')->logWarning('Error during validating addon ', $e);
                }
            }
        }
        $this->initiated = true;
    }

    protected function getDirectory(?string $dir = null): string {
        return dirname(__DIR__, 3) . ($dir ?: $this->assetsDir);
    }

    protected function validateAddon(string $filename, string $classname): object {
        if (!file_exists($filename)) {
            throw new \LogicException("File {$filename} doesn't exist.");
        }

        if (class_exists($classname)) {
            throw new \LogicException("Class {$classname} already exists.");
        }

        $res = include_once $filename;

        if ($res === false) {
            throw new \LogicException("Class {$classname} was not included due to include error for file {$filename}");
        }

        if (!class_exists($classname, false)) {
            throw new \LogicException("Class {$classname} not found after including {$filename}");
        }

        $reflection = new \ReflectionClass($classname);
        $reflectionFileName = $reflection->getFileName();

        if (realpath($reflectionFileName) !== realpath($filename)) {
            throw new \LogicException("Class {$classname} is defined in {$reflectionFileName}, not in {$filename}");
        }

        $parentClassName = ($reflection->getParentClass() ?: null)?->getName();
        if (!$parentClassName || '\\' . $parentClassName !== $this->namespace . '\\' . 'BaseAddon') {
            throw new \LogicException("Class {$classname} in assets has invalid parent class {$parentClassName}");
        }

        return $reflection;
    }
}
