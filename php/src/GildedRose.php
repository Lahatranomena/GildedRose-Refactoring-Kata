<?php

declare(strict_types=1);

namespace GildedRose;

use GildedRose\Updater\AgedBrieUpdater;
use GildedRose\Updater\BackstagePassUpdater;
use GildedRose\Updater\ItemUpdater;
use GildedRose\Updater\NormalItemUpdater;
use GildedRose\Updater\SulfurasUpdater;

final class GildedRose
{
    private const AGED_BRIE = 'Aged Brie';

    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const BACKSTAGE_PASS = 'Backstage passes to a TAFKAL80ETC concert';

    private const CONJURED_PREFIX = 'Conjured';

    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->updaterFor($item)->update($item);
        }
    }

    private function updaterFor(Item $item): ItemUpdater
    {
        return match (true) {
            $item->name === self::AGED_BRIE => new AgedBrieUpdater(),
            $item->name === self::SULFURAS => new SulfurasUpdater(),
            $item->name === self::BACKSTAGE_PASS => new BackstagePassUpdater(),
            str_starts_with($item->name, self::CONJURED_PREFIX) => new NormalItemUpdater(2),
            default => new NormalItemUpdater(),
        };
    }
}
