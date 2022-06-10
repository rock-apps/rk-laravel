<?php

namespace Rockapps\RkLaravel\Tests\Unit;

use Rockapps\RkLaravel\Models\MailTemplate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Tests\UnitTestCase;

class MailTemplateUnitTest extends UnitTestCase
{
    use RefreshDatabase;

    public function testMailTemplate():void
    {
        $mail_template = MailTemplate::factory([
//            'registration_id' => $registration->id,
       ]);

        $this->assertInstanceOf( MailTemplate::class, $mail_template);
    }

    protected function setUp(): void
    {
        parent::setUp();
        (new \RkRoleTableSeeder())->run();
    }
}

