<?php

use Resend\Client;
use Resend\Collection;
use Resend\Contracts\Transporter;
use Resend\Exceptions\ErrorException;
use Resend\SecurityChecks\Finding;

it('can get a list of a security check\'s findings', function () {
    $client = mockClient('GET', 'security-checks/api_keys.recently_used/findings', [], [], securityCheckFindings());

    $result = $client->securityChecks->findings->list('api_keys.recently_used');

    expect($result)->toBeInstanceOf(Collection::class)
        ->has_more->toBeFalse()
        ->data->toHaveCount(1);

    expect($result->data[0])->toBeInstanceOf(Finding::class)
        ->object->toBe('api_key')
        ->id->toBe('4f1c2b9e-0ce1-4ea6-ab68-afcd6dc2e794')
        ->name->toBe('ci-deploy');
});

it('can get a list of client version findings', function () {
    $client = mockClient('GET', 'security-checks/sdks.up_to_date/findings', [], [], securityCheckSdkVersionFindings());

    $result = $client->securityChecks->findings->list('sdks.up_to_date');

    expect($result->data[0])->toBeInstanceOf(Finding::class)
        ->object->toBe('sdk_version')
        ->latest_version->toBe('6.48.0')
        ->api_key_names->toBe(['billing-worker'])
        ->caller_count->toBe(1);

    expect($result->data[1])->toBeInstanceOf(Finding::class)
        ->id->toBe('resend-node@3.2.0')
        ->latest_version->toBeNull()
        ->api_key_names->toBeNull()
        ->caller_count->toBeNull();
});

it('encodes reserved characters when getting a security check\'s findings', function () {
    $client = mockClient('GET', 'security-checks/a%2Fb%3Fc/findings', [], [], securityCheckFindings());

    $client->securityChecks->findings->list('a/b?c');
});

it('cannot get the findings of a member check', function () {
    /** @var Mockery\MockInterface|Transporter $transporter */
    $transporter = Mockery::mock(Transporter::class);
    $transporter->shouldReceive('request')->once()->andThrow(new ErrorException([
        'statusCode' => 403,
        'name' => 'validation_error',
        'message' => 'Member findings aren\'t available through the API. View them in the dashboard, at the check\'s dashboard_url.',
    ]));

    $client = new Client($transporter);

    $client->securityChecks->findings->list('members.mfa_enabled');
})->throws(ErrorException::class, 'Member findings aren\'t available through the API.');
