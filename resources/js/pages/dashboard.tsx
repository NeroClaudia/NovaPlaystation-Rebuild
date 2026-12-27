import { Head, Link, usePage } from '@inertiajs/react';
import { ArrowUpRight } from 'lucide-react';
import { home } from '@/routes';
import { edit } from '@/routes/profile';

export default function CustomerDashboard() {
    const { user } = usePage().props.auth;

    const fields = [
        ['Nama lengkap', user.name],
        ['Email', user.email],
        ['Nomor HP', user.phone || 'Belum diisi'],
    ];

    return (
        <>
            <Head title="Akun saya" />

            <div className="mx-auto max-w-7xl px-6 py-12 lg:px-12 lg:py-20">
                <p className="text-xs font-semibold tracking-widest text-neutral-500 uppercase">
                    Akun saya
                </p>

                <h1 className="mt-3 text-4xl font-semibold tracking-tighter wrap-anywhere sm:text-6xl">
                    Halo, {user.name.trim().split(/\s+/)[0]}!
                </h1>

                <div className="mt-10 grid gap-6 lg:grid-cols-5">
                    <section className="relative isolate overflow-hidden rounded-3xl bg-black p-7 text-white sm:p-10 lg:col-span-3">
                        <img
                            src="/images/novaps/hero-slide-5.png"
                            alt=""
                            className="absolute inset-0 -z-10 size-full object-cover opacity-35 grayscale"
                        />

                        <h2 className="max-w-xs text-3xl font-semibold tracking-tight">
                            Mau main kapan?
                        </h2>

                        <p className="mt-3 max-w-xs leading-6">
                            Pilih konsol dan cek ketersediaannya untuk tanggal
                            yang kamu inginkan.
                        </p>

                        <a
                            href={`${home().url}#consoles`}
                            className="mt-10 inline-flex items-center gap-2 rounded-full bg-white px-5 py-3 text-sm font-medium text-black transition-colors hover:bg-neutral-200"
                        >
                            Cek ketersediaan
                            <ArrowUpRight size={18} aria-hidden="true" />
                        </a>
                    </section>

                    <section className="min-w-0 rounded-3xl border border-neutral-200 p-7 lg:col-span-2">
                        <div className="flex flex-wrap items-center justify-between gap-3">
                            <h2 className="text-xl font-semibold">
                                Profil saya
                            </h2>

                            <Link
                                href={edit()}
                                className="text-sm underline underline-offset-4"
                            >
                                Ubah profil
                            </Link>
                        </div>

                        <dl className="mt-6 grid gap-4">
                            {fields.map(([label, value]) => (
                                <div key={label}>
                                    <dt className="text-sm text-neutral-500">
                                        {label}
                                    </dt>

                                    <dd className="wrap-anywhere">{value}</dd>
                                </div>
                            ))}
                        </dl>
                    </section>
                </div>
            </div>
        </>
    );
}
