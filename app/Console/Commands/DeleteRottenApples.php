<?php

namespace App\Console\Commands;

use App\Models\Apple;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:delete-rotten-apples')]
#[Description('Delete rotten apples')]
class DeleteRottenApples extends Command
{
    public function handle(): int
    {
        (new Apple)->deleteBed();

        $this->info('Rotten apples deleted.');

        return self::SUCCESS;
    }
}
