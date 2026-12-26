import { Link, useForm } from '@inertiajs/react';
import { home } from '@/routes';

export type Schedule = {
    start: string;
    days: number;
    units: Record<string, number>;
};

type AvailabilityFormProps = {
    schedule: Schedule | null;
    scheduleError: string | null;
};

export default function AvailabilityForm({
    schedule,
    scheduleError,
}: AvailabilityFormProps) {
    const form = useForm({
        start: schedule?.start ?? '',
        days: String(schedule?.days ?? 1),
    });

    const inputClass =
        'mt-2 block w-full min-w-0 rounded-xl border border-neutral-300 bg-white px-4 py-3 text-base text-black [color-scheme:light] focus:border-black focus:ring-1 focus:ring-black focus:outline-none';

    return (
        <div className="mb-8 rounded-3xl bg-neutral-100 p-5 sm:p-7">
            <form
                className="grid items-end gap-4 md:grid-cols-[2fr_1fr_auto]"
                onSubmit={(event) => {
                    event.preventDefault();

                    form.get(home().url, {
                        preserveScroll: true,
                        preserveState: true,
                        replace: true,
                    });
                }}
            >
                <label className="min-w-0 text-sm font-medium">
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

                <button
                    type="submit"
                    disabled={form.processing}
                    className="rounded-full bg-black px-6 py-3 font-medium text-white transition duration-300 hover:bg-neutral-800 disabled:cursor-not-allowed disabled:opacity-50 motion-safe:active:scale-95"
                >
                    {form.processing ? 'Memeriksa…' : 'Cek ketersediaan'}
                </button>
            </form>

            {scheduleError && (
                <p
                    role="alert"
                    className="mt-4 text-sm font-medium text-neutral-700"
                >
                    {scheduleError}
                </p>
            )}

            {schedule && (
                <p role="status" className="mt-4 text-sm text-neutral-600">
                    Hasil untuk {schedule.start.replace('T', ' ')} WIB
                    {' · '}
                    {schedule.days} hari
                </p>
            )}

            {(schedule || scheduleError) && (
                <Link
                    href={home().url}
                    preserveScroll
                    replace
                    className="mt-3 inline-block text-sm font-medium underline underline-offset-4"
                >
                    Hapus filter
                </Link>
            )}
        </div>
    );
}
