import { Head, Link, router } from '@inertiajs/react';
import { useEffect, useState } from 'react';

function RotatingLayer({ images = [], style = {}, intervalMs = 150, className = "" }) {
  const imgs = images.slice(0, 3);
  while (imgs.length < 3) imgs.push(imgs[imgs.length - 1] || imgs[0]);
  const dur = intervalMs * 3;
  const delays = [0, intervalMs, intervalMs * 2];

  return (
    <div className={`absolute ${className}`} style={style} aria-hidden="true">
      {imgs.map((src, i) => (
        <div
          key={i}
          className="absolute inset-0 bg-contain bg-no-repeat bg-center opacity-0 pointer-events-none will-change-[opacity] mix-blend-soft-light animate-[showOneThird_var(--dur)_steps(1,end)_infinite]"
          style={{
            backgroundImage: `url('${src}')`,
            animationDelay: `${delays[i]}ms`,
            ['--dur']: `${dur}ms`,
          }}
        />
      ))}
    </div>
  );
}

export default function Home({ auth }) {
  // Target Route
  const goStart = () => router.visit(auth?.user ? '/welcome' : '/login');

  // BackgroundImg src
  const BG_SRC = '/images/landing/monalisa3-1.png';

  // Imgs size dynamic
  const [bgSize, setBGSize] = useState({ w: 1920, h: 1080, ready: false });
  const [scale, setScale] = useState(1);

  useEffect(() => {
    const img = new Image();
    img.onload = () => setBGSize({ w: img.naturalWidth, h: img.naturalHeight, ready: true });
    img.src = BG_SRC;
  }, []);

  useEffect(() => {
    if (!bgSize.ready) return;
    const calc = () => {
        const k = Math.max(window.innerWidth / bgSize.w, window.innerHeight / bgSize.h);
        setScale(k);
    };
    calc();
    window.addEventListener('resize', calc);
    return () => window.removeEventListener('resize', calc);
  }, [bgSize]);

  // Placement
  const placePct = (l, t, w, h) => ({
    position: "absolute",
    left: `${l}%`,
    top: `${t}%`,
    width: `${w}%`,
    height: `${h}%`,
  });

  // Overlays
  const Scribbles = placePct(5, 6, 18, 26);
  const Stars = placePct(24, 10, 10, 14);
  const Lines = placePct(76, 6, 16, 22);
  const Heart = placePct(7, 74, 22, 30);
  const Cross = placePct(85, 76, 12, 20);

  return (
    <>
      <Head title="home" />
      {/* Keyframes */}
      <style>{`
            @keyframes showOneThird { 0% { opacity: 1 } 33.333% { opacity: 1 } 33.334% { opacity: 0 } 100% { opacity: 0 } }
        `}</style>

      <div className="fixed inset-0 overflow-hidden bg-[#2c2b25]">
        {/* Stage */}
        <div
          className="absolute left-1/2 top-1/2"
          style={{ width: `${bgSize.w}px`, height: `${bgSize.h}px`, transform: `translate(-50%, -50%) scale(${scale})`, transformOrigin: 'center' }}
        >
          {/* BG fill Stage */}
          <div className='relative w-full h-full'>
            <img
                src={BG_SRC}
                alt=""
                className="absolute inset-0 w-full h-full object-fill select-none pointer-events-none"
                draggable="false"
            />
        </div>

          {/* ===== Overlays ===== */}
          {/* Cross */}
          <RotatingLayer
            images={[
              '/images/landing/cross_1.png','/images/landing/cross_2.png','/images/landing/cross_3.png',
            ]} style={{ ...Cross }} />

          {/* Heart */}
          <RotatingLayer
            images={[
              '/images/landing/heart_1.png','/images/landing/heart_2.png','/images/landing/heart_3.png',
            ]} style={{ ...Heart }} />

          {/* Lines */}
          <RotatingLayer
            images={[
              '/images/landing/lines_1.png','/images/landing/lines_2.png','/images/landing/lines_3.png',
            ]} style={{ ...Lines }} />

          {/* Scribble */}
          <RotatingLayer
            images={[
              '/images/landing/scribble_1.png','/images/landing/scribble_2.png','/images/landing/scribble_3.png',
            ]} style={{ ...Scribbles }} />

          {/* Star */}
          <RotatingLayer
            images={[
              '/images/landing/star_1.png','/images/landing/star_2.png','/images/landing/star_1.png',
            ]} style={{ ...Stars }} />

            {/* ===== Card-Stack Center ===== */}
            <div className='absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[28%] max-w-[560px] aspect-[250/390] pointer-events-none z-40'>
                {/* Green 0 */}
                <img
                    src='/images/landing/green_0.svg'
                    alt=''
                    draggable='false'
                    className='absolute inset-0 w-full h-full object-contain rotate-[-18deg] -translate-x-[8%] -translate-y-[2%] drop-shadow-[0_20px_30px_rgba(0,0,0,0.45)]'
                />
                {/* Blue 9 */}
                <img
                    src='/images/landing/blue_9.svg'
                    alt=''
                    draggable='false'
                    className='absolute inset-0 w-full h-full object-contain rotate-[18deg] -translate-x-[10%] -translate-y-[8%] drop-shadow-[0_20px_30px_rgba(0,0,0,0.45)]'
                />
                {/* Red 3 */}
                <img
                    src='/images/landing/red_3.svg'
                    alt=''
                    draggable='false'
                    className='absolute inset-0 w-full h-full object-contain rotate-[-32deg] -translate-x-[14%] -translate-y-[12%] drop-shadow-[0_20px_30px_rgba(0,0,0,0.45)]'
                />
            </div>

            {/* Start Card */}
            <button
                onClick={goStart}
                className='absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 z-50 w-[min(420px,30vw)] aspect-[250/390] rounded-[22px] border-[10px] border-[#2b2a25] transition-transform duration-300 ease-out hover:scale-110 focus:scale-110 outline-none shadow-[0_12px_28px_rgba(0,0,0,0.55)]'
                style={{ background: `center/contain no-repeat url('/images/landing/Start-Card.svg'), #f7f9ff` }}
                aria-label={auth?.user ? 'Start- zur Welcome Page' : 'Start - zur Login Page'}
            />
            
          {/* Fallback */}
          <Link href="/welcome" className="absolute left-[-9999px] top-auto">
            Welcome
          </Link>
          <Link href="/login" className="absolute left-[-9999px] top-auto">
            Login
          </Link>
        </div>
      </div>
    </>
  );
}
