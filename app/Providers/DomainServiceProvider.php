<?php

// app/Providers/DomainServiceProvider.php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class DomainServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Make the main domain globally accessible
        view()->share('mainDomain', $this->getMainDomain());
    }

    /**
     * Get the main domain from the subdomain.
     *
     * @return string
     */
    private function getMainDomain()
    {
        $host = request()->getHost();
        $parts = explode('.', $host);

        if (count($parts) > 2) {
            $mainDomain = array_slice($parts, -2, 2);
            return implode('.', $mainDomain);
        }

        return $host;
    }

    public function register()
    {
        //
    }
}
