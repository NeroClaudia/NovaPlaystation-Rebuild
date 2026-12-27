import { Form, Head } from '@inertiajs/react';
import AuthField from '@/components/auth-field';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { login } from '@/routes';
import { store } from '@/routes/register';

type Props = {
    passwordRules: string;
};

export default function Register({ passwordRules }: Props) {
    return (
        <>
            <Head title="Daftar" />

            <Form
                {...store.form()}
                resetOnSuccess={['password', 'password_confirmation']}
                disableWhileProcessing
                noValidate
                className="grid gap-5"
            >
                {({ processing, errors }) => (
                    <>
                        <AuthField
                            name="name"
                            label="Nama lengkap"
                            placeholder="Masukkan nama lengkap"
                            autoComplete="name"
                            maxLength={255}
                            error={errors.name}
                        />

                        <AuthField
                            name="email"
                            type="email"
                            label="Email"
                            placeholder="nama@contoh.com"
                            autoComplete="email"
                            maxLength={255}
                            error={errors.email}
                        />

                        <AuthField
                            name="phone"
                            type="tel"
                            label="Nomor HP"
                            placeholder="0812 3456 7890"
                            autoComplete="tel"
                            inputMode="tel"
                            maxLength={25}
                            error={errors.phone}
                        />

                        <AuthField
                            name="password"
                            type="password"
                            label="Kata sandi"
                            placeholder="Buat kata sandi"
                            autoComplete="new-password"
                            passwordrules={passwordRules}
                            error={errors.password}
                        />

                        <AuthField
                            name="password_confirmation"
                            type="password"
                            label="Konfirmasi kata sandi"
                            placeholder="Ulangi kata sandi"
                            autoComplete="new-password"
                            passwordrules={passwordRules}
                            error={errors.password_confirmation}
                        />

                        <Button
                            type="submit"
                            disabled={processing}
                            data-test="register-user-button"
                            className="h-12 w-full rounded-full text-base"
                        >
                            {processing && <Spinner aria-hidden="true" />}

                            {processing ? 'Membuat akun…' : 'Buat akun'}
                        </Button>

                        <p className="text-center text-sm text-muted-foreground">
                            Sudah punya akun?{' '}
                            <TextLink href={login()}>Masuk</TextLink>
                        </p>
                    </>
                )}
            </Form>
        </>
    );
}

Register.layout = {
    title: 'Buat akun NovaPS',
    description: 'Lengkapi data dirimu untuk mulai menggunakan NovaPS',
};
