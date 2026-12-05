import {BasePopUp} from './BasePopUp.js?v=1.0.0-alpha';

export class DeleteAccountPopUp extends BasePopUp {
    constructor() {
        const formParams = {
            mainButtonId:       'close-account-btn',
            confirmButtonId:    'confirm-close-account-button',
            formId:             'close-account-form',
            popupId:            'close-account-popup',
        };

        super(formParams);
    }
}
