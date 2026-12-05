import {BasePage} from './Base.js?v=1.0.0-alpha';

import {DatesFilter} from '../parts/DatesFilter.js?v=1.0.0-alpha';
import {SearchFilter} from '../parts/SearchFilter.js?v=1.0.0-alpha';
import {EventPanel} from '../parts/panel/EventPanel.js?v=1.0.0-alpha';
import {WatchlistTags} from '../parts/WatchlistTags.js?v=1.0.0-alpha';
import {EventsGrid} from '../parts/grid/Events.js?v=1.0.0-alpha';

export class WatchlistPage extends BasePage {
    constructor() {
        super('watchlist');
    }

    initUi() {
        const datesFilter   = new DatesFilter();
        const searchFilter  = new SearchFilter();

        this.setBaseFilters(datesFilter, searchFilter);

        const gridParams = {
            url:            `${window.app_base}/loadEvents?watchlist=true`,
            tileId:         'totalEvents',
            tableId:        'user-events-table',
            panelType:      'event',

            dateRangeGrid:  true,
            isSortable:     false,

            getParams:      this.getParamsSection,
        };

        new EventPanel();
        new WatchlistTags();
        new EventsGrid(gridParams);
    }
}
