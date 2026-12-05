import {BaseLineChart} from './BaseLine.js?v=1.0.0-alpha';

export class ResourcesChart extends BaseLineChart {
    getSeries() {
        return [
            this.getDaySeries(),
            this.getSingleSeries('200', 'green'),
            this.getSingleSeries('404', 'yellow'),
            this.getSingleSeries('403 & 500', 'red'),
        ];
    }
}
