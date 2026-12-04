<?php

declare(strict_types=1);

/*
 * This file is part of the package jweiland/infinitescrolling.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace JWeiland\Infinitescrolling\Resource;

use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\SystemResource\Exception\SystemResourceException;
use TYPO3\CMS\Core\SystemResource\Publishing\SystemResourcePublisherInterface;
use TYPO3\CMS\Core\SystemResource\SystemResourceFactory;

/**
 * Resolves a resource string like "EXT:my_sitepackage/Resources/Public/Icons/spinner.gif" to a public URI.
 */
final readonly class PublicResourceUriResolver
{
    public function __construct(
        private SystemResourceFactory $systemResourceFactory,
        private SystemResourcePublisherInterface $systemResourcePublisher,
    ) {}

    /**
     * @return string The public URI, or an empty string if the resource string is empty or cannot be resolved
     */
    public function resolve(string $resource, ServerRequestInterface $request): string
    {
        if ($resource === '') {
            return '';
        }

        try {
            $publicResource = $this->systemResourceFactory->createPublicResource($resource);
            return (string)$this->systemResourcePublisher->generateUri($publicResource, $request);
        } catch (SystemResourceException) {
            return '';
        }
    }
}
