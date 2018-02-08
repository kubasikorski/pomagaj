<?php

namespace App\Services;

use App\BackendUser;
use App\Locale;
use App\Translation;
use Illuminate\Support\Collection;

/**
 * Class Translations.
 * @package App\Services
 */
class Translations
{
    /**
     * @param $text
     * @return string
     */
    public function translate($text)
    {
        $backend = backend();
        $md5 = md5($text).'-'.$backend;
        $has = \Lang::has('gt.'.$md5);

        if (empty($text) == false && $has == false) {
            if (\Session::has('gt.'.$md5) == false) {
                /** @var Translation $translation */
                $translation = Translation::firstOrNew(['md5' => $md5]);

                if (is_null($translation->id)) {
                    $translation->backend = $backend;
                    $translation->locale = config('app.fallback_locale');
                    $translation->key = $text;
                    $translation->save();
                } else {
                    \Session::put('gt.'.$md5, 1);
                }
            }
        }

        return $has ? \Lang::get('gt.'.$md5) : $text;
    }

    /**
     *
     */
    public function flush()
    {
        \Session::forget('gt');
    }

    /**
     *
     */
    public function export()
    {
        $collection = $this->collectForExport();

        foreach ($collection['php'] as $locale => $translations) {
            \Storage::disk('base')->put(
                'resources'.DIRECTORY_SEPARATOR.'lang'.DIRECTORY_SEPARATOR.$locale.DIRECTORY_SEPARATOR.'gt.php',
                '<?php'.PHP_EOL.PHP_EOL.'return '.var_export($translations, true).';'.PHP_EOL
            );
        }

        foreach ($collection['json'] as $locale => $translations) {
            \Storage::disk('base')->put(
                'resources'.DIRECTORY_SEPARATOR.'lang'.DIRECTORY_SEPARATOR.$locale.DIRECTORY_SEPARATOR.'gt.json',
                json_encode($translations)
            );
        }
    }

    /**
     *
     */
    public function import()
    {
        foreach ($this->getLocales() as $locale) {
            $path = 'resources'.DIRECTORY_SEPARATOR.'lang'.DIRECTORY_SEPARATOR.$locale.DIRECTORY_SEPARATOR.'gt.json';
            if (\Storage::disk('base')->exists($path)) {
                $translations = json_decode(\Storage::disk('base')->get($path));
                foreach ($translations as $v) {
                    $translation = Translation::firstOrNew([
                        'backend' => $v->backend,
                        'locale'  => $v->locale,
                        'md5'     => $v->md5,
                    ]);

                    if ($translation->value == null) {
                        $translation->fill([
                            'key'   => $v->key,
                            'value' => $v->value,
                        ]);

                        $translation->save();
                    }
                }
            }
        }
    }

    /**
     * @param BackendUser $user
     * @return Collection
     */
    public function collectLettersForView(BackendUser $user)
    {
        return Translation::where(
            function ($query) use ($user) {
                if ($user->is_admin == false) {
                    $query
                        ->whereNull('backend')
                        ->orWhere('backend', false);
                }
            })
            ->orderBy('letter', 'asc')
            ->select(\DB::raw('DISTINCT LOWER(LEFT(`key`, 1)) as letter'))
            ->pluck('letter');
    }

    /**
     * @param BackendUser $user
     * @param null|string $letter
     * @return array
     */
    public function collectForView(BackendUser $user, $letter = null)
    {
        $translations = [];

        foreach (Translation::where(
            function ($query) use ($user,$letter) {
                if ($user->is_admin == false) {
                    $query
                        ->whereNull('backend')
                        ->orWhere('backend', false);
                }
                if ($letter) {
                    $query->whereRaw("LOWER(LEFT(`key`, 1)) = '".$letter."'");
                }
            }
        )->orderBy('key', 'asc')->get() as $translation) {
            $translations[$translation->md5][$translation->locale] = $translation;
        }

        return $translations;
    }

    /**
     * @return array
     */
    public function collectForExport()
    {
        $translations = [
            'php' => [],
            'json' => [],
        ];

        foreach (Translation::whereNotNull('value')->whereNotNull('value')->where('value', '!=', '')->orderBy('key', 'asc')->get() as $translation) {
            $translations['php'][$translation->locale][$translation->md5] = $translation->value;
            $translations['json'][$translation->locale][] = $translation->toArray();
        }

        return $translations;
    }

    /**
     * @param BackendUser|null $user
     * @return array
     */
    public function getLocales(BackendUser $user = null)
    {
        return ($user == null || $user->is_admin) ? Locale::active()->pluck('code') : $user->locales()->active()->pluck('code');
    }
}
