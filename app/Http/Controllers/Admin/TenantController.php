<?php

namespace App\Http\Controllers\Admin;

use App\Dto\Tenant\TenantIndexInput;
use App\Dto\Tenant\TenantStoreInput;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TenantIndexRequest;
use App\Http\Requests\Admin\TenantStoreRequest;
use App\Jobs\Admin\CreateTenantJob;
use App\Service\TenantService;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    public function __construct(
        public readonly TenantService $tenantService
    ) {}

    public function index(TenantIndexRequest $request)
    {
        $data = $request->validated();

        $tenant = $this->tenantService->index(
            new TenantIndexInput(
                page: $data['page'],
                perPage: $data['perPage']
            )
        );

        return response()->json(data: [
            'data' => $tenant
        ]);
    }

    public function store(TenantStoreRequest $request)
    {
        $data = $request->validated();

        $this->tenantService->store($data['id']);
        $input = TenantStoreInput::fromArray($data);

        CreateTenantJob::dispatch($data['id'], $input);

        return response()->json(data: [
            'message' => 'Tenant cadastrado com Sucesso'
        ]);
    }
}
