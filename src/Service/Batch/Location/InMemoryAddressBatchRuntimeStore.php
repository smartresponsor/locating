<?php

declare(strict_types=1);

/*
 * Marketing America Corp. Oleksandr Tishchenko
 * dev@highhopesamerica.com
 */

namespace App\Locating\Service\Batch\Location;

use App\Locating\Model\Location\AddressBatchJob;
use App\Locating\Model\Location\AddressBatchJobStatus;
use App\Locating\ModelInterface\Location\AddressBatchJobInterface;
use App\Locating\ModelInterface\Location\AddressPipelineResultInterface;
use App\Locating\ServiceInterface\Batch\Location\AddressBatchJobProgressWriterInterface;
use App\Locating\ServiceInterface\Batch\Location\AddressBatchItemCompletionInterface;
use App\Locating\ServiceInterface\Batch\Location\AddressBatchJobStoreInterface;
use App\Locating\ServiceInterface\Batch\Location\AddressBatchResultReaderInterface;
use App\Locating\ServiceInterface\Batch\Location\AddressBatchResultWriterInterface;

final class InMemoryAddressBatchRuntimeStore implements AddressBatchJobStoreInterface, AddressBatchJobProgressWriterInterface, AddressBatchResultReaderInterface, AddressBatchResultWriterInterface, AddressBatchItemCompletionInterface
{
    /** @var array<string,array{tenantId:string,status:AddressBatchJobStatus,totalCount:int,processedCount:int,createdAt:\DateTimeImmutable,updatedAt:\DateTimeImmutable}> */
    private array $jobMap = [];

    /** @var array<string,list<array<string,mixed>>> */
    private array $resultMap = [];

    /** @var array<string,array<int,array<string,mixed>>> */
    private array $indexedResults = [];

    public function create(string $tenantId, int $totalCount): AddressBatchJobInterface
    {
        if ($totalCount < 0) {
            throw new \InvalidArgumentException('Batch size must not be negative');
        }

        $jobId = bin2hex(random_bytes(16));
        $now = new \DateTimeImmutable();

        $this->jobMap[$jobId] = [
            'tenantId' => $tenantId,
            'status' => 0 === $totalCount ? AddressBatchJobStatus::COMPLETED : AddressBatchJobStatus::PENDING,
            'totalCount' => $totalCount,
            'processedCount' => 0,
            'createdAt' => $now,
            'updatedAt' => $now,
        ];
        $this->resultMap[$jobId] = [];

        return $this->hydrateJob($jobId);
    }

    public function find(string $jobId): ?AddressBatchJobInterface
    {
        if (!isset($this->jobMap[$jobId])) {
            return null;
        }

        return $this->hydrateJob($jobId);
    }

    public function markRun(string $jobId): bool
    {
        if (!isset($this->jobMap[$jobId])) {
            return false;
        }

        $job = $this->jobMap[$jobId];
        if (isset($this->indexedResults[$jobId]) || in_array($job['status'], [AddressBatchJobStatus::COMPLETED, AddressBatchJobStatus::FAILED], true)) {
            return false;
        }
        if (AddressBatchJobStatus::PENDING === $job['status']) {
            $job['status'] = AddressBatchJobStatus::RUNNING;
            $job['updatedAt'] = new \DateTimeImmutable();
            $this->jobMap[$jobId] = $job;
        }

        return true;
    }

    public function incrementProcessed(string $jobId): bool
    {
        if (!isset($this->jobMap[$jobId])) {
            return false;
        }

        $job = $this->jobMap[$jobId];
        if (isset($this->indexedResults[$jobId]) || $job['processedCount'] >= $job['totalCount'] || AddressBatchJobStatus::FAILED === $job['status']) {
            return false;
        }
        ++$job['processedCount'];
        $job['status'] = $job['processedCount'] >= $job['totalCount']
            ? AddressBatchJobStatus::COMPLETED
            : AddressBatchJobStatus::RUNNING;
        $job['updatedAt'] = new \DateTimeImmutable();
        $this->jobMap[$jobId] = $job;

        return true;
    }

    public function appendPipelineResult(string $jobId, AddressPipelineResultInterface $result): void
    {
        if (!isset($this->jobMap[$jobId]) || count($this->resultMap[$jobId]) >= $this->jobMap[$jobId]['totalCount']) {
            return;
        }
        if (isset($this->indexedResults[$jobId])) {
            throw new \LogicException('Cannot mix indexed and legacy batch completion');
        }

        $this->resultMap[$jobId][] = $result->toArray();
    }

    public function resultList(string $jobId): array
    {
        if (isset($this->indexedResults[$jobId])) {
            $results = $this->indexedResults[$jobId];
            ksort($results, SORT_NUMERIC);

            return array_values($results);
        }

        return $this->resultMap[$jobId] ?? [];
    }

    public function canProcessItem(string $jobId, int $index): bool
    {
        $job = $this->jobMap[$jobId] ?? null;

        return null !== $job && $index >= 0 && $index < $job['totalCount']
            && !in_array($job['status'], [AddressBatchJobStatus::COMPLETED, AddressBatchJobStatus::FAILED], true)
            && !isset($this->indexedResults[$jobId][$index])
            && [] === $this->resultMap[$jobId]
            && $job['processedCount'] === count($this->indexedResults[$jobId] ?? []);
    }

    public function completeItem(string $jobId, int $index, AddressPipelineResultInterface $result): bool
    {
        if (!$this->canProcessItem($jobId, $index)) {
            return false;
        }
        // Serialize before mutating state, so exceptions cannot partially commit.
        $row = $result->toArray();
        if (!$this->canProcessItem($jobId, $index)) {
            return false;
        }
        $job = $this->jobMap[$jobId];
        $this->indexedResults[$jobId][$index] = $row;
        ++$job['processedCount'];
        $job['status'] = $job['processedCount'] === $job['totalCount']
            ? AddressBatchJobStatus::COMPLETED : AddressBatchJobStatus::RUNNING;
        $job['updatedAt'] = new \DateTimeImmutable();
        $this->jobMap[$jobId] = $job;

        return true;
    }

    private function hydrateJob(string $jobId): AddressBatchJobInterface
    {
        $job = $this->jobMap[$jobId];

        return new AddressBatchJob(
            $jobId,
            $job['tenantId'],
            $job['status'],
            $job['totalCount'],
            $job['processedCount'],
            $job['createdAt'],
            $job['updatedAt'],
        );
    }
}
