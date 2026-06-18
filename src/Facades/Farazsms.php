<?php

// FarazSMS · IranPayamak (فراز اس ام اس · ایران پیامک) — https://farazsms.com

namespace FarazSMS\Laravel\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * FarazSMS · IranPayamak Facade.
 *
 * @method static mixed balance()
 * @method static mixed profile()
 * @method static mixed lines()
 * @method static mixed sendPattern(string $code, string $recipient, array $attributes, string $line = '90008361')
 * @method static mixed sendSimple(string $text, array|string $recipients, string $line = '90008361')
 * @method static mixed sendVariable(...$args)
 * @method static mixed createPattern(array $payload)
 * @method static mixed patterns(array $query = [])
 * @method static mixed inbox(int $page = 1, int $limit = 20)
 * @method static mixed sendRequests(array $query = [])
 * @method static mixed sendRequestItems($id, array $query = [])
 * @method static mixed phonebooks()
 * @method static mixed addContact(array $payload)
 * @method static mixed provinces(array $query = [])
 * @method static mixed numberBanks(array $query = [])
 * @method static mixed request(string $method, string $path, $body = null, array $query = [])
 *
 * @see \FarazSMS\FarazSMS
 */
class Farazsms extends Facade
{
    /**
     * Resolve to the FarazSMS client singleton.
     */
    protected static function getFacadeAccessor(): string
    {
        return \FarazSMS\FarazSMS::class;
    }
}
