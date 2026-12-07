# Filament – Páginas

[![Downloads](https://img.shields.io/packagist/dt/agenciafmd/filament-pages.svg?style=flat-square)](https://packagist.org/packages/agenciafmd/filament-pages)
[![Licença](https://img.shields.io/badge/license-MIT-brightgreen.svg?style=flat-square)](LICENSE.md)

Pacote de páginas institucionais para o painel administrativo (Admix), como "Política de privacidade", "Canal de privacidade", "Regulamento" e "Termos de uso". Entrega o CRUD completo de páginas (nome, slug, conteúdo em editor rico e status), com filtros, lixeira e auditoria.

## Requisitos

- PHP ^8.5
- Laravel ^12.0 | ^13.0
- Filament ^5.0
- agenciafmd/filament-admix v2.x-dev | dev-master

## Instalação

1. Instale o pacote via Composer:

```bash
composer require agenciafmd/filament-pages
```

2. Execute as migrações:

```bash
php artisan migrate
```

3. Populando o banco com dados de testes

Adicione o seeder no `database/seeders/DatabaseSeeder.php`:

```php
use Agenciafmd\Pages\Database\Seeders\PageSeeder;

$this->call([
    PageSeeder::class,
]);
```

Ou rode o seeder manualmente:

```bash
php artisan db:seed --class="Agenciafmd\Pages\Database\Seeders\PageSeeder"
```

O seeder cria as páginas "Política de privacidade", "Canal de privacidade", "Regulamento" e "Termos de uso" com conteúdo de teste.

## Ativando no painel

O pacote inclui o plugin `PagesPlugin`, que registra o `PageResource`. Adicione-o na config do Admix `config/filament-admix.php`:

```php
use Agenciafmd\Pages\PagesPlugin;

return [
    'plugins' => [
        PagesPlugin::class,
    ],
];
```

Após isso, o menu **Páginas** aparecerá no painel, com as páginas de Listar, Criar e Editar.

## Configuração

Arquivo: `config/filament-pages.php`

```php
return [
    'name' => 'Páginas',
    'navigation_group' => null,
    'navigation_sort' => 12,
];
```

| Chave | Padrão | Descrição |
|---|---|---|
| `name` | `Páginas` | Nome do pacote. |
| `navigation_group` | `null` | Grupo do menu em que o Resource aparece. |
| `navigation_sort` | `12` | Posição do item no menu. |

O pacote não publica o arquivo de config. Para sobrescrever, crie `config/filament-pages.php` no projeto; ele é mesclado com o do pacote.

Páginas excluídas há mais de 30 dias são removidas definitivamente pelo `model:prune`, agendado diariamente às 03h (os minutos vêm de `filament-admix.schedule.minutes`).

## Exibindo no site

O slug é gerado a partir do nome e é único. Busque a página ativa pelo slug e renderize o conteúdo com o accessor `front_description`:

```php
use Agenciafmd\Pages\Models\Page;

$page = Page::query()
    ->where('is_active', true)
    ->where('slug', 'politica-de-privacidade')
    ->firstOrFail();
```

```blade
<h1>{{ $page->name }}</h1>

{{ $page->front_description }}
```

O `front_description` devolve o conteúdo já renderizado pelo editor rico do Filament e, sem descrição, um parágrafo vazio.

## Permissões

O `PageResource` entra automaticamente no controle de acesso por Grupos do Admix, com as permissões de visualizar, criar, editar, excluir, restaurar e auditoria. Usuário sem grupo é administrador e tem acesso total. Não há permissões extras.

## Auditoria

O `PageResource` inclui o relation manager `Tapp\FilamentAuditing\RelationManagers\AuditsRelationManager`, exibindo o histórico de auditorias do registro (o `tapp/filament-auditing` é instalado pelo `filament-admix`).

## Licença

Este pacote é software livre e está disponível nos termos da licença MIT.
