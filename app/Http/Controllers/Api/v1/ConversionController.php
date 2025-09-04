<?php

namespace App\Http\Controllers\Api\v1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConvertRequest;
use App\Http\Resources\ConversionResource;
use App\Http\Traits\ResponseTrait;
use App\Models\Conversion;
use App\Interfaces\RomanConverterInterface;
use App\Exceptions\RomanConversionException;
use Exception;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Validation\ValidationException;

class ConversionController extends Controller
{
    use ResponseTrait;

    public function convert(ConvertRequest $request, RomanConverterInterface $converter): JsonResponse
    {
        try {
            $int = $request->integer;
            $roman = $converter->convert($int);

            $conversion = Conversion::updateOrCreate(
                ['integer' => $int],
                ['roman' => $roman, 'last_converted_at' => now()]
            );
            $conversion->increment('count');

            return $this->successResponse(new ConversionResource($conversion), 'Converted successfully');
        } catch (ValidationException $e) {
            throw $e;
        } catch (RomanConversionException $e) {
            return $this->errorResponse([], $e->getMessage(), Response::HTTP_UNPROCESSABLE_ENTITY);
        } catch (Exception $e) {
            return $this->errorResponse([], $e->getMessage(), $e->getCode() ?: Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function recent(): JsonResponse
    {
        try {
            $data = ConversionResource::collection(
                Conversion::orderByDesc('last_converted_at')->limit(20)->get()
            );

            return $this->successResponse($data, 'Recent conversions');
        } catch (Exception $e) {
            return $this->errorResponse([], $e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function top(): JsonResponse
    {
        try {
            $data = ConversionResource::collection(
                Conversion::orderByDesc('count')->limit(10)->get()
            );

            return $this->successResponse($data, 'Top conversions');
        } catch (Exception $e) {
            return $this->errorResponse([], $e->getMessage(), Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
