import { router } from '@inertiajs/react';
import { Gamepad2 } from 'lucide-react';
import { useEffect } from 'react';

export type ActiveRental = {
    id: number;
    bookingCode: string;
    device: string;
    start: string;
    deadline: string;
    overdue: boolean;
    remaining: string;
};

type ActiveRentalsProps = {
    rentals: ActiveRental[];
};

export default function ActiveRentals({ rentals }: ActiveRentalsProps) {
    useEffect(() => {
        if (rentals.length === 0) {
            return;
        }

        const timer = window.setInterval(() => {
            if (document.visibilityState === 'visible') {
                router.reload({
                    only: ['activeRentals'],
                });
            }
        }, 60000);

        return () => window.clearInterval(timer);
    }, [rentals.length]);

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
                                        #{rental.bookingCode}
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
                                        rental.overdue
                                            ? 'inline-flex rounded-full bg-black px-4 py-2 text-sm font-medium text-white'
                                            : 'inline-flex rounded-full bg-neutral-100 px-4 py-2 text-sm font-medium text-black'
                                    }
                                >
                                    {rental.remaining}
                                </span>
                            </div>
                        </article>
                    ))}
                </div>
            )}
        </section>
    );
}
