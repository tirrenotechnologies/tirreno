import {BasePage} from './Base.js?v=1.0.0-alpha';
import {SequentialLoad} from '../parts/SequentialLoad.js?v=1.0.0-alpha';
import {EventsChart} from '../parts/chart/Events.js?v=1.0.0-alpha';
import {DatesFilter} from '../parts/DatesFilter.js?v=1.0.0-alpha';
import {SearchFilter} from '../parts/SearchFilter.js?v=1.0.0-alpha';
import {EventTypeFilter} from '../parts/choices/EventTypeFilter.js?v=1.0.0-alpha';
import {DeviceTypeFilter} from '../parts/choices/DeviceTypeFilter.js?v=1.0.0-alpha';
import {RulesFilter} from '../parts/choices/RulesFilter.js?v=1.0.0-alpha';
import {EventPanel} from '../parts/panel/EventPanel.js?v=1.0.0-alpha';
import {EventsGrid} from '../parts/grid/Events.js?v=1.0.0-alpha';

export class EventsPage extends BasePage {
    constructor() {
        super('events');
    }

    initUi() {
        const datesFilter       = new DatesFilter();
        const searchFilter      = new SearchFilter();
        const eventTypeFilter   = new EventTypeFilter();
        const deviceTypeFilter  = new DeviceTypeFilter();
        const rulesFilter       = new RulesFilter();

        this.filters = {
            dateRange:      datesFilter,
            searchValue:    searchFilter,
            eventTypeIds:   eventTypeFilter,
            ruleUids:       rulesFilter,
            deviceTypes:    deviceTypeFilter,
        };

        const gridParams = {
            url:            `${window.app_base}/loadEvents`,
            tileId:         'totalEvents',
            tableId:        'user-events-table',
            panelType:      'event',
            dateRangeGrid:  true,

            sessionGroup:   true,
            singleUser:     false,
            isSortable:     true,

            choicesFilterEvents: [
                eventTypeFilter.getEventType(),
                rulesFilter.getEventType(),
                deviceTypeFilter.getEventType(),
            ],

            getParams: this.getParamsSection,
        };

        const chartParams = {
            url:        `${window.app_base}/loadEventsChart`,
            getParams:  this.getParamsSection,
        };

        new EventPanel();

        const elements = [
            [EventsChart,    chartParams],
            [EventsGrid,     gridParams],
        ];

        new SequentialLoad(elements);
    }
}
