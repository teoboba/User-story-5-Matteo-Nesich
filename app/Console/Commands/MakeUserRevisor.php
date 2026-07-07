<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeUserRevisor extends Command
{
    protected $signature = 'presto:make-user-revisor {email : Email dell\'utente da rendere revisore}';

    protected $description = 'Rende revisore un utente registrato su Presto';

    public function handle()
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('Utente non trovato.');

            return self::FAILURE;
        }

        if ($user->is_revisor) {
            $this->info("{$user->name} e gia revisore.");

            return self::SUCCESS;
        }

        $user->is_revisor = true;
        $user->save();

        $this->info("{$user->name} ora e revisore.");

        return self::SUCCESS;
    }
}
