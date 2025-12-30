<?php

namespace Tests\Trait;

trait TestCaseUtility
{
    public function getPaginatedPayloadStructure(): array
    {
        return
            [
                [
                    [
                        'status',
                        'message',
                        'body',
                        'meta_data' => [
                            'pagination' => [
                                'total',
                                'per_page',
                                'current_page',
                                'from',
                                'to',
                            ],
                        ],
                    ],
                ],
            ];
    }

    public function getListPayloadStructure(): array
    {
        return
        [
            [
                [
                    'status',
                    'message',
                    'body',
                ],
            ],
        ];
    }

    public function getInvalidPayloadStructure($errorsStructures = []): array
    {
        return [
            'status',
            'message',
            'errors' => $errorsStructures,
        ];
    }

    public function getNonListPayloadStructure(array $detailApiPayloadStructure): array
    {
        return
            [
                [
                    [
                        'status',
                        'message',
                        'body' => $detailApiPayloadStructure,
                    ],
                ],
            ];
    }
}
