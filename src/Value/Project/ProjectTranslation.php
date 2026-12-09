<?php

declare(strict_types=1);

namespace LukaLtaApi\Value\Project;

use JsonSerializable;
use LukaLtaApi\Exception\ApiInvalidArgumentException;

/**
 * Uebersetzbare Projekttexte einer Sprache. Jeder Wert ist optional —
 * fehlt er, faellt die Ausgabe auf den deutschen Text zurueck.
 */
final class ProjectTranslation implements JsonSerializable
{
    /** Entspricht projects.short_description_en */
    private const int MAX_SHORT_DESCRIPTION_LENGTH = 255;

    /** Entspricht projects.role_en und projects.live_label_en */
    private const int MAX_LABEL_LENGTH = 100;

    private function __construct(
        private readonly ?string $shortDescription,
        private readonly ?string $description,
        private readonly ?string $role,
        private readonly ?string $liveLabel,
    ) {
    }

    public static function empty(): self
    {
        return new self(null, null, null, null);
    }

    public static function fromDatabase(array $row, string $suffix): self
    {
        return new self(
            $row['short_description' . $suffix],
            $row['description' . $suffix],
            $row['role' . $suffix],
            $row['live_label' . $suffix],
        );
    }

    /** Partielles Update: nur uebergebene Keys werden uebernommen (PATCH-Semantik). */
    public function withChanges(mixed $data): self
    {
        if (!is_array($data)) {
            throw new ApiInvalidArgumentException('Field translations.en must be an object.', 400);
        }

        return new self(
            self::parseField($data, 'shortDescription', $this->shortDescription, self::MAX_SHORT_DESCRIPTION_LENGTH),
            self::parseField($data, 'description', $this->description, null),
            self::parseField($data, 'role', $this->role, self::MAX_LABEL_LENGTH),
            self::parseField($data, 'liveLabel', $this->liveLabel, self::MAX_LABEL_LENGTH),
        );
    }

    private static function parseField(array $data, string $key, ?string $current, ?int $maxLength): ?string
    {
        if (!array_key_exists($key, $data)) {
            return $current;
        }

        $value = $data[$key];

        if ($value === null) {
            return null;
        }

        if (!is_string($value)) {
            throw new ApiInvalidArgumentException(sprintf('Field translations.en.%s must be a string.', $key), 400);
        }

        $trimmed = trim($value);

        if ($trimmed === '') {
            return null;
        }

        if ($maxLength !== null && mb_strlen($trimmed) > $maxLength) {
            throw new ApiInvalidArgumentException(
                sprintf('Field translations.en.%s must not exceed %d characters.', $key, $maxLength),
                400,
            );
        }

        return $trimmed;
    }

    public function getShortDescription(): ?string
    {
        return $this->shortDescription;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getRole(): ?string
    {
        return $this->role;
    }

    public function getLiveLabel(): ?string
    {
        return $this->liveLabel;
    }

    public function toDatabaseRow(string $suffix): array
    {
        return [
            'short_description' . $suffix => $this->shortDescription,
            'description' . $suffix       => $this->description,
            'role' . $suffix              => $this->role,
            'live_label' . $suffix        => $this->liveLabel,
        ];
    }

    public function toArray(): array
    {
        return [
            'shortDescription' => $this->shortDescription,
            'description'      => $this->description,
            'role'             => $this->role,
            'liveLabel'        => $this->liveLabel,
        ];
    }

    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
