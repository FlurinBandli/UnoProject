export default function ActionButton({
  children,
  disabled = false,
  onClickHandler = () => {},
  opacityLevel = '',
  isLoading = false,
  src = '',
  alt = '',
  className = '',
}) {
  return (
    <button
      disabled={disabled || isLoading}
      onClick={onClickHandler}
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
