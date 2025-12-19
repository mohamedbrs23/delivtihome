<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // Vérifier si l'admin existe déjà
        $adminExists = User::where('email', 'admin@delivtohome.com')->exists();
        
        if (!$adminExists) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@delivtohome.com',
                'password' => Hash::make('admin123'), // CHANGEZ CE MOT DE PASSE !
                'is_admin' => true,
            ]);
            
            $this->command->info('Administrateur créé avec succès !');
            $this->command->info('Email: admin@delivtohome.com');
            $this->command->info('Mot de passe: admin123');
        } else {
            $this->command->info('L\'administrateur existe déjà.');
        }
    }
}