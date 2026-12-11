<?php

use Resend\Client;
use Resend\Contact;
use Resend\Contracts\Transporter;
use Resend\Domain;
use Resend\Service\Service;
use Resend\ValueObjects\ApiKey;
use Resend\ValueObjects\Transporter\BaseUri;
use Resend\ValueObjects\Transporter\Headers;
use Resend\ValueObjects\Transporter\Payload;

/**
 * Mock a client whose transporter answers each given path, in order.
 *
 * @param  array<int, array{0: string, 1: array}>  $responses
 */
function mockSequentialClient(array $responses): Client
{
    /** @var Mockery\MockInterface|Transporter $transporter */
    $transporter = Mockery::mock(Transporter::class);

    foreach ($responses as [$path, $response]) {
        $transporter
            ->shouldReceive('request')
            ->once()
            ->ordered()
            ->withArgs(function (Payload $payload) use ($path) {
                $uri = $payload->toRequest(BaseUri::from('api.resend.com'), Headers::withAuthorization(ApiKey::from('foo')))->getUri();
                $pathWithQuery = $uri->getPath() . ($uri->getQuery() !== '' ? '?' . urldecode($uri->getQuery()) : '');

                return $pathWithQuery === "/{$path}";
            })
            ->andReturn($response);
    }

    return new Client($transporter);
}

/**
 * Run the callback and return the E_USER_NOTICE messages it triggered.
 *
 * @return string[]
 */
function captureListNotices(callable $callback): array
{
    $messages = [];

    set_error_handler(function (int $errno, string $message) use (&$messages) {
        $messages[] = $message;

        return true;
    }, E_USER_NOTICE);

    try {
        $callback();
    } finally {
        restore_error_handler();
    }

    return $messages;
}

function listPage(array $ids, bool $hasMore): array
{
    return [
        'object' => 'list',
        'has_more' => $hasMore,
        'data' => array_map(fn (string $id) => ['id' => $id], $ids),
    ];
}

beforeEach(function () {
    Closure::bind(static fn () => Service::$missingLimitWarnings = [], null, Service::class)();
});

dataset('limit-required lists', [
    'api keys' => ['api-keys', fn (Client $client, array $options) => $client->apiKeys->list($options)],
    'audiences' => ['audiences', fn (Client $client, array $options) => $client->audiences->list($options)],
    'broadcasts' => ['broadcasts', fn (Client $client, array $options) => $client->broadcasts->list($options)],
    'domains' => ['domains', fn (Client $client, array $options) => $client->domains->list($options)],
    'segments' => ['segments', fn (Client $client, array $options) => $client->segments->list($options)],
    'segment contacts' => ['segments/seg_123/contacts', fn (Client $client, array $options) => $client->contacts->list(['segment_id' => 'seg_123'] + $options)],
]);

it('warns once when listing without a limit and still sends no limit', function (string $path, Closure $list) {
    $client = mockSequentialClient([[$path, listPage([], false)], [$path, listPage([], false)]]);

    $messages = captureListNotices(function () use ($client, $list) {
        $list($client, []);
        $list($client, []);
    });

    expect($messages)->toHaveCount(1)
        ->and($messages[0])->toContain('without `limit` returns only the first 100 items')
        ->and($messages[0])->toContain('March 9, 2027')
        ->and($messages[0])->toContain('listAll()');
})->with('limit-required lists');

it('does not warn when listing with a limit', function (string $path, Closure $list) {
    $client = mockSequentialClient([["{$path}?limit=10", listPage([], false)]]);

    $messages = captureListNotices(fn () => $list($client, ['limit' => 10]));

    expect($messages)->toBeEmpty();
})->with('limit-required lists');

it('does not warn when listing all contacts without a segment', function () {
    $client = mockSequentialClient([['contacts', listPage([], false)]]);

    $messages = captureListNotices(fn () => $client->contacts->list());

    expect($messages)->toBeEmpty();
});

it('walks every page with listAll, passing the last id as after', function () {
    $client = mockSequentialClient([
        ['domains?limit=2', listPage(['d1', 'd2'], true)],
        ['domains?limit=2&after=d2', listPage(['d3', 'd4'], true)],
        ['domains?limit=2&after=d4', listPage(['d5'], false)],
    ]);

    $items = [];
    $messages = captureListNotices(function () use ($client, &$items) {
        foreach ($client->domains->listAll(['limit' => 2]) as $domain) {
            $items[] = $domain;
        }
    });

    expect($items)->toHaveCount(5)
        ->each->toBeInstanceOf(Domain::class)
        ->and(array_map(fn (Domain $domain) => $domain->id, $items))->toBe(['d1', 'd2', 'd3', 'd4', 'd5'])
        ->and($messages)->toBeEmpty();
});

it('stops listAll when has_more is false, defaulting the limit to 100 and keeping filters', function () {
    $client = mockSequentialClient([
        ['segments/seg_123/contacts?limit=100', listPage(['c1', 'c2'], false)],
    ]);

    $items = iterator_to_array($client->contacts->listAll(['segment_id' => 'seg_123', 'after' => 'ignored', 'before' => 'ignored']), false);

    expect($items)->toHaveCount(2)
        ->each->toBeInstanceOf(Contact::class);
});

dataset('auto-pagers', [
    'api keys' => ['api-keys', fn (Client $client) => $client->apiKeys->listAll(['limit' => 1])],
    'audiences' => ['audiences', fn (Client $client) => $client->audiences->listAll(['limit' => 1])],
    'broadcasts' => ['broadcasts', fn (Client $client) => $client->broadcasts->listAll(['limit' => 1])],
    'domains' => ['domains', fn (Client $client) => $client->domains->listAll(['limit' => 1])],
    'segments' => ['segments', fn (Client $client) => $client->segments->listAll(['limit' => 1])],
    'segment contacts' => ['segments/seg_123/contacts', fn (Client $client) => $client->contacts->listAll(['segment_id' => 'seg_123', 'limit' => 1])],
]);

it('walks two pages with listAll for every resource', function (string $path, Closure $listAll) {
    $client = mockSequentialClient([
        ["{$path}?limit=1", listPage(['first'], true)],
        ["{$path}?limit=1&after=first", listPage(['second'], false)],
    ]);

    $ids = [];
    $messages = captureListNotices(function () use ($client, $listAll, &$ids) {
        foreach ($listAll($client) as $item) {
            $ids[] = $item->id;
        }
    });

    expect($ids)->toBe(['first', 'second'])
        ->and($messages)->toBeEmpty();
})->with('auto-pagers');
