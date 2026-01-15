<footer
    class="bg-background-light dark:bg-background-dark
           border-t border-[#e7f3e7] dark:border-white/10
           pt-16 pb-8">

    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

        {{-- TOP --}}
        <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">

            {{-- Brand --}}
            <div>
                <div class="flex items-center gap-2 mb-4">
                    <div
                        class="flex h-8 w-8 items-center justify-center
                               rounded-lg bg-primary text-background-dark">
                        <span class="material-symbols-outlined">restaurant_menu</span>
                    </div>

                    <span class="text-xl font-bold tracking-tight">
                        BandungDinespot
                    </span>
                </div>

                <p class="text-sm text-text-secondary-light dark:text-text-secondary-dark mb-6">
                    Panduan kuliner terpercaya Anda di Bandung.
                    Temukan, nikmati, dan bagikan cerita rasa terbaik.
                </p>

                {{-- Social --}}
                <div class="flex gap-4">
                    {{-- Instagram --}}
                    <a href="#"
                       class="text-text-secondary-light dark:text-text-secondary-dark
                              hover:text-primary transition-colors">
                        <span class="sr-only">Instagram</span>
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M12 2.163c3.204 0 3.584.012
                                4.85.07 3.252.148 4.771
                                1.691 4.919 4.919.058
                                1.265.069 1.645.069
                                4.849 0 3.205-.012
                                3.584-.069 4.849-.149
                                3.225-1.664 4.771-4.919
                                4.919-1.266.058-1.644
                                .07-4.85.07-3.204
                                0-3.584-.012-4.849
                                -.07-3.26-.149-4.771
                                -1.699-4.919-4.92-.058
                                -1.265-.07-1.644-.07
                                -4.849 0-3.204.013
                                -3.583.07-4.849.149
                                -3.227 1.664-4.771
                                4.919-4.919 1.266
                                -.057 1.645-.069 4.849-.069z"/>
                        </svg>
                    </a>

                    {{-- Twitter --}}
                    <a href="#"
                       class="text-text-secondary-light dark:text-text-secondary-dark
                              hover:text-primary transition-colors">
                        <span class="sr-only">Twitter</span>
                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                            <path
                                d="M24 4.557c-.883.392-1.832
                                .656-2.828.775 1.017-.609
                                1.798-1.574 2.165-2.724
                                -.951.564-2.005.974-3.127
                                1.195-.897-.957-2.178
                                -1.555-3.594-1.555-3.179
                                0-5.515 2.966-4.797
                                6.045-4.091-.205-7.719
                                -2.165-10.148-5.144-1.29
                                2.213-.669 5.108 1.523
                                6.574-.806-.026-1.566
                                -.247-2.229-.616-.054
                                2.281 1.581 4.415 3.949
                                4.89-.693.188-1.452
                                .232-2.224.084.626
                                1.956 2.444 3.379 4.6
                                3.419-2.07 1.623-4.678
                                2.348-7.29 2.04 2.179
                                1.397 4.768 2.212 7.548
                                2.212 9.142 0 14.307
                                -7.721 13.995-14.646.962
                                -.695 1.797-1.562 2.457
                                -2.549z"/>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Company --}}
            <div>
                <h3 class="font-bold mb-4">Perusahaan</h3>
                <ul class="space-y-3 text-sm text-text-secondary-light dark:text-text-secondary-dark">
                    <li><a href="#" class="hover:text-primary transition-colors">Tentang Kami</a></li>
                    <li><a href="#" class="hover:text-primary transition-colors">Karir</a></li>
                    <li><a href="#" class="hover:text-primary transition-colors">Media</a></li>
                </ul>
            </div>

            {{-- Support --}}
            <div>
                <h3 class="font-bold mb-4">Dukungan</h3>
                <ul class="space-y-3 text-sm text-text-secondary-light dark:text-text-secondary-dark">
                    <li><a href="#" class="hover:text-primary transition-colors">Pusat Bantuan</a></li>
                    <li><a href="#" class="hover:text-primary transition-colors">Syarat & Ketentuan</a></li>
                    <li><a href="#" class="hover:text-primary transition-colors">Kebijakan Privasi</a></li>
                </ul>
            </div>

            {{-- Newsletter --}}
            <div>
                <h3 class="font-bold mb-4">Newsletter</h3>
                <p class="text-sm text-text-secondary-light dark:text-text-secondary-dark mb-4">
                    Dapatkan rekomendasi kuliner terbaru setiap minggu.
                </p>

                <form class="flex gap-2">
                    <input type="email"
                        placeholder="Email Anda"
                        class="w-full rounded-lg border-gray-300
                               dark:border-white/10 dark:bg-white/5
                               text-sm focus:border-primary focus:ring-primary">
                    <button type="submit"
                        class="rounded-lg bg-primary px-3
                               text-[#0d1b0d] hover:bg-primary-dark transition-colors">
                        <span class="material-symbols-outlined text-[20px]">
                            arrow_forward
                        </span>
                    </button>
                </form>
            </div>

        </div>

        {{-- Bottom --}}
        <div
            class="border-t border-[#e7f3e7] dark:border-white/10
                   pt-8 text-center text-sm
                   text-text-secondary-light dark:text-text-secondary-dark">
            © {{ date('Y') }} BandungDinespot. All rights reserved.
        </div>

    </div>
</footer>
