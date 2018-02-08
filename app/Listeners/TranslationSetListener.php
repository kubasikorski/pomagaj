<?php

namespace App\Listeners;

use Spatie\Translatable\Events\TranslationHasBeenSet;

/**
 * Class TranslationSetListener
 * @package App\Listeners
 */
class TranslationSetListener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  TranslationHasBeenSet  $event
     * @return void
     */
    public function handle(TranslationHasBeenSet $event)
    {
        switch (get_class($event->model)) {
            case \Modules\Offer\Entities\Product::class:
                $event->model->translationHasBeenSet($event);
                break;
        }
    }
}