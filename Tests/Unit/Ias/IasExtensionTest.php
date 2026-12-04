<?php

declare(strict_types=1);

/*
 * This file is part of the package jweiland/infinitescrolling.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace JWeiland\Infinitescrolling\Tests\Unit\Ias;

use JWeiland\Infinitescrolling\Ias\IasExtension;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

final class IasExtensionTest extends UnitTestCase
{
    #[Test]
    public function toJavaScriptConfigurationReturnsIdentifierClassAndOptions(): void
    {
        $subject = new IasExtension('trigger', 'EXT:foo/Trigger.js', 'IASTriggerExtension', ['offset' => 3]);

        self::assertSame(
            ['identifier' => 'trigger', 'class' => 'IASTriggerExtension', 'options' => ['offset' => 3]],
            $subject->toJavaScriptConfiguration(),
        );
    }

    /**
     * @return array<string, array{string, string, string, int}>
     */
    public static function invalidArgumentsDataProvider(): array
    {
        return [
            'empty identifier' => ['', 'EXT:foo/Foo.js', 'Foo', 1764835201],
            'empty file' => ['foo', '', 'Foo', 1764835202],
            'empty class' => ['foo', 'EXT:foo/Foo.js', '', 1764835203],
            'class with dot' => ['foo', 'EXT:foo/Foo.js', 'window.Foo', 1764835203],
            'class with code' => ['foo', 'EXT:foo/Foo.js', 'Foo();alert(1)', 1764835203],
            'class starting with digit' => ['foo', 'EXT:foo/Foo.js', '1Foo', 1764835203],
        ];
    }

    #[Test]
    #[DataProvider('invalidArgumentsDataProvider')]
    public function constructorThrowsExceptionOnInvalidArguments(
        string $identifier,
        string $file,
        string $class,
        int $expectedCode,
    ): void {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionCode($expectedCode);

        new IasExtension($identifier, $file, $class);
    }
}
