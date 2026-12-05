import {BasePage} from './Base.js?v=1.0.0-alpha';
import {SequentialLoad} from '../parts/SequentialLoad.js?v=1.0.0-alpha';
import {Map} from '../parts/Map.js?v=1.0.0-alpha';
import {IpsGrid} from '../parts/grid/Ips.js?v=1.0.0-alpha';
import {UsersGrid} from '../parts/grid/Users.js?v=1.0.0-alpha';
import {EventsGrid} from '../parts/grid/Events.js?v=1.0.0-alpha';
import {BaseBarChart} from '../parts/chart/BaseBar.js?v=1.0.0-alpha';
import {EventPanel} from '../parts/panel/EventPanel.js?v=1.0.0-alpha';
import {IspTiles} from '../parts/details/IspTiles.js?v=1.0.0-alpha';

export class IspPage extends BasePage {
    constructor() {
        super('isp', true);
    }

    initUi() {
        const ispDetailsTiles   = this.getSelfDetails();
        const usersGridParams   = this.getUsersGridParams();
        const eventsGridParams  = this.getEventsGridParams();
        const ipsGridParams     = this.getIpsGridParams();
        const mapParams         = this.getMapParams();
        const chartParams       = this.getBarChartParams();

        new EventPanel();

        const elements = [
            [IspTiles,      ispDetailsTiles],
            [UsersGrid,     usersGridParams],
            [Map,           mapParams],
            [IpsGrid,       ipsGridParams],
            [BaseBarChart,  chartParams],
            [EventsGrid,    eventsGridParams],
        ];

        new SequentialLoad(elements);
    }
}
