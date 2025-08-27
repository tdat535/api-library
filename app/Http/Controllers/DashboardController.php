<?php

namespace App\Http\Controllers;

use App\Models\Biblio;
use App\Models\Item;
use App\Models\Loan;
use App\Models\Member;
use Carbon\Carbon;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

    public function fastStats()
    {
        // $myEndpoint = \Phpoaipmh\Endpoint::build('http://api-thuvien.viendong.edu.vn/api/oai');

        // $results = $myEndpoint->identify();

        // var_dump($results);
        // return response($results, 200)->header('Content-Type', 'text/xml');

        try {

            $data = [
                'TotalBook' => Item::count(),
                'TotalBookAvailable' => Item::count() - Loan::where('is_return', '=', 0)->count(),
                'TotalBookOnLoan' => Loan::where('is_return', '=', 0)->count(),
                'TotalMember' => Member::count(),
                'TotalLoaner' => Loan::where('is_return', '=', 0)->distinct()->get('member_id')->count(),
                'TotalOverdue' => Loan::where('is_return', '=', 0)
                    ->where('due_date', '<', Carbon::now())
                    ->count()
            ];

            return $this->successResponse($data);
        } catch (Exception $exception) {
            return $this->errorResponse($exception->getMessage(), 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function newlyAddedBook()
    {
        try {

            $data = Biblio::orderBy('input_date', 'desc')->limit(5)->get()->map(function ($biblio) {
                $bookId = $biblio->biblio_id;
                $bookName = $biblio->title;
                $publishYear = $biblio->publish_year;
                $publishName = $biblio->publisher;

                return [
                    'BookId' => $bookId,
                    'BookName' => $bookName,
                    'PublisherName' => $publishName,
                    'PublishYear' => $publishYear,
                ];
            });

            return $this->successResponse($data);
        } catch (Exception $exception) {
            return $this->errorResponse($exception->getMessage(), 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function newLoaners()
    {
        try {

            $data = Loan::with('biblio')
                ->where('is_return', '=', 0)
                ->orderBy('loan_date', 'desc')
                ->take(5)
                ->get()
                ->map(function ($loan) {

                    return [
                        "MemberId" => $loan->member_id,
                        "MemberName" => optional($loan->member)->member_name,
                        "MemberType" => optional(optional($loan->member)->type)->member_type_name,
                        "MemberSinceDate" => optional($loan->member)->member_since_date
                    ];
                });

            return $this->successResponse($data);
        } catch (Exception $exception) {
            return $this->errorResponse($exception->getMessage(), 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function overdueMembers()
    {
        try {

            $data = Loan::with('member')
                ->where('is_return', '=', 0)
                ->where('due_date', '<=', Carbon::now())
                ->take(5)
                ->distinct('member_id')
                ->get(['member_id'])
                ->map(function ($loan) {

                    return [
                        // "LoanId" => $loan->loan_id,
                        "MemberId" => $loan->member_id,
                        "MemberName" => optional($loan->member)->member_name,
                        "PhoneNumber" => optional($loan->member)->member_phone,
                        "DueDate" => join(", ", $loan->member->onLoan->pluck('item_code')->toArray())
                    ];
                });

            return $this->successResponse($data);
        } catch (Exception $exception) {
            return $this->errorResponse($exception->getMessage(), 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }
}
