// Komponente für Aktionsbuttons
export default function ActionButton({
  children,
  disabled = false,
  onClick = () => {},
  opacityLevel = '',
  isLoading = false,
  src = '',
  alt = '',
  className = '',
  style = {},
  ...props
}) {
  return (
    <button
      {...props}
      disabled={disabled || isLoading}
      onClick={onClick}
      style={style}
      className={`${className} ${opacityLevel}`}
    >
      {props.src ? (
        <img
          src={props.src}
          alt={props.alt}
          className="object-cover w-full h-full"
        />
      ) : (
        children
      )}
    </button>
  );
}
