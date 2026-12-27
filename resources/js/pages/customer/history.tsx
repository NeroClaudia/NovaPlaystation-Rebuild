import { Head, Link, router } from '@inertiajs/react';
import {
    ArrowLeft,
    ArrowRight,
    Gamepad2,
    History as HistoryIcon,
} from 'lucide-react';
import type { FormEvent } from 'react';
import { useEffect, useRef, useState } from 'react';
import { history as rentalHistory, transaction } from '@/routes/customer';

type RentalHistory = {
    id: number;
    code: string;
    device: string;
    start: string;
    status: string;
};

type HistoryProps = {
    filters: {
        q: string;
        status: string;
        from: string;
        to: string;
    };
    rentals: RentalHistory[];
    previous: string | null;
    next: string | null;
};

function getStringValue(data: FormData, key: string): string {
    const value = data.get(key);

    return typeof value === 'string' ? value : '';
}

export default function History({
    filters,
    rentals,
    previous,
    next,
}: HistoryProps) {
    const timer = useRef<number | undefined>(undefined);

    const [from, setFrom] = useState(filters.from);

    const inputClass =
        'mt-2 w-full min-w-0 rounded-xl border border-neutral-300 bg-white px-4 py-3 text-base text-black [color-scheme:light] focus:border-black focus:ring-1 focus:ring-black focus:outline-none';

    useEffect(() => {
        return () => window.clearTimeout(timer.current);
    }, []);

    function submit(event: FormEvent<HTMLFormElement>) {
        event.preventDefault();

        window.clearTimeout(timer.current);

        const data = new FormData(event.currentTarget);

        router.get(
            rentalHistory().url,
            {
                q: getStringValue(data, 'q').trim().toUpperCase(),
                status: getStringValue(data, 'status'),
                from: getStringValue(data, 'from'),
                to: getStringValue(data, 'to'),
            },
            {
                preserveState: true,
                preserveScroll: true,
                replace: true,
            },
        );
    }

    return (
        <>
            <Head title="Riwayat penyewaan" />

            <div className="mx-auto max-w-7xl px-6 py-12 lg:px-12 lg:py-20">
                <div className="mb-10">
                    <p className="mb-3 text-xs font-semibold tracking-[0.2em] text-neutral-500 uppercase">
                        Aktivitas saya
                    </p>

                    <h1 className="text-4xl font-semibold tracking-tighter sm:text-5xl lg:text-6xl">
                        Riwayat penyewaan
                    </h1>

                    <p className="mt-4 text-base text-neutral-500">
                        Lihat kembali penyewaan yang sudah selesai atau
                        dibatalkan.
                    </p>
                </div>

                <form
                    className="mb-10 grid gap-5 rounded-3xl bg-neutral-100 p-6 sm:grid-cols-2 lg:grid-cols-4 lg:p-8"
                    onSubmit={submit}
                    onChange={(event) => {
                        const form = event.currentTarget;

                        window.clearTimeout(timer.current);

                        if (
                            event.target instanceof HTMLInputElement &&
                            event.target.name === 'q'
                        ) {
                            timer.current = window.setTimeout(() => {
                                form.requestSubmit();
                            }, 350);
                        }
                    }}
                >
                    <label className="min-w-0 text-sm font-medium">
                        Kode booking
                        <input
                            name="q"
                            type="search"
                            maxLength={8}
                            pattern="[A-Za-z0-9]*"
                            placeholder="Cari kode booking"
                            defaultValue={filters.q}
                            className={inputClass}
                        />
                    </label>

                    <label className="min-w-0 text-sm font-medium">
                        Status
                        <select
                            name="status"
                            defaultValue={filters.status}
                            className={inputClass}
                        >
                            <option value="">Semua status</option>

                            <option value="Returned">Dikembalikan</option>

                            <option value="Cancelled">Dibatalkan</option>
                        </select>
                    </label>

                    <label className="min-w-0 text-sm font-medium">
                        Dari tanggal
                        <input
                            type="date"
                            name="from"
                            value={from}
                            onChange={(event) => setFrom(event.target.value)}
                            className={inputClass}
                        />
                    </label>

                    <label className="min-w-0 text-sm font-medium">
                        Sampai tanggal
                        <input
                            type="date"
                            name="to"
                            min={from || undefined}
                            defaultValue={filters.to}
                            className={inputClass}
                        />
                    </label>

                    <div className="flex flex-wrap items-center gap-5 sm:col-span-2">
                        <button
                            type="submit"
                            className="cursor-pointer rounded-full bg-black px-6 py-3 text-sm font-medium text-white hover:bg-neutral-800"
                        >
                            Terapkan filter
                        </button>

                        <Link
                            href={rentalHistory()}
                            onClick={() => window.clearTimeout(timer.current)}
                            className="text-sm font-medium underline underline-offset-4"
                        >
                            Hapus filter
                        </Link>
                    </div>
                </form>

                {rentals.length === 0 ? (
                    <div className="flex flex-col items-center justify-center rounded-3xl border border-dashed border-neutral-300 px-6 py-16 text-center">
                        <div className="mb-5 flex size-16 items-center justify-center rounded-full bg-neutral-100">
                            <HistoryIcon
                                size={30}
                                strokeWidth={1.5}
                                aria-hidden="true"
                            />
                        </div>

                        <h2 className="text-xl font-semibold tracking-tight">
                            Tidak ada riwayat ditemukan
                        </h2>

                        <p className="mt-2 max-w-sm text-sm leading-6 text-neutral-500">
                            Riwayat penyewaan akan muncul di sini. Jika
                            menggunakan filter, coba ubah pencarianmu.
                        </p>
                    </div>
                ) : (
                    <div className="grid gap-4">
                        {rentals.map((rental) => (
                            <article
                                key={rental.id}
                                className="grid items-center gap-6 rounded-3xl border border-neutral-200 p-6 sm:grid-cols-2 lg:grid-cols-3 lg:p-8"
                            >
                                <div className="flex items-center gap-4">
                                    <div className="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-neutral-100">
                                        <Gamepad2
                                            size={24}
                                            strokeWidth={1.5}
                                            aria-hidden="true"
                                        />
                                    </div>

                                    <div className="min-w-0">
                                        <p className="text-xs text-neutral-500">
                                            <Link
                                                href={transaction({
                                                    code: rental.code,
                                                })}
                                                onClick={() =>
                                                    window.clearTimeout(
                                                        timer.current,
                                                    )
                                                }
                                                className="underline decoration-neutral-300 underline-offset-4 hover:text-black hover:decoration-black"
                                            >
                                                #{rental.code}
                                            </Link>
                                        </p>

                                        <h2 className="mt-1 font-semibold wrap-anywhere">
                                            {rental.device}
                                        </h2>
                                    </div>
                                </div>

                                <div>
                                    <p className="text-sm text-neutral-500">
                                        Mulai sewa
                                    </p>

                                    <p className="mt-1 text-sm font-medium">
                                        {rental.start}
                                    </p>
                                </div>

                                <div className="lg:text-right">
                                    <span className="inline-flex rounded-full bg-neutral-100 px-4 py-2 text-sm font-medium">
                                        {rental.status}
                                    </span>
                                </div>
                            </article>
                        ))}
                    </div>
                )}

                {(previous || next) && (
                    <nav
                        aria-label="Halaman riwayat penyewaan"
                        className="mt-8 flex items-center justify-between gap-4"
                    >
                        {previous && (
                            <Link
                                href={previous}
                                className="inline-flex items-center gap-2 rounded-full border border-neutral-300 px-5 py-3 text-sm font-medium hover:bg-neutral-100"
                            >
                                <ArrowLeft size={16} />
                                Sebelumnya
                            </Link>
                        )}

                        {next && (
                            <Link
                                href={next}
                                className="ml-auto inline-flex items-center gap-2 rounded-full bg-black px-5 py-3 text-sm font-medium text-white hover:bg-neutral-800"
                            >
                                Berikutnya
                                <ArrowRight size={16} />
                            </Link>
                        )}
                    </nav>
                )}
            </div>
        </>
    );
}
