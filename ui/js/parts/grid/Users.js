import {BaseGrid} from './Base.js?v=1.0.0-alpha';
import {
    renderClickableImportantUserWithScore,
    renderDate,
    renderUserReviewedStatus,
    renderTime,
} from '../DataRenderers.js?v=1.0.0-alpha';

export class UsersGrid extends BaseGrid {
    get orderConfig() {
        return [[1, 'desc']];
    }

    get columnDefs() {
        const columnDefs = [
            {
                className: 'user-user-col',
                targets: 0
            },
            {
                className: 'user-status-col',
                targets: 1
            },
            {
                className: 'user-date-col',
                targets: 2
            },
            {
                className: 'user-timestamp-col',
                targets: 3
            },
            {
                visible: false,
                targets: 4
            }
        ];

        return columnDefs;
    }

    get columns() {
        const columns = [
            {
                data: 'score',
                render: (data, type, record) => {
                    return renderClickableImportantUserWithScore(record, 'medium');
                }
            },
            {
                data: 'fraud',
                render: (data, type, record) => {
                    return renderUserReviewedStatus(record);
                },
            },
            {
                data: 'created',
                render: renderDate,
            },
            {
                data: 'lastseen',
                render: renderTime,
            },
            {
                data: 'id',
                name: 'id',
            },
        ];

        return columns;
    }
}
