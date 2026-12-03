# Loja de Peças para Carros

Projeto individual da unidade curricular de Aplicações Centradas em Redes. Aplicação web em Laravel (MVC) com base de dados MySQL para consultar, gerir e comprar peças para automóveis.

## Funcionalidades

- Listagem e detalhe públicos de peças e categorias
- Pesquisa por texto, filtros por categoria, marca, preço e stock, ordenação ascendente/descendente e paginação
- Peças relacionadas da mesma categoria no detalhe de cada peça
- Destaque aleatório de uma peça nas páginas públicas
- Autenticação com Laravel Breeze
- Utilizadores autenticados podem comprar peças e consultar as suas compras
- Clientes podem publicar peças para venda e editar ou eliminar apenas as suas (não podem comprar as próprias)
- Administradores gerem peças e categorias (não efetuam compras)
- Painel de administração com estatísticas, alertas de stock baixo, listagem de peças e compras dos clientes
- Painel do cliente com resumo das suas compras
- Imagens por URL ou por upload (Cloudinary)
- Página de contactos com formulário
- Interface em português, adaptada a diferentes tamanhos de ecrã

## Modelos

- `Categoria` tem muitas `Peca` (1 para N)
- `Compra` pertence a um `User` e a uma `Peca`

## Instalação local

Requisitos: PHP 8.2+, Composer, Node.js e MySQL.

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Criar a base de dados `loja_pecas`, configurar as variáveis `DB_*` no ficheiro `.env` e executar:

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

Os utilizadores de teste são criados por `database/seeders/DatabaseSeeder.php`.

## Variáveis opcionais

| Variável | Utilização |
|---|---|
| `CLOUDINARY_CLOUD_NAME`, `CLOUDINARY_API_KEY`, `CLOUDINARY_API_SECRET` | Upload de imagens para o Cloudinary. Sem estes valores, as imagens são guardadas localmente. |
| `MYSQL_ATTR_SSL_CA` | Certificado CA para a ligação segura ao MySQL do Aiven |

## Testes

Os testes usam uma base de dados SQLite em memória (é necessária a extensão `pdo_sqlite`).

```bash
php artisan test
```

## Publicação

O `Dockerfile` prepara a aplicação para o Render, com a base de dados no Aiven. No arranque são executadas as migrações e o seeder.
