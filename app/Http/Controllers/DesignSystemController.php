<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Illuminate\View\View;

class DesignSystemController extends Controller
{
    public function index(Request $request): View
    {
        $this->ensureLocal();

        $rows = $this->sampleRows();
        $perPage = 5;
        $page = LengthAwarePaginator::resolveCurrentPage();

        $orders = new LengthAwarePaginator(
            $rows->forPage($page, $perPage)->values(),
            $rows->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()],
        );

        // Erros de exemplo para mostrar o estado inválido dos campos.
        view()->share('errors', (new ViewErrorBag)->put('default', new MessageBag([
            'demo_invalid' => 'Informe um e-mail válido.',
            'demo_invalid_select' => 'Selecione uma opção.',
        ])));

        return view('design-system.index', ['orders' => $orders]);
    }

    public function layout(string $layout): View
    {
        $this->ensureLocal();

        return view("design-system.layout-{$layout}");
    }

    private function ensureLocal(): void
    {
        abort_unless(app()->isLocal(), 404);
    }

    /**
     * @return Collection<int, array{number: string, customer: string, device: string, status: string, variant: string, total: string}>
     */
    private function sampleRows(): Collection
    {
        $customers = ['Ana Souza', 'Bruno Lima', 'Carla Mendes', 'Diego Rocha', 'Elaine Costa', 'Fábio Nunes'];
        $devices = ['iPhone 13', 'Galaxy S22', 'Moto G84', 'Notebook Dell', 'Redmi Note 12', 'iPad 9'];
        $statuses = [
            ['Aberta', 'info'],
            ['Aguardando aprovação', 'pending'],
            ['Em reparo', 'pending'],
            ['Pronta', 'success'],
            ['Cancelada', 'failed'],
            ['Entregue', 'neutral'],
        ];

        return collect(range(1, 23))->map(fn (int $i) => [
            'number' => sprintf('OS-%05d', 1000 + $i),
            'customer' => $customers[$i % 6],
            'device' => $devices[($i * 5) % 6],
            'status' => $statuses[$i % 6][0],
            'variant' => $statuses[$i % 6][1],
            'total' => 'R$ '.number_format(80 + $i * 37.5, 2, ',', '.'),
        ]);
    }
}
