<?php

namespace Resend\Service\Contacts;

use Resend\Service\Service;
use Resend\ValueObjects\Transporter\Payload;

class Topic extends Service
{
    /**
     * Retrieve a list of topics subscriptions for a contact.
     *
     * @param array{'limit'?: int, 'before'?: string, 'after'?: string} $options
     * @return \Resend\Collection<\Resend\Contacts\Topic>
     *
     * @see https://resend.com/docs/api-reference/contacts/get-contact-topics
     */
    public function list(string $contactId, array $options = []): \Resend\Collection
    {
        $payload = Payload::list('contacts/' . rawurlencode($contactId) . '/topics', $options);

        $result = $this->transporter->request($payload);

        return $this->createResource('contact-topics', $result);
    }

    /**
     * Retrieve a list of topics subscriptions for a contact.
     *
     * @return \Resend\Collection<\Resend\Contacts\Topic>
     *
     * @see https://resend.com/docs/api-reference/contacts/get-contact-topics
     */
    public function get(string $contactId): \Resend\Collection
    {
        return $this->list($contactId);
    }

    /**
     * Update topic subscriptions for a contact.
     *
     * @see https://resend.com/docs/api-reference/contacts/update-contact-topics
     */
    public function update(string $contactId, array $parameters): \Resend\Contact
    {
        $payload = Payload::update('contacts', rawurlencode($contactId) . '/topics', $parameters);

        $result = $this->transporter->request($payload);

        return $this->createResource('contacts', $result);
    }
}
