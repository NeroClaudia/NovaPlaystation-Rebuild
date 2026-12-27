import { Form, Head } from '@inertiajs/react';
import {
    index as confirmOptions,
    store as confirmStore,
} from '@/actions/Laravel/Passkeys/Http/Controllers/PasskeyConfirmationController';
import AuthField from '@/components/auth-field';
import PasskeyVerify from '@/components/passkey-verify';
import { Button } from '@/components/ui/button';
import { Spinner } from '@/components/ui/spinner';
import { store } from '@/routes/password/confirm';

export default function ConfirmPassword() {
    return (
        <>
            <Head title="Konfirmasi identitas" />

            <div className="[&_button]:h-12 [&_button]:rounded-full">
                <PasskeyVerify
                    routes={{
                        options: confirmOptions(),
                        submit: confirmStore(),
                    }}
                    label="Konfirmasi dengan kunci sandi"
                    loadingLabel="Memverifikasi…"
                    separator="atau gunakan kata sandi"
                    errorLabel="Kunci sandi belum berhasil diverifikasi. Silakan coba lagi."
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
                            name="password"
                            type="password"
                            label="Kata sandi"
                            placeholder="Masukkan kata sandi saat ini"
                            autoComplete="current-password"
                            error={errors.password}
                        />

                        <Button
                            type="submit"
                            disabled={processing}
                            data-test="confirm-password-button"
                            className="h-12 w-full rounded-full text-base"
                        >
                            {processing && <Spinner aria-hidden="true" />}
                            {processing ? 'Memeriksa…' : 'Konfirmasi'}
                        </Button>
                    </>
                )}
            </Form>
        </>
    );
}

ConfirmPassword.layout = {
    title: 'Konfirmasi identitas',
    description:
        'Untuk keamanan akunmu, konfirmasi identitas sebelum melanjutkan.',
};
