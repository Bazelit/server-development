@extends('layouts.app')

@section('title', 'Контакты')

@section('content')
<style>
    .contact-list {
        list-style: none;
        padding: 0;
    }
    .contact-list li {
        background: var(--surface);
        border: 1px solid var(--line);
        margin-bottom: 1rem;
        padding: 1.25rem;
        border-radius: 8px;
    }
    .contact-list strong {
        color: var(--primary);
    }
</style>

<h1>Наши контакты</h1>
<p>Свяжитесь с нами любым удобным для вас способом:</p>

@if(isset($contacts) && count($contacts) > 0)
    <ul class="contact-list">
        @foreach($contacts as $contact)
            <li>
                <strong>{{ $contact['name'] }}:</strong> {{ $contact['value'] }}
            </li>
        @endforeach
    </ul>
@else
    <p>Контактная информация временно недоступна.</p>
@endif
@endsection
