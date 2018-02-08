<?php

namespace Modules\Content\Listeners;

use Modules\Content\Entities\Tree;
use Modules\FileManager\Jobs\FileDeleteJob;
use Modules\FileManager\Jobs\FileCreateThumbsJob;
use Rdev\MmsUrl\Models\Url;


/**
 * Class TreeObserver
 * @package Modules\Content\Listeners
 */
class TreeObserver
{
    /**
     * @param Tree $tree
     */
    public function creating(Tree $tree)
    {
        $tree->domain_id = session('domain.id', null);
        $tree->locale_id = session('locale.id', null);
    }

    /**
     * @param Tree $tree
     */
    public function saved(Tree $tree)
    {
        if ($tree->isDirty('is_home') && $tree->is_home) {
            self::resetHome($tree);
        }
    }

    /**
     * @param Tree $tree
     */
    private static function resetHome(Tree $tree)
    {
        Tree::domainLocale()->where('id', '!=', $tree->id)->where('is_home', '1')->update([
            'is_home' => false,
        ]);

        Url::where('domain_id', $tree->domain_id)->where('locale_id', $tree->locale_id)->update(['is_home' => false]);

        $tree->url()->update(['is_home' => true]);
    }
}