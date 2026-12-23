<?php

function automationRun(): array
{
    return [
        'object' => 'automation_run',
        'id' => 'a1b2c3d4-e5f6-7890-abcd-ef1234567890',
        'status' => 'completed',
        'started_at' => '2025-10-01 12:00:00.000000+00',
        'completed_at' => '2025-10-01 12:05:00.000000+00',
        'created_at' => '2025-10-01 12:00:00.000000+00',
        'steps' => [
            [
                'key' => 'trigger',
                'type' => 'trigger',
                'status' => 'completed',
                'started_at' => '2025-10-01 12:00:00.000000+00',
                'completed_at' => '2025-10-01 12:00:01.000000+00',
                'output' => null,
                'error' => null,
                'created_at' => '2025-10-01 12:00:00.000000+00',
            ],
            [
                'key' => 'once_per_month',
                'type' => 'skip_repeats',
                'status' => 'completed',
                'started_at' => '2025-10-01 12:00:01.000000+00',
                'completed_at' => '2025-10-01 12:00:01.000000+00',
                'output' => null,
                'error' => null,
                'created_at' => '2025-10-01 12:00:01.000000+00',
            ],
            [
                'key' => 'send_welcome',
                'type' => 'send_email',
                'status' => 'completed',
                'started_at' => '2025-10-01 12:00:01.000000+00',
                'completed_at' => '2025-10-01 12:00:02.000000+00',
                'output' => null,
                'error' => null,
                'created_at' => '2025-10-01 12:00:01.000000+00',
            ],
        ],
    ];
}

function skippedAutomationRun(): array
{
    return [
        'object' => 'automation_run',
        'id' => 'b2c3d4e5-f6a7-8901-bcde-f12345678901',
        'status' => 'skipped',
        'started_at' => '2025-10-02 12:00:00.000000+00',
        'completed_at' => '2025-10-02 12:00:01.000000+00',
        'created_at' => '2025-10-02 12:00:00.000000+00',
        'steps' => [
            [
                'key' => 'trigger',
                'type' => 'trigger',
                'status' => 'completed',
                'started_at' => '2025-10-02 12:00:00.000000+00',
                'completed_at' => '2025-10-02 12:00:00.500000+00',
                'output' => null,
                'error' => null,
                'created_at' => '2025-10-02 12:00:00.000000+00',
            ],
            [
                'key' => 'once_per_month',
                'type' => 'skip_repeats',
                'status' => 'skipped',
                'started_at' => '2025-10-02 12:00:00.500000+00',
                'completed_at' => '2025-10-02 12:00:01.000000+00',
                'output' => [
                    'skipped' => true,
                    'reason' => 'skip_repeats',
                    'blocking_run_id' => 'a1b2c3d4-e5f6-7890-abcd-ef1234567890',
                    'contact_id' => 'e169aa45-1ecf-4183-9955-b1499d5701d3',
                ],
                'error' => null,
                'created_at' => '2025-10-02 12:00:00.500000+00',
            ],
        ],
    ];
}

function automationRuns(): array
{
    return [
        'object' => 'list',
        'has_more' => false,
        'data' => [
            [
                'object' => 'automation_run',
                'id' => 'a1b2c3d4-e5f6-7890-abcd-ef1234567890',
                'status' => 'completed',
                'started_at' => '2025-10-01 12:00:00.000000+00',
                'completed_at' => '2025-10-01 12:05:00.000000+00',
                'created_at' => '2025-10-01 12:00:00.000000+00',
            ],
        ],
    ];
}
