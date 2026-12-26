import { Head } from '@inertiajs/react';
import Benefits from '@/components/customer/benefits';
import Consoles from '@/components/customer/consoles';
import Hero from '@/components/customer/hero';
import HowItWorks from '@/components/customer/how-it-works';
import ScrollReveal from '@/components/customer/scroll-reveal';
import CustomerLayout from '@/layouts/customer-layout';

export default function Welcome() {
    return (
        <CustomerLayout>
            <Head title="Sewa PlayStation di Malang" />

            <Hero />

            <ScrollReveal>
                <Benefits />
            </ScrollReveal>

            <ScrollReveal>
                <Consoles />
            </ScrollReveal>

            <ScrollReveal>
                <HowItWorks />
            </ScrollReveal>
        </CustomerLayout>
    );
}
