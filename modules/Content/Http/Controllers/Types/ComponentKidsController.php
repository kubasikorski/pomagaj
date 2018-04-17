<?php

namespace Modules\Content\Http\Controllers\Types;

use Illuminate\Http\Request;
use Modules\CRM\Entities\Kids;
use Modules\Content\Entities\Content;

/**
 * Class ComponentContactFormController
 * @package Modules\Content\Http\Controllers\Types
 */
class ComponentKidsController extends DefaultController
{
    public static function frontendRender(Content $content, $request)
    {
        return Kids::Visible()->orderBy(\DB::raw('RAND(' . \Carbon\Carbon::now()->toDateString() . ')'))->paginate(10);
    }
}