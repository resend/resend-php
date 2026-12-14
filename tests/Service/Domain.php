<?php

use Resend\Client;
use Resend\Collection;
use Resend\Contracts\Transporter;
use Resend\Domain;
use Resend\Domains\ConnectLink;

it('can get a domain resource', function () {
    $client = mockClient('GET', 'domains/d91cd9bd-1176-453e-8fc1-35364d380206', [], [], domain());

    $result = $client->domains->get('d91cd9bd-1176-453e-8fc1-35364d380206');

    expect($result)->toBeInstanceOf(Domain::class)
        ->id->toBe('d91cd9bd-1176-453e-8fc1-35364d380206');
});

it('exposes the TrackingCAA record when present', function () {
    $client = mockClient('GET', 'domains/d91cd9bd-1176-453e-8fc1-35364d380206', [], [], domain());

    $result = $client->domains->get('d91cd9bd-1176-453e-8fc1-35364d380206');

    $caaRecords = array_values(array_filter(
        $result->records,
        fn (array $record) => $record['record'] === 'TrackingCAA',
    ));

    expect($caaRecords)->toHaveCount(1)
        ->and($caaRecords[0]['record'])->toBe('TrackingCAA')
        ->and($caaRecords[0]['type'])->toBe('CAA')
        ->and($caaRecords[0]['value'])->toBe('0 issue "amazon.com"')
        ->and($caaRecords[0]['ttl'])->toBe('Auto')
        ->and($caaRecords[0]['status'])->toBe('verified');
});

it('can create a domain resource', function () {
    $client = mockClient('POST', 'domains', [
        'name' => 'resend.dev',
    ], [], domain());

    $result = $client->domains->create([
        'name' => 'resend.dev',
    ]);

    expect($result)->toBeInstanceOf(Domain::class)
        ->id->toBe('d91cd9bd-1176-453e-8fc1-35364d380206');
});

it('can get a list of domain resources', function () {
    $client = mockClient('GET', 'domains?limit=10', [], [], domains());

    $result = $client->domains->list(['limit' => 10]);

    expect($result)->toBeInstanceOf(Collection::class)
        ->data->toBeArray();
});

it('can update a domain resource', function () {
    $client = mockClient('PATCH', 'domains/d91cd9bd-1176-453e-8fc1-35364d380206', [
        'open_tracking' => false,
        'click_tracking' => true,
    ], [], domain());

    $result = $client->domains->update('d91cd9bd-1176-453e-8fc1-35364d380206', [
        'open_tracking' => false,
        'click_tracking' => true,
    ]);

    expect($result)->toBeInstanceOf(Domain::class);
});

it('can remove a domain resource', function () {
    $client = mockClient('DELETE', 'domains/d91cd9bd-1176-453e-8fc1-35364d380206', [], [], domain());

    $result = $client->domains->remove('d91cd9bd-1176-453e-8fc1-35364d380206');

    expect($result)->toBeInstanceOf(Domain::class);
});

it('can verify a domain resource', function () {
    $client = mockClient('POST', 'domains/d91cd9bd-1176-453e-8fc1-35364d380206/verify', [], [], [
        'object' => 'domain',
        'id' => 'd91cd9bd-1176-453e-8fc1-35364d380206',
    ]);

    $result = $client->domains->verify('d91cd9bd-1176-453e-8fc1-35364d380206');

    expect($result)->toBeInstanceOf(Domain::class)
        ->id->toBe('d91cd9bd-1176-453e-8fc1-35364d380206');
});

it('can verify a domain resource scoped to the Forge record', function () {
    $client = mockClient('POST', 'domains/d91cd9bd-1176-453e-8fc1-35364d380206/verify', [
        'scope' => ['forge'],
    ], [], [
        'object' => 'domain',
        'id' => 'd91cd9bd-1176-453e-8fc1-35364d380206',
    ]);

    $result = $client->domains->verify('d91cd9bd-1176-453e-8fc1-35364d380206', [
        'scope' => ['forge'],
    ]);

    expect($result)->toBeInstanceOf(Domain::class)
        ->id->toBe('d91cd9bd-1176-453e-8fc1-35364d380206');
});

it('can get the connect link of a domain', function () {
    $client = mockClient('GET', 'domains/d91cd9bd-1176-453e-8fc1-35364d380206/connect-link', [], [], domainConnectLink());

    $result = $client->domains->getConnectLink('d91cd9bd-1176-453e-8fc1-35364d380206');

    expect($result)->toBeInstanceOf(ConnectLink::class)
        ->object->toBe('connect_link')
        ->supported->toBeTrue()
        ->dns_provider->toBe('cloudflare')
        ->links->toBe(domainConnectLink()['links']);
});

it('can get the connect link of a domain whose DNS provider is not supported', function () {
    $client = mockClient('GET', 'domains/d91cd9bd-1176-453e-8fc1-35364d380206/connect-link', [], [], unsupportedDomainConnectLink());

    $result = $client->domains->getConnectLink('d91cd9bd-1176-453e-8fc1-35364d380206');

    expect($result)->toBeInstanceOf(ConnectLink::class)
        ->supported->toBeFalse()
        ->dns_provider->toBeNull()
        ->links->toBeNull();
});

it('can not get the connect link of a domain with an empty ID', function () {
    /** @var Mockery\MockInterface|Transporter $transporter */
    $transporter = Mockery::mock(Transporter::class);
    $client = new Client($transporter);

    $client->domains->getConnectLink('');
})->throws(InvalidArgumentException::class, 'The domain ID must be a non-empty string.');
