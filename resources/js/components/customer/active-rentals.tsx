import { Link, router } from '@inertiajs/react';
import { Gamepad2 } from 'lucide-react';
import { useEffect, useState } from 'react';
import { transaction } from '@/routes/customer';

export type ActiveRental = {
    id: number;
    bookingCode: string;
    device: string;
    start: string;
    deadline: string;
    overdue: boolean;
    endMs: number;
    asOfMs: number;
};

type ActiveRentalsProps = {
    rentals: ActiveRental[];
};

function timeLabel(rental: ActiveRental, now: number) {
    const diff = rental.endMs - now;

    if (rental.overdue && diff > 0) {
        return 'Terlambat';
    }

    const total = Math.ceil(Math.abs(diff) / 60_000);

    const hours = Math.floor(total / 60);

    const minutes = total % 60;

    const duration = hours
        ? `${hours} jam ${minutes} menit`
        : `${minutes} menit`;

    return diff <= 0 ? `Terlambat ${duration}` : `Tersisa ${duration}`;
}

export default function ActiveRentals({ rentals }: ActiveRentalsProps) {
    const sync = rentals[0]?.asOfMs;

    const [clock, setClock] = useState(0);

    const now = Math.max(clock, sync ?? 0);

    useEffect(() => {
        if (sync === undefined) {
            return;
        }

        const started = performance.now();

        let loading = false;

        let lastAttempt = 0;

        function tick() {
            if (document.hidden || sync === undefined) {
                return;
            }

            const elapsed = performance.now() - started;

            setClock(sync + elapsed);

            if (elapsed - lastAttempt >= 300_000 && !loading) {
                loading = true;

                lastAttempt = elapsed;

                router.reload({
                    only: ['activeRentals'],

                    onFinish: () => {
                        loading = false;
                    },
                });
            }
        }

        const timer = window.setInterval(tick, 15_000);

        document.addEventListener('visibilitychange', tick);

        return () => {
            window.clearInterval(timer);

            document.removeEventListener('visibilitychange', tick);
        };
    }, [sync]);

    return (
        <section className="mt-12" aria-labelledby="active-rentals-title">
            <div className="mb-6 flex items-center gap-3">
                <h2
                    id="active-rentals-title"
                    className="text-2xl font-semibold tracking-tighter sm:text-3xl"
                >
                    Penyewaan aktif
                </h2>

                <span className="inline-flex size-7 items-center justify-center rounded-full bg-neutral-100 text-sm font-medium">
                    {rentals.length}
                </span>
            </div>

            {rentals.length === 0 ? (
                <div className="flex flex-col items-center justify-center rounded-3xl border border-dashed border-neutral-300 px-6 py-14 text-center">
                    <div className="mb-5 flex size-16 items-center justify-center rounded-full bg-neutral-100">
                        <Gamepad2
                            size={32}
                            strokeWidth={1.5}
                            aria-hidden="true"
                        />
                    </div>

                    <h3 className="text-xl font-semibold tracking-tight">
                        Belum ada penyewaan aktif
                    </h3>

                    <p className="mt-2 max-w-sm text-sm leading-6 text-neutral-500">
                        Konsol yang sedang kamu sewa akan muncul di sini.
                    </p>
                </div>
            ) : (
                <div className="grid gap-4">
                    {rentals.map((rental) => (
                        <article
                            key={rental.id}
                            className="grid items-center gap-6 rounded-3xl border border-neutral-200 p-6 sm:grid-cols-2 lg:grid-cols-4 lg:p-8"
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
                                                code: rental.bookingCode,
                                            })}
                                            className="underline decoration-neutral-300 underline-offset-4 hover:text-black hover:decoration-black"
                                        >
                                            #{rental.bookingCode}
                                        </Link>
                                    </p>

                                    <h3 className="mt-1 font-semibold wrap-anywhere">
                                        {rental.device}
                                    </h3>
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

                            <div>
                                <p className="text-sm text-neutral-500">
                                    Batas pengembalian
                                </p>

                                <p className="mt-1 text-sm font-medium">
                                    {rental.deadline}
                                </p>
                            </div>

                            <div className="lg:text-right">
                                <span
                                    className={
                                        rental.overdue || now >= rental.endMs
                                            ? 'inline-flex rounded-full bg-black px-4 py-2 text-sm font-medium text-white'
                                            : 'inline-flex rounded-full bg-neutral-100 px-4 py-2 text-sm font-medium text-black'
                                    }
                                >
                                    {timeLabel(rental, now)}
                                </span>
                            </div>
                        </article>
                    ))}
                </div>
            )}
        </section>
    );
}
