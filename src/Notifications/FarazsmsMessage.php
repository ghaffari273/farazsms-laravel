<?php

// FarazSMS · IranPayamak (فراز اس ام اس · ایران پیامک) — https://farazsms.com

namespace FarazSMS\Laravel\Notifications;

/**
 * A small, fluent message builder returned from a notification's
 * toFarazsms() method. It describes either a pattern (template) message
 * or a plain simple-text message.
 */
class FarazsmsMessage
{
    /** Either "pattern" or "simple". */
    public string $type;

    /** Pattern code (only for pattern messages). */
    public ?string $code = null;

    /** Pattern attributes / placeholder values (only for pattern messages). */
    public array $attributes = [];

    /** Message body (only for simple messages). */
    public ?string $text = null;

    /** Optional sender line override; null means use the configured default. */
    public ?string $line = null;

    protected function __construct(string $type)
    {
        $this->type = $type;
    }

    /**
     * Build a pattern (template) message.
     *
     * @param  string  $code        The registered pattern code.
     * @param  array   $attributes  Placeholder values for the pattern.
     */
    public static function pattern(string $code, array $attributes = []): self
    {
        $message = new self('pattern');
        $message->code = $code;
        $message->attributes = $attributes;

        return $message;
    }

    /**
     * Build a plain simple-text message.
     */
    public static function simple(string $text): self
    {
        $message = new self('simple');
        $message->text = $text;

        return $message;
    }

    /**
     * Override the sender line for this message.
     */
    public function line(string $line): self
    {
        $this->line = $line;

        return $this;
    }

    public function isPattern(): bool
    {
        return $this->type === 'pattern';
    }
}
