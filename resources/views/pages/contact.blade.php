<x-layouts.site :title="__('site.meta.contact.0')" :description="__('site.meta.contact.1')">
    <section class="relative overflow-hidden">
        <div class="grid-bg pointer-events-none absolute inset-0 opacity-60" aria-hidden="true"></div>
        <div class="container-page relative grid gap-12 py-16 md:py-24 lg:grid-cols-12">
            <div class="flex flex-col gap-6 lg:col-span-5">
                <span class="eyebrow">{{ __('site.contact.eyebrow') }}</span>
                <h1 class="text-[34px] font-bold leading-[40px] text-fg md:text-display-lg md:leading-[58px]">{{ __('site.contact.title') }}</h1>
                <p class="text-body-lg text-muted">{{ __('site.contact.text') }}</p>
                <div class="card mt-4 flex flex-col gap-3 p-6">
                    <h2 class="font-mono text-label-md uppercase text-subtle">{{ __('site.contact.direct') }}</h2>
                    <a href="mailto:{{ config('agency.email') }}" class="flex items-center gap-2 text-fg hover:text-sky"><x-icon name="mail" class="text-[20px] text-brand-soft" />{{ config('agency.email') }}</a>
                    <a href="tel:{{ preg_replace('/[^+0-9]/', '', config('agency.phone')) }}" class="flex items-center gap-2 text-fg hover:text-sky"><x-icon name="call" class="text-[20px] text-brand-soft" />{{ config('agency.phone') }}</a>
                    <span class="flex items-center gap-2 text-fg"><x-icon name="location_on" class="text-[20px] text-brand-soft" />{{ config('agency.city') }}, {{ tr('République du Congo', 'Republic of the Congo') }}</span>
                    <span class="flex items-center gap-2 text-muted"><x-icon name="public" class="text-[20px] text-brand-soft" />{{ config('agency.offices') }}</span>
                </div>
            </div>

            <div class="lg:col-span-7">
                @if (session('status'))
                    <div role="status" class="mb-6 flex items-start gap-3 rounded-lg border border-emerald/40 bg-emerald/10 p-4 text-emerald">
                        <x-icon name="check_circle" class="text-[22px]" />{{ session('status') }}
                    </div>
                @endif
                <form method="POST" action="{{ route('contact.store') }}" class="card grid gap-5 p-6 md:grid-cols-2 md:p-8" novalidate>
                    @csrf
                    <div class="hidden" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
                    @php
                        $input = 'w-full rounded border border-line-strong bg-ink-900 px-3.5 py-3 text-body-md text-fg placeholder:text-subtle focus:border-sky focus:outline-none';
                        $label = 'mb-1.5 block font-mono text-label-md uppercase text-muted';
                    @endphp
                    @foreach (['name' => 'text', 'email' => 'email', 'company' => 'text'] as $field => $type)
                        <div @class(['md:col-span-2' => $field === 'company'])>
                            <label for="{{ $field }}" class="{{ $label }}">{{ __("site.contact.$field") }}@if ($field !== 'company') <span class="text-brand-soft">*</span>@endif</label>
                            <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field) }}" class="{{ $input }}" @if ($field !== 'company') required @endif autocomplete="{{ $field === 'company' ? 'organization' : $field }}" @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                            @error($field)<p id="{{ $field }}-error" class="mt-1 text-body-sm text-brand-soft">{{ $message }}</p>@enderror
                        </div>
                    @endforeach
                    <div>
                        <label for="organization_type" class="{{ $label }}">{{ __('site.contact.organization_type') }}</label>
                        <select id="organization_type" name="organization_type" class="{{ $input }}">
                            <option value="">{{ __('site.contact.choose') }}</option>
                            @foreach ($sectors as $sector)<option value="{{ $sector->slug }}" @selected(old('organization_type') === $sector->slug)>{{ $sector->name }}</option>@endforeach
                        </select>
                    </div>
                    <div>
                        <label for="division_id" class="{{ $label }}">{{ __('site.contact.division') }}</label>
                        <select id="division_id" name="division_id" class="{{ $input }}">
                            <option value="">{{ __('site.contact.not_sure') }}</option>
                            @foreach ($divisions as $division)<option value="{{ $division->id }}" @selected((string) old('division_id', request('division')) === (string) $division->id)>{{ $division->name }}</option>@endforeach
                        </select>
                    </div>
                    <div class="md:col-span-2">
                        <span class="{{ $label }}">{{ __('site.contact.budget') }}</span>
                        <div class="flex flex-wrap gap-2">
                            @foreach (__('site.contact.budgets') as $value => $text)
                                <label class="cursor-pointer">
                                    <input type="radio" name="budget" value="{{ $value }}" class="peer sr-only" @checked(old('budget') === $value)>
                                    <span class="chip !px-3 !py-2 !text-label-md peer-checked:!border-brand peer-checked:!text-fg peer-focus-visible:outline peer-focus-visible:outline-2 peer-focus-visible:outline-sky">{{ $text }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="md:col-span-2">
                        <label for="message" class="{{ $label }}">{{ __('site.contact.message') }} <span class="text-brand-soft">*</span></label>
                        <textarea id="message" name="message" rows="6" required class="{{ $input }}" @error('message') aria-invalid="true" aria-describedby="message-error" @enderror>{{ old('message') }}</textarea>
                        @error('message')<p id="message-error" class="mt-1 text-body-sm text-brand-soft">{{ $message }}</p>@enderror
                    </div>
                    <div class="flex flex-col items-start justify-between gap-4 md:col-span-2 md:flex-row md:items-center">
                        <p class="text-body-sm text-subtle">{{ __('site.contact.privacy') }}</p>
                        <button type="submit" class="btn btn-primary">{{ __('site.contact.submit') }} <x-icon name="send" class="text-[18px]" /></button>
                    </div>
                </form>
            </div>
        </div>
    </section>
</x-layouts.site>
