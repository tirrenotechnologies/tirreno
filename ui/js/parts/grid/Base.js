import {Loader} from '../Loader.js?v=1.0.0-alpha';
import {Tooltip} from '../Tooltip.js?v=1.0.0-alpha';
import {fireEvent} from '../utils/Event.js?v=1.0.0-alpha';
import {getQueryParams} from '../utils/DataSource.js?v=1.0.0-alpha';
import {handleAjaxError} from '../utils/ErrorHandler.js?v=1.0.0-alpha';
import {formatKiloValue} from '../utils/String.js?v=1.0.0-alpha';
import {TotalTile} from '../TotalTile.js?v=1.0.0-alpha';
import {renderTotalFrame} from '../DataRenderers.js?v=1.0.0-alpha';
import {Constants} from '../utils/Constants.js?v=1.0.0-alpha';
import {Clock} from '../Clock.js?v=1.0.0-alpha';
import {
    replaceChildren,
    closest,
    inArray,
    mapKeys,
} from '../utils/Functions.js?v=1.0.0-alpha';

export class BaseGrid {
    constructor(gridParams) {
        this.config = gridParams;

        this.loader    = new Loader();
        this.tooltip   = new Tooltip();
        this.totalTile = new TotalTile();

        this.firstload = true;

        this.renderTotalsLoader = this.renderTotalsLoader.bind(this);

        this.initLoad();

        if (this.config.dateRangeGrid && !this.config.sequential) {
            const onDateFilterChanged = this.onDateFilterChanged.bind(this);
            window.addEventListener('dateFilterChanged', onDateFilterChanged, false);
        }

        if (gridParams.choicesFilterEvents) {
            const onChoicesFilterChanged = this.onChoicesFilterChanged.bind(this);
            for (let i = 0; i < gridParams.choicesFilterEvents.length; i++) {
                window.addEventListener(gridParams.choicesFilterEvents[i], onChoicesFilterChanged, false);
            }
        }

        const onSearchFilterChanged = this.onSearchFilterChanged.bind(this);
        window.addEventListener(this.config.tableId + '-searchFilterChanged', onSearchFilterChanged, false);

        if (!this.config.sequential) {
            window.addEventListener('searchFilterChanged', onSearchFilterChanged, false);
        }

        const onReloadButtonClick = this.onReloadButtonClick.bind(this);
        if (this.reloadButton) {
            this.reloadButton.addEventListener('click', onReloadButtonClick);
        }
    }

    initLoad() {
        const me      = this;
        const tableId = this.config.tableId;

        $(document).ready(() => {
            $.extend($.fn.dataTable.ext.classes, {
                sStripeEven: '', sStripeOdd: ''
            });

            $.fn.dataTable.ext.pager.numbers_length = 9;

            $.fn.dataTable.ext.errMode = function() {};
            $(`#${tableId}`).on('error.dt', me.onError);

            const onBeforeLoad = me.onBeforeLoad.bind(me);
            $(`#${tableId}`).on('preXhr.dt', onBeforeLoad);

            const onBeforePageChange = me.onBeforePageChange.bind(me);
            $(`#${tableId}`).on('page.dt', onBeforePageChange);

            const config = me.getDataTableConfig();
            $(`#${tableId}`).DataTable(config);

            const onTableRowClick = me.onTableRowClick.bind(me);
            $(`#${tableId} tbody`).on('click', 'tr', onTableRowClick);

            const onDraw = me.onDraw.bind(me);
            $(`#${tableId}`).on('draw.dt', onDraw);

            $(closest(this.table, '.dt-container')).find('nav').empty();

            this.table.classList.add('hide-body');

            if (!me.config.sequential) {
                me.loadData();
            }
        });
    }

    getDataTableConfig() {
        const me         = this;
        const url        = this.config.url;
        const columns    = this.columns;
        const columnDefs = this.columnDefs;
        const isSortable = this.getConfigParam('isSortable');
        const order      = this.orderConfig;

        const config = {
            ajax: function(data, callback, settings) {
                const order = [];

                if (data.order && data.order.length) {
                    for (let i = 0; i < data.order.length; i++) {
                        const orderData = data.order[i];

                        order.push({
                            col: data.columns[orderData.column].data,
                            dir: orderData.dir
                        });
                    }
                }
                if (order) {
                    data.order = order;
                }
                delete data.columns;

                $.ajax({
                    url: url,
                    method: 'POST',
                    data: data,
                    dataType: 'json',
                    success: function(response, textStatus, jqXHR) {
                        callback(response);
                        me.performAdditional(response, me.config);
                        me.stopAnimation();
                    },
                    error: handleAjaxError,
                });
            },
            processing: true,
            serverSide: true,
            deferRender: true,
            deferLoading: 0,
            pageLength: 25,
            autoWidth: false,
            lengthChange: false,
            searching: true,
            ordering: isSortable,
            info: false,
            pagingType: 'simple_numbers',
            language: {
                paginate: {
                    previous: '&lt;',
                    next: '&gt;',
                },
            },

            layout: {
                topEnd: null,
                bottomEnd: {
                    paging: {
                        boundaryNumbers: false,
                        type: 'simple_numbers',
                    },
                },
            },

            createdRow: function(row, data, dataIndex) {
                me.createdRowCallback(row, data, dataIndex);
            },

            //createdCell: function (td, cellData, rowData) {
            //    me.createdCellCallback(td, cellData, rowData);
            //}

            drawCallback: function(settings) {
                me.drawCallback(settings);
                me.updateTableFooter(this);
            },

            columnDefs: columnDefs,
            columns: columns,
            order: order
        };

        return config;
    }

    performAdditional(response, config) {
        if (!config.timeFrameTotalUrl) {
            fireEvent('dateFilterChangedCompleted');

            return;
        }

        const ids = response.data.map(item => item.id);
        const token = document.head.querySelector('[name=\'csrf-token\'][content]').content;
        const dateRange = response.dateRange;

        if (dateRange && ids.length) {
            const requestData = {
                token: token,
                ids: ids,
                type: config.totals.type,
                startDate: dateRange.startDate,
                endDate: dateRange.endDate,
            };
            let preparedBase = {};
            response.data.forEach(rec => {
                preparedBase[rec.id] = rec;
            });
            const url = config.timeFrameTotalUrl;
            $.ajax({
                type: 'GET',
                url: url,
                data: requestData,
                success: (data) => this.onTotalsSuccess(data, config, preparedBase),
                error: handleAjaxError,
                complete: function() {
                    fireEvent('dateFilterChangedCompleted');
                },
            });
        } else {
            fireEvent('dateFilterChangedCompleted');
        }

        if (!dateRange && ids.length) {
            // actually making fake response from server
            let data = {totals: {}};
            let preparedBase = {};
            const cols = config.totals.columns;
            response.data.forEach(item => {
                data.totals[item.id] = {};
                preparedBase[item.id] = {};
                cols.forEach(col => {
                    data.totals[item.id][col] = item[col];
                    preparedBase[item.id][col] = item[col];
                });

            });
            this.onTotalsSuccess(data, config, preparedBase);
        }
    }

    onTotalsSuccess(data, config, base) {
        const table = $(`#${config.tableId}`).DataTable();
        const columns = config.totals.columns;

        let idxs = {};

        for (let i = 0; i < columns.length; i++) {
            idxs[columns[i]] = -1;
        }

        table.settings().init().columns.forEach((col, index) => {
            columns.forEach(colName => {
                if (col.data === colName || col.name === colName) {
                    idxs[colName] = index;
                }
            });

        });

        for (let i = 0; i < columns.length; i++) {
            if (idxs[columns[i]] === -1) {
                return;
            }
        }

        let rowData;
        let id;

        table.rows().every(function() {
            rowData = this.data();
            id = String(rowData.id);
            if (id in data.totals) {
                for (const col in idxs) {
                    $(table.cell(this, idxs[col]).node()).html(renderTotalFrame(base[id][col], data.totals[id][col]));
                }
            }
        });
    }

    createdRowCallback(row, data, dataIndex) {
        $(row).attr('data-item-id', data.id);
    }

    //createdCellCallback(td, cellData, rowData) {
    //}

    drawCallback(settings) {
        const me    = this;

        this.initTooltips();

        //this.stopAnimation();

        const params = {
            tableId: me.config.tableId
        };

        if (settings && settings.iDraw > 1) {
            const total = settings.json.recordsTotal;
            const tileId  = this.config.tileId;
            const tableId = this.config.tableId;

            this.totalTile.update(tableId, tileId, total);
            this.updateTableTitle(total);

            fireEvent('tableLoaded', params);
        }
    }

    updateTableTitle(value) {
        const tableId = this.config.tableId;
        const wrapper = closest(document.getElementById(tableId), '.card');

        if (wrapper) {
            const span = wrapper.querySelector('header span');

            span.textContent = formatKiloValue(value);
        }
    }

    stopAnimation() {
        this.loader.stop();
        const el = document.getElementById(`${this.config.tableId}_loader`);
        if (el) el.remove();

        const table = document.getElementById(this.config.tableId);
        table.classList.remove('dim-table');
    }

    updateTableFooter(dataTable) {
        const tableId = this.config.tableId;
        const pagerSelector = `#${tableId}_wrapper .dt-paging`;

        const api = dataTable.api();
        if (api.ajax && typeof api.ajax.json === 'function' && api.ajax.json() === undefined) {
            return;
        }

        const nav = closest(this.table, '.dt-container').querySelector('nav');
        if (nav) {
            nav.style.display = '';
        }
        if (api.page.info().pages <= 1) {
            $(pagerSelector).hide();
        } else {
            $(pagerSelector).show();
        }
    }

    initTooltips() {
        const tableId = this.config.tableId;
        Tooltip.addTooltipsToGridRecords(tableId);
        Tooltip.addTooltipToSpans();
        Tooltip.addTooltipToParagraphs();
    }

    onBeforeLoad(e, settings, data) {
        this.startLoader();
        this.updateTableTitle(Constants.MIDLINE_HELLIP);

        fireEvent('dateFilterChangedCaught');

        //TODO: move to events grid? Or not?
        const params = this.config.getParams();
        const queryParams = getQueryParams(params);

        for (let key in queryParams) {
            data[key] = queryParams[key];
        }

        const token = document.head.querySelector('[name=\'csrf-token\'][content]').content;
        data.token = token;
    }

    onDraw(e, settings) {
        if (this.firstload) {
            document.getElementById(this.config.tableId).classList.remove('hide-body');
            this.firstload = false;
        }
    }

    onBeforePageChange(e, settings) {
        const tableId   = this.config.tableId;
        const pagesPath = `#${tableId}_paginate a`;

        [...document.querySelectorAll(pagesPath)].forEach(a => {
            a.outerHTML =
            a.outerHTML
                .replace(/<a/g, '<span')
                .replace(/<\/a>/g, '</span>');
        });
    }

    onTableRowClick(event) {
        const selection = window.getSelection();
        if ('Range' === selection.type) {
            return;
        }

        const row  = closest(event.target, 'tr');
        const link = row.querySelector('a');

        if (link) {
            event.preventDefault();
            if (event.ctrlKey || event.metaKey) {
                window.open(link.href, '_blank');
            } else {
                window.location.href = link.href;
            }
        }
    }

    startLoader() {
        const tableId    = this.config.tableId;
        const loaderPath = `${tableId}_processing`;

        const loaderWrapper = document.getElementById(loaderPath);

        const el = document.createElement('p');
        el.className = 'text-loader';
        replaceChildren(loaderWrapper, el);

        this.loader.start(el);

        loaderWrapper.style.display = null;

        const table = document.getElementById(this.config.tableId);
        table.classList.add('dim-table');
    }

    onError(e, settings, techNote, message) {
        if (settings.jqXHR !== undefined && 403 === settings.jqXHR.status) {
            window.location.href = escape(window.app_base + '/');
        }

        //console.warn('An error has been reported by DataTables: ', message);
    }

    loadData() {
        //TODO: create getter for table el: $(me.table).DataTable().ajax.reload()
        const me = this;
        $(me.table).DataTable().ajax.reload();
    }

    onReloadButtonClick(e) {
        e.preventDefault();

        const clock = new Clock();

        const filterUtc = document.querySelector('input[name="date_to"]');
        const filterUtcTs = filterUtc ? filterUtc.value : null;
        const clockTs = clock.datetimeUtcInput.value;

        if (this.config.dateRangeGrid && filterUtcTs === clockTs) {
            window.addEventListener('clockUpdated', () => {
                const filterLocal = document.querySelector('input[name="date_to_local"]');
                const filterUtc = document.querySelector('input[name="date_to"]');

                if (filterLocal) {
                    filterLocal.value = clock.datetimeInput.value;
                }

                if (filterUtc) {
                    filterUtc.value = clock.datetimeUtcInput.value;
                }

                this.loadData();
            }, {once: true});

            clock.restoreClock();
        } else {
            this.loadData();
        }
    }

    onDateFilterChanged() {
        this.loadData();
    }

    onSearchFilterChanged() {
        this.loadData();
    }

    onChoicesFilterChanged() {
        this.loadData();
    }

    getConfigParam(key) {
        const cfg   = this.config;
        const value = ('undefined' !== typeof cfg[key]) ? cfg[key] : true;

        return value;
    }

    get orderConfig() {
        return this.getConfigParam('isSortable') ? [[1, 'desc']] : [];
    }

    get table() {
        return document.getElementById(this.config.tableId);
    }

    get reloadButton() {
        const card = this.table.closest('.card');
        return card ? card.querySelector('a.reload') : null;
    }

    renderTotalsLoader(data, type, record, meta) {
        const span = document.createElement('span');

        const col_name = meta.settings.aoColumns[meta.col].name;
        if (this.config.timeFrameTotalUrl && inArray(this.config.totals.columns, col_name)) {
            span.className = 'loading-table-total';
            span.textContent = Constants.MIDLINE_HELLIP;
        } else {
            span.textContent = data;
        }

        return span;
    }
}
