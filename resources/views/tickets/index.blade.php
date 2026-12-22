@extends('tickets.layout')
@section('title', 'Liste des tickets - HelpDesk Express')
@section('content')
<div class="head"><div><h1>Liste des tickets</h1><p class="muted">Consultez et gérez les demandes.</p></div><a class="btn" href="{{ route('tickets.create') }}">+ Nouveau ticket</a></div>
@if($tickets->isEmpty())
<div class="card">Aucun ticket pour le moment.</div>
@else
<div class="card" style="padding:0;overflow:auto"><table><thead><tr><th>Titre</th><th>Priorité</th><th>Statut</th><th>Date de création</th><th></th></tr></thead><tbody>
@foreach($tickets as $ticket)<tr><td><strong>{{ $ticket->title }}</strong></td><td><span class="badge {{ $ticket->priority }}">{{ $ticket->priority }}</span></td><td>{{ str_replace('_', ' ', $ticket->status) }}</td><td>{{ $ticket->created_at->format('d/m/Y H:i') }}</td><td><a href="{{ route('tickets.show', $ticket) }}">Détails</a></td></tr>@endforeach
</tbody></table></div>
@endif
@endsection
