<?php

namespace App\Console\Commands;

use App\Models\Loan;
use App\Models\Member;
use App\Models\Rule;
use App\Services\SmsService;
use Carbon\Carbon;
use DOMDocument;
use Exception;
use GuzzleHttp\Client;
use Illuminate\Console\Command;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SMSDueDate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sms:duedate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send SMS before due date 1 day or overdue';


    /** 
     * Services declare
     */
    protected $smsService;


    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct(SmsService $smsService)
    {
        parent::__construct();
        $this->smsService = $smsService;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $today = Carbon::today();

        $onLoan = Loan::with('member.type.rules', 'item')->where('is_return', 0)->get();

        $beforeDueDateList = [];
        $currentDueDateList = [];
        $afterDueDateList = [];
        $fineList = [];

        foreach ($onLoan as $loan) {
            if ($loan->item->item_status_id == 1) {

                $dueDate = Carbon::parse($loan->due_date);
                $daysDifference = $dueDate->diffInDays(date: $today);
                $phoneNumber = '84' . substr($loan->member->member_phone, 1);

                $defaultFinePeriode = $loan->member->type->rules->fine_periode;

                if ($dueDate->gt($today) && $daysDifference === 1) {

                    $this->createList($beforeDueDateList, $loan, $phoneNumber);

                } else if ($daysDifference === 0) {

                    $this->createList($currentDueDateList, $loan, $phoneNumber);

                } else if ($dueDate->lt($today) && $daysDifference <= $defaultFinePeriode) {

                    $this->createList($afterDueDateList, $loan, $phoneNumber);

                } else if ($dueDate->lt($today) && $daysDifference > $defaultFinePeriode) {

                    array_push($fineList, $loan->member_id);

                }
            }
        }

        $this->handleLock($fineList);

        $this->sendBeforeDueDateMessage($beforeDueDateList);
        $this->sendCurrentDueDateMessage($currentDueDateList);
        $this->sendAfterDueDateMessage($afterDueDateList);

        return 0;
    }

    private function handleLock($list)
    {
        try {
            $data = Member::whereIn('member_id', $list)->updateOrFail([
                'is_locked' => 1
            ]);
            return Log::channel('sms')->info('Locked Members', [
                'MemberIdList' => $list,
                'LockedCount' => $data
            ]);
        } catch (Exception $exception) {
            return response()->json([
                'IsSuccess' => false,
                'Status' => 500,
                'message' => $exception->getMessage(),
            ], 500);
        } catch (QueryException $exception) {
            return response()->json([
                'IsSuccess' => false,
                'Status' => 500,
                'message' => $exception->getMessage(),
            ], 500);
        }
    }


    private function createList(&$list, $loan, $phoneNumber)
    {
        $lastMemberId = $loan->member_id;
        $defaultDueDate = $loan->member->type->rules->loan_periode;

        if (!array_key_exists($lastMemberId, $list)) {
            $list[$lastMemberId] = [
                'PhoneNumber' => $phoneNumber,
                'DueDate' => $loan->due_date,
                'LoanPeriode' => $defaultDueDate,
                'Items' => [
                    [
                        'Barcode' => $loan->item_code,
                        'BookName' => $loan->item->biblio->title
                    ]
                ],
            ];
        } else {
            $items = $list[$lastMemberId]['Items'];

            array_push($items, [
                'Barcode' => $loan->item_code,
                'BookName' => $loan->item->biblio->title
            ]);

            $list[$lastMemberId]['Items'] = $items;
        }
    }

    private function sendBeforeDueDateMessage($beforeDueDateList)
    {
        foreach ($beforeDueDateList as $member) {
            $message = '[NHAC NHO] Vui long tra sach cho thu vien truoc ngay ' . $member['DueDate'] . ' cac sach: ';
            foreach ($member['Items'] as $item) {
                $message = $message . "\n(" . $item["Barcode"] . ") - " . $item["BookName"];
            }
            $this->smsService->sendSMS($member['PhoneNumber'], $message);
        }
    }

    private function sendCurrentDueDateMessage($currentDueDateList)
    {
        foreach ($currentDueDateList as $member) {
            $message = '[CANH BAO] Da den han tra cac sach: ';
            foreach ($member['Items'] as $item) {
                $message = $message . "\n(" . $item["Barcode"] . ") - " . $item["BookName"];
            }
            $this->smsService->sendSMS($member['PhoneNumber'], $message);
        }
    }

    private function sendAfterDueDateMessage($afterDueDateList)
    {
        foreach ($afterDueDateList as $member) {
            $d = Carbon::now()->addDays($member['LoanPeriode'])->format('Y-m-d');
            $message = '[CANH BAO] Da qua han tra sach, vui long tra cac sach sau truoc ' . $d;
            foreach ($member['Items'] as $item) {
                $message = $message . "\n(" . $item["Barcode"] . ") - " . $item["BookName"];
            }
            $this->smsService->sendSMS($member['PhoneNumber'], $message);
        }
    }
}
