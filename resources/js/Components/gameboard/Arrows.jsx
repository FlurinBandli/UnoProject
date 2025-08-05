export default function Arrows({ direction }) {
  const isClockwise = direction === true;

  return (
    <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[300px] h-[300px] pointer-events-none">
      {isClockwise ? (
        <>
          <img
            src="/images/icons/arrow_top.svg"
            alt="Arrow Top"
            className="absolute bottom-[-80px] right-[2%] w-[281px] h-[184px] object-cover scale-y-[-1]"
          />
          <img
            src="/images/icons/arrow_bottom.svg"
            alt="Arrow Bottom"
            className="absolute top-[-40px] left-[10%] w-[281px] h-[184px] object-cover scale-y-[-1]"
          />
        </>
      ) : (
        <>
          <img
            src="/images/icons/arrow_top.svg"
            alt="Arrow Top"
            className="absolute top-[-40px] left-[10%] w-[281px] h-[184px] object-cover "
          />
          <img
            src="/images/icons/arrow_bottom.svg"
            alt="Arrow Bottom"
            className="absolute bottom-[-80px] right-[2%] w-[281px] h-[184px] object-cover "
          />
        </>
      )}
    </div>
  );
}
