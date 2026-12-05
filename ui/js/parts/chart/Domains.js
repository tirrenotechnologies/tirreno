import {BaseLineChart} from './BaseLine.js?v=1.0.0-alpha';

export class DomainsChart extends BaseLineChart {
    getSeries() {
        return [
            this.getDaySeries(),
            this.getSingleSeries('Total domains', 'green'),
            this.getSingleSeries('New domains', 'yellow'),
        ];
    }
}
