<?php

namespace Resend\Service;

use Resend\ApiKey;
use Resend\Audience;
use Resend\Automation;
use Resend\Automations\Run as AutomationRun;
use Resend\Broadcast;
use Resend\Broadcasts\ClickedLink as BroadcastClickedLink;
use Resend\Broadcasts\Recipient as BroadcastRecipient;
use Resend\Collection;
use Resend\Contact;
use Resend\ContactProperty;
use Resend\Contacts\Import as ContactImport;
use Resend\Contacts\Topic as ContactTopic;
use Resend\Contracts\Transporter;
use Resend\Domain;
use Resend\Domains\Claim as DomainClaim;
use Resend\Email;
use Resend\Emails\Attachment;
use Resend\Emails\Receiving;
use Resend\Event;
use Resend\Inbox;
use Resend\Inboxes\Agent as InboxAgent;
use Resend\Inboxes\Draft as InboxDraft;
use Resend\Inboxes\Label as InboxLabel;
use Resend\Inboxes\Thread as InboxThread;
use Resend\Inboxes\Threads\Email as InboxThreadEmail;
use Resend\Log;
use Resend\Metrics;
use Resend\Resource;
use Resend\Segment;
use Resend\Suppression;
use Resend\Template;
use Resend\Topic;
use Resend\Usage;
use Resend\Webhook;
use Resend\Webhooks\Event as WebhookEvent;
use Resend\Webhooks\EventAttempt as WebhookEventAttempt;

abstract class Service
{
    /**
     * @var array<string, \Resend\Resource>
     */
    protected $mapping = [
        'api-keys' => ApiKey::class,
        'attachments' => Attachment::class,
        'audiences' => Audience::class,
        'automation-runs' => AutomationRun::class,
        'automations' => Automation::class,
        'broadcasts' => Broadcast::class,
        'broadcast-clicked-links' => BroadcastClickedLink::class,
        'broadcast-recipients' => BroadcastRecipient::class,
        'contact-imports' => ContactImport::class,
        'contact-properties' => ContactProperty::class,
        'contact-topics' => ContactTopic::class,
        'contacts' => Contact::class,
        'domains' => Domain::class,
        'domain-claims' => DomainClaim::class,
        'emails' => Email::class,
        'emails-metrics' => Metrics::class,
        'events' => Event::class,
        'inbox-agents' => InboxAgent::class,
        'inbox-drafts' => InboxDraft::class,
        'inbox-labels' => InboxLabel::class,
        'inbox-thread-emails' => InboxThreadEmail::class,
        'inbox-threads' => InboxThread::class,
        'inboxes' => Inbox::class,
        'logs' => Log::class,
        'receiving' => Receiving::class,
        'segments' => Segment::class,
        'suppressions' => Suppression::class,
        'templates' => Template::class,
        'topics' => Topic::class,
        'usage' => Usage::class,
        'webhook-event-attempts' => WebhookEventAttempt::class,
        'webhook-events' => WebhookEvent::class,
        'webhooks' => Webhook::class,
    ];

    /**
     * Create a service instance with the given transporter.
     */
    public function __construct(
        protected readonly Transporter $transporter
    ) {
        //
    }

    /**
     * Create a new resource for the given  with the given attributes.
     *
     * By default, whether this returns a single resource or a Collection is
     * auto-detected from the presence of a `data` array in $attributes. Pass
     * $asList explicitly when a resource's own attributes happen to include
     * a `data` key that isn't a list of $resourceType items (e.g. metrics'
     * `data` is a breakdown array, not a list of Metrics resources).
     */
    protected function createResource(string $resourceType, array $attributes, ?bool $asList = null)
    {
        $class = isset($this->mapping[$resourceType]) ? $this->mapping[$resourceType] : Resource::class;

        $isList = $asList ?? (isset($attributes['data']) && is_array($attributes['data']));

        if ($isList) {
            foreach ($attributes['data'] as $key => $value) {
                $attributes['data'][$key] = $class::from($value);
            }

            return Collection::from($attributes);
        } else {
            return $class::from($attributes);
        }
    }

    /**
     * The list methods that already warned about a missing `limit`.
     *
     * @var array<string, true>
     */
    private static array $missingLimitWarnings = [];

    /**
     * Warn once per process per method when a list call has no `limit`.
     */
    protected function warnListWithoutLimit(string $method, string $resource, array $options): void
    {
        if (isset($options['limit']) || isset(self::$missingLimitWarnings[$method])) {
            return;
        }

        self::$missingLimitWarnings[$method] = true;

        trigger_error(
            "From March 9, 2027, calling {$resource} list without `limit` returns only the first 100 items (check `has_more`) instead of every item. Pass `limit` and page with `after`, or use `listAll()` to fetch every item. See https://resend.com/docs/api-reference/pagination",
            E_USER_NOTICE
        );
    }

    /**
     * Iterate every item of a cursor-paginated list endpoint.
     *
     * @param  callable(array): Collection  $list
     * @return \Generator<int, \Resend\Resource>
     */
    protected function paginate(callable $list, array $options): \Generator
    {
        unset($options['before'], $options['after']);
        $options['limit'] ??= 100;

        do {
            $page = $list($options);

            $last = null;
            foreach ($page as $item) {
                yield $item;
                $last = $item;
            }

            $options['after'] = $last?->id;
        } while ($page->has_more && $last !== null);
    }

    /**
     * Send list values as comma-separated strings and booleans as `true` or `false`.
     */
    protected function toQuery(array $options): array
    {
        foreach ($options as $key => $value) {
            if (is_array($value)) {
                $options[$key] = implode(',', $value);
            } elseif (is_bool($value)) {
                $options[$key] = $value ? 'true' : 'false';
            }
        }

        return $options;
    }
}
