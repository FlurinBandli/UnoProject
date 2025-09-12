import React, { useState, useEffect } from 'react';
import { Head, router } from '@inertiajs/react';
import Navbar from '@/Components/Navbar';

export default function Avatar({ avatars = [], selected = null }) {
    const [index, setIndex] = useState(selected ? Math.max(0, avatars.findIndex(avatar => avatar.id === selected)) : 0);
    const [touchStartX, setTouchStartX] = useState(null);

    const value = avatars[index]?.id ?? null;

    const prev = () => setIndex(i => (avatars.length ? (i > 0 ? i - 1 : avatars.length - 1) : 0));
    const next = () => setIndex(i => (avatars.length ? (i < avatars.length - 1 ? i + 1 : 0) : 0));

    const onTouchStart = (e) => setTouchStartX(e.touches?.[0]?.clientX ?? null);
    const onTouchEnd = (e) => {
      if (touchStartX == null) return;
      const dx = (e.changedTouches?.[0]?.clientX ?? 0) - touchStartX;
      if (Math.abs(dx) > 40) (dx > 0 ? prev() : next());
      setTouchStartX(null);
    };

    const submit = () => {
      const avatar_id = value;
      if (!avatar_id) return;

      const hasRoute = typeof route === 'function';
      const chooseUrl = hasRoute ? route('profile.avatar.choose') : '/profile/avatar/choose';
      const welcomeUrl = hasRoute ? route('welcome') : '/welcome';
        
      router.post(
        chooseUrl,
        { avatar_id },
        {
          onSuccess: () => router.visit(welcomeUrl),
          onFinish: () => {
            if (window.location.pathname.includes('/profile/avatar')) {
              window.location.assign(welcomeUrl);
            }
          },
        }
      );
    };

    if (!avatars.length) {
        return (
            <>
                <Head title='Avatar' />
                <div className='grid min-h-screen text-white place-items-center/80'>
                    Keine Avatare gefunden.
                </div>
            </>
        );
    }

    const prevIndex = (index - 1 + avatars.length) % avatars.length;
    const nextIndex = (index + 1) % avatars.length;

    return (
      <>
        <Head title="Avatar" />
        <div
          className="relative flex flex-col w-full min-h-screen"
          style={{
            backgroundImage: 'url(/images/BG_dark.png)',
            backgroundSize: 'cover',
            backgroundPosition: 'center',
          }}
        >
          <Navbar
            title="Avatar"
            showBack={true}
            variant="minimal"
            hideIcons={true}
          />
          <div className="z-10 flex flex-col items-center justify-center flex-1 mb-[-13rem]">
            <div
              className="flex items-center justify-center w-full gap-0 px-8 mb-16"
              onTouchStart={onTouchStart}
              onTouchEnd={onTouchEnd}
            >
              {/* Left Arrow */}
              <button type='button' onClick={prev} className="focus:outline-none">
                <img
                  src="/images/left_arrow.png"
                  alt="Zurück"
                  className="w-20 h-25"
                />
              </button>
              {/* Avatar Display */}
              <div className="flex items-center justify-center w-full gap-[8rem]">
                {/* Prev Avatar */}
                <button
                  type='button'
                  onClick={prev}
                  className="flex items-center justify-center w-[15%] overflow-hidden h-[15%] rounded-3xl bg-neutral-900 opacity-80"
                >
                  <img
                    src={avatars[prevIndex]?.src}
                    alt={avatars[prevIndex]?.label}
                    className="object-cover w-full h-full filter brightness-50"
                  />
                </button>
                {/* Current Avatar */}
                <div className="flex items-center justify-center w-[20%] h-[35%] overflow-hidden rounded-3xl bg-neutral-800">
                  <img
                    src={avatars[index]?.src}
                    alt={avatars[index]?.label}
                    className="object-cover w-full h-full"
                  />
                </div>
                {/* Next Avatar */}
                <button
                  type='button'
                  onClick={next}
                  className="flex items-center justify-center w-[15%] overflow-hidden h-[15%] rounded-3xl bg-neutral-800 opacity-80"
                >
                  <img
                    src={avatars[nextIndex]?.src}
                    alt={avatars[nextIndex]?.label}
                    className="object-cover w-full h-full filter brightness-50"
                  />
                </button>
              </div>
              {/* Right Arrow */}
              <button type='button' onClick={next} className="focus:outline-none">
                <img
                  src="/images/right_arrow.png"
                  alt="Weiter"
                  className="w-20 h-25"
                />
              </button>
            </div>
            {/* Button */}
            <div className="flex justify-center mt-[5rem] w-full">
              <button
                onClick={submit}
                disabled={!value}
                className="p-0 bg-transparent border-none focus:outline-none"
                style={{
                  opacity: value ? 1 : 0.5,
                  cursor: value ? 'pointer' : 'not-allowed',
                  height: '100px',
                  width: '800px',
                  alignItems: 'center',
                  justifyContent: 'center',
                }}
              >
                <img
                  src="/images/avatar_button.png"
                  alt="Auswählen und weiter"
                  style={{
                    width: '800px',
                    height: '100px',
                    objectFit: 'contain',
                    display: 'block',
                  }}
                />
              </button>
            </div>
          </div>
        </div>
      </>
    );
}