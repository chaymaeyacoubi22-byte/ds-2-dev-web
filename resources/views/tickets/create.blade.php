@extends('tickets.layout')

@section('title', 'Créer un ticket - HelpDesk Express')

@section('content')

<div class="head">
    <h1>Créer un ticket</h1>
    <a class="btn secondary" href="{{ route('tickets.index') }}">Retour à la liste</a>
</div>

<div class="card">

    <form method="POST" action="{{ route('tickets.store') }}">
        @csrf

        @foreach ($errors->all() as $error)
            <p style="color:red">{{ $error }}</p>
        @endforeach

        <label for="title">Titre</label>
        <input id="title" name="title" value="{{ old('title') }}" required>

        <label for="description">Description</label>
        <textarea id="description" name="description" required>{{ old('description') }}</textarea>

        <label for="priority">Priorité</label>
        <select id="priority" name="priority" required>
            <option value="">Choisir une priorité</option>
            <option value="low" @selected(old('priority')==='low')>Low</option>
            <option value="normal" @selected(old('priority')==='normal')>Normal</option>
            <option value="high" @selected(old('priority')==='high')>High</option>
        </select>

        <br><br>
        <button class="btn" type="submit">Créer le ticket</button>

    </form>

</div>

@endsection