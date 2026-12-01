<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\Formation;
use Illuminate\Http\Request;

class FormationController extends Controller
{
    use HandlesUploads;

    public function index()
    {
        return view('admin.formations.index', [
            'formations' => Formation::orderBy('order')->paginate(20),
        ]);
    }

    public function create()
    {
        return view('admin.formations.form', ['formation' => new Formation(['status' => 'publie'])]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['cover'] = $this->storeFile($request->file('cover'), 'formations');

        Formation::create($data);

        return redirect()->route('admin.formations.index')->with('success', 'Formation créée.');
    }

    public function edit(Formation $formation)
    {
        return view('admin.formations.form', compact('formation'));
    }

    public function update(Request $request, Formation $formation)
    {
        $data = $this->validated($request);

        if ($request->hasFile('cover')) {
            $this->deleteFile($formation->cover);
            $data['cover'] = $this->storeFile($request->file('cover'), 'formations');
        }

        $formation->update($data);

        return redirect()->route('admin.formations.index')->with('success', 'Formation mise à jour.');
    }

    public function destroy(Formation $formation)
    {
        $this->deleteFile($formation->cover);
        $formation->delete();

        return back()->with('success', 'Formation supprimée.');
    }

    protected function validated(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'slug' => ['nullable', 'string', 'max:200'],
            'subtitle' => ['nullable', 'string', 'max:200'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['nullable', 'string'],
            'status' => ['required', 'in:publie,brouillon'],
            'order' => ['nullable', 'integer'],
            'meta_title' => ['nullable', 'string', 'max:200'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'cover' => ['nullable', 'image', 'max:4096'],
        ]);
    }
}
