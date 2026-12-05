import {BasePage} from './Base.js?v=1.0.0-alpha';
import {SequentialLoad} from '../parts/SequentialLoad.js?v=1.0.0-alpha';
import {UsersGrid} from '../parts/grid/Users.js?v=1.0.0-alpha';
import {EventsGrid} from '../parts/grid/Events.js?v=1.0.0-alpha';
import {DevicesGrid} from '../parts/grid/Devices.js?v=1.0.0-alpha';
import {BaseBarChart} from '../parts/chart/BaseBar.js?v=1.0.0-alpha';
import {EventPanel} from '../parts/panel/EventPanel.js?v=1.0.0-alpha';
import {DevicePanel} from '../parts/panel/DevicePanel.js?v=1.0.0-alpha';
import {IpTiles} from '../parts/details/IpTiles.js?v=1.0.0-alpha';
import {ReenrichmentButton} from '../parts/button/ReenrichmentButton.js?v=1.0.0-alpha';

export class IpPage extends BasePage {
    constructor() {
        super('ip', true);
    }

    initUi() {
        const usersGridParams   = this.getUsersGridParams();
        const devicesGridParams = this.getDevicesGridParams();
        const eventsGridParams  = this.getEventsGridParams();
        const ipDetailsTiles    = this.getSelfDetails();
        const chartParams       = this.getBarChartParams();

        new EventPanel();
        new DevicePanel();
        new ReenrichmentButton();

        const elements = [
            [IpTiles,       ipDetailsTiles],
            [UsersGrid,     usersGridParams],
            [DevicesGrid,   devicesGridParams],
            [BaseBarChart,  chartParams],
            [EventsGrid,    eventsGridParams],
        ];

        new SequentialLoad(elements);
    }
}
