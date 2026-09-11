<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\ActivityService;

class RolePermissionController extends Controller
{
    public function getRoles()
    {
        return DB::table('roles')->get();
    }

    public function getAllPermissions()
    {
        $permissions = DB::table('permissions')->get()->groupBy('module');
        return response()->json($permissions);
    }

    public function getByRole($roleId)
    {
        $assigned = DB::table('role_permissions')
            ->join('permissions', 'role_permissions.permission_id', '=', 'permissions.id')
            ->where('role_id', $roleId)
            ->pluck('permissions.slug')
            ->toArray();

        $all = DB::table('permissions')->get()->groupBy('module');

        $modules = [];
        foreach ($all as $module => $perms) {
            $modules[] = [
                'module' => $module,
                'permissions' => $perms->map(fn($p) => [
                    'slug' => $p->slug,
                    'name' => $p->name,
                    'id' => $p->id,
                    'checked' => in_array($p->slug, $assigned)
                ])
            ];
        }

        return response()->json(['modules' => $modules]);
    }

    public function saveRolePermissions(Request $req)
    {
        $roleId = $req->role_id;
        $slugs = $req->permissions ?? [];

        DB::beginTransaction();
        try {
            DB::table('role_permissions')->where('role_id', $roleId)->delete();

            $permIds = DB::table('permissions')->whereIn('id', $slugs)->pluck('id')->toArray();

            foreach ($permIds as $pid) {
                DB::table('role_permissions')->insert([
                    'role_id' => $roleId,
                    'permission_id' => $pid
                ]);
            }

            DB::commit();
            ActivityService::log($req->portal_id,'saveRolePermissions', 'role_permissions', [ 'role_id' => $roleId,  'permission_id' => $pid  ]);
            return response()->json(['message' => 'Role permissions updated successfully']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
}
