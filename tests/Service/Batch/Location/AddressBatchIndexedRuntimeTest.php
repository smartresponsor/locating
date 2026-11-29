<?php

declare(strict_types=1);

namespace App\Locating\Tests\Service\Batch\Location;

use App\Locating\Handler\Batch\Location\AddressBatchMessageHandler;
use App\Locating\Message\Batch\Location\AddressBatchMessage;
use App\Locating\Model\Location\AddressBatchJobStatus;
use App\Locating\Model\Location\AddressPipelineResult;
use App\Locating\Model\Location\AddressView;
use App\Locating\Service\Batch\Location\InMemoryAddressBatchRuntimeStore;
use App\Locating\Service\Batch\Location\LocationAddressBatchService;
use App\Locating\ServiceInterface\Address\Location\AddressPipelineInterface;
use App\Locating\ServiceInterface\Batch\Location\AddressBatchMessageDispatcherInterface;
use PHPUnit\Framework\TestCase;

final class AddressBatchIndexedRuntimeTest extends TestCase
{
    public function testEmptyAndTerminalJobs(): void
    {
        $store = new InMemoryAddressBatchRuntimeStore();
        $empty = $store->create('tenant', 0);
        self::assertSame(AddressBatchJobStatus::COMPLETED, $empty->jobStatus());
        self::assertFalse($store->markRun($empty->jobId()));
        self::assertFalse($store->incrementProcessed($empty->jobId()));
        self::assertSame([], $store->resultList($empty->jobId()));
        $this->expectException(\InvalidArgumentException::class);
        $store->create('tenant', -1);
    }

    public function testIndexesAreStableAndReplayCannotAdvanceProgress(): void
    {
        $store = new InMemoryAddressBatchRuntimeStore();
        $messages = [];
        $dispatcher = $this->createMock(AddressBatchMessageDispatcherInterface::class);
        $dispatcher->expects(self::exactly(2))->method('dispatch')->willReturnCallback(
            static function ($message) use (&$messages): void { $messages[] = $message; },
        );
        $service = new LocationAddressBatchService($store, $dispatcher, $store);
        $job = $service->createJob('tenant', [9 => ['raw' => 'same'], 12 => ['raw' => 'same']]);
        self::assertSame(0, $messages[0]->payload()['_batchItemIndex']);
        self::assertSame(1, $messages[1]->payload()['_batchItemIndex']);
        $pipeline = $this->createMock(AddressPipelineInterface::class);
        $pipeline->expects(self::exactly(2))->method('process')->willReturnOnConsecutiveCalls(
            new AddressPipelineResult('verified', new AddressView('second', 'Houston', 'TX', '77001', 'US'), []),
            new AddressPipelineResult('verified', new AddressView('first', 'Houston', 'TX', '77001', 'US'), []),
        );
        $handler = new AddressBatchMessageHandler($pipeline, $store, $store);
        $handler($messages[1]);
        $handler($messages[1]);
        self::assertSame(1, $store->find($job->jobId())?->processedCount());
        $handler(new AddressBatchMessage($job->jobId(), ['_batchItemIndex' => 2]));
        $handler(new AddressBatchMessage($job->jobId(), ['_batchItemIndex' => '0']));
        $handler(new AddressBatchMessage($job->jobId(), ['raw' => 'legacy']));
        $handler($messages[0]);
        $handler($messages[0]);
        self::assertSame(2, $store->find($job->jobId())?->processedCount());
        self::assertSame(AddressBatchJobStatus::COMPLETED, $store->find($job->jobId())?->jobStatus());
        self::assertFalse($store->incrementProcessed($job->jobId()));
        self::assertSame(['first', 'second'], array_column(array_column($store->resultList($job->jobId()), 'address'), 'street'));
    }

    public function testPipelineFailureLeavesItemRetryable(): void
    {
        $store = new InMemoryAddressBatchRuntimeStore();
        $job = $store->create('tenant', 1);
        $pipeline = $this->createMock(AddressPipelineInterface::class);
        $calls = 0;
        $pipeline->expects(self::exactly(2))->method('process')->willReturnCallback(
            static function () use (&$calls): AddressPipelineResult {
                if (++$calls === 1) {
                    throw new \RuntimeException('simulated failure');
                }
                return new AddressPipelineResult('verified', null, []);
            },
        );
        $handler = new AddressBatchMessageHandler($pipeline, $store, $store);
        $message = new AddressBatchMessage($job->jobId(), ['_batchItemIndex' => 0, 'raw' => 'x']);
        try {
            $handler($message);
            self::fail('Expected failure');
        } catch (\RuntimeException $e) {
            self::assertSame('simulated failure', $e->getMessage());
        }
        self::assertSame(0, $store->find($job->jobId())?->processedCount());
        self::assertSame([], $store->resultList($job->jobId()));
        $handler($message);
        self::assertSame(1, $store->find($job->jobId())?->processedCount());
        self::assertCount(1, $store->resultList($job->jobId()));
    }
}
