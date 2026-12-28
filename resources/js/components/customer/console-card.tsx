import { Link, usePage } from '@inertiajs/react';
import { ArrowUpRight, ChevronDown, Gamepad2 } from 'lucide-react';
import { checkout } from '@/routes/customer';

type ConsoleCardProps = {
    consoleItem: {
        name: string;
        model: string;
        description: string;
        games: string[];
    };
    startingPrice: string | null;
    availableUnits: number | null;
    quantity: number | null;
    estimate: string | null;
    index: number;
    total: number;
    start: string | null;
    days: number | null;
};

const rupiah = new Intl.NumberFormat('id-ID', {
    style: 'currency',
    currency: 'IDR',
    minimumFractionDigits: 0,
    maximumFractionDigits: 2,
});

const features = ['2 Controller', 'Kabel HDMI', 'Koleksi Game'];

export default function ConsoleCard({
    consoleItem,
    startingPrice,
    availableUnits,
    quantity,
    estimate,
    start,
    days,
    index,
    total,
}: ConsoleCardProps) {
    const position = String(index + 1).padStart(2, '0');
    const count = String(total).padStart(2, '0');
    const insufficientStock =
        availableUnits !== null &&
        quantity !== null &&
        availableUnits < quantity;
    const { auth } = usePage().props;

    return (
        <article className="overflow-hidden rounded-3xl border border-neutral-200 transition duration-300 ease-out hover:border-neutral-300 hover:shadow-lg hover:shadow-black/5 motion-safe:hover:-translate-y-1">
            <div
                className={`group relative flex aspect-video items-center justify-center overflow-hidden ${
                    index % 2 === 0
                        ? 'bg-neutral-100 text-black'
                        : 'bg-neutral-950 text-white'
                }`}
            >
                <span className="absolute top-6 left-6 text-xs font-medium tracking-widest opacity-60">
                    {position} / {count}
                </span>

                <Gamepad2
                    size={180}
                    strokeWidth={0.7}
                    aria-hidden="true"
                    className="absolute -right-8 -bottom-10 -rotate-12 opacity-10 transition-transform duration-500 motion-safe:group-hover:scale-110"
                />

                <span className="text-7xl font-bold tracking-[-0.08em] transition-transform duration-500 motion-safe:group-hover:scale-105 lg:text-9xl">
                    {consoleItem.model}
                </span>
            </div>

            <div className="p-6 sm:p-8">
                <h3 className="text-2xl font-semibold tracking-tight">
                    {consoleItem.name}
                </h3>

                {availableUnits !== null && (
                    <div
                        className={`mt-4 inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-xs font-medium ${
                            availableUnits === 0
                                ? 'bg-neutral-100 text-neutral-500'
                                : 'bg-black text-white'
                        }`}
                    >
                        <span className="size-1.5 rounded-full bg-current" />

                        {availableUnits === 0
                            ? 'Tidak tersedia pada jadwal ini'
                            : `${availableUnits} unit tersedia`}
                    </div>
                )}

                {availableUnits !== 0 && (
                    <p className="mt-3 text-lg font-semibold">
                        {startingPrice === null
                            ? 'Harga belum tersedia'
                            : `Mulai ${rupiah.format(Number(startingPrice))} / hari`}
                    </p>
                )}

                {quantity !== null && (
                    <div className="mt-6 rounded-2xl bg-neutral-100 p-5">
                        {insufficientStock ? (
                            <>
                                <p className="text-sm font-semibold">
                                    Stok belum mencukupi
                                </p>

                                <p className="mt-2 text-sm leading-6 text-neutral-500">
                                    Kurangi jumlah konsol atau pilih jadwal sewa
                                    yang lain.
                                </p>
                            </>
                        ) : estimate !== null ? (
                            <>
                                <p className="text-sm text-neutral-500">
                                    Estimasi biaya sewa
                                </p>

                                <p className="mt-2 text-3xl font-semibold tracking-tighter wrap-anywhere">
                                    {rupiah.format(Number(estimate))}
                                </p>

                                <p className="mt-2 text-xs leading-5 text-neutral-500">
                                    Untuk {quantity} unit selama durasi yang
                                    dipilih. Belum termasuk ongkos kirim.
                                </p>
                            </>
                        ) : (
                            <p className="text-sm text-neutral-500">
                                Estimasi biaya belum tersedia.
                            </p>
                        )}
                    </div>
                )}

                <p className="mt-3 text-sm leading-6 text-neutral-500">
                    {consoleItem.description}
                </p>

                <div className="mt-6 flex flex-wrap gap-2">
                    {features.map((feature) => (
                        <span
                            key={feature}
                            className="rounded-full bg-neutral-100 px-3 py-1.5 text-xs font-medium text-neutral-600"
                        >
                            {feature}
                        </span>
                    ))}
                </div>

                <details className="group mt-7 border-t border-neutral-200 pt-5">
                    <summary className="flex cursor-pointer list-none items-center justify-between text-sm font-semibold [&::-webkit-details-marker]:hidden">
                        Gim Pilihan
                        <ChevronDown
                            size={18}
                            className="transition-transform group-open:rotate-180"
                        />
                    </summary>

                    <ul className="mt-5 grid gap-3 text-sm text-neutral-600 sm:grid-cols-2">
                        {consoleItem.games.map((game) => (
                            <li key={game}>{game}</li>
                        ))}
                    </ul>
                </details>

                {start !== null &&
                    days !== null &&
                    quantity !== null &&
                    estimate !== null &&
                    !insufficientStock &&
                    auth.user?.role !== 'admin' && (
                        <Link
                            href={checkout({
                                query: {
                                    category: consoleItem.model,
                                    start,
                                    days,
                                    quantity,
                                },
                            })}
                            className="mt-7 flex w-full items-center justify-between gap-4 rounded-full bg-black px-6 py-4 text-sm font-medium text-white transition-colors hover:bg-neutral-800"
                        >
                            {auth.user
                                ? `Pilih ${consoleItem.model}`
                                : 'Masuk untuk menyewa'}

                            <ArrowUpRight size={19} aria-hidden="true" />
                        </Link>
                    )}
            </div>
        </article>
    );
}
