import { Head, Link, usePage } from '@inertiajs/react';
import {
    ArrowUpRight,
    CalendarDays,
    ChevronDown,
    Gamepad2,
    ReceiptText,
    UserRound,
} from 'lucide-react';
import ActiveRentals, {
    type ActiveRental,
} from '@/components/customer/active-rentals';
import AvailabilityForm, {
    type Schedule,
} from '@/components/customer/availability-form';
import DashboardConsoleOptions from '@/components/customer/dashboard-console-options';
import UpcomingBookings, {
    type UpcomingBookingsData,
} from '@/components/customer/upcoming-bookings';
import { history as rentalHistory } from '@/routes/customer';
import { edit } from '@/routes/profile';
import { useAvailabilitySearch } from '@/hooks/use-availability-search';

type CustomerDashboardProps = {
    activeRentals: ActiveRental[];
    upcomingBookings: UpcomingBookingsData;
    availability: {
        schedule: Schedule | null;
        scheduleError: string | null;
    };
};

const steps = [
    {
        number: '01',
        title: 'Tentukan jadwal',
        icon: CalendarDays,
    },
    {
        number: '02',
        title: 'Pilih konsol',
        icon: Gamepad2,
    },
    {
        number: '03',
        title: 'Konfirmasi pesanan',
        icon: ReceiptText,
    },
];

export default function CustomerDashboard({
    activeRentals,
    upcomingBookings,
    availability,
}: CustomerDashboardProps) {
    const { user } = usePage().props.auth;

    const search = useAvailabilitySearch(availability.schedule);

    const fields = [
        ['Nama lengkap', user.name],
        ['Email', user.email],
        ['Nomor HP', user.phone || 'Belum diisi'],
        ['Alamat', user.address || 'Belum diisi'],
    ];

    return (
        <>
            <Head title="Dashboard" />

            <div className="mx-auto max-w-7xl px-6 py-10 lg:px-12 lg:py-16">
                <header className="mb-10 flex flex-col items-start justify-between gap-6 sm:flex-row sm:items-center">
                    <div>
                        <p className="mb-3 text-xs font-semibold tracking-[0.2em] text-neutral-500 uppercase">
                            Dashboard
                        </p>

                        <h1 className="text-4xl font-semibold tracking-tighter wrap-anywhere sm:text-5xl lg:text-6xl">
                            Halo, {user.name.trim().split(/\s+/)[0]}!
                        </h1>

                        <p className="mt-3 text-neutral-500">
                            Mau main apa hari ini?
                        </p>
                    </div>

                    <Link
                        href={rentalHistory()}
                        className="inline-flex shrink-0 items-center gap-3 rounded-full border border-neutral-300 px-5 py-3 text-sm font-medium transition-colors hover:bg-neutral-100"
                    >
                        Riwayat penyewaan
                        <ArrowUpRight size={17} aria-hidden="true" />
                    </Link>
                </header>

                <section
                    id="booking"
                    className="relative isolate scroll-mt-24 overflow-hidden rounded-3xl bg-black p-6 text-white sm:p-9 lg:p-12"
                >
                    <img
                        src="/images/novaps/hero-slide-5.png"
                        alt=""
                        className="absolute inset-0 -z-20 size-full object-cover object-center opacity-30 grayscale"
                    />

                    <div className="absolute inset-0 -z-10 bg-linear-to-r from-black/90 via-black/65 to-black/40" />

                    <div className="grid items-center gap-10 lg:grid-cols-2 lg:gap-16">
                        <div>
                            <p className="mb-4 text-xs font-medium tracking-[0.2em] text-neutral-300 uppercase">
                                Pesan PlayStation
                            </p>

                            <h2 className="max-w-md text-4xl font-semibold tracking-tighter sm:text-5xl">
                                Mulai sewa di sini.
                            </h2>

                            <p className="mt-5 max-w-md text-sm leading-7 text-neutral-300 sm:text-base">
                                Tentukan jadwal bermainmu untuk melihat harga
                                dan ketersediaan PlayStation 3 dan PlayStation
                                4.
                            </p>

                            <ol className="mt-8 grid gap-4">
                                {steps.map((step) => (
                                    <li
                                        key={step.number}
                                        className="flex items-center gap-4"
                                    >
                                        <div className="flex size-10 shrink-0 items-center justify-center rounded-full border border-white/25 bg-white/10">
                                            <step.icon
                                                size={18}
                                                strokeWidth={1.5}
                                                aria-hidden="true"
                                            />
                                        </div>

                                        <span className="text-sm font-medium">
                                            {step.title}
                                        </span>
                                    </li>
                                ))}
                            </ol>
                        </div>

                        <div className="min-w-0 rounded-3xl border border-white/15 bg-white/5 p-5 backdrop-blur-sm sm:p-7">
                            <p className="text-xs font-medium tracking-[0.2em] text-neutral-300 uppercase">
                                Langkah 1
                            </p>

                            <h3 className="mt-2 text-2xl font-semibold tracking-tight">
                                Tentukan jadwal sewa
                            </h3>

                            <AvailabilityForm
                                search={search}
                                scheduleError={availability.scheduleError}
                                fromDashboard
                            />
                        </div>
                    </div>
                </section>

                {search.schedule && (
                    <DashboardConsoleOptions schedule={search.schedule} />
                )}

                <ActiveRentals rentals={activeRentals} />

                <UpcomingBookings bookings={upcomingBookings} />

                <details className="group mt-12 rounded-3xl border border-neutral-200 p-6 sm:p-8">
                    <summary className="flex cursor-pointer list-none items-center justify-between gap-4 [&::-webkit-details-marker]:hidden">
                        <div className="flex items-center gap-4">
                            <div className="flex size-12 shrink-0 items-center justify-center rounded-full bg-neutral-100">
                                <UserRound
                                    size={22}
                                    strokeWidth={1.5}
                                    aria-hidden="true"
                                />
                            </div>

                            <div>
                                <h2 className="text-xl font-semibold tracking-tight">
                                    Informasi akun
                                </h2>

                                <p className="mt-1 text-sm text-neutral-500">
                                    Lihat informasi pribadi dan alamatmu.
                                </p>
                            </div>
                        </div>

                        <ChevronDown
                            size={20}
                            className="shrink-0 transition-transform group-open:rotate-180"
                            aria-hidden="true"
                        />
                    </summary>

                    <dl className="mt-7 grid gap-6 border-t border-neutral-200 pt-7 sm:grid-cols-2">
                        {fields.map(([label, value]) => (
                            <div key={label} className="min-w-0">
                                <dt className="text-sm text-neutral-500">
                                    {label}
                                </dt>

                                <dd className="mt-2 font-medium wrap-anywhere">
                                    {value}
                                </dd>
                            </div>
                        ))}
                    </dl>

                    <Link
                        href={edit()}
                        className="mt-7 inline-flex items-center gap-3 rounded-full bg-black px-5 py-3 text-sm font-medium text-white hover:bg-neutral-800"
                    >
                        Ubah profil
                        <ArrowUpRight size={17} aria-hidden="true" />
                    </Link>
                </details>
            </div>
        </>
    );
}
