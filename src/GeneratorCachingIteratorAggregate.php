<?php

declare(strict_types=1);

/**
 * This file is part of php-fast-forward/iterators.
 *
 * This source file is subject to the license that is bundled
 * with this source code in the file LICENSE.
 *
 * @copyright Copyright (c) 2025-2026 Felipe Sayão Lobato Abreu <github@mentordosnerds.com>
 * @license   https://opensource.org/licenses/MIT MIT License
 *
 * @see       https://github.com/php-fast-forward/iterators
 * @see       https://github.com/php-fast-forward
 * @see       https://datatracker.ietf.org/doc/html/rfc2119
 */

namespace FastForward\Iterator;

use CachingIterator;
use Generator;
use Traversable;

/**
 * A caching iterator aggregate designed to wrap a generator and cache its results.
 *
 * This class allows wrapping a `Generator` or a `callable` returning a generator,
 * caching its values to enable multiple iterations over the same dataset.
 *
 * ## Usage Example:
 *
 * @example Using a Generator
 * ```php
 * use FastForward\Iterator\GeneratorCachingIteratorAggregate;
 *
 * $iterator = new GeneratorCachingIteratorAggregate(
 *     (function () {
 *         yield 'A';
 *         yield 'B';
 *         yield 'C';
 *     })()
 * );
 *
 * foreach ($iterator as $value) {
 *     echo $value; // Outputs: A B C
 * }
 *
 * foreach ($iterator as $value) {
 *     echo $value; // Outputs: A B C (cached)
 * }
 * ```
 * @example Using a Callable that Returns a Generator
 * ```php
 * use FastForward\Iterator\GeneratorCachingIteratorAggregate;
 *
 * $iterator = new GeneratorCachingIteratorAggregate(fn () => (function () {
 *     yield 1;
 *     yield 2;
 *     yield 3;
 * })());
 *
 * foreach ($iterator as $value) {
 *     echo $value; // Outputs: 1 2 3
 * }
 *
 * foreach ($iterator as $value) {
 *     echo $value; // Outputs: 1 2 3 (cached)
 * }
 * ```
 *
 * **Note:** If a callable is provided, it is automatically converted to a generator
 * using `ClosureFactoryIteratorAggregate`.
 *
 * @since 1.0.0
 */
class GeneratorCachingIteratorAggregate extends CountableIteratorAggregate
{
    /**
     * @var CachingIterator the caching iterator that stores generated values
     */
    private readonly CachingIterator $cachingIterator;

    private bool $initialized = false;

    private array $cache = [];

    /**
     * Initializes the caching iterator with a generator or a callable returning a generator.
     *
     * If a callable is provided, it is wrapped in a `ClosureFactoryIteratorAggregate` to generate the iterator.
     *
     * @param callable|Generator $generator the generator or a callable returning a generator
     */
    public function __construct(callable|Generator $generator)
    {
        if (\is_callable($generator)) {
            $generator = (new ClosureFactoryIteratorAggregate($generator))->getIterator();
        }

        $this->cachingIterator = new CachingIterator($generator, 0);
    }

    /**
     * Retrieves the iterator, either from the cache or the generator itself.
     *
     * This method ensures that once a generator is iterated, its values
     * remain available for subsequent iterations.
     *
     * @return Traversable the cached or fresh iterator
     */
    public function getIterator(): Traversable
    {
        if (! $this->initialized) {
            $this->cachingIterator->rewind();
            $this->initialized = true;
        }

        for ($position = 0;; ++$position) {
            if (! isset($this->cache[$position])) {
                if (! $this->cachingIterator->valid()) {
                    return;
                }
                $this->cache[] = [$this->cachingIterator->key(), $this->cachingIterator->current()];
                $this->cachingIterator->next();
            }
            [$key, $value] = $this->cache[$position];
            yield $key => $value;
        }
    }
}
