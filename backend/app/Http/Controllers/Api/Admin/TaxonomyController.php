<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\Service;
use App\Models\Speciality;
use App\Models\Sport;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class TaxonomyController extends Controller
{
    public function sportsIndex(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('q', ''));

        $sportsQuery = Sport::query()
            ->withCount('salles')
            ->latest();

        if ($search !== '') {
            $sportsQuery->whereRaw('LOWER(title) LIKE ?', ['%' . mb_strtolower($search) . '%']);
        }

        return response()->json([
            'sports' => $sportsQuery->paginate(10),
            'search' => $search,
            'iconOptions' => [
                'fa-person-running' => 'Running',
                'fa-dumbbell' => 'Fitness',
                'fa-basketball' => 'Basketball',
                'fa-futbol' => 'Football',
                'fa-person-swimming' => 'Swimming',
                'fa-person-biking' => 'Cycling',
                'fa-hands-praying' => 'Yoga',
                'fa-hand-fist' => 'Combat',
            ],
        ]);
    }

    public function sportsStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'icon' => ['required', 'string', 'max:255'],
        ]);

        $sport = Sport::create($validated);

        return response()->json([
            'message' => 'Sport created successfully.',
            'sport' => $sport,
        ], 201);
    }

    public function sportsUpdate(Request $request, Sport $sport): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'icon' => ['required', 'string', 'max:255'],
        ]);

        $sport->update($validated);

        return response()->json([
            'message' => 'Sport updated successfully.',
            'sport' => $sport->fresh(),
        ]);
    }

    public function sportsDestroy(Sport $sport): JsonResponse
    {
        if ($sport->salles()->exists()) {
            return response()->json([
                'message' => 'This sport is still assigned to some salles and can not be deleted.',
            ], 422);
        }

        $sport->delete();

        return response()->json([
            'message' => 'Sport deleted successfully.',
        ]);
    }

    public function servicesIndex(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('q', ''));

        $servicesQuery = Service::query()
            ->withCount('salles')
            ->latest();

        if ($search !== '') {
            $servicesQuery->whereRaw('LOWER(title) LIKE ?', ['%' . mb_strtolower($search) . '%']);
        }

        return response()->json([
            'services' => $servicesQuery->paginate(10),
            'search' => $search,
        ]);
    }

    public function servicesStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255', Rule::unique('services', 'title')],
        ]);

        $service = Service::create($validated);

        return response()->json([
            'message' => 'Service created successfully.',
            'service' => $service,
        ], 201);
    }

    public function servicesUpdate(Request $request, Service $service): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255', Rule::unique('services', 'title')->ignore($service->id)],
        ]);

        $service->update($validated);

        return response()->json([
            'message' => 'Service updated successfully.',
            'service' => $service->fresh(),
        ]);
    }

    public function servicesDestroy(Service $service): JsonResponse
    {
        if ($service->salles()->exists()) {
            return response()->json([
                'message' => 'This service is still assigned to some salles.',
            ], 422);
        }

        $service->delete();

        return response()->json([
            'message' => 'Service deleted successfully.',
        ]);
    }

    public function specialitiesIndex(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('q', ''));

        $specialitiesQuery = Speciality::query()
            ->withCount('coaches')
            ->latest();

        if ($search !== '') {
            $specialitiesQuery->whereRaw('LOWER(title) LIKE ?', ['%' . mb_strtolower($search) . '%']);
        }

        return response()->json([
            'specialities' => $specialitiesQuery->paginate(10),
            'search' => $search,
        ]);
    }

    public function specialitiesStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255', Rule::unique('specialities', 'title')],
        ]);

        $speciality = Speciality::create($validated);

        return response()->json([
            'message' => 'Speciality created successfully.',
            'speciality' => $speciality,
        ], 201);
    }

    public function specialitiesUpdate(Request $request, Speciality $speciality): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255', Rule::unique('specialities', 'title')->ignore($speciality->id)],
        ]);

        $speciality->update($validated);

        return response()->json([
            'message' => 'Speciality updated successfully.',
            'speciality' => $speciality->fresh(),
        ]);
    }

    public function specialitiesDestroy(Speciality $speciality): JsonResponse
    {
        if ($speciality->coaches()->exists()) {
            return response()->json([
                'message' => 'This speciality is still assigned to some coaches.',
            ], 422);
        }

        $speciality->delete();

        return response()->json([
            'message' => 'Speciality deleted successfully.',
        ]);
    }

    public function equipmentsIndex(Request $request): JsonResponse
    {
        $search = trim((string) $request->query('q', ''));

        $equipmentsQuery = Equipment::query()
            ->withCount('salles')
            ->latest();

        if ($search !== '') {
            $searchTerm = '%' . mb_strtolower($search) . '%';
            $equipmentsQuery->where(function ($query) use ($searchTerm): void {
                $query->whereRaw('LOWER(name) LIKE ?', [$searchTerm])
                    ->orWhereRaw('LOWER(category) LIKE ?', [$searchTerm]);
            });
        }

        return response()->json([
            'equipments' => $equipmentsQuery->paginate(10),
            'search' => $search,
            'categoryOptions' => $this->categoryOptions(),
        ]);
    }

    public function equipmentsStore(Request $request): JsonResponse
    {
        $validated = $this->validateEquipment($request);
        $validated['image'] = $request->file('image')->store('equipments', 'public');

        $equipment = Equipment::create($validated);

        return response()->json([
            'message' => 'Equipment created successfully.',
            'equipment' => $equipment,
        ], 201);
    }

    public function equipmentsUpdate(Request $request, Equipment $equipment): JsonResponse
    {
        $validated = $this->validateEquipment($request, $equipment->id);

        if ($request->hasFile('image')) {
            if ($equipment->image) {
                Storage::disk('public')->delete($equipment->image);
            }

            $validated['image'] = $request->file('image')->store('equipments', 'public');
        } else {
            unset($validated['image']);
        }

        $equipment->update($validated);

        return response()->json([
            'message' => 'Equipment updated successfully.',
            'equipment' => $equipment->fresh(),
        ]);
    }

    public function equipmentsDestroy(Equipment $equipment): JsonResponse
    {
        if ($equipment->salles()->exists()) {
            return response()->json([
                'message' => 'This equipment is still used by one or more salles.',
            ], 422);
        }

        if ($equipment->image) {
            Storage::disk('public')->delete($equipment->image);
        }

        $equipment->delete();

        return response()->json([
            'message' => 'Equipment deleted successfully.',
        ]);
    }

    private function validateEquipment(Request $request, ?int $ignoreId = null): array
    {
        $categoryKeys = array_keys($this->categoryOptions());

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'in:' . implode(',', $categoryKeys)],
            'image' => [
                $ignoreId ? 'nullable' : 'required',
                'image',
                'max:4096',
            ],
        ]);
    }

    private function categoryOptions(): array
    {
        return [
            'cardio' => 'Cardio Machines',
            'free_weights' => 'Free Weights',
            'machines' => 'Resistance Machines',
            'accessories' => 'Accessories & Mats',
        ];
    }
}
