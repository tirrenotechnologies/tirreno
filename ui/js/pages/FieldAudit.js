import {BasePage} from './Base.js?v=1.0.0-alpha';
import {SequentialLoad} from '../parts/SequentialLoad.js?v=1.0.0-alpha';
import {IpsGrid} from '../parts/grid/Ips.js?v=1.0.0-alpha';
import {IspsGrid} from '../parts/grid/Isps.js?v=1.0.0-alpha';
import {UsersGrid} from '../parts/grid/Users.js?v=1.0.0-alpha';
import {StaticTiles} from '../parts/StaticTiles.js?v=1.0.0-alpha';
import {FieldPanel} from '../parts/panel/FieldPanel.js?v=1.0.0-alpha';
import {FieldAuditTrailGrid} from '../parts/grid/FieldAuditTrail.js?v=1.0.0-alpha';

export class FieldAuditPage extends BasePage {
    constructor() {
        super('field', true);
    }

    initUi() {
        const usersGridParams   = this.getUsersGridParams();
        const ispsGridParams    = this.getIspsGridParams();
        const ipsGridParams     = this.getIpsGridParams();

        const fieldAuditTrailGridParams = this.getFieldAuditTrailParams();

        const tilesParams = {
            elems: ['totalUsers', 'totalIps', 'totalIsps', 'totalEdits'],
        };

        new StaticTiles(tilesParams);
        new FieldPanel();

        const elements = [
            [UsersGrid,             usersGridParams],
            [IpsGrid,               ipsGridParams],
            [IspsGrid,              ispsGridParams],
            [FieldAuditTrailGrid,   fieldAuditTrailGridParams],
        ];

        new SequentialLoad(elements);
    }
}
