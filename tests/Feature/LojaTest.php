<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Compra;
use App\Models\Peca;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LojaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        config(['services.cloudinary' => ['cloud_name' => null, 'api_key' => null, 'api_secret' => null]]);
        $this->seed();
    }

    private function admin(): User
    {
        return User::where('email', 'admin@lojapecas.pt')->first();
    }

    private function cliente(): User
    {
        return User::where('email', 'cliente@lojapecas.pt')->first();
    }

    private function dados(array $extra = []): array
    {
        return $extra + [
            'categoria_id' => Categoria::first()->id, 'nome' => 'Filtro novo', 'referencia' => 'NOV-001',
            'marca' => 'Mann', 'compatibilidade' => 'Renault Clio', 'descricao' => 'Descrição de teste da peça.',
            'preco' => 10, 'stock' => 3,
        ];
    }

    public function test_paginas_publicas_abrem_com_destaque(): void
    {
        $peca = Peca::first();

        foreach (['/pecas', "/pecas/{$peca->id}", '/categorias', "/categorias/{$peca->categoria_id}", '/contactos'] as $url) {
            $this->get($url)->assertOk()->assertSee('Peça em destaque');
        }

        $this->get('/login')->assertOk()->assertSee('Entrar');
        $this->get('/register')->assertOk()->assertSee('Registar');
    }

    public function test_pesquisa_e_ordenacao(): void
    {
        $categoria = Categoria::where('nome', 'Filtros')->first();

        $this->get("/pecas?categoria={$categoria->id}&ordenar=preco&direcao=desc")
            ->assertOk()
            ->assertViewHas('pecas', fn ($p) => $p->pluck('referencia')->all() === ['FIL-004', 'FIL-003', 'FIL-002', 'FIL-001']);
    }

    public function test_filtros_combinados(): void
    {
        $this->get('/pecas?marca=Brembo&ordenar=preco')
            ->assertViewHas('pecas', fn ($p) => $p->pluck('referencia')->all() === ['TRV-003', 'TRV-002']);

        $this->get('/pecas?pesquisa=Golf&preco_min=50&preco_max=60&em_stock=1')
            ->assertViewHas('pecas', fn ($p) => $p->pluck('referencia')->all() === ['SUS-002']);

        $this->get('/pecas?preco_min=abc&pesquisa=inexistente')
            ->assertOk()->assertSee('0 peças encontradas');
    }

    public function test_gestao_reservada_a_administradores(): void
    {
        $this->get('/admin/pecas/create')->assertRedirect('/login');
        $this->actingAs($this->cliente())->get('/admin/pecas/create')->assertForbidden();
        $this->actingAs($this->admin())->get('/admin/pecas/create')->assertOk();
        $this->get('/admin/categorias/create')->assertOk();
    }

    public function test_crud_de_pecas_com_imagem(): void
    {
        Storage::fake('public');
        $this->actingAs($this->admin());

        $this->post('/admin/pecas', $this->dados(['imagem' => UploadedFile::fake()->create('a.jpg', 100, 'image/jpeg')]))
            ->assertSessionHasNoErrors();
        $peca = Peca::where('referencia', 'NOV-001')->firstOrFail();
        $this->assertNotNull($peca->imagem_url);

        $this->get("/admin/pecas/{$peca->id}/edit")->assertOk();
        $this->put("/admin/pecas/{$peca->id}", $this->dados(['nome' => 'Filtro alterado']))->assertSessionHasNoErrors();
        $this->assertSame('Filtro alterado', $peca->fresh()->nome);
        $this->assertNotNull($peca->fresh()->imagem_url);
        $this->get("/pecas/{$peca->id}")->assertOk();

        $this->delete("/admin/pecas/{$peca->id}")->assertRedirect('/pecas');
        $this->assertNull($peca->fresh());
    }

    public function test_validacao_de_pecas(): void
    {
        $this->actingAs($this->admin());

        $this->post('/admin/pecas', [])->assertSessionHasErrors(['nome', 'categoria_id', 'preco']);
        $this->post('/admin/pecas', $this->dados(['imagem' => UploadedFile::fake()->create('a.pdf', 10, 'application/pdf')]))
            ->assertSessionHasErrors('imagem');
        $this->post('/admin/pecas', $this->dados(['imagem' => UploadedFile::fake()->create('a.jpg', 3000, 'image/jpeg')]))
            ->assertSessionHasErrors('imagem');
    }

    public function test_envio_para_o_cloudinary(): void
    {
        config(['services.cloudinary' => ['cloud_name' => 'demo', 'api_key' => 'k', 'api_secret' => 's']]);
        Http::fake(['api.cloudinary.com/*' => Http::response(['secure_url' => 'https://res.cloudinary.com/demo/a.jpg'])]);

        $this->actingAs($this->admin())
            ->post('/admin/pecas', $this->dados(['imagem' => UploadedFile::fake()->create('a.jpg', 100, 'image/jpeg')]))
            ->assertSessionHasNoErrors();

        $this->assertSame('https://res.cloudinary.com/demo/a.jpg', Peca::where('referencia', 'NOV-001')->value('imagem_url'));
    }

    public function test_crud_de_categorias(): void
    {
        $this->actingAs($this->admin());

        $this->post('/admin/categorias', ['nome' => 'Carroçaria'])->assertSessionHasNoErrors();
        $categoria = Categoria::where('nome', 'Carroçaria')->firstOrFail();
        $this->get("/admin/categorias/{$categoria->id}/edit")->assertOk();
        $this->put("/admin/categorias/{$categoria->id}", ['nome' => 'Vidros'])->assertSessionHasNoErrors();
        $this->delete("/admin/categorias/{$categoria->id}")->assertRedirect('/categorias');
        $this->assertNull($categoria->fresh());

        $comPecas = Peca::first()->categoria;
        $this->delete("/admin/categorias/{$comPecas->id}");
        $this->assertNotNull($comPecas->fresh());
    }

    public function test_compras(): void
    {
        $peca = Peca::first();
        $this->post("/pecas/{$peca->id}/comprar", ['quantidade' => 1])->assertRedirect('/login');

        $this->actingAs($this->cliente());
        $this->get("/pecas/{$peca->id}")->assertSee('Comprar');
        $this->post("/pecas/{$peca->id}/comprar", ['quantidade' => 2])->assertRedirect('/compras');
        $this->assertSame(8, $peca->fresh()->stock);
        $this->get('/compras')->assertOk()->assertSee($peca->nome);
        $this->post("/pecas/{$peca->id}/comprar", ['quantidade' => 99])->assertSessionHas('erro');
        $this->assertSame(1, Compra::count());

        $this->actingAs($this->admin())->post("/pecas/{$peca->id}/comprar", ['quantidade' => 1])->assertForbidden();
        $this->get('/compras')->assertForbidden();

        $this->delete("/admin/pecas/{$peca->id}");
        $this->assertSame($peca->nome, Compra::first()->nome_peca);
    }

    public function test_contacto(): void
    {
        $this->post('/contactos', [])->assertSessionHasErrors(['nome', 'email', 'mensagem']);
        $this->post('/contactos', ['nome' => 'Ana', 'email' => 'ana@example.com', 'mensagem' => 'Mensagem de teste.'])
            ->assertSessionHas('sucesso');
    }

    public function test_paineis_de_administracao_e_cliente(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->actingAs($this->cliente())->get('/admin')->assertForbidden();
        $this->get('/dashboard')->assertOk()->assertSee('Compras efetuadas');

        $this->actingAs($this->admin())->get('/dashboard')->assertRedirect('/admin');
        $this->get('/admin')->assertOk()->assertSee('Painel de administração');
        $this->get('/admin/pecas?pesquisa=Brembo')->assertOk()->assertSee('TRV-002')->assertDontSee('FIL-001');
        $this->get('/admin/pecas?stock_baixo=1')->assertOk()->assertSee('Não foram encontradas peças.');
        $this->get('/admin/compras')->assertOk();
    }

    public function test_detalhe_mostra_pecas_relacionadas(): void
    {
        $peca = Peca::where('referencia', 'TRV-001')->first();

        $this->get("/pecas/{$peca->id}")->assertOk()->assertSee('Mais em Travões');
    }

    public function test_clientes_podem_vender_pecas_proprias(): void
    {
        $cliente = $this->cliente();
        $outro = User::factory()->create();
        $this->get('/vender')->assertRedirect('/login');

        $this->actingAs($cliente)->get('/vender')->assertOk()->assertSee('Ainda não publicou nenhuma peça.');
        $this->get('/vender/nova')->assertOk();
        $this->post('/vender', $this->dados())->assertSessionHasNoErrors();

        $peca = Peca::where('referencia', 'NOV-001')->firstOrFail();
        $this->assertSame($cliente->id, $peca->user_id);
        $this->get('/vender')->assertOk()->assertSee('NOV-001');
        $this->get("/pecas/{$peca->id}")->assertOk()->assertSee('Vendido por Cliente Teste')->assertSee('Esta peça é sua.');

        // Não pode comprar a própria peça
        $this->post("/pecas/{$peca->id}/comprar", ['quantidade' => 1])->assertSessionHas('erro');
        $this->assertSame(3, $peca->fresh()->stock);

        $this->put("/vender/{$peca->id}", $this->dados(['nome' => 'Filtro do cliente']))->assertSessionHasNoErrors();
        $this->assertSame('Filtro do cliente', $peca->fresh()->nome);

        // Outro cliente não pode alterar nem eliminar, mas pode comprar
        $this->actingAs($outro);
        $this->get("/vender/{$peca->id}/editar")->assertForbidden();
        $this->put("/vender/{$peca->id}", $this->dados())->assertForbidden();
        $this->delete("/vender/{$peca->id}")->assertForbidden();
        $this->post("/pecas/{$peca->id}/comprar", ['quantidade' => 1])->assertRedirect('/compras');

        // Peças da loja não pertencem a ninguém
        $loja = Peca::where('referencia', 'TRV-001')->first();
        $this->actingAs($cliente)->get("/vender/{$loja->id}/editar")->assertForbidden();

        $this->delete("/vender/{$peca->id}")->assertRedirect('/vender');
        $this->assertNull($peca->fresh());
    }

    public function test_administrador_nao_usa_a_area_de_vendedor_mas_gere_tudo(): void
    {
        $this->actingAs($this->admin())->get('/vender')->assertForbidden();

        $this->actingAs($this->cliente())->post('/vender', $this->dados())->assertSessionHasNoErrors();
        $peca = Peca::where('referencia', 'NOV-001')->firstOrFail();

        $this->actingAs($this->admin())->get('/admin/pecas?pesquisa=NOV-001')->assertOk()->assertSee('Cliente Teste');
        $this->put("/admin/pecas/{$peca->id}", $this->dados(['nome' => 'Moderada']))->assertSessionHasNoErrors();
        $this->delete("/admin/pecas/{$peca->id}")->assertRedirect('/pecas');
    }

    public function test_paginas_de_erro_em_portugues(): void
    {
        $this->get('/pecas/9999')->assertNotFound()->assertSee('Página não encontrada');
        $this->actingAs($this->cliente())->get('/admin')->assertForbidden()->assertSee('Acesso negado');
    }
}
