import { Gamepad2, QrCode, Truck } from 'lucide-react';

const benefits = [
    {
        icon: Truck,
        title: 'Layanan Antar',
        description: 'Konsol langsung diantar ke tempatmu.',
    },
    {
        icon: Gamepad2,
        title: 'Siap Main',
        description: 'Lengkap dengan dua stik dan kabel HDMI.',
    },
    {
        icon: QrCode,
        title: 'Bayar dengan QRIS',
        description: 'Pindai kode QR melalui aplikasi pembayaranmu.',
    },
];

export default function Benefits() {
    return (
        <section
            aria-label="Keuntungan sewa di NovaPS"
            className="border-b border-neutral-200"
        >
            <div className="mx-auto grid max-w-7xl gap-8 px-6 py-12 md:grid-cols-3 lg:px-12">
                {benefits.map((benefit) => (
                    <div
                        key={benefit.title}
                        className="flex items-start gap-4"
                    >
                        <div className="flex size-12 shrink-0 items-center justify-center rounded-full bg-neutral-100">
                            <benefit.icon
                                size={22}
                                strokeWidth={1.6}
                            />
                        </div>

                        <div>
                            <h2 className="font-semibold tracking-tight">
                                {benefit.title}
                            </h2>

                            <p className="mt-1 text-sm leading-6 text-neutral-500">
                                {benefit.description}
                            </p>
                        </div>
                    </div>
                ))}
            </div>
        </section>
    );
}