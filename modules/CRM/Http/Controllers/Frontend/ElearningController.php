<?php

namespace Modules\CRM\Http\Controllers\Frontend;

use App\Http\Controllers\Frontend\Controller;
use Illuminate\Http\Request;
use Modules\CRM\Entities\Kids;
use Modules\Content\Entities\Tree;
use Modules\Content\Entities\Content;
use Modules\Content\Http\Controllers\Frontend\TreeController;

/**
 * Class UserController.
 * @package App\Http\Controllers\Backend\Admin
 */
class ElearningController extends Controller
{
    const MAIN_NODE = 745;

    public function index($lang)
    {

        return redirect(route('frontend.parent-area.elearning.getNode', [$lang, self::MAIN_NODE]));
    }

    public function getNode($lang, $nodeId)
    {
        $kid = Kids::where('id', \Auth::user()->kid_id)->first();
        $node = Tree::findOrFail($nodeId);
        if (!$node->hasKidGrants($kid->id)) {
            abort(403);
        }
        $content = TreeController::getContent($node, null);
        return self::display('crm::frontend.parent-area.elearning.node',
            [
                'kid' => $kid,
                'node' => $node,
                'child_nodes' => $node->children()->get(),
                'top' => TreeController::getTop(),
                'content' => $content->center
            ]);
    }
}
