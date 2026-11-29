<?php

declare(strict_types=1);

/*
 * Copyright (c) 2025 Oleksandr Tishchenko / Marketing America Corp
 */

namespace App\Locating\Handler\Batch\Location;

use App\Locating\HandlerInterface\Batch\Location\AddressBatchMessageHandlerInterface;
use App\Locating\MessageInterface\Batch\Location\AddressBatchMessageInterface;
use App\Locating\Model\Location\AddressInput;
use App\Locating\ServiceInterface\Address\Location\AddressPipelineInterface;
use App\Locating\ServiceInterface\Batch\Location\AddressBatchItemCompletionInterface;
use App\Locating\ServiceInterface\Batch\Location\AddressBatchJobProgressWriterInterface;
use App\Locating\ServiceInterface\Batch\Location\AddressBatchResultWriterInterface;

final class AddressBatchMessageHandler implements AddressBatchMessageHandlerInterface
{
    public function __construct(
        private readonly AddressPipelineInterface $pipeline,
        private readonly AddressBatchJobProgressWriterInterface $jobProgressWriter,
        private readonly AddressBatchResultWriterInterface $resultWriter,
    ) {
    }

    public function __invoke(AddressBatchMessageInterface $message): void
    {
        $payload = $message->payload();
        if (array_key_exists('_batchItemIndex', $payload)
            && $this->jobProgressWriter === $this->resultWriter
            && $this->jobProgressWriter instanceof AddressBatchItemCompletionInterface) {
            $index = $payload['_batchItemIndex'];
            if (!is_int($index) || !$this->jobProgressWriter->canProcessItem($message->jobId(), $index)) {
                return;
            }

            unset($payload['_batchItemIndex']);
            $result = $this->pipeline->process(AddressInput::fromArray($payload));
            $this->jobProgressWriter->completeItem($message->jobId(), $index, $result);

            return;
        }

        if (!$this->jobProgressWriter->markRun($message->jobId())) {
            return;
        }

        $input = AddressInput::fromArray($message->payload());
        $result = $this->pipeline->process($input);

        $this->resultWriter->appendPipelineResult($message->jobId(), $result);
        $this->jobProgressWriter->incrementProcessed($message->jobId());
    }
}
