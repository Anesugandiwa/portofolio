@extends('Layouts.website')

@section('title', 'Contact — Anesu Gandiwa')

@push('head')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11" defer></script>
@endpush
@section('description', 'Get in touch with Anesu Gandiwa, software engineer in Harare, Zimbabwe, for web, mobile and chatbot development projects.')

@section('body')

    <section class="py-20 md:py-28">
        <div class="container-page grid gap-16 lg:grid-cols-5">
            <div class="lg:col-span-2" data-aos="fade-right">
                <p class="eyebrow">Contact</p>
                <h1 class="section-heading mt-3">Let's connect</h1>
                <p class="mt-4 text-slate-600">
                    Have a project in mind, a question, or just want to say hello? Send a message and
                    I'll get back to you as soon as I can.
                </p>

                <ul class="mt-10 space-y-6">
                    <li class="flex items-start gap-4">
                        <span class="flex h-11 w-11 flex-none items-center justify-center rounded-lg bg-brand-light text-brand">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M4 6h16a1 1 0 011 1v10a1 1 0 01-1 1H4a1 1 0 01-1-1V7a1 1 0 011-1z" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M3 7l9 6 9-6" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-sm text-slate-500">Email</p>
                            <a href="mailto:anesugandiwa9@gmail.com" class="font-semibold text-slate-900 hover:text-brand">anesugandiwa9@gmail.com</a>
                        </div>
                    </li>
                    <li class="flex items-start gap-4">
                        <span class="flex h-11 w-11 flex-none items-center justify-center rounded-lg bg-brand-light text-brand">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M22 16.92v3a2 2 0 01-2.18 2 19.79 19.79 0 01-8.63-3.07 19.5 19.5 0 01-6-6 19.79 19.79 0 01-3.07-8.67A2 2 0 014.11 2h3a2 2 0 012 1.72c.13.96.36 1.9.68 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.91.32 1.85.55 2.81.68A2 2 0 0122 16.92z" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-sm text-slate-500">Phone</p>
                            <a href="tel:+263712895388" class="font-semibold text-slate-900 hover:text-brand">+263 712 895 388</a>
                        </div>
                    </li>
                    <li class="flex items-start gap-4">
                        <span class="flex h-11 w-11 flex-none items-center justify-center rounded-lg bg-brand-light text-brand">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M21 10c0 6-9 12-9 12s-9-6-9-12a9 9 0 0118 0z" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
                                <circle cx="12" cy="10" r="3" stroke="currentColor" stroke-width="1.75" />
                            </svg>
                        </span>
                        <div>
                            <p class="text-sm text-slate-500">Address</p>
                            <p class="font-semibold text-slate-900">3 Anchor House, corner First Street and Jason Moyo, Harare</p>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="lg:col-span-3" data-aos="fade-left" data-aos-delay="150">
                <form method="post" id="contact-form" action="{{ route('contact.store') }}" class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                    @csrf

                    <div>
                        <label class="form-label" for="name">Name</label>
                        <input id="name" class="form-input" type="text" required placeholder="Your name" name="name">
                        @error('name')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label" for="email">Email</label>
                        <input id="email" class="form-input" type="email" required placeholder="you@example.com" name="email">
                        @error('email')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label" for="phone">Phone</label>
                        <input id="phone" class="form-input" type="text" required placeholder="Your number" name="phone">
                        @error('phone')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label" for="subject">Subject</label>
                        <input id="subject" class="form-input" type="text" required placeholder="Your subject" name="subject">
                        @error('subject')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label class="form-label" for="message">Message</label>
                        <textarea class="form-input resize-none" name="message" id="message" rows="6" required placeholder="Type your message"></textarea>
                        @error('message')
                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <button class="btn-primary" type="submit">
                            Submit
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M7 17L17 7M7 7h10v10" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                    </div>
                </form>

                @if(session('success'))
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            Swal.fire({ icon: 'success', title: 'Success!', text: @json(session('success')), confirmButtonColor: '#0f172a' });
                        });
                    </script>
                @endif

                @if(session('error'))
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            Swal.fire({ icon: 'error', title: 'Error!', text: @json(session('error')) });
                        });
                    </script>
                @endif
            </div>
        </div>
    </section>

@endsection
