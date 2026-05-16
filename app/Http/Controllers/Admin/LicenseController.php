<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\License;
use Illuminate\Http\Request;

class LicenseController extends Controller
{
    public function index()
    {
        $licenses = License::ordered()->get();
        return view('admin.licenses.index', compact('licenses'));
    }

    public function create()
    {
        return view('admin.licenses.form', ['license' => new License(), 'mode' => 'create']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'icon'        => 'required|string|max:100',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'sort_order'  => 'nullable|integer|min:0',
        ]);
        $data['is_active']  = $request->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        License::create($data);
        return redirect()->route('admin.licenses.index')->with('success', 'Lisensi berhasil ditambahkan.');
    }

    public function edit(License $license)
    {
        return view('admin.licenses.form', compact('license') + ['mode' => 'edit']);
    }

    public function update(Request $request, License $license)
    {
        $data = $request->validate([
            'icon'        => 'required|string|max:100',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'sort_order'  => 'nullable|integer|min:0',
        ]);
        $data['is_active']  = $request->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        $license->update($data);
        return redirect()->route('admin.licenses.index')->with('success', 'Lisensi berhasil diperbarui.');
    }

    public function destroy(License $license)
    {
        $license->delete();
        return redirect()->route('admin.licenses.index')->with('success', 'Lisensi berhasil dihapus.');
    }
}
