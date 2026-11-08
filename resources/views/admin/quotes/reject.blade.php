@if ($quote->status === 'declined')
    <span class="inline-flex rounded-full bg-[#f1f1ee] p-2.5 text-[#b0b0b0]" title="Rejected" aria-label="{{ $quote->reference }} is rejected">
        <i data-lucide="x" class="h-3.5 w-3.5"></i>
    </span>
@else
    <form method="post" action="{{ route('admin.quotes.reject', $quote) }}" onsubmit="return confirm('Reject ' + {{ \Illuminate\Support\Js::from($quote->reference) }} + '? It stays on file and is marked declined.')">
        @csrf
        <button type="submit" class="inline-flex rounded-full bg-red-100 p-2.5 text-red-600" aria-label="Reject {{ $quote->reference }}" title="Reject">
            <i data-lucide="x" class="h-3.5 w-3.5"></i>
        </button>
    </form>
@endif
