<?php

declare(strict_types=1);

/*
 * This file is part of the package jweiland/infinitescrolling.
 *
 * For the full copyright and license information, please read the
 * LICENSE file that was distributed with this source code.
 */

namespace JWeiland\Infinitescrolling\Ias;

/**
 * Describes one Infinite AJAX Scroll extension: the JavaScript file defining it,
 * the global JavaScript class to instantiate and the options passed to its constructor.
 */
final readonly class IasExtension
{
    private const JAVASCRIPT_IDENTIFIER_PATTERN = '/^[A-Za-z_$][A-Za-z0-9_$]*$/';

    /**
     * @param array<string, mixed> $options
     */
    public function __construct(
        public string $identifier,
        public string $javaScriptFile,
        public string $javaScriptClass,
        public array $options = [],
    ) {
        if ($identifier === '') {
            throw new \InvalidArgumentException('The identifier of an IAS extension must not be empty.', 1764835201);
        }

        if ($javaScriptFile === '') {
            throw new \InvalidArgumentException(
                sprintf('The JavaScript file of IAS extension "%s" must not be empty.', $identifier),
                1764835202,
            );
        }

        if (preg_match(self::JAVASCRIPT_IDENTIFIER_PATTERN, $javaScriptClass) !== 1) {
            throw new \InvalidArgumentException(
                sprintf('"%s" of IAS extension "%s" is no valid JavaScript class name.', $javaScriptClass, $identifier),
                1764835203,
            );
        }
    }

    /**
     * @return array{identifier: string, class: string, options: array<string, mixed>}
     */
    public function toJavaScriptConfiguration(): array
    {
        return [
            'identifier' => $this->identifier,
            'class' => $this->javaScriptClass,
            'options' => $this->options,
        ];
    }
}
