<?php

declare(strict_types=1);

/*
 * This file is part of the Sonata Project package.
 *
 * (c) Thomas Rabaix <thomas.rabaix@sonata-project.org>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace Sonata\AdminBundle\Tests\Util;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Sonata\AdminBundle\Tests\Fixtures\Enum\Suit;
use Sonata\AdminBundle\Util\XEditableChoices;

final class XEditableChoicesTest extends TestCase
{
    /**
     * @param array<mixed> $choices
     * @param array<mixed> $expected
     */
    #[DataProvider('provideNormalizeCases')]
    public function testNormalize(array $choices, array $expected): void
    {
        static::assertSame($expected, XEditableChoices::normalize($choices));
    }

    /**
     * @return iterable<string, array{array<mixed>, array<mixed>}>
     */
    public static function provideNormalizeCases(): iterable
    {
        yield 'value => label' => [
            ['Status1' => 'Alias1', 'Status2' => 'Alias2'],
            [['value' => 'Status1', 'text' => 'Alias1'], ['value' => 'Status2', 'text' => 'Alias2']],
        ];

        yield 'integer keys' => [
            [1 => 'One', 2 => 'Two'],
            [['value' => 1, 'text' => 'One'], ['value' => 2, 'text' => 'Two']],
        ];

        yield 'backed enums' => [
            [Suit::Hearts, Suit::Spades],
            [['value' => 'H', 'text' => 'Hearts'], ['value' => 'S', 'text' => 'Spades']],
        ];

        yield 'already in the x-editable format' => [
            [['value' => 'a', 'text' => 'A'], ['value' => 'b', 'text' => 'B']],
            [['value' => 'a', 'text' => 'A'], ['value' => 'b', 'text' => 'B']],
        ];

        yield 'an x-editable entry stops the value => label list' => [
            [1 => 'One', ['value' => 'x', 'text' => 'X'], 3 => 'Three'],
            [['value' => 1, 'text' => 'One'], ['value' => 'x', 'text' => 'X']],
        ];

        yield 'empty' => [[], []];
    }

    public function testNormalizeTranslatesTheTexts(): void
    {
        static::assertSame(
            [['value' => 'draft', 'text' => 'trans(Draft)'], ['value' => 'H', 'text' => 'trans(Hearts)']],
            XEditableChoices::normalize(
                ['draft' => 'Draft', Suit::Hearts],
                static fn (string $text): string => \sprintf('trans(%s)', $text)
            )
        );
    }

    /**
     * @param array<mixed> $choices
     * @param list<string> $expected
     */
    #[DataProvider('provideValuesCases')]
    public function testValues(array $choices, array $expected): void
    {
        static::assertSame($expected, XEditableChoices::values($choices));
    }

    /**
     * @return iterable<string, array{array<mixed>, list<string>}>
     */
    public static function provideValuesCases(): iterable
    {
        yield 'value => label' => [['draft' => 'Draft', 'published' => 'Published'], ['draft', 'published']];
        yield 'integer keys as strings' => [[1 => 'One', 2 => 'Two'], ['1', '2']];
        yield 'backed enums' => [[Suit::Hearts, Suit::Spades], ['H', 'S']];
        yield 'x-editable format' => [[['value' => 'a', 'text' => 'A'], ['value' => 2, 'text' => 'B']], ['a', '2']];
        yield 'stops like the list' => [[1 => 'One', ['value' => 'x', 'text' => 'X'], 3 => 'Three'], ['1', 'x']];
    }
}
