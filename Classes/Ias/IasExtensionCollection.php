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
 * Ordered list of IAS extensions. The order defines the order in which
 * the JavaScript files are included and the extensions are registered at IAS.
 *
 * @implements \IteratorAggregate<string, IasExtension>
 */
final class IasExtensionCollection implements \IteratorAggregate, \Countable
{
    /**
     * @var array<string, IasExtension>
     */
    private array $extensions = [];

    public function add(IasExtension $extension): void
    {
        $this->assertNotRegistered($extension->identifier);
        $this->extensions[$extension->identifier] = $extension;
    }

    public function insertBefore(IasExtension $extension, string $referenceIdentifier): void
    {
        $this->insertAt($extension, $this->getPosition($referenceIdentifier));
    }

    public function insertAfter(IasExtension $extension, string $referenceIdentifier): void
    {
        $this->insertAt($extension, $this->getPosition($referenceIdentifier) + 1);
    }

    /**
     * Replaces a registered extension, keeping its position.
     */
    public function replace(IasExtension $extension): void
    {
        $this->assertRegistered($extension->identifier);
        $this->extensions[$extension->identifier] = $extension;
    }

    public function remove(string $identifier): void
    {
        unset($this->extensions[$identifier]);
    }

    public function has(string $identifier): bool
    {
        return isset($this->extensions[$identifier]);
    }

    public function get(string $identifier): IasExtension
    {
        $this->assertRegistered($identifier);

        return $this->extensions[$identifier];
    }

    /**
     * @return list<string>
     */
    public function getIdentifiers(): array
    {
        return array_keys($this->extensions);
    }

    /**
     * @return \ArrayIterator<string, IasExtension>
     */
    public function getIterator(): \ArrayIterator
    {
        return new \ArrayIterator($this->extensions);
    }

    public function count(): int
    {
        return count($this->extensions);
    }

    private function insertAt(IasExtension $extension, int $position): void
    {
        $this->assertNotRegistered($extension->identifier);

        $this->extensions = array_slice($this->extensions, 0, $position, true)
            + [$extension->identifier => $extension]
            + array_slice($this->extensions, $position, null, true);
    }

    private function getPosition(string $identifier): int
    {
        $this->assertRegistered($identifier);

        return (int)array_search($identifier, $this->getIdentifiers(), true);
    }

    private function assertRegistered(string $identifier): void
    {
        if (!$this->has($identifier)) {
            throw new \OutOfBoundsException(
                sprintf('IAS extension "%s" is not registered.', $identifier),
                1764835211,
            );
        }
    }

    private function assertNotRegistered(string $identifier): void
    {
        if ($this->has($identifier)) {
            throw new \InvalidArgumentException(
                sprintf('IAS extension "%s" is already registered. Use replace() to change it.', $identifier),
                1764835212,
            );
        }
    }
}
