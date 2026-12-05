import {BaseLineChart} from './BaseLine.js?v=1.0.0-alpha';

export class ReviewQueueChart extends BaseLineChart {
    getSeries() {
        return [
            this.getDaySeries(),
            this.getSingleSeries('Whitelisted', 'green'),
            this.getSingleSeries('In review', 'purple'),
            this.getSingleSeries('Blacklisted', 'red'),
        ];
    }
}
