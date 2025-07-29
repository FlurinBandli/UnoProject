export default function Arrows() {
  return (
    <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[300px] h-[300px] pointer-events-none">
      <div className="absolute top-0 left-[20%] w-[140px] h-[70px] border-t-8 border-l-8 border-white rounded-tl-full rotate-[10deg]"></div>
      <div className="absolute top-[40px] left-[50px] w-6 h-6 rotate-[225deg] border-t-[10px] border-l-[10px] border-white"></div>

      <div className="absolute bottom-0 right-[20%] w-[140px] h-[70px] border-b-8 border-r-8 border-white rounded-br-full rotate-[10deg]"></div>
      <div className="absolute bottom-[40px] right-[50px] w-6 h-6 rotate-[225deg] border-b-[10px] border-r-[10px] border-white"></div>
    </div>
  );
}
