import {BasePage} from './Base.js?v=1.0.0-alpha';
import {SequentialLoad} from '../parts/SequentialLoad.js?v=1.0.0-alpha';
import {Map} from '../parts/Map.js?v=1.0.0-alpha';
import {IpsGrid} from '../parts/grid/Ips.js?v=1.0.0-alpha';
import {IspsGrid} from '../parts/grid/Isps.js?v=1.0.0-alpha';
import {UsersGrid} from '../parts/grid/Users.js?v=1.0.0-alpha';
import {EventsGrid} from '../parts/grid/Events.js?v=1.0.0-alpha';
import {DevicesGrid} from '../parts/grid/Devices.js?v=1.0.0-alpha';
import {FieldAuditTrailGrid} from '../parts/grid/FieldAuditTrail.js?v=1.0.0-alpha';
import {BaseBarChart} from '../parts/chart/BaseBar.js?v=1.0.0-alpha';
import {StaticTiles} from '../parts/StaticTiles.js?v=1.0.0-alpha';
import {EventPanel} from '../parts/panel/EventPanel.js?v=1.0.0-alpha';
import {FieldPanel} from '../parts/panel/FieldPanel.js?v=1.0.0-alpha';
import {DevicePanel} from '../parts/panel/DevicePanel.js?v=1.0.0-alpha';

export class ResourcePage extends BasePage {
    constructor() {
        super('resource', true);
    }

    initUi() {
        const fieldAuditTrailGridParams = this.getFieldAuditTrailParams();
        const devicesGridParams         = this.getDevicesGridParams();
        const eventsGridParams          = this.getEventsGridParams();
        const ipsGridParams             = this.getIpsGridParams();
        const usersGridParams           = this.getUsersGridParams();
        const ispsGridParams            = this.getIspsGridParams();
        const mapParams                 = this.getMapParams();
        const chartParams               = this.getBarChartParams();

        const tilesParams = {
            elems: ['totalUsers', 'totalIps', 'totalEdits', 'totalEvents']
        };

        new StaticTiles(tilesParams);
        new EventPanel();
        new FieldPanel();
        new DevicePanel();

        const elements = [
            [UsersGrid,             usersGridParams],
            [Map,                   mapParams],
            [IpsGrid,               ipsGridParams],
            [IspsGrid,              ispsGridParams],
            [DevicesGrid,           devicesGridParams],
            [FieldAuditTrailGrid,   fieldAuditTrailGridParams],
            [BaseBarChart,          chartParams],
            [EventsGrid,            eventsGridParams],
        ];

        new SequentialLoad(elements);
    }
}
