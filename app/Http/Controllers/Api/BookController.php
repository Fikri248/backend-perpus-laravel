<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Http\Resources\BookResource;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Carbon\Carbon;

class BookController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Book::query();

        if ($q = $request->query('q')) {
            $query->where(function ($sub) use ($q) {
                $sub->where('judul', 'like', "%{$q}%")
                    ->orWhere('pengarang', 'like', "%{$q}%")
                    ->orWhere('kategori', 'like', "%{$q}%")
                    ->orWhere('isbn', 'like', "%{$q}%");
            });
        }

        if ($kategori = $request->query('kategori')) {
            $query->where('kategori', $kategori);
        }

        if ($statusParam = $request->query('status')) {
            $parts = array_filter(array_map('trim', explode(',', $statusParam)));
            $normalized = array_map(function ($s) {
                return mb_convert_case($s, MB_CASE_TITLE, "UTF-8");
            }, $parts);
            $allowed = ['Tersedia', 'Dipinjam'];
            $invalid = array_values(array_diff($normalized, $allowed));
            if (!empty($invalid)) {
                return response()->json([
                    'message' => 'Nilai status tidak valid: ' . implode(', ', $invalid),
                    'allowed' => $allowed
                ], 422);
            }
            $query->whereIn('status', $normalized);
        }

        if ($borrowedFrom = $request->query('borrowed_from')) {
            try {
                $from = Carbon::parse($borrowedFrom)->startOfDay();
                $query->where('borrowed_at', '>=', $from);
            } catch (\Exception $e) {}
        }

        if ($borrowedTo = $request->query('borrowed_to')) {
            try {
                $to = Carbon::parse($borrowedTo)->endOfDay();
                $query->where('borrowed_at', '<=', $to);
            } catch (\Exception $e) {}
        }

        if ($createdFrom = $request->query('created_from')) {
            try {
                $from = Carbon::parse($createdFrom)->startOfDay();
                $query->where('created_at', '>=', $from);
            } catch (\Exception $e) {}
        }

        if ($createdTo = $request->query('created_to')) {
            try {
                $to = Carbon::parse($createdTo)->endOfDay();
                $query->where('created_at', '<=', $to);
            } catch (\Exception $e) {}
        }

        $sortBy = $request->query('sort_by', 'id');
        $sortOrder = strtolower($request->query('sort_order', 'asc')) === 'desc' ? 'desc' : 'asc';
        $allowedSorts = ['id','judul','pengarang','tahun_terbit','jumlah_halaman','kategori','created_at','updated_at','borrowed_at'];

        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'id';
        }

        $perPage = (int) $request->query('per_page', 10);
        $books = $query->orderBy($sortBy, $sortOrder)->paginate($perPage);

        return response()->json(BookResource::collection($books)->response()->getData(true));
    }

    public function show($id): JsonResponse
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(['message' => 'Buku dengan ID tersebut tidak ditemukan'], 404);
        }
        return response()->json(new BookResource($book));
    }

    public function store(StoreBookRequest $request): JsonResponse
    {
        $book = Book::create($request->validated());
        return response()->json(new BookResource($book), 201);
    }

    public function update(UpdateBookRequest $request, $id): JsonResponse
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(['message' => 'Buku dengan ID tersebut tidak ditemukan'], 404);
        }

        $validated = $request->validated();

        $book->update($validated);

        if (isset($validated['status'])) {
            if ($validated['status'] === 'Tersedia') {
                $book->borrowed_by = null;
                $book->borrowed_at = null;
                $book->updated_at = Carbon::now();
            } elseif ($validated['status'] === 'Dipinjam') {
                if (empty($validated['borrowed_by']) && empty($book->borrowed_by)) {
                    return response()->json([
                        'message' => 'Mohon isi nama peminjam saat mengubah status menjadi Dipinjam'
                    ], 422);
                }
                if (!empty($validated['borrowed_by'])) {
                    $book->borrowed_by = $validated['borrowed_by'];
                }
                if (is_null($book->borrowed_at)) {
                    $book->borrowed_at = now();
                }
                $book->updated_at = $book->borrowed_at;
            }
        } else {
            $book->updated_at = Carbon::now();
        }

        $book->save();
        return response()->json(new BookResource($book));
    }

    public function destroy($id): JsonResponse
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(['message' => 'Buku dengan ID tersebut tidak ditemukan'], 404);
        }
        $book->delete();
        return response()->json(['message' => 'Buku berhasil dihapus dari sistem']);
    }

    public function borrow(Request $request, $id): JsonResponse
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(['message' => 'Buku dengan ID tersebut tidak ditemukan'], 404);
        }

        if ($book->status === 'Dipinjam') {
            return response()->json(['message' => 'Buku sedang dipinjam'], 409);
        }

        $request->validate([
            'borrowed_by' => ['required', 'string', 'max:255'],
        ]);

        $book->status = 'Dipinjam';
        $book->borrowed_by = $request->input('borrowed_by');
        $book->borrowed_at = now();
        $book->updated_at = $book->borrowed_at;
        $book->save();

        return response()->json(new BookResource($book));
    }

    public function returnBook(Request $request, $id): JsonResponse
    {
        $book = Book::find($id);
        if (!$book) {
            return response()->json(['message' => 'Buku dengan ID tersebut tidak ditemukan'], 404);
        }

        if ($book->status === 'Tersedia') {
            return response()->json(['message' => 'Buku sudah tersedia'], 409);
        }

        $book->status = 'Tersedia';
        $book->borrowed_by = null;
        $book->borrowed_at = null;
        $book->updated_at = Carbon::now();
        $book->save();

        return response()->json(new BookResource($book));
    }
}
