import {BaseLineChart} from './BaseLine.js?v=1.0.0-alpha';

export class BlacklistChart extends BaseLineChart {
    getSeries() {
        return [
            this.getDaySeries(),
            this.getSingleSeries('Manually blacklisted entities', 'red'),
            this.getSingleSeries('Auto-blacklisted entities', 'yellow'),
        ];
    }
}
