<x-layouts.admin>
    <div class="mb-4">

        <flux:breadcrumbs>
            <flux:breadcrumbs.item href="{{ route('admin.dashboard') }}">Dashboard</flux:breadcrumbs.item>
            <flux:breadcrumbs.item HREF="{{ route('admin.posts.index') }}">
                Post
            </flux:breadcrumbs.item>
            <flux:breadcrumbs.item>Nuevo</flux:breadcrumbs.item>
        </flux:breadcrumbs>

    </div>


    <form class="bg-white px-6 py-8 rounded-lg shadow-lg space-y-4" method="POST"
        action="{{ route('admin.posts.store') }}">

        @csrf
        <div class="">
            <flux:input label="Titulo" name="title" value="{{ old('title') }}" />
            
            <flux:input label="Contenido" name="slug" id="slug" value="{{ old('slug') }}" oninput="string_to_slug(this.value, '#slug')" />
            
            <flux:select label="categoria" name="category_id">
                @foreach ($categories as $category)
                    <flux:select.option value="{{ $category->id }}">
                        {{ $category->name }}
                    </flux:select.option>
                @endforeach
            </flux:select>



            <div class="flex justify-end">
                <flux:button type="submit" variant="primary">
                    Guardar
                </flux:button>

            </div>
        </div>

    </form>

   
</x-layouts.admin>
