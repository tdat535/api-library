<?php

namespace App\Http\Controllers;

use App\Http\Requests\GetLocationByIdRequest;
use App\Http\Requests\LockLocationRequest;
use App\Http\Requests\StoreLocationRequest;
use App\Http\Requests\UpdateLocationRequest;
use App\Models\Location;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    public function index()
    {
        try {

            $data = Location::orderBy('input_date', 'desc')->get()->map(function ($location) {

                return [
                    "LocationId" => $location->location_id,
                    "LocationName" => $location->location_name,
                    "CategoryName" => $location->category->gmd_name,
                    "CategoryId" => $location->category->gmd_id,
                    "CategoryCode" => $location->category->gmd_code,
                    "BookCount" => $location->books->count(),
                    "UpdatedAt" => $location->last_update,
                    "UpdatedBy" => "Cô Đào",
                    "StatusName" => "Active",
                    'IsLocked' => $location->is_locked,
                ];
            });

            return $this->successResponse($data);

        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function getById(GetLocationByIdRequest $request)
    {
        try {

            $id = $request->input('LocationId');

            $data = Location::where('location_id', '=', $id)->get()->map(function ($location) {

                return [
                    "LocationId" => $location->location_id,
                    "LocationName" => $location->location_name,
                    "CategoryName" => $location->category->gmd_name,
                    "CategoryId" => $location->category->gmd_id,
                    "CategoryCode" => $location->category->gmd_code,
                    "BookCount" => $location->books->count(),
                    'IsLocked' => $location->is_locked,

                ];
            })->first();

            return $this->successResponse($data);

        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }


    public function store(StoreLocationRequest $request)
    {
        try {

            $input = $request->all();

            $data = Location::create([
                'location_name' => $input['LocationName'],
                'gmd_id' => $input['CategoryId']
            ]);

            return $this->successResponse([
                "message" => "Created location!"
            ]);
        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function lock(LockLocationRequest $request)
    {
        try {

            $id = $request->input('LocationId');

            $item = Location::findOrFail($id);

            $item->updateOrFail([
                'is_locked' => 1
            ]);

            return $this->successResponse([
                'message' => '(' . $item->location_name . ') đã bị khoá.'
            ]);

        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function unlock(LockLocationRequest $request)
    {
        try {

            $id = $request->input('LocationId');

            $item = Location::findOrFail($id);

            $item->updateOrFail([
                'is_locked' => 0
            ]);

            return $this->successResponse([
                'message' => '(' . $item->location_name . ') đã được mở khoá'
            ]);

        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function update(UpdateLocationRequest $request)
    {
        try {

            $id = $request->input('LocationId');

            $item = Location::findOrFail($id);

            $input = $request->all();

            $item_2 = Location::where('location_name', '=', $input['LocationName'])->get()->first();

            if ($item_2 && $item->location_id == $item_2->location_id) {
                return $this->errorResponse('Tên kệ đa tồn tại: ' . $item_2->location_name, 422);
            }

            $item->updateOrFail([
                'location_name' => $input['LocationName'],
                'gmd_id' => $input['CategoryId']
            ]);

            return $this->successResponse([
                'message' => '(' . $item->location_name . ') cập nhật thành công.'
            ]);

        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }
}
