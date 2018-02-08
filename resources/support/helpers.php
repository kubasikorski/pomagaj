<?php

if (! function_exists('d')) {
    function d()
    {
        foreach (func_get_args() as $var) {
            dump($var);
        }
    }
}

if (! function_exists('backend')) {
    function backend()
    {
        if (config('app.frontend') == true) {
            return preg_match('/^admin\.([\w\d\-\.]+)$/', request()->getHost());
        }

        return true;
    }
}

if (! function_exists('is_active_url')) {
    function is_active_url($url, $text = ' class="active"')
    {
        //return $url;
        $url = substr($url, 0, 1) == '/' ? substr($url, 1) : $url;
        $url = substr($url, -1) == '/' ? substr($url, 0, -1) : $url;

        return Request::is($url) || Request::is($url.'/*') ? $text : '';
    }
}

if (! function_exists('is_active_route')) {
    function is_active_route($route, $text = ' class="active"')
    {
        return in_array(Route::currentRouteName(), (array) $route) ? $text : '';
    }
}

if (! function_exists('truncate')) {
    function truncate($content, $words_limit = 30)
    {
        $content = strip_tags($content);

        if (str_word_count($content, 0) > $words_limit) {
            $words = str_word_count($content, 2);
            $pos = array_keys($words);
            $content = substr($content, 0, $pos[$words_limit]).'...';
        }

        return $content;
    }
}

if (! function_exists('nf')) {
    function nf($number, $decimals = 2, $dec_point = '.')
    {
        return number_format($number, $decimals, $dec_point, '');
    }
}

if (! function_exists('gt')) {
    function gt($string)
    {
        if (config('app.translate') == true) {
            return app(\App\Services\Translations::class)->translate($string);
        }

        return $string;
    }
}

if (! function_exists('lurl')) {
    function lurl()
    {
        return url(implode('/', func_get_args()));
    }
}

if (! function_exists('size')) {
    function size($value)
    {
        $units = ['B', 'kB', 'MB', 'GB', 'TB', 'PB', 'EB', 'ZB', 'YB'];

        if ($value < 1) {
            return $value.' B';
        }

        $exponent = (int) min(floor(log($value) / log(1000)), count($units) - 1);
        $value = ($value / pow(1000, $exponent));
        $unit = $units[$exponent];

        return nf($value).' '.$unit;
    }
}

if (! function_exists('alert')) {
    function alert($message, $type = 'info') {
        call_user_func(array('\Alert', $type), $message);
    }
}