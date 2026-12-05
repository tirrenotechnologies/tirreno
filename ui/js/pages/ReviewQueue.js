import {BasePage} from './Base.js?v=1.0.0-alpha';
import {SequentialLoad} from '../parts/SequentialLoad.js?v=1.0.0-alpha';
import {DatesFilter} from '../parts/DatesFilter.js?v=1.0.0-alpha';
import {SearchFilter} from '../parts/SearchFilter.js?v=1.0.0-alpha';
import {RulesFilter} from '../parts/choices/RulesFilter.js?v=1.0.0-alpha';
import {ReviewQueueActionButtons} from '../parts/button/ReviewQueueActionButtons.js?v=1.0.0-alpha';
import {ReviewQueueGrid} from '../parts/grid/ReviewQueue.js?v=1.0.0-alpha';
import {ReviewQueueChart} from '../parts/chart/ReviewQueue.js?v=1.0.0-alpha';

export class ReviewQueuePage extends BasePage {
    constructor() {
        super('review-queue');
    }

    initUi() {
        this.tableId = 'review-queue-table';

        const datesFilter   = new DatesFilter();
        const searchFilter  = new SearchFilter();
        const rulesFilter   = new RulesFilter();

        this.filters = {
            dateRange:      datesFilter,
            searchValue:    searchFilter,
            ruleUids:       rulesFilter,
        };

        const gridParams = {
            url:            `${window.app_base}/loadReviewQueue`,
            tileId:         'totalUsers',
            tableId:        'review-queue-table',
            dateRangeGrid:  true,

            choicesFilterEvents: [rulesFilter.getEventType()],

            getParams: this.getParamsSection,
        };

        const chartParams = {
            url:        `${window.app_base}/loadReviewQueueChart`,
            getParams:  this.getParamsSection,
        };

        new ReviewQueueActionButtons(this.tableId);

        const elements = [
            [ReviewQueueChart,    chartParams],
            [ReviewQueueGrid,     gridParams],
        ];

        new SequentialLoad(elements);
    }
}
