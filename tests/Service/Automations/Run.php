<?php

use Resend\Automations\Run;
use Resend\Collection;

it('can get a automation run by id', function () {
    $client = mockClient('GET', 'automations/c9b16d4f-ba6c-4e2e-b044-6bf4404e57fd/runs/a1b2c3d4-e5f6-7890-abcd-ef1234567890', [], [], automationRun());

    $result = $client->automations->runs->get('c9b16d4f-ba6c-4e2e-b044-6bf4404e57fd', 'a1b2c3d4-e5f6-7890-abcd-ef1234567890');

    expect($result)->toBeInstanceOf(Run::class)
        ->id->toBe('a1b2c3d4-e5f6-7890-abcd-ef1234567890');
});

it('can get a automation run skipped by a skip_repeats step', function () {
    $client = mockClient('GET', 'automations/c9b16d4f-ba6c-4e2e-b044-6bf4404e57fd/runs/b2c3d4e5-f6a7-8901-bcde-f12345678901', [], [], skippedAutomationRun());

    $result = $client->automations->runs->get('c9b16d4f-ba6c-4e2e-b044-6bf4404e57fd', 'b2c3d4e5-f6a7-8901-bcde-f12345678901');

    expect($result)->toBeInstanceOf(Run::class)
        ->status->toBe('skipped');

    expect($result->steps[1])
        ->type->toBe('skip_repeats')
        ->status->toBe('skipped')
        ->output->toBe([
            'skipped' => true,
            'reason' => 'skip_repeats',
            'blocking_run_id' => 'a1b2c3d4-e5f6-7890-abcd-ef1234567890',
            'contact_id' => 'e169aa45-1ecf-4183-9955-b1499d5701d3',
        ]);
});

it('can get a list automation runs', function () {
    $client = mockClient('GET', 'automations/c9b16d4f-ba6c-4e2e-b044-6bf4404e57fd/runs', [], [], automationRuns());

    $result = $client->automations->runs->list('c9b16d4f-ba6c-4e2e-b044-6bf4404e57fd');

    expect($result)->toBeInstanceOf(Collection::class)
        ->data->toBeArray();
});
