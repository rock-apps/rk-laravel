<?php

namespace Rockapps\RkLaravel\Console\Commands\Dev;

use Artisan;
use Exception;
use File;
use Illuminate\Console\Command;
use Illuminate\Support\Str;
use Rockapps\RkLaravel\Models\User;

class CreateStructure extends Command
{
    public string $singular = '';
    public string $singular_case = '';
    public string $singular_pt = '';
    public string $plural_pt = '';
    public string $plural = '';
    public string $plural_case = '';
    public string $url = '';
    public string $upper = '';
    public string $react_route = '';
    public string $icon = '';

    protected $signature = 'dev:structure';
    protected $description = 'Create Dev Struture';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     * @throws Exception
     */
    public function handle()
    {
        /** @var User $user */
        $this->singular = $this->ask('Digite o nome no singular. Ex.: post, user_post', 'user_post');
        $this->plural = $this->ask('Digite o nome no plural. Ex.: posts, user_posts', 'user_posts');
        $this->singular_case = $this->ask('Digite o nome no singular com case. Ex.: Post, UserPost', 'UserPost');
        $this->plural_case = $this->ask('Digite o nome no plural com case. Ex.: Post, UserPosts', 'UserPosts');
        $this->singular_pt = $this->ask('Digite o nome em português. Ex.: Postagem, Venda');
        $this->plural_pt = $this->ask('Digite o nome em português no plural. Ex.: Postagens, Vendas');
        $this->url = Str::replaceFirst('_', '-', $this->plural);
        $this->upper = Str::upper($this->singular);
        $this->icon = $this->ask('Digite ícone do objeto com FontAwesome. Ex: home, users', 'cube');
        $this->react_route = $this->ask(
            'Digite o nome da rota utilizada no React. Geralmente no plural. Se ficar em branco será usada a padrão. Ex.: users, user-posts',
            $this->url
        );

        $this->createMigration();
        $this->createModel();
        $this->createModelFilter();
        $this->createModelTransformer();
        $this->createModelFactory();
        $this->createController();
        $this->createTestsUnit();
        $this->createTestsApi();

        return 0;
    }

    public function createMigration()
    {
        $this->line('Criando migration ' . "create_{$this->singular}_table");
        $cmd = "make:migration";
        $this->line('===========================================================');
        $this->line('=                                                         =');
        $this->line('= Caso o comando falhe, execute o composer dumto-autoload =');
        $this->line('=                                                         =');
        $this->line('===========================================================');
        Artisan::call("make:migration create_{$this->plural}_table");
    }

    public function createModel()
    {
        $this->line("Criando model {$this->singular_case}");

        File::makeDirectory(app_path("Models"), 493, 1, 1);
        $file_path = app_path("Models/{$this->singular_case}.php");
        $content =
            '<?php

namespace App\Models;

use EloquentFilter\Filterable;
use Illuminate\Database\Eloquent\SoftDeletes;
use OwenIt\Auditing\Auditable;
use Rockapps\RkLaravel\Models\ModelBase;
use Rockapps\RkLaravel\ModelFilters\\' . $this->singular_case . 'Filter;
use App\Transformers\\' . $this->singular_case . 'Transformer;


class ' . $this->singular_case . ' extends ModelBase implements \OwenIt\Auditing\Contracts\Auditable
{
    use SoftDeletes, Auditable, Filterable;

    public string $transformer = ' . $this->singular_case . 'Transformer::class;

    protected $table = \'' . $this->plural . '\';

    protected $casts = [
        ###### REPLACE-CASTS-START ######
        \'object_id\' => \'int\',
        \'object_id\' => \'boolean\',
        ###### REPLACE-CASTS-END ######
        \'object_id\' => \'decimal:2\',
    ];

    protected $dates = [
        ###### REPLACE-DATES-START ######
        ###### REPLACE-DATES-END ######
    ];

    protected $fillable = [
        ###### REPLACE-FILLABLE-START ######
        \'object_type\',
        ###### REPLACE-FILLABLE-END ######
    ];

    protected $rules = [
        ###### REPLACE-RULES-START ######
        \'title\' => \'nullable|string\',
        ###### REPLACE-RULES-END ######
    ];

    protected $attributes = [
//        \'active\' => true,
    ];

    protected $validationMessages = [
        \'error.save\' => \'Erro ao salvar ' . $this->singular_pt . '.\',
        \'error.not_found\' => \'' . $this->singular_pt . ' não encontrado.\',
    ];

    public function object()
    {
        return $this->morphTo(\'object\');
    }

    public function modelFilter(): ?string
    {
        return $this->provideFilter(' . $this->singular_case . 'Filter::class);
    }
}
';

        return file_put_contents($file_path, $content);
    }

    public function createModelFilter()
    {
        $this->line("Criando model filter {$this->singular_case}");

        File::makeDirectory(app_path("ModelFilters"), 493, 1, 1);
        $file_path = app_path("ModelFilters/{$this->singular_case}Filter.php");
        $content =
            '<?php

namespace App\ModelFilters;

use Rockapps\RkLaravel\ModelFilters\BaseModelFilter;

class ' . $this->singular_case . 'Filter extends BaseModelFilter
{
    protected $blacklist = [];

    public function setup(): self
    {
        return $this;
    }

    ###### REPLACE-FILTERS-START ######
    ###### REPLACE-FILTERS-END ######
}

';

        return file_put_contents($file_path, $content);
    }

    public function createModelTransformer()
    {
        $this->line("Criando model transformer {$this->singular_case}");

        File::makeDirectory(app_path("Transformers"), 493, 1, 1);
        $file_path = app_path("Transformers/{$this->singular_case}Transformer.php");
        $content =
            '<?php

namespace App\Transformers;

use App\Models\\' . $this->singular_case . ';
use Rockapps\RkLaravel\Transformers\TransformerBase;

class ' . $this->singular_case . 'Transformer extends TransformerBase
{
    /**
     * A Fractal transformer.
     *
     * @param ' . $this->singular_case . ' $' . $this->singular . '
     * @return array
     */
    public function transform(' . $this->singular_case . ' $' . $this->singular . '): array
    {
        $return = [

            ###### REPLACE-TRANSFORMER-START ######
            \'id\' => (int)$' . $this->singular . '->id,
            \'prop\' => (string)$' . $this->singular . '->prop,
            \'prop\' => (float)$' . $this->singular . '->prop,
            \'prop\' => (boolean)$' . $this->singular . '->prop,
            \'deleted_at\' => (string)$' . $this->singular . '->deleted_at,
            \'created_at\' => (string)$' . $this->singular . '->created_at,
            \'updated_at\' => (string)$' . $this->singular . '->updated_at,
            ###### REPLACE-TRANSFORMER-END ######
        ];

        return $return;
    }
}

';

        return file_put_contents($file_path, $content);
    }

    public function createModelFactory()
    {
        $this->line("Criando model factory {$this->singular_case}");

        $file_path = database_path("factories/{$this->singular_case}Factory.php");
        $content =
            '<?php

/** @var Factory $factory */

use App\Models\\' . $this->singular_case . ';
use Faker\Generator as Faker;
use Illuminate\Database\Eloquent\Factory;

$factory->define(' . $this->singular_case . '::class, function (Faker $faker) {
    //$status = \App\Models\ConfigOption::whereType(\Rockapps\RkLaravel\Constants\Constants::STATUS_PROJETOS)->inRandomOrder()->firstOrFail();
    return [
        ###### REPLACE-FACTORY-START ######
//        \'consta\' => ' . $this->singular_case . '::CONSTA,
        \'rand\' => $faker->randomElement([0,1]),
        \'bool\' => true,
        \'date\' => now()->hour(8)->minutes(0)->second(0),
        ###### REPLACE-FACTORY-END ######
    ];
});

';

        return file_put_contents($file_path, $content);
    }

    public function createController()
    {
        $this->line("Criando controller {$this->singular_case}");

        File::makeDirectory(app_path("Api/{$this->singular_case}"), 493, 1, 1);
        $file_path = app_path("Api/{$this->singular_case}/{$this->singular_case}Controller.php");

        $content = '<?php

namespace App\Api\\' . $this->singular_case . ';

use App\Models\\' . $this->singular_case . ';
use DB;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Rockapps\RkLaravel\Api\ControllerBase;

/**
 * @group ' . $this->singular_case . '
 *
 * ' . $this->singular_case . ' API Requests
 */
class ' . $this->singular_case . 'Controller extends ControllerBase
{
    /**
     * Get All ' . $this->singular_case . '
     *
     * @param ' . $this->singular_case . 'IndexRequest $request
     * @return JsonResponse
     * @throws ValidationException
     * @transformerCollection \App\Transformers\\' . $this->singular_case . 'Transformer
     */
    public function index(' . $this->singular_case . 'IndexRequest $request): JsonResponse
    {
        $' . $this->plural . ' = ' . $this->singular_case . '::filter($request->all())->get();
        return $this->showAll($' . $this->plural . ');
    }

    /**
     * Create new ' . $this->singular_case . '
     *
     * Create a new ' . $this->singular_case . ' description
     *
     * @param ' . $this->singular_case . 'SaveRequest $request
     * @return JsonResponse
     * @throws Exception
     * @transformer \App\Transformers\\' . $this->singular_case . 'Transformer
     */
    public function store(' . $this->singular_case . 'SaveRequest $request): JsonResponse
    {
        DB::beginTransaction();
        $user = \Auth::getUser();

        $' . $this->singular . ' = new ' . $this->singular_case . '($request->except(\'medias_upload\'));
        $' . $this->singular . '->save();
        $this->addMedias($' . $this->singular . ', $request->get(\'medias_upload\'));
        DB::commit();

        return $this->showOne($' . $this->singular . ', 201);
    }

    /**
     * Get specific ' . $this->singular_case . '
     *
     * @transformer \App\Transformers\\' . $this->singular_case . 'Transformer
     * @queryParam ' . $this->singular_case . ' required The id of the ' . $this->singular_case . '.
     * @param int $id
     * @return JsonResponse
     */
    public function show($id): JsonResponse
    {
        /** @var ' . $this->singular_case . ' $' . $this->singular . ' */
        $' . $this->singular . ' = ' . $this->singular_case . '::filter()->findOrFail($id);
        return $this->showOne($' . $this->singular . ', 200);
    }

    /**
     * Update ' . $this->singular_case . '
     *
     * @transformer \App\Transformers\\' . $this->singular_case . 'Transformer
     * @queryParam ' . $this->singular_case . ' required The id of the ' . $this->singular_case . '.
     * @param ' . $this->singular_case . 'SaveRequest $request
     * @param int $id
     * @return JsonResponse
     * @throws Exception
     */
    public function update(' . $this->singular_case . 'SaveRequest $request, $id): JsonResponse
    {
        DB::beginTransaction();
        /** @var ' . $this->singular_case . ' $' . $this->singular . ' */
        $' . $this->singular . ' = ' . $this->singular_case . '::filter()->findOrFail($id);
        $' . $this->singular . '->fill($request->except(\'medias_upload\'));
        $' . $this->singular . '->save();
        $this->addMedias($' . $this->singular . ', $request->get(\'medias_upload\'));
        DB::commit();

        return $this->showOne($' . $this->singular . ', 200);
    }

    /**
     * Delete ' . $this->singular_case . '
     *
     * @param int $id
     * @queryParam ' . $this->singular_case . ' required The id of the ' . $this->singular_case . '.
     * @return JsonResponse
     * @urlParam ' . $this->singular_case . ' required ' . $this->singular_case . ' ID
     * @throws Exception
     */
    public function destroy($id): JsonResponse
    {
        /** @var ' . $this->singular_case . ' $' . $this->singular . ' */
        $' . $this->singular . ' = ' . $this->singular_case . '::filter()->findOrFail($id);
        $' . $this->singular . '->delete();

        return $this->successDelete();
    }

}
';

        $this->createControllerIndexRequest();
        $this->createControllerSaveRequest();

        return file_put_contents($file_path, $content);
    }

    public function createControllerIndexRequest()
    {
        $this->line("Criando controller index request {$this->singular_case}");

        File::makeDirectory(app_path("Api/{$this->singular_case}"), 493, 1, 1);
        $file_path = app_path("Api/{$this->singular_case}/{$this->singular_case}IndexRequest.php");


        $content = '<?php

namespace App\Api\\' . $this->singular_case . ';

use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\IndexPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;
use App\Constants\Icons;
use App\Constants\RkReactRoutes;
use App\Constants\RkReactRedux;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Table;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Number;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\Button;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;

/**
###### REPLACE-INDEX-REQUEST-ANOTATION-START ######
 * @queryParam name string required
###### REPLACE-INDEX-REQUEST-ANOTATION-END ######
 */
class ' . $this->singular_case . 'IndexRequest extends RequestBase
{
    public function rules(): array
    {
        return [
            ###### REPLACE-INDEX-REQUEST-RULES-START ######
            \'name\' => \'nullable|string\',
            ###### REPLACE-INDEX-REQUEST-RULES-END ######
        ];
    }

    public function getPage(): PageInterface
    {
        return (new IndexPage($this->rules()))
            ->setPageHeader(PageHeader::create("Lista de ' . $this->plural_pt . '","",[],[
                Button::createButtonLink("Novo ' . $this->singular_pt . '", RkReactRoutes::' . $this->upper . ' . "/store", "primary", Icons::' . $this->upper . ')
            ]))
            ->setFormCard(true)
            ->setForm("/' . $this->url . '", [], RkReactRedux::' . $this->upper . ')
            ->addComponents([
                Number::createInputId("id"),
            ])->addTable((new Table())
                ->addColumnLink("Cód.", "id", RkReactRoutes::' . $this->upper . ', "id")
                ->addColumnLink("Nome", "name", RkReactRoutes::' . $this->upper . ', "id")
                ->addColumnDate("Última Atualização", "updated_at", "DD/MM/YY HH:mm")
            );
    }
}
';

        return file_put_contents($file_path, $content);
    }

    public function createControllerSaveRequest()
    {
        $this->line("Criando controller save request {$this->singular_case}");

        File::makeDirectory(app_path("Api/{$this->singular_case}"), 493, 1, 1);
        $file_path = app_path("Api/{$this->singular_case}/{$this->singular_case}SaveRequest.php");

        $content = '<?php

namespace App\Api\\' . $this->singular_case . ';

use Rockapps\RkLaravel\Api\RequestBase;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\FormPage;
use Rockapps\RkLaravel\Helpers\RkReactJs\Pages\PageInterface;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Input;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Date;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Number;
use Rockapps\RkLaravel\Helpers\RkReactJs\Components\FormInput\Switche;

use Rockapps\RkLaravel\Helpers\RkReactJs\Components\Web\PageHeader;
use App\Models\\' . $this->singular_case . ';
use App\Constants\RkReactRedux;
/**
###### REPLACE-SAVE-REQUEST-ANOTATION-START ######
 * @bodyParam name string required
###### REPLACE-SAVE-REQUEST-ANOTATION-END ######
 */
class ' . $this->singular_case . 'SaveRequest extends RequestBase
{
    public function rules(): array
    {
        return [
            ###### REPLACE-SAVE-REQUEST-RULES-START ######
            \'name\' => \'required|string\',
            ###### REPLACE-SAVE-REQUEST-RULES-END ######
        ];
    }

    public function getPage(): PageInterface
    {
        return (new FormPage($this->rules()))
            ->setPageHeader(PageHeader::create("Formulário de ' . $this->plural_pt . '"))
            ->setForm("/' . $this->url . '", ' . $this->singular_case . '::factory([], 1, [], false)->toArray(), RkReactRedux::' . $this->upper . ')
            ->addComponents([
                Input::createString("name", "Nome")->setColsMedium(),
            ]);
    }
}

';

        return file_put_contents($file_path, $content);
    }

    public function createTestsUnit()
    {
        $this->line("Criando tests Unit {$this->singular_case}");

        File::makeDirectory(base_path("tests/Unit"), 493, 1, 1);
        $file_path = base_path("tests/Unit/{$this->singular_case}UnitTest.php");

        $content = '<?php

namespace Tests\Unit;

use App\Models\\' . $this->singular_case . ';
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ' . $this->singular_case . 'UnitTest extends TestCase
{
    use RefreshDatabase;

    public function test' . $this->singular_case . '(): void
    {
        $' . $this->singular . ' = ' . $this->singular_case . '::factory([
            \'registration_id\' => $registration->id,
       ]);

        $this->assertInstanceOf( ' . $this->singular_case . '::class, $' . $this->singular . ');
        $this->assertEquals(Related::class, $' . $this->singular . '->related);
    }

    protected function setUp(): void
    {
        parent::setUp();
        (new \RoleTableSeeder())->run();
        (new \ParameterSeeder())->run();
    }
}

';

        return file_put_contents($file_path, $content);
    }

    public function createTestsApi()
    {
        $this->line("Criando tests API {$this->singular_case}");

        File::makeDirectory(base_path("tests/Api"), 493, 1, 1);
        $file_path = base_path("tests/Api/{$this->singular_case}ApiTest.php");

        $url = Str::replaceFirst('_', '-', $this->plural);

        $content = '<?php

namespace Tests\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\HelpersTests\ApiCrudTestTrait;
use Rockapps\RkLaravel\HelpersTests\MigrationTestTrait;
use App\Models\\' . $this->singular_case . ';
use Rockapps\RkLaravel\Models\Category;
use Rockapps\RkLaravel\Models\Role;
use Tests\ApiTestCase;

class ' . $this->singular_case . 'ApiTest extends ApiTestCase
{
    use RefreshDatabase;
    use ApiCrudTestTrait;
    use MigrationTestTrait;

    public User $admin;
    public User $user;
    public array $model_data = [];

    public function setUp(): void
    {
        parent::setUp();
//        $this->setupMigration("/../..");

        (new \RkRoleTableSeeder())->run();

        $this->admin = User::factory();
        $this->admin->attachRole(Role::findOrFailByName(Constants::ROLE_ADMIN));

        $this->user = User::factory();
        $this->user->attachRole(Role::findOrFailByName(Constants::ROLE_USER));

        $this->model_data =  ' . $this->singular_case . '::factory([
//            "priority_id" => $priority->id,
//            "title" => "Tarefa Teste",
//            "start_at" => now()->startOfDay(),
//            "end_at" => now()->endOfDay(),
//            "archived" => false,
//            "status" => Task::STATUS_A_FAZER,
//            "description" => "Descrição da Atividade",
//            "assignee_id" => $user->id,
//            "category_id" => $category->id,
        ],1,[],false)->toArray();
    }

    public function testAdminCreate' . $this->singular_case . '(): void
    {
        $' . $this->singular . ' = $this->callStoreByUri($this->admin, 201, "/v1/' . $url . '", $this->model_data, false)
            ->decodeResponseJson()[\'data\'];

        $this->assertDatabaseHas(\'media\', [
            \'model_type\' => ' . $this->singular_case . '::class,
            \'model_id\' => $' . $this->singular . '[\'id\']
        ]);

        $this->assertDatabaseHas(\'' . $this->plural . '\', array_merge(
            [\'id\' => $' . $this->singular . '[\'id\']],
            $this->model_data
        ));

    }

    public function testAdminUpdate' . $this->singular_case . '(): void
    {
        /** @var ' . $this->singular_case . ' $' . $this->singular . ' */
        $' . $this->singular . ' = ' . $this->singular_case . '::factory($this->model_data);

        $this->callUpdateByUri($this->admin, 200, \'/v1/' . $url . '/\' . $' . $this->singular . '->id, [
            \'title\' => \'Novo nome\',
            \'active\' => true,
            \'image_upload\' => Constants::LOGO_RK_B64
        ], false)->assertJsonFragment([
            \'id\' => $' . $this->singular . '->id,
            \'title\' => \'Novo nome\',
            \'active\' => true
        ]);

        $this->assertDatabaseHas(\'' . $this->plural . '\', [
            \'id\' => $' . $this->singular . '->id,
            \'title\' => \'Novo nome\',
            \'active\' => true
        ]);
    }

    public function testAdminDestroy' . $this->singular_case . '(): void
    {
        /** @var ' . $this->singular_case . ' $' . $this->singular . ' */
        $' . $this->singular . ' = ' . $this->singular_case . '::factory($this->model_data);

        $this->callDestroyByUri($this->admin, 200, \'/v1/' . $url . '/\' . $' . $this->singular . '->id)
            ->assertJsonFragment([\'message\' => \'ok\']);

        $' . $this->singular . '->refresh();
        $this->assertNotNull($' . $this->singular . '->deleted_at);
    }

    public function testAdminShow' . $this->singular_case . 's(): void
    {
        $' . $this->singular . ' = ' . $this->singular_case . '::factory($this->model_data);

        $this->callIndexByUri($this->admin, 200, \'/v1/' . $url . '/\' . $' . $this->singular . '->id)            ->assertJsonStructure([\'data\' => [
                \'id\',// => (int)' . $this->singular . '->id,
                \'title\',// => (string)' . $this->singular . '->title,
            ]]);
    }

    public function testAdminIndex' . $this->singular_case . 's(): void
    {
        ' . $this->singular_case . '::factory([\'active\' => true, \'title\' => \'Teste\'], 2);
        ' . $this->singular_case . '::factory([\'active\' => false, \'object_type\' => \'MODEL\', \'object_id\' => 1234], 2);

        $this->callIndexByUri($this->admin, 200, \'/v1/' . $url . '\', null, 4);
        $this->callIndexByUri($this->admin, 200, \'/v1/' . $url . '\', [\'active\' => true], 2);
        $this->callIndexByUri($this->admin, 200, \'/v1/' . $url . '\', [\'title\' => \'Teste\'], 2);
        $this->callIndexByUri($this->admin, 200, \'/v1/' . $url . '\', [\'object_type\' => \'MODEL\'], 2);
        $this->callIndexByUri($this->admin, 200, \'/v1/' . $url . '\', [\'object_id\' => 1234], 2);
        $this->callIndexByUri($this->admin, 200, \'/v1/' . $url . '\', [\'title\' => \'Teste\', \'active\' => false], 0);

        $this->callIndexByUri($this->admin, 200, \'v1/' . $url . '\', [\'page\' => 1, \'per_page\' => 2], 2)
            ->assertJsonStructure([\'meta\' => [\'pagination\' => [\'total\', \'count\', \'per_page\', \'current_page\', \'total_pages\']]]);
    }

}


';
        return file_put_contents($file_path, $content);
    }


}
