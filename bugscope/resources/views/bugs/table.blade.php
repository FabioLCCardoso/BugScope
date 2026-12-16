@if($bugs->isEmpty())
<div class="empty"><i class="bi bi-inbox"></i><h2>Nenhum bug encontrado</h2>Registre um bug ou confira os filtros selecionados.</div>
@else
<div class="table-wrap">
    <table class="bugs-table">
        <thead><tr><th>Bug</th>@empty($hideProject)<th>Projeto</th>@endempty<th>Severidade</th><th>Status</th><th>Responsável</th><th>Atualização</th></tr></thead>
        <tbody>
        @foreach($bugs as $row)
            <tr>
                <td class="bug-title"><a href="{{ route('bugs.show',$row) }}"><span>#{{ $row->id }}</span>{{ $row->title }}</a></td>
                @empty($hideProject)<td class="project-cell"><a class="d-flex gap-2 align-items-center" href="{{ route('projects.show',$row->project) }}"><x-project-icon :project="$row->project"/><span class="text-truncate">{{ $row->project->name }}</span></a></td>@endempty
                <td><x-tag :value="$row->severity"/></td>
                <td><x-tag :value="$row->status"/></td>
                <td class="assigned-cell">{{ $row->assignee?->name ?? 'Sem responsável' }}</td>
                <td class="date-cell" title="{{ $row->updated_at->format('d/m/Y H:i') }}">{{ $row->updated_at->diffForHumans() }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endif
