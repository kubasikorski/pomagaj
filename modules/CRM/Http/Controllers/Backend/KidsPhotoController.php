<?php

namespace Modules\CRM\Http\Controllers\Backend;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;
use Modules\CRM\Entities\Kids;

/**
 * Class KidsPhotoController.
 * @package App\Http\Controllers\Backend\Admin
 */
class KidsPhotoController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function store(Request $request, $kidId)
    {
        $this->grant('crm-kids-create');
        $model = Kids::findOrFail($kidId);
        /** @var \Illuminate\Validation\Validator $validator */
        $request->validate([
            'photo_file' => 'required|image',
        ]);
        $filename = uniqid() . '_' . $model->id . '.' . $request->photo_file->extension();
        $path = $request->photo_file->storeAs('kids', $filename);
        //
        $model->photo_file = $filename;
        $model->save();
        //
        alert('Zdjęcie zostało zaktualizowane!', 'success');
        return redirect(route('backend.crm.kids.edit', $model->id));
    }

    public function delete($kidId)
    {
        $model = Kids::findOrFail($kidId);
        \Storage::delete('file.jpg');
        //
        $model->photo_file = null;
        $model->save();
        alert('Zdjęcie zostało usunięte!', 'success');
        return redirect(route('backend.crm.kids.edit', $model->id));
    }

}
