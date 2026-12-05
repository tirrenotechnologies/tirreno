import {BaseLineChart} from './BaseLine.js?v=1.0.0-alpha';

export class LogbookChart extends BaseLineChart {
    getSeries() {
        return [
            this.getDaySeries(),
            this.getSingleSeries('Success', 'green'),
            this.getSingleSeries('Validation issues', 'yellow'),
            this.getSingleSeries('Failed', 'red'),
        ];
    }
}
