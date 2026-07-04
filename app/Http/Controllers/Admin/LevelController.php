<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ExpertLevel;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;

class LevelController extends Controller
{
    public function index()
    {
        return view('admin.levels.index', [
            'levels' => ExpertLevel::withCount('experts')->orderBy('sort_order')->get(),
            'badgeClasses' => $this->badgeClasses(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validateLevel($request);
        $validated['key'] = $this->makeKey($validated['key'] ?? null, $validated['name_en']);
        $this->ensureKeyIsAvailable($validated['key']);
        $validated['is_active'] = $request->boolean('is_active', true);

        ExpertLevel::create($validated);

        return back()->with('success', 'تم إضافة المستوى بنجاح.');
    }

    public function update(Request $request, ExpertLevel $level)
    {
        $validated = $this->validateLevel($request, $level);
        $validated['key'] = $this->makeKey($validated['key'] ?? null, $validated['name_en']);
        $this->ensureKeyIsAvailable($validated['key'], $level);
        $validated['is_active'] = $request->boolean('is_active');

        $level->update($validated);

        return back()->with('success', 'تم تحديث بيانات المستوى.');
    }

    private function validateLevel(Request $request, ?ExpertLevel $level = null): array
    {
        return $request->validate([
            'key' => [
                'nullable',
                'string',
                'max:80',
                Rule::unique('expert_levels', 'key')->ignore($level),
            ],
            'name_ar' => 'required|string|max:120',
            'name_en' => 'required|string|max:120',
            'description' => 'nullable|string|max:800',
            'best_for' => 'nullable|string|max:500',
            'min_completed_bookings' => 'nullable|integer|min:0|max:100000',
            'min_rating' => 'nullable|numeric|min:0|max:5',
            'badge_class' => ['required', Rule::in(array_keys($this->badgeClasses()))],
            'sort_order' => 'required|integer|min:0|max:999',
        ]);
    }

    private function makeKey(?string $key, string $name): string
    {
        $base = Str::slug($key ?: $name);

        return $base !== '' ? $base : 'level-' . Str::random(6);
    }

    private function ensureKeyIsAvailable(string $key, ?ExpertLevel $level = null): void
    {
        $exists = ExpertLevel::where('key', $key)
            ->when($level, fn ($query) => $query->whereKeyNot($level->id))
            ->exists();

        if ($exists) {
            throw ValidationException::withMessages([
                'key' => 'كود المستوى مستخدم بالفعل.',
            ]);
        }
    }

    private function badgeClasses(): array
    {
        return [
            'level-new' => 'موثق جديد',
            'level-specialist' => 'متخصص',
            'level-pro' => 'احترافي',
            'level-top' => 'ذهبي',
            'level-elite' => 'نخبة',
            'level-master' => 'ماستر',
        ];
    }
}
