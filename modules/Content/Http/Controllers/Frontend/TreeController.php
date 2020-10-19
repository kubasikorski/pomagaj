<?php

namespace Modules\Content\Http\Controllers\Frontend;

use App\Http\Controllers\Frontend\Controller;
use Modules\Content\Http\Controllers\Frontend\HomeController;
use Modules\Content\Http\Controllers\Frontend\SidebarController;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Modules\Content\Entities\Content;
use Modules\Content\Entities\Tree;
use Modules\Content\Entities\NewsList;
use Modules\Content\Entities\Option;

/**
 * Class TreeController
 * @package Modules\Content\Http\Controllers\Frontend
 */
class TreeController extends Controller
{
    /**
     * @param int $id
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\Http\RedirectResponse|\Illuminate\Routing\Redirector|\Illuminate\View\View|void
     */


    public function render($id, $request, $newsid = null)
    {
        $data = [];
        /** @var Tree $node */
        $node = self::getNode($id);
        if ($node->redirect) {
            return redirect($node->redirect);
        }
        /** @var Collection $breadcrumbs */
        $breadcrumbs = self::getBreadcrumbs($node, $newsid);
        $SidebarController = new SidebarController();
        $ancestor = $node->ancestors->first();
        if(isset($ancestor)) {
            $sidemenu = Tree::where('parent_id', $ancestor->id)->withDepth(2)->defaultOrder()->get()->toTree();
        }else{
            $sidemenu = null;
        }
        return self::display('content::frontend.templates.' . $node->template, [
            'node' => $node,
            'ancestor'=>$ancestor,
            'sidemenu'=>$sidemenu,
            'breadcrumbs' => $breadcrumbs,
            'content' => self::getContent($node, $request),
            'newsid' => $newsid,
            'homecontent' => ($node->is_home == 1 ? self::getHomeContent() : null),
            'sidebar' => $SidebarController->getSidebar(),
            'top' => self::getTop()
        ]);
    }

    public static function getTop()
    {
        return Option::get(['slug', 'value'])->keyBy('slug');
    }

    /**
     * @param int $id
     * @return Tree|\Illuminate\Database\Eloquent\Model
     */
    public static function getNode($id)
    {
        return Tree::defaultOrder()->active()
            ->select([
                'id',
                'is_home',
                'title',
                '_lft',
                '_rgt',
                'parent_id',
                'deleted_at',
                'template',
                'redirect',
            ])
            ->findOrFail($id);
    }

    /**
     * @param Tree $node
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getBreadcrumbs(Tree $node, $newsid = null)
    {
        $breadcrumbs = $node
            ->ancestors()
            ->with([
                'url' => function ($query) {
                    $query->select(['url', 'model_id']);
                },
            ])
            ->get(['id', 'title', 'parent_id', '_lft', '_rgt']);
        $breadcrumbs->push($node);
        if ($newsid != null) {
            $nodex = new \stdClass();
            $nodex->url = new \stdClass();
            $nodex->url->url = $node->url->url . '/' . $newsid;
            $nodex->title = NewsList::where('id', $newsid)->value('title');
            $breadcrumbs->push($nodex);
        }
        return $breadcrumbs;
    }

    public static function getHomeContent()
    {
        $HomeController = new HomeController();
        return $HomeController->getHomeContent();
    }

    /**
     * @param Tree $node
     * @return \stdClass
     */
    public static function getContent(Tree $node, $request)
    {
        $content = new \stdClass();
        $types = config('content.types');
        $template = collect(config('content.templates'))->first(function ($item) use ($node) {
            return $item['slug'] == $node->template;
        });

        if ($template) {
            foreach ($template['spaces'] as $space) {
                $content->{$space['slug']} = $node->contents()
                    ->active()
                    ->where('space', $space['slug'])
                    ->whereIn('type', $space['types'])
                    ->with([
                        'file' => function ($query) {
                            $query->select('id', 'hash', 'file_name', 'title');
                        },
                        'files' => function ($query) {
                            $query->select('id', 'hash', 'file_name', 'size');
                        }
                    ])
                    ->orderBy('position')
                    ->get()
                    ->each(function (Content $item) use ($request) {
                        if ($item->config['render'] == true) {
                            $ns = 'Modules\\Content\\Http\\Controllers\\Types\\' . ucfirst(camel_case($item->type)) . 'Controller';
                            $item->render = $ns::frontendRender($item, $request);
                        }
                    });
            }
        }

        return $content;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getTreeNav()
    {
        return Tree::active()
            ->visible()
            ->defaultOrder()
            ->domainLocale()
            ->with(
                [
                    'url' => function ($query) {
                        $query->select(['url', 'model_id']);
                    },
                ],
                'children.url'
            )
            ->get(['id', 'title', 'parent_id', '_lft', '_rgt', 'is_home'])
            ->toTree();
    }
}