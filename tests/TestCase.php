<?php

namespace Rockapps\RkLaravel\Tests;

use Rockapps\RkLaravel\RkLaravelServiceProvider;

class TestCase extends \Orchestra\Testbench\TestCase
{

    public function getEnvironmentSetUp($app)
    {

        // import the CreatePostsTable class from the migration
        include_once __DIR__ . '/../database/migrations/create_users_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_user_devices_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_parameters_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_credit_cards_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_bank_accounts_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_addresses_table.php.stub';
        include_once __DIR__ . '/../database/migrations/create_companies_table.php.stub';


        // Modelos auxiliares para teste -Não fazem parte do pacote
        include_once __DIR__ . '/../database/migrations/alter_table_users_add_pagarme.php.stub';


        // run the up() method of that migration class
        (new \CreateParametersTable)->up();
        (new \CreateUsersTable)->up();
        (new \CreateCreditCardsTable)->up();
        (new \CreateBankAccountsTable)->up();
        (new \CreateAddressesTable)->up();
        (new \CreateUserDevicesTable)->up();


        // Modelos auxiliares para teste -Não fazem parte do pacote
        (new \CreateCompaniesTable)->up();
        (new \AddPagarMePayableToUsers)->up();
    }

    protected function getPackageProviders($app)
    {
        return [RkLaravelServiceProvider::class];
    }
    public function setEnvironmentValue($envKey, $envValue)
    {
        $envFile = app()->environmentFilePath();
        $str = file_get_contents($envFile);

        $oldValue = strtok($str, "{$envKey}=");

        $str = str_replace("{$envKey}={$oldValue}", "{$envKey}={$envValue}\n", $str);

        $fp = fopen($envFile, 'w');
        fwrite($fp, $str);
        fclose($fp);
    }
}
