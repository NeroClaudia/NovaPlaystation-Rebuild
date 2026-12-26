import { Head, usePage } from '@inertiajs/react';
import type { Auth } from '@/types/auth';

export default function CustomerDashboard() {
    const { auth } = usePage<{ auth: Auth }>().props;

    return (
        <>
            <Head title="Customer Dashboard" />

            <div className="flex flex-1 flex-col gap-6 p-6">
                <div>
                    <h1 className="text-2xl font-semibold">
                        Customer Dashboard
                    </h1>

                    <p className="text-muted-foreground">
                        Welcome back, {auth.user.name}
                    </p>
                </div>

                <div className="rounded-xl border p-6">
                    <h2 className="mb-4 font-semibold">My Account</h2>

                    <div className="space-y-3 text-sm">
                        <p>Name: {auth.user.name}</p>
                        <p>Email: {auth.user.email}</p>
                        <p>Phone: {auth.user.phone ?? '-'}</p>
                    </div>
                </div>

                <div className="rounded-xl border p-6">
                    <p className="text-muted-foreground">
                        Your PlayStation rentals will appear here.
                    </p>
                </div>
            </div>
        </>
    );
}
