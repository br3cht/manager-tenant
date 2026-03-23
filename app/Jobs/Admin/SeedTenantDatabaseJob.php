<?php

namespace App\Jobs\Admin;

use App\Dto\User\UserWithPassword;
use App\Notifications\TenantCredentialsNotification;
use App\Repository\UserRepository;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Notification;

class SeedTenantDatabaseJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public readonly string $tenantId,
        public readonly string $tenantName,
        public readonly UserWithPassword $userWithPassword
    ) {
        $this->onQueue('default');
    }

    public function handle(UserRepository $userRepository): void
    {
        tenancy()->initialize($this->tenantId);

        $userRepository->store($this->userWithPassword->user);

        Notification::send(
            (object)['email' => $this->userWithPassword->user->email],
            new TenantCredentialsNotification(
                tenantName: $this->tenantName,
                userName: $this->userWithPassword->user->name,
                email: $this->userWithPassword->user->email,
                password: $this->userWithPassword->plainPassword
            )
        );
    }
}
