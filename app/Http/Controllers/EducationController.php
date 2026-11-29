<?php

namespace App\Http\Controllers;

use App\Models\Education;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

// P13 Latihan 1: CRUD pendidikan. Setiap perubahan menghapus key portfolio.educations.
class EducationController extends Controller
{
    public function index()
    {
        return view('posts.educations.index', [
            'educations' => Education::orderByDesc('start_year')->get(),
        ]);
    }

    public function create()
    {
        return view('posts.educations.create');
    }

    public function store(Request $request)
    {
        Education::create($request->validate($this->rules()));

        Cache::forget('portfolio.educations');

        return redirect()->route('post.educations.index')->with('success', 'Pendidikan ditambahkan.');
    }

    public function edit(Education $education)
    {
        return view('posts.educations.edit', compact('education'));
    }

    public function update(Request $request, Education $education)
    {
        $education->update($request->validate($this->rules()));

        Cache::forget('portfolio.educations');

        return redirect()->route('post.educations.index')->with('success', 'Pendidikan diperbarui.');
    }

    public function destroy(Education $education)
    {
        $education->delete();

        Cache::forget('portfolio.educations');

        return redirect()->route('post.educations.index')->with('success', 'Pendidikan dihapus.');
    }

    private function rules(): array
    {
        return [
            'institution' => 'required|max:150',
            'major'       => 'nullable|max:150',
            'start_year'  => 'required|integer|min:1990|max:2100',
            'end_year'    => 'nullable|integer|gte:start_year|max:2100',
        ];
    }
}
