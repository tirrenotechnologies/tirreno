import {BasePage} from './Base.js?v=1.0.0-alpha';
import {SequentialLoad} from '../parts/SequentialLoad.js?v=1.0.0-alpha';
import {DatesFilter} from '../parts/DatesFilter.js?v=1.0.0-alpha';
import {SearchFilter} from '../parts/SearchFilter.js?v=1.0.0-alpha';
import {DomainsChart} from '../parts/chart/Domains.js?v=1.0.0-alpha';
import {DomainsGrid} from '../parts/grid/Domains.js?v=1.0.0-alpha';

export class DomainsPage extends BasePage {
    constructor() {
        super('domains');
    }

    initUi() {
        const datesFilter  = new DatesFilter();
        const searchFilter = new SearchFilter();

        this.setBaseFilters(datesFilter, searchFilter);

        const gridParams = {
            url:        `${window.app_base}/loadDomains`,
            tileId:     'totalDomains',
            tableId:    'domains-table',

            dateRangeGrid:      true,
            timeFrameTotalUrl:  `${window.app_base}/loadDomainsTimeFrameTotal`,
            totals: {
                type: 'domain',
                columns: ['total_account'],
            },

            getParams: this.getParamsSection,
        };

        const chartParams = {
            url:        `${window.app_base}/loadDomainsChart`,
            getParams: this.getParamsSection,
        };

        const elements = [
            [DomainsChart,    chartParams],
            [DomainsGrid,     gridParams],
        ];

        new SequentialLoad(elements);
    }
}
