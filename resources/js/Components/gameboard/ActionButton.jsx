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
}) {
  return (
    <button
      disabled={disabled || isLoading}
      onClick={onClick}
      style={style}
      className={`${className} ${opacityLevel}`}
    >
      {src ? (
        <img src={src} alt={alt} className="w-full h-full object-cover" />
      ) : (
        children
      )}
    </button>
  );
}
