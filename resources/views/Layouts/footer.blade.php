<footer class="bg-slate-900">
    <div class="container-page py-16">
        <div class="grid gap-12 md:grid-cols-3">
            <div>
                <span class="text-base font-bold text-white">Anesu Gandiwa</span>
                <p class="mt-3 max-w-xs text-sm leading-6 text-slate-400">
                    Software engineer based in Harare, Zimbabwe, building web applications with Laravel, Spring Boot, Angular, Vue and Flutter.
                </p>
                <div class="mt-5 flex items-center gap-4">
                    <a href="https://www.linkedin.com/feed/in/anesu-gandiwa" target="_blank" rel="noopener" aria-label="LinkedIn" class="text-slate-400 transition-colors hover:text-white">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M6.94 5C6.94 5.53 6.73 6.04 6.35 6.41C5.98 6.79 5.47 7 4.94 7C4.41 7 3.9 6.79 3.53 6.41C3.15 6.04 2.94 5.53 2.94 5C2.94 4.47 3.15 3.96 3.53 3.58C3.9 3.21 4.41 3 4.94 3C5.47 3 5.98 3.21 6.35 3.58C6.73 3.96 6.94 4.47 6.94 5ZM7 8.48H3V21H7V8.48ZM13.32 8.48H9.34V21H13.28V14.43C13.28 10.77 18.05 10.43 18.05 14.43V21H22V13.07C22 6.9 14.94 7.13 13.28 10.16L13.32 8.48Z" fill="currentColor" />
                        </svg>
                    </a>
                    <a href="https://github.com/Anesugandiwa" target="_blank" rel="noopener" aria-label="GitHub" class="text-slate-400 transition-colors hover:text-white">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2C6.48 2 2 6.48 2 12C2 16.42 4.87 20.17 8.84 21.49C9.34 21.58 9.52 21.27 9.52 21.01C9.52 20.77 9.51 19.99 9.51 19.15C7 19.61 6.35 18.54 6.15 17.97C6.03 17.68 5.55 16.8 5.13 16.56C4.78 16.37 4.28 15.91 5.12 15.9C5.9 15.89 6.46 16.62 6.65 16.92C7.55 18.43 8.99 18.01 9.56 17.75C9.65 17.1 9.91 16.66 10.2 16.41C7.97 16.16 5.65 15.3 5.65 11.47C5.65 10.39 6.03 9.49 6.68 8.79C6.57 8.54 6.23 7.51 6.78 6.14C6.78 6.14 7.61 5.87 9.52 7.16C10.34 6.93 11.19 6.82 12.02 6.82C12.86 6.82 13.71 6.93 14.52 7.16C16.44 5.86 17.28 6.14 17.28 6.14C17.83 7.51 17.48 8.54 17.38 8.79C18.01 9.49 18.4 10.38 18.4 11.47C18.4 15.31 16.06 16.16 13.84 16.41C14.2 16.72 14.51 17.32 14.51 18.26C14.51 19.6 14.5 20.68 14.5 21.01C14.5 21.28 14.69 21.59 15.19 21.49C19.16 20.16 22 16.41 22 12C22 6.48 17.52 2 12 2Z" fill="currentColor" />
                        </svg>
                    </a>
                </div>
            </div>

            <div>
                <span class="text-sm font-semibold text-white">Navigate</span>
                <ul class="mt-4 space-y-3 text-sm">
                    <li><a href="{{ route('welcome') }}" class="text-slate-400 transition-colors hover:text-white">Home</a></li>
                    <li><a href="{{ route('about') }}" class="text-slate-400 transition-colors hover:text-white">About</a></li>
                    <li><a href="{{ route('projects_details') }}" class="text-slate-400 transition-colors hover:text-white">Projects</a></li>
                    <li><a href="{{ route('blog') }}" class="text-slate-400 transition-colors hover:text-white">Blog</a></li>
                    <li><a href="{{ route('contact') }}" class="text-slate-400 transition-colors hover:text-white">Contact</a></li>
                </ul>
            </div>

            <div>
                <span class="text-sm font-semibold text-white">Contact</span>
                <ul class="mt-4 space-y-3 text-sm text-slate-400">
                    <li><a href="mailto:anesugandiwa9@gmail.com" class="transition-colors hover:text-white">anesugandiwa9@gmail.com</a></li>
                    <li><a href="tel:+263712895388" class="transition-colors hover:text-white">+263 712 895 388</a></li>
                    <li>Harare, Zimbabwe</li>
                </ul>
            </div>
        </div>

        <div class="mt-12 flex flex-col items-center justify-between gap-4 border-t border-slate-800 pt-8 sm:flex-row">
            <p class="text-sm text-slate-500">&copy; {{ date('Y') }} Anesu Gandiwa. All rights reserved.</p>
            <a id="scroll-up" href="#" class="flex items-center gap-2 text-sm font-medium text-slate-400 transition-colors hover:text-white">
                Back to top
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M12 19V5M5 12l7-7 7 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </a>
        </div>
    </div>
</footer>
