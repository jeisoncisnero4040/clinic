<?php

namespace App\Http\Controllers;

use App\Utils\ResponseManager;
use App\Services\ObservaCitasTemplatesService;
use App\Dtos\CreateObservaCitasTemplatesDto;
use App\Dtos\GetObservaCitasTemplatesDto;
use App\Serializers\ObservaCitasTemplatesSerializer;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ObservaCitasTemplatesController extends Controller
{
    private ObservaCitasTemplatesService $service;
    private ResponseManager $responseManager;

    public function __construct(
        ObservaCitasTemplatesService $service,
        ResponseManager $responseManager
    ) {
        $this->service = $service;
        $this->responseManager = $responseManager;
    }

    public function store(Request $request): JsonResponse
    {
        $userRequesting = $this->user();
        $dto = CreateObservaCitasTemplatesDto::fromArray($request->all());
        $result = $this->service->create($dto, $userRequesting);
        $outPutData = array_map(function ($item) {
            return ObservaCitasTemplatesSerializer::serialize($item);
        }, $result);
        return response()->json($this->responseManager->created($outPutData),201);
    }

    public function index(Request $request): JsonResponse
    {
        $dto = GetObservaCitasTemplatesDto::fromArray($request->all());
        $result = $this->service->get($dto);
        $outPutData = array_map(function ($item) {
            return ObservaCitasTemplatesSerializer::serialize($item);
        }, $result);
        return response()->json($this->responseManager->success($outPutData));
    }

    public function update(Request $request, int $id): JsonResponse
    {
        return response()->json($this->responseManager->success([]));
    }

    public function destroy(int $id): JsonResponse
    {
        return response()->json($this->responseManager->success([]));
    }
}