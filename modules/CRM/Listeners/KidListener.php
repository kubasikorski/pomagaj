<?php

namespace Modules\CRM\Listeners;

use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Modules\CRM\Entities\Kids;

class KidListener
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  object $event
     * @return void
     */
    public function updating(Kids $kid)
    {

        if ($kid->isDirty('photo_file') && $kid->photo_file == null) {
            \Storage::delete('kids-photos/' . $kid->id . '/' . $kid->getOriginal('photo_file'));
        }
    }


}
