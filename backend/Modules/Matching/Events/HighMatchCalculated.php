<?php

declare(strict_types=1);

namespace Modules\Matching\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Modules\Matching\Models\ProjectMatch;

final class HighMatchCalculated
{
    use Dispatchable, SerializesModels;

    public function __construct(public readonly ProjectMatch $match)
    {
    }
}
