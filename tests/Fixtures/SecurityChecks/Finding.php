<?php

function securityCheckFindings(): array
{
    return [
        'object' => 'list',
        'has_more' => false,
        'data' => [
            [
                'object' => 'api_key',
                'id' => '4f1c2b9e-0ce1-4ea6-ab68-afcd6dc2e794',
                'name' => 'ci-deploy',
            ],
        ],
    ];
}

function securityCheckSdkVersionFindings(): array
{
    return [
        'object' => 'list',
        'has_more' => false,
        'data' => [
            [
                'object' => 'sdk_version',
                'id' => 'resend-node@5.1.0',
                'name' => 'Node.js SDK 5.1.0',
                'latest_version' => '6.48.0',
                'api_key_names' => ['billing-worker'],
                'caller_count' => 1,
            ],
            [
                'object' => 'sdk_version',
                'id' => 'resend-node@3.2.0',
                'name' => 'Node.js SDK 3.2.0',
                'latest_version' => null,
                'api_key_names' => null,
                'caller_count' => null,
            ],
        ],
    ];
}
