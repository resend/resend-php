<?php

namespace Resend\Service\SecurityChecks;

use Resend\Service\Service;
use Resend\ValueObjects\Transporter\Payload;

class Finding extends Service
{
    /**
     * Retrieve the API keys, apps, or client versions that a security check flags.
     *
     * Up to 250 findings. `finding_count` on the check is the full number.
     *
     * @return \Resend\Collection<\Resend\SecurityChecks\Finding>
     *
     * @see https://resend.com/docs/api-reference/security-checks/list-security-check-findings
     */
    public function list(string $securityCheckId): \Resend\Collection
    {
        $securityCheckId = rawurlencode($securityCheckId);
        $payload = Payload::list("security-checks/{$securityCheckId}/findings");

        $result = $this->transporter->request($payload);

        return $this->createResource('security-check-findings', $result);
    }
}
