import { Form, Head } from '@inertiajs/react';
import AuthField from '@/components/auth-field';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { login } from '@/routes';
import { email } from '@/routes/password';

type Props = {
    status?: string | null;
};

export default function ForgotPassword({ status }: Props) {
    return (
        <>
            <Head title="Lupa kata sandi" />

            {status && (
                <p
                    role="status"
                    className="mb-5 rounded-xl bg-muted p-4 text-sm"
                >
                    {status}
                </p>
            )}

            <Form
                {...email.form()}
                disableWhileProcessing
                noValidate
                className="grid gap-5"
            >
                {({ processing, errors }) => (
                    <>
                        <AuthField
                            name="email"
                            type="email"
                            label="Email"
                            placeholder="nama@contoh.com"
                            autoComplete="email"
                            error={errors.email}
                        />

                        <Button
                            type="submit"
                            disabled={processing}
                            data-test="email-password-reset-link-button"
                            className="h-12 w-full rounded-full text-base"
                        >
                            {processing && <Spinner aria-hidden="true" />}

                            {processing ? 'Mengirim…' : 'Kirim tautan'}
                        </Button>
                    </>
                )}
            </Form>

            <p className="mt-5 text-center text-sm">
                <TextLink href={login()}>Kembali ke halaman masuk</TextLink>
            </p>
        </>
    );
}

ForgotPassword.layout = {
    title: 'Lupa kata sandi?',
    description:
        'Masukkan email yang terdaftar di NovaPS. Kami akan mengirimkan tautan untuk membuat kata sandi baru.',
};
