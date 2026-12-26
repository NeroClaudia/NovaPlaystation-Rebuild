import type { ReactNode } from "react";
import Footer from "@/components/customer/footer";
import Navbar from "@/components/customer/navbar";
import { Dice1 } from "lucide-react";

type CustomerLayoutProps = {
    children: ReactNode;
};

export default function CustomerLayout({ children, }: CustomerLayoutProps) {
    return (
        <div id="top" className="flex min-h-screen flex-col bg-white text-black selection:bg-black selection:text-white">
            <Navbar />
            <main className="flex-1">
                {children}
            </main>

            <Footer />
        </div>
    );
}