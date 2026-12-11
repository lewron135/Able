<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class PrepareDatabase extends Command
{
    protected $signature = 'able:siapkan';

    protected $description = 'Isi data awal kalau database masih kosong (aman dijalankan setiap server menyala)';

    public function handle(): int
    {
        if (User::exists()) {
            $this->info('Database sudah berisi data, tidak ada yang diubah.');

            return self::SUCCESS;
        }

        $this->call('db:seed', ['--force' => true]);

        return self::SUCCESS;
    }
}
