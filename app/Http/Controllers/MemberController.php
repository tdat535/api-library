<?php

namespace App\Http\Controllers;

use App\Http\Requests\GetByKeywordRequest;
use App\Http\Requests\GetMemberByIdRequest;
use App\Http\Requests\LockMemberRequest;
use App\Http\Requests\StoreMemberRequest;
use App\Http\Requests\UpdateMemberRequest;
use App\Models\Loan;
use App\Models\Member;
use App\Models\MemberType;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        try {

            $data = Member::with('type')
                ->withCount([
                    'onLoan as onLoan_count' => function ($query) {
                        $query->where('is_return', '=', 0);
                    },
                    'onReturn as onReturn_count' => function ($query) {
                        $query->where('is_return', '=', 1);
                    }
                ])
                ->orderBy('input_date', 'desc')
                ->get()
                ->map(function ($member) {
                    return [
                        "MemberId" => $member->member_id,
                        "MemberName" => $member->member_name,
                        "PhoneNumber" => $member->member_phone,
                        "BorrowedBooks" => $member->onLoan_count,
                        "BorrowingBooks" => $member->onReturn_count,
                        // "BorrowedBooks" => $member->onLoan->count(),
                        // "BorrowingBooks" => $member->onReturn->count(),
                        "MemberTypeName" => $member->type->member_type_name,
                        'IsLocked' => $member->is_locked,
                        'Class' => $member->class
                    ];
                });

            return $this->successResponse($data);

        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function getById(GetMemberByIdRequest $request)
    {
        try {
            $id = $request->input('MemberId');

            $data = Member::with('onLoan', 'onReturn', 'loanHistory', 'type')
                ->withCount([
                    'onLoan as onLoan_count' => function ($query) {
                        $query->where('is_return', '=', 0);
                    },
                    'onReturn as onReturn_count' => function ($query) {
                        $query->where('is_return', '=', 1);
                    }
                ])
                ->where('member_id', '=', $id)
                ->get()
                ->map(function ($member) {
                    return [
                        "MemberId" => $member->member_id,
                        "MemberName" => $member->member_name,
                        'Class' => $member->class,
                        'Gender' => $member->gender,
                        "PhoneNumber" => $member->member_phone,
                        "Email" => $member->member_email,
                        "BirthDate" => $member->birth_date,
                        "MemberTypeId" => $member->type->member_type_id,
                        "MemberTypeName" => $member->type->member_type_name,
                        "MemberAddress" => $member->member_address,
                        "CreatedAt" => $member->member_since_date,
                        "BorrowedBooks" => $member->onLoan_count,
                        "BorrowingBooks" => $member->onReturn_count,
                        'IsLocked' => $member->is_locked,
                        "LoanDetails" => $member->loanHistory->map(function ($loan) {
                            return [
                                "BookId" => optional($loan->item)->biblio_id,
                                "Barcode" => optional($loan->item)->item_code,
                                "LoanDate" => $loan->loan_date,
                                "RetunDate" => $loan->return_date,
                            ];
                        })
                    ];
                })->first();

            return $this->successResponse($data);

        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function getByKeyword(GetByKeywordRequest $request)
    {
        try {

            $keyword = $request->input('Keyword');

            $data = Member::
                where('member_id', 'like', '%' . $keyword . '%')
                ->get()
                ->map(function ($member) {
                    return [
                        'MemberId' => $member->member_id,
                        'MemberName' => $member->member_name,
                        'PhoneNumber' => $member->member_phone,
                        'BirthDate' => $member->birth_date,
                        'Gender' => $member->gender,
                        'IsLocked' => $member->is_locked,
                    ];
                });

            return $this->successResponse($data);

        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function store(StoreMemberRequest $request)
    {
        try {

            $input = $request->all();

            $data = Member::create([
                'member_id' => $input['MemberId'],
                'member_name' => $input['MemberName'],
                'gender' => $input['Gender'],
                'class' => strtoupper($input['Class']),
                'birth_date' => $input['BirthDate'],
                'member_address' => $input['MemberAddress'],
                'member_email' => $input['MemberEmail'],
                'member_phone' => $input['MemberPhone'],
                'member_type_id' => 1,
                'member_since_date' => date('Y-m-d'),
                'expire_date' => date('Y-m-d'),
            ]);

            return $this->successResponse(["message" => "Tạo thành viên mới thành công!"]);

        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function lock(LockMemberRequest $request)
    {
        try {

            $id = $request->input('MemberId');

            $item = Member::findOrFail($id);

            $item->updateOrFail([
                'is_locked' => 1
            ]);

            return $this->successResponse([
                'message' => '(' . $item->member_name . ') đã bị khoá.'
            ]);

        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function unlock(LockMemberRequest $request)
    {
        try {

            $id = $request->input('MemberId');

            $item = Member::findOrFail($id);

            $item->updateOrFail([
                'is_locked' => 0
            ]);

            return $this->successResponse([
                'message' => '(' . $item->member_name . ') đã được mở khoá.'
            ]);

        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function types()
    {
        try {

            $data = MemberType::with('rules')->get()->map(function ($type) {
                return [
                    "MemberTypeId" => $type->member_type_id,
                    "MemberTypeName" => $type->member_type_name,
                ];
            });

            return $this->successResponse($data);

        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function update(UpdateMemberRequest $request)
    {
        try {

            $id = $request->input('OldMemberId');
            $newId = $request->input('NewMemberId');

            $member = Member::findOrFail($id);

            $member_2 = Member::where('member_id', '=', $newId)->get()->first();

            if ($member_2 && $member->member_id != $member_2->member_id) {
                return $this->errorResponse('ID thành viên mới đã tồn tại: ' . $newId, 422);
            }

            $item = Member::findOrFail($id);

            $input = $request->input();

            $item->updateOrFail([
                'member_id' => $input['NewMemberId'],
                'member_name' => $input['MemberName'],
                'class' => $input['Class'],
                'gender' => $input['Gender'],
                'birth_date' => $input['BirthDate'],
                'member_address' => $input['MemberAddress'],
                'member_type_id' => $input['MemberTypeId'],
                'member_phone' => $input['MemberPhone'],
                'member_email' => $input['MemberEmail'],
            ]);

            Loan::where('member_id', '=', $id)->update([
                'member_id' => $newId,
            ]);


            return $this->successResponse([
                'message' => '(' . $item->member_name . ') cập nhật thông tin thành công.'
            ]);

        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }
}
