<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        return response()->json(Profile::with('modules')->get());
    }

    private function syncModules($profile, $modulesData)
    {
        if (!is_array($modulesData)) {
            $profile->modules()->sync([]);
            return;
        }

        $syncData = [];
        foreach ($modulesData as $mod) {
            if (is_array($mod) && isset($mod['id'])) {
                $syncData[$mod['id']] = [
                    'can_read' => $mod['can_read'] ?? true,
                    'can_create' => $mod['can_create'] ?? false,
                    'can_edit' => $mod['can_edit'] ?? false,
                    'can_delete' => $mod['can_delete'] ?? false,
                ];
            } else if (is_numeric($mod)) {
                $syncData[$mod] = [
                    'can_read' => true,
                    'can_create' => false,
                    'can_edit' => false,
                    'can_delete' => false,
                ];
            }
        }
        $profile->modules()->sync($syncData);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'keyname' => 'required|string|max:255|unique:profiles,keyname',
            'modules' => 'nullable|array',
            'modules.*.id' => 'required_with:modules.*.can_read|exists:modules,id',
        ]);

        $profile = Profile::create([
            'name' => $validated['name'],
            'keyname' => $validated['keyname']
        ]);

        $this->syncModules($profile, $request->input('modules', []));

        return response()->json($profile->load('modules'), 201);
    }

    public function update(Request $request, $id)
    {
        $profile = Profile::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'keyname' => 'required|string|max:255|unique:profiles,keyname,'.$id,
            'modules' => 'nullable|array',
            'modules.*.id' => 'required_with:modules.*.can_read|exists:modules,id',
        ]);

        $profile->update([
            'name' => $validated['name'],
            'keyname' => $validated['keyname']
        ]);

        $this->syncModules($profile, $request->input('modules', []));

        return response()->json($profile->load('modules'));
    }

    public function destroy($id)
    {
        $profile = Profile::findOrFail($id);
        $profile->delete();
        return response()->json(['message' => 'Profile deleted successfully']);
    }
}
