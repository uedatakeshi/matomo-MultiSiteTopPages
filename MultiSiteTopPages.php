<?php

/**
 * Matomo - free/libre analytics platform
 *
 * @link    https://matomo.org
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\MultiSiteTopPages;

use Piwik\Plugin;

class MultiSiteTopPages extends Plugin
{
    /**
     * @inheritDoc
     */
    public function registerEvents(): array
    {
        return [
            'AssetManager.getStylesheetFiles' => 'getStylesheetFiles',
        ];
    }

    /**
     * Adds plugin CSS to the asset manager.
     *
     * @param string[] $stylesheets
     *
     * @return void
     */
    public function getStylesheetFiles(&$stylesheets): void
    {
        $stylesheets[]
            = 'plugins/MultiSiteTopPages/stylesheets/multisitetoppages.css';
    }
}
