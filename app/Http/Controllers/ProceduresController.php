<?php

namespace App\Http\Controllers;

use App\Utils\ResponseManager;
use App\Services\ProceduresService;
use App\Dtos\CreateProceduresDto;
use App\Dtos\GetProceduresDto;
use App\Serializers\ProceduresSerializer;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ProceduresController extends Controller
{
    private ProceduresService $service;
    private ResponseManager $responseManager;

    public function __construct(
        ProceduresService $service,
        ResponseManager $responseManager
    ) {
        $this->service = $service;
        $this->responseManager = $responseManager;
    }

    public function store(Request $request): JsonResponse
    {
        $userRequesting = $this->user();
        $dto = CreateProceduresDto::fromArray($request->all());
        $result = $this->service->create($dto, $userRequesting);
        $outPutData = array_map(function ($item) {
            return ProceduresSerializer::serialize($item);
        }, $result);
        return response()->json($this->responseManager->created($outPutData),201);
    }

    public function index(Request $request): JsonResponse
    {
        $dto = GetProceduresDto::fromArray($request->all());
        $result = $this->service->get($dto);
        $outPutData = array_map(function ($item) {
            return ProceduresSerializer::serialize($item);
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