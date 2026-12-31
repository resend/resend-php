<?php

use Resend\Automation;
use Resend\Collection;

it('can get an automation by id', function () {
    $client = mockClient('GET', 'automations/c9b16d4f-ba6c-4e2e-b044-6bf4404e57fd', [], [], automation());

    $result = $client->automations->get('c9b16d4f-ba6c-4e2e-b044-6bf4404e57fd');

    expect($result)->toBeInstanceOf(Automation::class)
        ->id->toBe('c9b16d4f-ba6c-4e2e-b044-6bf4404e57fd');
});

it('can create an automation', function () {
    $client = mockClient('POST', 'automations', [
        'name' => 'Welcome series',
        'status' => 'disabled',
        'steps' => [
            [
                'key' => 'trigger',
                'type' => 'trigger',
                'config' => ['event_name' => 'user.created'],
            ],
        ],
        'connections' => [],
    ], [], automation());

    $result = $client->automations->create([
        'name' => 'Welcome series',
        'status' => 'disabled',
        'steps' => [
            [
                'key' => 'trigger',
                'type' => 'trigger',
                'config' => ['event_name' => 'user.created'],
            ],
        ],
        'connections' => [],
    ]);

    expect($result)->toBeInstanceOf(Automation::class)
        ->id->toBe('c9b16d4f-ba6c-4e2e-b044-6bf4404e57fd');
});

it('can get an automation with a skip_repeats step', function () {
    $client = mockClient('GET', 'automations/c9b16d4f-ba6c-4e2e-b044-6bf4404e57fd', [], [], automation());

    $result = $client->automations->get('c9b16d4f-ba6c-4e2e-b044-6bf4404e57fd');

    expect($result->steps[1])->toBe([
        'key' => 'once_per_month',
        'type' => 'skip_repeats',
        'config' => ['skip' => 'for', 'duration' => '30 days'],
    ]);
});

it('can create an automation with skip_repeats steps', function (array $config) {
    $parameters = [
        'name' => 'Welcome',
        'steps' => [
            [
                'key' => 'trigger',
                'type' => 'trigger',
                'config' => ['event_name' => 'user.created'],
            ],
            [
                'key' => 'once',
                'type' => 'skip_repeats',
                'config' => $config,
            ],
            [
                'key' => 'welcome',
                'type' => 'send_email',
                'config' => ['template' => ['id' => 'tmpl_123']],
            ],
        ],
        'connections' => [
            ['from' => 'trigger', 'to' => 'once'],
            ['from' => 'once', 'to' => 'welcome'],
        ],
    ];

    $client = mockClient('POST', 'automations', $parameters, [], automation());

    $result = $client->automations->create($parameters);

    expect($result)->toBeInstanceOf(Automation::class)
        ->id->toBe('c9b16d4f-ba6c-4e2e-b044-6bf4404e57fd');
})->with([
    'always' => [['skip' => 'always']],
    'for a duration' => [['skip' => 'for', 'duration' => '30 days']],
]);

it('can get an automation with a topic_update step', function () {
    $client = mockClient('GET', 'automations/c9b16d4f-ba6c-4e2e-b044-6bf4404e57fd', [], [], automation());

    $result = $client->automations->get('c9b16d4f-ba6c-4e2e-b044-6bf4404e57fd');

    expect($result->steps[8])->toBe([
        'key' => 'update_topic',
        'type' => 'topic_update',
        'config' => [
            'topic_id' => 'b6d24b8e-af0b-4c3c-be0c-359bbd97381e',
            'subscription' => 'opt_in',
        ],
    ]);
});

it('can create an automation with a topic_update step', function (string $subscription) {
    $parameters = [
        'name' => 'Welcome series',
        'steps' => [
            [
                'key' => 'trigger',
                'type' => 'trigger',
                'config' => ['event_name' => 'user.created'],
            ],
            [
                'key' => 'update_topic',
                'type' => 'topic_update',
                'config' => [
                    'topic_id' => 'b6d24b8e-af0b-4c3c-be0c-359bbd97381e',
                    'subscription' => $subscription,
                ],
            ],
        ],
        'connections' => [
            ['from' => 'trigger', 'to' => 'update_topic'],
        ],
    ];

    $client = mockClient('POST', 'automations', $parameters, [], automation());

    $result = $client->automations->create($parameters);

    expect($result)->toBeInstanceOf(Automation::class)
        ->id->toBe('c9b16d4f-ba6c-4e2e-b044-6bf4404e57fd');
})->with([
    'opt in' => ['opt_in'],
    'opt out' => ['opt_out'],
]);

it('can get a list of automations', function () {
    $client = mockClient('GET', 'automations', [], [], automations());

    $result = $client->automations->list();

    expect($result)->toBeInstanceOf(Collection::class)
        ->data->toBeArray();
});

it('can get a list of automations filtered by status', function () {
    $client = mockClient('GET', 'automations?status=enabled', [], [], automations());

    $result = $client->automations->list(['status' => 'enabled']);

    expect($result)->toBeInstanceOf(Collection::class)
        ->data->toBeArray();
});

it('can update an automation', function () {
    $client = mockClient('PATCH', 'automations/c9b16d4f-ba6c-4e2e-b044-6bf4404e57fd', [
        'status' => 'enabled',
    ], [], automation());

    $result = $client->automations->update('c9b16d4f-ba6c-4e2e-b044-6bf4404e57fd', [
        'status' => 'enabled',
    ]);

    expect($result)->toBeInstanceOf(Automation::class)
        ->id->toBe('c9b16d4f-ba6c-4e2e-b044-6bf4404e57fd');
});

it('can remove an automation', function () {
    $client = mockClient('DELETE', 'automations/c9b16d4f-ba6c-4e2e-b044-6bf4404e57fd', [], [], automation());

    $result = $client->automations->remove('c9b16d4f-ba6c-4e2e-b044-6bf4404e57fd');

    expect($result)->toBeInstanceOf(Automation::class)
        ->id->toBe('c9b16d4f-ba6c-4e2e-b044-6bf4404e57fd');
});

it('can duplicate an automation', function () {
    $client = mockClient('POST', 'automations/c9b16d4f-ba6c-4e2e-b044-6bf4404e57fd/duplicate', [], [], [
        'object' => 'automation',
        'id' => 'e169aa45-1ecf-4183-9955-b1499d5701d3',
    ]);

    $result = $client->automations->duplicate('c9b16d4f-ba6c-4e2e-b044-6bf4404e57fd');

    expect($result)->toBeInstanceOf(Automation::class)
        ->id->toBe('e169aa45-1ecf-4183-9955-b1499d5701d3');
});

it('can stop an automation', function () {
    $client = mockClient('POST', 'automations/c9b16d4f-ba6c-4e2e-b044-6bf4404e57fd/stop', [], [], automation());

    $result = $client->automations->stop('c9b16d4f-ba6c-4e2e-b044-6bf4404e57fd');

    expect($result)->toBeInstanceOf(Automation::class)
        ->id->toBe('c9b16d4f-ba6c-4e2e-b044-6bf4404e57fd');
});
