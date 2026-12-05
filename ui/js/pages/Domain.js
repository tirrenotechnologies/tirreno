import {BasePage} from './Base.js?v=1.0.0-alpha';
import {SequentialLoad} from '../parts/SequentialLoad.js?v=1.0.0-alpha';
import {Map} from '../parts/Map.js?v=1.0.0-alpha';
import {IpsGrid} from '../parts/grid/Ips.js?v=1.0.0-alpha';
import {UsersGrid} from '../parts/grid/Users.js?v=1.0.0-alpha';
import {IspsGrid} from '../parts/grid/Isps.js?v=1.0.0-alpha';
import {EventsGrid} from '../parts/grid/Events.js?v=1.0.0-alpha';
import {DomainsGrid} from '../parts/grid/Domains.js?v=1.0.0-alpha';
import {BaseBarChart} from '../parts/chart/BaseBar.js?v=1.0.0-alpha';
import {EventPanel} from '../parts/panel/EventPanel.js?v=1.0.0-alpha';
import {DomainTiles} from '../parts/details/DomainTiles.js?v=1.0.0-alpha';
import {ReenrichmentButton} from '../parts/button/ReenrichmentButton.js?v=1.0.0-alpha';

export class DomainPage extends BasePage {
    constructor() {
        super('domain', true);
    }

    initUi() {
        const usersGridParams       = this.getUsersGridParams();
        const eventsGridParams      = this.getEventsGridParams();
        const ipsGridParams         = this.getIpsGridParams();
        const ispsGridParams        = this.getIspsGridParams();
        const mapParams             = this.getMapParams();
        const domainDetailsTiles    = this.getSelfDetails();
        const chartParams           = this.getBarChartParams();

        const domainsGridParams = {
            url:        `${window.app_base}/loadDomains`,
            tileId:     'totalDomains',
            tableId:    'domains-table',

            isSortable: false,

            getParams: this.getParams,
        };

        new EventPanel();
        new ReenrichmentButton();

        const elements = [
            [DomainTiles,   domainDetailsTiles],
            [UsersGrid,     usersGridParams],
            [DomainsGrid,   domainsGridParams],
            [Map,           mapParams],
            [IpsGrid,       ipsGridParams],
            [IspsGrid,      ispsGridParams],
            [BaseBarChart,  chartParams],
            [EventsGrid,    eventsGridParams],
        ];

        new SequentialLoad(elements);
    }
}
