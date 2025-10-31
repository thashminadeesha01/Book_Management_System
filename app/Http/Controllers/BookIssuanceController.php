<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookIssuance;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookIssuanceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $issuances = BookIssuance::with('book', 'member')->whereHas('book')->whereHas('member')->get();
        return view('issuances.index', compact('issuances'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $books = Book::where('stock', '>', 0)->get();
        $members = Member::all();
        return view('issuances.create', compact('books', 'members'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'book_id' => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'issued_date' => 'required|date',
            'due_date' => 'required|date|after:issued_date',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $book = Book::findOrFail($request->book_id);

        if ($book->stock <= 0) {
            return redirect()->back()->withErrors(['book_id' => 'Book is out of stock.'])->withInput();
        }

        // Reduce stock
        $book->decrement('stock');

        BookIssuance::create($request->all());

        return redirect()->route('issuances.index')->with('success', 'Book issued successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $issuance = BookIssuance::with('book', 'member')->findOrFail($id);
        return view('issuances.show', compact('issuance'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $issuance = BookIssuance::findOrFail($id);
        $books = Book::all();
        $members = Member::all();
        return view('issuances.edit', compact('issuance', 'books', 'members'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $issuance = BookIssuance::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'book_id' => 'required|exists:books,id',
            'member_id' => 'required|exists:members,id',
            'issued_date' => 'required|date',
            'due_date' => 'required|date|after:issued_date',
            'returned_date' => 'nullable|date',
            'status' => 'required|in:issued,returned',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $issuance->update($request->all());

        return redirect()->route('issuances.index')->with('success', 'Issuance updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $issuance = BookIssuance::findOrFail($id);
        $issuance->delete();

        return redirect()->route('issuances.index')->with('success', 'Issuance deleted successfully.');
    }

    /**
     * Return a book.
     */
    public function returnBook(Request $request, $id)
    {
        $issuance = BookIssuance::findOrFail($id);

        if ($issuance->status === 'returned') {
            return redirect()->back()->withErrors(['status' => 'Book is already returned.']);
        }

        $issuance->update([
            'returned_date' => now()->toDateString(),
            'status' => 'returned',
        ]);

        // Increase stock
        $issuance->book->increment('stock');

        return redirect()->route('issuances.index')->with('success', 'Book returned successfully.');
    }
}
