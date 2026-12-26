import type { ReactNode } from 'react';
import { useEffect, useRef } from 'react';

export default function ScrollReveal({
    children,
}: {
    children: ReactNode;
}) {
    const ref = useRef<HTMLDivElement>(null);

    useEffect(() => {
        const element = ref.current;

        if (
            !element ||
            !('IntersectionObserver' in window) ||
            element.getBoundingClientRect().top < window.innerHeight
        ) {
            return;
        }

        const observer = new IntersectionObserver(([entry]) => {
            if (!entry?.isIntersecting) {
                return;
            }

            observer.disconnect();

            element.classList.add('novaps-revealed');
        });

        observer.observe(element);

        return () => observer.disconnect();
    }, []);

    return <div ref={ref}>{children}</div>;
}