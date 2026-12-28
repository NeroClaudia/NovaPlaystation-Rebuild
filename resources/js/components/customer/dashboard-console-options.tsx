import { Link } from '@inertiajs/react';
import { ArrowUpRight, Gamepad2 } from 'lucide-react';
import type { Schedule } from '@/components/customer/availability-form';
import { checkout } from '@/routes/customer';

type DashboardConsoleOptionsProps = {
    schedule: Schedule;
};

const consoles = [
    {
        model: 'PS3',
        name: 'PlayStation 3',
    },
    {
        model: 'PS4',
        name: 'PlayStation 4',
    },
];

const rupiah = new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
    maximumFractionDigits: 2,
});

export default function DashboardConsoleOptions({
    schedule,
}: DashboardConsoleOptionsProps) {
    return (
        <section
            id="console-results"
            aria-labelledby="console-results-title"
            className="mt-10 scroll-mt-24"
        >
            <div className="mb-6">
                <p className="mb-3 text-xs font-semibold tracking-[0.2em] text-neutral-500 uppercase">
                    Langkah 2
                </p>

                <h2
                    id="console-results-title"
                    className="text-3xl font-semibold tracking-tighter sm:text-4xl"
                >
                    Pilih konsolmu.
                </h2>

                <p className="mt-3 text-sm text-neutral-500">
                    Harga untuk {schedule.quantity} unit selama {schedule.days}{' '}
                    hari, belum termasuk ongkos kirim.
                </p>
            </div>

            <div className="grid gap-5 md:grid-cols-2">
                {consoles.map((item) => {
                    const units = schedule.units[item.model] ?? 0;

                    const estimate = schedule.estimates[item.model] ?? null;

                    const available =
                        units >= schedule.quantity && estimate !== null;

                    return (
                        <article
                            key={item.model}
                            className="flex min-w-0 flex-col rounded-3xl border border-neutral-200 p-6 transition-colors hover:border-neutral-400 sm:p-8"
                        >
                            <div className="flex flex-wrap items-center justify-between gap-4">
                                <div className="flex items-center gap-4">
                                    <div className="flex size-14 items-center justify-center rounded-2xl bg-neutral-100">
                                        <Gamepad2
                                            size={28}
                                            strokeWidth={1.5}
                                            aria-hidden="true"
                                        />
                                    </div>

                                    <div>
                                        <h3 className="text-xl font-semibold tracking-tight">
                                            {item.name}
                                        </h3>

                                        <p className="mt-1 text-sm text-neutral-500">
                                            {units} unit tersedia
                                        </p>
                                    </div>
                                </div>

                                <span
                                    className={
                                        available
                                            ? 'rounded-full bg-black px-3 py-1.5 text-xs font-medium text-white'
                                            : 'rounded-full bg-neutral-100 px-3 py-1.5 text-xs font-medium text-neutral-500'
                                    }
                                >
                                    {available
                                        ? 'Tersedia'
                                        : 'Stok tidak cukup'}
                                </span>
                            </div>

                            <div className="mt-7 flex-1 border-t border-neutral-200 pt-6">
                                {available && estimate !== null ? (
                                    <>
                                        <p className="text-sm text-neutral-500">
                                            Estimasi biaya sewa
                                        </p>

                                        <p className="mt-2 text-3xl font-semibold tracking-tighter wrap-anywhere sm:text-4xl">
                                            {rupiah.format(Number(estimate))}
                                        </p>
                                    </>
                                ) : (
                                    <p className="text-sm leading-6 text-neutral-500">
                                        Kurangi jumlah konsol atau pilih jadwal
                                        sewa yang lain.
                                    </p>
                                )}
                            </div>

                            {available ? (
                                <Link
                                    href={checkout({
                                        query: {
                                            category: item.model,
                                            start: schedule.start,
                                            days: schedule.days,
                                            quantity: schedule.quantity,
                                            source: 'dashboard',
                                        },
                                    })}
                                    className="mt-7 flex items-center justify-between gap-4 rounded-full bg-black px-6 py-4 text-sm font-medium text-white transition-colors hover:bg-neutral-800"
                                >
                                    Pesan {item.model}
                                    <ArrowUpRight
                                        size={19}
                                        aria-hidden="true"
                                    />
                                </Link>
                            ) : (
                                <button
                                    type="button"
                                    disabled
                                    className="mt-7 cursor-not-allowed rounded-full bg-neutral-100 px-6 py-4 text-sm font-medium text-neutral-400"
                                >
                                    Tidak tersedia
                                </button>
                            )}
                        </article>
                    );
                })}
            </div>
        </section>
    );
}
