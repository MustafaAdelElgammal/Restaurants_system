<?php

namespace App\Http\Middleware;

use Closure;
use App;
use Session;
use Config;
use Modules\Admin\Entities\Setting;
use Nwidart\Modules\Facades\Module;

class CheckDomain
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $domain_name = $request->getHost();
        $domains = Config::get('app.domains');
        if($domain_name != null && $domain_name != '' && $domains != null && count($domains) > 0){
            //dd($domain_name,$domains);
            if(isset($domains[$domain_name])){
                if(isset($domains[$domain_name]['database_name'])){
                    Config::set('database.connections.mysql.database',$domains[$domain_name]['database_name']);
                }
                
                //dd($domains[$domain_name]);
            }
        }
        
        return $next($request);
    }
}
