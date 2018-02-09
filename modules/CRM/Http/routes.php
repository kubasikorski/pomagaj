<?php

Route::group([
    'middleware' => ['web', 'auth:backend'],
    'prefix'     => 'crm',
    'as'         => 'backend.crm.',
    'namespace'  => 'Modules\CRM\Http\Controllers\Backend',
    'domain'     => config('app.frontend') ? 'admin.'.config('app.domain') : null,
], function() {
    Route::resource('kids', 'KidsController')->except(['show']);
    Route::put('kids/{id}/password', 'KidsController@resetPassword')->name('kids.password');
});