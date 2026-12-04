<?php

declare(strict_types=1);

/*
 * This file is part of the package jweiland/infinitescrolling.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace JWeiland\Infinitescrolling\Configuration;

use TYPO3\CMS\Core\Settings\SettingsInterface;

/**
 * Type-safe access to the site settings of this extension, which are all prefixed with "infinitescrolling.".
 * The site settings already contain the defaults of settings.definitions.yaml.
 */
final readonly class InfiniteScrollingSettings
{
    private const PREFIX = 'infinitescrolling.';

    public function __construct(
        private SettingsInterface $settings,
    ) {}

    public function getString(string $key): string
    {
        $value = $this->getRaw($key);

        return is_scalar($value) ? (string)$value : '';
    }

    public function getInt(string $key): int
    {
        $value = $this->getRaw($key);

        return is_numeric($value) ? (int)$value : 0;
    }

    public function getBool(string $key): bool
    {
        return $this->getRaw($key) === true;
    }

    private function getRaw(string $key): mixed
    {
        $identifier = self::PREFIX . $key;

        return $this->settings->has($identifier) ? $this->settings->get($identifier) : null;
    }
}
