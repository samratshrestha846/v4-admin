<?php

declare(strict_types=1);

namespace Modules\Site\Http\Requests;

use App\Concerns\DTO\RequestDTO;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class SiteAnimalDemographicsDTO implements RequestDTO
{
    public ?string $animalCategory;

    public ?int $headCount;

    public ?int $age;

    public function fromRequest(FormRequest|Request $request): self
    {
        $this->animalCategory = $request->input('animal_category') ?? null;
        $this->headCount = $request->input('head_count') ? (int) $request->input('head_count') : null;
        $this->age = $request->input('age') ? $request->input('age') : null;

        return $this;
    }

    public function toArray(): array
    {
        return [
            'animal_category' => $this->animalCategory,
            'head_count' => $this->headCount,
            'age' => $this->age,
        ];
    }
}
