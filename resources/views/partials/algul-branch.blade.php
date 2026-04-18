@php
    $igLabel = $branch->name.' Instagram';
    $waLabel = $branch->name.' WhatsApp';
@endphp
<article class="branch-card">
    <h4>{{ $branch->name }}</h4>
    <p><strong>Adres:</strong> {{ $branch->address }}</p>
    <p><strong>Telefon:</strong> {{ $branch->phone }}</p>
    <div class="branch-actions">
        @if ($branch->maps_url)
            <a class="branch-route-btn" href="{{ $branch->maps_url }}" target="_blank" rel="noopener noreferrer">Yol Tarifi</a>
        @endif
        @if ($branch->instagram_url)
            <a class="branch-social-icon" href="{{ $branch->instagram_url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $igLabel }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2Zm0 1.8A3.95 3.95 0 0 0 3.8 7.75v8.5a3.95 3.95 0 0 0 3.95 3.95h8.5a3.95 3.95 0 0 0 3.95-3.95v-8.5a3.95 3.95 0 0 0-3.95-3.95h-8.5Zm8.9 1.35a1.2 1.2 0 1 1 0 2.4 1.2 1.2 0 0 1 0-2.4ZM12 7.1A4.9 4.9 0 1 1 7.1 12 4.9 4.9 0 0 1 12 7.1Zm0 1.8A3.1 3.1 0 1 0 15.1 12 3.1 3.1 0 0 0 12 8.9Z"/></svg>
            </a>
        @endif
        @if ($branch->whatsapp_url)
            <a class="branch-social-icon" href="{{ $branch->whatsapp_url }}" target="_blank" rel="noopener noreferrer" aria-label="{{ $waLabel }}">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.66 15L2 22l5.14-1.32A10 10 0 1 0 12 2Zm0 18.2a8.18 8.18 0 0 1-4.18-1.15l-.3-.18-3.05.78.8-2.98-.2-.31A8.2 8.2 0 1 1 12 20.2Zm4.43-5.86c-.24-.12-1.4-.7-1.62-.78s-.38-.12-.54.12-.62.78-.76.94-.28.18-.52.06a6.6 6.6 0 0 1-1.94-1.2 7.32 7.32 0 0 1-1.35-1.68c-.14-.24 0-.37.1-.49.12-.12.24-.3.36-.44a1.7 1.7 0 0 0 .24-.42.47.47 0 0 0 0-.45c-.06-.12-.54-1.3-.74-1.78s-.4-.4-.54-.4h-.46a.89.89 0 0 0-.64.3 2.68 2.68 0 0 0-.84 2 4.68 4.68 0 0 0 1 2.5 10.82 10.82 0 0 0 4.22 3.72c1.7.72 2.36.78 3.2.66a2.67 2.67 0 0 0 1.76-1.24 2.2 2.2 0 0 0 .16-1.24c-.06-.1-.22-.16-.46-.28Z"/></svg>
            </a>
        @endif
    </div>
</article>
