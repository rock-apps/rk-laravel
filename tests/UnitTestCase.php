<?php

namespace Rockapps\RkLaravel\Tests;

use Rockapps\RkLaravel\RkLaravelServiceProvider;

class UnitTestCase extends \Orchestra\Testbench\TestCase
{

    public function getEnvironmentSetUp($app)
    {
        $this->setupConfig($app);
        $this->setupMigration();

    }

    public function setupConfig($app)
    {
        $state_machine = [];
        foreach (glob(__DIR__ . '/../src/Traits/States/*.php') as $file) {
            $class = basename($file, '.php');
            $file = '\\Rockapps\\RkLaravel\\Traits\\States\\' . $class;
            $state_machine[strtolower(str_replace('StateTrait', '', $class))] = $file::$state_machine;
        }
//        $state_machine['payment'] = Payment::$state_machine;
        $app['config']->set('state-machine', $state_machine);
        $app['config']->set('musonza_chat', include(__DIR__ . '/../config/musonza_chat.php'));
        $app['config']->set('filesystems', include(__DIR__ . '/../config/filesystems.php'));
        $app['config']->set('mediable', include(__DIR__ . '/../config/medialibrary.php'));
    }

    public function setupMigration()
    {
        // import the CreatePostsTable class from the migration
        include_once __DIR__ . '/../database/migrations/create_users_table.php.stub';
        include_once __DIR__ . '/../database/migrations/alter_table_users_add_geo.php.stub';
        include_once __DIR__ . '/../database/migrations/alter_table_users_add_pagarme.php.stub';
        include_once __DIR__ . '/../database/migrations/entrust_setup_tables.php.stub';
        include_once __DIR__ . '/../database/migrations/create_state_history_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_user_devices_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_media_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_audits_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_parameters_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_plans_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_categories_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_subscriptions_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_credit_cards_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_bank_accounts_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_bank_transfers_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_payments_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_addresses_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_chat_tables.php.stub';
        include_once __DIR__ . '/../database/migrations/create_favorites_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_comments_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_configurations_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_ratings_table.php.stub';
        include_once __DIR__ . '/../database/migrations/add_reputation_field_on_user_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_gamify_tables.php.stub';
        include_once __DIR__ . '/../database/migrations/create_tag_tables.php.stub';
        include_once __DIR__ . '/../database/migrations/create_media_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_notifications_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_password_resets_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_push_notifications_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_push_messages_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_failed_jobs_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_bank_recipients_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_vouchers_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_user_social_accounts_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_companies_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_orders_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_products_table.php.stub';
        include_once __DIR__ . '/../database/migrations/alter_table_users_add_handcap_education.php.stub';
        include_once __DIR__ . '/../database/migrations/create_orders_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_companies_table.php.stub';
        include_once __DIR__ . '/../database/migrations/alter_table_users_add_pagarme.php.stub';
        include_once __DIR__ . '/../database/migrations/alter_table_customers_add_company.php.stub';
        include_once __DIR__ . '/../database/migrations/alter_table_users_add_geo.php.stub';
        include_once __DIR__ . '/../database/migrations/create_posts_table.php.stub';
        include_once __DIR__ . '/../database/migrations/alter_table_categories_add_parent_category.php.stub';


        // run the up() method of that migration class
        (new \CreateParametersTable)->up();
        (new \CreateStateHistoryTable)->up();
        (new \CreateUsersTable)->up();
        (new \EntrustSetupTables)->up();
        (new \CreateCreditCardsTable)->up();
        (new \CreateBankAccountsTable)->up();
        (new \CreateBankTransfersTable)->up();
        (new \CreateAddressesTable)->up();
        (new \CreatePaymentsTable)->up();
        (new \CreateUserDevicesTable)->up();
        (new \CreateAuditsTable)->up();
        (new \CreatePlansTable)->up();
        (new \CreateCategoriesTable)->up();
        (new \CreateSubscriptionsTable)->up();
        (new \CreateChatTables)->up();
        (new \CreateFavoritesTable)->up();
        (new \CreateCommentsTable)->up();
        (new \CreateConfigurationsTable)->up();
        (new \CreateMediaTable())->up();
        (new \CreateTagTables)->up();
        (new \CreateRatingsTable)->up();
        (new \CreateGamifyTables)->up();
        (new \AddReputationFieldOnUserTable)->up();
        (new \CreateNotificationsTable)->up();
        (new \CreatePushNotificationsTable)->up();
        (new \CreatePushMessagesTable)->up();
        (new \CreateFailedJobsTable)->up();
        (new \CreateBankRecipientsTable)->up();
        (new \CreateVouchersTable)->up();
        (new \CreateUserSocialAccountsTable)->up();
        (new \AlterTableUsersAddHandcapEducation())->up();
        (new \CreateCompaniesTable)->up();
        (new \CreateOrdersTable)->up();
        (new \AlterTableCustomersAddCompany)->up();
        (new \AlterTableUsersAddPagarme)->up();
        (new \AlterTableUsersAddGeo)->up();
        (new \CreatePostsTable)->up();
        (new \CreateProductsTable)->up();
        (new \AlterTableCategoriesAddParentCategory)->up();

    }

    protected function getPackageProviders($app)
    {
        return [
            RkLaravelServiceProvider::class,
            \Intervention\Image\ImageServiceProvider::class,
            \Musonza\Chat\ChatServiceProvider::class,
            \Spatie\MediaLibrary\MediaLibraryServiceProvider::class,
            \QCod\Gamify\GamifyServiceProvider::class,
            \Sebdesign\SM\ServiceProvider::class,
            \Spatie\Tags\TagsServiceProvider::class,
            \geekcom\ValidatorDocs\ValidatorProvider::class,
            \Sentry\Laravel\ServiceProvider::class,
        ];
    }

    protected function getPackageAliases($app)
    {
        return [
            'Chat' => \Musonza\Chat\Facades\ChatFacade::class,
            'Image' => \Intervention\Image\Facades\Image::class,
            'LaravelRating' => \Nagy\LaravelRating\LaravelRatingFacade::class,
            'StateMachine' => \Sebdesign\SM\Facade::class,
            'sentry' => \Sentry\Laravel\Facade::class,
        ];
    }
}
