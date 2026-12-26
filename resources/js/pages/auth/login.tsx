import { Form, Head } from '@inertiajs/react';
import AuthField from '@/components/auth-field';
import PasskeyVerify from '@/components/passkey-verify';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Checkbox } from '@/components/ui/checkbox';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import { register } from '@/routes';
import { store } from '@/routes/login';
import { request } from '@/routes/password';

type Props = {
    status?: string;
    canResetPassword: boolean;
};

export default function Login({ status, canResetPassword }: Props) {
    return (
        <>
            <Head title="Masuk" />

            {status && (
                <p
                    role="status"
                    className="mb-5 rounded-xl bg-muted p-4 text-sm"
                >
                    {status}
                </p>
            )}

            <div className="[&_button]:h-12 [&_button]:rounded-full">
                <PasskeyVerify
                    label="Masuk dengan kunci sandi"
                    loadingLabel="Memverifikasi…"
                    separator="atau gunakan email"
                    errorLabel="Belum berhasil masuk dengan kunci sandi. Silahkan coba lagi."
                />
            </div>

            <Form
                {...store.form()}
                resetOnSuccess={['password']}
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

                        <AuthField
                            name="password"
                            type="password"
                            label="Kata sandi"
                            placeholder="Masukkan kata sandi"
                            autoComplete="current-password"
                            error={errors.password}
                        />

                        <div className="flex flex-wrap items-center justify-between gap-3 text-sm">
                            <div className="flex items-center gap-2">
                                <Checkbox id="remember" name="remember" />

                                <Label htmlFor="remember">Ingat saya</Label>
                            </div>

                            {canResetPassword && (
                                <TextLink href={request()}>
                                    Lupa kata sandi?
                                </TextLink>
                            )}
                        </div>

                        <Button
                            type="submit"
                            disabled={processing}
                            data-test="login-button"
                            className="h-12 w-full rounded-full text-base"
                        >
                            {processing && <Spinner aria-hidden="true" />}

                            {processing ? 'Sedang masuk…' : 'Masuk'}
                        </Button>

                        <p className="text-center text-sm text-muted-foreground">
                            Belum punya akun?{' '}
                            <TextLink href={register()}>Daftar</TextLink>
                        </p>
                    </>
                )}
            </Form>
        </>
    );
}

Login.layout = {
    title: 'Selamat datang kembali',
    description: 'Masuk ke akun NovaPS untuk melanjutkan',
};
