<?php

namespace App\Http\Controllers\Backend\Admin;

use App\BackendUser;
use App\Http\Controllers\Backend\Controller;
use App\Services\Translations;
use App\Translation;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator as Paginator;

/**
 * Class TranslationController.
 * @package App\Http\Controllers\Backend\Admin
 */
class TranslationController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index(Request $request, Translations $translations)
    {
        $this->grant('backend-translation-index');

        /** @var BackendUser $user */
        $user = \Auth::user();

        $locales = $translations->getLocales($user);
        $letters = $translations->collectLettersForView($user);
        $translations = $translations->collectForView($user, $request->get('letter', null));

        $limit = 20;
        $page = $request->get('page', 1);
        $offset = ($page - 1) * $limit;

        $list = new Paginator(array_slice($translations, $offset, $limit), count($translations), $limit);
        $list->setPath(route('backend.admin.translation.index'));

        return view('backend.admin.translation.index', [
            'list'    => $list,
            'locales' => $locales,
            'letters' => $letters,
        ]);
    }

    /**
     * @param Request $request
     */
    public function save(Request $request)
    {
        list($md5, $key, $locale, $backend) = explode('|', $request->get('id'), 4);

        /** @var Translation $translation */
        $translation = Translation::firstOrNew([
            'backend' => $backend,
            'md5'     => $md5,
            'locale'  => $locale,
        ]);

        $translation->key = $key;
        $translation->value = $request->get('value');
        $translation->save();
    }

    /**
     * @param Request $request
     * @param Translations $translations
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function export(Request $request, Translations $translations)
    {
        $this->grant('backend-translation-export');

        $translations->export();

        alert('alert-ok', 'success');

        return redirect(route('backend.admin.translation.index', $request->only(['page', 'letter'])));
    }

    /**
     * @param Request $request
     * @param Translations $translations
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function import(Request $request, Translations $translations)
    {
        $this->grant('backend-translation-import');

        $translations->import();

        alert('alert-ok', 'success');

        return redirect(route('backend.admin.translation.index', $request->only(['page', 'letter'])));
    }

    /**
     * @param Request $request
     * @param Translations $translations
     * @param $md5
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector
     */
    public function destroy(Request $request, Translations $translations, $md5)
    {
        $this->grant('backend-translation-delete');

        Translation::where('md5', $md5)->delete();

        $translations->flush();

        alert('alert-deleted', 'success');

        return redirect(route('backend.admin.translation.index', $request->only(['page', 'letter'])));
    }
}
