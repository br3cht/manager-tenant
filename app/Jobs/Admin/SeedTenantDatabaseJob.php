<?php

namespace App\Jobs\Admin;

use App\Dto\User\UserCreateInput;
use App\Repository\UserRepository;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class SeedTenantDatabaseJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public readonly string $tenantId,
        public readonly UserCreateInput $input
    ) {
        $this->onQueue('default');
    }

    /**
     * Execute the job.
     */
    public function handle(UserRepository $userRepository): void
    {
        tenancy()->initialize($this->tenantId);

        $userRepository->store($this->input);

        //sendo notification with email and password to teannt
    }
}
