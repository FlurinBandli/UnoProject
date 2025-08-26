import { Head, Link, router } from '@inertiajs/react';
import { useEffect, useState } from 'react';

function RotatingLayer({ images = [], style = {}, intervalMs = 200, className = "" }) {
  const imgs = images.slice(0, 3);
  while (imgs.length < 3) imgs.push(imgs[imgs.length - 1] || imgs[0]);
  const dur = intervalMs * 3;
  const delays = [0, intervalMs, intervalMs * 2];

  return (
    <div className={`absolute pointer-events-none ${className}`} style={style} aria-hidden="true">
      {imgs.map((src, i) => (
        <div
          key={i}
          className="absolute inset-0 bg-contain bg-no-repeat bg-center opacity-0 will-change-[opacity] pointer-events-none animate-[showOneThird_var(--dur)_steps(1,end)_infinite]"
          style={{
            backgroundImage: `url('${src}')`,
            animationDelay: `${delays[i]}ms`,
            ['--dur']: `${dur}ms`,
            animationTimingFunction: 'ease-in-out',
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
        const fitBg = Math.max(window.innerWidth / bgSize.w, window.innerHeight / bgSize.h);
        setScale(fitBg);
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
  const scribbles = placePct(-15, 3, 50, 42);
  const stars = placePct(18, 5, 15, 19);
  const lines = placePct(75, -5, 40, 46);
  const heart = placePct(-18, 47, 50, 58);
  const cross = placePct(70, 45, 50, 58);

  return (
    <>
      <Head title="home" />
      {/* Keyframes */}
      <style>{`
            @keyframes showOneThird {
              0% { opacity: 0.7; }
              33.333% { opacity: 0.7; }
              33.334% { opacity: 0; }
              100% { opacity: 0; }
            }
            
            @keyframes cardPulse {
              0%, 100% {
                transform: scale(1);
                filter: drop-shadow(0 12px 28px rgba(0,0,0,0.55));
              }
              50% {
                transform: scale(1.06);
                filter: drop-shadow(0 18px 40px rgba(0,0,0,0.65));
              }
            }
        `}</style>

      <div className="fixed inset-0 overflow-hidden bg-[#2c2b25]">
        {/* Stage (Cover) */}
        <div
          className="absolute left-1/2 top-1/2"
          style={{ width: `${bgSize.w}px`, height: `${bgSize.h}px`, transform: `translate(-50%, -50%) scale(${scale})`, transformOrigin: 'center' }}
        >
          {/* Background Image */}
          <img
              src={BG_SRC}
              alt=""
              className="absolute inset-0 object-fill w-full h-full pointer-events-none select-none"
              draggable="false"
          />

          {/* ===== Overlays ===== */}
          {/* Cross */}
          <RotatingLayer images={['/images/landing/cross_1.png','/images/landing/cross_2.png','/images/landing/cross_3.png']} style={cross} />
        
          {/* Heart */}
          <RotatingLayer images={['/images/landing/heart_1.png','/images/landing/heart_2.png','/images/landing/heart_3.png']} style={heart} />

          {/* Lines */}
          <RotatingLayer images={['/images/landing/lines_1.png','/images/landing/lines_2.png','/images/landing/lines_3.png']} style={lines} />

          {/* Scribble */}
          <RotatingLayer images={['/images/landing/scribble_1.png','/images/landing/scribble_2.png','/images/landing/scribble_3.png']} style={scribbles} />

          {/* Star */}
          <RotatingLayer images={['/images/landing/star_1.png','/images/landing/star_2.png','/images/landing/star_1.png']} style={stars} />

          {/* ===== Card-Stack Center ===== */}
          <div className='absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 w-[20%] aspect-[250/390] pointer-events-none z-30'>
              {/* Blue 9 top */}
              <img
                  src='/images/landing/blue_9.svg'
                  alt=''
                  draggable='false'
                  className='absolute inset-0 w-[70%] h-[70%] object-contain rotate-[27deg] -translate-x-[-40%] -translate-y-[-2%] drop-shadow-[0_18px_28px_rgba(0,0,0,0.45)] z-0'
              />
              {/* Red 3 right */}
              <img
                  src='/images/landing/red_3.svg'
                  alt=''
                  draggable='false'
                  className='absolute inset-0 w-[70%] h-[70%] object-contain rotate-[30deg] -translate-x-[-83%] -translate-y-[-42%] drop-shadow-[0_18px_28px_rgba(0,0,0,0.45)] z-10'
              />
              {/* Blue 9 bottom */}
              <img
                  src='/images/landing/blue_9.svg'
                  alt=''
                  draggable='false'
                  className='absolute inset-0 w-[70%] h-[70%] object-contain rotate-[-46deg] -translate-x-[-32%] -translate-y-[-47%] drop-shadow-[0_18px_28px_rgba(0,0,0,0.45)] z-20'
              />
              {/* Red 3 left */}
              <img
                src='/images/landing/red_3.svg'
                alt=''
                draggable='false'
                className='absolute inset-0 w-[70%] h-[70%] object-contain rotate-[-30deg] -translate-x-[40%] -translate-y-[-40%] drop-shadow-[0_18px_28px_rgba(0,0,0,0.45)] z-15'
              />
              <img
                  src='/images/landing/green_0.svg'
                  alt=''
                  draggable='false'
                  className='absolute inset-0 w-[70%] h-[70%] object-contain rotate-[60deg] -translate-x-[30%] -translate-y-[2%] drop-shadow-[0_18px_28px_rgba(0,0,0,0.45)] z-30'
              />
          </div>

          {/* Start Card */}
          <button
              type='button'
              onClick={goStart}
              aria-label={auth?.user ? 'Start- zur Welcome Page' : 'Start - zur Login Page'}
              className='group absolute left-1/2 top-1/2 -translate-x-1/2 -translate-y-1/2 z-50 w-[20%] aspect-[250/390] outline-none transition-transform duration-300 ease-out hover:scale-110 focus:scale-110'
          >
            {/* Basic */}
            <img
              src='/images/landing/Start-Card.svg'
              alt='Start'
              draggable='false'
              style={{ animation: 'cardPulse 1.8s ease-in-out infinite', willChange: 'transform, filter' }}
              className='absolute inset-0 object-contain w-full h-full opacity-100 transition-opacity duration-150 group-hover:opacity-0 group-focus:opacity-0 group-hover:[animation-play-state:paused] group-focus:[animation-play-state:paused]'
            />
            {/* Hover */}
            <img
              src='/images/landing/Start-Card-Hover.svg'
              alt=''
              draggable='false'
              className='absolute inset-0 w-full h-full object-contain opacity-0 group-hover:opacity-100 group-focus:opacity-100 transition-opacity duration-200 drop-shadow-[0_18px_40px_rgba(0,0,0,0.65)]'
            />
          </button>
            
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
