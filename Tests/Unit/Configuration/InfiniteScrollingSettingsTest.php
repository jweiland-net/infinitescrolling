<?php

declare(strict_types=1);

/*
 * This file is part of the package jweiland/infinitescrolling.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace JWeiland\Infinitescrolling\Tests\Unit\Configuration;

use JWeiland\Infinitescrolling\Configuration\InfiniteScrollingSettings;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Settings\Settings;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

final class InfiniteScrollingSettingsTest extends UnitTestCase
{
    private InfiniteScrollingSettings $subject;

    protected function setUp(): void
    {
        parent::setUp();

        $this->subject = new InfiniteScrollingSettings(new Settings([
            'infinitescrolling.item' => 'div.item',
            'infinitescrolling.offset' => 5,
            'infinitescrolling.numericString' => '7',
            'infinitescrolling.includeJQueryLibrary' => true,
            'infinitescrolling.truthyString' => '1',
            'infinitescrolling.list' => ['a', 'b'],
        ]));
    }

    #[Test]
    public function getStringReturnsPrefixedSetting(): void
    {
        self::assertSame('div.item', $this->subject->getString('item'));
    }

    #[Test]
    public function getStringReturnsScalarAsString(): void
    {
        self::assertSame('5', $this->subject->getString('offset'));
    }

    #[Test]
    public function getStringReturnsEmptyStringForMissingOrNonScalarSetting(): void
    {
        self::assertSame('', $this->subject->getString('missing'));
        self::assertSame('', $this->subject->getString('list'));
    }

    #[Test]
    public function getIntReturnsNumericSettingAsInteger(): void
    {
        self::assertSame(5, $this->subject->getInt('offset'));
        self::assertSame(7, $this->subject->getInt('numericString'));
    }

    #[Test]
    public function getIntReturnsZeroForMissingOrNonNumericSetting(): void
    {
        self::assertSame(0, $this->subject->getInt('missing'));
        self::assertSame(0, $this->subject->getInt('item'));
    }

    #[Test]
    public function getBoolReturnsTrueForBooleanTrueOnly(): void
    {
        self::assertTrue($this->subject->getBool('includeJQueryLibrary'));
        self::assertFalse($this->subject->getBool('truthyString'));
        self::assertFalse($this->subject->getBool('missing'));
    }
}
