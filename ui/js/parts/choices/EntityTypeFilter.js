import {BaseFilter} from './BaseFilter.js?v=1.0.0-alpha';
import {
    renderEntityTypeSelectorItem,
    renderEntityTypeSelectorChoice,
} from '../DataRenderers.js?v=1.0.0-alpha';

export class EntityTypeFilter extends BaseFilter {
    constructor() {
        super(
            '#entity-type-selectors',
            renderEntityTypeSelectorItem,
            renderEntityTypeSelectorChoice,
            'entityTypeFilterChanged'
        );
    }
}
