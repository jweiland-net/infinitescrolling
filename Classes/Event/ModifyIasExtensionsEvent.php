<?php

declare(strict_types=1);

/*
 * This file is part of the package jweiland/infinitescrolling.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace JWeiland\Infinitescrolling\Event;

use JWeiland\Infinitescrolling\Ias\IasExtensionCollection;
use Psr\Http\Message\ServerRequestInterface;
use TYPO3\CMS\Core\Site\Entity\Site;

/**
 * Allows to add, remove, replace and reorder the IAS extensions before their
 * JavaScript files are included and they are registered in the frontend.
 */
final readonly class ModifyIasExtensionsEvent
{
    public function __construct(
        private IasExtensionCollection $extensions,
        private Site $site,
        private ServerRequestInterface $request,
    ) {}

    public function getExtensions(): IasExtensionCollection
    {
        return $this->extensions;
    }

    public function getSite(): Site
    {
        return $this->site;
    }

    public function getRequest(): ServerRequestInterface
    {
        return $this->request;
    }
}
