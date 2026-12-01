@csrf

<x-campo nome="nome" rotulo="Nome" :valor="$categoria->nome ?? ''" />
<x-campo nome="descricao" rotulo="Descrição" tipo="textarea" :valor="$categoria->descricao ?? ''" />

<button type="submit" class="rounded bg-red-600 text-white px-6 py-2">Guardar</button>
