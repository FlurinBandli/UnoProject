// Komponente, die die Richtungspfeile anzeigt
export default function Arrows({ direction }) {
  return (
    <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[20vw] h-[20vw] max-w-[300px] max-h-[300px] pointer-events-none">
      {direction === true ? (
        <>
          {/* Pfeile für den Uhrzeigersinn */}
          <img
            src="/images/icons/direction_arrow.svg"
            alt="Arrow Top"
            className="absolute -top-[20%] left-[100%] w-full h-full rotate-[130deg] object-cover scale-[0.6]"
          />
          <img
            src="/images/icons/direction_arrow.svg"
            alt="Arrow Bottom"
            className="absolute bottom-[20%] right-[140%] w-full h-full rotate-[-50deg] object-cover scale-[0.6]"
          />
        </>
      ) : (
        <>
          {/* Pfeile für den Gegenuhrzeigersinn */}
          <img
            src="/images/icons/direction_arrow.svg"
            alt="Arrow Top"
            className="absolute -top-[20%] right-[150%]  w-full h-full rotate-[-140deg] object-cover scale-[0.6] scale-x-[-0.6]"
          />
          <img
            src="/images/icons/direction_arrow.svg"
            alt="Arrow Bottom"
            className="absolute bottom-[20%] left-[130%]  w-full h-full rotate-[40deg] object-cover scale-[0.6] scale-x-[-0.6]"
          />
        </>
      )}
    </div>
  );
}
