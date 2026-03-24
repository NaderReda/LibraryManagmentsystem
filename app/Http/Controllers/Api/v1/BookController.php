<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\storeBookRequest;
use App\Http\Requests\Api\V1\UpdateBookRequest;
use App\Http\Resources\Api\V1\BookResource;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use App\Models\Book;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // get /api/v1/books
    public function index(Request $request): JsonResponse
    {
        $books = Book::with(['author','category'])
        ->when($request->search,fn($q) => $q->where('title','like','%' . $request->search . '%'))
        ->when($request->category_id, fn($q) => $q->where('category_id',$request->category_id))
        ->when($request->available, fn($q) => $q->available())
        ->latest()
        ->paginate($request->per_page ?? 10);

        return BookResource::collection($books)->response()->setStatusCode(200);
    }

    /**
     * Store a newly created resource in storage.
     */
    // post /api/v1/books
    public function store(storeBookRequest $request): JsonResponse
    {
        $book = Book::create(array_merge(
            $request->validated(),
            ['available_copies' => $request->total_copies]
        ));

        return (new BookResource($book->load(['author', 'category'])))->response()->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
// عرض كتاب واحد
    // get /api/v1/books/{book}
    public function show(Book $book): JsonResponse
    {
        return (new BookResource($book->load(['author', 'category'])))->response();
    }

    /**
     * Update the specified resource in storage.
     */
    // put /api/v1/books/{book}
    public function update(UpdateBookRequest $request, Book $book): JsonResponse
    {
        $book->update($request->validated());
        return (new BookResource($book->load(['author','category'])))->response();
    }

    /**
     * Remove the specified resource from storage.
     */
    // delete api/v1/books/{book}
    public function destroy(Book $book): JsonResponse
    {
        if($book->borrows()->where('status','active')->exists()){
            return response()->json([
                'status' => false,
                'message'=>'Cannot delete: book has active borrows',
            ], 409);
        }
        $book->delete();
        return response()->json([
            'status' => true,
            'message'=> 'Book deleted successfully',
        ],200);
    }
}
