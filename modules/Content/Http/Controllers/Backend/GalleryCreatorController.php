<?php

namespace Modules\Content\Http\Controllers\Backend;

use App\Http\Controllers\Backend\Controller;
use Modules\Content\Entities\Tree;
use Modules\Content\Entities\Content;
use Modules\Content\Entities\ContentFiles;
use Modules\FileManager\Entities\Dir;
use Modules\FileManager\Entities\File;

/**
 * Class ContentController
 * @package Modules\Content\Http\Controllers
 */
class GalleryCreatorController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function addsubcategories($treeid)
    {
        $check = Content::where('tree_id', $treeid)->where('type', 'subcategories')->first();
        if (!$check) {
            $Content = new Content();
            $Content->tree_id = $treeid;
            $Content->space = 'center';
            $Content->type = 'subcategories';
            $Content->is_active = 1;
            $Content->position = 1;

            $list = [];
            $list['title'] = [];
            $list['file'] = [];
            $list['group_id'] = [];

            $dirs = Tree::where('parent_id', $treeid)->get();
            foreach ($dirs as $dir) {
                $finddir = Dir::where('name', $dir->title)->first();
                if(isset($finddir)) {
                    $findfile = File::where('dir_id', $finddir->id)->first();
                }
                $list['title'][$dir->id] = $dir->name;
                $list['file'][$dir->id] = (isset($findfile->id) ? $findfile->id : null);
                $list['group_id'][$dir->id] = 2;
            }

            $Content->params = $list;
            $Content->save();
        }
    }

    public function addgallery($treeid)
    {
        $dirs = Tree::where('parent_id', $treeid)->get();
        foreach ($dirs as $dir) {
            $check = Content::where('tree_id', $dir->id)->where('type', 'gallery')->first();
            if (!$check) {

                $cid = \DB::table('content_contents')->insertGetId(
                    [
                        'tree_id' => $dir->id,
                        'space' => 'center',
                        'type' => 'gallery',
                        'is_active' => 1,
                        'position' => 1,
                        'created_at' => \Carbon\Carbon::now(),
                        'updated_at' => \Carbon\Carbon::now(),
                        'params' => 'a:5:{s:6:"col_xs";s:1:"4";s:6:"col_sm";s:1:"4";s:6:"col_md";s:1:"4";s:6:"col_lg";s:1:"4";s:8:"group_id";s:1:"2";}'
                    ]
                );
                //
                $finddir = Dir::where('name', $dir->title)->first();
                if ($finddir) {
                    $filelist = File::where('dir_id', $finddir->id)->get();
                    foreach ($filelist as $file) {
                        $pos = 0;
                        $check = ContentFiles::where('content_id', $cid)->where('file_id', $file->id)->first();
                        if (!$check) {
                            $cfid = \DB::table('content_files')->insertGetId(
                                [
                                    'position' => $pos,
                                    'content_id' => $cid,
                                    'file_id' => $file->id,

                                ]
                            );
                            $pos++;
                        }
                    }
                }
            }
        }
    }

    public function create($galleryid, $treeid)
    {
        // do glownej wkladamy liste podstron

        //
        $dirs = Dir::where('parent_id', $galleryid)->get();
        foreach ($dirs as $dir) {
            // tworzymy katalog jesli nie istnieje
            $check = Tree::where('parent_id', $treeid)->where('title', $dir->name)->first();
            if (!$check) {
                $model = new Tree();
                $model->domain_id = 1;
                $model->locale_id = 1;
                $model->title = $dir->name;
                $model->slug = str_slug($dir->name);
                $model->template = 'text_1_col';
                $model->is_active = 1;
                $model->is_visible = 0;
                $model->is_home = 0;
                $model->save();
                if ($parent = Tree::find($treeid)) {
                    $model->appendToNode($parent)->save();
                }
            }


        }
    }

}
