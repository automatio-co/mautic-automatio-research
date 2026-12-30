<?php

declare(strict_types=1);

namespace MauticPlugin\AutomatioResearchBundle;

use Mautic\PluginBundle\Bundle\PluginBundleBase;

// The Automatio client comes with the plugin, so that it also works when it is installed from a ZIP file.
require_once __DIR__.'/lib/autoload.php';

final class AutomatioResearchBundle extends PluginBundleBase
{
}
