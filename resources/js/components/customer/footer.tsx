import { ArrowUpRight, MapPin } from 'lucide-react';
import { home } from '@/routes';

const locationUrl =
    'https://www.google.com/maps/search/?api=1&query=Sewa.Psmalang%20By%20MODERATE%20ENTERTAIN';

export default function Footer() {
    return (
        <footer className="bg-black text-white">
            <div className="mx-auto max-w-7xl px-6 py-12 lg:px-12">
                <div className="flex flex-col justify-between gap-8 sm:flex-row sm:items-center">
                    <div>
                        <a
                            href={home().url}
                            className="text-3xl font-bold tracking-tighter"
                        >
                            NovaPS
                            <span className="text-neutral-500">.</span>
                        </a>

                        <p className="mt-3 text-sm text-neutral-400">
                            Sewa PlayStation di Malang, Indonesia.
                        </p>
                    </div>

                    <a
                        href={locationUrl}
                        target="_blank"
                        rel="noopener noreferrer"
                        className="inline-flex w-fit items-center gap-3 rounded-full border border-neutral-700 px-5 py-3 text-sm transition-colors hover:bg-white hover:text-black"
                    >
                        <MapPin size={17} />
                        Lihat di Google Maps
                        <ArrowUpRight size={16} />
                    </a>
                </div>

                <div className="mt-10 flex flex-col justify-between gap-4 border-t border-neutral-800 pt-6 text-sm text-neutral-400 sm:flex-row">
                    <p>
                        © {new Date().getFullYear()} NovaPS. Hak cipta
                        dilindungi.
                    </p>

                    <a
                        href="#top"
                        className="transition-colors hover:text-white"
                    >
                        Kembali ke atas ↑
                    </a>
                </div>
            </div>
        </footer>
    );
}
