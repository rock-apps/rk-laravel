<?php


namespace Rockapps\RkLaravel\Tests\Api;

use App\Constants\Constant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Helpers\Gerador;
use Rockapps\RkLaravel\HelpersTests\ApiCrudTestTrait;
use Rockapps\RkLaravel\HelpersTests\MigrationTestTrait;
use Rockapps\RkLaravel\Models\Role;
use Rockapps\RkLaravel\Tests\ApiTestCase;

class AuthApiTest extends ApiTestCase
{
    use RefreshDatabase;
    use ApiCrudTestTrait;
    use MigrationTestTrait;

    public function test_user_signup()
    {
        $data = [
            'name' => 'Teste Prestador',
            'email' => 'teste@teste.com',
            'password' => 'teste',
            'mobile' => '21987654321',
        ];
        $this->callStoreByUri(null, 422, "v1/auth/signup/xxxxxxx", $data)
            ->assertJsonFragment(['message' =>'Não é permitido se cadastrar com esse perfil (xxxxxxx)']);

        $role = 'estoque';
        Role::create(['name'=>$role]);
        app()['config']->set('rk-laravel.sign_up.allowed_roles', [$role]);

        $data = [
            'name' => 'Teste Prestador',
            'email' => $this->faker->email,
            'password' => 'teste',
            'mobile' => '21987654321',
        ];
        $this->callStoreByUri(null, 201, "v1/auth/signup/$role", $data)
            ->assertJsonFragment(['email' => $data['email']]);

    }

    public function test_cliente_signup()
    {
        $role = 'estoque';
        Role::create(['name'=>$role]);
        app()['config']->set('rk-laravel.sign_up.allowed_roles', [$role]);

        $data = [
            'name' => 'Teste Cliente',
            'email' => 'teste@teste.com',
            'document' => Gerador::CPF(),
            'birth_date' => '2000-01-01',
            'mobile' => '21987654321',
            'password' => 'teste'
        ];
        $this->callStoreByUri(null, 201, "v1/auth/signup/$role", $data)
            ->assertJsonFragment(['email' => 'teste@teste.com']);

        $data['role'] = $role;
        $this->callStoreByUri(null, 200, "v1/auth/login", $data)
            ->assertJsonFragment(['email' => 'teste@teste.com'])
            ->assertJsonStructure(['status', 'token', 'user']);

    }


    protected function setUp(): void
    {
        parent::setUp();
        $this->setupMigration('/../..');

        (new \RkRoleTableSeeder())->run();
    }

}
