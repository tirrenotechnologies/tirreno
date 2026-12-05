import {BaseGrid} from './Base.js?v=1.0.0-alpha';
import {fireEvent} from '../utils/Event.js?v=1.0.0-alpha';
import {closest} from '../utils/Functions.js?v=1.0.0-alpha';

export class BaseGridWithPanel extends BaseGrid {
    constructor(gridParams) {
        super(gridParams);

        this.config = gridParams;
        this.markerClass = 'marker';

        this.defineEvents();

        this.panelType = gridParams.panelType;

        this.currentPanel = this.allPanels[this.panelType];

        const onDetailsPanelClosed = this.onDetailsPanelClosed.bind(this);
        window.addEventListener(this.currentPanel.closedEvent, onDetailsPanelClosed, false);

        const onTableRowClicked = this.onTableRowClicked.bind(this);
        window.addEventListener(this.currentPanel.rowClicked, onTableRowClicked, false);
    }

    defineEvents() {
        this.allPanels = {
            'field': {
                id:             'field-card',
                closedEvent:    'fieldPanelClosed',
                close:          'closeFieldPanel',
                rowClicked:     'fieldTableRowClicked',
            },
            'event': {
                id:             'event-card',
                closedEvent:    'eventPanelClosed',
                close:          'closeEventPanel',
                rowClicked:     'eventTableRowClicked',
            },
            'logbook': {
                id:             'logbook-card',
                closedEvent:    'logbookPanelClosed',
                close:          'closeLogbookPanel',
                rowClicked:     'logbookTableRowClicked',
            },
            'email': {
                id:             'email-card',
                closedEvent:    'emailPanelClosed',
                close:          'closeEmailPanel',
                rowClicked:     'emailTableRowClicked',
            },
            'device': {
                id:             'device-card',
                closedEvent:    'devicePanelClosed',
                close:          'closeDevicePanel',
                rowClicked:     'deviceTableRowClicked',
            },
            'phone': {
                id:             'phone-card',
                closedEvent:    'phonePanelClosed',
                close:          'closePhonePanel',
                rowClicked:     'phoneTableRowClicked',
            },
        };
    }

    drawCallback(settings) {
        super.drawCallback(settings);

        const tableId    = this.config.tableId;
        const onRowClick = this.onRowClick.bind(this);

        if ($(this.table).DataTable().data().any()) {
            const rows = document.querySelectorAll(`#${tableId} tbody tr`);
            rows.forEach(row => row.addEventListener('click', onRowClick, false));
        }
    }

    onDetailsPanelClosed() {
        const markerClass = this.markerClass;
        const tableId     = this.config.tableId;

        $(`#${tableId} tbody tr`).removeClass(markerClass);
    }

    onRowClick(e) {
        const selection = window.getSelection();
        if ('Range' === selection.type) {
            return;
        }

        // hyperlink cell -> onTableRowClick navigates, panel stays untouched
        if (closest(e.target, 'a[href]')) {
            return;
        }

        e.preventDefault();

        const row    = closest(e.target, 'tr');
        const itemId = row.dataset.itemId;
        const data   = {itemId: itemId};

        fireEvent(this.currentPanel.rowClicked, data);
    }

    // same as BaseGrid, but the link is taken from the clicked cell, not the whole row
    onTableRowClick(event) {
        const selection = window.getSelection();
        if ('Range' === selection.type) {
            return;
        }

        const link = closest(event.target, 'a[href]');

        if (link) {
            event.preventDefault();
            if (event.ctrlKey || event.metaKey) {
                window.open(link.href, '_blank');
            } else {
                window.location.href = link.href;
            }
        }
    }

    onTableRowClicked(e) {
        e.preventDefault();

        const itemId      = e.detail.itemId;
        const targetRow   = this.table.querySelector(`tr[data-item-id="${itemId}"]`);

        const markerClass   = this.markerClass;
        const isRowMarkered = targetRow.classList.contains(markerClass);

        if (isRowMarkered) {
            fireEvent(this.currentPanel.close);
            targetRow.classList.remove(markerClass);
        } else {
            // close other panels
            for (const panel in this.allPanels) {
                if (panel !== this.panelType) {
                    const card = document.querySelector(`.details-card#${this.allPanels[panel].id}`);
                    if (card && !card.classList.contains('is-hidden')) {
                        fireEvent(this.allPanels[panel].closedEvent);
                        card.classList.add('is-hidden');
                    }
                }
            }
            // unmark other rows in the same table
            const rows = this.table.querySelectorAll('tr[data-item-id]');
            rows.forEach(row => row.classList.remove(markerClass));

            // mark current row
            targetRow.classList.add(markerClass);
        }
    }
}
