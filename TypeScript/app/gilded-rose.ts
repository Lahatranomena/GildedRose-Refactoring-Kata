import {
  AgedBrieUpdater,
  BackstagePassUpdater,
  ItemUpdater,
  NormalItemUpdater,
  SulfurasUpdater,
} from './item-updaters';

export class Item {
  name: string;
  sellIn: number;
  quality: number;

  constructor(name: string, sellIn: number, quality: number) {
    this.name = name;
    this.sellIn = sellIn;
    this.quality = quality;
  }
}

const AGED_BRIE = 'Aged Brie';
const SULFURAS = 'Sulfuras, Hand of Ragnaros';
const BACKSTAGE_PASS = 'Backstage passes to a TAFKAL80ETC concert';

export class GildedRose {
  items: Array<Item>;

  constructor(items = [] as Array<Item>) {
    this.items = items;
  }

  updateQuality() {
    for (const item of this.items) {
      this.updaterFor(item).update(item);
    }
    return this.items;
  }

  private updaterFor(item: Item): ItemUpdater {
    switch (true) {
      case item.name === AGED_BRIE:
        return new AgedBrieUpdater();
      case item.name === SULFURAS:
        return new SulfurasUpdater();
      case item.name === BACKSTAGE_PASS:
        return new BackstagePassUpdater();
      case item.name.startsWith('Conjured'):
        return new NormalItemUpdater(2);
      default:
        return new NormalItemUpdater();
    }
  }
}
