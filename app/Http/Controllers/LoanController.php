<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLoanRequest;
use App\Http\Requests\UpdateLoanRequest;
use App\Models\Book;
use App\Models\Loan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $loans = $request->user()->loans()->with('book:id,judul')->latest()->get();

        return response()->json($loans);
    }

    public function store(StoreLoanRequest $request): JsonResponse
    {
        $data = $request->validated();
        $book = Book::findOrFail($data['book_id']);

        if ($book->stok < 1) {
            return response()->json(['message' => 'Stok buku habis'], 409);
        }

        $loan = DB::transaction(function () use ($request, $data, $book) {
            $book->decrement('stok'); 

            return $request->user()->loans()->create([...$data, 'status' => 'Dipinjam']);
        });

        return response()->json($loan->load('book:id,judul'), 201);
    }

    public function show(Request $request, int|string $id): JsonResponse
    {
        return response()->json($this->findOwnedLoan($request, $id)->load('book:id,judul'));
    }

    public function update(UpdateLoanRequest $request, int|string $id): JsonResponse
    {
        $loan = $this->findOwnedLoan($request, $id);
        $data = $request->validated();

        DB::transaction(function () use ($loan, &$data) {
            $statusBaru = $data['status'] ?? $loan->status;

            if ($loan->status === 'Dipinjam' && $statusBaru === 'Dikembalikan') {
                $loan->book->increment('stok');
                $data['tanggal_kembali'] ??= $loan->tanggal_kembali?->toDateString()
                    ?? now()->toDateString();
            } elseif ($loan->status === 'Dikembalikan' && $statusBaru === 'Dipinjam') {
                if ($loan->book->stok < 1) {
                    abort(409, 'Stok buku habis');
                }
                $loan->book->decrement('stok');
            }

            $loan->update($data);
        });

        return response()->json($loan->load('book:id,judul'));
    }

    public function destroy(Request $request, int|string $id): JsonResponse
    {
        $loan = $this->findOwnedLoan($request, $id);

        DB::transaction(function () use ($loan) {
            if ($loan->status === 'Dipinjam') {
                $loan->book->increment('stok');
            }
            $loan->delete();
        });

        return response()->json(['message' => 'Peminjaman berhasil dihapus']);
    }
    private function findOwnedLoan(Request $request, int|string $id): Loan
    {
        $loan = Loan::find($id);

        if (! $loan) {
            abort(404, 'Peminjaman tidak ditemukan');
        }

        if ($loan->user_id != $request->user()->id) {
            abort(403, 'Anda tidak memiliki izin untuk peminjaman ini');
        }

        return $loan;
    }
}
