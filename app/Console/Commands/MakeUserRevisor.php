<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('presto:make-user-revisor {email : Email dell\'utente da rendere revisore}')]
#[Description('Rende revisore un utente registrato su Presto')]
class MakeUserRevisor extends Command
{
    /**
     * Execute the console command.
     */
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

        $user->update(['is_revisor' => true]);

        $this->info("{$user->name} ora e revisore.");

        return self::SUCCESS;
    }
}
