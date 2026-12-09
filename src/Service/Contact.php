<?php

namespace Resend\Service;

use Resend\Contracts\Transporter;
use Resend\Service\Contacts\Import;
use Resend\Service\Contacts\Segment;
use Resend\Service\Contacts\Topic;
use Resend\ValueObjects\Transporter\Payload;

class Contact extends Service
{
    public Import $imports;

    public Segment $segments;

    public Topic $topics;

    /**
     * Create a new contact service instance with the given transport.
     */
    public function __construct(Transporter $transporter)
    {
        $this->imports = new Import($transporter);
        $this->segments = new Segment($transporter);
        $this->topics = new Topic($transporter);

        parent::__construct($transporter);
    }

    /**
     * Retrieve a single contact by ID or email.
     *
     * @see https://resend.com/docs/api-reference/contacts/get-contact
     */
    public function get(string $idOrEmail): \Resend\Contact
    {
        $payload = Payload::get('contacts', $idOrEmail);

        $result = $this->transporter->request($payload);

        return $this->createResource('contacts', $result);
    }

    /**
     * Create a contact.
     *
     * @see https://resend.com/docs/api-reference/contacts/create-contact
     */
    public function create(array $parameters): \Resend\Contact
    {
        $payload = Payload::create('contacts', $parameters);

        $result = $this->transporter->request($payload);

        return $this->createResource('contacts', $result);
    }

    /**
     * List all contacts.
     *
     * @param array{'segment_id'?: string, 'limit'?: int, 'before'?: string, 'after'?: string} $options
     * @return \Resend\Collection<\Resend\Contact>
     *
     * @see https://resend.com/docs/api-reference/contacts/list-contacts
     */
    public function list(array $options = []): \Resend\Collection
    {
        $segmentId = array_key_exists('segment_id', $options) ? $options['segment_id'] : null;

        if ($segmentId) {
            $this->warnListWithoutLimit(__METHOD__, 'segment contacts', $options);
        }

        $payload = $segmentId
            ? Payload::list("segments/{$segmentId}/contacts", $options)
            : Payload::list('contacts', $options);

        $result = $this->transporter->request($payload);

        return $this->createResource('contacts', $result);
    }

    /**
     * Iterate every contact (optionally of a segment), fetching pages of `limit` (default 100) as needed.
     *
     * @param array{'segment_id'?: string, 'limit'?: int} $options
     * @return \Generator<int, \Resend\Contact>
     *
     * @see https://resend.com/docs/api-reference/pagination
     */
    public function listAll(array $options = []): \Generator
    {
        return $this->paginate($this->list(...), $options);
    }

    /**
     * Update a contact by ID or email.
     *
     * @see https://resend.com/docs/api-reference/contacts/update-contacts
     */
    public function update(string $idOrEmail, array $parameters): \Resend\Contact
    {
        $payload = Payload::update('contacts', $idOrEmail, $parameters);

        $result = $this->transporter->request($payload);

        return $this->createResource('contacts', $result);
    }

    /**
     * Remove a contact by ID or email.
     *
     * @see https://resend.com/docs/api-reference/contacts/delete-contact
     */
    public function remove(string $idOrEmail): \Resend\Contact
    {
        $payload = Payload::delete('contacts', $idOrEmail);

        $result = $this->transporter->request($payload);

        return $this->createResource('contacts', $result);
    }
}
