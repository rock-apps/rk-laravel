<?php

/** @var Factory $factory */

use Faker\Generator as Faker;
use Faker\Provider\pt_BR\Person;
use Illuminate\Database\Eloquent\Factory;
use Rockapps\RkLaravel\Constants\Constants;
use Rockapps\RkLaravel\Helpers\PagarMe\PagarMeCustomer;
use Rockapps\RkLaravel\Models\Address;
use Rockapps\RkLaravel\Models\Company;
use Rockapps\RkLaravel\Models\Role;
use Rockapps\RkLaravel\Models\User;
use Rockapps\RkLaravel\Services\FakerService;

$factory->define(User::class, function (Faker $faker) {
    $faker->addProvider(new Person($faker));

    $gender = $faker->randomElement([User::GENDER_MALE, User::GENDER_FEMALE]);
    if ($gender === User::GENDER_FEMALE) {
        $name = $faker->name('female');
    } else {
        $name = $faker->name('male');
    }

    return [
        ###### REPLACE-FACTORY-START ######
        'admin_comments' => $faker->words(3, true),
        'birth_date' => $faker->dateTimeBetween('2000-01-01', '2022-01-01')->format('Y-m-d'),
        'can_pay_with_balance' => $faker->boolean(),
        'can_pay_with_bank' => $faker->boolean(),
        'can_pay_with_boleto' => $faker->boolean(),
        'can_pay_with_cash' => $faker->boolean(),
        'can_pay_with_cc' => $faker->boolean(),
        'can_pay_with_pix' => $faker->boolean(),
        'description' => $faker->words(3, true),
        'description_internal' => $faker->words(3, true),
        'document' => $faker->words(3, true),
        'education' => $faker->words(3, true),
        'email' => $faker->words(3, true),
        'gender' => $faker->words(3, true),
        'handcap' => $faker->words(3, true),
        'invitation_code' => $faker->words(3, true),
        'invited_by' => $faker->numberBetween(0, 10000),
        'is_support' => $faker->boolean(),
        'last_access_at' => $faker->dateTimeBetween('2000-01-01', '2022-01-01')->format('Y-m-d'),
        'latitude' => $faker->randomFloat(null, 0, 10000),
        'longitude' => $faker->randomFloat(null, 0, 10000),
        'mobile' => $faker->words(3, true),
        'name' => $faker->words(3, true),
        'online_status' => $faker->words(3, true),
        'password' => $faker->words(3, true),
        'pgm_customer_id' => $faker->words(3, true),
        'photo' => $faker->words(3, true),
        'remember_token' => $faker->words(3, true),
        'reputation' => $faker->numberBetween(0, 10000),
        'show_online_status' => $faker->boolean(),
        'signup_token' => $faker->words(3, true),
        'suspended' => $faker->boolean(),
        'telephone' => $faker->words(3, true),
        'two_factor_token' => $faker->words(3, true),
        'username' => $faker->words(3, true),
        'verification_token' => $faker->words(3, true),
        'verified' => $faker->boolean(),
        'virtual_unit_balance' => $faker->numberBetween(0, 10000),
        ###### REPLACE-FACTORY-END ######
        'suspended' => false,
        'invited_by' => null,
        'pgm_customer_id' => null,
        'name' => trim(str_replace(['Sr.', 'Sra.', 'Dr.', 'Dra', 'Srta.'], '', $name)),
        'email' => $faker->unique()->safeEmail,
        'password' => Hash::make('rockapps'),
        'document' => $faker->cpf(false),
        'birth_date' => $faker->dateTimeBetween('1970-01-01', '2000-12-31')->format('Y-m-d'),
        'mobile' => $faker->numerify('###########'),
        'telephone' => $faker->numerify('###########'),
        'gender' => $gender,
        'photo' => FakerService::imageUrlAvatarByJoeschmoe($gender),
    ];
});

$factory->state(User::class, 'pgm', [
    'birth_date' => '1980-01-01',// Se ativar, o user será integrado no Pagarme (verificar o boot no model)
    'document' => '57566542087',
    'mobile' => '21999988888'
]);
$factory->afterCreatingState(User::class, 'pgm', function (User $user) {
    \Cache::tags(config('entrust.role_user_table'))->flush();
    $role = \Rockapps\RkLaravel\Models\Role::findOrFailByName(Constants::ROLE_USER);
    if (!$user->hasRole(Constants::ROLE_USER)) {
        $user->attachRole($role);
    }
    if (!$user->pgm_customer_id && $user->document && $user->birth_date) {
        PagarMeCustomer::save($user);
    }
});


$factory->state(User::class, 'bank', [
    'can_pay_with_bank' => true,
]);
$factory->state(User::class, 'cash', [
    'can_pay_with_cash' => true,
]);
$factory->state(User::class, 'boleto', [
    'can_pay_with_boleto' => true,
]);
$factory->state(User::class, 'balance', [
    'can_pay_with_balance' => true,
]);
$factory->state(User::class, 'cc', [
    'can_pay_with_cc' => true,
]);
$factory->state(User::class, 'pix', [
    'can_pay_with_pix' => true,
]);


$factory->state(User::class, Constants::ROLE_ADMIN, [
    'password' => Constants::ROLE_ADMIN
]);
$factory->state(User::class, Constants::ROLE_USER, [
    'password' => Constants::ROLE_USER
]);
$factory->state(User::class, Constants::ROLE_USER, [
    'password' => Constants::ROLE_USER
]);
$factory->state(User::class, Constants::ROLE_COMPANY, [
    'password' => Constants::ROLE_COMPANY
]);


$factory->afterCreatingState(User::class, Constants::ROLE_USER, function (User $user) {
    \Cache::tags(config('entrust.role_user_table'))->flush();
    $role = Role::findOrFailByName(Constants::ROLE_USER);
    if (!$user->hasRole($role)) {
        $user->attachRole($role);
    }
});
$factory->afterCreatingState(User::class, Constants::ROLE_ADMIN, function (User $user) {
    \Cache::tags(config('entrust.role_user_table'))->flush();
    $role = Role::findOrFailByName(Constants::ROLE_ADMIN);
    if (!$user->hasRole($role)) {
        $user->attachRole($role);
    }
});
$factory->afterCreatingState(User::class, Constants::ROLE_COMPANY, function (User $user) {
//    $user->attachRole(Role::findOrFailByName(Constants::ROLE_COMPANY));
    factory(Company::class, 1)->create([
        'responsible_id' => $user->id
    ]);
});
$factory->afterCreatingState(User::class, 'with-bank', function (User $user) {
    /** @var \Rockapps\RkLaravel\Models\BankAccount $bank */
    $bank = factory(\Rockapps\RkLaravel\Models\BankAccount::class)->state('pgm')->create([
        'owner_id' => $user->id,
        'owner_type' => get_class($user),
    ]);
    $bank->syncWithBankRecipient();
});

$factory->afterCreatingState(User::class, 'with-address', function (User $user) {
    factory(Address::class)->create([
        'related_id' => $user->id,
        'related_type' => get_class($user),
    ]);
});
