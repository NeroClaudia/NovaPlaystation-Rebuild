const rentalSteps = [
    {
        number: '01',
        title: 'Pilih Konsol',
        description:
            'Pilih konsol dan koleksi gim favoritmu.',
    },
    {
        number: '02',
        title: 'Tentukan Jadwal',
        description:
            'Tentukan tanggal, durasi sewa, dan cara pengambilan konsol.',
    },
    {
        number: '03',
        title: 'Saatnya Bermain',
        description:
            'Selesaikan pembayaran dan nikmati keseruan bermain.',
    },
];

export default function HowItWorks() {
    return (
        <section
            id="how-it-works"
            className="scroll-mt-18 bg-neutral-100"
        >
            <div className="mx-auto max-w-7xl px-6 py-20 lg:px-12 lg:py-28">
                <p className="mb-4 text-xs font-semibold tracking-[0.2em] text-neutral-500 uppercase">
                    Cara Sewa
                </p>

                <h2 className="text-4xl font-semibold tracking-tighter sm:text-5xl lg:text-6xl">
                    Sewa PlayStation dalam 3 langkah
                </h2>

                <div className="mt-14 grid gap-10 md:grid-cols-3">
                    {rentalSteps.map((step) => (
                        <div
                            key={step.number}
                            className="border-t border-neutral-300 pt-6"
                        >
                            <span className="text-5xl font-medium tracking-tighter text-neutral-400">
                                {step.number}
                            </span>

                            <h3 className="mt-6 text-xl font-semibold tracking-tight">
                                {step.title}
                            </h3>

                            <p className="mt-3 max-w-xs text-sm leading-6 text-neutral-500">
                                {step.description}
                            </p>
                        </div>
                    ))}
                </div>
            </div>
        </section>
    );
}