<?php

namespace App\Http\Controllers;

use App\Http\Requests\GetCategoryByIdRequest;
use App\Http\Requests\StoreCategoryRequest;
use App\Models\Gmd;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class GmdController extends Controller
{
    public function index()
    {
        try {
            $data = Gmd::orderBy('input_date', 'desc')->get()->map(function ($gmd) {
                return [
                    "CategoryId" => $gmd->gmd_id,
                    "CategoryCode" => $gmd->gmd_code,
                    "CategoryName" => $gmd->gmd_name,
                    "BookCount" => $gmd->books->sum(function ($biblio) {
                        return $biblio->items->count();
                    }),
                    "Locations" => $gmd->locations->map(function ($location) {
                        return [
                            "LocationId" => $location->location_id,
                            "LocationName" => $location->location_name,
                        ];
                    }),
                    "UpdatedAt" => $gmd->last_update,
                    "UpdatedBy" => "Cô Đào"
                ];
            });

            return $this->successResponse($data);
        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function getById(GetCategoryByIdRequest $request)
    {
        try {

            $id = $request->input('CategoryId');

            $data = Gmd::where('gmd_id', '=', $id)->get()->map(function ($gmd) {
                return [
                    "CategoryId" => $gmd->gmd_id,
                    "CategoryCode" => $gmd->gmd_code,
                    "CategoryName" => $gmd->gmd_name,
                    "BookCount" => $gmd->books->sum(function ($biblio) {
                        return $biblio->items->count();
                    }),
                    "Locations" => $gmd->locations->map(function ($location) {
                        return [
                            "LocationId" => $location->location_id,
                            "LocationName" => $location->location_name,
                        ];
                    }),
                ];
            })->first();

            return $this->successResponse($data);
        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function store(StoreCategoryRequest $request)
    {
        try {

            $input = $request->all();

            $data = Gmd::create([
                'gmd_code' => $input['CategoryCode'],
                'gmd_name' => $input['CategoryName'],
            ]);

            return $this->successResponse([
                "message" => "Created category!"
            ]);
        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }
}
