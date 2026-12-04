<?php

declare(strict_types=1);

/*
 * This file is part of the package jweiland/infinitescrolling.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace JWeiland\Infinitescrolling\Configuration;

use JWeiland\Infinitescrolling\Ias\IasExtension;
use JWeiland\Infinitescrolling\Ias\IasExtensionCollection;

/**
 * Configuration passed to Resources/Public/JavaScript/infinitescrolling.js as window.InfiniteScrollingConfig
 */
final readonly class FrontendConfiguration implements \JsonSerializable
{
    public function __construct(
        private InfiniteScrollingSettings $settings,
        private IasExtensionCollection $extensions,
    ) {}

    /**
     * @return array{
     *     container: string,
     *     scrollContainer: string,
     *     item: string,
     *     pagination: string,
     *     next: string,
     *     delay: int,
     *     negativeMargin: int,
     *     extensions: list<array{identifier: string, class: string, options: array<string, mixed>}>
     * }
     */
    public function jsonSerialize(): array
    {
        return [
            'container' => $this->settings->getString('container'),
            'scrollContainer' => $this->settings->getString('scrollContainer'),
            'item' => $this->settings->getString('item'),
            'pagination' => $this->settings->getString('pagination'),
            'next' => $this->settings->getString('next'),
            'delay' => $this->settings->getInt('delay'),
            'negativeMargin' => $this->settings->getInt('negativeMargin'),
            'extensions' => array_values(array_map(
                static fn(IasExtension $extension): array => $extension->toJavaScriptConfiguration(),
                iterator_to_array($this->extensions),
            )),
        ];
    }
}
