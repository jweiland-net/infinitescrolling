<?php

declare(strict_types=1);

/*
 * This file is part of the package jweiland/infinitescrolling.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace JWeiland\Infinitescrolling\Tests\Unit\Configuration;

use JWeiland\Infinitescrolling\Configuration\FrontendConfiguration;
use JWeiland\Infinitescrolling\Configuration\InfiniteScrollingSettings;
use JWeiland\Infinitescrolling\Ias\IasExtension;
use JWeiland\Infinitescrolling\Ias\IasExtensionCollection;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Settings\Settings;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

final class FrontendConfigurationTest extends UnitTestCase
{
    #[Test]
    public function jsonSerializeContainsSelectorsAndOrderedExtensions(): void
    {
        $settings = new InfiniteScrollingSettings(new Settings([
            'infinitescrolling.container' => 'div.list',
            'infinitescrolling.scrollContainer' => 'window',
            'infinitescrolling.item' => 'div.item',
            'infinitescrolling.pagination' => 'ul.pagination',
            'infinitescrolling.next' => 'li.next a',
            'infinitescrolling.delay' => 100,
            'infinitescrolling.negativeMargin' => 200,
        ]));
        $extensions = new IasExtensionCollection();
        $extensions->add(new IasExtension('paging', 'EXT:foo/Paging.js', 'IASPagingExtension'));
        $extensions->insertBefore(new IasExtension('custom', 'EXT:foo/Custom.js', 'MyExtension', ['a' => 1]), 'paging');

        $subject = new FrontendConfiguration($settings, $extensions);

        self::assertSame(
            [
                'container' => 'div.list',
                'scrollContainer' => 'window',
                'item' => 'div.item',
                'pagination' => 'ul.pagination',
                'next' => 'li.next a',
                'delay' => 100,
                'negativeMargin' => 200,
                'extensions' => [
                    ['identifier' => 'custom', 'class' => 'MyExtension', 'options' => ['a' => 1]],
                    ['identifier' => 'paging', 'class' => 'IASPagingExtension', 'options' => []],
                ],
            ],
            $subject->jsonSerialize(),
        );
    }
}
