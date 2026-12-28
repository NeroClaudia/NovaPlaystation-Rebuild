import { Link, useForm } from '@inertiajs/react';
import { home } from '@/routes';
import { dashboard } from '@/routes/customer';

export type Schedule = {
    start: string;
    days: number;
    quantity: number;
    units: Record<string, number>;
    estimates: Record<string, string | null>;
};

type AvailabilityFormProps = {
    schedule: Schedule | null;
    scheduleError: string | null;
    fromDashboard?: boolean;
};

export default function AvailabilityForm({
    schedule,
    scheduleError,
    fromDashboard = false,
}: AvailabilityFormProps) {
    const form = useForm({
        start: schedule?.start ?? '',
        days: String(schedule?.days ?? 1),
        quantity: String(schedule?.quantity ?? 1),
    });

    const inputClass =
        'mt-2 block w-full min-w-0 rounded-xl border border-neutral-300 bg-white px-4 py-3 text-base text-black [color-scheme:light] focus:border-black focus:ring-1 focus:ring-black focus:outline-none';

    return (
        <div
            className={
                fromDashboard
                    ? 'mt-6'
                    : 'mb-8 rounded-3xl bg-neutral-100 p-5 sm:p-7'
            }
        >
            <form
                className={
                    fromDashboard
                        ? 'grid min-w-0 items-end gap-4 sm:grid-cols-2'
                        : 'grid min-w-0 items-end gap-4 sm:grid-cols-2 lg:grid-cols-[2fr_1fr_1fr_auto]'
                }
                onSubmit={(event) => {
                    event.preventDefault();

                    if (fromDashboard) {
                        const upcomingPage = new URLSearchParams(
                            window.location.search,
                        ).get('upcomingPage');

                        form.get(
                            dashboard({
                                query: upcomingPage ? { upcomingPage } : {},
                            }).url,
                            {
                                only: ['availability'],
                                preserveScroll: true,
                                preserveState: true,
                                replace: true,
                            },
                        );

                        return;
                    }

                    form.get(home().url, {
                        preserveScroll: true,
                        preserveState: true,
                        replace: true,
                    });
                }}
            >
                <label
                    className={
                        fromDashboard
                            ? 'min-w-0 text-sm font-medium sm:col-span-2'
                            : 'min-w-0 text-sm font-medium'
                    }
                >
                    Mulai sewa (WIB)
                    <input
                        type="datetime-local"
                        required
                        className={inputClass}
                        value={form.data.start}
                        onChange={(event) =>
                            form.setData('start', event.target.value)
                        }
                    />
                </label>

                <label className="min-w-0 text-sm font-medium">
                    Durasi (hari)
                    <input
                        type="number"
                        required
                        min={1}
                        max={30}
                        className={inputClass}
                        value={form.data.days}
                        onChange={(event) =>
                            form.setData('days', event.target.value)
                        }
                    />
                </label>

                <label className="min-w-0 text-sm font-medium">
                    Jumlah konsol
                    <input
                        type="number"
                        required
                        min={1}
                        max={10}
                        step={1}
                        inputMode="numeric"
                        className={inputClass}
                        value={form.data.quantity}
                        onChange={(event) =>
                            form.setData('quantity', event.target.value)
                        }
                    />
                </label>

                <button
                    type="submit"
                    disabled={form.processing}
                    className={
                        fromDashboard
                            ? 'rounded-full bg-white px-6 py-3 font-medium text-black hover:bg-neutral-200 disabled:cursor-not-allowed disabled:opacity-50 sm:col-span-2'
                            : 'rounded-full bg-black px-6 py-3 font-medium text-white transition duration-300 hover:bg-neutral-800 disabled:cursor-not-allowed disabled:opacity-50 motion-safe:active:scale-95'
                    }
                >
                    {form.processing ? 'Memeriksa…' : 'Cek ketersediaan'}
                </button>
            </form>

            {scheduleError && (
                <p
                    role="alert"
                    className={
                        fromDashboard
                            ? 'mt-4 rounded-xl bg-white/10 px-4 py-3 text-sm font-medium text-white'
                            : 'mt-4 text-sm font-medium text-neutral-700'
                    }
                >
                    {scheduleError}
                </p>
            )}

            {schedule && (
                <p
                    role="status"
                    className={
                        fromDashboard
                            ? 'mt-4 text-sm leading-6 text-neutral-300'
                            : 'mt-4 text-sm leading-6 text-neutral-600'
                    }
                >
                    Hasil untuk {schedule.start.replace('T', ' ')} WIB
                    {' · '}
                    {schedule.days} hari
                    {' · '}
                    {schedule.quantity} unit
                </p>
            )}

            {(schedule || scheduleError) && (
                <Link
                    href={fromDashboard ? dashboard().url : home().url}
                    preserveScroll
                    preserveState={false}
                    replace
                    className="mt-3 inline-block text-sm font-medium underline underline-offset-4"
                >
                    Hapus filter
                </Link>
            )}
        </div>
    );
}
