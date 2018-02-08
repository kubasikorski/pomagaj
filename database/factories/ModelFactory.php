<?php

/*
|--------------------------------------------------------------------------
| Model Factories
|--------------------------------------------------------------------------
|
| This directory should contain each of the model factory definitions for
| your application. Factories provide a convenient way to generate new
| model instances for testing / seeding your application's database.
|
*/

/** @var Module $module */
foreach (\Module::getByStatus(1) as $module) {
    include $module->getPath().'/Database/Factories/ModelFactory.php';
}

