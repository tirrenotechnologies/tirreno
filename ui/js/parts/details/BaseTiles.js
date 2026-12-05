import {Loader} from '../Loader.js?v=1.0.0-alpha';
import {Tooltip} from '../Tooltip.js?v=1.0.0-alpha';
import {handleAjaxError} from '../utils/ErrorHandler.js?v=1.0.0-alpha';
import {fireEvent} from '../utils/Event.js?v=1.0.0-alpha';

export class BaseTiles {
    constructor(tilesParams) {
        const me = this;
        this.config = tilesParams;
        this.loaders = {};

        this.elems.forEach(elem => {
            me.loaders[elem] = new Loader();
        });

        if (!this.config.sequential) {
            this.loadData();
        }
    }

    loadData() {
        const me     = this;
        const url    = this.url;
        const params = this.config.getParams();
        const token  = document.head.querySelector('[name=\'csrf-token\'][content]').content;

        if (!this.config.sequential) {
            this.startLoaders();
        }

        fireEvent('dateFilterChangedCaught');

        $.ajax({
            url: `${url}?token=${token}`,
            type: 'GET',
            scope: me,
            data: params,
            success: function(response) {
                me.onLoad(response, 'success');
                me.initTooltips();
            },
            error: handleAjaxError,
        });
    }

    stopLoaders() {
        for (const property in this.loaders) {
            this.loaders[property].stop();
        }
    }

    startLoaders() {
        for (const property in this.loaders) {
            const el = document.querySelector(`#${property}`);
            this.loaders[property].start(el);
        }
    }

    startLoader() {
        this.startLoaders();
    }

    onLoad(data, status) {
        if ('success' == status) {
            this.stopLoaders();
            this.updateTiles(data);
            fireEvent('dateFilterChangedCompleted');
        }
    }

    initTooltips() {
        Tooltip.addTooltipsToTiles();
    }

    updateTiles(data) {}
}
