<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\m_b_p_s;

class m_b_p_sController extends Controller
{
    public function index()
    {
        $m_b_p_s = m_b_p_s::all();
        return view('home.m_b_p_s.index', compact('m_b_p_s'));
    }

    public function create()
    {
        return view('home.m_b_p_s.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kecepatan' => 'required|max:45',
        ]);

        m_b_p_s::create([
            'kecepatan' => $request->kecepatan,
        ]);

        return redirect()
            ->route('m_b_p_s.index')
            ->with('success', 'MBPS berhasil disimpan');
    }

    public function edit(string $id)
    {
        $m_b_p_s = m_b_p_s::findOrFail($id);
        return view('home.m_b_p_s.edit', compact('m_b_p_s'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'kecepatan' => 'required|max:45',
        ]);

        $m_b_p_s = m_b_p_s::findOrFail($id);

        $m_b_p_s->update([
            'kecepatan' => $request->kecepatan,
        ]);

        return redirect()
            ->route('m_b_p_s.index')
            ->with('success', 'MBPS berhasil diperbarui');
    }

    public function destroy(string $id)
    {
        $m_b_p_s = m_b_p_s::findOrFail($id);
        $m_b_p_s->delete();

        return redirect()
            ->route('m_b_p_s.index')
            ->with('success', 'Data berhasil dihapus');
    }
}