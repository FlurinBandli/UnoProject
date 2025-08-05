export default function PrimaryButton({ className = '', disabled, children, ...props }) {
    return (
        <button
            {...props}
            className={`primary-button ${className}`}
            disabled={disabled}
        >
            <span className="primary-button-content">
                {children}
            </span>
        </button>
    );
}
