<?php

/**
 * Matomo - free/libre analytics platform
 *
 * @link    https://matomo.org
 * @license https://www.gnu.org/licenses/gpl-3.0.html GPL v3 or later
 */

namespace Piwik\Plugins\AcquisitionEvolutionWidget;

use Piwik\Widget\WidgetsList;

class AcquisitionEvolutionWidget extends \Piwik\Plugin
{
    public function registerEvents()
    {
        return [
            'Widget.filterWidgets' => 'addEvolutionGraphDashboardWidget',
        ];
    }

    /**
     * The Referrers plugin defines the Acquisition > Overview "Evolution over the period" widget
     * with setIsNotWidgetizable(), which keeps it out of the dashboard. Add a copy of it that is
     * widgetizable: same controller, parameters, metric and row pickers, but with its own name and
     * no subcategory, so it is only offered on the dashboard and the Acquisition page is unchanged.
     */
    public function addEvolutionGraphDashboardWidget(WidgetsList $list)
    {
        foreach ($list->getWidgetConfigs() as $config) {
            if ($config->getModule() === 'Referrers' && $config->getAction() === 'getEvolutionGraph') {
                $widget = clone $config;
                $widget->setName('AcquisitionEvolutionWidget_ChannelTypesOverTime');
                $widget->setSubcategoryId('');
                $widget->setIsWidgetizable();
                $list->addWidgetConfig($widget);
                return;
            }
        }
    }
}
