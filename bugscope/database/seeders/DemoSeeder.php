<?php

namespace Database\Seeders;

use App\Enums\Status;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing'])) {
            throw new \RuntimeException('A demonstração requer ambiente local ou de testes.');
        }
        if (User::whereIn('email', ['demo@bugscope.test', 'ana@bugscope.test', 'leo@bugscope.test'])->exists()) {
            $this->command?->warn('Já existe uma das contas de exemplo. Os dados foram preservados.');

            return;
        }

        DB::transaction(function (): void {
            $owner = User::create(['name' => 'Alex Demo', 'email' => 'demo@bugscope.test', 'password' => 'BugScope!2026']);
            $ana = User::create(['name' => 'Ana Lima', 'email' => 'ana@bugscope.test', 'password' => Str::random(40)]);
            $leo = User::create(['name' => 'Leo Martins', 'email' => 'leo@bugscope.test', 'password' => Str::random(40)]);
            $people = [$owner, $ana, $leo, null];
            $examples = [
                ['Loja Online', 'Catálogo, pagamentos e pedidos.', [
                    'Pagamento duplicado ao confirmar pedido', 'Cupom expira antes do prazo', 'Carrinho perde a quantidade', 'Estoque demora a atualizar', 'Filtro de preço ignora o limite', 'Imagem cortada no celular', 'Cálculo do frete falha', 'Cor selecionada não aparece no resumo', 'Pedido cancelado aparece como ativo', 'Busca retorna produtos indisponíveis', 'E-mail de confirmação chega duas vezes', 'Preço promocional some na listagem',
                ]],
                ['Agenda', 'Reservas e horários de atendimento.', [
                    'Horários ocupados aparecem livres', 'Lembrete chega com atraso', 'Reserva aparece no dia seguinte', 'Calendário ignora o feriado', 'Alteração de sala não é salva', 'Cores de categorias se repetem', 'Exportação omite eventos recorrentes', 'Cancelamento não libera horário', 'Fuso horário incorreto na impressão',
                ]],
                ['Estoque', 'Entradas, saídas e inventário.', [
                    'Importação duplica produtos', 'Saldo ignora devoluções', 'Relatório não mostra fornecedor', 'Código de barras perde zero inicial', 'Alerta de estoque não dispara', 'Busca por lote falha', 'Contagem não considera filial',
                ]],
            ];
            $days = [0, 0, 0, 1, 2, 2, 2, 2, 3, 3, 4, 5, 5, 5, 6, 7, 7, 8, 9, 9, 9, 10, 11, 11, 12, 13, 16, 20];
            foreach ($examples as $i => [$name,$description,$titles]) {
                $project = $owner->projects()->create(compact('name', 'description'));
                $project->members()->attach([$ana->id, $leo->id]);
                foreach ($titles as $j => $title) {
                    $rank = $j < 7 ? $j * 3 + $i : ($j < 9 ? 21 + ($j - 7) * 2 + $i : 25 + $j - 9);
                    $when = now()->subDays($days[$rank])->subMinutes(($rank + 1) * 5);
                    $status = [Status::InProgress, Status::Open, Status::Review, Status::Resolved, Status::Open, Status::Resolved, Status::InProgress, Status::Resolved, Status::Open][$rank % 9];
                    $person = $people[$rank % 4];
                    $bug = $project->bugs()->make([
                        'title' => $title,
                        'description' => "Durante o teste de regressão em {$name}, foi observado o seguinte problema.\n\n{$title}.\n\nRepetir o cenário em uma sessão nova e comparar com a última versão estável.",
                        'priority' => ['high', 'high', 'medium', 'low', 'medium'][$rank % 5],
                        'severity' => ['critical', 'high', 'medium', 'low', 'high', 'medium', 'medium', 'low'][$rank % 8],
                        'assignee_id' => $person?->id, 'status' => $status,
                    ]);
                    $bug->reporter()->associate($ana);
                    $bug->created_at = $when;
                    $bug->updated_at = $status === Status::Open ? $when : $when->copy()->addMinutes(3);
                    $bug->save();
                    $first = $bug->changes()->make(['user_id' => $ana->id, 'current' => Status::Open]);
                    $first->created_at = $when;
                    $first->save();
                    if ($status !== Status::Open) {
                        $change = $bug->changes()->make(['user_id' => $owner->id, 'previous' => Status::Open, 'current' => $status]);
                        $change->created_at = $bug->updated_at;
                        $change->save();
                    }
                    if ($j === 0) {
                        $bug->comments()->create(['user_id' => $leo->id, 'content' => 'Consegui reproduzir na versão de testes. Vou comparar os logs das duas execuções.']);
                    }
                }
            }
        });
        $this->command?->info('Acesso local criado para demo@bugscope.test com a senha BugScope!2026');
    }
}
