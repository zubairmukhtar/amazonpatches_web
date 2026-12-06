@php($faqItems = faqs())

@if ($faqItems->isNotEmpty())
    <section id="faq" class="{{ $faqSectionBackground ?? 'bg-slate-50' }} px-4 py-16 sm:py-20" aria-labelledby="faq-heading">
        <div class="mx-auto max-w-3xl">
            <div class="mb-10 text-center">
                <p class="mb-3 text-sm font-semibold uppercase tracking-widest text-red-600">Support</p>
                <h2 id="faq-heading" class="text-3xl font-bold tracking-tight text-slate-900 sm:text-4xl">
                    Frequently Asked Questions
                </h2>
                <p class="mx-auto mt-4 max-w-xl text-base leading-7 text-slate-600">
                    Find answers to common questions about our products and services.
                </p>
            </div>

            <div class="space-y-3">
                @foreach ($faqItems as $faq)
                    <details class="group rounded-xl border border-slate-200 bg-white shadow-sm transition hover:border-slate-300">
                        <summary
                            class="flex cursor-pointer list-none items-center justify-between gap-6 px-5 py-5 text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-red-500 sm:px-6">
                            <span class="text-base font-semibold leading-6 text-slate-900">
                                {{ $faq->heading ?? null }}
                            </span>
                            <span
                                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-slate-100 text-slate-600 transition group-open:bg-red-50 group-open:text-red-600">
                                <svg aria-hidden="true" class="h-4 w-4 transition-transform group-open:rotate-45"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 5v14m-7-7h14"></path>
                                </svg>
                            </span>
                        </summary>
                        <div class="px-5 pb-5 sm:px-6 sm:pb-6">
                            <p class="border-t border-slate-100 pt-4 text-sm leading-7 text-slate-600">
                                {{ $faq->text ?? null }}
                            </p>
                        </div>
                    </details>
                @endforeach
            </div>
        </div>
    </section>
@endif
