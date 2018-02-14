<?php

namespace Modules\CRM\Http\Controllers\Backend;

use App\Http\Controllers\Backend\Controller;
use Illuminate\Http\Request;
use Modules\CRM\Entities\Kids;
use Modules\CRM\Entities\KidsDocuments;

/**
 * Class UserController.
 * @package App\Http\Controllers\Backend\Admin
 */
class KidsDocumentsController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */

    public function store(Request $request, $kidId)
    {
        $this->grant('crm-kids-create');
        /** @var \Illuminate\Validation\Validator $validator */
        $request->validate([
            'document_file' => 'required|mimes:pdf,doc,docx,xls,jpg,jpeg,png',
            'document_name' => 'required',
        ]);
        /** @var Kids $model */
        $model = new KidsDocuments();
        $model->fill(array_merge($request->all(), [
            'kid_id' => $kidId
        ]))->save();
        $path = $request->document_file->path();
        $oriname = $request->document_file->getClientOriginalName();
        $oriname = str_replace('.' . $request->document_file->extension(), '', $oriname);
        $filename = str_slug($oriname) . '.' . $request->document_file->extension();
        $path = $request->document_file->storeAs('kids-documents/' . $kidId, $filename);
        $model->document_file = $filename;
        $model->save();
        alert('Wpis został utworzony!', 'success');
        return redirect(route('backend.crm.kids.edit', $kidId));
    }

    public function download($id)
    {
        $kd = KidsDocuments::findOrFail($id);
        return response()->download(storage_path() . '/app/kids-documents/' . $kd->kid_id . '/' . $kd->document_file);
    }

    public function destroy($kidId, $id)
    {
        $kd = KidsDocuments::findOrFail($id);
        \Storage::delete('kids-documents/' . $kd->kid_id . '/' . $kd->document_file);
        $kd->delete();
        alert('Wpis został usunięty', 'success');
        return redirect(route('backend.crm.kids.edit', $kidId));
    }
}
