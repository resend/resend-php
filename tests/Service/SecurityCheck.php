<?php

use Resend\Collection;
use Resend\Resource;
use Resend\SecurityCheck;

it('can get a list of security checks', function () {
    $client = mockClient('GET', 'security-checks', [], [], securityChecks());

    $result = $client->securityChecks->list();

    expect($result)->toBeInstanceOf(Collection::class)
        ->data->toHaveCount(2);

    expect($result->data[0])->toBeInstanceOf(SecurityCheck::class)
        ->id->toBe('sdks.up_to_date')
        ->name->toBe('Resend client versions')
        ->updated_at->toBe('2026-12-10 03:00:00+00')
        ->finding_count->toBe(1);

    expect($result->data[1])
        ->status->toBe('unknown')
        ->updated_at->toBeNull();
});

it('can get a security check', function () {
    $client = mockClient('GET', 'security-checks/api_keys.recently_used', [], [], securityCheck(['id' => 'api_keys.recently_used']));

    $result = $client->securityChecks->get('api_keys.recently_used');

    expect($result)->toBeInstanceOf(SecurityCheck::class)
        ->id->toBe('api_keys.recently_used');
});

it('encodes reserved characters when getting a security check', function () {
    $client = mockClient('GET', 'security-checks/a%2Fb%3Fc', [], [], securityCheck());

    $client->securityChecks->get('a/b?c');
});

it('can request a recheck', function () {
    $client = mockClient('POST', 'security-checks/recheck', [], [], ['object' => 'security_check_recheck']);

    $result = $client->securityChecks->recheck();

    expect($result)->toBeInstanceOf(Resource::class)
        ->object->toBe('security_check_recheck');
});
