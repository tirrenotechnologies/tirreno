import {BaseGridWithPanel} from './BaseWithPanel.js?v=1.0.0-alpha';
import {
    renderResourceWithQueryAndEventType,
    renderDeviceWithOs,
    renderIpType,
    renderIpWithCountry,
    renderUserForEvent,
    renderTimestampForEvent,
} from '../DataRenderers.js?v=1.0.0-alpha';

export class EventsGrid extends BaseGridWithPanel {
    // 7, 8 - invisible time and id columns to prevent sorting buttons appearance
    get orderConfig() {
        return this.config.sessionGroup && !this.config.singleUser
            ? [[6, 'desc'], [7, 'desc'], [8, 'desc']]
            : [[7, 'desc'], [8, 'desc']];
    }

    get columnDefs() {
        const columnDefs = [
            {
                className: 'event-user-col',
                targets: 0
            },
            {
                className: 'event-timestamp-col',
                targets: 1
            },
            {
                className: 'event-event-type-col',
                targets: 2
            },
            {
                className: 'event-ip-col',
                targets: 3
            },
            {
                className: 'event-ip-type-col',
                targets: 4
            },
            {
                className: 'event-device-col',
                targets: 5
            },
            {
                visible: false,
                targets: 6
            },
            {
                visible: false,
                targets: 7
            },
            {
                visible: false,
                targets: 8
            },
        ];

        return columnDefs;
    }

    get columns() {
        const userIdRender = (record) => {
            return renderUserForEvent(record, 'medium', this.config.sessionGroup, this.config.singleUser);
        };
        const timestampRender = (record) => {
            return renderTimestampForEvent(record, this.config.sessionGroup, this.config.singleUser);
        };

        const columns = [
            {
                data: 'userid',
                render: (data, type, record) => {
                    return userIdRender(record);
                },
                orderable: false
            },
            {
                data: 'time',
                render: (data, type, record) => {
                    return timestampRender(record);
                },
                orderable: false
            },
            {
                data: 'type',
                render: (data, type, record) => {
                    return renderResourceWithQueryAndEventType(record);
                },
                orderable: false
            },
            {
                data: 'ip',
                render: (data, type, record) => {
                    return renderIpWithCountry(record);
                },
                orderable: false
            },
            {
                data: 'ip_type',
                name: 'ip_type',
                render: (data, type, record) => {
                    return renderIpType(record);
                },
                orderable: false
            },
            {
                data: 'device',
                render: (data, type, record) => {
                    return renderDeviceWithOs(record);
                },
                orderable: false
            },
            {
                data: 'session_id',
                name: 'session_id',
            },
            {
                data: 'time',
                name: 'time',
            },
            {
                data: 'id',
                name: 'id',
            },
        ];

        return columns;
    }
}
