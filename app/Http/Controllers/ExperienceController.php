<?php

namespace App\Http\Controllers;

use App\Models\Experience;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

// P13 Latihan 1: CRUD pengalaman. Setiap perubahan menghapus key portfolio.experiences.
class ExperienceController extends Controller
{
    public function index()
    {
        return view('posts.experiences.index', [
            'experiences' => Experience::orderByDesc('start_year')->get(),
        ]);
    }

    public function create()
    {
        return view('posts.experiences.create');
    }

    public function store(Request $request)
    {
        Experience::create($request->validate($this->rules()));

        Cache::forget('portfolio.experiences');

        return redirect()->route('post.experiences.index')->with('success', 'Pengalaman ditambahkan.');
    }

    public function edit(Experience $experience)
    {
        return view('posts.experiences.edit', compact('experience'));
    }

    public function update(Request $request, Experience $experience)
    {
        $experience->update($request->validate($this->rules()));

        Cache::forget('portfolio.experiences');

        return redirect()->route('post.experiences.index')->with('success', 'Pengalaman diperbarui.');
    }

    public function destroy(Experience $experience)
    {
        $experience->delete();

        Cache::forget('portfolio.experiences');

        return redirect()->route('post.experiences.index')->with('success', 'Pengalaman dihapus.');
    }

    private function rules(): array
    {
        return [
            'position'    => 'required|max:100',
            'company'     => 'required|max:100',
            'start_year'  => 'required|integer|min:1990|max:2100',
            'end_year'    => 'nullable|integer|gte:start_year|max:2100',
            'description' => 'nullable|max:1000',
        ];
    }
}
