export interface UpdatableItem {
  name: string;
  sellIn: number;
  quality: number;
}

export interface ItemUpdater {
  update(item: UpdatableItem): void;
}

export class NormalItemUpdater implements ItemUpdater {
  constructor(private readonly degradationPerDay = 1) {}

  update(item: UpdatableItem): void {
    item.sellIn--;
    const degradation =
      item.sellIn < 0 ? this.degradationPerDay * 2 : this.degradationPerDay;
    item.quality = Math.max(0, item.quality - degradation);
  }
}

export class AgedBrieUpdater implements ItemUpdater {
  update(item: UpdatableItem): void {
    item.sellIn--;
    const increase = item.sellIn < 0 ? 2 : 1;
    item.quality = Math.min(50, item.quality + increase);
  }
}

export class BackstagePassUpdater implements ItemUpdater {
  update(item: UpdatableItem): void {
    if (item.sellIn <= 0) {
      item.quality = 0;
    } else {
      const increase = item.sellIn <= 5 ? 3 : item.sellIn <= 10 ? 2 : 1;
      item.quality = Math.min(50, item.quality + increase);
    }
    item.sellIn--;
  }
}

export class SulfurasUpdater implements ItemUpdater {
  update(): void {

  }
}
