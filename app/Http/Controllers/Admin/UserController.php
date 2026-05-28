<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::paginate(10);
        return view('admin.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();

        //
        return view('admin.users.create', compact('roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            
            // Validación para los roles (opcional)
            'roles' => 'nullable|array',
            'roles.*' => 'exists:roles,id',
        ]);

        $data['password'] = bcrypt($data['password']);
        $user =User::create($data);

        // Asignar roles al usuario si se han seleccionado
        if(isset($data['roles'])){
            $user->roles()->attach($data['roles']);
        }

        session()->flash('swal', [
            'icon' => 'success',
            'title' => 'User created successfully',
            'text' => 'The user has been created successfully.',
        ]);

        return redirect()->route('admin.users.edit', $user);

    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
        return view('admin.users.show', compact('user'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $roles = Role::all();
        //
        return view('admin.users.edit', compact('user', 'roles'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        //
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];

        // Solo actualizamos la contraseña si se ha proporcionado una nueva
        if(isset($data['password'])){
            $user->password = bcrypt($data['password']);
        }

        $user->save();

        $user->roles()->sync($request->input('roles', []));


        Session()->flash('swal', [
            'icon' => 'success',
            'title' => 'User updated successfully',
            'text' => 'The user has been updated successfully.',
        ]);

        return redirect()->route('admin.users.edit', $user);
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
        //
        $user->delete();

        Session()->flash('swal', [
            'icon' => 'success',
            'title' => 'User deleted successfully',
            'text' => 'The user has been deleted successfully.',
        ]);

    }
}
