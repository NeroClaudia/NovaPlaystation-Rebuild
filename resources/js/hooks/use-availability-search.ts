import { useForm } from '@inertiajs/react';

export type Schedule = {
    start: string;
    days: number;
    quantity: number;
    units: Record<string, number>;
    estimates: Record<string, string | null>;
};

export function useAvailabilitySearch(result: Schedule | null) {
    const form = useForm({
        start: result?.start ?? '',
        days: String(result?.days ?? 1),
        quantity: String(result?.quantity ?? 1),
    });

    const changed =
        result !== null &&
        (form.data.start !== result.start ||
            form.data.days !== String(result.days) ||
            form.data.quantity !== String(result.quantity));

    const schedule = changed || form.processing ? null : result;

    return {
        form,
        schedule,
        changed,
        hasResult: result !== null,
    };
}

export type AvailabilitySearch = ReturnType<typeof useAvailabilitySearch>;
