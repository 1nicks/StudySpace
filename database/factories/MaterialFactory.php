<?php

namespace Database\Factories;

use App\Enums\MaterialType;
use App\Models\Material;
use App\Models\Subject;
use App\Support\MaterialFiles;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * @extends Factory<Material>
 */
class MaterialFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $number = fake()->unique()->numberBetween(1, 999999);

        return [
            'subject_id' => Subject::factory(),
            'type' => MaterialType::Link,
            'title' => "Material {$number}",
            'description' => null,
            'url' => "https://example.com/{$number}",
            'position' => $number,
            'is_active' => true,
        ];
    }

    /**
     * Indicate that the material is a text.
     */
    public function text(string $content = 'Texto do material.'): static
    {
        return $this->state(fn (array $attributes) => [
            'type' => MaterialType::Text,
            'url' => null,
            'content' => $content,
        ]);
    }

    /**
     * Indicate that the material is a file stored in the private disk.
     */
    public function file(string $name = 'apostila.pdf', string $content = 'conteúdo'): static
    {
        return $this->state(function (array $attributes) use ($name, $content) {
            $path = 'materials/'.Str::random(40).'.pdf';
            Storage::disk(MaterialFiles::DISK)->put($path, $content);

            return [
                'type' => MaterialType::File,
                'url' => null,
                'file_path' => $path,
                'file_name' => $name,
                'file_size' => strlen($content),
            ];
        });
    }

    /**
     * Indicate that the material is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }
}
