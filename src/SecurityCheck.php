<?php

namespace Resend;

/**
 * @property string $object The type of object.
 * @property string $id The security check ID, like "api_keys.recently_used".
 * @property string $severity How much the check counts toward the security score: "high", "medium" or "low".
 * @property string $status The outcome of the latest run: "passed", "failed" or "unknown".
 * @property string $title The check's name.
 * @property string $description What the latest run found.
 * @property string $criteria What the team needs for the check to pass.
 * @property null|string $dashboard_url The dashboard page where the findings can be fixed.
 * @property null|string $evaluated_at Time of the latest run, or null when the check hasn't run yet.
 * @property null|string $status_changed_at Time the status last changed, or null when the check hasn't run yet.
 * @property int $finding_count The total number of findings, which can be larger than the findings array.
 * @property array<int, array{object: string, id: string, name: string, latest_version?: null|string, api_key_names?: null|array<int, string>, caller_count?: null|int}> $findings The things that make the check fail.
 */
class SecurityCheck extends Resource
{
    //
}
