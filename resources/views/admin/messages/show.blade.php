@extends('admin.layouts.app')

@section('title', $message->subject)

@section('breadcrumb')
    <a href="{{ route('admin.messages.index') }}">Mensajes</a>
    <x-admin.icon name="chevron-right" :size="14" />
    <span class="current">{{ $message->subject }}</span>
@endsection

@section('content')
    <div class="page-header">
        <div>
            <h1>{{ $message->subject }}</h1>
        </div>
        <div class="actions">
            <a href="mailto:{{ $message->email }}?subject={{ rawurlencode('Re: '.$message->subject) }}" class="btn btn-primary"><x-admin.icon name="send" :size="16" /> Responder por email</a>
            @if ($message->phone)
                <a href="https://wa.me/{{ ltrim(tel_href($message->phone), '+') }}" target="_blank" rel="noopener" class="btn"><x-admin.icon name="message-circle" :size="16" /> WhatsApp</a>
            @endif
            <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" data-confirm="¿Eliminar este mensaje?">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger-soft"><x-admin.icon name="trash" :size="16" /> Eliminar</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div class="avatar">{{ mb_strtoupper(mb_substr($message->name, 0, 1)) }}</div>
            <div>
                <h2>{{ $message->name }}</h2>
                <div class="message-meta">
                    <span><x-admin.icon name="mail" :size="14" /> <a href="mailto:{{ $message->email }}">{{ $message->email }}</a></span>
                    @if ($message->phone)<span><x-admin.icon name="phone" :size="14" /> <a href="tel:{{ tel_href($message->phone) }}">{{ $message->phone }}</a></span>@endif
                    <span><x-admin.icon name="clock" :size="14" /> {{ $message->created_at->format('d/m/Y H:i') }} ({{ $message->created_at->diffForHumans() }})</span>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if ($message->message)
                <div class="message-body">{{ $message->message }}</div>
            @else
                <p class="muted" style="margin:0">El remitente no escribió un mensaje, solo el asunto.</p>
            @endif
        </div>
    </div>

    <a href="{{ route('admin.messages.index') }}" class="btn"><x-admin.icon name="arrow-left" :size="16" /> Volver a mensajes</a>
@endsection
