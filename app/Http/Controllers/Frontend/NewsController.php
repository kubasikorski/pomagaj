<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;
use Rdev\MmsUrl\Models\Url;

/**
 * Class UrlController
 * @package App\Http\Controllers\Frontend
 */
class NewsController extends Controller
{
    public function __construct(Request $request)
    {
        $this->request = $request;
    }


    public function showNews($lang = 'pl', $news_id)
    {
        $uri = 'pl/aktualnosci';
        $model = Url::where('locale_id', session()->get('locale.id'))
            ->where(function ($query) use ($uri) {
                $query->where('url', $uri);
            })
            ->where(function ($query) {
                $query
                    ->where('domain_id', session('domain.id'))
                    ->orWhereNull('domain_id');
            })
            ->first(['model_id', 'model', 'is_home']);

        if ($model) {
            $url_map = config('mms-url.map.' . $model->model);
            if ($url_map && \Module::active($url_map['module'])) {
                $controller = new $url_map['controller']($this->request);
                return $controller->render($model->model_id, $this->request,$news_id);
            }
        }

        return abort(404);
    }


}