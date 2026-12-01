<?php

declare(strict_types=1);

use ARKEcosystem\Foundation\Blog\Models\Article;
use ARKEcosystem\Foundation\Blog\Support\ArticleBody;

it('renders alert tags as alert components', function () {
    $html = ArticleBody::render("Intro\n\n<x-alert type=\"warning\">Be **careful**</x-alert>\n\nOutro");

    expect($html)
        ->toContain('<p>Intro</p>')
        ->toContain('alert-wrapper alert-warning')
        ->toContain('<strong>careful</strong>')
        ->toContain('<p>Outro</p>')
        ->not->toContain('<x-alert')
        ->not->toContain('ARTICLE-ALERT-')
        ->not->toContain('<p><div');
});

it('renders an inline alert tag', function () {
    $html = ArticleBody::render('Before <x-alert type="info">Inline</x-alert> after');

    expect($html)
        ->toContain('alert-wrapper alert-info')
        ->toContain('Inline')
        ->not->toContain('<x-alert');
});

it('maps the danger type to error', function () {
    expect(ArticleBody::render('<x-alert type="danger">Oops</x-alert>'))
        ->toContain('alert-wrapper alert-error');
});

it('falls back to info for unknown types', function () {
    expect(ArticleBody::render('<x-alert type="unknown">Text</x-alert>'))
        ->toContain('alert-wrapper alert-info');
});

it('uses the title attribute when given', function () {
    expect(ArticleBody::render('<x-alert type="hint" title="Did you know?">Text</x-alert>'))
        ->toContain('Did you know?');
});

it('does not compile blade from the article body', function () {
    $html = ArticleBody::render("{{ 1 + 1 }}\n\n<x-alert type=\"info\">{{ 2 + 2 }} @php echo 'x'; @endphp</x-alert>");

    expect($html)
        ->toContain('{{ 1 + 1 }}')
        ->toContain('{{ 2 + 2 }}')
        ->toContain('@php')
        ->not->toContain('>4<');
});

it('renders the article body with alerts', function () {
    $article = Article::factory()->create([
        'body' => '<x-alert type="success">Done</x-alert>',
    ]);

    expect($article->renderedBody())->toContain('alert-wrapper alert-success');
});
