import AvailabilityForm, {
    type Schedule,
} from '@/components/customer/availability-form';
import ConsoleCard from '@/components/customer/console-card';
import { useAvailabilitySearch } from '@/hooks/use-availability-search';

const consoles = [
    {
        name: 'PlayStation 3',
        model: 'PS3',
        description:
            'Nostalgia bareng teman lewat FIFA 19, Tekken 6, atau Blur.',
        games: [
            'FIFA 19',
            'Tekken 6',
            'Grand Theft Auto V',
            'Minecraft',
            'Blur',
            'Battlefield 4',
        ],
    },
    {
        name: 'PlayStation 4',
        model: 'PS4',
        description: 'Main berdua di It Takes Two atau adu jago di Tekken 7.',
        games: [
            'It Takes Two',
            'Tekken 7',
            'God of War Ragnarök',
            'Ghost of Tsushima',
            'Overcooked 2',
            'NBA 2K24',
        ],
    },
];

export type CatalogProps = {
    startingPrices: Partial<Record<string, string | null>>;
    schedule: Schedule | null;
    scheduleError: string | null;
};

export default function Consoles({
    startingPrices,
    schedule: serverSchedule,
    scheduleError,
}: CatalogProps) {
    const search = useAvailabilitySearch(serverSchedule);
    const { schedule } = search;

    return (
        <section
            id="consoles"
            className="mx-auto max-w-7xl scroll-mt-18 px-6 py-20 lg:px-12 lg:py-28"
        >
            <div className="mb-12">
                <p className="mb-4 text-xs font-semibold tracking-[0.2em] text-neutral-500 uppercase">
                    Koleksi NovaPS
                </p>

                <h2 className="text-4xl font-semibold tracking-tighter sm:text-5xl lg:text-6xl">
                    Pilih PlayStation.
                </h2>

                <p className="mt-5 max-w-lg leading-7 text-neutral-500">
                    Bandingkan pilihan gim di PS3 dan PS4 sebelum menyewa.
                </p>
            </div>

            <AvailabilityForm search={search} scheduleError={scheduleError} />

            <div className="grid items-start gap-6 md:grid-cols-2">
                {consoles.map((consoleItem, index) => (
                    <ConsoleCard
                        key={consoleItem.model}
                        consoleItem={consoleItem}
                        startingPrice={
                            search.changed || search.form.processing
                                ? null
                                : (startingPrices[consoleItem.model] ?? null)
                        }
                        availableUnits={
                            schedule?.units[consoleItem.model] ?? null
                        }
                        quantity={schedule?.quantity ?? null}
                        estimate={
                            schedule?.estimates[consoleItem.model] ?? null
                        }
                        start={schedule?.start ?? null}
                        days={schedule?.days ?? null}
                        index={index}
                        total={consoles.length}
                    />
                ))}
            </div>
        </section>
    );
}
