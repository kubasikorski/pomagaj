<?php

namespace App\Http\Controllers\Backend;

use Illuminate\Support\Collection;

/**
 * Class HelperController
 * @package App\Http\Controllers\Backend
 */
class HelperController extends Controller
{
    private static $link_types = [
        'content' => 'Treści',
        'offer'   => 'Oferta',
        'product' => 'Produkty',
    ];

    /**
     * @return \Illuminate\Http\JsonResponse
     */
    public function links()
    {
        $result = [];

        if (\Module::has('Content')) {
            $content_tree = \Modules\Content\Entities\Tree::domainLocale()->defaultOrder()->select(['id', 'title', '_lft', '_rgt', 'parent_id'])->withDepth()->get()->toFlatTree();
            $result = array_merge($result, $this->_buildLinksData($content_tree, 'content'));
        }
        if (\Module::has('Offer')) {
            $offer_tree = \Modules\Offer\Entities\Tree::domainLocale()->defaultOrder()->select(['id', 'title', '_lft', '_rgt', 'parent_id'])->withDepth()->get()->toFlatTree();
            $result = array_merge($result, $this->_buildLinksData($offer_tree, 'offer'));
            //
            //$products = \Modules\Offer\Entities\Product::select(DB::raw('id, base_name as title'))->get();
            //$result = array_merge($result, $this->_buildLinksData($products, 'product'));
        }

        return response()->json($result);
    }

    /**
     * @param Collection $tree
     * @param string $type
     * @return array
     */
    protected function _buildLinksData($tree, $type)
    {
        $result = [
            'title' => self::$link_types[$type],
            'menu'  => [],
        ];

        foreach ($tree as $node) {
            $item = [
                'title' => trim(str_repeat('-', $node->depth).' '.$node->title),
                'value' => '/redir-'.$type.'-'.$node->id,
            ];

            array_push($result['menu'], $item);
        }

        return [$result];
    }
}