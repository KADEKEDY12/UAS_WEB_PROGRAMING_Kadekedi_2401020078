<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
        public function home()
    {
        $books = Book::with('category')
            ->latest()
            ->take(6)
            ->get();

        return view('home', compact('books'));
    }





    public function index(Request $request)
    {
        $search   = $request->search;
        $category = $request->category;

        $books = Book::with('category')
            ->when($search, function ($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('author', 'like', "%$search%");
            })
            ->when($category, function ($q) use ($category) {
                $q->where('category_id', $category);
            })
            ->latest()
            ->paginate(6);

        $categories = Category::all();

        return view('books.index', compact(
            'books','search','category','categories'
        ));
    }

    public function create()
    {
        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required',
            'author'      => 'required',
            'year'        => 'required',
            'category_id' => 'required',
        ]);

        Book::create([
            'title'       => $request->title,
            'author'      => $request->author,
            'year'        => $request->year,
            'category_id' => $request->category_id,
        ]);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan');
    }

    public function edit(Book $book)
    {
        $categories = Category::all();
        return view('books.edit', compact('book','categories'));
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title'       => 'required',
            'author'      => 'required',
            'year'        => 'required',
            'category_id' => 'required',
        ]);

        $data = $request->only(['title','author','year','category_id']);

        $book->update($data);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil diperbarui');
    }

    public function destroy(Book $book)
    {
        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }

        $book->delete();

        return back()->with('success', 'Buku berhasil dihapus');
    }
}
