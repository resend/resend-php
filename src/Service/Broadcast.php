<?php

namespace Resend\Service;

use Resend\Contracts\Transporter;
use Resend\Service\Broadcasts\ClickedLink;
use Resend\ValueObjects\Transporter\Payload;

class Broadcast extends Service
{
    public ClickedLink $clickedLinks;

    /**
     * Create a new broadcast service instance with the given transport.
     */
    public function __construct(Transporter $transporter)
    {
        $this->clickedLinks = new ClickedLink($transporter);

        parent::__construct($transporter);
    }

    /**
     * Retrieve a single broadcast.
     *
     * @see https://resend.com/docs/api-reference/broadcasts/get-broadcast
     */
    public function get(string $id): \Resend\Broadcast
    {
        $payload = Payload::get('broadcasts', $id);

        $result = $this->transporter->request($payload);

        return $this->createResource('broadcasts', $result);
    }

    /**
     * Create a new broadcast to send to your audience.
     *
     * @see https://resend.com/docs/api-reference/broadcasts/create-broadcast
     */
    public function create(array $parameters): \Resend\Broadcast
    {
        $payload = Payload::create('broadcasts', $parameters);

        $result = $this->transporter->request($payload);

        return $this->createResource('broadcasts', $result);
    }

    /**
     * List all domains.
     *
     * @param array{'limit'?: int, 'before'?: string, 'after'?: string} $options
     * @return \Resend\Collection<\Resend\Broadcast>
     *
     * @see https://resend.com/docs/api-reference/broadcasts/list-broadcasts
     */
    public function list(array $options = []): \Resend\Collection
    {
        $this->warnListWithoutLimit(__METHOD__, 'broadcasts', $options);

        $payload = Payload::list('broadcasts', $options);

        $result = $this->transporter->request($payload);

        return $this->createResource('broadcasts', $result);
    }

    /**
     * Iterate every broadcast, fetching pages of `limit` (default 100) as needed.
     *
     * @param array{'limit'?: int} $options
     * @return \Generator<int, \Resend\Broadcast>
     *
     * @see https://resend.com/docs/api-reference/pagination
     */
    public function listAll(array $options = []): \Generator
    {
        return $this->paginate($this->list(...), $options);
    }

    /**
     * Retrieve the recipients of a broadcast for a given event type.
     *
     * @param array{'type': string, 'email'?: string, 'bounce_type'?: string, 'limit'?: int, 'before'?: string, 'after'?: string} $options
     * @return \Resend\Collection<\Resend\Broadcasts\Recipient>
     *
     * @see https://resend.com/docs/api-reference/broadcasts/list-broadcast-recipients
     */
    public function recipients(string $id, array $options): \Resend\Collection
    {
        $payload = Payload::list("broadcasts/{$id}/recipients", $options, ['type', 'email', 'bounce_type']);

        $result = $this->transporter->request($payload);

        return $this->createResource('broadcast-recipients', $result);
    }

    /**
     * Update a broadcast to send to your audience.
     *
     * @see https://resend.com/docs/api-reference/broadcasts/update-broadcast
     */
    public function update(string $id, array $parameters): \Resend\Broadcast
    {
        $payload = Payload::update('broadcasts', $id, $parameters);

        $result = $this->transporter->request($payload);

        return $this->createResource('broadcasts', $result);
    }

    /**
     * Start sending broadcasts to your audience.
     *
     * @see https://resend.com/docs/api-reference/broadcasts/send-broadcast
     */
    public function send(string $broadcastId, array $parameters): \Resend\Broadcast
    {
        $payload = Payload::create("broadcasts/{$broadcastId}/send", $parameters);

        $result = $this->transporter->request($payload);

        return $this->createResource('broadcasts', $result);
    }

    /**
     * Cancel a queued or scheduled broadcast.
     *
     * @see https://resend.com/docs/api-reference/broadcasts/cancel-broadcast
     */
    public function cancel(string $id): \Resend\Broadcast
    {
        $payload = Payload::cancel('broadcasts', $id);

        $result = $this->transporter->request($payload);

        return $this->createResource('broadcasts', $result);
    }

    /**
     * Duplicate a broadcast with the given ID.
     *
     * @see https://resend.com/docs/api-reference/broadcasts/duplicate-broadcast
     */
    public function duplicate(string $id): \Resend\Broadcast
    {
        $payload = Payload::duplicate('broadcasts', $id);

        $result = $this->transporter->request($payload);

        return $this->createResource('broadcasts', $result);
    }

    /**
     * Remove an existing broadcast.
     *
     * @see https://resend.com/docs/api-reference/broadcasts/delete-broadcast
     */
    public function remove(string $id): \Resend\Broadcast
    {
        $payload = Payload::delete('broadcasts', $id);

        $result = $this->transporter->request($payload);

        return $this->createResource('broadcasts', $result);
    }
}
