<?php

declare(strict_types=1);

/*
 * This file is part of the package jweiland/infinitescrolling.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace JWeiland\Infinitescrolling\Tests\Unit\Ias;

use JWeiland\Infinitescrolling\Configuration\InfiniteScrollingSettings;
use JWeiland\Infinitescrolling\Ias\IasExtensionCollectionFactory;
use JWeiland\Infinitescrolling\Resource\PublicResourceUriResolver;
use PHPUnit\Framework\Attributes\Test;
use TYPO3\CMS\Core\Http\ServerRequest;
use TYPO3\CMS\Core\Http\Uri;
use TYPO3\CMS\Core\Localization\LanguageService;
use TYPO3\CMS\Core\Localization\LanguageServiceFactory;
use TYPO3\CMS\Core\Settings\Settings;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;
use TYPO3\CMS\Core\SystemResource\Exception\SystemResourceException;
use TYPO3\CMS\Core\SystemResource\Publishing\SystemResourcePublisherInterface;
use TYPO3\CMS\Core\SystemResource\SystemResourceFactory;
use TYPO3\CMS\Core\SystemResource\Type\PublicResourceInterface;
use TYPO3\TestingFramework\Core\Unit\UnitTestCase;

final class IasExtensionCollectionFactoryTest extends UnitTestCase
{
    private const ALL_ENABLED = [
        'infinitescrolling.extension.spinner' => true,
        'infinitescrolling.extension.paging' => true,
        'infinitescrolling.extension.trigger' => true,
        'infinitescrolling.extension.history' => true,
        'infinitescrolling.extension.noneLeft' => true,
        'infinitescrolling.loader.html' => '<img src="{src}">',
        'infinitescrolling.loader.src' => '',
        'infinitescrolling.noneLeft.html' => '<p>{text}</p>',
        'infinitescrolling.offset' => 3,
        'infinitescrolling.previous' => 'li.previous a',
    ];

    #[Test]
    public function createReturnsAllEnabledExtensionsInDefaultOrder(): void
    {
        $collection = $this->createSubject()->create($this->createSettings(), $this->createSiteLanguage(), new ServerRequest());

        self::assertSame(['spinner', 'paging', 'trigger', 'history', 'noneLeft'], $collection->getIdentifiers());
    }

    #[Test]
    public function createSkipsDisabledExtensions(): void
    {
        $settings = $this->createSettings([
            'infinitescrolling.extension.paging' => false,
            'infinitescrolling.extension.noneLeft' => false,
        ]);

        $collection = $this->createSubject()->create($settings, $this->createSiteLanguage(), new ServerRequest());

        self::assertSame(['spinner', 'trigger', 'history'], $collection->getIdentifiers());
    }

    #[Test]
    public function createPassesSettingsAndLabelsAsOptions(): void
    {
        $collection = $this->createSubject()->create($this->createSettings(), $this->createSiteLanguage(), new ServerRequest());

        self::assertSame(['html' => '<img src="{src}">'], $collection->get('spinner')->options);
        self::assertSame(
            ['text' => 'translated:loadMoreItems', 'textPrev' => 'translated:loadPrevItems', 'offset' => 3],
            $collection->get('trigger')->options,
        );
        self::assertSame(['prev' => 'li.previous a'], $collection->get('history')->options);
        self::assertSame(
            ['text' => 'translated:noneLeftItems', 'html' => '<p>{text}</p>'],
            $collection->get('noneLeft')->options,
        );
        self::assertSame('IASSpinnerExtension', $collection->get('spinner')->javaScriptClass);
        self::assertSame(
            'EXT:infinitescrolling/Resources/Public/JavaScript/Ias/Extension/Spinner.js',
            $collection->get('spinner')->javaScriptFile,
        );
    }

    #[Test]
    public function createAddsResolvedLoaderSourceToSpinnerOptions(): void
    {
        $settings = $this->createSettings(['infinitescrolling.loader.src' => 'EXT:foo/spinner.gif']);

        $collection = $this->createSubject('/_assets/spinner.gif')
            ->create($settings, $this->createSiteLanguage(), new ServerRequest());

        self::assertSame('/_assets/spinner.gif', $collection->get('spinner')->options['src'] ?? null);
    }

    #[Test]
    public function createOmitsLoaderSourceIfItCannotBeResolved(): void
    {
        $settings = $this->createSettings(['infinitescrolling.loader.src' => 'EXT:foo/missing.gif']);

        $collection = $this->createSubject(null)->create($settings, $this->createSiteLanguage(), new ServerRequest());

        self::assertArrayNotHasKey('src', $collection->get('spinner')->options);
    }

    #[Test]
    public function createOmitsEmptyNoneLeftHtml(): void
    {
        $settings = $this->createSettings(['infinitescrolling.noneLeft.html' => '']);

        $collection = $this->createSubject()->create($settings, $this->createSiteLanguage(), new ServerRequest());

        self::assertArrayNotHasKey('html', $collection->get('noneLeft')->options);
    }

    /**
     * @param string|null $resolvedUri URI the loader source resolves to, null if it cannot be resolved
     */
    private function createSubject(?string $resolvedUri = ''): IasExtensionCollectionFactory
    {
        $languageService = self::createStub(LanguageService::class);
        $languageService->method('sL')->willReturnCallback(
            static fn(string $input): string => 'translated:' . substr($input, (int)strrpos($input, ':') + 1),
        );
        $languageServiceFactory = self::createStub(LanguageServiceFactory::class);
        $languageServiceFactory->method('createFromSiteLanguage')->willReturn($languageService);

        $systemResourceFactory = self::createStub(SystemResourceFactory::class);
        if ($resolvedUri === null) {
            $systemResourceFactory->method('createPublicResource')->willThrowException(new SystemResourceException());
        } else {
            $systemResourceFactory->method('createPublicResource')
                ->willReturn(self::createStub(PublicResourceInterface::class));
        }
        $publisher = self::createStub(SystemResourcePublisherInterface::class);
        $publisher->method('generateUri')->willReturn(new Uri((string)$resolvedUri));

        return new IasExtensionCollectionFactory(
            $languageServiceFactory,
            new PublicResourceUriResolver($systemResourceFactory, $publisher),
        );
    }

    /**
     * @param array<string, mixed> $overrides
     */
    private function createSettings(array $overrides = []): InfiniteScrollingSettings
    {
        return new InfiniteScrollingSettings(new Settings(array_replace(self::ALL_ENABLED, $overrides)));
    }

    private function createSiteLanguage(): SiteLanguage
    {
        return new SiteLanguage(0, 'en_US.UTF-8', new Uri('/'), []);
    }
}
