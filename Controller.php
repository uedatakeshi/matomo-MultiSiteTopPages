<?php

/**
 * Matomo - free/libre analytics platform
 *
 * @link    https://matomo.org
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\MultiSiteTopPages;

use Exception;
use Piwik\API\Request as ApiRequest;
use Piwik\Common;
use Piwik\Period\PeriodValidator;
use Piwik\Piwik;
use Piwik\Plugins\SitesManager\API as SitesManagerAPI;
use Piwik\View;

class Controller extends \Piwik\Plugin\Controller
{
    public function index(): string
    {
        Piwik::checkUserHasSomeViewAccess();

        $period = Common::getRequestVar('period', 'day', 'string');
        $date   = Common::getRequestVar('date', 'yesterday', 'string');

        $validator = new PeriodValidator();
        if (!$validator->isPeriodAllowedForUI($period)) {
            $period = 'day';
        }

        $sites     = SitesManagerAPI::getInstance()->getSitesWithAtLeastViewAccess();
        $sitesData = $this->fetchTopPagesForSites($sites, $period, $date);

        $view = new View('@MultiSiteTopPages/index');
        $this->setGeneralVariablesView($view);
        $view->siteName  = Piwik::translate('MultiSiteTopPages_PageTitle');
        $view->sitesData = $sitesData;

        return $view->render();
    }

    /**
     * Fetches top-5 pages by page views for each site.
     *
     * @param  array<int, array<string, mixed>> $sites
     * @param  string                           $period
     * @param  string                           $date
     *
     * @return array<int, array<string, mixed>>
     */
    private function fetchTopPagesForSites(
        array $sites,
        string $period,
        string $date
    ): array {
        $result = [];

        foreach ($sites as $site) {
            $pages = [];
            $error = null;

            try {
                $dataTable = ApiRequest::processRequest('Actions.getPageTitles', [
                    'idSite'             => (int) $site['idsite'],
                    'period'             => $period,
                    'date'               => $date,
                    'flat'               => 1,
                    'filter_limit'       => 5,
                    'filter_sort_column' => 'nb_hits',
                    'filter_sort_order'  => 'desc',
                    'serialize'          => 0,
                ]);

                foreach ($dataTable->getRows() as $row) {
                    $pages[] = [
                        'label'   => (string) $row->getColumn('label'),
                        'nb_hits' => (int) $row->getColumn('nb_hits'),
                    ];
                }
            } catch (Exception $e) {
                $error = $e->getMessage();
            }

            $result[] = [
                'idSite' => (int) $site['idsite'],
                'name'   => $site['name'],
                'pages'  => $pages,
                'error'  => $error,
            ];
        }

        return $result;
    }
}
