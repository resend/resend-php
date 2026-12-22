<?php

namespace Resend\Service;

use Resend\Contracts\Transporter;
use Resend\Service\SecurityChecks\Finding;
use Resend\ValueObjects\Transporter\Payload;

class SecurityCheck extends Service
{
    public Finding $findings;

    /**
     * Create a new security check service instance with the given transport.
     */
    public function __construct(Transporter $transporter)
    {
        $this->findings = new Finding($transporter);

        parent::__construct($transporter);
    }

    /**
     * List every security check, with the result of its latest run.
     *
     * @return \Resend\Collection<\Resend\SecurityCheck>
     *
     * @see https://resend.com/docs/api-reference/security-checks/list-security-checks
     */
    public function list(): \Resend\Collection
    {
        $payload = Payload::list('security-checks');

        $result = $this->transporter->request($payload);

        return $this->createResource('security-checks', $result);
    }

    /**
     * Retrieve a single security check by ID, like "api_keys.recently_used".
     *
     * @see https://resend.com/docs/api-reference/security-checks/retrieve-security-check
     */
    public function get(string $id): \Resend\SecurityCheck
    {
        $payload = Payload::get('security-checks', rawurlencode($id));

        $result = $this->transporter->request($payload);

        return $this->createResource('security-checks', $result);
    }

    /**
     * Request a new run of every security check.
     *
     * @see https://resend.com/docs/api-reference/security-checks/run-security-checks
     */
    public function recheck(): \Resend\Resource
    {
        $payload = Payload::create('security-checks/recheck', []);

        $result = $this->transporter->request($payload);

        return $this->createResource('security-check-rechecks', $result);
    }
}
