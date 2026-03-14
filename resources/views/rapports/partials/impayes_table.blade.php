<div class="table-responsive">
    <table class="table table-hover align-middle mb-0">
        <thead class="bg-light">
            <tr>
                <th class="ps-4 py-3">Réf / Membre</th>
                <th class="text-center">Téléphone</th>
                <th class="text-center">Montant Retard</th>
                <th class="text-center">Jours</th>
                <th class="text-center">Agent Responsable</th>
                <th class="text-end pe-4">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
            <tr>
                <td class="ps-4">
                    <div class="fw-bold">{{ $item['pret']->reference }}</div>
                    <div class="text-muted small">{{ $item['pret']->membre->nom_complet }}</div>
                </td>
                <td class="text-center small">{{ $item['pret']->membre->telephone }}</td>
                <td class="text-center">
                    <span class="fw-bold text-{{ $color == 'orange' ? 'black' : $color }}">{{ number_format($item['montant_retard'], 0, ',', ' ') }} F</span>
                </td>
                <td class="text-center">
                    <span class="badge {{ $item['jours'] > 60 ? 'bg-danger' : ($item['jours'] > 30 ? 'bg-orange text-white' : 'bg-warning text-dark') }}" style="{{ $item['jours'] > 30 && $item['jours'] <= 60 ? 'background-color:#fd7e14' : '' }}">
                        {{ $item['jours'] }} jours
                    </span>
                </td>
                <td class="text-center small">{{ $item['pret']->agent->name }}</td>
                <td class="text-end pe-4">
                    <a href="{{ route('prets.show', $item['pret']->id) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                        Détails
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center py-5 text-muted">
                    <i class="bi bi-check-circle text-success fs-1 d-block mb-3"></i>
                    Aucun impayé dans cette tranche.
                </td>
            </tr>
            @endforelse
        </tbody>
        @if($items->count() > 0)
        <tfoot class="bg-light fw-bold">
            <tr>
                <td colspan="2" class="ps-4">TOTAL</td>
                <td class="text-center text-{{ $color == 'orange' ? 'black' : $color }}">
                    {{ number_format($items->sum('montant_retard'), 0, ',', ' ') }} F
                </td>
                <td colspan="3"></td>
            </tr>
        </tfoot>
        @endif
    </table>
</div>
