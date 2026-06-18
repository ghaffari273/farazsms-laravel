<?php

// FarazSMS · IranPayamak (فراز اس ام اس · ایران پیامک) — https://farazsms.com

namespace FarazSMS\Laravel\Notifications;

use FarazSMS\FarazSMS;
use Illuminate\Notifications\Notification;
use RuntimeException;

/**
 * Laravel notification channel for FarazSMS · IranPayamak.
 *
 * Register it implicitly by returning ['farazsms'] from a notification's
 * via() method. The notification must implement a toFarazsms($notifiable)
 * method returning a FarazsmsMessage (preferred), a string (simple text),
 * or an array (raw pattern payload).
 */
class FarazsmsChannel
{
    public function __construct(protected FarazSMS $client)
    {
    }

    /**
     * Send the given notification.
     */
    public function send(mixed $notifiable, Notification $notification): mixed
    {
        // The notification is responsible for describing the message.
        if (! method_exists($notification, 'toFarazsms')) {
            throw new RuntimeException(
                'Notification ' . get_class($notification) . ' must define a toFarazsms() method.'
            );
        }

        $message = $notification->toFarazsms($notifiable);

        // Nothing to send (e.g. the notification opted out for this notifiable).
        if ($message === null) {
            return null;
        }

        $recipient = $this->resolveRecipient($notifiable, $notification);

        if (empty($recipient)) {
            throw new RuntimeException(
                'No FarazSMS recipient could be resolved for the notifiable. '
                . 'Add a routeNotificationForFarazsms() method or a phone/mobile attribute.'
            );
        }

        return $this->dispatch($message, $recipient);
    }

    /**
     * Send the resolved message to the recipient through the client.
     */
    protected function dispatch(mixed $message, string $recipient): mixed
    {
        $defaultLine = (string) (config('farazsms.line_number') ?: '90008361');

        // Preferred: a fluent FarazsmsMessage instance.
        if ($message instanceof FarazsmsMessage) {
            $line = $message->line ?? $defaultLine;

            if ($message->isPattern()) {
                return $this->client->sendPattern(
                    $message->code,
                    $recipient,
                    $message->attributes,
                    $line
                );
            }

            return $this->client->sendSimple($message->text, [$recipient], $line);
        }

        // A raw array is treated as a pattern payload: ['code' => ..., 'attributes' => ..., 'line' => ...].
        if (is_array($message)) {
            $code = $message['code'] ?? null;
            $attributes = $message['attributes'] ?? [];
            $line = $message['line'] ?? $defaultLine;

            if ($code !== null) {
                return $this->client->sendPattern($code, $recipient, $attributes, $line);
            }

            // Fall back to simple text if a "text" key is present.
            if (isset($message['text'])) {
                return $this->client->sendSimple($message['text'], [$recipient], $line);
            }

            throw new RuntimeException('FarazSMS array payload must contain a "code" or "text" key.');
        }

        // A plain string is sent as simple text.
        if (is_string($message)) {
            return $this->client->sendSimple($message, [$recipient], $defaultLine);
        }

        throw new RuntimeException(
            'toFarazsms() must return a FarazsmsMessage, an array, or a string.'
        );
    }

    /**
     * Figure out which phone number to send to.
     *
     * Order of precedence:
     *   1. $notifiable->routeNotificationFor('farazsms', $notification)
     *   2. $notifiable->phone
     *   3. $notifiable->mobile
     */
    protected function resolveRecipient(mixed $notifiable, Notification $notification): ?string
    {
        if (method_exists($notifiable, 'routeNotificationFor')) {
            $route = $notifiable->routeNotificationFor('farazsms', $notification);

            if (! empty($route)) {
                return (string) $route;
            }
        }

        if (isset($notifiable->phone) && ! empty($notifiable->phone)) {
            return (string) $notifiable->phone;
        }

        if (isset($notifiable->mobile) && ! empty($notifiable->mobile)) {
            return (string) $notifiable->mobile;
        }

        return null;
    }
}
