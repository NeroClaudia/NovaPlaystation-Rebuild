import { Form, Head } from '@inertiajs/react';
import AuthField from '@/components/auth-field';
import InputError from '@/components/input-error';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { request, update } from '@/routes/password';

type Props = {
    token: string;
    email: string | null;
    passwordRules: string;
};

export default function ResetPassword({ token, email, passwordRules }: Props) {
    return (
        <>
            <Head title="Atur ulang kata sandi" />

            <Form
                {...update.form()}
                transform={(data) => ({ ...data, token })}
                resetOnSuccess={['password', 'password_confirmation']}
                disableWhileProcessing
                noValidate
                className="grid gap-5"
            >
                {({ processing, errors }) => (
                    <>
                        <InputError message={errors.token} role="alert" />

                        <AuthField
                            name="email"
                            type="email"
                            label="Email"
                            autoComplete="email"
                            defaultValue={email ?? ''}
                            readOnly={Boolean(email)}
                            error={errors.email}
                        />

                        <AuthField
                            name="password"
                            type="password"
                            label="Kata sandi baru"
                            placeholder="Masukkan kata sandi baru"
                            autoComplete="new-password"
                            passwordrules={passwordRules}
                            error={errors.password}
                        />

                        <AuthField
                            name="password_confirmation"
                            type="password"
                            label="Konfirmasi kata sandi baru"
                            placeholder="Ulangi kata sandi baru"
                            autoComplete="new-password"
                            passwordrules={passwordRules}
                            error={errors.password_confirmation}
                        />

                        <Button
                            type="submit"
                            disabled={processing}
                            data-test="reset-password-button"
                            className="h-12 w-full rounded-full text-base"
                        >
                            {processing && <Spinner aria-hidden="true" />}

                            {processing ? 'Menyimpan…' : 'Simpan kata sandi'}
                        </Button>
                    </>
                )}
            </Form>

            <p className="mt-5 text-center text-sm text-muted-foreground">
                Tautan kedaluwarsa?{' '}
                <TextLink href={request()}>Minta tautan baru</TextLink>
            </p>
        </>
    );
}

ResetPassword.layout = {
    title: 'Atur ulang kata sandi',
    description: 'Buat kata sandi baru untuk akun NovaPS kamu',
};
