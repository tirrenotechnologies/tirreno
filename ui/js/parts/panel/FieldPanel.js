import {EventPanel} from './EventPanel.js?v=1.0.0-alpha';
import {renderJsonTextarea} from '../DataRenderers.js?v=1.0.0-alpha';

export class FieldPanel extends EventPanel {
    constructor() {
        let eventParams = {
            enrichmentUrl: false,
            type: 'field',
            url: `${window.app_base}/fieldEventDetails`,
            cardId: 'field-card',
            panelClosed: 'fieldPanelClosed',
            closePanel: 'closeFieldPanel',
            rowClicked: 'fieldTableRowClicked',
        };
        super(eventParams);
    }
}
