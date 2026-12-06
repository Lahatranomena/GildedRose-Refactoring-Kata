<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    private const BRIE = 'Aged Brie';

    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const PASSES = 'Backstage passes to a TAFKAL80ETC concert';

    private const CONJURED = 'Conjured Mana Cake';

    /**
     * @dataProvider provideCases
     */
    public function testUpdateQuality(
        string $name,
        int $sellIn,
        int $quality,
        int $expectedSellIn,
        int $expectedQuality
    ): void {
        $items = [new Item($name, $sellIn, $quality)];

        (new GildedRose($items))->updateQuality();

        $this->assertSame($expectedSellIn, $items[0]->sellIn, 'sellIn');
        $this->assertSame($expectedQuality, $items[0]->quality, 'quality');
    }

    /**
     * @return array<string, array{string, int, int, int, int}>
     */
    public function provideCases(): array
    {
        return [
            // name, sellIn, quality => expected sellIn, expected quality

            // Objet normal
            'normal: baisse de 1' => ['foo', 10, 20, 9, 19],
            'normal: périmé baisse de 2' => ['foo', 0, 20, -1, 18],
            'normal: jamais négatif' => ['foo', 5, 0, 4, 0],
            'normal: périmé jamais négatif' => ['foo', 0, 1, -1, 0],

            // Aged Brie
            'brie: monte de 1' => [self::BRIE, 10, 20, 9, 21],
            'brie: périmé monte de 2' => [self::BRIE, 0, 20, -1, 22],
            'brie: plafonné à 50' => [self::BRIE, 5, 50, 4, 50],
            'brie: périmé plafonné à 50' => [self::BRIE, 0, 49, -1, 50],

            // Sulfuras
            'sulfuras: ne change pas' => [self::SULFURAS, 5, 80, 5, 80],
            'sulfuras: sellIn 0' => [self::SULFURAS, 0, 80, 0, 80],
            'sulfuras: sellIn négatif' => [self::SULFURAS, -1, 80, -1, 80],

            // Backstage passes
            'passes: > 10 jours +1' => [self::PASSES, 15, 20, 14, 21],
            'passes: 10 jours +2' => [self::PASSES, 10, 20, 9, 22],
            'passes: 6 jours +2' => [self::PASSES, 6, 20, 5, 22],
            'passes: 5 jours +3' => [self::PASSES, 5, 20, 4, 23],
            'passes: 1 jour +3' => [self::PASSES, 1, 20, 0, 23],
            'passes: après concert 0' => [self::PASSES, 0, 20, -1, 0],
            'passes: plafonné à 50 (10j)' => [self::PASSES, 10, 49, 9, 50],
            'passes: plafonné à 50 (5j)' => [self::PASSES, 5, 49, 4, 50],

            // Conjured (ÉCHOUERA tant que la fonctionnalité n'est pas faite)
            'conjured: baisse de 2' => [self::CONJURED, 10, 20, 9, 18],
            'conjured: périmé baisse de 4' => [self::CONJURED, 0, 20, -1, 16],
            'conjured: jamais négatif' => [self::CONJURED, 5, 1, 4, 0],
            'conjured: périmé jamais négatif' => [self::CONJURED, 0, 3, -1, 0],
        ];
    }
}
