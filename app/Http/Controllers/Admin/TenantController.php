<?php

namespace App\Http\Controllers\Admin;

use App\Dto\Tenant\TenantIndexInput;
use App\Dto\Tenant\TenantStoreInput;
use App\Dto\Tenant\TenantUpdateInput;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\TenantIndexRequest;
use App\Http\Requests\Admin\TenantStoreRequest;
use App\Http\Requests\Admin\UpdateTenantRequest;
use App\Jobs\Admin\CreateTenantJob;
use App\Service\BusinessService;
use App\Service\TenantService;
use App\UseCase\Business\BusinessUpdate;
use Illuminate\Http\Request;

class TenantController extends Controller
{
    public function __construct(
        public readonly TenantService $tenantService,
        public readonly BusinessService $businessService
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

    public function update(UpdateTenantRequest $request, string $tenantId, BusinessUpdate $update)
    {
        $data = $request->validated();
        $input = TenantUpdateInput::fromArray($data);
        $update->execute($input);

        return response()->json(data: [
            'message' => 'Dados atualizado com sucesso'
        ]);
    }
}
