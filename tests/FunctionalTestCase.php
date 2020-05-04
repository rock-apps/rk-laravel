<?php

namespace App;

use App\Models\Biker;
use App\Models\Customer;
use App\Models\User;
use DatabaseSeeder;
use Faker\Generator;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Throwable;

abstract class TestCase extends BaseTestCase
{
    //use DatabaseMigrations; // NÃO PODE TER MIGRATION AQUI!!!

    /** @var $user_admin User */
    public $user_admin;
    /** @var $user_customer Customer */
    public $user_cliente;
    /** @var $user_biker Biker */
    public $user_biker;

    /** @var $header_admin array */
    public $header_admin;
    /** @var $header_customer array */
    public $header_cliente;
    /** @var $header_biker array */
    public $header_biker;
    /** @var Generator */
    public $faker;

    protected function setUp(): void
    {
        /*
         * NÃO PODE TER NENHUM TIPO DE MIGRATION AQUI!!!
         * Ou fica disparando erro pois a base é zerada no meio do teste
         */
        $this->faker = \Faker\Factory::create();
        parent::setUp();

    }

    public function setUpUsers()
    {
//        if($migrateSeed) {
//        \Artisan::call('migrate');
//        $seeder = new \DatabaseSeeder();
//        $seeder->run();
//        }
        $this->user_admin = \App\Models\User::where('email', 'admin@mobilibike.com.br')->first();
        $this->user_cliente = \App\Models\Customer::where('email', 'cliente@mobilibike.com.br')->first();
        $this->user_biker = \App\Models\Biker::where('email', 'prestador@mobilibike.com.br')->first();

        $this->header_admin = $this->createAuthHeader($this->user_admin);
        $this->header_cliente = $this->createAuthHeader($this->user_cliente);
        $this->header_biker = $this->createAuthHeader($this->user_biker);
    }

    public function setUpDatabaseSeeder()
    {
        \Artisan::call('migrate');
        $seeder = new DatabaseSeeder();
        $seeder->run();
    }

    /**
     * The base URL to use while testing the application.
     *
     * @var string
     */
    protected $baseUrl = 'http://localhost';

    /**
     * Creates the application.
     *
     * @return \Illuminate\Foundation\Application
     */
    public function createApplication()
    {
        $app = require __DIR__ . '/../bootstrap/app.php';

        $app->make(Kernel::class)->bootstrap();

        return $app;
    }


    /**
     * Generate authentication headers
     *
     * @param User $user
     * @param bool $refreshApplication
     * @return array
     */
    public function createAuthHeader($user, $refreshApplication = false)
    {
        $headers = ['Accept' => 'application/json'];

        if (!is_null($user)) {
            $token = \JWTAuth::fromUser($user);
            \JWTAuth::setToken($token);
            $headers['Authorization'] = 'Bearer ' . $token;
        }

        // Strange auth bug, we need to reboot the appilication
        // SEE: https://laracasts.com/discuss/channels/testing/laravel-testig-request-setting-header
        if ($refreshApplication) {
            $this->refreshApplication();
            $this->setUp();
        }
        return $headers;
    }

    protected function comment($var, $break_line = true)
    {
        if ($break_line) {
            fwrite(STDOUT, print_r($var . "\n", TRUE));
        } else {
            fwrite(STDOUT, print_r($var, TRUE));
        }
    }

    /**
     * Return request headers needed to interact with the API.
     *
     * @param null $user
     * @return array array of headers.
     */
    protected function headers($user = null)
    {
        $headers = ['Accept' => 'application/json'];

        if (!is_null($user)) {
            $token = \JWTAuth::fromUser($user);
            \JWTAuth::setToken($token);
            $headers['Authorization'] = 'Bearer ' . $token;
        }

        return $headers;
    }
    public function jsonUser($method, $uri, array $data = [], User $user = null)
    {
        $headers = $this->createAuthHeader($user);
        return $this->json($method, $uri, $data, $headers);

    }

    /**
     * @throws Throwable
     */
    public function tearDown(): void
    {
        $this->beforeApplicationDestroyed(function () {
            \DB::disconnect();
        });
        parent::tearDown();
    }
}
