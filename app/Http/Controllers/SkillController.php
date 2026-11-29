<?php

namespace App\Http\Controllers;

use App\Models\Skill;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class SkillController extends Controller
{
    public function index()
    {
        return view('posts.skills.index', [
            'skills' => Skill::orderByDesc('level')->get(),
        ]);
    }

    // P13: tambah skill (tabel invalidation modul: SkillController store, destroy).
    public function create()
    {
        return view('posts.skills.create');
    }

    public function store(Request $request)
    {
        Skill::create($request->validate($this->rules(), $this->messages()));

        Cache::forget('portfolio.skills');

        return redirect()->route('post.skills.index')->with('success', 'Skill berhasil ditambahkan.');
    }

    public function edit(Skill $skill)
    {
        return view('posts.skills.edit', compact('skill'));
    }

    public function update(Request $request, Skill $skill)
    {
        $skill->update($request->validate($this->rules(), $this->messages()));

        // P13: update sudah ada sejak latihan sebelumnya, jadi ikut menghapus cache.
        Cache::forget('portfolio.skills');

        return redirect()->route('post.skills.index')->with('success', 'Skill berhasil diperbarui.');
    }

    public function destroy(Skill $skill)
    {
        $skill->delete();

        Cache::forget('portfolio.skills');

        return redirect()->route('post.skills.index')->with('success', 'Skill berhasil dihapus.');
    }

    private function rules(): array
    {
        return [
            'name'  => 'required|string|max:100',
            'level' => 'required|integer|min:0|max:100',
        ];
    }

    private function messages(): array
    {
        return [
            'name.required'  => 'Nama skill wajib diisi.',
            'level.required' => 'Level wajib diisi.',
            'level.integer'  => 'Level harus angka.',
            'level.min'      => 'Level minimal 0.',
            'level.max'      => 'Level maksimal 100.',
        ];
    }
}
