<?php

namespace App\Observers;

use App\Models\ProjectCategory;
use Illuminate\Support\Facades\Log;

class ProjectCategoryObserver
{
    public function deleting(ProjectCategory $category)
    {
        $category->projects->each(function ($project) {
            $project->delete();
        });
    }
}
