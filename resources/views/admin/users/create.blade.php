<x-layouts.admin>
    <div class="mb-4">

        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item HREF="{{ route('admin.users.index') }}">
                Users
            </flux:breadcrumbs.item>
            
            <flux:breadcrumbs.item>
                Nuevo
            </flux:breadcrumbs.item>
        </flux:breadcrumbs>

    </div>
        <form class="bg-white px-6 py-8 rounded-lg shadow-lg space-y-4" method="POST" action="{{ route('admin.users.store') }}">
        @method('POST')
        @csrf
        <div class="">
            <flux:input label="Nombre de usuario" name="name" value="{{ old('name') }}" />
            <flux:input label="Email" name="email" type="email" value="{{ old('email') }}" />
            <flux:input label="Contraseña" name="password" type="password" value="{{ old('password') }}" />
            <flux:input label="Confirmar Contraseña" name="password_confirmation" type="password" value="{{ old('password_confirmation') }}" />

            <div class="mt-4">
            <p class="mb-2 font-semibold text-gray-700">Asignar Roles</p>
            <ul class="space-y-2">
                @foreach($roles as $role)
                    <li>
                        <flux:checkbox label="{{ $role->name }}" name="roles[]" value="{{ $role->id }}" />
                    </li>
                @endforeach
            </ul>
            </div>
            
            <div class="flex justify-end">
                <flux:button type="submit" variant="primary">
                    Guardar
                </flux:button>

            </div>
        </div>

    </form>

    
</x-layouts.admin>