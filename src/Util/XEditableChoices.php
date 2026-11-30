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

namespace Sonata\AdminBundle\Util;

/**
 * Reads the "choices" option of an editable list field. The list renders the choices with it and the
 * inline edit checks the submitted value against it, so both always agree on the available values.
 *
 * @internal
 */
final class XEditableChoices
{
    /**
     * Normalizes the "choices" option into the x-editable [{value, text}] format.
     *
     * With the choices ['Status1' => 'Alias1', 'Status2' => 'Alias2'] this returns
     * [['value' => 'Status1', 'text' => 'Alias1'], ['value' => 'Status2', 'text' => 'Alias2']].
     *
     * @param array<mixed>                    $choices
     * @param (callable(string): string)|null $translate
     *
     * @return array<mixed>
     */
    public static function normalize(array $choices, ?callable $translate = null): array
    {
        reset($choices);
        $first = current($choices);
        if (\is_array($first)) {
            // the choices are already in the right format
            return $choices;
        }

        $xEditableChoices = [];
        foreach ($choices as $value => $text) {
            if (\is_array($text)) {
                // the choice is already in the right format
                $xEditableChoices[] = $text;

                break;
            }

            if ($text instanceof \BackedEnum) {
                $value = $text->value;
                $text = $text->name;
            }

            if (null !== $translate) {
                $text = $translate($text);
            }

            $xEditableChoices[] = [
                'value' => $value,
                'text' => $text,
            ];
        }

        return $xEditableChoices;
    }

    /**
     * Returns the values of the normalized choices as strings, which is how they are submitted.
     *
     * @param array<mixed> $choices
     *
     * @return list<string>
     */
    public static function values(array $choices): array
    {
        return array_map(
            static fn (mixed $value): string => \is_scalar($value) ? (string) $value : '',
            array_column(self::normalize($choices), 'value'),
        );
    }
}
