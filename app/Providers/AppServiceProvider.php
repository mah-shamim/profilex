<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\BasicSetting;
use App\Models\BasicExtended;
use App\Models\Language;
use App\Models\Menu;
use App\Models\Social;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if (!file_exists(base_path('storage/installed')) && !request()->is('install') && !request()->is('install/*')) {
            header("Location: install/");
            exit;
        }

        $data['bs'] = BasicSetting::first();
        $data['be'] = BasicExtended::first();
        $data['rtl'] = 0;
        if($data['be']->default_language_direction == 'rtl') $data['rtl'] = 1;
        $data['menus'] = Menu::first();
        if (session()->has('lang')) {
            $currentLang = Language::where('code', session()->get('lang'))->first();
        } else {
            $currentLang = Language::where('is_default', 1)->first();
        }
        $data['currentLang'] = $currentLang;
        $data['langs'] = Language::all();
        $data['socials'] = Social::all();
        view()->share($data);
    }
}
