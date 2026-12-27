import { Head, Link, usePage } from '@inertiajs/react';
import AvailabilityForm from '@/components/customer/availability-form';
import { edit } from '@/routes/profile';
import ActiveRentals, {
    type ActiveRental,
} from '@/components/customer/active-rentals';
import UpcomingBookings, {
    type UpcomingBookingsData,
} from '@/components/customer/upcoming-bookings';
import { ArrowUpRight } from 'lucide-react';
import { history as rentalHistory } from '@/routes/customer';

type CustomerDashboardProps = {
    activeRentals: ActiveRental[];
    upcomingBookings: UpcomingBookingsData;
};

export default function CustomerDashboard({
    activeRentals,
    upcomingBookings,
}: CustomerDashboardProps) {
    const { user } = usePage().props.auth;

    const fields = [
        ['Nama lengkap', user.name],
        ['Email', user.email],
        ['Nomor HP', user.phone || 'Belum diisi'],
    ];

    return (
        <>
            <Head title="Dashboard" />

            <div className="mx-auto max-w-7xl px-6 py-12 lg:px-12 lg:py-20">
                <div className="mb-10">
                    <p className="mb-3 text-xs font-semibold tracking-[0.2em] text-neutral-500 uppercase">
                        Dashboard
                    </p>

                    <h1 className="text-4xl font-semibold tracking-tighter wrap-anywhere sm:text-5xl lg:text-6xl">
                        Halo, {user.name.trim().split(/\s+/)[0]}!
                    </h1>

                    <p className="mt-4 text-base text-neutral-500">
                        Siap main lagi hari ini?
                    </p>
                </div>

                <div className="grid items-stretch gap-6 lg:grid-cols-5">
                    <section className="relative isolate min-w-0 overflow-hidden rounded-3xl bg-black p-6 text-white sm:p-8 lg:col-span-3">
                        <img
                            src="/images/novaps/hero-slide-5.png"
                            alt=""
                            className="absolute inset-0 -z-10 size-full object-cover opacity-25 grayscale"
                        />

                        <div className="absolute inset-0 -z-10 bg-linear-to-r from-black/70 to-transparent" />

                        <div>
                            <p className="mb-3 text-xs font-medium tracking-[0.2em] text-neutral-300 uppercase">
                                Sewa PlayStation
                            </p>

                            <h2 className="text-3xl font-semibold tracking-tighter sm:text-4xl">
                                Mau main kapan?
                            </h2>

                            <p className="mt-3 max-w-md text-sm leading-6 text-neutral-300">
                                Pilih jadwal sewa untuk melihat harga dan
                                ketersediaan PS3 dan PS4.
                            </p>
                        </div>

                        <AvailabilityForm
                            schedule={null}
                            scheduleError={null}
                            fromDashboard
                        />
                    </section>

                    <section className="flex min-w-0 flex-col rounded-3xl border border-neutral-200 p-6 sm:p-8 lg:col-span-2">
                        <div className="flex flex-wrap items-center justify-between gap-3">
                            <h2 className="text-2xl font-semibold tracking-tight">
                                Profil saya
                            </h2>

                            <Link
                                href={edit()}
                                className="text-sm font-medium underline underline-offset-4"
                            >
                                Ubah profil
                            </Link>
                        </div>

                        <dl className="mt-6 divide-y divide-neutral-200">
                            {fields.map(([label, value]) => (
                                <div
                                    key={label}
                                    className="py-4 first:pt-0 last:pb-0"
                                >
                                    <dt className="text-sm text-neutral-500">
                                        {label}
                                    </dt>

                                    <dd className="mt-1 font-medium wrap-anywhere">
                                        {value}
                                    </dd>
                                </div>
                            ))}
                        </dl>
                    </section>
                </div>
                <ActiveRentals rentals={activeRentals} />

                <UpcomingBookings bookings={upcomingBookings} />

                <section className="mt-12 flex flex-col items-start justify-between gap-6 rounded-3xl bg-neutral-100 p-6 sm:flex-row sm:items-center lg:p-8">
                    <div>
                        <h2 className="text-2xl font-semibold tracking-tighter">
                            Riwayat penyewaan
                        </h2>

                        <p className="mt-2 text-sm text-neutral-500">
                            Lihat kembali konsol yang pernah kamu sewa.
                        </p>
                    </div>

                    <Link
                        href={rentalHistory()}
                        className="inline-flex shrink-0 items-center gap-3 rounded-full bg-black px-6 py-3 text-sm font-medium text-white hover:bg-neutral-800"
                    >
                        Lihat riwayat
                        <ArrowUpRight size={18} aria-hidden="true" />
                    </Link>
                </section>
            </div>
        </>
    );
}
