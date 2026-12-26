import { Head } from '@inertiajs/react';
import Benefits from '@/components/customer/benefits';
import Consoles from '@/components/customer/consoles';
import Hero from '@/components/customer/hero';
import HowItWorks from '@/components/customer/how-it-works';
import CustomerLayout from '@/layouts/customer-layout';

export default function Welcome() {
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