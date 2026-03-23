<?php

namespace App\Jobs\Admin;

use App\Dto\Tenant\TenantStoreInput;
use App\Dto\User\UserWithPassword;
use App\Repository\BusinessRepository;
use App\Repository\TenantRepository;
use Exception;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CreateTenantJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public readonly string $tenantId,
        public readonly TenantStoreInput $input
    ) {
        $this->onQueue('default');
    }

    public function handle(TenantRepository $tenantRepository, BusinessRepository $businessRepository): void
    {
        Log::info('CreateTenantJob: Starting tenant creation', ['data' => $this->tenantId]);

        try {
            if ($businessRepository->storedWithEmail($this->input->email)) {
                throw new Exception('Email is Stored');
            }

            $tenant = $tenantRepository->store($this->tenantId);
            $businessRepository->create($tenant->id, $this->input);

            Log::info('CreateTenantJob: Tenant created successfully', [
                'tenant_id' => $tenant->id,
            ]);

            SeedTenantDatabaseJob::dispatch(
                tenantId: $tenant->id,
                tenantName: $this->input->name,
                userWithPassword: $this->createUserInput()
            );
        } catch (\Exception $e) {
            Log::error('CreateTenantJob: Failed to create tenant', [
                'error' => $e->getMessage(),
                'data' => $this->tenantId
            ]);

            throw $e;
        }
    }

    private function createUserInput(): UserWithPassword
    {
        $password = App::environment('local') ? 'password' : Str::random(10);

        return new UserWithPassword(
            user: new \App\Dto\User\UserCreateInput(
                name: $this->input->name,
                email: $this->input->email,
                password: Hash::make($password)
            ),
            plainPassword: $password
        );
    }
}
