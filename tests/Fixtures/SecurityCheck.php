<?php

function securityCheck(array $overrides = []): array
{
    return array_merge([
        'object' => 'security_check',
        'id' => 'sdks.up_to_date',
        'severity' => 'medium',
        'status' => 'failed',
        'title' => 'Resend client versions',
        'description' => 'Some requests use an old Resend SDK or CLI.',
        'criteria' => 'Every SDK and CLI version needs to be current.',
        'dashboard_url' => 'https://resend.com/settings/security',
        'evaluated_at' => '2026-12-10 03:00:00+00',
        'status_changed_at' => '2026-12-03 03:00:00+00',
        'finding_count' => 1,
        'findings' => [
            [
                'object' => 'sdk_version',
                'id' => 'resend-node@3.2.0',
                'name' => 'resend-node 3.2.0',
                'latest_version' => null,
                'api_key_names' => null,
                'caller_count' => null,
            ],
        ],
    ], $overrides);
}

function securityChecks(): array
{
    return [
        'object' => 'list',
        'has_more' => false,
        'data' => [
            securityCheck(),
            securityCheck([
                'id' => 'api_keys.least_privilege',
                'status' => 'unknown',
                'dashboard_url' => null,
                'evaluated_at' => null,
                'status_changed_at' => null,
                'finding_count' => 0,
                'findings' => [],
            ]),
        ],
    ];
}
