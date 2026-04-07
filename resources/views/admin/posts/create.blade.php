<x-layouts::app.sidebar title="Crear Nuevo Post">
    <flux:main>
        <div class="mb-6">
            <flux:heading size="xl" level="1">Crear Nuevo Post</flux:heading>
            <flux:subheading>Completa todos los campos requeridos para el blog.</flux:subheading>
        </div>

        <flux:card>
            <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <input type="hidden" name="user_id" value="{{ auth()->id() }}">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:input label="Título" name="title" :value="old('title')" required />
                    <flux:input label="Slug" name="slug" :value="old('slug')" required />
                </div>

                <flux:textarea label="Resumen (Excerpt)" name="excerpt" :value="old('excerpt')" rows="2" required />
                <flux:textarea label="Contenido del Post" name="content" rows="10" :value="old('content')" required />

                {{-- Campo imagen con vista previa --}}
                <div class="space-y-2">
                    <flux:label>Imagen del Post</flux:label>
                    <input type="file" name="image" accept="image/*" id="imageInput"
                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100" />
                    {{-- Vista previa --}}
                    <div id="previewContainer" class="hidden mt-2">
                        <p class="text-sm text-gray-500 mb-1">Vista previa:</p>
                        <img id="imagePreview" src="#" alt="Vista previa"
                            class="w-48 h-32 object-cover rounded-lg border border-gray-200" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <flux:select label="Categoría" name="category_id">
                        <option value="" disabled selected>Selecciona una categoría</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </flux:select>

                    <flux:input type="datetime-local" label="Fecha de Publicación" name="published_at" :value="old('published_at')" />

                    <div class="flex items-center md:pt-8">
                        <input type="hidden" name="is_published" value="0">
                        <flux:checkbox label="¿Publicar inmediatamente?" name="is_published" value="1" :checked="old('is_published')" />
                    </div>
                </div>

                <div class="flex gap-2 justify-end">
                    <flux:button as="a" :href="route('admin.posts.index')" variant="ghost" wire:navigate>
                        Cancelar
                    </flux:button>
                    <flux:button type="submit" variant="primary">
                        Guardar Post
                    </flux:button>
                </div>
            </form>
        </flux:card>
    </flux:main>
</x-layouts::app.sidebar>

<script>
    // Auto slug
    document.querySelector('input[name="title"]').addEventListener('input', function() {
        let slug = this.value.toLowerCase()
            .replace(/[^\w ]+/g, '')
            .replace(/ +/g, '-');
        document.querySelector('input[name="slug"]').value = slug;
    });

    // Vista previa de imagen
    document.getElementById('imageInput').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('imagePreview').src = e.target.result;
                document.getElementById('previewContainer').classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    });
</script>