import {BaseFilter} from './BaseFilter.js?v=1.0.0-alpha';
import {
    renderScoresRangeSelectorItem,
    renderScoresRangeSelectorChoice,
} from '../DataRenderers.js?v=1.0.0-alpha';

export class ScoresRangeFilter extends BaseFilter {
    constructor() {
        super(
            '#scores-range-selectors',
            renderScoresRangeSelectorItem,
            renderScoresRangeSelectorChoice,
            'scoresRangeFilterChanged'
        );
    }
}
