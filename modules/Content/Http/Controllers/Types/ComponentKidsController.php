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
        $sV = $request->session()->get('searchValue');
        return
            [
                'searchvalue' => $sV,
                'kids' => Kids::Visible()->where(function ($query) use ($sV) {
                    if (strlen($sV) > 1) {
                        $query->where('surname', 'LIKE', '%' . $sV . '%');
                        $query->orWhere('name', 'LIKE', '%' . $sV . '%');
                    }
                })->orderBy(\DB::raw('RAND(' . \Carbon\Carbon::now()->toDateString() . ')'))->paginate((strlen($sV) > 1 ? 1000 : 10))];

    }
}