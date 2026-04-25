<x-layouts.admin>
    <div class="mb-4">

        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item>
                Categorias
            </flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Post</flux:breadcrumbs.item>
        </flux:breadcrumbs>

    </div>


    <form class="bg-white px-6 py-8 rounded-lg shadow-lg space-y-4" method="POST" action="{{ route('admin.categories.store') }}">
        @method('PUT')
        @csrf
        <div class="">
            <flux:input label="Nombre de usuario" name="name" value="{{ old('name') }}" />
            <div class="flex justify-end">
                <flux:button type="submit" variant="primary">
                    Guardar
                </flux:button>

            </div>
        </div>

    </form>

</x-layouts.admin>
