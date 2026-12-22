<?php

namespace Database\Factories;

use App\Enums\ShareStatus;
use App\Enums\StudyItemType;
use App\Models\StudyItem;
use App\Models\StudyItemShare;
use App\Models\Subject;
use App\Models\User;
use App\Support\MaterialFiles;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @extends Factory<StudyItem>
 */
class StudyItemFactory extends Factory
{
    /**
     * Define the model's default state: uma nota de um estudante do curso.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'subject_id' => Subject::factory(),
            'user_id' => fn (array $attributes) => User::factory()->create([
                'course_id' => Subject::find($attributes['subject_id'])->course_id,
            ])->id,
            'parent_id' => null,
            'type' => StudyItemType::Note,
            'name' => 'Item '.fake()->unique()->numberBetween(1, 999999),
            'content' => 'Texto da nota.',
        ];
    }

    /**
     * Indicate that the item is a folder.
     */
    public function folder(): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => StudyItemType::Folder,
            'content' => null,
        ]);
    }

    /**
     * Indicate that the item is a document stored in the private disk.
     */
    public function document(string $fileName = 'resumo.pdf', string $content = 'conteúdo'): static
    {
        return $this->state(function (array $attributes) use ($fileName, $content) {
            $path = 'study-items/'.Str::random(40).'.pdf';
            Storage::disk(MaterialFiles::DISK)->put($path, $content);

            return [
                'type' => StudyItemType::Document,
                'content' => null,
                'file_path' => $path,
                'file_name' => $fileName,
                'file_size' => strlen($content),
            ];
        });
    }

    /**
     * Indicate that the item is inside a folder, with the same owner and subject.
     */
    public function in(StudyItem $folder): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => $folder->user_id,
            'subject_id' => $folder->subject_id,
            'parent_id' => $folder->id,
        ]);
    }

    /**
     * Indicate that a user was invited to the item.
     */
    public function sharedWith(User $user, ShareStatus $status = ShareStatus::Accepted): static
    {
        return $this->afterCreating(fn (StudyItem $item) => (new StudyItemShare)->forceFill([
            'study_item_id' => $item->id,
            'user_id' => $user->id,
            'email' => $user->email,
            'status' => $status,
            'invited_at' => now(),
        ])->save());
    }
}
