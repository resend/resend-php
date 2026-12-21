<?php

use Resend\Collection;
use Resend\Contact;
use Resend\Contacts\Topic;

it('can get a list of topic resources for a contact by ID', function () {
    $client = mockClient('GET', 'contacts/e169aa45-1ecf-4183-9955-b1499d5701d3/topics', [], [], contactTopics());

    $result = $client->contacts->topics->get('e169aa45-1ecf-4183-9955-b1499d5701d3');

    expect($result)->toBeInstanceOf(Collection::class)
        ->data->toBeArray();

    expect($result->data[0])->toBeInstanceOf(Topic::class);
});

it('can get a list of topic resources for a contact by email', function () {
    $client = mockClient('GET', 'contacts/steve.wozniak%40gmail.com/topics', [], [], contactTopics());

    $result = $client->contacts->topics->get('steve.wozniak@gmail.com');

    expect($result)->toBeInstanceOf(Collection::class)
        ->data->toBeArray();

    expect($result->data[0])->toBeInstanceOf(Topic::class);
});

it('can list topic resources for a contact by ID', function () {
    $client = mockClient('GET', 'contacts/e169aa45-1ecf-4183-9955-b1499d5701d3/topics', [], [], contactTopics());

    $result = $client->contacts->topics->list('e169aa45-1ecf-4183-9955-b1499d5701d3');

    expect($result)->toBeInstanceOf(Collection::class)
        ->data->toBeArray();

    expect($result->data[0])->toBeInstanceOf(Topic::class);
});

it('can list a page of topic resources for a contact', function () {
    $client = mockClient('GET', 'contacts/e169aa45-1ecf-4183-9955-b1499d5701d3/topics?limit=2&after=b6d24b8e-af0b-4c3c-be0c-359bbd97381e', [], [], contactTopics());

    $result = $client->contacts->topics->list('e169aa45-1ecf-4183-9955-b1499d5701d3', [
        'limit' => 2,
        'after' => 'b6d24b8e-af0b-4c3c-be0c-359bbd97381e',
    ]);

    expect($result)->toBeInstanceOf(Collection::class)
        ->data->toBeArray();

    expect($result->data[0])->toBeInstanceOf(Topic::class);
});

it('can list the previous page of topic resources for a contact by email', function () {
    $client = mockClient('GET', 'contacts/steve.wozniak%40gmail.com/topics?limit=2&before=ac7503ac-e027-4aea-94b3-b0acd46f65f9', [], [], contactTopics());

    $result = $client->contacts->topics->list('steve.wozniak@gmail.com', [
        'limit' => 2,
        'before' => 'ac7503ac-e027-4aea-94b3-b0acd46f65f9',
    ]);

    expect($result)->toBeInstanceOf(Collection::class)
        ->data->toBeArray();

    expect($result->data[0])->toBeInstanceOf(Topic::class);
});

it('can update topic resources for a contact by ID', function () {
    $client = mockClient('PATCH', 'contacts/e169aa45-1ecf-4183-9955-b1499d5701d3/topics', [
        [
            'id' => 'b6d24b8e-af0b-4c3c-be0c-359bbd97381e',
            'subscription' => 'opt_out',
        ],
    ], [], contact());

    $result = $client->contacts->topics->update('e169aa45-1ecf-4183-9955-b1499d5701d3', [
        [
            'id' => 'b6d24b8e-af0b-4c3c-be0c-359bbd97381e',
            'subscription' => 'opt_out',
        ],
    ]);

    expect($result)->toBeInstanceOf(Contact::class)
        ->id->toBe('e169aa45-1ecf-4183-9955-b1499d5701d3');
});

it('encodes the contact email when listing topics for a contact', function () {
    $client = mockClient('GET', 'contacts/a%23b%40example.com/topics', [], [], contactTopics());

    $result = $client->contacts->topics->list('a#b@example.com');

    expect($result)->toBeInstanceOf(Collection::class);
});

it('encodes the contact email when updating topics for a contact', function () {
    $client = mockClient('PATCH', 'contacts/user%25domain.com%40gtempaccount.com/topics', [
        [
            'id' => 'b6d24b8e-af0b-4c3c-be0c-359bbd97381e',
            'subscription' => 'opt_out',
        ],
    ], [], contact());

    $result = $client->contacts->topics->update('user%domain.com@gtempaccount.com', [
        [
            'id' => 'b6d24b8e-af0b-4c3c-be0c-359bbd97381e',
            'subscription' => 'opt_out',
        ],
    ]);

    expect($result)->toBeInstanceOf(Contact::class);
});
