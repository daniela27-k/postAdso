<x-layouts::app.sidebar title="Editar Post">
    <flux:main>
        <div class="mb-6">
            <flux:heading size="xl" level="1">Editar Post</flux:heading>
            <flux:subheading>Actualiza la información del post: <b>{{ $post->title }}</b></flux:subheading>
        </div>

        <flux:card>
            <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')

                <input type="hidden" name="user_id" value="{{ $post->user_id }}">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <flux:input label="Título" name="title" :value="old('title', $post->title)" required />
                    <flux:input label="Slug" name="slug" :value="old('slug', $post->slug)" required />
                </div>

                <flux:textarea label="Resumen (Excerpt)" name="excerpt" rows="2" required>
                    {{ old('excerpt', $post->excerpt) }}
                </flux:textarea>

                <flux:textarea label="Contenido del Post" name="content" rows="10" required>
                    {{ old('content', $post->content) }}
                </flux:textarea>

                {{-- Campo imagen con vista previa --}}
                <div class="space-y-2">
                    <flux:label>Imagen del Post</flux:label>

                    {{-- Imagen actual --}}
                    @if($post->img_path)
                        <div class="mb-2">
                            <p class="text-sm text-gray-500 mb-1">Imagen actual:</p>
                            <img src="{{ Storage::url($post->img_path) }}" alt="Imagen actual"
                                class="w-48 h-32 object-cover rounded-lg border border-gray-200" />
                        </div>
                    @endif

                    <input type="file" name="image" accept="image/*" id="imageInput"
                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100" />
                    <p class="text-xs text-gray-400">Deja vacío para mantener la imagen actual.</p>

                    {{-- Vista previa nueva imagen --}}
                    <div id="previewContainer" class="hidden mt-2">
                        <p class="text-sm text-gray-500 mb-1">Nueva imagen:</p>
                        <img id="imagePreview" src="#" alt="Vista previa"
                            class="w-48 h-32 object-cover rounded-lg border border-gray-200" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <flux:select label="Categoría" name="category_id">
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ (old('category_id', $post->category_id) == $category->id) ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </flux:select>

                    <flux:input
                        type="datetime-local"
                        label="Fecha de Publicación"
                        name="published_at"
                        :value="old('published_at', $post->published_at?->format('Y-m-d\TH:i'))"
                    />

                    <div class="flex items-center md:pt-8">
                        <input type="hidden" name="is_published" value="0">
                        <flux:checkbox
                            label="¿Publicado?"
                            name="is_published"
                            value="1"
                            :checked="old('is_published', $post->is_published)"
                        />
                    </div>
                </div>

                <div class="flex gap-2 justify-end">
                    <flux:button as="a" :href="route('admin.posts.index')" variant="ghost" wire:navigate>
                        Cancelar
                    </flux:button>
                    <flux:button type="submit" variant="primary">
                        Actualizar Post
                    </flux:button>
                </div>
            </form>
        </flux:card>
    </flux:main>
</x-layouts::app.sidebar>

<script>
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