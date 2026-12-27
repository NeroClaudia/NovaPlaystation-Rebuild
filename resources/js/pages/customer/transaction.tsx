import { Head, Link } from '@inertiajs/react';
import { ArrowLeft, Gamepad2, History, ReceiptText } from 'lucide-react';
import { dashboard, history as rentalHistory } from '@/routes/customer';

type Booking = {
    code: string;
    status: string;
    payment: string;
    method: string;
    shipping: string;
    total: string;
};

type RentalUnit = {
    id: number;
    name: string;
    status: string;
    start: string;
    end: string;
    returned: string | null;
    cost: string;
    fee: string | null;
    feePaid: boolean;
};

type TransactionProps = {
    booking: Booking;
    units: RentalUnit[];
};

const rupiah = new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
    maximumFractionDigits: 2,
});

function formatRupiah(value: string): string {
    return rupiah.format(Number(value));
}

export default function Transaction({ booking, units }: TransactionProps) {
    return (
        <>
            <Head title={`Detail transaksi #${booking.code}`} />

            <div className="mx-auto max-w-7xl px-6 py-12 sm:py-16 lg:px-12">
                <nav
                    aria-label="Navigasi transaksi"
                    className="flex flex-wrap items-center justify-between gap-4"
                >
                    <Link
                        href={dashboard()}
                        className="inline-flex items-center gap-2 text-sm text-neutral-500 hover:text-black"
                    >
                        <ArrowLeft size={16} aria-hidden="true" />
                        Dashboard
                    </Link>

                    <Link
                        href={rentalHistory()}
                        className="inline-flex items-center gap-2 text-sm text-neutral-500 hover:text-black"
                    >
                        <History size={16} aria-hidden="true" />
                        Riwayat penyewaan
                    </Link>
                </nav>

                <header className="mt-10 mb-10">
                    <p className="mb-3 text-sm text-neutral-500">
                        #{booking.code}
                    </p>

                    <h1 className="text-4xl font-semibold tracking-tighter sm:text-5xl">
                        Detail transaksi
                    </h1>

                    <div className="mt-5 inline-flex items-center gap-2 rounded-full bg-neutral-100 px-4 py-2 text-sm">
                        <span
                            className="size-1.5 rounded-full bg-black"
                            aria-hidden="true"
                        />

                        {booking.status}
                    </div>
                </header>

                <div className="grid items-start gap-8 lg:grid-cols-5">
                    <section
                        aria-labelledby="units-title"
                        className="min-w-0 lg:col-span-3"
                    >
                        <h2
                            id="units-title"
                            className="mb-5 text-2xl font-semibold tracking-tighter"
                        >
                            Konsol yang dipesan
                        </h2>

                        {units.length === 0 ? (
                            <div className="rounded-3xl border border-dashed border-neutral-300 px-6 py-14 text-center">
                                <Gamepad2
                                    size={32}
                                    strokeWidth={1.5}
                                    className="mx-auto mb-4"
                                    aria-hidden="true"
                                />

                                <p className="text-sm text-neutral-500">
                                    Belum ada konsol di pesanan ini.
                                </p>
                            </div>
                        ) : (
                            <div className="grid gap-5">
                                {units.map((unit) => (
                                    <article
                                        key={unit.id}
                                        className="rounded-3xl border border-neutral-200 p-5 sm:p-7"
                                    >
                                        <div className="flex items-center gap-4">
                                            <div className="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-neutral-100">
                                                <Gamepad2
                                                    size={26}
                                                    strokeWidth={1.5}
                                                    aria-hidden="true"
                                                />
                                            </div>

                                            <div className="min-w-0">
                                                <h3 className="text-lg font-semibold tracking-tight wrap-anywhere">
                                                    {unit.name}
                                                </h3>

                                                <p className="mt-1 text-sm text-neutral-500">
                                                    {unit.status}
                                                </p>
                                            </div>
                                        </div>

                                        <dl className="mt-6 grid gap-5 border-t border-neutral-200 pt-6 sm:grid-cols-2">
                                            <div>
                                                <dt className="text-sm text-neutral-500">
                                                    Mulai sewa
                                                </dt>

                                                <dd className="mt-1 text-sm font-medium">
                                                    {unit.start}
                                                </dd>
                                            </div>

                                            <div>
                                                <dt className="text-sm text-neutral-500">
                                                    Batas pengembalian
                                                </dt>

                                                <dd className="mt-1 text-sm font-medium">
                                                    {unit.end}
                                                </dd>
                                            </div>

                                            {unit.returned && (
                                                <div>
                                                    <dt className="text-sm text-neutral-500">
                                                        Dikembalikan pada
                                                    </dt>

                                                    <dd className="mt-1 text-sm font-medium">
                                                        {unit.returned}
                                                    </dd>
                                                </div>
                                            )}
                                        </dl>

                                        <div className="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-neutral-200 pt-5">
                                            <span className="text-sm text-neutral-500">
                                                Biaya sewa
                                            </span>

                                            <span className="font-semibold">
                                                {formatRupiah(unit.cost)}
                                            </span>
                                        </div>

                                        {unit.fee !== null && (
                                            <div className="mt-5 rounded-2xl bg-neutral-100 p-4">
                                                <div className="flex flex-wrap items-center justify-between gap-3">
                                                    <p className="text-sm">
                                                        Denda keterlambatan
                                                    </p>

                                                    <p className="text-sm font-semibold">
                                                        {formatRupiah(unit.fee)}
                                                    </p>
                                                </div>

                                                <p className="mt-2 text-xs text-neutral-500">
                                                    {unit.feePaid
                                                        ? 'Denda sudah dibayar'
                                                        : 'Denda belum dibayar'}
                                                </p>
                                            </div>
                                        )}
                                    </article>
                                ))}
                            </div>
                        )}
                    </section>

                    <aside className="min-w-0 rounded-3xl bg-black p-6 text-white sm:p-8 lg:sticky lg:top-28 lg:col-span-2">
                        <div className="mb-8 flex items-center gap-3">
                            <ReceiptText
                                size={24}
                                strokeWidth={1.5}
                                aria-hidden="true"
                            />

                            <h2 className="text-2xl font-semibold tracking-tighter">
                                Ringkasan pesanan
                            </h2>
                        </div>

                        <dl className="grid gap-5 text-sm">
                            <div className="flex justify-between gap-4">
                                <dt className="text-neutral-400">
                                    Jumlah konsol
                                </dt>

                                <dd>{units.length} unit</dd>
                            </div>

                            <div className="flex justify-between gap-4">
                                <dt className="text-neutral-400">
                                    Metode pembayaran
                                </dt>

                                <dd className="text-right">{booking.method}</dd>
                            </div>

                            <div className="flex justify-between gap-4">
                                <dt className="text-neutral-400">
                                    Status pembayaran
                                </dt>

                                <dd className="text-right">
                                    {booking.payment}
                                </dd>
                            </div>

                            <div className="flex justify-between gap-4">
                                <dt className="text-neutral-400">
                                    Ongkos kirim
                                </dt>

                                <dd>{formatRupiah(booking.shipping)}</dd>
                            </div>
                        </dl>

                        <div className="mt-8 border-t border-neutral-800 pt-7">
                            <p className="text-sm text-neutral-400">
                                Nilai pesanan
                            </p>

                            <p className="mt-2 text-3xl font-semibold tracking-tighter wrap-anywhere sm:text-4xl">
                                {formatRupiah(booking.total)}
                            </p>

                            <p className="mt-4 text-xs leading-relaxed text-neutral-400">
                                Sudah termasuk ongkos kirim. Denda keterlambatan
                                dicatat secara terpisah.
                            </p>
                        </div>
                    </aside>
                </div>
            </div>
        </>
    );
}
