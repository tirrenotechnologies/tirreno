import {BasePage} from './Base.js?v=1.0.0-alpha';
import {ManualCheckItems} from '../parts/ManualCheckItems.js?v=1.0.0-alpha';
import {closest} from '../parts/utils/Functions.js?v=1.0.0-alpha';

export class ManualCheckPage extends BasePage {
    constructor() {
        super('manual-check');
    }

    initUi() {
        new ManualCheckItems();

        const onTableLinkClick = e => {
            e.preventDefault();

            const f = closest(e.target, 'form');
            f.submit();

            return false;
        };

        const historyTableLinks = document.querySelectorAll('[data-item-id="manual-check-history-item"]');
        historyTableLinks.forEach(link => link.addEventListener('click', onTableLinkClick, false));
    }
}
