import {BasePage} from './Base.js?v=1.0.0-alpha';
import {SequentialLoad} from '../parts/SequentialLoad.js?v=1.0.0-alpha';
import {DatesFilter} from '../parts/DatesFilter.js?v=1.0.0-alpha';
import {SearchFilter} from '../parts/SearchFilter.js?v=1.0.0-alpha';
import {FieldAuditsChart} from '../parts/chart/FieldAudits.js?v=1.0.0-alpha';
import {FieldAuditsGrid} from '../parts/grid/FieldAudits.js?v=1.0.0-alpha';

export class FieldAuditsPage extends BasePage {
    constructor() {
        super('fields');
    }

    initUi() {
        const datesFilter  = new DatesFilter();
        const searchFilter = new SearchFilter();

        this.setBaseFilters(datesFilter, searchFilter);

        const gridParams = {
            url:        `${window.app_base}/loadFieldAudits`,
            //tileId:     '',
            tableId:    'field-audits-table',

            dateRangeGrid:      true,
            singleUser:         false,
            timeFrameTotalUrl:  `${window.app_base}/loadFieldAuditsTimeFrameTotal`,
            totals: {
                type: 'field',
                columns: ['total_edit', 'total_account'],
            },

            getParams: this.getParamsSection,
        };

        const chartParams = {
            url:        `${window.app_base}/loadFieldAuditsChart`,
            getParams:  this.getParamsSection,
        };

        const elements = [
            [FieldAuditsChart,    chartParams],
            [FieldAuditsGrid,     gridParams],
        ];

        new SequentialLoad(elements);
    }
}
