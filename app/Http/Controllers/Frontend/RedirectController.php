<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Routing\Controller as BaseController;
use Rdev\MmsUrl\Models\Url;

/**
 * Class RedirectController.
 */
class RedirectController extends BaseController
{
    /**
     * @param string $type
     * @param int $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function handle($type, $id)
    {
        switch ($type) {
            case 'content':
                /** @var Url $url */
                $url = Url::where('model', 'Modules\Content\Entities\Tree')->where('model_id', $id)->firstOrFail();
                break;
        }

        if (isset($url) && $url->url) {
            return redirect($url->url);
        }

        return redirect('/');
    }
}
