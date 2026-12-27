import { Link, router, usePage } from '@inertiajs/react';
import { ArrowUpRight, Menu, X } from 'lucide-react';
import { useEffect, useRef, useState } from 'react';
import { dashboard, home, login, logout, register } from '@/routes';

export default function Navbar() {
    const { auth } = usePage().props;
    const { component } = usePage();

    const homeUrl = component === 'welcome' ? '' : home().url;

    const onDashboard = component === 'customer/dashboard';

    const navigation = [
        {
            label: 'Beranda',
            href: `${homeUrl}#home`,
        },
        {
            label: 'Konsol',
            href: `${homeUrl}#consoles`,
        },
        {
            label: 'Cara Sewa',
            href: `${homeUrl}#how-it-works`,
        },
    ];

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
            href={onDashboard ? logout() : dashboard()}
            as={onDashboard ? 'button' : 'a'}
            onClick={() => {
                setMenuOpen(false);

                if (onDashboard) {
                    router.flushAll();
                }
            }}
            className="rounded-full bg-black px-5 py-2.5 text-center text-sm font-medium text-white transition-colors hover:bg-neutral-700"
        >
            {onDashboard ? 'Keluar' : 'Dashboard'}
        </Link>
    ) : (
        <>
            <Link
                href={login()}
                onClick={() => setMenuOpen(false)}
                className="py-2.5 text-center text-sm font-medium text-neutral-600 transition-colors hover:text-black"
            >
                Masuk
            </Link>

            <Link
                href={register()}
                onClick={() => setMenuOpen(false)}
                className="rounded-full bg-black px-5 py-2.5 text-center text-sm font-medium text-white transition-colors hover:bg-neutral-700"
            >
                Daftar
            </Link>
        </>
    );

    return (
        <header className="sticky top-0 z-50 border-b border-neutral-200 bg-white/95 backdrop-blur-md">
            <div className="mx-auto flex h-18 max-w-7xl items-center justify-between px-6 lg:px-12">
                <a
                    href={`${homeUrl}#home`}
                    onClick={() => setMenuOpen(false)}
                    className="text-2xl font-bold tracking-tighter"
                >
                    NovaPS<span className="text-neutral-400">.</span>
                </a>

                <nav
                    aria-label="Navigasi utama"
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
                    aria-label={menuOpen ? 'Tutup menu' : 'Buka menu'}
                    aria-expanded={menuOpen}
                    aria-controls="mobile-menu"
                    onClick={() => setMenuOpen((previous) => !previous)}
                    className="relative flex size-11 items-center justify-center rounded-full transition-colors hover:bg-neutral-100 sm:hidden"
                >
                    <Menu
                        size={24}
                        aria-hidden="true"
                        className={`absolute transition duration-300 ease-out motion-reduce:transition-none ${
                            menuOpen
                                ? 'scale-75 rotate-90 opacity-0'
                                : 'scale-100 rotate-0 opacity-100'
                        }`}
                    />

                    <X
                        size={24}
                        aria-hidden="true"
                        className={`absolute transition duration-300 ease-out motion-reduce:transition-none ${
                            menuOpen
                                ? 'scale-100 rotate-0 opacity-100'
                                : 'scale-75 -rotate-90 opacity-0'
                        }`}
                    />
                </button>
            </div>

            <nav
                id="mobile-menu"
                aria-label="Navigasi seluler"
                inert={!menuOpen}
                className={`absolute inset-x-0 top-full grid overflow-hidden bg-white transition-[grid-template-rows,opacity] duration-300 ease-out motion-reduce:transition-none sm:hidden ${
                    menuOpen
                        ? 'grid-rows-[1fr] opacity-100 shadow-lg'
                        : 'pointer-events-none grid-rows-[0fr] opacity-0'
                }`}
            >
                <div className="min-h-0 overflow-hidden">
                    <div className="flex max-h-[calc(100dvh-4.5rem)] flex-col gap-1 overflow-y-auto border-t border-neutral-200 px-6 py-6">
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
                </div>
            </nav>
        </header>
    );
}
