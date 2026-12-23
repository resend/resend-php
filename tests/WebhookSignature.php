<?php

use Resend\Exceptions\WebhookSignatureVerificationException;
use Resend\WebhookSignature;

beforeEach(function () {
    $this->secret = 'MfKQ9r8GKYqrTwjUPD8ILPZIo2LaLaSw';
    $this->wrongSecret = 'MfKQ9r8GKYqrTwjUPD8ILPZIo2LaLaS';
});

it('returns a true value', function () {
    $webhook = webhookRequest(time());

    $verified = WebhookSignature::verify($webhook['payload'], $webhook['headers'], $this->secret, 300);

    expect($verified)->toBeTrue();
});

it('throws an exception when a required header is missing', function () {
    $webhook = webhookRequest(time());
    $headers = array_slice($webhook['headers'], 2, 1);

    WebhookSignature::verify($webhook['payload'], $headers, $this->secret, 300);
})->throws(WebhookSignatureVerificationException::class);

it('throws an exception for an incorrect signature version', function () {
    $webhook = webhookRequest(time());
    $headers = array_merge($webhook['headers'], [
        'svix-signature' => 'signature',
    ]);

    WebhookSignature::verify($webhook['payload'], $headers, $this->secret, 300);
})->throws(WebhookSignatureVerificationException::class, 'No signatures found matching the expected signature');

it('can remove the whsec_ prefix from the secret before verification', function () {
    $webhook = webhookRequest(time());

    $verified = WebhookSignature::verify($webhook['payload'], $webhook['headers'], 'whsec_' . $this->secret, 300);

    expect($verified)->toBeTrue();
});

it('throws an exception for an incorrect timestamp', function () {
    $webhook = webhookRequest(null);
    $headers = array_merge($webhook['headers'], [
        'svix-timestamp' => 'September',
    ]);

    WebhookSignature::verify($webhook['payload'], $headers, $this->secret, 300);
})->throws(WebhookSignatureVerificationException::class, 'Invalid timestamp');

it('throws an exception for an older timestamp', function () {
    $webhook = webhookRequest(time());

    $headers = array_merge($webhook['headers'], [
        'svix-timestamp' => time() - 400,
    ]);

    WebhookSignature::verify($webhook['payload'], $headers, $this->secret, 300);
})->throws(WebhookSignatureVerificationException::class, 'Message timestamp too old');

it('throws an exception for a newer timestamp', function () {
    $webhook = webhookRequest(time());

    $headers = array_merge($webhook['headers'], [
        'svix-timestamp' => time() + 400,
    ]);

    WebhookSignature::verify($webhook['payload'], $headers, $this->secret, 300);
})->throws(WebhookSignatureVerificationException::class, 'Message timestamp too new');

it('rejects a payload signed with an empty key when the secret has no key', function (string|false $secret) {
    $timestamp = time();
    $payload = '{"type":"email.sent"}';
    $signature = base64_encode(hash_hmac('sha256', "msg_123.{$timestamp}.{$payload}", '', true));
    $headers = [
        'svix-id' => 'msg_123',
        'svix-timestamp' => $timestamp,
        'svix-signature' => "v1,{$signature}",
    ];

    WebhookSignature::verify($payload, $headers, $secret, 300);
})->with([
    'unset environment variable' => [false],
    'empty' => [''],
    'whitespace' => ['   '],
    'prefix only' => ['whsec_'],
    'prefix and whitespace' => ['whsec_   '],
    'invalid characters' => ['whsec_!!!'],
    'padding only' => ['whsec_=='],
])->throws(WebhookSignatureVerificationException::class);

it('rejects a secret with invalid base64 characters', function () {
    $webhook = webhookRequest(time());

    WebhookSignature::verify($webhook['payload'], $webhook['headers'], "whsec_!{$this->secret}", 300);
})->throws(WebhookSignatureVerificationException::class);

it('accepts a valid secret with whitespace around it', function (string $before, string $after) {
    $webhook = webhookRequest(time());

    $verified = WebhookSignature::verify($webhook['payload'], $webhook['headers'], $before . $this->secret . $after, 300);

    expect($verified)->toBeTrue();
})->with([
    'newline after' => ['', "\n"],
    'spaces around' => ['  ', '  '],
    'spaces around, with prefix' => ['  whsec_', "  \r\n"],
]);
