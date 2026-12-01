@csrf

<div>
    <label for="categoria_id" class="block font-medium">Categoria</label>
    <select id="categoria_id" name="categoria_id" class="mt-1 w-full rounded border-gray-300">
        <option value="">Escolha uma categoria</option>
        @foreach ($categorias as $categoria)
            <option value="{{ $categoria->id }}" @selected(old('categoria_id', $peca->categoria_id ?? '') == $categoria->id)>{{ $categoria->nome }}</option>
        @endforeach
    </select>
    @error('categoria_id')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<x-campo nome="nome" rotulo="Nome" :valor="$peca->nome ?? ''" />
<x-campo nome="referencia" rotulo="Referência" :valor="$peca->referencia ?? ''" />
<x-campo nome="marca" rotulo="Marca" :valor="$peca->marca ?? ''" />
<x-campo nome="compatibilidade" rotulo="Compatibilidade" :valor="$peca->compatibilidade ?? ''" />
<x-campo nome="descricao" rotulo="Descrição" tipo="textarea" :valor="$peca->descricao ?? ''" />
<x-campo nome="preco" rotulo="Preço (€)" tipo="number" step="0.01" :valor="$peca->preco ?? ''" />
<x-campo nome="stock" rotulo="Stock" tipo="number" :valor="$peca->stock ?? 0" />

<div>
    <label for="imagem" class="block font-medium">Imagem (JPG, PNG ou WEBP, máximo 2 MB)</label>
    <input id="imagem" name="imagem" type="file" accept=".jpg,.jpeg,.png,.webp" class="mt-1 w-full">
    @error('imagem')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<button type="submit" class="rounded bg-red-600 text-white px-6 py-2">Guardar</button>
