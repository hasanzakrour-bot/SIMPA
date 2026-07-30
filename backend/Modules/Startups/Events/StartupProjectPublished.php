<?php

declare(strict_types=1);

namespace Modules\Startups\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Startups\Models\StartupProject;

final class StartupProjectPublished
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(public readonly StartupProject $project)
    {
    }
}
