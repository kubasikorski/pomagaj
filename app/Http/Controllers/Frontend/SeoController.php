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
        if (strpos($path, 'newsy/') !== false) {
            return '/pl/aktualnosci';
        }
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
            case 'galeria-tecza':
                return '/pl/galerie';
                break;
            case 'kadra-tecza':
                return '/pl/cer-tecza/kadra';
                break;
            case 'newsy-fundacja':
                return '/pl/aktualnosci';
                break;
            case 'newsy':
                return '/pl/aktualnosci';
                break;
            case 'rehabilitacja/dogoterapia':
                return '/pl/cer-tecza/terapie/dogoterapia';
                break;
            case 'rehabilitacja/hipoterapia':
                return '/pl/cer-tecza/terapie/hipoterapia';
                break;
            default:
                return null;
                break;
        }
    }


}