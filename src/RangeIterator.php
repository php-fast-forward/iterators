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

use OverflowException;
use Iterator;
use Countable;
use InvalidArgumentException;

/**
 * An iterator that behaves like PHP's `range()` function.
 * It supports both ascending and descending sequences and allows iteration
 * over floating-point or integer ranges.
 *
 * ## Usage Example:
 *
 * @example Iterating Over an Integer Range
 * ```php
 * use FastForward\Iterator\RangeIterator;
 *
 * $iterator = new RangeIterator(1, 10, 2);
 *
 * foreach ($iterator as $key => $value) {
 *     echo "[$key] => $value\n";
 * }
 * // Output:
 * // [0] => 1
 * // [1] => 3
 * // [2] => 5
 * // [3] => 7
 * // [4] => 9
 * ```
 * @example Iterating Over a Floating-Point Range
 * ```php
 * use FastForward\Iterator\RangeIterator;
 *
 * $iterator = new RangeIterator(0.5, 2.5, 0.5);
 *
 * foreach ($iterator as $value) {
 *     echo $value . "\n";
 * }
 * // Output:
 * // 0.5
 * // 1.0
 * // 1.5
 * // 2.0
 * // 2.5
 * ```
 * @example Iterating Over a Floating-Point Range Including the Boundary
 * ```php
 * use FastForward\Iterator\RangeIterator;
 *
 * $iterator = new RangeIterator(0, 5, 1.5, true);
 *
 * foreach ($iterator as $value) {
 *     echo $value . "\n";
 * }
 * // Output:
 * // 0
 * // 1.5
 * // 3.0
 * // 4.5
 * // 5.0
 * ```
 *
 * **Note:** If the `step` is larger than the absolute difference between `start` and `end`,
 * an `InvalidArgumentException` is thrown.
 *
 * @since 1.0.0
 */
class RangeIterator implements Iterator, Countable
{
    /**
     * @var int the current key (index) in the iteration
     */
    private int $key = 0;

    /**
     * @var float|int the current value in the iteration
     */
    private float|int $current;

    /**
     * @var float|int the step size for each iteration
     */
    private readonly float|int $step;

    /**
     * Initializes the RangeIterator.
     *
     * @param float|int $start the starting value of the range
     * @param float|int $end the ending value of the range
     * @param float|int $step the step size between values (must be positive)
     * @param bool $includeBoundary whether the iterator should force the end value when the next step would overshoot it
     *
     * @throws InvalidArgumentException if step is non-positive or greater than the range size
     */
    public function __construct(
        private readonly float|int $start,
        private readonly float|int $end,
        float|int $step = 1,
        private readonly bool $includeBoundary = false
    ) {
        if ($step <= 0) {
            throw new InvalidArgumentException('Step must be a positive integer or float.');
        }

        $rangeSize = abs($this->end - $this->start);

        if ($rangeSize > 0 && $step > $rangeSize) {
            throw new InvalidArgumentException(
                'Step cannot be greater than the absolute difference between start and end.'
            );
        }

        $this->step    = ($start > $end) ? -$step : $step;
        $this->current = $start;
    }

    /**
     * Returns the current value in the range.
     *
     * @return float|int the current value
     */
    public function current(): float|int
    {
        return $this->current;
    }

    /**
     * Returns the current key (index).
     *
     * @return int the current index in the iteration
     */
    public function key(): int
    {
        return $this->key;
    }

    /**
     * Moves to the next value in the range.
     *
     * @return void
     */
    public function next(): void
    {
        ++$this->key;
        $this->current = $this->start + $this->key * $this->step;

        if ($this->valid()) {
            $this->current = $this->step > 0
                ? min($this->current, $this->end)
                : max($this->current, $this->end);
        }
    }

    /**
     * Resets the iterator to the start of the range.
     *
     * @return void
     */
    public function rewind(): void
    {
        $this->current = $this->start;
        $this->key = 0;
    }

    /**
     * Checks if the current position is within the valid range.
     *
     * @return bool true if the current value is within the valid range, false otherwise
     */
    public function valid(): bool
    {
        return $this->key <= $this->lastIndex();
    }

    /**
     * Counts the total number of steps in the range.
     *
     * @return int the number of elements in the range
     *
     * @throws OverflowException when the count cannot fit in a PHP integer
     */
    public function count(): int
    {
        $last = $this->lastIndex();
        if ($last >= \PHP_INT_MAX) {
            throw new OverflowException('The range size exceeds PHP_INT_MAX.');
        }

        return (int) $last + 1;
    }

    /**
     * @return float|int the final index, even when the count exceeds PHP_INT_MAX
     */
    private function lastIndex(): float|int
    {
        $length = abs($this->end - $this->start);
        $step = abs($this->step);
        if (\is_int($length) && \is_int($step)) {
            return intdiv($length, $step) + (int) ($this->includeBoundary && 0 !== $length % $step);
        }

        $quotient = $length / $step;
        $nearest = round($quotient);
        if ($this->start + $nearest * $this->step === (float) $this->end
            || abs($quotient - $nearest) <= 4 * \PHP_FLOAT_EPSILON * max(1, $quotient)) {
            $quotient = $nearest;
        }

        return $this->includeBoundary ? ceil($quotient) : floor($quotient);
    }
}
