import {BasePage} from './Base.js?v=1.0.0-alpha';
import {ThresholdsForm} from '../parts/ThresholdsForm.js?v=1.0.0-alpha';
import {InstantSearch} from '../parts/InstantSearch.js?v=1.0.0-alpha';
import {ApplyRulesPresetPopUp} from '../parts/popup/ApplyRulesPresetPopUp.js?v=1.0.0-alpha';
import {RulesGridActionButtons} from '../parts/button/RulesGridActionButtons.js?v=1.0.0-alpha';
import {RulesGrid} from '../parts/grid/Rules.js?v=1.0.0-alpha';
import {fireEvent} from '../parts/utils/Event.js?v=1.0.0-alpha';

export class RulesPage extends BasePage {
    constructor() {
        super('rules');
    }

    initUi() {
        this.tableId = 'rules-table';

        const gridParams = {
            url:        `${window.app_base}/loadRules`,
            tableId:    'rules-table',

            isSortable:         false,
            orderByLastseen:    false,

            choicesFilterEvents: ['change-rules-set'],

            getParams: this.getParamsSection,
        };

        const me = this;

        new RulesGrid(gridParams);
        new RulesGridActionButtons(this.tableId);
        new InstantSearch(this.tableId, [3, 5]);
        new ThresholdsForm();
        new ApplyRulesPresetPopUp();
    }
}
