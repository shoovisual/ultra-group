<dialog data-product-quote class="bg-transparent p-0" aria-labelledby="quote-dialog-title">
    <div class="relative max-h-[calc(100vh-2rem)] overflow-y-auto bg-white p-6 sm:p-8">
        <button type="button" data-quote-close class="absolute top-4 right-4 grid h-9 w-9 place-items-center text-ink hover:bg-[#f4f3ef]" aria-label="Close">
            <i data-lucide="x" class="h-4 w-4"></i>
        </button>

        <div class="flex items-center gap-4 pr-10">
            <img data-quote-product-image src="" alt="" class="h-20 w-20 shrink-0 bg-[#f4f6f8] object-contain">
            <div>
                <p class="text-[11px] font-semibold tracking-[0.16em] text-[#8a8a8a] uppercase">Request a quote</p>
                <h2 id="quote-dialog-title" data-quote-product-name class="mt-1 text-xl font-bold tracking-[-0.03em]"></h2>
            </div>
        </div>

        <div data-quote-fields>
            <form data-product-quote-form method="post" action="{{ route('quote-requests.product') }}" class="mt-6">
                <input type="hidden" name="product" data-quote-product-slug value="">
                <div data-quote-quantities></div>
                <p data-quote-error hidden class="mt-4 border-l-2 border-[#e23d2b] bg-[#fff5f3] px-3 py-2 text-sm text-[#b42318]"></p>

                <div class="mt-4 grid gap-4">
                    <label class="block text-sm font-medium">Name *
                        <input name="name" required autocomplete="name" placeholder="Your name" class="mt-1.5 h-11 w-full border border-[#e4e2dc] bg-white px-3 text-sm outline-none placeholder:text-[#a3a097] focus:border-ink">
                    </label>
                    <label class="block text-sm font-medium">Organization *
                        <input name="organization" required autocomplete="organization" placeholder="Organisation name" class="mt-1.5 h-11 w-full border border-[#e4e2dc] bg-white px-3 text-sm outline-none placeholder:text-[#a3a097] focus:border-ink">
                    </label>
                    <label class="block text-sm font-medium">Email *
                        <input name="email" type="email" required autocomplete="email" placeholder="you@company.com" class="mt-1.5 h-11 w-full border border-[#e4e2dc] bg-white px-3 text-sm outline-none placeholder:text-[#a3a097] focus:border-ink">
                    </label>
                </div>

                <button type="submit" class="mt-6 inline-flex w-full items-center justify-between bg-primary px-4 py-3 text-sm font-semibold text-ink transition hover:bg-[#e2a600]">
                    Send quotation request
                    <i data-lucide="arrow-right" class="h-4 w-4"></i>
                </button>
            </form>
        </div>

        <div data-quote-success hidden class="mt-8">
            <h3 class="text-xl font-bold tracking-[-0.03em]">Thank you. We have your quotation request.</h3>
            <p class="mt-3 text-sm leading-relaxed text-[#6b6b6b]">Your requirements for <span data-quote-success-name></span> are the starting point for our conversation. Reference <strong data-quote-reference></strong>.</p>
            <button type="button" data-quote-close class="mt-6 inline-flex bg-ink px-4 py-3 text-sm font-semibold text-white">Close</button>
        </div>
    </div>
</dialog>
