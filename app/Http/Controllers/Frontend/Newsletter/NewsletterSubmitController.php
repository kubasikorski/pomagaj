<?php

namespace App\Http\Controllers\Frontend\Newsletter;

use Illuminate\Http\Request;
use App\Http\Controllers\Frontend\Controller;
use App\Newsletter;
use Modules\Content\Emails\NewsletterDoubleOptInMail;

class NewsletterSubmitController extends Controller
{
    public $soapLogin;
    public $soapPassword;
    public $soapUrl;

    public function __construct(Request $request)
    {
        $this->request = $request;
        $this->soapLogin = \Config::get('services.redlink.user');
        $this->soapPassword = \Config::get('services.redlink.password');
        $this->soapUrl = \Config::get('services.redlink.soap_url');
    }

    public function submit()
    {
        $validated = $this->request->validate([
            'email' => 'required|email',
            'approvals' => 'accepted',
        ]);
        $contact = $this->submitContact($validated['email']);
        if (isset($contact->AddContactResult)) {
            switch ($contact->AddContactResult->Code) {
                case 0:
                    $this->sendDoubleOptInMail($validated['email'], $contact->AddContactResult->Data);
                    //
                    return response()->json($contact->AddContactResult, 200);
                    break;
                default:
                    return response()->json($contact->AddContactResult, 400);
                    break;

            }
        }
        return response()->json(['Code' => 5, 'Description' => 'Wystąpił błąd połączenia, spróbuj ponownie później!'], 400);
    }

    private function createNewsletterEntity($email, $token)
    {
        $n = Newsletter::firstOrCreate(['email' => $email]);
        $n->token = $token;
        $n->save();
        return $n;
    }

    private function sendDoubleOptInMail($email, $token)
    {
        \Mail::to($email, $email)->send(new NewsletterDoubleOptInMail($token));
    }

    public function test(){
        \Mail::to('kuba.sikorski@gmail.com', 'kuba.sikorski@gmail.com')->send(new NewsletterDoubleOptInMail('xxx'));
    }

    public function submitContact($email)
    {
        try {
            $client = new \SoapClient($this->soapUrl . '/Contacts/Contacts.asmx?WSDL');

            $data = array();
            $data['Email'] = $email;

            $param = new \stdClass();
            $param->strUserName = $this->soapLogin;
            $param->strPassword = $this->soapPassword;
            $param->data = $data;
            return ($client->AddContact($param));
        } catch (\Exception $e) {

        }
    }


}