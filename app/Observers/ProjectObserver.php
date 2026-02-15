<?php

namespace App\Observers;

use App\Models\Project;
use App\Services\Helpers;
use Illuminate\Support\Facades\Storage;
use Opcodes\LogViewer\Facades\Cache;

class ProjectObserver
{
    /**
     * Handle the Project "created" event.
     */
    public function created(Project $project): void
    {
        Cache::forget('home_projects');
    }

    /**
     * Handle the Project "updated" event.
     */
    public function updated(Project $project): void
    {
        Cache::forget('home_projects');
    }

    /**
     * Handle the Project "deleted" event.
     */
    public function deleted(Project $project): void
    {
        // delete thumbnail image
        if(Storage::disk('public')->exists($project->image))
        {
            Storage::disk('public')->delete($project->image);
        }

        // delete content images
        $images = Helpers::extractImagesFromEditor($project->description);
        foreach ($images as $image) {
            if (Storage::disk('public')->exists($image)) {
                Storage::disk('public')->delete($image);
            }
        }

        Cache::forget('home_projects');
    }

    /**
     * Handle the Project "restored" event.
     */
    public function restored(Project $project): void
    {
        //
    }

    /**
     * Handle the Project "force deleted" event.
     */
    public function forceDeleted(Project $project): void
    {
        //
    }
}
