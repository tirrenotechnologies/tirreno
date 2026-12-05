import {BasePage} from './Base.js?v=1.0.0-alpha';
import {DeleteAccountPopUp} from '../parts/popup/DeleteAccountPopUp.js?v=1.0.0-alpha';

export class SettingsPage extends BasePage {
    constructor() {
        super('settings');
    }

    initUi() {
        new DeleteAccountPopUp();
    }
}
