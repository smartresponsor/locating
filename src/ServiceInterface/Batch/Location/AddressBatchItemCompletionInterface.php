<?php

declare(strict_types=1);

namespace App\Locating\ServiceInterface\Batch\Location;

use App\Locating\ModelInterface\Location\AddressPipelineResultInterface;

interface AddressBatchItemCompletionInterface
{
    public function canProcessItem(string $jobId, int $index): bool;

    public function completeItem(string $jobId, int $index, AddressPipelineResultInterface $result): bool;
}
