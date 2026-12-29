import { Head, Link, useForm } from '@inertiajs/react';
import {
    ArrowLeft,
    ArrowRight,
    Banknote,
    Gamepad2,
    MapPin,
} from 'lucide-react';
import { home } from '@/routes';
import { dashboard } from '@/routes/customer';
import { useCallback, useState } from 'react';
import CheckoutCountdown from '@/components/customer/checkout-countdown';

type CheckoutData = {
    category: string;
    start: string;
    end: string;
    days: number;
    quantity: number;
    subtotal: number;
    shipping: number;
    total: number;
    address: string;
    action: string;
    source: 'dashboard' | 'home';
    startInput: string;
    expiresAt: string;
    expiresAtMs: number;
    serverNowMs: number;
};

type CheckoutProps = {
    checkout: CheckoutData | null;
    unavailable: string | null;
    retryUrl?: string;
    errors: {
        order?: string;
    };
};

const rupiah = new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
    maximumFractionDigits: 2,
});

export default function Checkout({
    checkout,
    unavailable,
    retryUrl,
    errors,
}: CheckoutProps) {
    const form = useForm({
        address: checkout?.address ?? '',
    });

    const [expiredAction, setExpiredAction] = useState<string | null>(null);

    const action = checkout?.action;

    const handleExpire = useCallback(() => {
        if (action) {
            setExpiredAction(action);
        }
    }, [action]);

    const expired = action !== undefined && expiredAction === action;

    if (!checkout) {
        return (
            <>
                <Head title="Konsol tidak tersedia" />

                <div className="mx-auto max-w-7xl px-6 py-24 text-center lg:px-12">
                    <Gamepad2
                        size={48}
                        strokeWidth={1.3}
                        className="mx-auto"
                        aria-hidden="true"
                    />

                    <h1 className="mt-6 text-4xl font-semibold tracking-tighter">
                        Jadwal tidak tersedia
                    </h1>

                    <p className="mt-4 text-neutral-500">{unavailable}</p>

                    <Link
                        href={retryUrl ?? `${dashboard().url}#booking`}
                        className="mt-8 inline-flex items-center gap-3 rounded-full bg-black px-6 py-3 text-sm font-medium text-white"
                    >
                        Pilih jadwal lain
                        <ArrowRight size={18} aria-hidden="true" />
                    </Link>
                </div>
            </>
        );
    }

    const query = {
        start: checkout.startInput,
        days: checkout.days,
        quantity: checkout.quantity,
    };

    const backUrl =
        checkout.source === 'dashboard'
            ? `${dashboard({ query }).url}#console-results`
            : `${home({ query }).url}#consoles`;

    return (
        <>
            <Head title="Konfirmasi pesanan" />

            <div className="mx-auto max-w-7xl px-6 py-12 lg:px-12 lg:py-20">
                <Link
                    href={backUrl}
                    className="inline-flex items-center gap-2 text-sm text-neutral-500 hover:text-black"
                >
                    <ArrowLeft size={16} aria-hidden="true" />
                    Kembali ke pilihan konsol
                </Link>

                <header className="mt-10 mb-12">
                    <p className="mb-4 text-xs font-semibold tracking-[0.2em] text-neutral-500 uppercase">
                        Sewa PlayStation
                    </p>

                    <h1 className="text-4xl font-semibold tracking-tighter sm:text-5xl lg:text-6xl">
                        Konfirmasi pesanan.
                    </h1>

                    <p className="mt-4 text-neutral-500">
                        Periksa jadwal dan alamat pengirimanmu sebelum membuat
                        pesanan.
                    </p>
                </header>

                <form
                    className="grid items-start gap-8 lg:grid-cols-5"
                    onSubmit={(event) => {
                        event.preventDefault();

                        if (expired || form.processing) {
                            return;
                        }

                        form.post(checkout.action, {
                            preserveScroll: true,
                        });
                    }}
                >
                    <div className="grid min-w-0 gap-6 lg:col-span-3">
                        <section className="rounded-3xl border border-neutral-200 p-6 sm:p-8">
                            <div className="flex items-center gap-4">
                                <div className="flex size-14 shrink-0 items-center justify-center rounded-2xl bg-neutral-100">
                                    <Gamepad2
                                        size={28}
                                        strokeWidth={1.5}
                                        aria-hidden="true"
                                    />
                                </div>

                                <div>
                                    <h2 className="text-2xl font-semibold tracking-tighter">
                                        {checkout.category}
                                    </h2>

                                    <p className="mt-1 text-sm text-neutral-500">
                                        {checkout.quantity} unit
                                        {' · '}
                                        {checkout.days} hari
                                    </p>
                                </div>
                            </div>

                            <dl className="mt-7 grid gap-5 border-t border-neutral-200 pt-6 sm:grid-cols-2">
                                <div>
                                    <dt className="text-sm text-neutral-500">
                                        Jadwal mulai sewa
                                    </dt>

                                    <dd className="mt-2 text-sm font-semibold">
                                        {checkout.start}
                                    </dd>
                                </div>

                                <div>
                                    <dt className="text-sm text-neutral-500">
                                        Perkiraan pengembalian
                                    </dt>

                                    <dd className="mt-2 text-sm font-semibold">
                                        {checkout.end}
                                    </dd>
                                </div>
                            </dl>
                        </section>

                        <section className="rounded-3xl border border-neutral-200 p-6 sm:p-8">
                            <div className="flex items-center gap-3">
                                <MapPin
                                    size={23}
                                    strokeWidth={1.5}
                                    aria-hidden="true"
                                />

                                <h2 className="text-2xl font-semibold tracking-tighter">
                                    Alamat pengiriman
                                </h2>
                            </div>

                            <label
                                htmlFor="address"
                                className="mt-6 block text-sm font-medium"
                            >
                                Alamat lengkap
                            </label>

                            <textarea
                                id="address"
                                required
                                minLength={10}
                                maxLength={500}
                                rows={5}
                                value={form.data.address}
                                onChange={(event) =>
                                    form.setData('address', event.target.value)
                                }
                                placeholder="Nama jalan, nomor rumah, kelurahan, kecamatan, dan patokan lokasi"
                                className="mt-3 w-full resize-y rounded-2xl border border-neutral-300 bg-white p-4 text-base text-black placeholder:text-neutral-400 focus:border-black focus:ring-1 focus:ring-black focus:outline-none"
                            />

                            {form.errors.address && (
                                <p
                                    role="alert"
                                    className="mt-2 text-sm font-medium text-red-600"
                                >
                                    {form.errors.address}
                                </p>
                            )}

                            <p className="mt-3 text-xs leading-5 text-neutral-500">
                                Alamat ini hanya digunakan untuk pesanan ini.
                                Alamat pada profilmu tidak akan berubah.
                            </p>
                        </section>

                        <section className="rounded-3xl border border-neutral-200 p-6 sm:p-8">
                            <h2 className="text-2xl font-semibold tracking-tighter">
                                Metode pembayaran
                            </h2>

                            <div className="mt-6 flex items-center gap-4 rounded-2xl border border-black p-5">
                                <Banknote
                                    size={26}
                                    strokeWidth={1.5}
                                    aria-hidden="true"
                                />

                                <div>
                                    <p className="font-semibold">Tunai</p>

                                    <p className="mt-1 text-sm text-neutral-500">
                                        Bayar saat konsol diantar.
                                    </p>
                                </div>
                            </div>
                        </section>
                    </div>

                    <aside className="min-w-0 rounded-3xl bg-black p-6 text-white sm:p-8 lg:sticky lg:top-28 lg:col-span-2">
                        <CheckoutCountdown
                            key={checkout.action}
                            expiresAtMs={checkout.expiresAtMs}
                            serverNowMs={checkout.serverNowMs}
                            onExpire={handleExpire}
                        />

                        <h2 className="text-2xl font-semibold tracking-tighter">
                            Ringkasan pesanan
                        </h2>

                        <dl className="mt-8 grid gap-5 text-sm">
                            <div className="flex justify-between gap-4">
                                <dt className="text-neutral-400">Konsol</dt>

                                <dd>{checkout.category}</dd>
                            </div>

                            <div className="flex justify-between gap-4">
                                <dt className="text-neutral-400">Jumlah</dt>

                                <dd>{checkout.quantity} unit</dd>
                            </div>

                            <div className="flex justify-between gap-4">
                                <dt className="text-neutral-400">Durasi</dt>

                                <dd>{checkout.days} hari</dd>
                            </div>

                            <div className="flex justify-between gap-4">
                                <dt className="text-neutral-400">Biaya sewa</dt>

                                <dd>
                                    {rupiah.format(checkout.subtotal / 100)}
                                </dd>
                            </div>

                            <div className="flex justify-between gap-4">
                                <dt className="text-neutral-400">
                                    Ongkos kirim
                                </dt>

                                <dd>{rupiah.format(checkout.shipping)}</dd>
                            </div>
                        </dl>

                        <div className="mt-8 border-t border-neutral-800 pt-7">
                            <p className="text-sm text-neutral-400">
                                Total pembayaran
                            </p>

                            <p className="mt-2 text-3xl font-semibold tracking-tighter wrap-anywhere sm:text-4xl">
                                {rupiah.format(checkout.total / 100)}
                            </p>
                        </div>

                        {errors.order && (
                            <p
                                role="alert"
                                className="mt-6 rounded-2xl bg-neutral-900 p-4 text-sm leading-6 text-white"
                            >
                                {errors.order}
                            </p>
                        )}

                        {expired ? (
                            <div className="mt-8">
                                <p
                                    role="alert"
                                    className="mb-4 text-sm leading-6 text-neutral-300"
                                >
                                    Waktu checkout sudah habis. Periksa kembali
                                    ketersediaan konsol untuk melanjutkan.
                                </p>

                                <Link
                                    href={
                                        checkout.source === 'dashboard'
                                            ? `${dashboard().url}#booking`
                                            : `${home().url}#consoles`
                                    }
                                    className="flex w-full items-center justify-between gap-4 rounded-full bg-white px-6 py-4 text-sm font-semibold text-black hover:bg-neutral-200"
                                >
                                    Pilih jadwal kembali
                                    <ArrowRight size={19} aria-hidden="true" />
                                </Link>
                            </div>
                        ) : (
                            <button
                                type="submit"
                                disabled={form.processing}
                                className="mt-8 flex w-full cursor-pointer items-center justify-between gap-4 rounded-full bg-white px-6 py-4 text-sm font-semibold text-black transition-colors hover:bg-neutral-200 disabled:cursor-not-allowed disabled:opacity-50"
                            >
                                {form.processing
                                    ? 'Memproses pesanan…'
                                    : 'Buat pesanan'}

                                <ArrowRight size={19} aria-hidden="true" />
                            </button>
                        )}

                        <div className="mt-5 space-y-3 text-xs leading-5 text-neutral-400">
                            <p>
                                Konfirmasikan pesanan sebelum{' '}
                                {checkout.expiresAt}.
                            </p>

                            <p>
                                Jika jadwal mulai terlewati selama checkout,
                                waktu sewa akan disesuaikan saat pesanan dibuat
                                tanpa mengurangi durasi sewa.
                            </p>

                            <p>
                                Stok dan biaya sewa akan diperiksa kembali
                                sebelum pesanan disimpan.
                            </p>
                        </div>
                    </aside>
                </form>
            </div>
        </>
    );
}
