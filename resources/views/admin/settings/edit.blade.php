@extends('layouts.admin')

@section('title', 'Contact details')
@section('subtitle', 'Used in the header, footer, contact page and quotation emails.')

@section('content')
    @php $field = 'mt-1.5 h-11 w-full border border-[#e4e2dc] bg-white px-3 text-sm outline-none focus:border-ink'; @endphp

    <form method="post" action="{{ route('admin.settings.update') }}" class="grid gap-6 lg:grid-cols-2">
        @csrf
        @method('put')

        <section class="bg-white p-6">
            <h2 class="font-bold">Phone and email</h2>
            <div class="mt-4 grid gap-4">
                <label class="block text-sm font-medium">Main phone *
                    <input name="phone" required value="{{ old('phone', $values['phone']) }}" class="{{ $field }}">
                </label>
                <label class="block text-sm font-medium">PPE enquiry line
                    <input name="ppe_phone" value="{{ old('ppe_phone', $values['ppe_phone']) }}" class="{{ $field }}">
                    <span class="mt-1 block text-xs font-normal text-[#8a8a8a]">Shown next to the PPE range. Leave empty to hide.</span>
                </label>
                <label class="block text-sm font-medium">WhatsApp number
                    <input name="whatsapp" value="{{ old('whatsapp', $values['whatsapp']) }}" class="{{ $field }}">
                    <span class="mt-1 block text-xs font-normal text-[#8a8a8a]">Used by “Chat with an expert” on product pages.</span>
                </label>
                <label class="block text-sm font-medium">Sales email *
                    <input name="email" type="email" required value="{{ old('email', $values['email']) }}" class="{{ $field }}">
                </label>
                <label class="block text-sm font-medium">Website
                    <input name="website" value="{{ old('website', $values['website']) }}" class="{{ $field }}">
                </label>
            </div>
        </section>

        <section class="bg-white p-6">
            <h2 class="font-bold">Location</h2>
            <div class="mt-4 grid gap-4">
                <label class="block text-sm font-medium">Address / building
                    <input name="address" value="{{ old('address', $values['address']) }}" class="{{ $field }}">
                </label>
                <label class="block text-sm font-medium">P.O. Box
                    <input name="po_box" value="{{ old('po_box', $values['po_box']) }}" class="{{ $field }}">
                </label>
                <div class="grid gap-4 sm:grid-cols-2">
                    <label class="block text-sm font-medium">City
                        <input name="city" value="{{ old('city', $values['city']) }}" class="{{ $field }}">
                    </label>
                    <label class="block text-sm font-medium">Country
                        <input name="country" value="{{ old('country', $values['country']) }}" class="{{ $field }}">
                    </label>
                </div>
            </div>
        </section>

        <section class="bg-white p-6 lg:col-span-2">
            <h2 class="font-bold">Social media</h2>
            <p class="mt-1 text-xs text-[#8a8a8a]">Full profile links. Icons appear in the footer for any link you fill in.</p>
            <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach (['facebook' => 'Facebook', 'instagram' => 'Instagram', 'linkedin' => 'LinkedIn', 'twitter' => 'X (Twitter)', 'youtube' => 'YouTube', 'tiktok' => 'TikTok'] as $key => $label)
                    <label class="block text-sm font-medium">{{ $label }}
                        <input name="{{ $key }}" type="url" value="{{ old($key, $values[$key]) }}" placeholder="https://" class="{{ $field }}">
                    </label>
                @endforeach
            </div>
        </section>

        <div class="lg:col-span-2">
            <button type="submit" class="inline-flex items-center gap-2 bg-primary px-5 py-3 text-sm font-semibold text-ink transition hover:bg-[#e2a600]">
                Save contact details
                <i data-lucide="arrow-right" class="h-4 w-4"></i>
            </button>
        </div>
    </form>
@endsection
