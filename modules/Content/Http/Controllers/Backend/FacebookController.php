<?php

namespace Modules\Content\Http\Controllers\Backend;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;
use Modules\Content\Entities\NewsGroups;
use Modules\Content\Entities\NewsList;
use Modules\FileManager\Entities\File;
use Modules\FileManager\Entities\Dir;
use Rdev\MmsImage\Image;
use Modules\Content\Entities\Tree;
use Modules\Content\Entities\Content;
use Modules\Content\Entities\ContentFiles;

/**
 * Class ContentController
 * @package Modules\Content\Http\Controllers
 */
class FacebookController extends Controller
{

    const APIV = 'v16.0';

    public function __construct(Request $request)
    {
        $this->fb = $this->createFB();
        $this->request = $request;
    }
    
    private function getToken(){
        return \Storage::get('fbtoken');
    }

    public function create()
    {
        $this->grant('content-content-update');
        $model = new NewsList();
        return view('content::backend.news.create-fb', [
            'model' => $model,
            'facebook_feed' => $this->getFBFeed(),
            'groups' => NewsGroups::get()
        ]);
    }

    public function store(Request $request)
    {
        $this->grant('content-content-update');
        $request->validate([
            'fb_id' => 'required',
            'group_id' => 'required'
        ]);

        $fbPost = $this->getFBPost($request->get('fb_id'));
//        dd($fbPost);
        if ($fbPost && isset($fbPost->id)) {

            $newsEntity = $this->createNewsEntity($request->get('group_id'), $fbPost);
            $treeEntity = $this->createTreeEntity($newsEntity);
            $textContent = $this->createTextContent($newsEntity, $treeEntity);

            $imageFiles = $this->makeGallery($fbPost);
            if (isset($imageFiles) && count($imageFiles) > 0) {
                $galleryContent = $this->createGalleryContent($treeEntity, $imageFiles);
                $newsCover = $this->createNewsCover($newsEntity, $imageFiles[0]);
            }
            $videoContent = $this->createVideoContent($fbPost, $treeEntity);

            alert('Wpis został utworzony', 'success');
            return redirect(route('backend.content.news.edit', [$newsEntity->id]));
        } else {
            alert('Niestety, post na FB nie został odnaleziony', 'danger');
            return redirect(route('backend.content.news.create-fb'));
        }
    }

    private function makeGallery($fbPost)
    {
        $photos = [];
        if (isset($fbPost->attachments) && is_array($fbPost->attachments->data)) {
            foreach ($fbPost->attachments->data as $data) {
                if (isset($data->media->image->src)) {
                    array_push($photos, $data->media->image);
                }
            }
        }
        //
        if (isset($fbPost->attachments) && is_array($fbPost->attachments->data)) {
            foreach ($fbPost->attachments->data as $data) {
                if (isset($data->subattachments) && is_array($data->subattachments->data)) {
                    foreach ($data->subattachments->data as $subdata) {
                        if (isset($subdata->media->image->src)) {
                            $images = $this->getFBImage($subdata->target->id);
                            if (isset($images->images) && isset($images->images[0])) {
                                $images->images[0]->src = $images->images[0]->source;
                                array_push($photos, $images->images[0]);
                            } else {
                                array_push($photos, $subdata->media->image);
                            }

                        }
                    }
                }
            }
        }
        $imagefiles = [];
        if (is_array($photos) && count($photos) > 0) {

            $dir = $this->createFMDir($fbPost);
            foreach ($photos as $key => $photo) {
                $file_content = file_get_contents($photo->src);
                $name = $fbPost->id . '_' . $key . '_' . '.jpg';
                \Storage::disk('public_uploads')->put($name, $file_content);
                $image = new Image();
                $image
                    ->open(public_path() . '/uploads/' . $name)
                    ->fit(360, 270, '#ffffff')
                    ->save(public_path() . '/uploads/' . '/thumb_' . $name)
                    ->width(400, null)
                    ->save(public_path() . '/uploads/' . '/preview_' . $name);
                $imagefile = $this->createFMFile($dir, $name, $photo);
                array_push($imagefiles, $imagefile);
            }
        }
        return $imagefiles;
    }

    private function createFMFile($dir, $name, $photo)
    {
        $file = new File();
        $file->dir_id = $dir->id;
        $file->hash = uniqid();
        $file->file_name = $name;
        $file->original_name = $name;
        $file->mime_type = 'image/jpeg';
        $file->extension = 'jpg';
        $file->size = null;
        $file->is_image = 1;
        $file->image_width = $photo->width;
        $file->image_height = $photo->height;
        $file->save();
        return $file;
    }

    private function createFMDir($fbPost)
    {
        $parent_dir = Dir::where('name', 'FB')->first();
        $dir = new Dir();
        $dir->name = $fbPost->id;
        $dir->save();
        $dir->appendToNode($parent_dir)->save();
        return $dir;
    }

    private function createNewsEntity($group_id, $fbPost)
    {
        $model = new NewsList();
        $model->group_id = $group_id;
        $model->title = strtok(str_limit($fbPost->message,100), "\n");
        $model->date = \Carbon\Carbon::parse($fbPost->created_time)->toDateString();
        $model->content = nl2br($fbPost->message);
        $model->short_content = str_limit($fbPost->message, 100);
        $model->is_active = 1;
        $model->save();
        return $model;
    }

    private function createTreeEntity($newsEntity)
    {
        $tree = new Tree();
        $tree->domain_id = 1;
        $tree->locale_id = 1;
        $tree->title = $newsEntity->title;
        $tree->slug = str_slug($tree->title);
        $tree->template = 'text_1_col';
        $tree->is_active = 1;
        $tree->is_visible = 0;
        $tree->save();
        $parent = Tree::where('id', '7')->first();
        $tree->appendToNode($parent)->save();
        //
        if ($tree->url->url) {
            $newsEntity->read_more_url = config('app.protocol') . '://' . session()->get('domain.domain') . '/' . $tree->url->url;
            $newsEntity->save();
        }
        return $tree;
    }

    private function createVideoContent($fbPost, $treeEntity)
    {
        if (isset($fbPost->attachments) && is_array($fbPost->attachments->data)) {
            foreach ($fbPost->attachments->data as $data) {

                if ($data->type == 'video_inline') {
                    $video = $this->getFBVideo($data->target->id);
                    $content = new Content();
                    $content->tree_id = $treeEntity->id;
                    $content->space = 'center';
                    $content->type = 'video';
                    $content->title = null;
                    $content->content = $video->source;
                    $content->params = 'a:2:{s:10:"proportion";s:5:"16by9";s:9:"video_tag";s:0:"";}';
                    $content->is_active = 1;
                    $content->position = 1;
                    $content->save();
                }
            }
        }
    }

    private function createGalleryContent($treeEntity, $imageFiles)
    {
        if (count($imageFiles) > 0) {
            $content = new Content();
            $content->tree_id = $treeEntity->id;
            $content->space = 'center';
            $content->type = 'gallery';
            $content->title = null;
            $content->params = 'a:4:{s:6:"col_xs";s:1:"6";s:6:"col_sm";s:1:"6";s:6:"col_md";s:1:"6";s:6:"col_lg";s:1:"2";}';
            $content->is_active = 1;
            $content->position = 1;
            $content->save();
            //
            foreach ($imageFiles as $key => $image) {

                $content->files()->attach(
                    $image->id,
                    [
                        'position' => $key,
                        'title' => null,
                        'link_title' => null,
                        'link_url' => null,
                    ]
                );

            }
            return $content;
        } else {
            return null;
        }
    }

    private function createNewsCover($newsEntity, $imageFile)
    {
        $newsEntity->file_id = $imageFile->id;
        $newsEntity->save();
    }

    private function createTextContent($newsEntity, $treeEntity)
    {
        $content = new Content();
        $content->tree_id = $treeEntity->id;
        $content->space = 'center';
        $content->type = 'html';
        $content->title = null;
        $content->content = $newsEntity->content;
        $content->params = 'a:0:{}';
        $content->is_active = 1;
        $content->position = 1;
        $content->save();
        return $content;
    }

    public function getFBPost($post_id)
    {
        $url = 'https://graph.facebook.com/'.self::APIV.'/' . $post_id . '/?fields=id,created_time,message,attachments&access_token=' . $this->getToken();
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        $result = curl_exec($ch);
        curl_close($ch);
        $obj = json_decode($result);
        return $obj;
    }

    public function getFBVideo($videoid)
    {
        $url = 'https://graph.facebook.com/'.self::APIV.'/' . $videoid . '/?fields=source&access_token=' . $this->getToken();
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        $result = curl_exec($ch);
        curl_close($ch);
        $obj = json_decode($result);
        return $obj;
    }

    public function getFBImage($imageid)
    {
        $url = 'https://graph.facebook.com/'.self::APIV.'/' . $imageid . '/?fields=images&access_token=' . $this->getToken();
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        $result = curl_exec($ch);
        curl_close($ch);
        $obj = json_decode($result);
        return $obj;
    }


    public function getFBFeed()
    {
        $url = 'https://graph.facebook.com/'.self::APIV.'/' . \Config::get('fb.fanpage_id') . '/feed?fields=id,created_time,message,attachments{media}&access_token=' . $this->getToken();
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_URL, $url);
        $result = curl_exec($ch);
        curl_close($ch);
        $obj = json_decode($result);
        if(isset($obj->error)){
            abort(500,$obj->error->message);
        }
        return $obj;
    }


    public function callback()
    {
        $helper = $this->fb->getRedirectLoginHelper();
        try {
            $accessToken = $helper->getAccessToken();
        } catch (Facebook\Exceptions\FacebookResponseException $e) {
            // When Graph returns an error
            echo 'Graph returned an error: ' . $e->getMessage();
            exit;
        } catch (Facebook\Exceptions\FacebookSDKException $e) {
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
            'default_graph_version' => self::APIV,
            'default_access_token' => $this->getToken(),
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
        //
        $response = $this->fb->get('/me?fields=accounts');
        $body = json_decode($response->getBody());
        foreach ($body->accounts->data as $page) {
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
                'picture' => (isset($model->file) && $model->file->file_name != '' ? route('imagecache', ['side_thumb', $model->file->file_name]) : null),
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
