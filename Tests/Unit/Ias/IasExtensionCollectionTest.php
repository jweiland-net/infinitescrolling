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
use JWeiland\Infinitescrolling\Ias\IasExtensionCollection;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

final class IasExtensionCollectionTest extends UnitTestCase
{
    private IasExtensionCollection $subject;

    protected function setUp(): void
    {
        parent::setUp();

        $this->subject = new IasExtensionCollection();
        $this->subject->add($this->createExtension('spinner'));
        $this->subject->add($this->createExtension('paging'));
        $this->subject->add($this->createExtension('history'));
    }

    #[Test]
    public function addAppendsExtensionsInOrder(): void
    {
        self::assertSame(['spinner', 'paging', 'history'], $this->subject->getIdentifiers());
        self::assertCount(3, $this->subject);
    }

    #[Test]
    public function addThrowsExceptionForAlreadyRegisteredExtension(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionCode(1764835212);

        $this->subject->add($this->createExtension('paging'));
    }

    #[Test]
    public function insertBeforeInsertsExtensionBeforeReference(): void
    {
        $this->subject->insertBefore($this->createExtension('custom'), 'paging');

        self::assertSame(['spinner', 'custom', 'paging', 'history'], $this->subject->getIdentifiers());
    }

    #[Test]
    public function insertBeforeFirstExtensionPrependsExtension(): void
    {
        $this->subject->insertBefore($this->createExtension('custom'), 'spinner');

        self::assertSame(['custom', 'spinner', 'paging', 'history'], $this->subject->getIdentifiers());
    }

    #[Test]
    public function insertAfterInsertsExtensionAfterReference(): void
    {
        $this->subject->insertAfter($this->createExtension('custom'), 'paging');

        self::assertSame(['spinner', 'paging', 'custom', 'history'], $this->subject->getIdentifiers());
    }

    #[Test]
    public function insertAfterLastExtensionAppendsExtension(): void
    {
        $this->subject->insertAfter($this->createExtension('custom'), 'history');

        self::assertSame(['spinner', 'paging', 'history', 'custom'], $this->subject->getIdentifiers());
    }

    #[Test]
    public function insertBeforeThrowsExceptionForUnknownReference(): void
    {
        $this->expectException(\OutOfBoundsException::class);
        $this->expectExceptionCode(1764835211);

        $this->subject->insertBefore($this->createExtension('custom'), 'unknown');
    }

    #[Test]
    public function insertAfterThrowsExceptionForAlreadyRegisteredExtension(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionCode(1764835212);

        $this->subject->insertAfter($this->createExtension('spinner'), 'history');
    }

    #[Test]
    public function replaceKeepsPosition(): void
    {
        $replacement = $this->createExtension('paging', 'MyPagingExtension');

        $this->subject->replace($replacement);

        self::assertSame(['spinner', 'paging', 'history'], $this->subject->getIdentifiers());
        self::assertSame($replacement, $this->subject->get('paging'));
    }

    #[Test]
    public function replaceThrowsExceptionForUnknownExtension(): void
    {
        $this->expectException(\OutOfBoundsException::class);

        $this->subject->replace($this->createExtension('unknown'));
    }

    #[Test]
    public function removeRemovesExtension(): void
    {
        $this->subject->remove('paging');

        self::assertFalse($this->subject->has('paging'));
        self::assertSame(['spinner', 'history'], $this->subject->getIdentifiers());
    }

    #[Test]
    public function removeIgnoresUnknownExtension(): void
    {
        $this->subject->remove('unknown');

        self::assertCount(3, $this->subject);
    }

    #[Test]
    public function getThrowsExceptionForUnknownExtension(): void
    {
        $this->expectException(\OutOfBoundsException::class);
        $this->expectExceptionCode(1764835211);

        $this->subject->get('unknown');
    }

    #[Test]
    public function iterationFollowsOrder(): void
    {
        $this->subject->insertBefore($this->createExtension('custom'), 'spinner');

        self::assertSame(
            ['custom', 'spinner', 'paging', 'history'],
            array_keys(iterator_to_array($this->subject)),
        );
    }

    private function createExtension(string $identifier, string $class = 'IASTestExtension'): IasExtension
    {
        return new IasExtension($identifier, 'EXT:foo/' . $identifier . '.js', $class);
    }
}
