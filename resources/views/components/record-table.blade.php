@props(['label', 'columns', 'live' => false])

<div class="crm-table-panel" @if ($live) data-csrf="{{ csrf_token() }}" @endif>
    <div class="crm-table-scroll" role="region" aria-label="{{ $label }}" tabindex="0">
        <table class="crm-record-table" aria-label="{{ $label }}">
            <thead>
                <tr>
                    @foreach ($columns as $column)
                        <th scope="col">{{ $column }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody @if ($live) id="loop" @endif>
                {{ $slot }}
            </tbody>
        </table>
    </div>
    @if ($live)
        <div class="crm-table-footer" data-table-footer hidden>
            <span data-table-count aria-live="polite"></span>
            <div class="crm-table-pages">
                <button type="button" data-table-previous>Previous</button>
                <button type="button" data-table-next>Next</button>
            </div>
        </div>
    @endif
</div>
