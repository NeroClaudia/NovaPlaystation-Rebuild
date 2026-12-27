import { Form, Head } from '@inertiajs/react';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { logout } from '@/routes';
import { send } from '@/routes/verification';

type Props = {
    status?: string | null;
};

export default function VerifyEmail({ status }: Props) {
    return (
        <>
            <Head title="Verifikasi email" />

            {status === 'verification-link-sent' && (
                <p
                    role="status"
                    className="mb-5 rounded-xl bg-muted p-4 text-sm"
                >
                    Tautan verifikasi baru sudah dikirim. Cek kotak masuk atau
                    folder spam.
                </p>
            )}

            <Form {...send.form()} disableWhileProcessing>
                {({ processing }) => (
                    <Button
                        type="submit"
                        disabled={processing}
                        className="h-12 w-full rounded-full text-base"
                    >
                        {processing && <Spinner aria-hidden="true" />}
                        {processing ? 'Mengirim…' : 'Kirim ulang tautan'}
                    </Button>
                )}
            </Form>

            <p className="mt-5 text-center text-sm">
                <TextLink href={logout()} as="button">
                    Keluar dari akun
                </TextLink>
            </p>
        </>
    );
}

VerifyEmail.layout = {
    title: 'Verifikasi email',
    description:
        'Buka email dari NovaPS dan klik tautan verifikasi untuk melanjutkan.',
};
