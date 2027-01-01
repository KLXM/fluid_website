<?php

namespace Klxm\FluidWebsite;

use Redaxo\Core\Addon\Addon;

/** Website of fluid: pages come through {@see WebsiteDemo} and `bin/console fluid:demo --set=website`. */
final class FluidWebsiteAddon extends Addon
{
    public function boot(): void
    {
        FluidVersion::boot();
    }
}
