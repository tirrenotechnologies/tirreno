import {BaseLineChart} from './BaseLine.js?v=1.0.0-alpha';

export class IspsChart extends BaseLineChart {
    getSeries() {
        return [
            this.getDaySeries(),
            this.getSingleSeries('Total ISPs', 'green'),
            this.getSingleSeries('New ISPs', 'yellow'),
        ];
    }
}
