<?php

namespace App\Http\Controllers\Frontend\Newsletter;

use Illuminate\Http\Request;
use App\Http\Controllers\Frontend\Controller;
use App\Newsletter;
use Modules\Content\Emails\NewsletterDoubleOptInMail;

class NewsletterConfirmController extends Controller
{
    public $soapLogin;
    public $soapPassword;
    public $soapUrl;
    const CONFIRMED_ID = '82A310AB-2CAF-4BEC-9F20-640FB0FE2CA9';

    public function __construct(Request $request)
    {
        $this->request = $request;
        $this->soapLogin = \Config::get('services.redlink.user');
        $this->soapPassword = \Config::get('services.redlink.password');
        $this->soapUrl = \Config::get('services.redlink.soap_url');
    }

    public function confirm($token)
    {
        $add = $this->AddContactsToGroup($token);
        if (isset($add->AddContactsToGroupResult)) {
            switch ($add->AddContactsToGroupResult->Code) {
                case 0:
                    return redirect('/pl/newsletter/twoj-adres-zostal-potwierdzony');
                    break;
                default:
                    return redirect('/pl/newsletter/kontakt-nie-zostal-odnaleziony')->with('message', $add->AddContactsToGroupResult->Description);
                    break;
            }
        }
        return redirect('/pl/newsletter/kontakt-nie-zostal-odnaleziony')->with('message', 'Wystąpił błąd połączenia, spróbuj ponownie później!');
    }

    public function AddContactsToGroup($token)
    {
        try {


            $client = new \SoapClient($this->soapUrl . '/Contacts/Contacts.asmx?WSDL');
            $arContactIds = array();
            $arContactIds[] = $token;

            $param = new \stdClass();
            $param->strUserName = $this->soapLogin;
            $param->strPassword = $this->soapPassword;
            $param->arContactIds = $arContactIds;
            $param->strGroupId = self::CONFIRMED_ID;
            return ($client->AddContactsToGroup($param));
        } catch (\Exception $e) {
            return false;
        }
    }


}