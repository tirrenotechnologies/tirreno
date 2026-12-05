import {BaseLineChart} from './BaseLine.js?v=1.0.0-alpha';

export class UsersChart extends BaseLineChart {
    getSeries() {
        return [
            this.getDaySeries(),
            this.getSingleSeries('High trust', 'green'),
            this.getSingleSeries('Average trust', 'yellow'),
            this.getSingleSeries('In review', 'purple'),
        ];
    }
}
