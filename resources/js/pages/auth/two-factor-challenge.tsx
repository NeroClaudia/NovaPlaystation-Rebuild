import { Form, Head } from '@inertiajs/react';
import { REGEXP_ONLY_DIGITS } from 'input-otp';
import { useState } from 'react';
import AuthField from '@/components/auth-field';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import {
    InputOTP,
    InputOTPGroup,
    InputOTPSlot,
} from '@/components/ui/input-otp';
import { Spinner } from '@/components/ui/spinner';
import { OTP_MAX_LENGTH } from '@/hooks/use-two-factor-auth';
import { store } from '@/routes/two-factor/login';

export default function TwoFactorChallenge() {
    const [isRecovery, setIsRecovery] = useState(false);
    const [code, setCode] = useState('');
    const [recovery, setRecovery] = useState('');

    function clearInputs() {
        setCode('');
        setRecovery('');
    }

    const ready = isRecovery
        ? recovery.trim().length > 0
        : code.length === OTP_MAX_LENGTH;

    return (
        <>
            <Head title="Verifikasi dua langkah" />

            <Form
                {...store.form()}
                disableWhileProcessing
                noValidate
                onError={clearInputs}
                onSuccess={clearInputs}
                className="grid gap-5"
            >
                {({ errors, processing, clearErrors }) => (
                    <>
                        {isRecovery ? (
                            <AuthField
                                name="recovery_code"
                                label="Kode pemulihan"
                                placeholder="Masukkan kode yang belum digunakan"
                                autoComplete="off"
                                autoCapitalize="none"
                                spellCheck={false}
                                value={recovery}
                                onChange={(event) =>
                                    setRecovery(event.target.value)
                                }
                                error={errors.recovery_code ?? errors.code}
                            />
                        ) : (
                            <div className="grid justify-items-center gap-3 text-center">
                                <label htmlFor="code" className="text-sm">
                                    Masukkan {OTP_MAX_LENGTH} digit dari
                                    aplikasi autentikator.
                                </label>
                                <InputOTP
                                    id="code"
                                    name="code"
                                    maxLength={OTP_MAX_LENGTH}
                                    value={code}
                                    onChange={setCode}
                                    pattern={REGEXP_ONLY_DIGITS}
                                    inputMode="numeric"
                                    autoComplete="one-time-code"
                                    disabled={processing}
                                    aria-invalid={Boolean(errors.code)}
                                    aria-describedby={
                                        errors.code ? 'code-error' : undefined
                                    }
                                >
                                    <InputOTPGroup>
                                        {Array.from(
                                            { length: OTP_MAX_LENGTH },
                                            (_, index) => (
                                                <InputOTPSlot
                                                    key={index}
                                                    index={index}
                                                    className="h-12 w-9 text-lg sm:w-12"
                                                />
                                            ),
                                        )}
                                    </InputOTPGroup>
                                </InputOTP>
                                <InputError
                                    id="code-error"
                                    message={errors.code}
                                    role="alert"
                                />
                            </div>
                        )}

                        <Button
                            type="submit"
                            disabled={processing || !ready}
                            className="h-12 w-full rounded-full text-base"
                        >
                            {processing && <Spinner aria-hidden="true" />}
                            {processing ? 'Memeriksa…' : 'Verifikasi'}
                        </Button>

                        <button
                            type="button"
                            disabled={processing}
                            className="mx-auto cursor-pointer py-2 text-sm underline underline-offset-4"
                            onClick={() => {
                                clearErrors();
                                clearInputs();
                                setIsRecovery((current) => !current);
                            }}
                        >
                            {isRecovery
                                ? 'Gunakan kode autentikasi'
                                : 'Gunakan kode pemulihan'}
                        </button>
                    </>
                )}
            </Form>
        </>
    );
}

TwoFactorChallenge.layout = {
    title: 'Verifikasi dua langkah',
    description: 'Selesaikan verifikasi untuk masuk ke akun NovaPS kamu.',
};
