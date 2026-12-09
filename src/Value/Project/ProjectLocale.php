<?php

declare(strict_types=1);

namespace LukaLtaApi\Value\Project;

use LukaLtaApi\Exception\ApiInvalidArgumentException;

/** Sprache der Projekttexte in oeffentlichen Antworten. Deutsch ist die Grundsprache. */
enum ProjectLocale: string
{
    case DE = 'de';
    case EN = 'en';

    /** Ohne Angabe gilt Deutsch; ein unbekannter Wert ist ein Client-Fehler. */
    public static function fromQueryParam(mixed $value): self
    {
        if ($value === null || $value === '') {
            return self::DE;
        }

        $locale = is_string($value) ? self::tryFrom(strtolower($value)) : null;

        if ($locale === null) {
            throw new ApiInvalidArgumentException('Query parameter lang must be "de" or "en".', 400);
        }

        return $locale;
    }
}
