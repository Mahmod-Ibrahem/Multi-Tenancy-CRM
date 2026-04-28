<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Stancl\Tenancy\Middleware\InitializeTenancyByDomain;
use Stancl\Tenancy\Middleware\PreventAccessFromCentralDomains;




// foreach (config('tenancy.central_domains') as $domain) {
//     Route::middleware([
//         'web',
//         InitializeTenancyByDomain::class,
//         PreventAccessFromCentralDomains::class,
//     ])->group(function () {
//         Route::get('/', function () {
//             return 'This is your multi-tenant application. The id of the current tenant is ' . tenant('id');
//         });
//     });
// }
