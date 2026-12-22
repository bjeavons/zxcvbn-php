<?php

declare(strict_types=1);

namespace ZxcvbnPhp\Test\Matchers;

use ZxcvbnPhp\Matchers\L33tMatch;

class MockL33tMatch extends L33tMatch
{
    public static function getL33tSubtable(string $password): array
    {
        return parent::getL33tSubtable($password);
    }

    public static function getL33tSubstitutions(array $subtable): array
    {
        return parent::getL33tSubstitutions($subtable);
    }

    public function getL33tVariations(): float
    {
        return parent::getL33tVariations();
    }

    protected static function getRankedDictionaries(): array
    {
        return [
            'words' => [
                'aac' => 1,
                'password' => 3,
                'paassword' => 4,
                'asdf0' => 5,
            ],
            'words2' => [
                'cgo' => 1,
            ]
        ];
    }

    protected static function getL33tTable(): array
    {
        return [
            'a' => ['4', '@'],
            'c' => ['(', '{', '[', '<'],
            'g' => ['6', '9'],
            'o' => ['0'],
        ];
    }
}
