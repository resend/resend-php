<?php

namespace Resend\SecurityChecks;

use Resend\Resource;

/**
 * @property string $object The type of finding: "api_key", "oauth_grant" or "sdk_version".
 * @property string $id The API key ID, the OAuth grant ID, or the SDK and version, like "resend-node@5.1.0".
 * @property string $name The API key name, the app name, or the SDK name and version.
 * @property null|string $latest_version The latest version known when the check ran. Only present on "sdk_version".
 * @property null|array<int, string> $api_key_names Up to 10 API keys that sent requests with that version. Only present on "sdk_version".
 * @property null|int $caller_count The number of API keys, apps and Vercel OIDC identities that sent requests with that version. Only present on "sdk_version".
 */
class Finding extends Resource
{
    //
}
