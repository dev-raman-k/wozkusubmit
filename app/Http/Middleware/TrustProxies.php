<?php

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;

class TrustProxies extends Middleware
{
    protected $proxies = '*';
    protected $headers = \Illuminate\Http\Middleware\TrustProxies::HEADER_CF_CONNECTING_IP |
        \Illuminate\Http\Middleware\TrustProxies::HEADER_X_FORWARDED_FOR |
        \Illuminate\Http\Middleware\TrustProxies::HEADER_X_FORWARDED_HOST |
        \Illuminate\Http\Middleware\TrustProxies::HEADER_X_FORWARDED_PROTO |
        \Illuminate\Http\Middleware\TrustProxies::HEADER_X_FORWARDED_AWS_ELB;
}
