@extends('layouts.app')

@section('title', (isset($item[$config['key']]) ? 'Modifier ' : 'Ajouter ') . $config['singular'] . ' - Omby-Gest')

@section('content')
    <h1>{{ isset($item[$config['key']]) ? 'Modifier' : 'Ajouter' }} {{ $config['singular'] }}</h1>
    <p class="subtitle">Renseignez les informations puis enregistrez.</p>

    @if($errors->any())
        <div class="alert alert-error">
            <ul style="margin:0; padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="form-card" method="POST" action="{{ isset($item[$config['key']]) ? route($config['route'].'.update', $item[$config['key']]) : route($config['route'].'.store') }}">
        @csrf
        @if(isset($item[$config['key']]))
            @method('PUT')
        @endif

        @foreach($config['fields'] as $field)
            <label for="{{ $field['name'] }}">{{ $field['label'] }}{{ !empty($field['required']) ? ' *' : '' }}</label>

            @if($field['type'] === 'select')
                <select id="{{ $field['name'] }}" name="{{ $field['name'] }}" {{ !empty($field['required']) ? 'required' : '' }}>
                    <option value="">-- Sélectionner --</option>
                    @foreach($field['options'] as $value => $label)
                        <option value="{{ $value }}" @selected((string)old($field['name'], $item[$field['name']] ?? '') === (string)$value)>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
            @elseif($field['type'] === 'textarea')
                <textarea id="{{ $field['name'] }}" name="{{ $field['name'] }}" rows="4">{{ old($field['name'], $item[$field['name']] ?? '') }}</textarea>
            @else
                <input
                    id="{{ $field['name'] }}"
                    type="{{ $field['type'] }}"
                    name="{{ $field['name'] }}"
                    value="{{ old($field['name'], $item[$field['name']] ?? '') }}"
                    {{ !empty($field['required']) ? 'required' : '' }}
                    @if($field['type'] === 'number') min="1" @endif
                >
            @endif
            @error($field['name']) <div class="field-error">{{ $message }}</div> @enderror
        @endforeach

        <div class="actions-row" style="margin-top:20px;">
            <button class="btn" type="submit">Enregistrer</button>
            <a class="btn btn-secondary" href="{{ route($config['route'].'.index') }}">Annuler</a>
        </div>
    </form>
@endsection
