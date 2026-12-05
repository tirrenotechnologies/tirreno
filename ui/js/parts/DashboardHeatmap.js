import {Loader} from './Loader.js?v=1.0.0-alpha';
import {handleAjaxError} from './utils/ErrorHandler.js?v=1.0.0-alpha';
import {replaceChildren} from './utils/Functions.js?v=1.0.0-alpha';
import {fireEvent} from './utils/Event.js?v=1.0.0-alpha';
import {renderDashboardHeatmapUser, renderDashboardHeatmapMore} from './DataRenderers.js?v=1.0.0-alpha';
import {Tooltip} from './Tooltip.js?v=1.0.0-alpha';

export class DashboardHeatmap {
    constructor(config) {
        this.config = config;
        this.loader = new Loader();
        this.element = document.getElementById('dashboard-heatmap');
    }

    startLoader() {
        this.loader.start(this.element);
    }

    loadData() {
        const me = this;
        const token = document.head.querySelector('[name="csrf-token"][content]').content;
        const params = this.config.getParams().dateRange;

        fireEvent('dateFilterChangedCaught');

        $.ajax({
            url: `${window.app_base}/loadDashboardHeatmap?token=${token}`,
            type: 'GET',
            scope: me,
            data: params,
            success: me.onLoad,
            error: function(...args) {
                me.loader.stop();
                handleAjaxError.apply(this, args);
            },
            complete: function() {
                fireEvent('dateFilterChangedCompleted');
            },
        });
    }

    onLoad(data, status) {
        if (status === 'success') {
            this.scope.loader.stop();

            const frag = document.createDocumentFragment();

            if (data.length === 0) {
                const message = document.createElement('div');
                message.className = 'heatmap-empty';
                message.textContent = 'No data available';
                frag.appendChild(message);
            } else {
                for (const record of data.slice(0, 249)) {
                    frag.appendChild(renderDashboardHeatmapUser(record));
                }
                frag.appendChild(renderDashboardHeatmapMore());
            }

            replaceChildren(this.scope.element, frag);
            Tooltip.addTooltipsToDashboardHeatmap();
        }
    }
}