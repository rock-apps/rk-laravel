<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Models\LogRequest;
use Rockapps\RkLaravel\Tests\UnitTestCase;

class CliUnitTest extends UnitTestCase
{
    use RefreshDatabase;

    /** @test */
    public function LogRequestPurgeTest(): void
    {
        $l = LogRequest::create([
            'body' => 'nullable',
            'curl' => 'nullable',
            'duration' => 200,
            'extra' => 'nullable',
            'headers' => 'nullable',
            'level' => 'nullable',
            'method' => 'nullable',
            'port' => 80,
            'querystring' => 'nullable',
            'request_size' => 200,
            'response_body' => 'nullable',
            'response_code' => 200,
            'response_size' => 200,
            'user_id' => null,
            'url' => 'https://www.com.com',
        ]);
        $l->created_at = now()->subDays(10);
        $l->save();
        $l = LogRequest::create([
            'body' => 'nullable',
            'curl' => 'nullable',
            'duration' => 200,
            'extra' => 'nullable',
            'headers' => 'nullable',
            'level' => 'nullable',
            'method' => 'nullable',
            'port' => 80,
            'querystring' => 'nullable',
            'request_size' => 200,
            'response_body' => 'nullable',
            'response_code' => 200,
            'response_size' => 200,
            'user_id' => null,
            'url' => 'https://www.com.com',
        ]);
        $l->created_at = now()->subDays(9);
        $l->save();
        $l = LogRequest::create([
            'body' => 'nullable',
            'curl' => 'nullable',
            'duration' => 200,
            'extra' => 'nullable',
            'headers' => 'nullable',
            'level' => 'nullable',
            'method' => 'nullable',
            'port' => 80,
            'querystring' => 'nullable',
            'request_size' => 200,
            'response_body' => 'nullable',
            'response_code' => 200,
            'response_size' => 200,
            'user_id' => null,
            'url' => 'https://www.com.com',
        ]);
        $l->created_at = now()->subDays(5);
        $l->save();

        $this->assertEquals(3, LogRequest::count());


        \Artisan::call('log-request:purge', [
            'days' => 7
        ]);

        $this->assertEquals(1, LogRequest::count());
    }

}
