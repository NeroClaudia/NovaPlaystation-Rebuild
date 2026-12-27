import type { ComponentPropsWithoutRef } from 'react';
import InputError from '@/components/input-error';
import PasswordInput from '@/components/password-input';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

type AuthFieldProps = ComponentPropsWithoutRef<'input'> & {
    name: string;
    label: string;
    error?: string;
};

export default function AuthField({
    name,
    label,
    error,
    type = 'text',
    ...props
}: AuthFieldProps) {
    const field = {
        ...props,
        id: name,
        name,
        required: props.required ?? !props.readOnly,
        'aria-invalid': Boolean(error),
        'aria-describedby': error ? `${name}-error` : undefined,
        className:
            'h-12 rounded-xl border-neutral-300 shadow-none dark:border-neutral-700',
    };

    return (
        <div className="grid gap-2">
            <Label htmlFor={name}>{label}</Label>

            {type === 'password' ? (
                <PasswordInput {...field} />
            ) : (
                <Input {...field} type={type} />
            )}

            <InputError id={`${name}-error`} message={error} role="alert" />
        </div>
    );
}
