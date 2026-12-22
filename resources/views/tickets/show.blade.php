@extends('tickets.layout')
@section('title', 'Détails du ticket - HelpDesk Express')
@section('content')
<div class="head"><h1>Détails du ticket</h1><a class="btn secondary" href="{{ route('tickets.index') }}">Retour à la liste</a></div>

<div class="card">
    <h2>{{ $ticket->title }}</h2>
    <p>{{ $ticket->description }}</p>
    <p><strong>Priorité :</strong> <span class="badge {{ $ticket->priority }}">{{ $ticket->priority }}</span></p>
    <p><strong>Créé le :</strong> {{ \Carbon\Carbon::parse($ticket->created_at)->format('d/m/Y H:i') }}</p>
    <p><strong>Statut actuel :</strong> {{ str_replace('_', ' ', $ticket->status) }}</p>
</div>

<div class="card">
    <h3>Modifier le statut</h3>
    <form method="POST" action="{{ route('tickets.status', $ticket) }}">
        @csrf
        @method('PATCH')
        <select name="status">
            <option value="new" @selected($ticket->status==='new')>New</option>
            <option value="in_progress" @selected($ticket->status==='in_progress')>In progress</option>
            <option value="resolved" @selected($ticket->status==='resolved')>Resolved</option>
        </select>
        <br><br>
        <button class="btn" type="submit">Mettre à jour</button>
    </form>
</div>

<div class="card">
    <h3>Historique des activités</h3>
    @forelse($ticket->activities as $activity)
        <div class="activity">
            {{ $activity->message }}
            <br>
            <small class="muted">{{ \Carbon\Carbon::parse($activity->created_at)->format('d/m/Y H:i:s') }}</small>
        </div>
    @empty
        <p class="muted">Aucune activité pour le moment. Le Job sera traité par le Queue Worker.</p>
    @endforelse
</div>
@endsection