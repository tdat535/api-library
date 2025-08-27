<?php

namespace App\Http\Controllers;

use App\Http\Requests\GetItemByIdRequest;
use App\Http\Requests\LockItemRequest;
use App\Http\Requests\StoreItemRequest;
use App\Http\Requests\UpdateItemRequest;
use App\Models\Item;
use App\Models\Loan;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request)
    {
        try {
            $itemPerPage = 100;
            $page = $request->input('page') ?? null;
            $offset = ($page - 1) * $itemPerPage;

            $data = Item::with([
                'biblio.gmd',
                'onLoan',
                'location'
            ]);

            if ($page) {
                $data = $data->offset($offset)->take($itemPerPage);
            }

            $data = $data->orderBy('input_date', 'desc')->get()->map(function ($item) {

                return [
                    'Barcode' => $item->item_code,
                    'BookName' => optional($item->biblio)->title,
                    'Thumbnail' => $this->getFilePath(optional($item->biblio)->image),
                    'PublishYear' => optional($item->biblio)->publish_year,
                    'Category' => optional(optional($item->biblio)->gmd)->gmd_name,
                    'Location' => $item->location_id,
                    'LocationName' => $item->location->location_name,
                    'Available' => !$item->onLoan->isEmpty(),
                    'IsLocked' => $item->is_locked,
                ];
            });

            return $this->successResponse($data);

        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function getByBarcode(GetItemByIdRequest $request)
    {
        try {

            $barcode = $request->input('Barcode');

            $data = Item::with([
                'biblio.publisher',
                'biblio.authors',
                'location'
            ])->where('item_code', $barcode)->get()->map(function ($item) {

                return [
                    'Barcode' => $item->item_code,
                    'BookName' => optional($item->biblio)->title,
                    'PublishYear' => optional($item->biblio)->publish_year,
                    'PublisherName' => optional($item->biblio->publisher)->publisher_name,
                    'Thumbnail' => $this->getFilePath(optional($item->biblio)->image),
                    'Authors' => optional($item->biblio->authors)->pluck('author_name'),
                    'Location' => $item->location_id,
                    'LocationName' => $item->location->location_name,
                    'IsLocked' => $item->is_locked,
                ];
            })->first();




            return $this->successResponse($data);

        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function store(StoreItemRequest $request)
    {
        try {

            $input = $request->input('Items');
            $quantity = 0;

            foreach ($input as $item) {
                foreach ($item['Barcode'] as $barcode) {
                    Item::create([
                        'biblio_id' => $item['BookId'],
                        'location_id' => $item['LocationId'],
                        "item_code" => $barcode
                    ]);
                    $quantity++;
                }
            }


            return $this->successResponse([
                "message" => "Đã thêm " . $quantity . " quyển sách mới vào thư viện."
            ]);

        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function lock(LockItemRequest $request)
    {
        try {

            $barcode = $request->input('Barcode');

            $item = Item::where('item_code', '=', $barcode)->get()->first();

            $item->updateOrFail([
                'is_locked' => 1
            ]);

            return $this->successResponse([
                'message' => '(' . $barcode . ') đã bị khoá. Vui lòng mượn sách khác.'
            ]);

        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function unlock(LockItemRequest $request)
    {
        try {

            $barcode = $request->input('Barcode');

            $item = Item::where('item_code', '=', $barcode)->get()->first();

            $item->updateOrFail([
                'is_locked' => 0
            ]);

            return $this->successResponse([
                'message' => '(' . $barcode . ') đã được mở khoá.'
            ]);

        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function missing(LockItemRequest $request)
    {
        try {

            $barcode = $request->input('Barcode');

            $item = Item::where('item_code', '=', $barcode)->get()->first();

            // 1 - exists
            // 2 - missing

            $item->updateOrFail([
                'notes' => 'Sinh viên làm mất',
                'item_status_id' => 2
            ]);

            $loan = Loan::where('item_code', '=', $barcode)->get()->first();

            $loan->updateOrFail([
                'notes' => 'Mất sách'
            ]);

            return $this->successResponse([
                'message' => '(' . $barcode . ') đã cập nhật trạng thái.'
            ]);

        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function update(UpdateItemRequest $request)
    {
        try {

            $oldbarcode = $request->input('OldBarcode');
            $newBarcode = $request->input('NewBarcode');

            $item = Item::where('item_code', '=', $oldbarcode)->get()->first();

            $item_2 = Item::where('item_code', '=', $newBarcode)->get()->first();

            if ($item_2 && $item->item_id != $item_2->item_id) {
                return $this->errorResponse('Barcode bị trùng: ' . $newBarcode, 422);
            }

            $input = $request->all();

            $item->updateOrFail([
                'item_code' => $newBarcode,
                'biblio_id' => $input['BiblioId'],
                'notes' => $input['Notes']
            ]);

            Loan::where('item_code', '=', $oldbarcode)->updateOrFail([
                'item_code' => $newBarcode
            ]);

            return $this->successResponse([
                'message' => '(' . $oldbarcode . ') đã cập nhật thành công (' . $newBarcode . ')'
            ]);

        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }
}
