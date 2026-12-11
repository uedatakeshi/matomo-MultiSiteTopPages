<?php

/**
 * Matomo - free/libre analytics platform
 *
 * @link    https://matomo.org
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\MultiSiteTopPages;

use Piwik\Menu\MenuTop;
use Piwik\Piwik;
use Piwik\Request;

class Menu extends \Piwik\Plugin\Menu
{
    public function configureTopMenu(MenuTop $menu): void
    {
        if (!Piwik::isUserHasSomeViewAccess()) {
            return;
        }

        $idSite    = Request::fromRequest()->getIntegerParameter('idSite', 0);
        $urlParams = $this->urlForActionWithDefaultUserParams('index', [
            'segment' => false,
            'idSite'  => $idSite ?: false,
        ]);

        $menu->addItem(
            'MultiSiteTopPages_MenuTitle',
            null,
            $urlParams,
            4
        );
    }
}
