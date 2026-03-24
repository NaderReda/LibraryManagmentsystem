<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreBorrowRequest as V1StoreBorrowRequest;
use App\Http\Resources\Api\V1\BorrowResource;
use Illuminate\Http\Request;
use App\Models\Borrow;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;

class BorrowController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // get /api/v1/borrows كل سجلات الادمن وسجلات اليوزر فقط
    public function index(Request $request): JsonResponse
    {
        $borrows = Borrow::with(['book','user'])
        ->when(!$request->user()->isAdmin(), fn($q) => $q->where('user_id',$request->user()->id))
        ->when($request->status,fn($q) => $q->where('status',$request->status))
        ->latest()->paginate(10);

        return BorrowResource::collection($borrows)->response();
    }

    /**
     * Store a newly created resource in storage.
     */

    // post /api/v1/borrows استعارة كتاب
    public function store(V1StoreBorrowRequest $request): JsonResponse
    {
        $book = Book::findOrFail($request->book_id);
        if($book->available_copies < 1){
            return response()->json([
                'status' => false,
                'message' => 'No Available copies for this book',
            ],422);
        }

        $borrow = Borrow::create([
            'user_id'     => auth()->id(),
            'book_id'     => $request->book_id,
            'borrowed_at' => now(),
            'due_date'    => $request->due_date,
            'status'      => 'active',
            'notes'       => $request->notes,
        ]);
        // تخقيض عدد الكتب المتاحة
        $book->decrement('available_copies');
        return (new BorrowResource($borrow->load('book')))->response()->setStatusCode(201);
    }


    // patch api/v1/borrows/{borrow}/return ارجاع الكتاب
    public function returnBook(Borrow $borrow): JsonResponse{
        if($borrow->user_id !== auth()->id() && !auth()->user()->isAdmin()){
            return response()->json([
                'status' => false,
                'message' => 'Forbidden',
            ],403);
        }
        if($borrow->status === 'returned'){
            return response()->json([
                'status' => false,
                'message'=>'Book already returned',
            ],422);
        }

        $borrow->update([
            'status' => 'returned',
            'returned_at' => now(),
        ]);

        // زيادة عدد النسخ المتاحة
        $borrow->book->increment('available_copies');
        return (new BorrowResource($borrow->load('book')))->response();
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
