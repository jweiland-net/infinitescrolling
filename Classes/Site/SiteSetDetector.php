<?php

declare(strict_types=1);

/*
 * This file is part of the package jweiland/infinitescrolling.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace JWeiland\Infinitescrolling\Site;

use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Site\Set\SetRegistry;

final readonly class SiteSetDetector
{
    public const SET_NAME = 'jweiland/infinite-scrolling';

    public function __construct(
        private SetRegistry $setRegistry,
    ) {}

    /**
     * Checks whether the site set of this extension is assigned to the site,
     * either directly or as a dependency of another set (e.g. a site package set).
     */
    public function isActive(Site $site): bool
    {
        $sets = $site->getSets();
        if ($sets === []) {
            return false;
        }

        foreach ($this->setRegistry->getSets(...$sets) as $setDefinition) {
            if ($setDefinition->name === self::SET_NAME) {
                return true;
            }
        }

        return false;
    }
}
