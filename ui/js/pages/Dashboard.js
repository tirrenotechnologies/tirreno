import {BasePage} from './Base.js?v=1.0.0-alpha';
import {SequentialLoad} from '../parts/SequentialLoad.js?v=1.0.0-alpha';
import {DatesFilter} from '../parts/DatesFilter.js?v=1.0.0-alpha';
import {DashboardHeatmap} from '../parts/DashboardHeatmap.js?v=1.0.0-alpha';
import {DashboardTile} from '../parts/DashboardTile.js?v=1.0.0-alpha';
import {TopTenGrid} from '../parts/grid/TopTen.js?v=1.0.0-alpha';
import {
    renderClickableImportantUserWithScoreTile,
    renderClickableCountry,
    renderClickableResourceWithoutQuery,
    renderClickableIpWithCountry,
} from '../parts/DataRenderers.js?v=1.0.0-alpha';

export class DashboardPage extends BasePage {
    constructor() {
        super('dashboard');
    }

    initUi() {
        const datesFilter = new DatesFilter(true);

        const getParams = () => {
            const dateRange = datesFilter.getValue();
            return {dateRange};
        };

        const topTenUsersGridParams = {
            getParams:          getParams,
            mode:               'mostActiveUsers',
            tableId:            'most-active-users-table',
            dateRangeGrid:      true,
            renderItemColumn:   renderClickableImportantUserWithScoreTile,
        };

        const topTenCountriesGridParams = {
            getParams:          getParams,
            mode:               'mostActiveCountries',
            tableId:            'most-active-countries-table',
            dateRangeGrid:      true,
            renderItemColumn:   renderClickableCountry,
        };

        const topTenResourcesGridParams = {
            getParams:          getParams,
            mode:               'mostActiveUrls',
            tableId:            'most-active-urls-table',
            dateRangeGrid:      true,
            renderItemColumn:   renderClickableResourceWithoutQuery,
        };

        const topTenIpsWithMostUsersGridParams = {
            getParams:          getParams,
            mode:               'ipsWithTheMostUsers',
            tableId:            'ips-with-the-most-users-table',
            dateRangeGrid:      true,
            renderItemColumn:   renderClickableIpWithCountry,
        };

        const topTenUsersWithMostLoginFailGridParams = {
            getParams:          getParams,
            mode:               'usersWithMostLoginFail',
            tableId:            'users-with-most-login-fail-table',
            dateRangeGrid:      true,
            renderItemColumn:   renderClickableImportantUserWithScoreTile,
        };

        const topTenUsersWithMostIpsGridParams = {
            getParams:          getParams,
            mode:               'usersWithMostIps',
            tableId:            'users-with-most-ips-table',
            dateRangeGrid:      true,
            renderItemColumn:   renderClickableImportantUserWithScoreTile,
        };

        const elements = [
            //[DashboardTile,   {getParams: getParams, mode: 'totalEvents'}],
            [DashboardTile,     {getParams: getParams, mode: 'totalUsers'}],
            [DashboardTile,     {getParams: getParams, mode: 'totalIps'}],
            [DashboardTile,     {getParams: getParams, mode: 'totalCountries'}],
            [DashboardTile,     {getParams: getParams, mode: 'totalUrls'}],
            [DashboardTile,     {getParams: getParams, mode: 'totalUsersForReview'}],
            [DashboardTile,     {getParams: getParams, mode: 'totalBlockedUsers'}],
            [DashboardHeatmap,  {getParams: getParams}],
            [TopTenGrid,        topTenUsersGridParams],
            [TopTenGrid,        topTenCountriesGridParams],
            [TopTenGrid,        topTenResourcesGridParams],
            [TopTenGrid,        topTenIpsWithMostUsersGridParams],
            [TopTenGrid,        topTenUsersWithMostLoginFailGridParams],
            [TopTenGrid,        topTenUsersWithMostIpsGridParams],
        ];

        new SequentialLoad(elements);
    }
}
