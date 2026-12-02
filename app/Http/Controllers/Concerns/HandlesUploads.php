<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

trait HandlesUploads
{
    /**
     * Règles d’un champ image qui accepte soit un fichier téléversé,
     * soit le chemin d’un média déjà présent dans la médiathèque.
     *
     * @return array<int, mixed>
     */
    protected function imageUploadRules(int $maxKo = 4096): array
    {
        return [
            'nullable',
            function (string $attribute, mixed $value, \Closure $fail) use ($maxKo): void {
                if (is_string($value)) {
                    if (mb_strlen($value) > 255) {
                        $fail('Le chemin du média est trop long.');
                    }

                    return;
                }

                if (! $value instanceof UploadedFile) {
                    return;
                }

                $validator = Validator::make(
                    ['image' => $value],
                    ['image' => ['image', 'max:'.$maxKo]]
                );

                if ($validator->fails()) {
                    foreach ($validator->errors()->all() as $message) {
                        $fail($message);
                    }
                }
            },
        ];
    }

    /**
     * Détermine le chemin final d’une image : nouveau fichier téléversé,
     * ou média choisi dans la médiathèque.
     */
    protected function resolveUpload(Request $request, string $field, string $folder = 'uploads', ?string $current = null): ?string
    {
        $file = $request->file($field);

        if ($file instanceof UploadedFile) {
            $this->deleteFile($current);

            return $this->storeFile($file, $folder);
        }

        $value = $request->input($field);

        if (is_string($value) && $value !== '') {
            return $value;
        }

        if ($request->has($field)) {
            return null;
        }

        return $current;
    }

    protected function storeFile(?UploadedFile $file, string $folder = 'uploads'): ?string
    {
        if (! $file) {
            return null;
        }

        $name = Str::random(20).'-'.Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        $extension = $file->getClientOriginalExtension();
        $filename = $extension ? "{$name}.{$extension}" : $name;

        return $file->storeAs($folder, $filename, 'public');
    }

    protected function deleteFile(?string $path): void
    {
        if (blank($path) || Str::startsWith($path, ['images/', 'build/'])) {
            return;
        }

        if (Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }
}
