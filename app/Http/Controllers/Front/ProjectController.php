<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Media;
use App\Models\Project;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index()
    {
        return view('front.realisations.index', [
            'projects' => Project::published()->orderBy('order')->latest()->paginate(9),
            'albums' => Album::withCount('images')->orderBy('order')->get(),
            'documents' => Media::where('type', 'document')->orderBy('order')->get(),
            'videos' => Media::where('type', 'video')->orderBy('order')->get(),
        ]);
    }

    public function download(Media $media)
    {
        abort_unless($media->type === 'document', 404);

        $source = filled($media->url) ? $media->url : $media->file_path;

        if (blank($source)) {
            abort(404);
        }

        if (str_starts_with($source, 'http://') || str_starts_with($source, 'https://')) {
            return redirect()->away($source);
        }

        $source = ltrim($source, '/');

        $extension = pathinfo($source, PATHINFO_EXTENSION);
        if (! $extension) {
            $extension = [
                'application/pdf' => 'pdf',
                'application/msword' => 'doc',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document' => 'docx',
                'text/plain' => 'txt',
            ][$media->mime] ?? null;
        }

        $filename = Str::slug($media->title).($extension ? '.'.$extension : '');

        if (Storage::disk('public')->exists($source)) {
            return Storage::disk('public')->download($source, $filename);
        }

        if (is_file(public_path($source))) {
            return response()->download(public_path($source), $filename);
        }

        abort(404);
    }

    public function show(Project $project)
    {
        abort_unless($project->status === 'publie', 404);

        $project->recordView();

        return view('front.projects.show', [
            'project' => $project,
            'others' => Project::published()->whereKeyNot($project->id)->latest()->take(3)->get(),
        ]);
    }
}
