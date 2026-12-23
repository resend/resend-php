<?php

function securityCheck(array $overrides = []): array
{
    return array_merge([
        'object' => 'security_check',
        'id' => 'sdks.up_to_date',
        'severity' => 'medium',
        'status' => 'failed',
        'name' => 'Resend client versions',
        'description' => 'Some requests use an old Resend SDK or CLI.',
        'criteria' => 'Every SDK and CLI version needs to be current.',
        'dashboard_url' => 'https://resend.com/settings/security',
        'updated_at' => '2026-12-10 03:00:00+00',
        'status_changed_at' => '2026-12-03 03:00:00+00',
        'finding_count' => 1,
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
                'updated_at' => null,
                'status_changed_at' => null,
                'finding_count' => 0,
            ]),
        ],
    ];
}
