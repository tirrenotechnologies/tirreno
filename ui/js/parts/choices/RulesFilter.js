import {BaseFilter} from './BaseFilter.js?v=1.0.0-alpha';
import {
    renderRuleSelectorItem,
    renderRuleSelectorChoice,
} from '../DataRenderers.js?v=1.0.0-alpha';

export class RulesFilter extends BaseFilter {
    constructor() {
        super(
            '#rule-selectors',
            renderRuleSelectorItem,
            renderRuleSelectorChoice,
            'rulesFilterChanged'
        );
    }
}
