import {BaseFilter} from './BaseFilter.js?v=1.0.0-alpha';
import {
    renderEventTypeSelectorItem,
    renderEventTypeSelectorChoice,
} from '../DataRenderers.js?v=1.0.0-alpha';

export class EventTypeFilter extends BaseFilter {
    constructor() {
        super(
            '#event-type-selectors',
            renderEventTypeSelectorItem,
            renderEventTypeSelectorChoice,
            'eventTypeFilterChanged'
        );
    }
}
