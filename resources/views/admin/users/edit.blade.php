<x-layouts.admin>
    <div class="mb-4">

        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item HREF="{{ route('admin.users.index') }}">
                Users
            </flux:breadcrumbs.item>
            
            <flux:breadcrumbs.item>
               Editar
            </flux:breadcrumbs.item>
        </flux:breadcrumbs>

    </div>
     <form class="bg-white px-6 py-8 rounded-lg shadow-lg space-y-4" method="POST" action="{{ route('admin.users.update', $user) }}">
        @csrf
        @method('POST')
        <div class="">
            <flux:input label="Nombre de usuario" name="name" value="{{ old('name') }}" />
            <flux:input label="Email" name="email" type="email" value="{{ old('email') }}" />
            <flux:input label="Contraseña" name="password" type="password" value="{{ old('password') }}" />
            <flux:input label="Confirmar Contraseña" name="password_confirmation" type="password" value="{{ old('password_confirmation') }}" />

            
            <div class="flex justify-end">
                <flux:button type="submit" variant="primary">
                    Actualizar
                </flux:button>

            </div>
        </div>

    </form>

</x-layouts.admin>