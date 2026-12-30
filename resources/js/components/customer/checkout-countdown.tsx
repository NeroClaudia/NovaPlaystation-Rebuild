import { Clock3 } from 'lucide-react';
import { useEffect, useState } from 'react';

type CheckoutCountdownProps = {
    expiresAtMs: number;
    serverNowMs: number;
    onExpire: () => void;
};

export default function CheckoutCountdown({
    expiresAtMs,
    serverNowMs,
    onExpire,
}: CheckoutCountdownProps) {
    const [remaining, setRemaining] = useState(
        Math.max(0, Math.ceil((expiresAtMs - serverNowMs) / 1000)),
    );

    useEffect(() => {
        const started = performance.now();

        function tick() {
            const elapsed = performance.now() - started;

            const currentTime = serverNowMs + elapsed;

            const seconds = Math.max(
                0,
                Math.ceil((expiresAtMs - currentTime) / 1000),
            );

            setRemaining(seconds);

            if (seconds === 0) {
                onExpire();
            }
        }

        tick();

        const timer = window.setInterval(tick, 1000);

        document.addEventListener('visibilitychange', tick);

        return () => {
            window.clearInterval(timer);

            document.removeEventListener('visibilitychange', tick);
        };
    }, [expiresAtMs, serverNowMs, onExpire]);

    const minutes = Math.floor(remaining / 60);

    const seconds = remaining % 60;

    const time = `${String(minutes).padStart(2, '0')}:${String(
        seconds,
    ).padStart(2, '0')}`;

    return (
        <div className="mb-7 flex items-center justify-between gap-4 rounded-2xl border border-white/15 bg-white/5 p-4">
            <div className="flex items-center gap-3">
                <Clock3 size={19} strokeWidth={1.5} aria-hidden="true" />

                <span className="text-sm text-neutral-300">
                    Sisa waktu checkout
                </span>
            </div>

            <span
                role="timer"
                className="text-lg font-semibold tracking-tight tabular-nums"
            >
                {time}
            </span>
        </div>
    );
}
