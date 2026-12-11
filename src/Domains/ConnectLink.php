<?php

namespace Resend\Domains;

use Resend\Resource;

/**
 * @property string $object The type of object. Always `connect_link`.
 * @property bool $supported Whether the DNS provider of the domain supports Domain Connect.
 * @property null|string $dns_provider The name of the DNS provider. Present only when `supported` is true.
 * @property null|array<int, array{purpose: 'mail'|'tracking', url: string}> $links The Domain Connect links that apply the DNS records. Present only when `supported` is true.
 */
class ConnectLink extends Resource
{
    //
}
