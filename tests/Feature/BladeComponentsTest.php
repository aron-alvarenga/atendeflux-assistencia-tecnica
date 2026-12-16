<?php

namespace Tests\Feature;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class BladeComponentsTest extends TestCase
{
    public function test_button_renders_a_button_or_a_link(): void
    {
        $this->blade('<x-button variant="danger" size="sm" icon="trash">Excluir</x-button>')
            ->assertSee('<button type="button"', false)
            ->assertSee('btn-custom btn-custom-danger btn-custom-sm', false)
            ->assertSee('bi bi-trash', false)
            ->assertSee('Excluir');

        $this->blade('<x-button href="/clientes">Clientes</x-button>')
            ->assertSee('<a href="/clientes"', false)
            ->assertDontSee('<button', false);
    }

    public function test_input_shows_label_required_mark_and_old_value(): void
    {
        $this->blade('<x-input name="name" label="Nome" value="Maria" required />')
            ->assertSee('<label for="name" class="form-label-custom">', false)
            ->assertSee('form-required', false)
            ->assertSee('value="Maria"', false)
            ->assertSee('required="required"', false);
    }

    public function test_input_never_echoes_a_password_value(): void
    {
        $this->blade('<x-input name="password" type="password" value="segredo" />')
            ->assertDontSee('segredo');
    }

    public function test_input_and_select_show_validation_errors(): void
    {
        $this->shareErrors(['email' => 'E-mail inválido.', 'status' => 'Escolha um status.']);

        $this->blade('<x-input name="email" type="email" />')
            ->assertSee('is-invalid-custom', false)
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('E-mail inválido.');

        $this->blade('<x-select name="status" :options="[]" />')
            ->assertSee('is-invalid-custom', false)
            ->assertSee('Escolha um status.');
    }

    public function test_input_supports_textarea_and_groups(): void
    {
        $this->blade('<x-input name="notes" type="textarea" value="Tela quebrada" />')
            ->assertSee('<textarea', false)
            ->assertSee('Tela quebrada</textarea>', false);

        $this->blade('<x-input name="price" prepend="R$" append="BRL" />')
            ->assertSee('input-group-custom', false)
            ->assertSee('R$')
            ->assertSee('BRL');
    }

    public function test_select_marks_the_selected_option(): void
    {
        $this->blade(
            '<x-select name="status" placeholder="Selecione..." :options="$options" selected="2" />',
            ['options' => [1 => 'Aberta', 2 => 'Pronta']],
        )
            ->assertSee('<option value="" >Selecione...</option>', false)
            ->assertSee('<option value="2" selected>Pronta</option>', false)
            ->assertSee('<option value="1" >Aberta</option>', false);
    }

    public function test_card_renders_title_and_actions(): void
    {
        $this->blade("<x-card title=\"Dados\">\n<x-slot:actions><a href=\"#\">Editar</a></x-slot:actions>\nCorpo\n</x-card>")
            ->assertSee('card border-light shadow-sm p-4', false)
            ->assertSee('Dados')
            ->assertSee('Editar')
            ->assertSee('Corpo');
    }

    public function test_table_shows_rows_or_the_empty_message(): void
    {
        $this->blade('<x-table :colspan="2"><x-slot:head><th>A</th><th>B</th></x-slot:head></x-table>')
            ->assertSee('colspan="2"', false)
            ->assertSee('Nenhum registro encontrado.');

        $this->blade('<x-table><tr><td>Linha</td></tr></x-table>')
            ->assertSee('Linha')
            ->assertDontSee('Nenhum registro encontrado.');
    }

    public function test_badge_and_alert_use_the_template_classes(): void
    {
        $this->blade('<x-badge variant="success">Pronta</x-badge>')
            ->assertSee('<span class="badge-table success">Pronta</span>', false);

        $this->blade('<x-alert variant="danger" title="Erro:" dismissible>Falhou.</x-alert>')
            ->assertSee('alert-custom alert-custom-danger', false)
            ->assertSee('role="alert"', false)
            ->assertSee('data-dismiss="alert-custom"', false)
            ->assertSee('Falhou.');
    }

    public function test_modal_renders_a_bootstrap_modal(): void
    {
        $this->blade('<x-modal id="confirmar" title="Confirmar" size="lg" static>Texto<x-slot:footer>Rodapé</x-slot:footer></x-modal>')
            ->assertSee('id="confirmar"', false)
            ->assertSee('aria-labelledby="confirmar-title"', false)
            ->assertSee('data-bs-backdrop="static"', false)
            ->assertSee('modal-lg', false)
            ->assertSee('modal-footer', false);
    }

    public function test_pagination_renders_summary_and_links(): void
    {
        $paginator = new LengthAwarePaginator(range(1, 10), 35, 10, 2, ['path' => '/os']);

        $this->blade('<x-pagination :paginator="$paginator" />', ['paginator' => $paginator])
            ->assertSee('Mostrando 11 a 20 de 35 registros')
            ->assertSee('page-item active', false)
            ->assertSee('/os?page=3', false);
    }

    public function test_pagination_supports_simple_paginators(): void
    {
        $paginator = new Paginator(range(1, 10), 10, 1, ['path' => '/os']);
        $paginator->hasMorePagesWhen(true);

        $this->blade('<x-pagination :paginator="$paginator" />', ['paginator' => $paginator])
            ->assertSee('Mostrando 10 registros')
            ->assertSee('rel="next"', false);
    }

    public function test_pagination_renders_nothing_when_empty(): void
    {
        $paginator = new LengthAwarePaginator([], 0, 10);

        $this->blade('<x-pagination :paginator="$paginator" />', ['paginator' => $paginator])
            ->assertDontSee('Mostrando');
    }

    /**
     * @param  array<string, string>  $messages
     */
    private function shareErrors(array $messages): void
    {
        view()->share('errors', (new ViewErrorBag)->put('default', new MessageBag($messages)));
    }
}
