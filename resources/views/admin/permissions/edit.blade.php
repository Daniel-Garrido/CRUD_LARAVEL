<x-layouts.admin>

    <div class="mb-4">

        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item href="{{ route('admin.permissions.index') }}">
              Permisos
            </flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Post</flux:breadcrumbs.item>
        </flux:breadcrumbs>

        <a class="btn btn-blue text-xs" href="{{ route('admin.permissions.create') }}">
           Editar
        </a>
    </div>

       <form class="bg-white px-6 py-8 rounded-lg shadow-lg space-y-4" method="POST"
        action="{{ route('admin.roles.update', $role) }}">
        
        @csrf
        @method('PUT')

        <div class="">
            <flux:input label="Nombre de usuario" name="name" value="{{ old('name', $role->name) }}" />
            <div>
                <p class="text-sm text-body font-medium mb-2">
                    Permisos
                </p>
                <ul>
                    @foreach ($permissions as $permission)
                        <li>
                            <label class="flex items-center space-x-2">
                                <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                    @checked(in_array($permission->id, old('permissions', [$role->permissions->pluck('id')->toArray()]))) class="form-checkbox">
                                <span class="ml-2">{{ $permission->name }}</span>
                            </label>
                        </li>
                </ul>
            </div>
            <div class="flex justify-end">
                <flux:button type="submit" variant="primary">
                  Actualizar
                </flux:button>

            </div>
        </div>

    </form>

</x-layouts.admin>
