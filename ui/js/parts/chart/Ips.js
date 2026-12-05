import {BaseLineChart} from './BaseLine.js?v=1.0.0-alpha';

export class IpsChart extends BaseLineChart {
    getSeries() {
        return [
            this.getDaySeries(),
            this.getSingleSeries('Residential', 'green'),
            this.getSingleSeries('Privacy', 'yellow'),
            this.getSingleSeries('Suspicious', 'red'),
        ];
    }
}
