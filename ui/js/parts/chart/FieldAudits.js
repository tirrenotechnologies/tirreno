import {BaseLineChart} from './BaseLine.js?v=1.0.0-alpha';

export class FieldAuditsChart extends BaseLineChart {
    getSeries() {
        return [
            this.getDaySeries(),
            this.getSingleSeries('Total changes', 'yellow'),
        ];
    }
}
