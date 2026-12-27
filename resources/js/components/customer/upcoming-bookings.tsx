import { Link } from '@inertiajs/react';
import { ArrowLeft, ArrowRight, CalendarDays } from 'lucide-react';
import { transaction } from '@/routes/customer';

export type UpcomingBooking = {
    id: number;
    code: string;
    start: string;
    units: number;
    status: string;
};

export type UpcomingBookingsData = {
    items: UpcomingBooking[];
    previous: string | null;
    next: string | null;
};

type UpcomingBookingsProps = {
    bookings: UpcomingBookingsData;
};

export default function UpcomingBookings({ bookings }: UpcomingBookingsProps) {
    return (
        <section className="mt-12" aria-labelledby="upcoming-bookings-title">
            <div className="mb-6">
                <h2
                    id="upcoming-bookings-title"
                    className="text-2xl font-semibold tracking-tighter sm:text-3xl"
                >
                    Pesanan yang diproses
                </h2>

                <p className="mt-2 text-sm text-neutral-500">
                    Pantau jadwal dan status pesananmu.
                </p>
            </div>

            {bookings.items.length === 0 ? (
                <div className="flex flex-col items-center justify-center rounded-3xl border border-dashed border-neutral-300 px-6 py-14 text-center">
                    <div className="mb-5 flex size-16 items-center justify-center rounded-full bg-neutral-100">
                        <CalendarDays
                            size={30}
                            strokeWidth={1.5}
                            aria-hidden="true"
                        />
                    </div>

                    <h3 className="text-xl font-semibold tracking-tight">
                        {bookings.previous
                            ? 'Tidak ada pesanan lain'
                            : 'Belum ada pesanan yang diproses'}
                    </h3>

                    <p className="mt-2 max-w-sm text-sm leading-6 text-neutral-500">
                        {bookings.previous
                            ? 'Kembali ke halaman sebelumnya untuk melihat pesananmu.'
                            : 'Pesanan yang diproses akan muncul di sini'}
                    </p>
                </div>
            ) : (
                <div className="grid gap-4">
                    {bookings.items.map((booking) => (
                        <article
                            key={booking.id}
                            className="grid items-center gap-6 rounded-3xl border border-neutral-200 p-6 sm:grid-cols-2 lg:grid-cols-3 lg:p-8"
                        >
                            <div className="flex items-center gap-4">
                                <div className="flex size-12 shrink-0 items-center justify-center rounded-2xl bg-neutral-100">
                                    <CalendarDays
                                        size={24}
                                        strokeWidth={1.5}
                                        aria-hidden="true"
                                    />
                                </div>

                                <div>
                                    <h3 className="font-semibold">
                                        <Link
                                            href={transaction({
                                                code: booking.code,
                                            })}
                                            className="underline decoration-neutral-300 underline-offset-4 hover:decoration-black"
                                        >
                                            #{booking.code}
                                        </Link>
                                    </h3>

                                    <p className="mt-1 text-sm text-neutral-500">
                                        {booking.units} konsol
                                    </p>
                                </div>
                            </div>

                            <div>
                                <p className="text-sm text-neutral-500">
                                    Mulai sewa
                                </p>

                                <p className="mt-1 text-sm font-medium">
                                    {booking.start}
                                </p>
                            </div>

                            <div className="lg:text-right">
                                <span className="inline-flex rounded-full bg-neutral-100 px-4 py-2 text-sm font-medium text-black">
                                    {booking.status}
                                </span>
                            </div>
                        </article>
                    ))}
                </div>
            )}

            {(bookings.previous || bookings.next) && (
                <nav
                    aria-label="Halaman pesanan yang diproses"
                    className="mt-6 flex items-center justify-between gap-4"
                >
                    {bookings.previous && (
                        <Link
                            href={bookings.previous}
                            only={['upcomingBookings']}
                            preserveScroll
                            preserveState
                            className="inline-flex items-center gap-2 rounded-full border border-neutral-300 px-5 py-3 text-sm font-medium hover:bg-neutral-100"
                        >
                            <ArrowLeft size={16} aria-hidden="true" />
                            Sebelumnya
                        </Link>
                    )}

                    {bookings.next && (
                        <Link
                            href={bookings.next}
                            only={['upcomingBookings']}
                            preserveScroll
                            preserveState
                            className="ml-auto inline-flex items-center gap-2 rounded-full bg-black px-5 py-3 text-sm font-medium text-white hover:bg-neutral-800"
                        >
                            Berikutnya
                            <ArrowRight size={16} aria-hidden="true" />
                        </Link>
                    )}
                </nav>
            )}
        </section>
    );
}
