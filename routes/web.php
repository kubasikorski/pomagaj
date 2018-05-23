<?php

Route::pattern('any', '(?!(imagecache|maintenance|_debugbar)).*');

/*
|--------------------------------------------------------------------------
| backend
|--------------------------------------------------------------------------
*/
Route::domain(config('app.frontend') ? 'admin.'.config('app.admindomain') : null)->name('backend.')->group(function () {

    // auth
    Route::get('login', 'Backend\Auth\LoginController@showLoginForm')->name('login');
    Route::post('login', 'Backend\Auth\LoginController@login')->name('login');
    Route::get('logout', 'Backend\Auth\LoginController@logout')->name('logout');
    Route::get('password/request', 'Backend\Auth\ForgotPasswordController@showLinkRequestForm')->name('password.request');
    Route::post('password/email', 'Backend\Auth\ForgotPasswordController@sendResetLinkEmail')->name('password.email');
    Route::get('password/reset/{token}', 'Backend\Auth\ResetPasswordController@showResetForm')->name('password.reset.token');
    Route::post('password/reset', 'Backend\Auth\ResetPasswordController@reset')->name('password.reset');
    //Route::get('register', 'Backend\Auth\RegisterController@showRegistrationForm')->name('register');
    //Route::post('register', 'Backend\Auth\RegisterController@register')->name('register');

    Route::middleware(['auth:backend'])->group(function () {
        Route::get('logs', '\Rap2hpoutre\LaravelLogViewer\LogViewerController@index');
        Route::get('/', 'Backend\DashboardController@show')->name('dashboard.show');

        Route::get('/domain/{id}', 'Backend\DashboardController@domain')->name('domain');
        Route::get('/locale/{id}', 'Backend\DashboardController@locale')->name('locale');

        Route::prefix('profile')->name('profile.')->group(function () {
            Route::get('/', 'Backend\ProfileController@edit')->name('edit');
            Route::put('/', 'Backend\ProfileController@update')->name('update');
            Route::put('/password', 'Backend\ProfileController@password')->name('password');
        });

        Route::prefix('admin')->name('admin.')->group(function () {
            Route::resource('domain', 'Backend\Admin\DomainController')->except(['show']);

            Route::resource('locale', 'Backend\Admin\LocaleController')->except(['show']);

            Route::resource('user', 'Backend\Admin\UserController')->except(['show']);
            Route::put('user/{id}/password', 'Backend\Admin\UserController@password')->name('user.password');
            Route::put('user/{id}/grants', 'Backend\Admin\UserController@grants')->name('user.grants');
            Route::put('user/{id}/domainlocale', 'Backend\Admin\UserController@domainlocale')->name('user.domainlocale');

            Route::prefix('translation')->name('translation.')->group(function () {
                Route::get('index', 'Backend\Admin\TranslationController@index')->name('index');
                Route::post('save', 'Backend\Admin\TranslationController@save')->name('save');
                Route::get('export', 'Backend\Admin\TranslationController@export')->name('export');
                Route::get('import', 'Backend\Admin\TranslationController@import')->name('import');
                Route::get('delete/{translation}', 'Backend\Admin\TranslationController@destroy')->name('destroy');
            });
        });
        
        Route::get('helper/links', 'Backend\HelperController@links')->name('helper.links');

    });

});

/*
|--------------------------------------------------------------------------
| frontend
|--------------------------------------------------------------------------
*/
Route::middleware(['frontend.domain'])->name('frontend.')->group(function () {
    // root
    Route::get('/', 'Frontend\UrlController@root')->name('root');

    // seo old
    Route::get('/kontakt', 'Frontend\SeoController@oldRedirect')->name('oldRedirect');
    Route::get('/podopieczni', 'Frontend\SeoController@oldRedirect')->name('oldRedirect');
    Route::get('/informacje-o-fundacji', 'Frontend\SeoController@oldRedirect')->name('oldRedirect');
    Route::get('/1p', 'Frontend\SeoController@oldRedirect')->name('oldRedirect');
    Route::get('/konkursy', 'Frontend\SeoController@oldRedirect')->name('oldRedirect');
    Route::get('/tecza', 'Frontend\SeoController@oldRedirect')->name('oldRedirect');
    Route::get('/o-nas', 'Frontend\SeoController@oldRedirect')->name('oldRedirect');
    Route::get('/newsy-fundacja', 'Frontend\SeoController@oldRedirect')->name('oldRedirect');

    // redirect
    Route::get('redir-{type}-{id}', 'Frontend\RedirectController@handle')->name('redirect');

    Route::middleware(['frontend.locale'])->group(function () {
        Route::prefix('{lang}')->group(function () {
            Route::get('login', 'Frontend\Auth\LoginController@showLoginForm')->name('login');
            Route::post('login', 'Frontend\Auth\LoginController@login')->name('login');
            Route::get('logout', 'Frontend\Auth\LoginController@logout')->name('logout');
            Route::get('password/request', 'Frontend\Auth\ForgotPasswordController@showLinkRequestForm')->name('password.request');
            Route::post('password/email', 'Frontend\Auth\ForgotPasswordController@sendResetLinkEmail')->name('password.email');
            Route::get('password/reset/{token}', 'Frontend\Auth\ResetPasswordController@showResetForm')->name('password.reset.token');
            Route::post('password/reset', 'Frontend\Auth\ResetPasswordController@reset')->name('password.reset');
            Route::get('register', 'Frontend\Auth\RegisterController@showRegistrationForm')->name('register');
            Route::post('register', 'Frontend\Auth\RegisterController@register')->name('register');
        });

        // home
        Route::get('/{lang}', 'Frontend\UrlController@home')->name('home');
        // any
        Route::get('{any}', 'Frontend\UrlController@show')->name('any');
    });
});
