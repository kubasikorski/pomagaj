<?php

namespace Modules\Content\Http\Controllers\Backend;
use Facebook\PersistentData\PersistentDataInterface;
use Symfony\Component\HttpFoundation\Session\Session;
use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;
use Modules\Content\Entities\NewsGroups;
use Modules\Content\Entities\NewsList;

/**
 * Class ContentController
 * @package Modules\Content\Http\Controllers
 */
class FacebookController extends Controller
{
    use Session;
    public function __construct(Request $request)
    {
        $this->fb = $this->createFB();
        $this->request = $request;
    }

    public function callback(){
        $helper = $this->fb->getRedirectLoginHelper();
        try {
          $accessToken = $helper->getAccessToken();
        } catch(Facebook\Exceptions\FacebookResponseException $e) {
          // When Graph returns an error
          echo 'Graph returned an error: ' . $e->getMessage();
          exit;
        } catch(Facebook\Exceptions\FacebookSDKException $e) {
          // When validation fails or other local issues
          echo 'Facebook SDK returned an error: ' . $e->getMessage();
          exit;
        }

        if (isset($accessToken)) {
            dd($accessToken);
        }
    }

    private function createFB()
    {
        return new \Facebook\Facebook([
            'app_id' => \Config::get('fb.app_id'),
            'app_secret' => \Config::get('fb.app_secret'),
            'default_graph_version' => 'v2.10',
            'default_access_token' => \Config::get('fb.token'),
            'persistent_data_handler' => new SymfonyPersistentDataHandler($session),
        ]);
    }

    public function getLoginUrl()
    {
        $helper = $this->fb->getRedirectLoginHelper();
        $loginUrl = $helper->getLoginUrl('https://admin.pomagaj.org.pl/content/facebook-callback', []);
        return $loginUrl;
    }

    public function publishFB($id)
    {

        dd($session);
        //
        $response = $this->fb->get('/me/accounts');
        dd($response);
        $body = json_decode($response->getBody());
        foreach ($body->data as $page) {
            if ($page->id == '179632095392980') {
                $access_token = $page->access_token;
            }
        }
        if (isset($access_token)) {
            //https://developers.facebook.com/tools/explorer/2358877117463216?method=POST&path=1592068731085262%2Ffeed&version=v2.12
            //https://developers.facebook.com/tools/debug/accesstoken/
            $model = NewsList::findOrFail($id);
            $linkData = [
                'link' => ($model->read_more_url != '' ? $model->read_more_url : 'http://pomagaj.org.pl'),
                'message' => $model->short_content,
                'picture' => ($model->file->file_name != '' ? route('imagecache', ['side_thumb', $model->file->file_name]) : null),
            ];
            try {
                $response = $this->fb->post('/' . \Config::get('fb.fanpage_id') . '/feed', $linkData, $access_token);
            } catch (\Facebook\Exceptions\FacebookResponseException $e) {
                alert('Graph returned an error: ' . $e->getMessage(), 'danger');
                return redirect(route('backend.content.news.edit', [$model->id]));
            } catch (\Facebook\Exceptions\FacebookSDKException $e) {
                alert('Facebook SDK returned an error: ' . $e->getMessage(), 'danger');
                return redirect(route('backend.content.news.edit', [$model->id]));
            }
            $graphNode = $response->getGraphNode();
            if (isset($graphNode['id'])) {
                $model->fbid = $graphNode['id'];
                $model->save();
                alert('Wpis został opublikowany na Facebook, id: ' . $graphNode['id'], 'success');
            } else {
                alert('Publikacja wpisu nie powiodła się!', 'danger');
            }
        } else {
            alert('Nie udało się pobrac tokenu fanpage!', 'danger');
        }
        return redirect(route('backend.content.news.edit', [$model->id]));
    }


}
