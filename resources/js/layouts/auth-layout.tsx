import { Link, usePage } from '@inertiajs/react';
import { ArrowLeft } from 'lucide-react';
import AuthLayoutTemplate from '@/layouts/auth/auth-simple-layout';
import { home } from '@/routes';
import type { AuthLayoutProps } from '@/types';

const novaPages = [
    'auth/login',
    'auth/register',
    'auth/forgot-password',
    'auth/reset-password',
];

export default function AuthLayout(props: AuthLayoutProps) {
    const { component } = usePage();

    if (!novaPages.includes(component)) {
        return <AuthLayoutTemplate {...props} />;
    }

    return (
        <div className="grid min-h-svh bg-background text-foreground lg:grid-cols-2">
            <aside
                aria-hidden="true"
                className="sticky top-0 hidden h-svh flex-col justify-end overflow-hidden bg-black p-12 text-white lg:flex xl:p-16"
            >
                <img
                    src="/images/novaps/hero-slide-5.png"
                    alt=""
                    className="absolute inset-0 size-full object-cover grayscale"
                />

                <div className="absolute inset-0 bg-linear-to-t from-black via-black/40 to-transparent" />

                <div className="relative">
                    <p className="mb-5 text-xs tracking-[0.2em] uppercase">
                        Sewa PlayStation · Malang
                    </p>

                    <p className="text-6xl leading-none font-semibold tracking-tighter xl:text-7xl">
                        Main Bareng,
                        <br />
                        <span className="text-neutral-400">Makin Seru.</span>
                    </p>
                </div>
            </aside>

            <main className="flex min-w-0 flex-col px-6 py-6 sm:px-12 lg:py-10">
                <header className="flex items-center justify-between gap-3">
                    <Link
                        href={home()}
                        className="text-2xl font-bold tracking-tighter"
                    >
                        NovaPS
                        <span className="text-neutral-400">.</span>
                    </Link>

                    <Link
                        href={home()}
                        className="inline-flex items-center gap-2 py-2 text-sm hover:underline"
                    >
                        <ArrowLeft size={16} aria-hidden="true" />
                        Beranda
                    </Link>
                </header>

                <div
                    key={component}
                    className="novaps-auth-enter mx-auto my-auto w-full max-w-md py-10"
                >
                    <h1 className="text-4xl font-semibold tracking-tighter sm:text-5xl">
                        {props.title}
                    </h1>

                    <p className="mt-3 mb-8 text-sm leading-6 text-muted-foreground">
                        {props.description}
                    </p>

                    {props.children}
                </div>
            </main>
        </div>
    );
}
