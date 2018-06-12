<?php

namespace App\Http\Controllers\Frontend;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

/**
 * Class Controller
 * @package App\Http\Controllers\Backend
 */
class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;


    /**
     * @var Request
     */
    protected $request;


    /**
     * Controller constructor.
     * @param Request $request
     */
    public function __construct(Request $request)
    {
        $this->request = $request;
    }
    /**
     * @param int $id
     */
    protected function render($id,$request)
    {
        return abort(404);
    }

    /**
     * @param string $locale
     */
    public static function setLang($locale)
    {
        Carbon::setLocale($locale);
        setlocale(LC_ALL, $locale.'_'.strtoupper($locale).'.utf8');
        \App::setLocale($locale);
        session()->put('locale', session()->get('locales.'.$locale));
    }


    /**
     * @return array
     */
    protected static function getGlobals()
    {
        return [
            'lang'         => \App::getLocale(),
            'locales'      => session('locales'),
            'content_nav'  => \Modules\Content\Http\Controllers\Frontend\TreeController::getTreeNav(),
        ];
    }

    /**
     * @param string $tpl
     * @param array $content
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    protected static function display($tpl, $content = [])
    {
        return view(
            $tpl,
            array_merge(
                $content,
                self::getGlobals()
            )
        );
    }
}
