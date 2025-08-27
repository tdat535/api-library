<?php

namespace App\Http\Controllers;

use App\Http\Requests\GetLoanByIdRequest;
use App\Http\Requests\StoreBiblioRequest;
use App\Http\Requests\StoreLoanRequest;
use App\Http\Requests\UpdateLoanDueDateRequest;
use App\Http\Requests\UpdateLoanRequest;
use App\Models\Biblio;
use App\Models\Item;
use App\Models\Loan;
use App\Models\Member;
use Carbon\Carbon;
use Exception;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        try {
            $data = Loan::with('member', 'biblio')->orderByDesc('input_date')->get()->map(function ($loan) {

                return [
                    "LoanId" => $loan->loan_id,
                    "Barcode" => $loan->item_code,
                    "MemberId" => optional($loan->member)->member_id,
                    "MemberName" => optional($loan->member)->member_name,
                    "PhoneNumber" => optional($loan->member)->member_phone,
                    "BookId" => optional($loan->biblio)->biblio_id,
                    "BookName" => optional($loan->biblio)->title,
                    "PublishYear" => optional($loan->biblio)->publish_year,
                    'LoanDate' => $loan->loan_date,
                    'DueDate' => $loan->due_date,
                    'ReturnDate' => $loan->return_date,
                    'Notes' => $loan->notes
                ];
            });

            return $this->successResponse($data);

        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function getById(GetLoanByIdRequest $request)
    {
        try {
            $barcode = $request->input('Barcode');

            // $target = Loan::findOrFail($barcode);

            $data = Loan::with('member', 'biblio', 'item.location')->where('item_code', $barcode)->get()->map(function ($loan) {

                return [
                    "LoanId" => $loan->loan_id,
                    "Barcode" => $loan->item_code,
                    "MemberId" => $loan->member->member_id,
                    "MemberName" => $loan->member->member_name,
                    "PhoneNumber" => $loan->member->member_phone,
                    "BookId" => optional($loan->biblio)->biblio_id,
                    "Location" => optional($loan->item)->location->location_name,
                    'LoanDate' => $loan->loan_date,
                    'DueDate' => $loan->due_date,
                    'ReturnDate' => $loan->return_date,
                    'Notes' => $loan->notes,
                ];
            })->first();

            return $this->successResponse($data);

        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function store(StoreLoanRequest $request)
    {
        try {

            $input = $request->all();

            $items = [];

            $member = Member::with('type.rules', 'onLoan')->findOrFail($input['MemberId']);
            if ($member->is_locked == 1) {
                return $this->errorResponse('(' . $member->member_name . ') đã bị cấm mượn sách do vi phạm quy định.', 403);
            }

            $maximum = $member->type->rules->loan_limit;
            $defaultDueDate = $member->type->rules->loan_periode;
            $current = $member->onLoan->count();

            if ($current >= $maximum) {
                return $this->errorResponse('Thành viên chỉ có thể mượn tối đa 5 quyển sách.', 403);
            }

            if (count($input['Barcodes']) + $current > $maximum) {
                return $this->errorResponse('Thành viên chỉ có thể mượn thêm ' . $maximum - $current . ' quyển sách.', 403);
            }

            foreach ($input['Barcodes'] as $barcode) {

                // is the item on loaning 
                $isLoanitem = Loan::with('biblio')
                    ->where('item_code', '=', $barcode)
                    ->where('is_return', '=', 0)
                    ->get()
                    ->first();

                if ($isLoanitem) {
                    return $this->errorResponse('Quyển sách này (' . $barcode . ') đang được mượn.', 403);
                    break;
                }

                // get existing item
                $item = Item::with('biblio', 'location')
                    ->where('item_code', '=', $barcode)
                    ->where('item_status_id', '=', 1)
                    ->get()
                    ->first();

                if (!$item) {
                    return $this->errorResponse('Quyển sách này (' . $barcode . ') đã bị mất.', 403);
                }

                /** 
                 * checking the item is not locked
                 * checking the biblio of the item is not locked
                 * checking the location of the item is not locked 
                 */
                if (
                    $item->location->is_locked != 0
                    || $item->biblio->is_locked != 0
                    || $item->is_locked != 0
                ) {
                    return $this->errorResponse('Quyển sách này (' . $barcode . ') đã bị khoá không thể cho mượn.', 403);
                }


                // if ($isLoanitem) {
                //     return $this->errorResponse('Quyển sách này (' . $barcode . ') đang được mượn.', 403);
                // }

                $biblio = Biblio::with('items', 'loaning')->where('biblio_id', '=', $item->biblio->biblio_id)->get()->first();
                $numbeOfItems = $biblio->items->count();
                $numberOfLoaningItems = $biblio->loaning->count();

                /** 
                 * ensure the item of the biblio always left 1 in library
                 */

                if ($numbeOfItems - $numberOfLoaningItems <= 1) {
                    return $this->errorResponse('Sách này (' . $barcode . ') - (' . $biblio->title . ') là quyển cuối cùng trong thư viện.', 403);
                }

                array_push(
                    $items,
                    $barcode,
                );

                $dueDate = $input['DueDate'];

                if (!$input['DueDate']) {
                    $dueDate = Carbon::now()->addDays($defaultDueDate)->format('Y-m-d');
                }             
            }

            // return $items;

            foreach ($items as $barcode){
                Loan::create([
                    'item_code' => $barcode,
                    'member_id' => $input['MemberId'],
                    'loan_date' => date('Y-m-d'),
                    'due_date' => $dueDate,
                    'is_lent' => 1,
                    'is_return' => 0,
                    'uid' => auth()->user()->user_id, // user id   
                    'notes' => $input['Notes']
                ]);
            }

            return $this->successResponse([
                "message" => "Created (" . count($items) . ") of (" . count($input['Barcodes']) . ")",
                "data" => $items
            ]);

        } catch (Exception $exception) {
            return $exception->getMessage();
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function return(UpdateLoanRequest $request)
    {
        try {

            $barcodes = $request->input('Barcodes');
            $items = [];
            $errorItem = [];

            foreach ($barcodes as $barcode) {
                $loanItem = Loan::
                    where('item_code', '=', $barcode)
                    ->where('is_return', 0)->get()->first();
                if ($loanItem) {
                    array_push($items, $loanItem->loan_id);
                } else {
                    return $this->errorResponse(
                        "Barcode này không được mượn (" . $barcode . ")",
                        403
                    );
                }
            }


            $data = Loan::whereIn('loan_id', $items)->update([
                'return_date' => date('Y-m-d'),
                'is_return' => 1
            ]);

            return $this->successResponse([
                "message" => "Return successfully (" . $data . ") of " . count($barcodes) . " book(s)",
                "error_barcode" => $errorItem,
            ]);

        } catch (Exception $exception) {
            // return $this->errorResponse($exception->getMessage(), 404);
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function update(UpdateLoanDueDateRequest $request)
    {
        try {

            $input = $request->all();

            $data = Loan::where(
                [
                    ['loan_id', '=', $input['LoanId']],
                    ['is_return', '=', 0]
                ]
            )->firstOrFail();

            $data->update([
                'due_date' => $input['NewDueDate'],
            ]);

            return $this->successResponse([
                "message" => "Due date updated!",
                "data" => $data
            ]);

        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }
}
