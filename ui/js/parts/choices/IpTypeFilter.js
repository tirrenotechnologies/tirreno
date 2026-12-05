import {BaseFilter} from './BaseFilter.js?v=1.0.0-alpha';
import {
    renderIpTypeSelectorItem,
    renderIpTypeSelectorChoice,
} from '../DataRenderers.js?v=1.0.0-alpha';

export class IpTypeFilter extends BaseFilter {
    constructor() {
        super(
            '#ip-type-selectors',
            renderIpTypeSelectorItem,
            renderIpTypeSelectorChoice,
            'ipTypeFilterChanged'
        );
    }
}
