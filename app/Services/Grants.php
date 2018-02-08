<?php

namespace App\Services;

use App\BackendGrant;
use App\BackendUser;

/**
 * Class Grants.
 * @package App\Services
 */
class Grants
{
    /**
     * @param string $grant
     * @return bool
     */
    public function isGranted($grant)
    {
        if (request()->user()->is_admin) {
            return true;
        }

        return session()->has('grants') && in_array($grant, session()->get('grants'));
    }

    /**
     * 
     */
    public function load(BackendUser $user)
    {
        session()->put('grants', $user->grants()->pluck('slug', 'grant_id')->all());
    }

    /**
     *
     */
    public function forget()
    {
        session()->forget('grants');
    }

    /**
     * @param bool $clear
     */
    public function import($clear = false)
    {
        if ($clear) {
            \DB::statement('SET foreign_key_checks=0');
            \DB::table('backend_user_grants')->truncate();
            BackendGrant::truncate();
            \DB::statement('SET foreign_key_checks=1');
        }

        $modules = include base_path('resources/support/grants.php');

        foreach (\Module::getOrdered() as $module) {
            $modules = array_merge($modules, include $module->getPath().'/grants.php');
        }

        foreach ($modules as $module_item) {
            /** @var BackendGrant $module */
            $module = BackendGrant::firstOrCreate([
                'parent_id' => null,
                'type'      => BackendGrant::TYPE_MODULE,
                'name'      => $module_item['name'],
                'slug'      => $module_item['slug'],
            ]);

            foreach ($module_item['models'] as $model_item) {
                /** @var BackendGrant $model */
                $model = BackendGrant::firstOrNew([
                    'parent_id' => $module->id,
                    'type'      => BackendGrant::TYPE_MODEL,
                    'name'      => $model_item['name'],
                    'slug'      => $model_item['slug'],
                ]);
                $module->children()->save($model);

                foreach ($model_item['grants'] as $permission_item) {
                    /** @var BackendGrant $permission */
                    $permission = BackendGrant::firstOrNew([
                        'parent_id' => $model->id,
                        'type'      => BackendGrant::TYPE_GRANT,
                        'name'      => $permission_item['name'],
                        'slug'      => $permission_item['slug'],
                    ]);
                    $model->children()->save($permission);
                }
            }
        }
    }
}
