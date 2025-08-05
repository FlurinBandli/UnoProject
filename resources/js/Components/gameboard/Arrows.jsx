export default function Arrows({ direction }) {
  return (
    <div className="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[300px] h-[300px] pointer-events-none">
      <div className="absolute -top-5 left-[20%] w-[180px] h-[70px] border-t-8 border-l-8 border-r-8 border-black rounded-tl-full rounded-tr-full rotate-[10deg]" />
      <div className="absolute top-[20px] left-[49px] w-6 h-6 rotate-[225deg] border-t-[10px] border-l-[10px] border-black" />

      <div className="absolute bottom-0 right-[20%] w-[180px] h-[70px] border-b-8 border-r-8 border-l-8 border-black rounded-br-full rounded-bl-full rotate-[10deg]" />
      <div className="absolute bottom-[40px] right-[50px] w-6 h-6 rotate-[225deg] border-b-[10px] border-r-[10px] border-black" />
    </div>
  );
}
