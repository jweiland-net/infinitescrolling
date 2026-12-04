<?php

declare(strict_types=1);

/*
 * This file is part of the package jweiland/infinitescrolling.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace JWeiland\Infinitescrolling\EventListener;

use JWeiland\Infinitescrolling\Configuration\FrontendConfiguration;
use JWeiland\Infinitescrolling\Configuration\InfiniteScrollingSettings;
use JWeiland\Infinitescrolling\Event\ModifyIasExtensionsEvent;
use JWeiland\Infinitescrolling\Ias\IasExtensionCollection;
use JWeiland\Infinitescrolling\Ias\IasExtensionCollectionFactory;
use JWeiland\Infinitescrolling\Site\SiteSetDetector;
use Psr\EventDispatcher\EventDispatcherInterface;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Attribute\AsEventListener;
use TYPO3\CMS\Core\Http\ApplicationType;
use TYPO3\CMS\Core\Page\AssetCollector;
use TYPO3\CMS\Core\Page\Event\BeforeJavaScriptsRenderingEvent;
use TYPO3\CMS\Core\Site\Entity\Site;
use TYPO3\CMS\Core\Site\Entity\SiteLanguage;

#[AsEventListener(
    identifier: 'jweiland-infinitescrolling/add-frontend-javascript',
)]
final readonly class AddFrontendJavaScriptListener
{
    private const JAVASCRIPT_PATH = 'EXT:infinitescrolling/Resources/Public/JavaScript/';

    /**
     * Infinite AJAX Scroll core, always required before any IAS extension
     */
    private const IAS_CORE_FILES = [
        'infinitescrolling-callback' => 'Ias/callback.js',
        'infinitescrolling-ias' => 'Ias/jquery-ias.js',
    ];

    public function __construct(
        private AssetCollector $assetCollector,
        private EventDispatcherInterface $eventDispatcher,
        private IasExtensionCollectionFactory $iasExtensionCollectionFactory,
        private SiteSetDetector $siteSetDetector,
    ) {}

    public function __invoke(BeforeJavaScriptsRenderingEvent $event): void
    {
        // The event is dispatched four times per page. Hook into the non-priority inline call only,
        // which is rendered before the JavaScript files, so the files added here are still rendered.
        if (!$event->isInline() || $event->isPriority()) {
            return;
        }

        // BeforeJavaScriptsRenderingEvent does not provide the request
        $request = $GLOBALS['TYPO3_REQUEST'] ?? null;
        if (!$request instanceof ServerRequestInterface || !ApplicationType::fromRequest($request)->isFrontend()) {
            return;
        }

        $site = $request->getAttribute('site');
        if (!$site instanceof Site || !$this->siteSetDetector->isActive($site)) {
            return;
        }

        $settings = new InfiniteScrollingSettings($site->getSettings());
        $extensions = $this->createExtensions($settings, $site, $request);

        $this->addJavaScriptFiles($settings, $extensions);
        $this->assetCollector->addInlineJavaScript(
            'infinitescrolling-config',
            'window.InfiniteScrollingConfig = '
                . json_encode(new FrontendConfiguration($settings, $extensions), JSON_THROW_ON_ERROR) . ';',
            [],
            ['csp' => true],
        );
    }

    private function createExtensions(
        InfiniteScrollingSettings $settings,
        Site $site,
        ServerRequestInterface $request,
    ): IasExtensionCollection {
        $siteLanguage = $request->getAttribute('language');
        if (!$siteLanguage instanceof SiteLanguage) {
            $siteLanguage = $site->getDefaultLanguage();
        }

        $event = new ModifyIasExtensionsEvent(
            $this->iasExtensionCollectionFactory->create($settings, $siteLanguage, $request),
            $site,
            $request,
        );
        $this->eventDispatcher->dispatch($event);

        return $event->getExtensions();
    }

    /**
     * Includes the JavaScript files in this order: jQuery (optional), IAS core, IAS extensions, initialization
     */
    private function addJavaScriptFiles(InfiniteScrollingSettings $settings, IasExtensionCollection $extensions): void
    {
        if ($settings->getBool('includeJQueryLibrary')) {
            $this->assetCollector->addJavaScript('infinitescrolling-jquery', self::JAVASCRIPT_PATH . 'jquery-3.7.1.min.js');
        }

        foreach (self::IAS_CORE_FILES as $identifier => $file) {
            $this->assetCollector->addJavaScript($identifier, self::JAVASCRIPT_PATH . $file);
        }

        foreach ($extensions as $extension) {
            $this->assetCollector->addJavaScript(
                'infinitescrolling-extension-' . $extension->identifier,
                $extension->javaScriptFile,
            );
        }

        $this->assetCollector->addJavaScript('infinitescrolling-init', self::JAVASCRIPT_PATH . 'infinitescrolling.js');
    }
}
