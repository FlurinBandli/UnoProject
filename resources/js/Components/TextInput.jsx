import { forwardRef, useEffect, useRef } from 'react';

export default forwardRef(function TextInput({ type = 'text', className = '', isFocused = false, label, id, ...props }, ref) {
    const input = ref ? ref : useRef();

    useEffect(() => {
        if (isFocused) {
            input.current.focus();
        }
    }, []);

    return (
        <div className="flex flex-col items-start">
            {label && (
                <label htmlFor={id} className="input-field-label">
                    {label}
                </label>
            )}
            <input
                {...props}
                id={id}
                type={type}
                className={
                    'input-field ' +
                    className
                }
                ref={input}
            />
        </div>
    );
});
