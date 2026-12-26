import { Head, Link, usePage } from '@inertiajs/react';
import {
    ArrowDown,
    ArrowRight,
    ArrowUpRight,
    ChevronDown,
    Gamepad2,
    MapPin,
    Menu,
    QrCode,
    Truck,
    X,
} from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import { dashboard, login, register } from '@/routes';

const navigation = [
    { label: 'Beranda', href: '#home' },
    { label: 'Konsol', href: '#consoles' },
    { label: 'Cara Sewa', href: '#how-it-works' },
];

const benefits = [
    {
        icon: Truck,
        title: 'Layanan Antar',
        description: 'Konsol langsung diantar ke tempatmu',
    },
    {
        icon: Gamepad2,
        title: 'Siap Dimainkan',
        description: 'Lengkap dengan dua stik dan kabel HDMI',
    },
    {
        icon: QrCode,
        title: 'Pembayaran Mudah',
        description: 'Bayar dengan mudah dan praktis melalui QRIS',
    },
];

const consoles = [
    {
        name: 'PlayStation 3',
        model: 'PS3',
        description:
            'Temukan kembali berbagai karya klasik dan nikmati game multiplayer favorit Anda.',
        games: [
            'FIFA 19',
            'Tekken 6',
            'Grand Theft Auto V',
            'Minecraft',
            'Blur',
            'Battlefield 4',
        ],
    },
    {
        name: 'PlayStation 4',
        model: 'PS4',
        description:
            'Rasakan petualangan yang imersif dan permainan kompetitif bersama teman-teman.',
        games: [
            'It Takes Two',
            'Tekken 7',
            'God of War Ragnarök',
            'Ghost of Tsushima',
            'Overcooked 2',
            'NBA 2K24',
        ],
    },
];

const rentalSteps = [
    {
        number: '01',
        title: 'Pilih Konsol',
        description:
            'Temukan konsol dan koleksi game sesuai keinginanmu',
    },
    {
        number: '02',
        title: 'Tentukan Jadwal',
        description:
            'Pilih tanggal, durasi sewa, dan metode pengambilan',
    },
    {
        number: '03',
        title: 'Saatnya Bermain',
        description:
            'Selesaikan pembayaran dan nikmati keseruan bermain',
    },
];

function Navbar() {
    const { auth } = usePage().props;
    const [menuOpen, setMenuOpen] = useState(false);
    const menuButton = useRef<HTMLButtonElement>(null);

    useEffect(() => {
        const desktop = window.matchMedia('(min-width: 640px)');

        function handleResize() {
            if (desktop.matches) {
                setMenuOpen(false);
            }
        }

        function handleEscape(event: KeyboardEvent) {
            if (event.key === 'Escape' && menuOpen) {
                setMenuOpen(false);
                menuButton.current?.focus();
            }
        }

        desktop.addEventListener('change', handleResize);
        document.addEventListener('keydown', handleEscape);

        return () => {
            desktop.removeEventListener('change', handleResize);
            document.removeEventListener('keydown', handleEscape);
        };
    }, [menuOpen]);

    const accountLinks = auth.user ? (
        <Link
            href={dashboard()}
            onClick={() => setMenuOpen(false)}
            className="rounded-full bg-black px-5 py-2.5 text-center text-sm font-medium text-white transition-colors hover:bg-neutral-700"
        >
            Dashboard
        </Link>
    ) : (
        <>
            <Link
                href={login()}
                onClick={() => setMenuOpen(false)}
                className="py-2.5 text-center text-sm font-medium text-neutral-600 transition-colors hover:text-black"
            >
                Log in
            </Link>

            <Link
                href={register()}
                onClick={() => setMenuOpen(false)}
                className="rounded-full bg-black px-5 py-2.5 text-center text-sm font-medium text-white transition-colors hover:bg-neutral-700"
            >
                Sign up
            </Link>
        </>
    );

    return (
        <header className="sticky top-0 z-50 border-b border-neutral-200 bg-white/95 backdrop-blur-md">
            <div className="mx-auto flex h-18 max-w-7xl items-center justify-between px-6 lg:px-12">
                <a
                    href="#home"
                    onClick={() => setMenuOpen(false)}
                    className="text-2xl font-bold tracking-tighter"
                >
                    NovaPS<span className="text-neutral-400">.</span>
                </a>

                <nav
                    aria-label="Main navigation"
                    className="hidden items-center gap-5 sm:flex lg:gap-10"
                >
                    {navigation.map((item) => (
                        <a
                            key={item.href}
                            href={item.href}
                            className="text-sm font-medium text-neutral-600 transition-colors hover:text-black"
                        >
                            {item.label}
                        </a>
                    ))}
                </nav>

                <div className="hidden items-center gap-5 sm:flex">
                    {accountLinks}
                </div>

                <button
                    ref={menuButton}
                    type="button"
                    aria-label={menuOpen ? 'Close menu' : 'Open menu'}
                    aria-expanded={menuOpen}
                    aria-controls="mobile-menu"
                    onClick={() => setMenuOpen(!menuOpen)}
                    className="flex size-11 items-center justify-center rounded-full transition-colors hover:bg-neutral-100 sm:hidden"
                >
                    {menuOpen ? <X size={24} /> : <Menu size={24} />}
                </button>
            </div>

            <nav
                id="mobile-menu"
                aria-label="Mobile navigation"
                hidden={!menuOpen}
                className="border-t border-neutral-200 bg-white px-6 py-6 sm:hidden"
            >
                <div className="flex flex-col gap-1">
                    {navigation.map((item) => (
                        <a
                            key={item.href}
                            href={item.href}
                            onClick={() => setMenuOpen(false)}
                            className="flex items-center justify-between py-3 text-lg font-medium"
                        >
                            {item.label}
                            <ArrowUpRight size={18} />
                        </a>
                    ))}

                    <div className="mt-4 flex flex-col gap-3 border-t border-neutral-200 pt-5">
                        {accountLinks}
                    </div>
                </div>
            </nav>
        </header>
    );
}

function Hero() {
    return (
        <section
            id="home"
            className="relative isolate scroll-mt-18 overflow-hidden bg-black text-white"
        >
            <img
                src="/images/novaps/hero-slide-5.jpg"
                alt=""
                fetchPriority="high"
                className="absolute inset-0 -z-20 size-full object-cover object-center grayscale md:left-auto md:w-3/4"
            />

            <div className="absolute inset-0 -z-10 bg-linear-to-t from-black via-black/65 to-black/20 md:bg-linear-to-r md:from-black md:via-black/65 md:to-transparent" />

            <div className="mx-auto flex min-h-[78svh] max-w-7xl items-end px-6 py-16 md:min-h-170 md:items-center lg:px-12">
                <div className="max-w-3xl">
                    <div className="mb-7 flex items-center gap-3">
                        <span className="h-px w-9 bg-white/70" />

                        <p className="text-xs font-medium tracking-[0.22em] text-neutral-300 uppercase">
                            PlayStation rental · Malang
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
                            className="group inline-flex items-center gap-4 rounded-full bg-white px-7 py-4 text-sm font-semibold text-black transition-colors hover:bg-neutral-200"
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

function Benefits() {
    return (
        <section
            aria-label="Rental benefits"
            className="border-b border-neutral-200"
        >
            <div className="mx-auto grid max-w-7xl gap-8 px-6 py-12 md:grid-cols-3 lg:px-12">
                {benefits.map((benefit) => (
                    <div
                        key={benefit.title}
                        className="flex items-start gap-4"
                    >
                        <div className="flex size-12 shrink-0 items-center justify-center rounded-full bg-neutral-100">
                            <benefit.icon size={22} strokeWidth={1.6} />
                        </div>

                        <div>
                            <h2 className="font-semibold tracking-tight">
                                {benefit.title}
                            </h2>

                            <p className="mt-1 text-sm leading-6 text-neutral-500">
                                {benefit.description}
                            </p>
                        </div>
                    </div>
                ))}
            </div>
        </section>
    );
}

function Consoles() {
    return (
        <section
            id="consoles"
            className="mx-auto max-w-7xl scroll-mt-18 px-6 py-20 lg:px-12 lg:py-28"
        >
            <div className="mb-12">
                <p className="mb-4 text-xs font-semibold tracking-[0.2em] text-neutral-500 uppercase">
                    Daftar PlayStation
                </p>

                <h2 className="text-4xl font-semibold tracking-tighter sm:text-5xl lg:text-6xl">
                    Pilih PlayStation.
                </h2>

                <p className="mt-5 max-w-lg leading-7 text-neutral-500">
                    Mulai dari karya klasik yang tak lekang oleh waktu hingga petualangan modern,
                    temukan gim Anda berikutnya.
                </p>
            </div>

            <div className="grid items-start gap-6 md:grid-cols-2">
                {consoles.map((consoleItem, index) => (
                    <article
                        key={consoleItem.model}
                        className="overflow-hidden rounded-3xl border border-neutral-200"
                    >
                        <div
                            className={`group relative flex aspect-video items-center justify-center overflow-hidden ${
                                index === 0
                                    ? 'bg-neutral-100 text-black'
                                    : 'bg-neutral-950 text-white'
                            }`}
                        >
                            <span className="absolute top-6 left-6 text-xs font-medium tracking-widest opacity-60">
                                0{index + 1} / 02
                            </span>

                            <Gamepad2
                                size={180}
                                strokeWidth={0.7}
                                aria-hidden="true"
                                className="absolute -right-8 -bottom-10 -rotate-12 opacity-10 transition-transform duration-500 motion-safe:group-hover:scale-110"
                            />

                            <span className="text-7xl font-bold tracking-[-0.08em] transition-transform duration-500 motion-safe:group-hover:scale-105 lg:text-9xl">
                                {consoleItem.model}
                            </span>
                        </div>

                        <div className="p-6 sm:p-8">
                            <h3 className="text-2xl font-semibold tracking-tight">
                                {consoleItem.name}
                            </h3>

                            <p className="mt-3 text-sm leading-6 text-neutral-500">
                                {consoleItem.description}
                            </p>

                            <div className="mt-6 flex flex-wrap gap-2">
                                {[
                                    '2 Controllers',
                                    'HDMI Cable',
                                    'Game Library',
                                ].map((feature) => (
                                    <span
                                        key={feature}
                                        className="rounded-full bg-neutral-100 px-3 py-1.5 text-xs font-medium text-neutral-600"
                                    >
                                        {feature}
                                    </span>
                                ))}
                            </div>

                            <details className="group mt-7 border-t border-neutral-200 pt-5">
                                <summary className="flex cursor-pointer list-none items-center justify-between text-sm font-semibold [&::-webkit-details-marker]:hidden">
                                    Featured games

                                    <ChevronDown
                                        size={18}
                                        className="transition-transform group-open:rotate-180"
                                    />
                                </summary>

                                <ul className="mt-5 grid gap-3 text-sm text-neutral-600 sm:grid-cols-2">
                                    {consoleItem.games.map((game) => (
                                        <li key={game}>{game}</li>
                                    ))}
                                </ul>
                            </details>
                        </div>
                    </article>
                ))}
            </div>
        </section>
    );
}

function HowItWorks() {
    return (
        <section
            id="how-it-works"
            className="scroll-mt-18 bg-neutral-100"
        >
            <div className="mx-auto max-w-7xl px-6 py-20 lg:px-12 lg:py-28">
                <p className="mb-4 text-xs font-semibold tracking-[0.2em] text-neutral-500 uppercase">
                    Cara Sewa
                </p>

                <h2 className="text-4xl font-semibold tracking-tighter sm:text-5xl lg:text-6xl">
                    Tiga Langkah Memulai.
                </h2>

                <div className="mt-14 grid gap-10 md:grid-cols-3">
                    {rentalSteps.map((step) => (
                        <div
                            key={step.number}
                            className="border-t border-neutral-300 pt-6"
                        >
                            <span className="text-5xl font-medium tracking-tighter text-neutral-400">
                                {step.number}
                            </span>

                            <h3 className="mt-6 text-xl font-semibold tracking-tight">
                                {step.title}
                            </h3>

                            <p className="mt-3 max-w-xs text-sm leading-6 text-neutral-500">
                                {step.description}
                            </p>
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
}

function Footer() {
    return (
        <footer className="bg-black text-white">
            <div className="mx-auto max-w-7xl px-6 py-12 lg:px-12">
                <div className="flex flex-col justify-between gap-8 sm:flex-row sm:items-center">
                    <div>
                        <a
                            href="#home"
                            className="text-3xl font-bold tracking-tighter"
                        >
                            NovaPS<span className="text-neutral-500">.</span>
                        </a>

                        <p className="mt-3 text-sm text-neutral-400">
                            PlayStation rental in Malang, Indonesia.
                        </p>
                    </div>

                    <a
                        href="https://www.google.com/maps/search/?api=1&query=Sewa.Psmalang%20By%20MODERATE%20ENTERTAIN"
                        target="_blank"
                        rel="noopener noreferrer"
                        className="inline-flex w-fit items-center gap-3 rounded-full border border-neutral-700 px-5 py-3 text-sm transition-colors hover:bg-white hover:text-black"
                    >
                        <MapPin size={17} />
                        Find our location
                        <ArrowUpRight size={16} />
                    </a>
                </div>

                <div className="mt-10 flex flex-col justify-between gap-4 border-t border-neutral-800 pt-6 text-sm text-neutral-400 sm:flex-row">
                    <p>
                        © {new Date().getFullYear()} NovaPS. All rights
                        reserved.
                    </p>

                    <a
                        href="#home"
                        className="transition-colors hover:text-white"
                    >
                        Back to top ↑
                    </a>
                </div>
            </div>
        </footer>
    );
}

export default function Welcome() {
    return (
        <>
            <Head title="PlayStation Rental" />

            <div className="min-h-screen bg-white text-black selection:bg-black selection:text-white">
                <Navbar />

                <main>
                    <Hero />
                    <Benefits />
                    <Consoles />
                    <HowItWorks />
                </main>

                <Footer />
            </div>
        </>
    );
}