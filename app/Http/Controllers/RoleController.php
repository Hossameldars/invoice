<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
      $roles = Role::all();
        
        return view('Dashboard.Role.index',compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

      return view('Dashboard.Role.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
      $role = Role::find($id);
$rolePermissions = Permission::join("role_has_permissions","role_has_permissions.permission_id","=","permissions.id")
->where("role_has_permissions.role_id",$id)
->get();
return view('Dashboard.Role.show',compact('role','rolePermissions'));
    
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $role = Role::find($id);
$permission = Permission::get();
$rolePermissions = DB::table("role_has_permissions")->where("role_has_permissions.role_id",$id)
->pluck('role_has_permissions.permission_id','role_has_permissions.permission_id')
->all();
return view('Dashboard.Role.edit',compact('role','permission','rolePermissions'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, string $id)
    {
        $this->validate($request, [
            'name' => 'required|unique:roles,name,' . $id,
            'permission' => 'required|array',
        ]);

        $role = Role::find($id);
        $role->name = $request->input('name');
        $role->save();

        // **الحل الأول: تحويل IDs إلى أسماء**
        $permissionNames = Permission::whereIn('id', $request->input('permission'))
            ->pluck('name')
            ->toArray();
        
        $role->syncPermissions($permissionNames);

        // **أو الحل الثاني: استخدام givePermissionTo و revokePermissionTo**
        /*
        // إزالة جميع الصلاحيات الحالية
        $role->permissions()->detach();
        
        // إضافة الصلاحيات الجديدة
        $permissions = Permission::whereIn('id', $request->input('permission'))->get();
        foreach ($permissions as $permission) {
            $role->givePermissionTo($permission->name);
        }
        */

        return redirect()->route('roles.index')
            ->with('edit', 'تم تحديث الصلاحية بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
