<?php

declare(strict_types=1);

namespace App\Locating\Service;

use App\Locating\Model\AddressInput;
use App\Locating\Model\AddressPipelineResult;
use App\Locating\Model\AddressView;
use App\Locating\ServiceInterface\AddressPipelineInterface;
use App\Locating\ServiceInterface\Address\Location\AddressParserInterface;
use App\Locating\Service\Address\Location\AddressParser;

final readonly class AddressPipeline implements AddressPipelineInterface
{
    public function __construct(private AddressParserInterface $parser = new AddressParser())
    {
    }

    public function process(AddressInput $input): AddressPipelineResult
    {
        $address = $this->normalize($this->parse($input));
        $issues = [];
        $addressData = $address->toArray();
        foreach (['street', 'city', 'countryCode'] as $field) {
            if ('' === trim($addressData[$field])) {
                $issues[] = ['field' => $field, 'code' => 'missing', 'message' => sprintf('Field "%s" is required.', $field)];
            }
        }

        $status = [] === $issues
            ? AddressPipelineResult::STATUS_VERIFIED
            : ('' !== trim($address->street()) && '' !== trim($address->city())
                ? AddressPipelineResult::STATUS_PARTIAL
                : AddressPipelineResult::STATUS_REJECTED);

        return new AddressPipelineResult(
            $status,
            AddressPipelineResult::STATUS_REJECTED === $status ? null : $address,
            $issues,
        );
    }

    private function parse(AddressInput $input): AddressView
    {
        return AddressView::fromArray($this->parser->parse(new \App\Locating\Model\Location\AddressInput($input->raw(), $input->data()))->toArray());
    }

    private function normalize(AddressView $address): AddressView
    {
        $data = $address->toArray();
        foreach ($data as $key => $value) {
            $data[$key] = trim((string) preg_replace('/\s+/', ' ', $value));
        }
        $data['countryCode'] = strtoupper($data['countryCode']);

        return AddressView::fromArray($data);
    }
}
