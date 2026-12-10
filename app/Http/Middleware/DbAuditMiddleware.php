<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Lagdo\DbAdmin\App\DbAuditPackage;
use Lagdo\DbAdmin\App\Ui\AuditUiBuilder;
use Symfony\Component\HttpFoundation\Response;
use Closure;

use function config_path;
use function Jaxon\jaxon;
use function resource_path;
use function route;

class DbAuditMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Register the DbAudit package.
        DbAuditPackage::register(config_path('/dbadmin'),
            route('dbaudit.jaxon', absolute: false), 'dbaudit-0.16.0');

        // Register the view namespace
        $jaxon = jaxon();
        $template = $jaxon->getAppOption('template', '');
        View::addNamespace('dbadmin', resource_path("views/$template"));
        View::share([
            'di' => $jaxon->di(),
            'ui' => AuditUiBuilder::class,
            'package' => DbAuditPackage::class,
            'queryEditor' => '',
        ]);

        return $next($request);
    }
}
