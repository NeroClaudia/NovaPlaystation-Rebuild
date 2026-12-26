import { Head } from '@inertiajs/react';
import { useLayoutEffect } from 'react';
import Benefits from '@/components/customer/benefits';
import Consoles from '@/components/customer/consoles';
import Hero from '@/components/customer/hero';
import HowItWorks from '@/components/customer/how-it-works';
import CustomerLayout from '@/layouts/customer-layout';

export default function Welcome() {
    useLayoutEffect(() => {
        const page = document.getElementById('top');
        const key = 'novaps:home-intro';

        if (!page || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        try {
            if (sessionStorage.getItem(key)) {
                return;
            }
            sessionStorage.setItem(key, '1');
            
        } catch {
            return;
        }

        page.animate(
            [
                { opacity: 0 },
                { opacity: 1 },
            ],
            {
                duration: 450,
                easing: 'ease-out',
            },
        );
    }, []);

    return (
        <CustomerLayout>
            <Head title="Sewa PlayStation di Malang" />

            <Hero />
            <Benefits />
            <Consoles />
            <HowItWorks />
        </CustomerLayout>
    );
}