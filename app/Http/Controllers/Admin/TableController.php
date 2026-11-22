<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RestaurantTable;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class TableController extends Controller
{
    public function index()
    {
        $tables = RestaurantTable::withCount('orders')
            ->orderBy('id', 'asc')
            ->get();

        return view('admin.tables.index', compact('tables'));
    }

    public function create()
    {
        return view('admin.tables.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'table_number' => 'required|string|max:20|unique:restaurant_tables,table_number',
            'name'         => 'nullable|string|max:100',
            'description'  => 'nullable|string|max:255',
            'is_active'    => 'nullable|boolean',
        ]);

        RestaurantTable::create([
            'table_number' => $request->table_number,
            'name'         => $request->name ?: ('Meja ' . $request->table_number),
            'token'        => 'table_' . $request->table_number . '_' . Str::random(16),
            'is_active'    => $request->has('is_active'),
            'description'  => $request->description,
        ]);

        return redirect()->route('admin.tables.index')->with('success', 'Meja berhasil ditambahkan.');
    }

    public function edit(RestaurantTable $table)
    {
        return view('admin.tables.edit', compact('table'));
    }

    public function update(Request $request, RestaurantTable $table)
    {
        $request->validate([
            'table_number' => 'required|string|max:20|unique:restaurant_tables,table_number,' . $table->id,
            'name'         => 'nullable|string|max:100',
            'description'  => 'nullable|string|max:255',
            'is_active'    => 'nullable|boolean',
        ]);

        $table->update([
            'table_number' => $request->table_number,
            'name'         => $request->name ?: ('Meja ' . $request->table_number),
            'is_active'    => $request->has('is_active'),
            'description'  => $request->description,
        ]);

        return redirect()->route('admin.tables.index')->with('success', 'Data meja berhasil diperbarui.');
    }

    public function toggleStatus(RestaurantTable $table)
    {
        $table->update(['is_active' => !$table->is_active]);
        $statusText = $table->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return back()->with('success', "Meja {$table->table_number} berhasil {$statusText}.");
    }

    public function regenerateToken(RestaurantTable $table)
    {
        $table->update([
            'token' => 'table_' . $table->table_number . '_' . Str::random(16),
        ]);

        return back()->with('success', "Token QR Meja {$table->table_number} berhasil diperbarui.");
    }

    public function destroy(RestaurantTable $table)
    {
        if ($table->orders()->exists()) {
            return back()->with('error', 'Meja tidak dapat dihapus karena masih terhubung dengan riwayat pesanan. Anda dapat menonaktifkan meja ini.');
        }

        $table->delete();

        return redirect()->route('admin.tables.index')->with('success', 'Meja berhasil dihapus.');
    }

    public function printQr(Request $request)
    {
        // Pakai host yang benar-benar dipakai sekarang (bukan APP_URL yang sering
        // tertinggal sebagai http://localhost saat diakses dari HP / domain publik).
        $currentUrl = $request->root();
        $baseUrl = $request->query('base_url', $currentUrl);
        $baseUrl = rtrim($baseUrl, '/');

        $query = RestaurantTable::query();
        if ($request->has('table_id')) {
            $query->where('id', $request->table_id);
        }

        $tables = $query->orderBy('id', 'asc')->get()->map(function ($t) use ($baseUrl) {
            return [
                'id'           => $t->id,
                'number'       => $t->table_number,
                'name'         => $t->name,
                'token'        => $t->token,
                'is_active'    => $t->is_active,
                'is_stale'     => $t->isTokenStale(),
                'url'          => $baseUrl . '/menu?table=' . $t->token,
            ];
        });

        return view('admin.tables.print-qr', compact('tables', 'baseUrl', 'currentUrl'));
    }
}
