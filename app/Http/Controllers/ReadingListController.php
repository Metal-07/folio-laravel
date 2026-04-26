<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ReadingList;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReadingListController extends Controller
{
    public function update(Request $request, Book $book)
    {
        $status = $request->input('status');

        if ($status === 'remove') {
            ReadingList::where('user_id', Auth::id())->where('book_id', $book->id)->delete();
            return redirect()->route('books.show', $book)->with('success', "Removed \"{$book->title}\" from your reading list.");
        }

        if (in_array($status, ['want', 'reading', 'read'])) {
            ReadingList::updateOrCreate(
                ['user_id' => Auth::id(), 'book_id' => $book->id],
                ['status' => $status]
            );
            $label = ReadingList::STATUSES[$status];
            return redirect()->route('books.show', $book)->with('success', "Marked \"{$book->title}\" as \"{$label}\".");
        }

        return redirect()->route('books.show', $book);
    }
}
