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
                return redirect('/pl/fundacja-dzieciom-pomagaj/informacje-o-fundacji');
                break;
            case '1p':
                return redirect('/pl/fundacja-dzieciom-pomagaj/przekaz-1');
                break;
        }
    }


}