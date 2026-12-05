import {handleAjaxError} from '../utils/ErrorHandler.js?v=1.0.0-alpha';
import {BaseButton} from './BaseButton.js?v=1.0.0-alpha';
import {closest} from '../utils/Functions.js?v=1.0.0-alpha';

export class BlacklistGridActionButtons extends BaseButton {
    constructor(tableId) {
        super();
        this.tableId = tableId;
        const onTableLoaded = this.onTableLoaded.bind(this);
        window.addEventListener('tableLoaded', onTableLoaded, false);
    }

    onTableLoaded(e) {
        const tableId = e.detail.tableId;
        const buttons = document.querySelectorAll(`#${tableId} button`);

        const onButtonClick = this.onButtonClick.bind(this);
        buttons.forEach(button => button.addEventListener('click', onButtonClick, false));
    }

    onButtonClick(e) {
        e.preventDefault();
        e.stopPropagation();

        const me = this;
        const target = e.target;
        const url  = `${window.app_base}/removeBlacklisted`;

        const data = {
            id:    target.dataset.userId,
            token: me.csrf
        };

        target.classList.add('is-loading');

        $.ajax({
            type: 'PUT',
            url: url,
            data: data,
            scope: me,
            target: target,
            success: me.onSuccess,
            error: handleAjaxError,
            complete: function() {
                target.classList.remove('is-loading');
            },
            dataType: 'json'
        });

        return false;
    }

    onSuccess(dta, status) {
        if ('success' !== status) {
            return;
        }

        const me = this.scope;

        const target    = this.target;
        const tableRow  = closest(target, 'tr');

        target.classList.remove('is-loading');
        target.setAttribute('disabled', '');
        target.textContent = 'Removed';

        const card  = closest(target, '.card');
        const span  = card.querySelector('.card-header-title span');

        let total = parseInt(span.innerHTML, 10);

        if (total > 0) {
            total -= 1;
        }

        span.textContent = total;

        if (tableRow) {
            const dataTable = $(`#${me.tableId}`).DataTable();
            dataTable.row(tableRow).remove().draw(false);
            me.setBlacklistMenuCount();
        }
    }

    get csrf() {
        return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    }
}
