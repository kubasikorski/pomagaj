<?php

namespace App\Http\Controllers\Frontend;

use Illuminate\Http\Request;

/**
 * Class UrlController
 * @package App\Http\Controllers\Frontend
 */
class SeoController extends Controller
{
    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * @param string $uri
     */
    public function oldRedirect()
    {
        switch($this->request->path()){
            case 'kontakt':
                return redirect('/pl/kontakt');
                break;
            case 'podopieczni':
                return redirect('/pl/nasi-podopieczni');
                break;
            case 'informacje-o-fundacji':
            case 'o-nas':
                return redirect('/pl/fundacja-dzieciom-pomagaj/informacje-o-fundacji');
                break;
            case '1p':
                return redirect('/pl/fundacja-dzieciom-pomagaj/przekaz-1');
                break;
            case 'konkursy':
                return redirect('/pl/cer-tecza/konkursy/pomagajac-laczy-nas-tecza');
                break;
            case 'tecza':
                return redirect('/pl/cer-tecza/osrodek');
                break;
            case 'newsy-fundacja':
                return redirect('/pl/aktualnosci');
                break;
            default:
                return redirect('/');
                break;
        }
    }


}