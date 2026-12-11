<?php

namespace App\Services\Selection;

use Illuminate\Support\Collection;

/**
 * Aloca as vagas de UM curso.
 *
 * 1ª etapa: cada categoria recebe seus melhores candidatos, até o limite de vagas.
 * 2ª etapa: as vagas que sobraram percorrem as arestas do grafo de redistribuição.
 */
class VacancyAllocator {

    private const PUBLIC_ORIGINS = [
        'PCD',
        'PUBLICA-AMPLA',
        'PUBLICA-PROX-EEEP',
    ];

    private const DEFAULT_ALLOCATION_ORDER = [
        'PCD',
        'PUBLICA-PROX-EEEP',
        'PRIVATE-PROX-EEEP',
        'PUBLICA-AMPLA',
        'PRIVATE-AMPLA',
    ];

    public function __construct(private RedistributionGraph $graph) {}

    /**
     * @param Collection $ranked candidatos do curso já ordenados pelos critérios de desempate
     *                           (cada item com ->origem; precisa ser uma Eloquent Collection
     *                           ou itens comparáveis por diff())
     * @param array<string, int> $vagas [categoria => qtd de vagas], na ordem em que as
     *                                  categorias são processadas
     * @return Collection aprovados
     */
    public function allocate(Collection $ranked, array $vagas): Collection {
        $aprov = $ranked->take(0); // coleção vazia do mesmo tipo
        $sobra = [];

        $orderedOrigins = $this->allocationOrder($vagas);

        foreach ($orderedOrigins as $origem) {
            $qtd = (int) ($vagas[$origem] ?? 0);
            $selected = $this->poolForCategory($ranked, $origem)
                ->diff($aprov)
                ->take(max(0, $qtd));
            $this->markSelectedBy($selected, $origem);
            $aprov = $aprov->merge($selected);
            $sobra[$origem] = $qtd - $selected->count();
        }

        foreach ($sobra as $origem => $k) {
            foreach ($this->graph->destinations($origem) as $destino) {
                if ($k <= 0) break;

                $pool = match ($destino) {
                    RedistributionGraph::GERAL => $ranked,
                    RedistributionGraph::PUBLICA_GERAL => $ranked->filter(
                        fn ($candidato) => in_array((string) $candidato->origem, self::PUBLIC_ORIGINS, true)
                    ),
                    default => $ranked->where('origem', $destino),
                };

                $extra = $pool->diff($aprov)->take($k);
                $categoriaAprovacao = $this->approvalCategory($origem, $destino);
                $this->markSelectedBy($extra, $categoriaAprovacao);
                $aprov = $aprov->merge($extra);
                $k -= $extra->count();
            }
        }

        return $aprov;
    }

    /** @param array<string,int> $vagas */
    private function allocationOrder(array $vagas): array {
        $keys = array_keys($vagas);

        $known = array_values(array_filter(
            self::DEFAULT_ALLOCATION_ORDER,
            fn ($cat) => in_array($cat, $keys, true)
        ));

        $remaining = array_values(array_filter(
            $keys,
            fn ($cat) => !in_array($cat, self::DEFAULT_ALLOCATION_ORDER, true)
        ));

        return array_merge($known, $remaining);
    }

    private function poolForCategory(Collection $ranked, string $origem): Collection {
        return match ($origem) {
            // PCD e cota regional não selecionados continuam concorrendo na ampla concorrência
            'PUBLICA-AMPLA' => $ranked->filter(fn ($c) => in_array((string) $c->origem, [
                'PUBLICA-AMPLA',
                'PUBLICA-PROX-EEEP',
                'PCD',
            ], true)),
            'PRIVATE-AMPLA' => $ranked->filter(fn ($c) => in_array((string) $c->origem, [
                'PRIVATE-AMPLA',
                'PRIVATE-PROX-EEEP',
            ], true)),
            default => $ranked->where('origem', $origem),
        };
        
    }

    private function markSelectedBy(Collection $students, string $categoria): void {
        $students->each(fn ($student) => $student->setAttribute('categoria_aprovacao', $categoria));
    }

    private function approvalCategory(string $origem, string $destino): string {
        if ($destino === RedistributionGraph::PUBLICA_GERAL) return 'PUBLICA-AMPLA';
 
        if ($destino === RedistributionGraph::GERAL) {
            return str_starts_with($origem, 'PUBLICA') || $origem === 'PCD'
                ? 'PUBLICA-AMPLA'
                : 'PRIVATE-AMPLA';
        }

        return $destino;
    }
}
