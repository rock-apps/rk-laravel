<?php

namespace Rockapps\RkLaravel\Console\Commands;

use Exception;
use Illuminate\Console\Command;
use Rockapps\RkLaravel\Models\User;

class UpdateBalance extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'rk:users:update-balance';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update User Balance';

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
     * @return mixed
     * @throws Exception
     */
    public function handle()
    {
        /** @var User $user */
        $user_var = $this->ask('Digite o nome do usuario, email ou id. Ou ENTER para atualizat TODOS');
        if ((int)$user_var > 0) {
            $users = User::where('id', $user_var)->get();
        } else {
            $users = User::where('id', $user_var)
                ->orWhere('email', 'like', "%$user_var%")
                ->orWhere('name', 'like', "%$user_var%")
                ->get();
        }

        if ($users->count() > 1) {
            $this->error('Encontramos: ' . count($users) . " usuarios. Refine sua busca.\n");
        }

        foreach ($users as $user) {
            # A propriedade não existeno pacote! Precisa ser criada no projeto
            $user->balance = $user->getBalance();
            $this->line(
                'User ID: ' . $user->id . " \t " . $user->name . " \t " . $user->email . "\t Balance: " . $user->balance
            );
            $this->line('Created_at: ' . $user->created_at);
            $user->save();
        }

        return 0;
    }
}
