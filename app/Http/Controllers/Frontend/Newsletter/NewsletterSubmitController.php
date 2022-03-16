<?php

namespace App\Http\Controllers\Frontend\Newsletter;

use Illuminate\Http\Request;
use App\Http\Controllers\Frontend\Controller;
use App\Newsletter;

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
                    $this->createNewsletterEntity($validated['email']);
                    //
                    return response()->json($contact->AddContactResult, 200);
                    break;
                default:
                    return response()->json($contact->AddContactResult, 400);
                    break;

            }
        }
        return json_encode($contact);
    }

    private function createNewsletterEntity($email)
    {
        $n = Newsletter::firstOrCreate(['email'=>$email]);
        $n->token = uniqid();
        $n->save();
        return $n;
    }

    public function submitContact($email)
    {

        $client = new \SoapClient($this->soapUrl . '/Contacts/Contacts.asmx?WSDL');

        $data = array();
        $data['Email'] = $email;

        $param = new \stdClass();
        $param->strUserName = $this->soapLogin;
        $param->strPassword = $this->soapPassword;
        $param->data = $data;

        return ($client->AddContact($param));
    }


}