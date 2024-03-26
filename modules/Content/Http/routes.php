<?php

Route::group([
    'middleware' => ['web', 'auth:backend'],
    'prefix'     => 'content',
    'as'         => 'backend.content.',
    'namespace'  => 'Modules\Content\Http\Controllers\Backend',
    'domain'     => config('app.frontend') ? 'admin.'.config('app.admindomain') : null,
], function() {
    Route::resource('tree', 'TreeController')->except(['show']);
    Route::post('tree/position', 'TreeController@position')->name('tree.position');
    Route::get('facebook-callback', 'FacebookController@callback')->name('news.facebook-callback');
    Route::get('news/publish-fb/{id}', 'FacebookController@publishFB')->name('news.publish-fb');
    Route::get('news/filter', 'NewsController@filterReset')->name('news.filter');
    Route::get('news/create-fb', 'FacebookController@create')->name('news.create-fb');
    Route::get('news/fb-token', 'FacebookTokenController@index')->name('news.fb-token');
    Route::post('news/fb-token', 'FacebookTokenController@store')->name('news.fb-token.store');
    Route::post('news/fb-token/create', 'FacebookTokenController@create')->name('news.fb-token.create');
    Route::post('news/store-fb', 'FacebookController@store')->name('news.store-fb');
    Route::resource('news', 'NewsController');
    Route::post('news/filter', 'NewsController@filterSet')->name('news.filter');
    Route::get('gallery-create/{idgallery}/{idcat}', 'GalleryCreatorController@create')->name('gallery.create');
    Route::get('gallery-addsubcategories/{idcat}', 'GalleryCreatorController@addsubcategories')->name('gallery.addsubcategories');
    Route::get('gallery-addgallery/{idcat}', 'GalleryCreatorController@addgallery')->name('gallery.addgallery');

    Route::group([
        'prefix' => 'content',
        'as' => 'content.',
    ], function () {
        Route::get('{tree_id?}', 'ContentController@index')->name('index');
        Route::get('{tree_id}/{type}/{space}/create', 'ContentController@create')->name('create');
        Route::get('{tree_id}/{content_id}', 'ContentController@edit')->name('edit');
        Route::put('{tree_id}/{content_id}', 'ContentController@update')->name('update');
        Route::post('position', 'ContentController@position')->name('position');
        Route::get('status/{content_id}/{is_active}', 'ContentController@status')->name('status');
        Route::get('{tree_id}/{content_id}/duplicate', 'ContentController@duplicate')->name('duplicate');
        Route::delete('{tree_id}/{content_id}', 'ContentController@destroy')->name('destroy');
        //

    });

    // option
    Route::get('option', 'OptionController@index')->name('option.index');
    Route::put('option', 'OptionController@update')->name('option.update');

});



Route::group([
    'middleware' => ['web', 'frontend.domain'],
    'prefix'     => '{lang}/content',
    'as'         => 'frontend.content.',
], function() {
    Route::group([
        'prefix'     => 'type',
        'as'         => 'type.',
        'namespace'  => 'Modules\Content\Http\Controllers\Types',
    ], function() {
        Route::post('contact-form', 'ComponentContactFormController@send')->name('contact-form');
    });
});