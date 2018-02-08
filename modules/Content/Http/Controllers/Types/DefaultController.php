<?php

namespace Modules\Content\Http\Controllers\Types;

use Illuminate\Http\Request;
use Modules\Content\Entities\Content;

/**
 * Class DefaultController
 * @package Modules\Content\Http\Controllers\Types
 */
class DefaultController
{
    /**
     * @var array
     */
    public static $params = [];

    /**
     * @param Content $content
     * @return Content
     */
    public static function edit(Content $content)
    {
        return $content;
    }

    /**
     * @return array
     */
    public static function validate()
    {
        return [];
    }

    /**
     * @param Content $content
     * @return Content
     */
    public static function update(Content $content)
    {
        return $content;
    }

    /**
     * @param Content $content
     * @return Content
     */
    public static function destroy(Content $content)
    {
        return $content;
    }

    /**
     * @param Content $content
     * @return mixed
     */
    public static function render(Content $content)
    {
        return null;
    }
}