import {BaseFilter} from './BaseFilter.js?v=1.0.0-alpha';
import {
    renderDeviceTypeSelectorItem,
    renderDeviceTypeSelectorChoice,
} from '../DataRenderers.js?v=1.0.0-alpha';

export class DeviceTypeFilter extends BaseFilter {
    constructor() {
        super(
            '#device-type-selectors',
            renderDeviceTypeSelectorItem,
            renderDeviceTypeSelectorChoice,
            'deviceTypeFilterChanged'
        );
    }
}
