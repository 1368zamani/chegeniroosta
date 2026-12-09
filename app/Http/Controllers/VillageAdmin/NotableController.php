<?php

namespace App\Http\Controllers\VillageAdmin;

use App\Http\Controllers\Controller;
use App\Models\Village;
use App\Models\VillageNotable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NotableController extends Controller
{
    public function index($villageId)
    {
        $village = $this->authorizeVillage($villageId);
        $notables = VillageNotable::where('village_id', $village->id)
            ->orderBy('sort_order')->orderBy('id')->get();

        return view('admin.village.notables.index', compact('village', 'notables'));
    }

    public function create($villageId)
    {
        $village = $this->authorizeVillage($villageId);

        return view('admin.village.notables.form', compact('village'));
    }

    public function store(Request $request, $villageId)
    {
        $village = $this->authorizeVillage($villageId);
        $data = $this->validated($request);
        $data['village_id'] = $village->id;
        $data['is_active'] = $request->boolean('is_active', true);
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('village-notables/' . $village->id, 'public');
        }

        VillageNotable::create($data);

        return redirect()->route('admin.village.notables.index', $village->id)
            ->with('success', 'شخصیت جدید اضافه شد.');
    }

    public function edit($villageId, $id)
    {
        $village = $this->authorizeVillage($villageId);
        $notable = VillageNotable::where('village_id', $village->id)->findOrFail($id);

        return view('admin.village.notables.form', compact('village', 'notable'));
    }

    public function update(Request $request, $villageId, $id)
    {
        $village = $this->authorizeVillage($villageId);
        $notable = VillageNotable::where('village_id', $village->id)->findOrFail($id);
        $data = $this->validated($request);
        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        if ($request->hasFile('photo')) {
            if ($notable->photo && Storage::disk('public')->exists($notable->photo)) {
                Storage::disk('public')->delete($notable->photo);
            }
            $data['photo'] = $request->file('photo')->store('village-notables/' . $village->id, 'public');
        }

        $notable->update($data);

        return redirect()->route('admin.village.notables.index', $village->id)
            ->with('success', 'اطلاعات شخصیت به‌روزرسانی شد.');
    }

    public function destroy($villageId, $id)
    {
        $village = $this->authorizeVillage($villageId);
        $notable = VillageNotable::where('village_id', $village->id)->findOrFail($id);

        if ($notable->photo && Storage::disk('public')->exists($notable->photo)) {
            Storage::disk('public')->delete($notable->photo);
        }

        $notable->delete();

        return back()->with('success', 'شخصیت حذف شد.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'role_preset' => 'nullable|string|max:100',
            'role_custom' => 'nullable|string|max:100',
            'bio'         => 'nullable|string|max:5000',
            'photo'       => 'nullable|image|max:4096',
            'sort_order'  => 'nullable|integer',
        ]);

        $preset = $data['role_preset'] ?? '';
        $data['role'] = $preset === '__custom__'
            ? trim((string) ($data['role_custom'] ?? ''))
            : trim((string) $preset);

        unset($data['role_preset'], $data['role_custom']);

        return $data;
    }

    private function authorizeVillage($villageId): Village
    {
        $village = Village::findOrFail($villageId);
        if (!auth()->user()->canManageVillage($village)) abort(403);

        return $village;
    }
}
