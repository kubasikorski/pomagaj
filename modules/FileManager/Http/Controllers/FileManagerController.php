<?php

namespace Modules\FileManager\Http\Controllers;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;
use Modules\FileManager\Entities\Dir;
use Modules\FileManager\Entities\File;
use Rdev\MmsImage\Image;

/**
 * Class FileManagerController
 * @package Modules\FileManager\Http\Controllers
 */
class FileManagerController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function show()
    {
        return view('filemanager::show');
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function load(Request $request)
    {
        return response()->json($this->_getContent($request->get('dir', null)));
    }

    /**
     * @param Request $request
     * @return Dir
     */
    public function dirStore(Request $request)
    {
        $request->validate([
            'name'   => 'required|max:255',
        ]);

        /** @var Dir $dir */
        $dir = new Dir();
        $dir->name = $request->get('name');
        $dir->save();

        /** @var Dir $parent */
        if ($parent = Dir::find($request->get('parent_id'))) {
            $dir->appendToNode($parent)->save();
        }

        return $dir;
    }

    /**
     * @param Request $request
     * @param int $id
     * @return Dir
     */
    public function dirUpdate(Request $request, $id)
    {
        /** @var Dir $dir */
        $dir = Dir::findOrFail($id);

        $request->validate([
            'name'   => 'required|max:255',
        ]);

        $dir->name = $request->get('name');
        $dir->save();

        return $dir;
    }

    /**
     * @param int $id
     * @return int
     */
    public function dirDestroy($id)
    {
        Dir::findOrFail($id, ['id'])->delete();

        return $id;
    }

    /**
     * @return mixed
     */
    public function dirTree()
    {
        return Dir::withDepth()->get()->toFlatTree();
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Http\JsonResponse|\Symfony\Component\HttpFoundation\Response
     */
    public function fileUpload(Request $request)
    {
        if ($request->hasFile('file') && $request->file('file')->isValid()) {
            $upload = $request->file('file');
            $dir = $request->get('dir', null);

            /** @var File $file */
            $file = new File();
            $file->dir_id = $dir;
            $file->upload($upload, $dir);

            return response()->json($file);
        }

        return response(null, 400);
    }

    /**
     * @param Request $request
     * @param int $id
     * @return array
     */
    public function fileMove(Request $request, $id)
    {
        /** @var Dir $dir */
        $dir = Dir::findOrFail($id);
        $ids = $request->get('list', []);

        File::whereIn('id', $ids)->update([
            'dir_id' => $dir->id,
        ]);

        return $ids;
    }

    /**
     * @param $hash
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    public function fileDownload($hash)
    {
        /** @var File $file */
        $file = File::whereHash($hash)->firstOrFail();

        return response()->download($file->path, $file->original_name);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Http\JsonResponse|\Symfony\Component\HttpFoundation\Response
     */
    public function fileDelete(Request $request)
    {
        $list = $request->get('list');

        if (is_array($list) && empty($list) == false) {
            $response = [];
            foreach ($list as $id) {
                /** @var File $file */
                $file = File::find($id);
                if ($file) {
                    $file->delete();

                    array_push($response, $id);
                }
            }

            return response()->json($response);
        }

        return response(null, 400);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Routing\ResponseFactory|\Illuminate\Http\JsonResponse|\Symfony\Component\HttpFoundation\Response
     */
    public function fileReplace(Request $request)
    {
        /** @var File $file */
        $file = File::find($request->get('id'));

        if ($file && $request->hasFile('file') && $request->file('file')->isValid()) {
            if ($file->replace($request->file('file'))) {
                return response()->json($file);
            }

            return response($this->gt('fm_replace_error'), 409);
        }

        return response(null, 400);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Routing\ResponseFactory|File|\Symfony\Component\HttpFoundation\Response
     */
    public function fileCrop(Request $request)
    {
        /** @var array $params */
        $params = $request->all();

        /** @var File $file */
        if ($file = File::whereIsImage(true)->findOrFail($params['id'])) {
            $multiplier = $file->image_width / $params['ow'];

            $crop_file_name = $file->base_name.'_crop.'.$file->extension;

            /** @var File $crop */
            $crop = new File();
            $crop->setFileName($crop_file_name);
            $crop->original_name = $crop_file_name;
            $crop->mime_type = $file->mime_type;
            $crop->is_image = $file->is_image;
            $crop->title = $crop_file_name;
            $crop->dir_id = $file->dir_id;

            /** @var Image $image */
            $image = new Image();
            $image
                ->open($file->path)
                ->fmCrop(
                    (int) ($params['x'] * $multiplier),
                    (int) ($params['y'] * $multiplier),
                    (int) ($params['w'] * $multiplier),
                    (int) ($params['h'] * $multiplier)
                )
                ->save($crop->path);

            $crop->size = filesize($crop->path);
            $crop->save();

            return $crop;
        }

        return response(null, 400);
    }

    /**
     * @param null|int $dir_id
     * @return array
     */
    private function _getContent($dir_id = null)
    {
        $content = [];

        /** @var Dir $dir */
        $dir = Dir::find($dir_id);

        $content['dir'] = $dir;
        $content['dirs'] = $dir ? $dir->descendants()->get(['id', 'name']) : Dir::whereNull('parent_id')->get(['id', 'name']);
        $content['breadcrumbs'] = $dir ? $dir->ancestors()->get() : [];

        $content['files'] = File::where(function ($query) use ($dir) {
            if ($dir) {
                $query->where('dir_id', $dir->id);
            } else {
                $query->whereNull('dir_id');
            }
        })->latest()->get();

        return $content;
    }
}
