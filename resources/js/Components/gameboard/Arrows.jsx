// Komponente, die die Richtungspfeile anzeigt
export default function Arrows({ direction }) {
  return (
    <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[300px] h-[300px] pointer-events-none">
      {direction === true ? (
        <>
          {/* Pfeile für die Uhrzeigerrichtung */}
          <img
            src="/images/icons/direction_arrow.svg"
            alt="Arrow Top"
            className="absolute top-[-50%] left-[10%] w-full h-full rotate-[40deg] object-cover scale-[0.4]"
          />
          <img
            src="/images/icons/direction_arrow.svg"
            alt="Arrow Bottom"
            className="absolute bottom-[-50%] right-[2%] w-full h-full rotate-[-140deg] object-cover scale-[0.4]"
          />
        </>
      ) : (
        <>
          {/* Pfeile für die Gegen den Uhrzeigersinnrichtung */}
          <img
            src="/images/icons/direction_arrow.svg"
            alt="Arrow Top"
            className="absolute top-[-50%] right-[2%]  w-full h-full rotate-[-50deg] object-cover scale-[0.4] scale-x-[-0.4]"
          />
          <img
            src="/images/icons/direction_arrow.svg"
            alt="Arrow Bottom"
            className="absolute bottom-[-50%] left-[10%]  w-full h-full rotate-[130deg] object-cover scale-[0.4] scale-x-[-0.4]"
          />
        </>
      )}
    </div>
  );
}
