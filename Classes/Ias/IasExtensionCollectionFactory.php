<?php

declare(strict_types=1);

/*
 * This file is part of the package jweiland/infinitescrolling.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace JWeiland\Infinitescrolling\Ias;

use JWeiland\Infinitescrolling\Configuration\InfiniteScrollingSettings;
use JWeiland\Infinitescrolling\Resource\PublicResourceUriResolver;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Localization\LanguageService;
use TYPO3\CMS\Core\Localization\LanguageServiceFactory;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;

/**
 * Creates the collection of IAS extensions shipped with this extension,
 * containing those enabled by the site setting "infinitescrolling.extension.<identifier>".
 */
final readonly class IasExtensionCollectionFactory
{
    public const SPINNER = 'spinner';
    public const PAGING = 'paging';
    public const TRIGGER = 'trigger';
    public const HISTORY = 'history';
    public const NONE_LEFT = 'noneLeft';

    private const JAVASCRIPT_PATH = 'EXT:infinitescrolling/Resources/Public/JavaScript/Ias/Extension/';

    private const LANGUAGE_FILE = 'LLL:EXT:infinitescrolling/Resources/Private/Language/locallang.xlf:';

    public function __construct(
        private LanguageServiceFactory $languageServiceFactory,
        private PublicResourceUriResolver $publicResourceUriResolver,
    ) {}

    public function create(
        InfiniteScrollingSettings $settings,
        SiteLanguage $siteLanguage,
        ServerRequestInterface $request,
    ): IasExtensionCollection {
        $languageService = $this->languageServiceFactory->createFromSiteLanguage($siteLanguage);

        $candidates = [
            self::SPINNER => fn(): IasExtension => $this->createSpinner($settings, $request),
            self::PAGING => fn(): IasExtension => new IasExtension(
                self::PAGING,
                self::JAVASCRIPT_PATH . 'Paging.js',
                'IASPagingExtension',
            ),
            self::TRIGGER => fn(): IasExtension => $this->createTrigger($settings, $languageService),
            self::HISTORY => fn(): IasExtension => new IasExtension(
                self::HISTORY,
                self::JAVASCRIPT_PATH . 'History.js',
                'IASHistoryExtension',
                ['prev' => $settings->getString('previous')],
            ),
            self::NONE_LEFT => fn(): IasExtension => $this->createNoneLeft($settings, $languageService),
        ];

        $collection = new IasExtensionCollection();
        foreach ($candidates as $identifier => $createExtension) {
            if ($settings->getBool('extension.' . $identifier)) {
                $collection->add($createExtension());
            }
        }

        return $collection;
    }

    private function createSpinner(InfiniteScrollingSettings $settings, ServerRequestInterface $request): IasExtension
    {
        $options = ['html' => $settings->getString('loader.html')];

        // Without "src" the spinner extension falls back to its built-in loader icon
        $src = $this->publicResourceUriResolver->resolve($settings->getString('loader.src'), $request);
        if ($src !== '') {
            $options['src'] = $src;
        }

        return new IasExtension(self::SPINNER, self::JAVASCRIPT_PATH . 'Spinner.js', 'IASSpinnerExtension', $options);
    }

    private function createTrigger(InfiniteScrollingSettings $settings, LanguageService $languageService): IasExtension
    {
        return new IasExtension(
            self::TRIGGER,
            self::JAVASCRIPT_PATH . 'Trigger.js',
            'IASTriggerExtension',
            [
                'text' => $languageService->sL(self::LANGUAGE_FILE . 'loadMoreItems'),
                'textPrev' => $languageService->sL(self::LANGUAGE_FILE . 'loadPrevItems'),
                'offset' => $settings->getInt('offset'),
            ],
        );
    }

    private function createNoneLeft(InfiniteScrollingSettings $settings, LanguageService $languageService): IasExtension
    {
        $options = ['text' => $languageService->sL(self::LANGUAGE_FILE . 'noneLeftItems')];

        // Without "html" the none left extension falls back to its built-in markup
        $html = $settings->getString('noneLeft.html');
        if ($html !== '') {
            $options['html'] = $html;
        }

        return new IasExtension(self::NONE_LEFT, self::JAVASCRIPT_PATH . 'NoneLeft.js', 'IASNoneLeftExtension', $options);
    }
}
