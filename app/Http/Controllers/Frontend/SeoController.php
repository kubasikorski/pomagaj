<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;

/**
 * Class UrlController
 * @package App\Http\Controllers\Frontend
 */
class SeoController extends Controller
{


    /**
     * @param string $uri
     */
    public function oldRedirect($path = null)
    {
        switch ($path) {
            case 'kontakt':
                return '/pl/kontakt';
                break;
            case 'podopieczni':
                return '/pl/nasi-podopieczni';
                break;
            case 'informacje-o-fundacji':
            case 'o-nas':
                return '/pl/fundacja-dzieciom-pomagaj/informacje-o-fundacji';
                break;
            case '1p':
                return '/pl/fundacja-dzieciom-pomagaj/przekaz-1';
                break;
            case 'konkursy':
                return '/pl/cer-tecza/konkursy/pomagajac-laczy-nas-tecza';
                break;
            case 'tecza':
                return '/pl/cer-tecza/osrodek';
                break;
            case 'newsy-fundacja':
                return '/pl/aktualnosci';
                break;
            default:
                return null;
                break;
        }
    }


}