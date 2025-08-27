<?php

namespace App\Http\Controllers;

use App\Http\Requests\GetBiblioByIdRequest;
use App\Http\Requests\GetBiblioByKeywordRequest;
use App\Http\Requests\LockBiblioRequest;
use App\Http\Requests\StoreBiblioRequest;
use App\Http\Requests\StoreEbookRequest;
use App\Http\Requests\StoreMultipleBiblioRequest;
use App\Http\Requests\UpdateBibilioRequest;
use App\Models\Author;
use App\Models\Biblio;
use App\Models\File;
use App\Models\Item;
use App\Models\Location;
use App\Models\Publisher;
use Exception;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BiblioController extends Controller
{

    public function index(Request $request)
    {
        try {
            $itemPerPage = 100;
            $page = $request->input('page') ?? null;
            $offset = ($page - 1) * $itemPerPage;

            $data = Biblio::with('items', 'loaning', 'authors', 'gmd', 'attachment')
                ->withCount(['items', 'loaning']);

            if ($page) {
                $data = $data->offset($offset)->take($itemPerPage);
            }

            $data = $data->orderBy('input_date', 'desc')
                ->get()
                ->map(function ($biblio) {
                    $bookId = $biblio->biblio_id;
                    $bookName = $biblio->title;
                    $publishYear = $biblio->publish_year;
                    $copies = $biblio->items_count;
                    $onLoan = $biblio->loaning_count;

                    $attachments = $biblio->attachment->map(function ($file) {
                        return $this->getFilePath($file->file_name);
                    });

                    return [
                        'BookId' => $bookId,
                        'BookName' => $bookName,
                        'Thumbnail' => $this->getFilePath($biblio->image),
                        'PublishYear' => $publishYear,
                        'PublisherName' => optional($biblio->publisher)->publisher_name,
                        'Category' => optional($biblio->gmd)->gmd_name,
                        'Available' => $copies - $onLoan,
                        'Onloan' => $onLoan,
                        'Authors' => $biblio->authors->pluck('author_name'),
                        'IsLocked' => $biblio->is_locked,
                        'Attachments' => $attachments
                    ];
                });

            return $this->successResponse($data);
        } catch (Exception $exception) {
            \Log::error($exception); // Laravel sẽ log đầy đủ message + stacktrace
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function getById(GetBiblioByIdRequest $request)
    {
        try {

            $id = $request->input('BookId');

            $data = Biblio::with('authors', 'publisher', 'items.location', 'loaning', 'gmd', 'attachment')->where('biblio_id', $id)
                ->withCount(['items', 'loaning'])
                ->get()
                ->map(function ($biblio) {

                    $bookId = $biblio->biblio_id;
                    $bookName = $biblio->title;
                    $thumbnail = $this->getFilePath($biblio->image);
                    $publishYear = $biblio->publish_year;
                    $categoy = optional($biblio->gmd)->gmd_name;
                    $items = $biblio->items->map(function ($item) {
                        return [
                            'Barcode' => $item->item_code,
                            'Location' => $item->location->location_name,
                            'IsLocked' => $item->is_locked
                        ];
                    });

                    $attachments = $biblio->attachment->map(function ($file) {
                        return $this->getFilePath($file->file_name);
                    });

                    $createdAt = $biblio->input_date;
                    $publisher = optional($biblio->publisher)->publisher_name;

                    $copies = $biblio->items_count;
                    $onLoan = $biblio->loaning_count;

                    return [
                        'BookId' => $bookId,
                        'ISBN' => $biblio->isbn_issn,
                        'BookName' => $bookName,
                        'Authors' => $biblio->authors->pluck('author_name'),
                        'Thumbnail' => $thumbnail,
                        'PublishYear' => $publishYear,
                        'Category' => $categoy,
                        'CategoryId' => $biblio->gmd_id,
                        'Items' => $items,
                        'Attachments' => $attachments,
                        'Available' => $copies - $onLoan,
                        'OnLoan' => $onLoan,
                        'CreatedAt' => $createdAt,
                        'PublisherName' => $publisher,
                        'IsLocked' => $biblio->is_locked,
                    ];
                })->first();

            return $this->successResponse($data);
        } catch (Exception $exception) {
            \Log::error($exception); // Laravel sẽ log đầy đủ message + stacktrace
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function store(StoreBiblioRequest $request)
    {

        try {

            $input = $request->all();
            $thumbnail = null;
            if ($request->hasFile('Thumbnail')) {

                $thumbnail = $request->file('Thumbnail')->store('thumbnails', 'public');
            }

            $attachments = [];

            if ($request->hasFile('Files')) {

                foreach ($request->file('Files') as $file) {
                    $path = $file->store('attachments', 'public');
                    $attachments[] = $path;
                }
            }
            // return $this->successResponse('kekek');


            $biblio = $this->createBiblio($input, $thumbnail, $attachments);

            return $this->successResponse($biblio);
        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function storeEbook(StoreEbookRequest $request)
    {

        try {

            $input = $request->all();
            $thumbnail = null;
            $attachments = [];

            if ($request->hasFile('Thumbnail')) {
                $thumbnail = $request->file('Thumbnail')->store('thumbnails', 'public');
            }

            if ($request->hasFile('Files')) {
                foreach ($request->file('Files') as $file) {
                    $path = $file->store('attachments', 'public');
                    $attachments[] = $path;
                }
            }


            $biblio = $this->createBiblio($input, $thumbnail, $attachments);

            return $this->successResponse($biblio);
        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function storeMultiple(StoreMultipleBiblioRequest $request)
    {
        try {

            $input = $request->input('Items');
            foreach ($input as $biblio) {
                $createdBiblio = $this->createBiblio($biblio, null, true);
                for ($i = 0; $i < count($biblio['Data']['Barcodes']); $i++) {
                    $l = $biblio['Data']['Locations'][$i];
                    $location = Location::where('location_name', '=', $l)->get()->first();


                    Item::create([
                        'biblio_id' => $createdBiblio->biblio_id,
                        'location_id' => $location->location_id,
                        "item_code" => $biblio['Data']['Barcodes'][$i]
                    ]);
                }
            }

            return $this->successResponse("Đã thêm (" . count($input) . ")");
        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function getByKeyword(GetBiblioByKeywordRequest $request)
    {
        try {


            $keyword = $request->input('Keyword');
            $data = Biblio::with('authors', 'publisher')
                ->where(function (Builder $query) use ($keyword): void {
                    $query->where('title', 'like', '%' . $keyword . '%')
                        ->orWhere('isbn_issn', 'like', '%' . $keyword . '%');
                })
                ->where('is_locked', '=', 0)
                ->get()
                ->map(function ($biblio) {
                    return [
                        'BookId' => $biblio->biblio_id,
                        'BookName' => $biblio->title,
                        'Authors' => optional($biblio->authors)->pluck('author_name'),
                        'PublishYear' => $biblio->publish_year,
                        'PublisherName' => optional($biblio->publisher)->publisher_name,
                    ];
                });

            return $this->successResponse($data);
        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function lock(LockBiblioRequest $request)
    {
        try {

            $id = $request->input('BookId');

            $biblio = Biblio::findOrFail($id);

            $biblio->updateOrFail([
                'is_locked' => 1
            ]);

            return $this->successResponse([
                'message' => '(' . $biblio->title . ') đã bị khoá.'
            ]);
        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function unlock(LockBiblioRequest $request)
    {
        try {

            $id = $request->input('BookId');

            $biblio = Biblio::findOrFail($id);

            $biblio->updateOrFail([
                'is_locked' => 0
            ]);

            return $this->successResponse([
                'message' => '(' . $biblio->title . ') đã được mở khoá.'
            ]);
        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    public function update(UpdateBibilioRequest $request)
    {
        try {

            $id = $request->input('BookId');
            $isbn = $request->input('ISBN');

            $biblio = Biblio::findOrFail($id);

            $biblio_2 = Biblio::where('isbn_issn', '=', $isbn)->get()->first();

            if ($biblio_2 && $biblio->biblio_id != $biblio_2->biblio_id) {
                return $this->errorResponse('Mã ISBN bị trùng lặp: ' . $isbn, 422);
            }

            $input = $request->all();
            $file = null;
            if ($request->file('Thumbnail')) {
                $file = $request->file('Thumbnail')->store('thumbnails', 'public');
            }

            $author = Author::where(
                'author_name',
                '=',
                strtoupper($input['AuthorName'])
            );
            $authorId = null;

            if (!$author->exists()) {
                $newAuthor = Author::create([
                    'author_name' => strtoupper($input['AuthorName'])
                ]);
                $authorId = $newAuthor->author_id;
            } else {
                $authorId = $author->first()->author_id;
            }


            $publisher = Publisher::where('publisher_name', '=', strtoupper($input['PublisherName']));
            $publisherId = null;

            if (!$publisher->exists()) {
                $newPublisher = Publisher::create([
                    'publisher_name' => strtoupper($input['PublisherName'])
                ]);
                $publisherId = $newPublisher->publisher_id;
            } else {
                $publisherId = $publisher->first()->publisher_id;
            }

            // return $authorId;
            $biblio->updateOrFail([
                'isbn_issn' => $input['ISBN'],
                'title' => strtoupper($input['BookName']),
                'publisher_id' => $publisherId,
                'publish_year' => $input['PublishYear'],
                'image' => $file ? explode('/', $file)[1] : $biblio->image,
                'author_id' => $authorId,
                'gmd_id' => $input['CategoryId'],
                'notes' => $input['Notes'],
            ]);

            $biblio->authors()->detach();
            $biblio->authors()->attach($authorId);

            return $this->successResponse([
                'message' => '(' . $biblio->title . ') cập nhật thông tin thành công.'
            ]);
        } catch (Exception $exception) {
            return $this->errorResponse("Lỗi không mong muốn. Vui lòng liên hệ bộ phần IT.", 404);
        } catch (QueryException $exception) {
            return $this->errorResponse("Lỗi truy vấn", 500);
        }
    }

    private function createBiblio($input, $thumbnail = null, $attachments = null)
    {

        // return ($input['CategoryId']);
        $author = Author::where(
            'author_name',
            '=',
            $input['AuthorName']
        );
        $authorId = null;

        if (!$author->exists()) {
            $newAuthor = Author::create([
                'author_name' => $input['AuthorName']
            ]);
            $authorId = $newAuthor->author_id;
        } else {
            $authorId = $author->first()->author_id;
        }

        $publisher = Publisher::where('publisher_name', '=', $input['PublisherName']);
        $publisherId = null;

        if (!$publisher->exists()) {
            $newPublisher = Publisher::create([
                'publisher_name' => $input['PublisherName']
            ]);
            $publisherId = $newPublisher->publisher_id;
        } else {
            $publisherId = $publisher->first()->publisher_id;
        }

        $createData = [
            'isbn_issn' => $input['ISBN'],
            'title' => $input['BookName'],
            'publisher_id' => $publisherId,
            'publish_year' => $input['PublishYear'],
            'image' => $thumbnail,
            'author_id' => $authorId,
            'gmd_id' => $input['CategoryId'] ?? 25,
            'notes' => $input['Notes'],
        ];


        $biblio = Biblio::create($createData);

        $biblio->authors()->attach($authorId);

        if ($attachments) {
            foreach ($attachments as $filePath) {

                $file = File::create([
                    'file_title' => $biblio->title,
                    'file_name' => $filePath,
                    'mime_type' => 'application/' . pathinfo($filePath)['extension'],
                    'uploader_id' => auth()->user()->user_id
                ]);

                $fileId = $file->file_id;
                $biblio->attachment()->attach($fileId);
            }
        }


        return $biblio;
    }
}
