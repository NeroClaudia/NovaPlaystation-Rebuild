import { ArrowDown, ArrowRight } from 'lucide-react';

export default function Hero() {
    return (
        <section
            id="home"
            className="relative isolate scroll-mt-18 overflow-hidden bg-black text-white"
        >
            <img
                src="/images/novaps/hero-slide-5.png"
                alt=""
                fetchPriority="high"
                className="absolute inset-0 -z-20 size-full object-cover object-center grayscale md:left-auto md:w-3/4"
            />

            <div className="absolute inset-0 -z-10 bg-linear-to-t from-black via-black/65 to-black/20 md:bg-linear-to-r md:from-black md:via-black/65 md:to-transparent" />

            <div className="mx-auto flex min-h-[78svh] max-w-7xl items-end px-6 py-16 md:min-h-170 md:items-center lg:px-12">
                <div className="novaps-hero-content max-w-3xl">
                    <div className="mb-7 flex items-center gap-3">
                        <span className="h-px w-9 bg-white/70" />

                        <p className="text-xs font-medium tracking-[0.22em] text-neutral-300 uppercase">
                            Sewa PlayStation · Malang
                        </p>
                    </div>

                    <h1 className="text-5xl leading-[0.98] font-semibold tracking-[-0.06em] sm:text-7xl lg:text-8xl">
                        Main Bareng,
                        <br />
                        <span className="text-neutral-400">
                            Makin Seru.
                        </span>
                    </h1>

                    <p className="mt-7 max-w-md text-base leading-7 text-neutral-300 md:text-lg">
                        Sewa PlayStation favoritmu dan nikmati keseruan
                        bermain bersama teman dan keluarga tanpa harus
                        keluar rumah.
                    </p>

                    <div className="mt-10 flex flex-wrap items-center gap-6">
                        <a
                            href="#consoles"
                            className="group inline-flex items-center gap-4 rounded-full bg-white px-7 py-4 text-sm font-semibold text-black transition duration-300 ease-out hover:bg-neutral-200 motion-safe:hover:-translate-y-1 motion-safe:active:scale-95"
                        >
                            Pilih PlayStation

                            <ArrowRight
                                size={18}
                                className="transition-transform motion-safe:group-hover:translate-x-1"
                            />
                        </a>

                        <a
                            href="#how-it-works"
                            className="inline-flex items-center gap-2 text-sm font-medium text-white transition-colors hover:text-neutral-300"
                        >
                            Cara Sewa
                            <ArrowDown size={16} />
                        </a>
                    </div>
                </div>
            </div>
        </section>
    );
}