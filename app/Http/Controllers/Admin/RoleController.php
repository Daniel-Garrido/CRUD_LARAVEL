<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;

class RoleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $roles = Role::latest()->get();
        
        return view('admin.roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $permissions = Permission::all();
        return view('admin.roles.create', compact('permissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validar los datos del formulario
            $request->validate([
                'name' => 'required|unique:roles,name',
                'permissions' => 'required|array',
                'permissions.*' => 'exists:permissions,id',
            ]);

            // Crear el nuevo rol
            $role = Role::create([
                'name' => $request->name,

                ]);
            
            $role->permissions()->attach($request->permissions); 

            //
            session()->flash('swal',[
                'icon' => 'success',
                'title' => 'Rol creado exitosamente',
                'text' => 'El rol ha sido creado correctamente.',
            ]);

            return redirect()->route('admin.roles.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Role $role)
    {
        //
        return view('admin.roles.show', compact('role'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Role $role)
    {
        //
    
        $permissions = Permission::all();
        return view('admin.roles.edit', compact('role', 'permissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Role $role)
    {
        $request->validate([
            'name' => 'required|unique:roles,name,' . $role->id,
            'permissions' => 'required|array',
            'permissions.*' => 'exists:permissions,id',
        ]);

        $role->update([
            'name' => $request->name,
        ]);

        $role->permissions()->sync($request->permissions);

            session()->flash('swal',[
                'icon' => 'success',
                'title' => 'Rol actualizado exitosamente',
                'text' => 'El rol ha sido actualizado correctamente.',
            ]);

        //
        return view('admin.roles.edit', compact('role'));
    }
 

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Role $role)
    {
        //
        $role->delete();

        session()->flash('swal',[
            'icon' => 'success',
            'title' => 'Rol eliminado exitosamente',
            'text' => 'El rol ha sido eliminado correctamente.',
        ]);

        return redirect()->route('admin.roles.index');

    }
}
